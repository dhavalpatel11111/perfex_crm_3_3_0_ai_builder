<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div id="wrapper">
    <div class="content">
        <div class="row">
            <div class="col-md-3">
                <ul class="nav navbar-pills navbar-pills-flat nav-tabs nav-stacked">
                    <?php
                    foreach ($tab as $group) {

                    ?>
                        <li<?php if ($i == 0) {
                                echo " class='active'";
                            } ?>>
                            <a href="<?php echo admin_url('ht/settings?group=' . $group); ?>" data-group="<?php echo html_entity_decode($group); ?>">
                                <?php echo _l($group); ?></a>
                            </li>
                        <?php $i++;
                    } ?>
                </ul>
            </div>
            <div class="col-md-9">
                <div class="panel_s">
                    <div class="panel-body">
                        <?php $this->load->view($tabs['view']); ?>
                    </div>
                </div>
            </div>
            <div class="clearfix"></div>
        </div>
        <?php echo form_close(); ?>
        <div class="btn-bottom-pusher"></div>
    </div>
</div>
<div id="new_version"></div>
<?php init_tail(); ?>

<script>
    // product type js 
    $(document).on('click', '#product_type_btn', function() {
        $('#product_type_modal').modal('show');
        $('#hid').val('');
        $('#name').val('');
        $('#product_type_modal .add-title').show();
        $('#product_type_modal .edit-title').hide();
    });

    $(document).on('click', '.edit_product_type', function() {
        var id = $(this).data('id');
        $('#product_type_modal').modal('show');
        $('#hid').val(id);
        $('#product_type_modal .add-title').hide();
        $('#product_type_modal .edit-title').show();

        // Fetch existing data using AJAX
        $.ajax({
            url: admin_url + 'ht/get_product_type/' + id,
            method: 'GET',
            dataType: 'json',
            success: function(response) {
                if (response) {
                    $('#name').val(response.name);
                }
            }
        });
    });
    // product type js 
</script>

</body>

</html>