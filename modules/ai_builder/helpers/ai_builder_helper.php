<?php defined('BASEPATH') or exit('No direct script access allowed');

function check_module_has_agent($module_name)
{
    $CI = &get_instance();
    $agent = $CI->db->get_where(db_prefix() . 'ai_builder_agents', ['module_name' => $module_name])->row();
    return $agent ? true : false;
}

function if_agent_exists_get_module_agent($module_name)
{
    $CI = &get_instance();
    $agent = $CI->db->get_where(db_prefix() . 'ai_builder_agents', ['module_name' => $module_name])->row();
    return $agent;
}

