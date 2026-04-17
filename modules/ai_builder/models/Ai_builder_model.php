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
            'ollama' => ['mistral:7b','mistral:latest' ,'mistral', 'llama3', 'codellama', 'phi3'],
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

    


}
