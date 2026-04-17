<?php
defined('BASEPATH') or exit('No direct script access allowed');
$base_currency = get_base_currency();
$aColumns = [
    db_prefix() . 'ht_product.id as id',
    db_prefix() . 'ht_product.title as title',
    db_prefix() . 'ht_product.description as description',
    db_prefix() . 'ht_product.sku_code as sku_code',
    db_prefix() . 'ht_product_type.name as product_type_name',
    db_prefix() . 'ht_product.purchase_price as purchase_price',
    db_prefix() . 'ht_product.selling_price as selling_price',
    db_prefix() . 'ht_product.retail_price as retail_price',
    db_prefix() . 'ht_product.purchased_stock as purchased_stock',
    db_prefix() . 'ht_product.remain_stock as remain_stock',
    db_prefix() . 'ht_product.renew_stock as renew_stock',
    db_prefix() . 'ht_product.purchase_date as purchase_date',
    db_prefix() . 'ht_product.status as status',
];

$sIndexColumn = 'id';
$sTable       = db_prefix() . 'ht_product';

$join = [
    'LEFT JOIN ' . db_prefix() . 'ht_product_type ON ' . db_prefix() . 'ht_product_type.id = ' . db_prefix() . 'ht_product.product_type',
];

$where = [];

$result = data_tables_init($aColumns, $sIndexColumn, $sTable, $join, [], $where);
$output  = $result['output'];
$rResult = $result['rResult'];

foreach ($rResult as $aRow) {
    $row = [];
    $row[] = $aRow['id'];
    $row[] = $aRow['title'];
    $row[] = $aRow['description'];
    $row[] = $aRow['sku_code'];
    $row[] = $aRow['product_type_name'];
    $row[] = $aRow['purchase_price'];
    $row[] = $aRow['selling_price'];
    $row[] = $aRow['retail_price'];
    $row[] = $aRow['purchased_stock'];
    $row[] = $aRow['remain_stock'];
    $row[] = $aRow['renew_stock'];
    $row[] = _d($aRow['purchase_date']);
    $row[] = $aRow['status'];
    $options = icon_btn(admin_url('ht/edit_product/' . $aRow['id']), 'pencil-square-o');
    $options .= icon_btn('#', 'trash-o', 'btn-danger delete-product', ['data-id' => $aRow['id']]);
    $row[] = $options;
    $output['aaData'][] = $row;
}

return $output;
