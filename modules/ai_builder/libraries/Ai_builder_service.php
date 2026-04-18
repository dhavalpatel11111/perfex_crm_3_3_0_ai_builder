<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Ai_builder_service
{
    private $CI;

    public function __construct() { $this->CI = &get_instance(); }

    public function send_request($agent, $history = [])
    {
        @set_time_limit(0);
        $provider = $agent->provider;
        $settings = $this->get_global_settings();
        $last_message = end($history)['message'] ?? '';
        
        if ($this->is_greeting($last_message)) {
            return $this->dispatch_request($provider, $agent, $history, $settings, $agent->system_prompt, false);
        }

        $knowledge = $this->CI->ai_builder_model->get_knowledge($agent->id);
        $knowledge_context = "";
        if (!empty($knowledge)) {
            $knowledge_context = "### MISSION DOCUMENTS ###\n";
            foreach ($knowledge as $k) { $knowledge_context .= "FILE: {$k['file_name']}\nCONTENT: " . substr($k['content'], 0, 8000) . "\n---\n"; }
        }

        $context = $this->CI->ai_builder_model->get_module_context($agent->module_name);
        $surgical_context = $this->get_surgical_context($context, $last_message, $provider);

        $system_prompt = $agent->system_prompt . "\n\n" . $knowledge_context . "\n\n" . $surgical_context;

        if ($this->is_db_request($last_message)) {
            $system_prompt .= "\n\n### DATABASE SCHEMA ###\n" . json_encode($this->CI->ai_builder_model->get_database_schema());
        }

        return $this->dispatch_request($provider, $agent, $history, $settings, $system_prompt, true);
    }

    private function get_surgical_context($context, $query, $provider)
    {
        if (is_string($context)) return $context;
        $output = "### RELEVANT CODE ###\n";
        $relevant_files = [];
        $keywords = explode(' ', strtolower(preg_replace('/[^a-z0-9 ]/', '', $query)));
        
        foreach ($context['files_content'] as $path => $content) {
            $score = 0;
            foreach ($keywords as $w) {
                if (strlen($w) < 3) continue;
                if (stripos($path, $w) !== false) $score += 10;
                if (stripos($content, $w) !== false) $score += 1;
            }
            if ($score > 0) $relevant_files[$path] = ['content' => $content, 'score' => $score];
        }

        uasort($relevant_files, function($a, $b) { return $b['score'] - $a['score']; });
        $limit = ($provider === 'ollama') ? 2 : 12;
        $count = 0;
        foreach ($relevant_files as $path => $data) {
            if ($count >= $limit) break;
            $output .= "--- FILE: {$path} ---\n" . substr($data['content'], 0, 15000) . "\n\n";
            $count++;
        }
        return $output;
    }

    private function dispatch_request($provider, $agent, $history, $settings, $system_prompt, $is_json)
    {
        if ($provider == 'openai') return $this->handle_openai($agent, $history, $settings, $system_prompt, $is_json);
        if ($provider == 'anthropic') return $this->handle_anthropic($agent, $history, $settings, $system_prompt);
        return $this->handle_ollama($agent, $history, $settings, $system_prompt);
    }

    private function is_greeting($m) { return in_array(trim(strtolower($m)), ['hi', 'hello', 'hey', 'test']); }
    private function is_db_request($m) { 
        foreach (['database', 'table', 'column', 'migration', 'db', 'schema', 'sql'] as $w) if (stripos($m, $w) !== false) return true;
        return false;
    }

    private function handle_openai($agent, $history, $settings, $system_prompt, $is_json)
    {
        $messages = [["role" => "system", "content" => $system_prompt]];
        foreach ($history as $chat) $messages[] = ["role" => $chat['role'], "content" => $chat['message']];
        
        $payload = [
            "model" => $agent->model ?: ($settings['openai_default_model'] ?? 'gpt-4o-mini'),
            "messages" => $messages,
            "temperature" => 0.1
        ];
        
        // Force JSON mode for coding tasks if using GPT models
        if ($is_json && strpos($payload['model'], 'gpt-') !== false) {
            $payload['response_format'] = ["type" => "json_object"];
            $payload['messages'][0]['content'] .= "\nIMPORTANT: You MUST respond with a valid JSON object in the requested structure.";
        }

        return $this->curl_request('https://api.openai.com/v1/chat/completions', $payload, [
            "Authorization: Bearer ".($settings['openai_api_key'] ?? ''),
            "Content-Type: application/json"
        ]);
    }

    private function handle_anthropic($agent, $history, $settings, $system_prompt)
    {
        $messages = [];
        foreach ($history as $chat) if ($chat['role'] != 'system') $messages[] = ["role" => $chat['role'], "content" => $chat['message']];
        return $this->curl_request('https://api.anthropic.com/v1/messages', [
            "model" => $agent->model ?: ($settings['anthropic_default_model'] ?? 'claude-3-5-sonnet-20240620'),
            "system" => $system_prompt,
            "messages" => $messages,
            "max_tokens" => 4096,
            "temperature" => 0.1
        ], [
            "x-api-key: ".($settings['anthropic_api_key'] ?? ''),
            "anthropic-version: 2023-06-01",
            "Content-Type: application/json"
        ]);
    }

    private function handle_ollama($agent, $history, $settings, $system_prompt)
    {
        $messages = [["role" => "system", "content" => $system_prompt]];
        foreach ($history as $chat) $messages[] = ["role" => $chat['role'], "content" => $chat['message']];
        return $this->curl_request(rtrim($settings['ollama_base_url'] ?? 'http://127.0.0.1:11434', '/').'/api/chat', [
            "model" => $agent->model ?: ($settings['ollama_default_model'] ?? 'mistral'),
            "messages" => $messages,
            "stream" => false,
            "options" => ["temperature" => 0.1, "num_ctx" => 4096]
        ], ["Content-Type: application/json"]);
    }

    private function curl_request($url, $payload, $headers)
    {
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_TIMEOUT, 600);
        $res = curl_exec($ch);
        $err = curl_error($ch);
        curl_close($ch);
        if ($err) return ['success' => false, 'error' => $err];
        return ['success' => true, 'data' => json_decode($res, true)];
    }

    private function get_global_settings() { return $this->CI->ai_builder_model->get_all_settings(); }
}
