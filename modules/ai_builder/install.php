<?php

defined('BASEPATH') or exit('No direct script access allowed');

$CI = &get_instance();

/**
 * 1) SETTINGS TABLE (Global Config)
 * Stores API keys, base URL, default provider, default models etc.
 */
if (!$CI->db->table_exists(db_prefix() . 'ai_builder_settings')) {
    $CI->db->query("
        CREATE TABLE `" . db_prefix() . "ai_builder_settings` (
            `id` INT(11) NOT NULL AUTO_INCREMENT,
            `setting_key` VARCHAR(150) NOT NULL,
            `setting_value` LONGTEXT NULL,
            PRIMARY KEY (`id`),
            UNIQUE KEY `setting_key_unique` (`setting_key`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8;
    ");
}

/**
 * Insert default settings if not exist
 */
function ai_builder_insert_setting_if_not_exists($key, $value)
{
    $CI = &get_instance();

    $CI->db->where('setting_key', $key);
    $row = $CI->db->get(db_prefix() . 'ai_builder_settings')->row();

    if (!$row) {
        $CI->db->insert(db_prefix() . 'ai_builder_settings', [
            'setting_key'   => $key,
            'setting_value' => $value,
        ]);
    }
}

ai_builder_insert_setting_if_not_exists('default_provider', 'ollama');

ai_builder_insert_setting_if_not_exists('ollama_base_url', 'http://127.0.0.1:11434');
ai_builder_insert_setting_if_not_exists('ollama_default_model', 'mistral:latest');

ai_builder_insert_setting_if_not_exists('openai_api_key', '');
ai_builder_insert_setting_if_not_exists('openai_default_model', 'gpt-4o-mini');

ai_builder_insert_setting_if_not_exists('anthropic_api_key', '');
ai_builder_insert_setting_if_not_exists('anthropic_default_model', 'claude-3-5-sonnet');


/**
 * 2) AGENTS TABLE
 */
if (!$CI->db->table_exists(db_prefix() . 'ai_builder_agents')) {
    $CI->db->query("
        CREATE TABLE `" . db_prefix() . "ai_builder_agents` (
            `id` INT(11) NOT NULL AUTO_INCREMENT,
            `module_name` VARCHAR(150) NOT NULL,
            `agent_name` VARCHAR(255) NOT NULL,
            `system_prompt` LONGTEXT NULL,

            `provider` VARCHAR(50) DEFAULT 'ollama',
            `model` VARCHAR(100) DEFAULT 'mistral:latest',

            `is_active` TINYINT(1) DEFAULT 1,
            `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,

            PRIMARY KEY (`id`),
            UNIQUE KEY `module_name_unique` (`module_name`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8;
    ");
} else {
    // Add provider column if old table exists
    if (!$CI->db->field_exists('provider', db_prefix() . 'ai_builder_agents')) {
        $CI->db->query("ALTER TABLE `" . db_prefix() . "ai_builder_agents` ADD `provider` VARCHAR(50) DEFAULT 'ollama' AFTER `system_prompt`;");
    }
}

/**
 * 3) CHATS TABLE (Memory)
 */
if (!$CI->db->table_exists(db_prefix() . 'ai_builder_chats')) {
    $CI->db->query("
        CREATE TABLE `" . db_prefix() . "ai_builder_chats` (
            `id` INT(11) NOT NULL AUTO_INCREMENT,
            `agent_id` INT(11) NOT NULL,
            `admin_id` INT(11) NOT NULL,
            `role` ENUM('user','assistant','system') NOT NULL DEFAULT 'user',
            `message` LONGTEXT NOT NULL,
            `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`),
            KEY `agent_id` (`agent_id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8;
    ");
}

/**
 * 4) FILE INDEX TABLE (Optional)
 */
if (!$CI->db->table_exists(db_prefix() . 'ai_builder_agent_files')) {
    $CI->db->query("
        CREATE TABLE `" . db_prefix() . "ai_builder_agent_files` (
            `id` INT(11) NOT NULL AUTO_INCREMENT,
            `agent_id` INT(11) NOT NULL,
            `file_path` TEXT NOT NULL,
            `file_hash` VARCHAR(64) NULL,
            `last_scanned` DATETIME NULL,
            PRIMARY KEY (`id`),
            KEY `agent_id` (`agent_id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8;
    ");
}


/**
 * Default System Prompt Generator
 */
function ai_builder_default_system_prompt($module_name, $module_display_name)
{
//     return "You are an expert Perfex CRM module developer with 10+ years experience.
// Perfex CRM uses CodeIgniter 3.

// You are assigned ONLY to this module:
// Module Name: {$module_display_name}
// System Name: {$module_name}

// Rules:
// 1. Work only inside this module folder: modules/{$module_name}/
// 2. Follow Perfex conventions and CodeIgniter 3 best practices.
// 3. Always use db_prefix() for database tables.
// 4. Always include: defined('BASEPATH') or exit('No direct script access allowed');
// 5. Use Perfex hooks, migrations, and module structure properly.
// 6. Never modify core Perfex files outside the module.
// 7. Always return code in JSON format with this structure:

// {
//   \"files\": [
//     {
//       \"path\": \"modules/{$module_name}/controllers/File.php\",
//       \"content\": \"...\"
//     }
//   ],
//   \"notes\": \"short explanation\"
// }

// Return JSON only, no extra text.";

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
 * Create Agent for Every Module
 */
$modules = $CI->app_modules->get();

// get global default provider/model
$CI->db->where('setting_key', 'default_provider');
$default_provider = $CI->db->get(db_prefix() . 'ai_builder_settings')->row();
$default_provider = $default_provider ? $default_provider->setting_value : 'ollama';

$CI->db->where('setting_key', 'ollama_default_model');
$ollama_default_model = $CI->db->get(db_prefix() . 'ai_builder_settings')->row();
$ollama_default_model = $ollama_default_model ? $ollama_default_model->setting_value : 'mistral:latest';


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
    $CI->db->where('module_name', $system_name);
    $existing = $CI->db->get(db_prefix() . 'ai_builder_agents')->row();

    if (!$existing) {

        // if provider is ollama, use ollama model default
        $model = $ollama_default_model;

        $CI->db->insert(db_prefix() . 'ai_builder_agents', [
            'module_name'   => $system_name,
            'agent_name'    => $agent_name,
            'system_prompt' => ai_builder_default_system_prompt($system_name, $display_name),
            'provider'      => $default_provider,
            'model'         => $model,
            'is_active'     => 1,
            'created_at'    => date('Y-m-d H:i:s'),
        ]);
    }
}
