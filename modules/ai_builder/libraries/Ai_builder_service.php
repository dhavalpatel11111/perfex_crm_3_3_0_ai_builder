  <?php
    defined('BASEPATH') or exit('No direct script access allowed');

    class Ai_builder_service
    {
        private $CI;

        public function __construct()
        {
            $this->CI = &get_instance();
        }

        /**
         * Main method to send request to AI providers
         */
        public function send_request($agent, $history = [])
        {
            $provider = $agent->provider;
            $settings = $this->get_global_settings();

            switch ($provider) {
                case 'openai':
                    return $this->handle_openai($agent, $history, $settings);
                case 'anthropic':
                    return $this->handle_anthropic($agent, $history, $settings);
                case 'ollama':
                default:
                    return $this->handle_ollama($agent, $history, $settings);
            }
        }

        /**
         * OpenAI Handler
         */
        private function handle_openai($agent, $history, $settings)
        {
            $api_key = $settings['openai_api_key'] ?? '';
            $url = 'https://api.openai.com/v1/chat/completions';

            $messages = [["role" => "system", "content" => $agent->system_prompt]];
            foreach ($history as $chat) {
                $messages[] = ["role" => $chat['role'], "content" => $chat['message']];
            }

            $payload = [
                "model" => $agent->model ?: ($settings['openai_default_model'] ?? 'gpt-4o-mini'),
                "messages" => $messages,
                "temperature" => 0.7
            ];

            return $this->curl_request($url, $payload, ["Authorization: Bearer $api_key", "Content-Type: application/json"]);
        }

        /**
         * Anthropic (Claude) Handler
         */
        private function handle_anthropic($agent, $history, $settings)
        {
            $api_key = $settings['anthropic_api_key'] ?? '';
            $url = 'https://api.anthropic.com/v1/messages';

            $messages = [];
            foreach ($history as $chat) {
                if ($chat['role'] == 'system') continue; // Claude handles system separately
                $messages[] = ["role" => $chat['role'], "content" => $chat['message']];
            }

            $payload = [
                "model" => $agent->model ?: ($settings['anthropic_default_model'] ?? 'claude-3-5-sonnet-20240620'),
                "system" => $agent->system_prompt,
                "messages" => $messages,
                "max_tokens" => 4096
            ];

            $headers = [
                "x-api-key: $api_key",
                "anthropic-version: 2023-06-01",
                "Content-Type: application/json"
            ];

            return $this->curl_request($url, $payload, $headers);
        }

        /**
         * Ollama Handler
         */
        private function handle_ollama($agent, $history, $settings)
        {
            $base_url = rtrim($settings['ollama_base_url'] ?? 'http://127.0.0.1:11434', '/');
            $url = $base_url . '/api/chat';

            $messages = [["role" => "system", "content" => $agent->system_prompt]];
            foreach ($history as $chat) {
                $messages[] = ["role" => $chat['role'], "content" => $chat['message']];
            }

            $payload = [
                "model" => $agent->model ?: ($settings['ollama_default_model'] ?? 'mistral'),
                "messages" => $messages,
                "stream" => false
            ];

            return $this->curl_request($url, $payload, ["Content-Type: application/json"]);
        }

        /**
         * Generic cURL Request Handler
         */
        private function curl_request($url, $payload, $headers)
        {
            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

            // Add these two lines for timeout protection
            curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 20); // 10 seconds to connect
            curl_setopt($ch, CURLOPT_TIMEOUT, 300);        // 120 seconds to wait for AI response

            $response = curl_exec($ch);
            $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $error = curl_error($ch);
            curl_close($ch);

            if ($error) return ['success' => false, 'error' => 'Connection Error: ' . $error];

            // Improved error reporting
            if ($http_code >= 400) {
                return ['success' => false, 'error' => "API Error ($http_code). Please check if Ollama is running and the model is downloaded."];
            }

            $data = json_decode($response, true);
            return ['success' => true, 'data' => $data];
        }

        private function get_global_settings()
        {
            return $this->CI->ai_builder_model->get_all_settings();
        }
    }
