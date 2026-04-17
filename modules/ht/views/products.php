<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div id="wrapper">
    <div class="content">
        <div class="row">
            <div class="col-sm-12">
                <a href="<?php echo admin_url('ht/add_product'); ?>" class="btn btn-info">Add Product</a>
            </div>

            <div class="col-sm-12" style="margin-top: 15px;">
                <div class="panel_s">
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-sm-12">
                                <?php
                                render_datatable([
                                    _l('#'),
                                    _l('title'),
                                    _l('description'),
                                    _l('sku_code'),
                                    _l('product_type'),
                                    _l('purchase_price'),
                                    _l('selling_price'),
                                    _l('retail_price'),
                                    _l('purchased_stock'),
                                    _l('remain_stock'),
                                    _l('renew_stock'),
                                    _l('purchase_date'),
                                    _l('status'),
                                    _l('options'),
                                ], 'ht_products_table');
                                ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php echo form_close(); ?>
        <div class="btn-bottom-pusher"></div>
    </div>
</div>
<div id="new_version"></div>
<?php init_tail(); ?>

<script>
    initDataTable('.table-ht_products_table', admin_url + 'ht/products_table');
</script>