<?php
defined('BASEPATH') or exit('No direct script access allowed');
// }
$CI = &get_instance();

if (!$CI->db->table_exists(db_prefix() . 'ht_product_type')) {
  $CI->db->query('CREATE TABLE `' . db_prefix() . "ht_product_type` (
      `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
      `name` varchar(255) NULL,
      PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=" . $CI->db->char_set . ';');
}

if (!$CI->db->table_exists(db_prefix() . 'ht_product')) {
  $CI->db->query('CREATE TABLE `' . db_prefix() . "ht_product` (
      `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
      `product_type` int(11) NULL,
      `title` varchar(255) NULL,
      `description` text NULL,
      `sku_code` varchar(255) NULL,
      `purchase_price` int(11) NULL,
      `selling_price` int(11) NULL,
      `retail_price` int(11) NULL,
      `purchased_stock` int(11) NULL,
      `remain_stock` int(11) NULL,
      `renew_stock` int(11) NULL,
      `purchase_date` date NULL,
      `status` varchar(50) NULL,
      PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=" . $CI->db->char_set . ';');
}

if (!$CI->db->table_exists(db_prefix() . 'ht_product_files')) {
  $CI->db->query('CREATE TABLE `' . db_prefix() . "ht_product_files` (
      `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
      `product_id` int(11) NULL,
      `image` varchar(255) NULL,
      PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=" . $CI->db->char_set . ';');
}


if (!$CI->db->field_exists('code', db_prefix() . 'ht_product_type')) {
  $CI->db->query('ALTER TABLE `' . db_prefix() . "ht_product_type`
    ADD COLUMN `code` varchar(255) NULL
  ;");
}
