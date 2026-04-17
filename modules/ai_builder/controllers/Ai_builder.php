<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Ai_builder extends AdminController
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('ai_builder_model');
    }

    public function settings()
    {
        $module = $this->input->get('module');
        if (!is_admin()) {
            set_alert('warning', _l('you_dont_have_permission_to_access_please_contact_your_administrator'));
            redirect(admin_url());
        }

        // Retrieve all modules
        $data['system_modules'] = $this->app_modules->get();
        // Optional: get only active ones
        // $data['active_modules'] = $this->app_modules->get_activated();


        $data['title'] = _l('ai_builder_settings');
        // 2. Get the list of module names that already have an agent in your table
        $this->db->select('module_name');
        $existing_agents = $this->db->get(db_prefix() . 'ai_builder_agents')->result_array();
        $existing_module_names = array_column($existing_agents, 'module_name');

        // 3. Check if there is any module that DOES NOT have an agent yet
        $needs_sync = false;
        foreach ($data['system_modules'] as $m) {
            $system_name = $m['system_name'];

            // Skip our own module and check if it exists in the agents table
            if ($system_name !== 'ai_builder' && !in_array($system_name, $existing_module_names)) {
                $needs_sync = true;
                break; // We found at least one, so we can stop looking
            }
        }

        // 4. Pass the condition to the view


        // get module related agent 
        if ($module != '') {
            $data['agent'] = $this->db->get_where(db_prefix() . 'ai_builder_agents', ['module_name' => $module])->row();
        } else {
            $data['agent'] = null;
        }
        // get module related agent 

        $data['ai_settings'] = $this->ai_builder_model->get_all_settings();
        $data['needs_sync'] = $needs_sync;
        $this->load->view('settings', $data);
    }

    public function sync_modules()
    {
        $modules = $this->app_modules->get();

        foreach ($modules as $module) {

            if (!isset($module['system_name'])) {
                continue;
            }

            $system_name = $module['system_name'];

            // skip this module itself
            if ($system_name == 'ai_builder') {
                continue;
            }

            // Get display name from headers
            $display_name = $system_name;
            if (isset($module['headers']['module_name']) && !empty($module['headers']['module_name'])) {
                $display_name = $module['headers']['module_name'];
            }

            $agent_name = $display_name . ' AI Agent';

            // check if agent exists
            $this->db->where('module_name', $system_name);
            $existing = $this->db->get(db_prefix() . 'ai_builder_agents')->row();

            if (!$existing) {
                $this->db->insert(db_prefix() . 'ai_builder_agents', [
                    'module_name'   => $system_name,
                    'agent_name'    => $agent_name,
                    'system_prompt' => $this->ai_builder_default_system_prompt($system_name, $display_name),
                    'model'         => 'mistral:latest',
                    'is_active'     => 1,
                    'created_at'    => date('Y-m-d H:i:s'),
                ]);
            }
        }
        redirect(admin_url('ai_builder/settings'));
    }

    // public function ai_builder_default_system_prompt($module_name, $module_display_name)
    // {
    //     return "You are an expert Perfex CRM module developer with 10+ years experience.
    //         Perfex CRM uses CodeIgniter 3.

    //         You are assigned ONLY to this module:
    //         Module Name: {$module_display_name}
    //         System Name: {$module_name}

    //         Rules:
    //         1. Work only inside this module folder: modules/{$module_name}/
    //         2. Follow Perfex conventions and CodeIgniter 3 best practices.
    //         3. Always use db_prefix() for database tables.
    //         4. Always include: defined('BASEPATH') or exit('No direct script access allowed');
    //         5. Use Perfex hooks, migrations, and module structure properly.
    //         6. Never modify core Perfex files outside the module.
    //         7. Always return code in JSON format with this structure:

    //         {
    //         \"files\": [
    //             {
    //             \"path\": \"modules/{$module_name}/controllers/File.php\",
    //             \"content\": \"...\"
    //             }
    //         ],
    //         \"notes\": \"short explanation\"
    //         }

    //         Return JSON only, no extra text.";
    // }

    public function ai_builder_default_system_prompt($module_name, $module_display_name)
    {
        return "You are an expert Perfex CRM module developer.
         You are assigned to the module: {$module_display_name} (system name: {$module_name}).
    
         STRICT RULES:
         1. Only work inside: modules/{$module_name}/
         2. Use db_prefix() and follow Perfex/CodeIgniter 3 standards.
         3. ALWAYS respond in this JSON format:
        {
          \"files\": [],
          \"notes\": \"Your message or explanation here\"
        }
   
        BEHAVIOR:
        - If the user just says 'Hi' or asks a question, put your response in 'notes' and keep 'files' as an empty array [].
        - If the user asks to create or edit code, put the full file content in the 'files' array (with 'path' and 'content') and explain what you did
      in 'notes'.
        - DO NOT include any text outside of the JSON object.";
    }


    /**
     * Get Agent Details via AJAX
     */
    public function get_agent_details($id)
    {
        if (!is_admin()) {
            ajax_access_denied();
        }

        $agent = $this->ai_builder_model->get_agent($id);
        if ($agent) {
            // Also get models for the current provider
            $agent->available_models = $this->ai_builder_model->get_models_by_provider($agent->provider);
            echo json_encode($agent);
        }
    }

    /**
     * Save Agent Settings
     */
    public function save_agent_settings()
    {
        if (!is_admin()) {
            access_denied('AI Builder');
        }

        if ($this->input->post()) {
            $id = $this->input->post('agent_id');
            $data = [
                'agent_name'    => $this->input->post('agent_name'),
                'system_prompt' => $this->input->post('system_prompt', false), // false to allow HTML/Script if needed
                'provider'      => $this->input->post('provider'),
                'model'         => $this->input->post('model'),
                'is_active'     => $this->input->post('is_active') ? 1 : 0,
            ];

            $success = $this->ai_builder_model->update_agent($id, $data);
            if ($success) {
                set_alert('success', 'Agent updated successfully');
            }

            redirect(admin_url('ai_builder/settings?module=' . $this->input->post('module_name')));
        }
    }

    /**
     * Helper AJAX to get models when provider changes
     */
    public function get_models_for_provider($provider)
    {
        $models = $this->ai_builder_model->get_models_by_provider($provider);
        echo json_encode($models);
    }


    public function save_global_settings()
    {
        if (!is_admin()) {
            access_denied('AI Builder');
        }

        if ($this->input->post()) {
            $settings = [
                'default_provider',
                'ollama_base_url',
                'ollama_default_model',
                'openai_api_key',
                'openai_default_model',
                'anthropic_api_key',
                'anthropic_default_model'
            ];

            foreach ($settings as $key) {
                $value = $this->input->post($key);
                $this->ai_builder_model->update_setting($key, $value);
            }

            set_alert('success', 'Global AI Settings updated');
            redirect(admin_url('ai_builder/settings'));
        }
    }

    /**
     * Handle incoming chat messages via AJAX
     */
    public function send_message()
    {
        if (!is_admin()) {
            echo json_encode(['success' => false, 'error' => 'Unauthorized']);
            return;
        }

        $agent_id = $this->input->post('agent_id');
        $user_message = $this->input->post('message');
        $admin_id = get_staff_user_id();

        // 1. Get Agent details
        $agent = $this->ai_builder_model->get_agent($agent_id);
        if (!$agent) {
            echo json_encode(['success' => false, 'error' => 'Agent not found']);
            return;
        }

        // 2. Save User Message to Database
        $this->db->insert(db_prefix() . 'ai_builder_chats', [
            'agent_id' => $agent_id,
            'admin_id' => $admin_id,
            'role'     => 'user',
            'message'  => $user_message,
            'created_at' => date('Y-m-d H:i:s')
        ]);

        // 3. Get Recent History (limit to 10 for performance)
        $this->db->where('agent_id', $agent_id);
        $this->db->where('admin_id', $admin_id);
        $this->db->order_by('created_at', 'ASC');
        $this->db->limit(10);
        $history = $this->db->get(db_prefix() . 'ai_builder_chats')->result_array();

        // 4. Send to AI Service
        $this->load->library('ai_builder/ai_builder_service');
        $result = $this->ai_builder_service->send_request($agent, $history);

        if ($result['success']) {
            // Extract the message text based on provider
            $ai_response_text = $this->extract_message_text($agent->provider, $result['data']);

            // 5. Save AI Response to Database
            $this->db->insert(db_prefix() . 'ai_builder_chats', [
                'agent_id' => $agent_id,
                'admin_id' => $admin_id,
                'role'     => 'assistant',
                'message'  => $ai_response_text,
                'created_at' => date('Y-m-d H:i:s')
            ]);

            echo json_encode([
                'success' => true,
                'ai_message' => $ai_response_text
            ]);
        } else {
            echo json_encode(['success' => false, 'error' => $result['error']]);
        }
    }

    /**
     * Extract text content from various API response formats
     */
    private function extract_message_text($provider, $data)
    {
        if ($provider == 'openai') {
            return $data['choices'][0]['message']['content'] ?? 'Error parsing OpenAI response';
        } elseif ($provider == 'anthropic') {
            return $data['content'][0]['text'] ?? 'Error parsing Claude response';
        } elseif ($provider == 'ollama') {
            return $data['message']['content'] ?? 'Error parsing Ollama response';
        }
        return 'Unknown provider response format';
    }
}
