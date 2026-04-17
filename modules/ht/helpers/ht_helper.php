<?php

function get_product_types()
{
	$CI = &get_instance();
	$CI->db->select('*');
	$CI->db->from(db_prefix() . 'ht_product_type');
	$query = $CI->db->get();
	return $query->result_array();
}
