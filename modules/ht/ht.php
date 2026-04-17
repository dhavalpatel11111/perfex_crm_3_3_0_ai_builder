<?php
defined('BASEPATH') or exit('No direct script access allowed');
/*
Module Name: HT
Description: HT Module for Perfex CRM
Version: 1.0.0
Requires at least: 1.0.*
Author: Dhaval Patel
*/

define('HT_MODULE_NAME', 'ht');
hooks()->add_action('admin_init', 'ht_module_init_menu_items');
register_activation_hook(HT_MODULE_NAME, 'ht_module_activation_hook');
register_language_files('ht', ['ht']);
$CI = &get_instance();
$CI->load->helper(HT_MODULE_NAME . '/ht');

function ht_module_init_menu_items()
{
    $CI = &get_instance();
    $CI->app_menu->add_sidebar_menu_item('ht', [
        'name'     => _l('ht'),
        'icon'     => 'fa fa-users',
        'position' => 5,
    ]);

    $CI->app_menu->add_sidebar_children_item('ht', [
        'slug'     => 'in',
        'name'     => _l('in'),
        'href'     => admin_url('ht/in'),
        'position' => 1,
    ]);

    $CI->app_menu->add_sidebar_children_item('ht', [
        'slug'     => 'products',
        'name'     => _l('products'),
        'href'     => admin_url('ht/products'),
        'position' => 1,
    ]);

    $CI->app_menu->add_sidebar_children_item('ht', [
        'slug'     => 'settings',
        'name'     => _l('settings'),
        'href'     => admin_url('ht/settings'),
        'position' => 1,
    ]);
}

function ht_module_activation_hook()
{
    $CI = &get_instance();
    require_once(__DIR__ . '/install.php');
}
