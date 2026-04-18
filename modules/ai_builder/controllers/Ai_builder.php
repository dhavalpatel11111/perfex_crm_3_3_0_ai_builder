<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Ai_builder extends AdminController
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('ai_builder_model');
        $this->ensure_knowledge_table_exists();
    }

    private function ensure_knowledge_table_exists()
    {
        if (!$this->db->table_exists(db_prefix() . 'ai_builder_knowledge')) {
            $this->db->query("
                CREATE TABLE `" . db_prefix() . "ai_builder_knowledge` (
                    `id` INT(11) NOT NULL AUTO_INCREMENT,
                    `agent_id` INT(11) NOT NULL,
                    `file_name` VARCHAR(255) NOT NULL,
                    `content` LONGTEXT NOT NULL,
                    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
                    PRIMARY KEY (`id`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8;
            ");
        }
    }

    public function settings()
    {
        if (!is_admin()) {
            access_denied('AI Builder');
        }

        $module = $this->input->get('module');
        $data['system_modules'] = $this->app_modules->get();
        $data['title'] = 'AI Builder - Expert Configuration';
        
        $this->db->select('module_name');
        $existing_agents = $this->db->get(db_prefix() . 'ai_builder_agents')->result_array();
        $existing_module_names = array_column($existing_agents, 'module_name');

        $data['needs_sync'] = false;
        foreach ($data['system_modules'] as $m) {
            if ($m['system_name'] !== 'ai_builder' && !in_array($m['system_name'], $existing_module_names)) {
                $data['needs_sync'] = true;
                break;
            }
        }

        $data['agent'] = $module ? $this->db->get_where(db_prefix() . 'ai_builder_agents', ['module_name' => $module])->row() : null;
        $data['ai_settings'] = $this->ai_builder_model->get_all_settings();
        
        $this->load->view('settings', $data);
    }

    public function sync_modules()
    {
        if (!is_admin()) access_denied('AI Builder');
        $modules = $this->app_modules->get();
        foreach ($modules as $module) {
            $name = $module['system_name'] ?? '';
            if (!$name || $name == 'ai_builder') continue;

            $this->db->where('module_name', $name);
            if (!$this->db->get(db_prefix() . 'ai_builder_agents')->row()) {
                $disp = $module['headers']['module_name'] ?? $name;
                $this->db->insert(db_prefix() . 'ai_builder_agents', [
                    'module_name'   => $name,
                    'agent_name'    => $disp . ' AI Agent',
                    'system_prompt' => $this->ai_builder_default_system_prompt($name, $disp),
                    'model'         => 'mistral:latest',
                    'is_active'     => 1,
                    'created_at'    => date('Y-m-d H:i:s'),
                ]);
            }
        }
        redirect(admin_url('ai_builder/settings'));
    }

    public function ai_builder_default_system_prompt($module_name, $module_display_name)
    {
        return "You are an expert Perfex CRM developer for the '{$module_display_name}' module.
        
        STRICT WORKFLOW:
        1. When a complex task is provided, you MUST first output a 'PLAN' in your notes.
        2. Once approved, respond in JSON format with the actual files.

        JSON FORMAT:
        {
          \"notes\": \"Explanation or PLAN\",
          \"files\": [
            { \"path\": \"modules/{$module_name}/...\", \"content\": \"...\" }
          ]
        }
        3. Never modify core Perfex files. Only work in modules/{$module_name}/.
        4. Use db_prefix() and standard Perfex conventions.";
    }

    public function save_global_settings()
    {
        if (!is_admin()) access_denied();
        if ($this->input->post()) {
            $keys = ['default_provider', 'ollama_base_url', 'ollama_default_model', 'openai_api_key', 'openai_default_model', 'anthropic_api_key', 'anthropic_default_model', 'scan_max_file_size', 'scan_allowed_extensions', 'scan_ignore_directories'];
            foreach ($keys as $key) {
                $this->ai_builder_model->update_setting($key, $this->input->post($key));
            }
            set_alert('success', 'Settings updated successfully.');
            redirect(admin_url('ai_builder/settings'));
        }
    }

    public function send_message()
    {
        if (!is_admin()) return;
        $agent_id = $this->input->post('agent_id');
        $user_msg = $this->input->post('message');
        $agent = $this->ai_builder_model->get_agent($agent_id);
        
        if (!$agent) return;

        $this->db->insert(db_prefix() . 'ai_builder_chats', ['agent_id' => $agent_id, 'admin_id' => get_staff_user_id(), 'role' => 'user', 'message' => $user_msg]);

        $this->db->where('agent_id', $agent_id);
        $this->db->order_by('id', 'DESC');
        $this->db->limit(15);
        $history = array_reverse($this->db->get(db_prefix() . 'ai_builder_chats')->result_array());

        $this->load->library('ai_builder/ai_builder_service');
        $result = $this->ai_builder_service->send_request($agent, $history);

        if ($result['success']) {
            $ai_text = $this->extract_message_text($agent->provider, $result['data']);
            $this->db->insert(db_prefix() . 'ai_builder_chats', ['agent_id' => $agent_id, 'admin_id' => get_staff_user_id(), 'role' => 'assistant', 'message' => $ai_text]);
            echo json_encode(['success' => true, 'ai_message' => $ai_text]);
        } else {
            echo json_encode(['success' => false, 'error' => $result['error']]);
        }
    }

    public function clear_chat($agent_id)
    {
        if (!is_admin()) return;
        $this->db->where('agent_id', $agent_id);
        $this->db->where('admin_id', get_staff_user_id());
        $this->db->delete(db_prefix() . 'ai_builder_chats');
        redirect(admin_url('ai_builder/settings?module=' . $this->input->get('module')));
    }

    public function clear_knowledge($agent_id)
    {
        if (!is_admin()) return;
        $this->db->where('agent_id', $agent_id);
        $this->db->delete(db_prefix() . 'ai_builder_knowledge');
        echo json_encode(['success' => true, 'message' => 'Knowledge base cleared.']);
    }

    public function upload_task()
    {
        if (!is_admin()) return;
        $agent_id = $this->input->post('agent_id');
        if (!isset($_FILES['file'])) return;

        $content = file_get_contents($_FILES['file']['tmp_name']);
        if ($this->ai_builder_model->add_knowledge($agent_id, $_FILES['file']['name'], $content)) {
            echo json_encode(['success' => true, 'message' => 'File indexed!']);
        }
    }

    public function apply_changes()
    {
        if (!is_admin()) return;
        $module = $this->input->post('module_name');
        $files = $this->input->post('files');
        $applied = [];
        $has_mig = false;

        foreach ($files as $f) {
            if (strpos($f['path'], 'modules/' . $module) !== 0) continue;
            $fpath = FCPATH . $f['path'];
            if (!is_dir(dirname($fpath))) mkdir(dirname($fpath), 0755, true);
            
            if (file_exists($fpath)) {
                $bdir = FCPATH . 'modules/' . $module . '/backups/' . date('Y-m-d_H-i');
                if (!is_dir($bdir)) mkdir($bdir, 0755, true);
                copy($fpath, $bdir . '/' . basename($fpath));
            }
            
            if (file_put_contents($fpath, $f['content']) !== false) {
                $applied[] = $f['path'];
                if (strpos($f['path'], '/migrations/') !== false) $has_mig = true;
            }
        }
        echo json_encode(['success' => true, 'message' => count($applied) . ' files updated.', 'has_migration' => $has_mig]);
    }

    public function run_module_migration($module)
    {
        if (!is_admin()) return;
        $this->load->library('migration');
        $this->migration->init_module($module);
        if ($this->migration->current()) {
            echo json_encode(['success' => true, 'message' => 'Database updated successfully!']);
        } else {
            echo json_encode(['success' => false, 'error' => $this->migration->error_string()]);
        }
    }

    private function extract_message_text($provider, $data)
    {
        $text = '';
        if ($provider == 'openai') $text = $data['choices'][0]['message']['content'] ?? '';
        elseif ($provider == 'anthropic') $text = $data['content'][0]['text'] ?? '';
        else $text = $data['message']['content'] ?? '';

        // Production-Ready: Clean up common AI triple-backtick artifacts if they exist outside our JSON
        $text = trim($text);
        if (strpos($text, '```json') === 0) {
            $text = substr($text, 7);
            if (substr($text, -3) === '```') $text = substr($text, 0, -3);
        }
        return trim($text);
    }

    public function get_agent_details($id)
    {
        if (!is_admin()) return;
        $agent = $this->ai_builder_model->get_agent($id);
        if ($agent) {
            $agent->available_models = $this->ai_builder_model->get_models_by_provider($agent->provider);
            echo json_encode($agent);
        }
    }

    public function get_models_for_provider($provider)
    {
        echo json_encode($this->ai_builder_model->get_models_by_provider($provider));
    }
}
