<?php

defined('BASEPATH') or exit('No direct script access allowed');

/*
Module Name: Ai Builder
Description: Ai Builder by Palladium Hub
Version: 1.0.0
Author: Palladium Hub
Author URI: https://palladiumhub.com
*/

define('AI_BUILDER_MODULE_NAME', 'ai_builder');
hooks()->add_action('admin_init', 'ai_builder_module_init_menu_items');
register_activation_hook(AI_BUILDER_MODULE_NAME, 'ai_builder_module_activation_hook');
register_language_files('ai_builder', ['ai_builder']);
$CI = &get_instance();
$CI->load->helper(AI_BUILDER_MODULE_NAME . '/ai_builder');


function ai_builder_module_init_menu_items()
{
    $CI = &get_instance();
    if (!is_admin()) {
        return;
    }
    $CI->app_menu->add_sidebar_menu_item('ai_builder', [
        'name'     => _l('ai_builder'),
        'icon'     => 'fa fa-users',
        'position' => 5,
    ]);

    $CI->app_menu->add_sidebar_children_item('ai_builder', [
        'slug'     => 'settings',
        'name'     => _l('settings'),
        'href'     => admin_url('ai_builder/settings'),
        'position' => 1,
    ]);
}

function ai_builder_module_activation_hook()
{
    $CI = &get_instance();
    require_once(__DIR__ . '/install.php');
}
