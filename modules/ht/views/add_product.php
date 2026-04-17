<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>

<div id="wrapper">
    <div class="content">
        <div class="row">
            <div class="col-sm-12">
                <h4>Add Product</h4>
            </div>
            <div class="col-sm-12">
                <div class="panel_s">
                    <div class="panel-body">
                        <?php echo form_open_multipart(admin_url('ht/product_save'), ['id' => "product_type_form", 'class' => 'dropzone dropzone-manual']); ?>
                        <div class="row">
                            <div class="col-sm-6">
                                <?php
                                echo render_input('title', _l('title'), '', 'text', ['required' => 'required']);
                                ?>
                            </div>
                            <div class="col-sm-6">
                                <?php
                                $product_types_list = get_product_types();
                                echo render_select('product_type', $product_types_list, ['id', 'name'], 'product_type', '', ['required' => 'required']);
                                ?>
                            </div>
                            <div class="col-sm-12">
                                <?php
                                echo render_textarea('description', _l('description'), '', ['required' => 'required']);
                                ?>
                            </div>

                            <div class="col-sm-6">
                                <?php
                                echo render_input('sku_code', _l('sku_code') . _l('sku_code_info'), '', 'text', ['required' => 'required']);
                                ?>
                            </div>

                            <div class="col-sm-6">
                                <?php
                                echo render_input('purchase_date', _l('purchase_date'), '', 'date', ['required' => 'required']);
                                ?>
                            </div>

                            <div class="col-sm-4">
                                <?php
                                echo render_input('purchase_price', _l('purchase_price'), '', 'number', ['required' => 'required']);
                                ?>
                            </div>

                            <div class="col-sm-4">
                                <?php
                                echo render_input('selling_price', _l('selling_price'), '', 'number', ['required' => 'required']);
                                ?>
                            </div>

                            <div class="col-sm-4">
                                <?php
                                echo render_input('retail_price', _l('retail_price'), '', 'number', ['required' => 'required']);
                                ?>
                            </div>

                            <div class="col-sm-4">
                                <?php
                                echo render_input('purchased_stock', _l('purchased_stock'), '', 'number', ['required' => 'required']);
                                ?>
                            </div>
                            <div class="col-sm-4">
                                <?php
                                echo render_input('remain_stock', _l('remain_stock'), '', 'number', ['required' => 'required']);
                                ?>
                            </div>

                            <div class="col-sm-4">
                                <?php
                                echo render_input('renew_stock', _l('renew_stock'), '', 'number', ['required' => 'required']);
                                ?>
                            </div>

                            <div class="col-sm-12">
                                <div id="dropzoneDragArea" class="dz-default dz-message">
                                    <span><?= _l('product_image'); ?></span>
                                </div>
                                <div class="dropzone-previews"></div>
                            </div>

                            <div class="col-sm-12">
                                <div class="text-right">
                                    <button type="submit" class="btn btn-primary">
                                        <?= _l('submit'); ?>
                                    </button>
                                </div>
                            </div>


                        </div>
                        <?php echo form_close(); ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="btn-bottom-pusher"></div>
    </div>
</div>
<div id="new_version"></div>
<?php init_tail(); ?>

<!-- <script>
    appValidateForm($('#product_type_form'), {
        title: 'required',
        product_type: 'required',
        sku_code: 'required',
        purchase_price: 'required',

        selling_price: 'required',
        retail_price: 'required',
        purchased_stock: 'required',
        remain_stock: 'required',
        renew_stock: 'required',
        purchase_date: 'required',
    });

    if ($('#dropzoneDragArea').length > 0) {
        expenseDropzone = new Dropzone("#product_type_form", appCreateDropzoneOptions({
            autoProcessQueue: false,
            clickable: '#dropzoneDragArea',
            previewsContainer: '.dropzone-previews',
            addRemoveLinks: true,
            maxFiles: 5,
            success: function(file, response) {
                response = JSON.parse(response);
                // if (this.getUploadingFiles().length === 0 && this.getQueuedFiles()
                //     .length ===
                //     0) {
                //     window.location.assign(response.url);
                // }
            },
        }));
    }
</script> -->

<script>
    // Perfex form validation
    appValidateForm($('#product_type_form'), {
        title: 'required',
        product_type: 'required',
        sku_code: 'required',
        purchase_price: 'required',
        selling_price: 'required',
        retail_price: 'required',
        purchased_stock: 'required',
        remain_stock: 'required',
        renew_stock: 'required',
        purchase_date: 'required'
    });

    let expenseDropzone;

    if ($('#dropzoneDragArea').length > 0) {

        expenseDropzone = new Dropzone("#product_type_form", appCreateDropzoneOptions({
            autoProcessQueue: false,
            clickable: '#dropzoneDragArea',
            previewsContainer: '.dropzone-previews',
            addRemoveLinks: true,
            maxFiles: 5,
            uploadMultiple: true,
            parallelUploads: 5,

            init: function() {
                let dz = this;

                $('#product_type_form').on('submit', function(e) {
                    e.preventDefault();

                    if (!$('#product_type_form').valid()) {
                        return false;
                    }

                    if (dz.getQueuedFiles().length > 0) {
                        dz.processQueue();
                    } else {
                        submitProductForm();
                    }
                });
            },

            successmultiple: function(files, response) {
                response = JSON.parse(response);

                if (response.success) {
                    alert_float('success', 'Product & images saved successfully');
                    window.location.reload();
                }
            }
        }));
    }

    function submitProductForm() {
        let form = $('#product_type_form')[0];
        let formData = new FormData(form);

        $.ajax({
            url: $('#product_type_form').attr('action'),
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            success: function(response) {
                response = JSON.parse(response);

                if (response.success) {
                    alert_float('success', 'Product saved successfully');
                    window.location.reload();
                }
            }
        });
    }
</script>