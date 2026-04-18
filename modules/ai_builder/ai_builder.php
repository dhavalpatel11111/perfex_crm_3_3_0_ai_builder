<?php

defined('BASEPATH') or exit('No direct script access allowed');

/*
Module Name: AI Builder
Description: Transform your Perfex CRM into a coding powerhouse with AI Agents for every module.
Version: 1.0.0
Requires at least: 3.3.0
*/

define('AI_BUILDER_MODULE_NAME', 'ai_builder');

$CI = &get_instance();

/**
 * Register activation hook
 */
register_activation_hook(AI_BUILDER_MODULE_NAME, 'ai_builder_activation_hook');

function ai_builder_activation_hook()
{
    $CI = &get_instance();
    require_once(__DIR__ . '/install.php');
}

/**
 * Register language files
 */
register_language_files(AI_BUILDER_MODULE_NAME, [AI_BUILDER_MODULE_NAME]);

/**
 * Add Menu Item
 */
hooks()->add_action('admin_init', 'ai_builder_init_menu_items');

function ai_builder_init_menu_items()
{
    if (is_admin()) {
        $CI = &get_instance();
        $CI->app_menu->add_setup_menu_item('ai-builder', [
            'name'     => 'AI Builder',
            'href'     => admin_url('ai_builder/settings'),
            'position' => 65,
            'icon'     => 'fa fa-magic',
        ]);
    }
}

/**
 * Helper to check agent status
 */
require_once(__DIR__ . '/helpers/ai_builder_helper.php');
