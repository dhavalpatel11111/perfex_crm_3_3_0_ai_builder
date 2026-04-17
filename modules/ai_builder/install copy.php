<?php

defined('BASEPATH') or exit('No direct script access allowed');

$CI = &get_instance();

/**
 * Create Tables
 */

// 1) Agents Table
if (!$CI->db->table_exists(db_prefix() . 'ai_builder_agents')) {
    $CI->db->query("
        CREATE TABLE `" . db_prefix() . "ai_builder_agents` (
            `id` INT(11) NOT NULL AUTO_INCREMENT,
            `module_name` VARCHAR(150) NOT NULL,
            `agent_name` VARCHAR(255) NOT NULL,
            `system_prompt` LONGTEXT NULL,
            `model` VARCHAR(100) DEFAULT 'mistral',
            `is_active` TINYINT(1) DEFAULT 1,
            `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`),
            UNIQUE KEY `module_name_unique` (`module_name`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8;
    ");
}

// 2) Chats Table (Memory)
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

// 3) Agent Files Table (Optional but useful)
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
    return "You are an expert Perfex CRM module developer with 10+ years experience.
Perfex CRM uses CodeIgniter 3.

You are assigned ONLY to this module:
Module Name: {$module_display_name}
System Name: {$module_name}

Rules:
1. Work only inside this module folder: modules/{$module_name}/
2. Follow Perfex conventions and CodeIgniter 3 best practices.
3. Always use db_prefix() for database tables.
4. Always include: defined('BASEPATH') or exit('No direct script access allowed');
5. Use Perfex hooks, migrations, and module structure properly.
6. Never modify core Perfex files outside the module.
7. Always return code in JSON format with this structure:

{
  \"files\": [
    {
      \"path\": \"modules/{$module_name}/controllers/File.php\",
      \"content\": \"...\"
    }
  ],
  \"notes\": \"short explanation\"
}

Return JSON only, no extra text.";
}


/**
 * Create Agent for Every Module
 */
$modules = $CI->app_modules->get();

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
        $CI->db->insert(db_prefix() . 'ai_builder_agents', [
            'module_name'   => $system_name,
            'agent_name'    => $agent_name,
            'system_prompt' => ai_builder_default_system_prompt($system_name, $display_name),
            'model'         => 'mistral:latest',
            'is_active'     => 1,
            'created_at'    => date('Y-m-d H:i:s'),
        ]);
    }
}
