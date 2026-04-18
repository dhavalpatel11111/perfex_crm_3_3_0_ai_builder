<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Ai_builder_model extends App_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    public function get_agent($id)
    {
        $this->db->where('id', $id);
        return $this->db->get(db_prefix() . 'ai_builder_agents')->row();
    }

    public function update_agent($id, $data)
    {
        $this->db->where('id', $id);
        $this->db->update(db_prefix() . 'ai_builder_agents', $data);
        if ($this->db->affected_rows() > 0) {
            return true;
        }
        return false;
    }

    /**
     * Helper to get available models per provider
     */
    public function get_models_by_provider($provider)
    {
        $models = [
            'ollama' => ['mistral:7b', 'mistral:latest', 'mistral', 'llama3', 'codellama', 'phi3'],
            'openai' => ['gpt-4o', 'gpt-4o-mini', 'gpt-4-turbo', 'gpt-3.5-turbo'],
            'anthropic' => ['claude-3-5-sonnet-20240620', 'claude-3-opus-20240229', 'claude-3-haiku-20240307']
        ];

        return isset($models[$provider]) ? $models[$provider] : [];
    }


    /**
     * Get all global settings
     */
    public function get_all_settings()
    {
        $settings = $this->db->get(db_prefix() . 'ai_builder_settings')->result_array();
        $formatted = [];
        foreach ($settings as $setting) {
            $formatted[$setting['setting_key']] = $setting['setting_value'];
        }
        return $formatted;
    }

    /**
     * Update or Insert a global setting
     */
    public function update_setting($key, $value)
    {
        $this->db->where('setting_key', $key);
        $exists = $this->db->get(db_prefix() . 'ai_builder_settings')->row();

        if ($exists) {
            $this->db->where('setting_key', $key);
            $this->db->update(db_prefix() . 'ai_builder_settings', ['setting_value' => $value]);
        } else {
            $this->db->insert(db_prefix() . 'ai_builder_settings', [
                'setting_key'   => $key,
                'setting_value' => $value
            ]);
        }
        return true;
    }

    /**
     * Get the database schema (Table names and columns)
     */
    public function get_database_schema()
    {
        $tables = $this->db->list_tables();
        $schema = [];
        foreach ($tables as $table) {
            // Only include tables related to this CRM (using prefix)
            if (strpos($table, db_prefix()) === 0) {
                $fields = $this->db->field_data($table);
                $table_info = [];
                foreach ($fields as $field) {
                    $table_info[] = "{$field->name} ({$field->type})";
                }
                $schema[$table] = $table_info;
            }
        }
        return $schema;
    }

    /**
     * Store content from an uploaded task file
     */
    public function add_knowledge($agent_id, $filename, $content)
    {
        return $this->db->insert(db_prefix() . 'ai_builder_knowledge', [
            'agent_id'   => $agent_id,
            'file_name'  => $filename,
            'content'    => $content,
            'created_at' => date('Y-m-d H:i:s')
        ]);
    }

    /**
     * Get knowledge for an agent
     */
    public function get_knowledge($agent_id)
    {
        $this->db->where('agent_id', $agent_id);
        $this->db->order_by('id', 'DESC');
        return $this->db->get(db_prefix() . 'ai_builder_knowledge')->result_array();
    }

    /**
     * Get the full context of a module (Files and their contents)
     */
    public function get_module_context($module_name)
    {
        $module_path = FCPATH . 'modules/' . $module_name;
        if (!is_dir($module_path)) {
            return "Module directory not found.";
        }

        // Fetch Scanning Rules
        $settings = $this->get_all_settings();
        $rules = [
            'max_size' => (int)($settings['scan_max_file_size'] ?? 300) * 1024, // Convert KB to Bytes
            'allowed_exts' => explode(',', $settings['scan_allowed_extensions'] ?? 'php,js,css,sql,json'),
            'ignore_dirs' => explode(',', $settings['scan_ignore_directories'] ?? 'node_modules,vendor,assets/plugins,.git')
        ];

        $context = [
            'structure' => [],
            'files_content' => []
        ];

        $this->scan_directory($module_path, $module_path, $context, $rules);

        return $context;
    }

    private function scan_directory($base_path, $current_path, &$context, $rules)
    {
        $items = scandir($current_path);
        foreach ($items as $item) {
            if ($item == '.' || $item == '..' || $item == 'index.html') {
                continue;
            }

            $full_path = $current_path . '/' . $item;
            $relative_path = str_replace($base_path . '/', '', $full_path);

            // Check if directory should be ignored
            if (is_dir($full_path)) {
                $should_ignore = false;
                foreach ($rules['ignore_dirs'] as $ignore) {
                    if (trim($ignore) !== '' && strpos($relative_path, trim($ignore)) !== false) {
                        $should_ignore = true;
                        break;
                    }
                }

                if (!$should_ignore) {
                    $context['structure'][] = $relative_path . '/';
                    $this->scan_directory($base_path, $full_path, $context, $rules);
                }
                continue;
            }

            // Handle Files
            $context['structure'][] = $relative_path;

            $extension = pathinfo($item, PATHINFO_EXTENSION);
            $is_allowed_ext = false;
            foreach ($rules['allowed_exts'] as $ext) {
                if (trim($ext) == $extension) {
                    $is_allowed_ext = true;
                    break;
                }
            }

            if ($is_allowed_ext && filesize($full_path) <= $rules['max_size']) {
                $content = file_get_contents($full_path);
                $context['files_content'][$relative_path] = $content;
            }
        }
    }
}
