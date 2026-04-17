<div class="row">
    <div class="col-sm-12" style="margin-bottom: 10px;">
        <h4><?php echo _l('product_type'); ?></h4>
    </div>
    <div class="col-sm-12">
        <button class="btn btn-info" id="product_type_btn">Add</button>
    </div>

    <div class="col-sm-12" style="margin-top: 15px;">
        <table class="table table-bordered dt-table dt-inline dataTable no-footer">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Code</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if (isset($product_type_data) && !empty($product_type_data)) {
                    foreach ($product_type_data as $row) { ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td><?php echo $row['name']; ?></td>
                            <td><?php echo $row['code']; ?></td>
                            <td>

                                <button class="edit_product_type" data-id="<?php echo $row['id']; ?>" style="border: none; background: none;">
                                    <i class="fa fa-edit"></i>
                                </button>
                                <a href="<?php echo admin_url('ht/delete_product_type/' . $row['id']); ?>" class="_delete " style="border: none; background: none;">
                                    <i class="fa-regular fa-trash-can fa-lg" style="color: red;"></i>
                                </a>

                            </td>
                        </tr>
                <?php }
                }
                ?>

            </tbody>
        </table>
    </div>

    <div class="modal fade" id="product_type_modal" tabindex="-1" role="dialog">
        <div class="modal-dialog">
            <div class="modal-content width-100">
                <?php echo form_open_multipart(admin_url('ht/add_product_type'), ['id' => "product_type_form"]); ?>
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title">
                        <span class="add-title">Add Product Type</span>
                        <span class="edit-title">Edit Product Type</span>
                    </h4>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <input type="hidden" id="hid" name="hid">
                        <div class="col-md-12">
                            <?php
                            echo render_input('name', _l('name'));
                            ?>
                        </div>

                        <div class="col-md-12">
                            <?php
                            echo render_input('code', _l('code'));
                            ?>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal"><?php echo _l('close'); ?></button>
                    <button type="submit" class="btn btn-info"><?php echo _l('submit'); ?></button>
                </div>
                <?php echo form_close(); ?>
            </div>
        </div>
    </div>
</div>