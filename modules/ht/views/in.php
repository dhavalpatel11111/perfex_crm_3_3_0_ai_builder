<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div id="wrapper">
    <div class="content">
        <div class="row">

            <div class="col-md-12">
                <div class="panel_s">
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-sm-12">
                                <button class="btn btn-info" id="add_in">Add</button>
                            </div>
                            <div class="col-sm-12" style="margin-top: 20px;">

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

    <div class="modal fade" id="in_modal" tabindex="-1" role="dialog" aria-labelledby="imageModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">

                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <h4 class="modal-title add_title"><?php echo _l('add_in'); ?></h4>
                    <h4 class="modal-title edit_title"><?php echo _l('edit_in'); ?></h4>

                </div>
                <div class="modal-body" id="page_count_select_modal_body">
                    <?php echo form_open(admin_url('advanced_support_management/tickets/add_ticket_notification'), ['id' => 'tickets_notification_from']); ?>

                    <div class="col-md-12">
                        <div class="form">
                            <?php
                            $subject = isset($notification_data['subject']) ? $notification_data['subject'] : '';
                            echo render_input('subject', _l('subject'), $subject);
                            ?>
                        </div>
                    </div>

                    <div class="col-md-12" style="margin-top: 15px;">
                        <button class="btn btn-info pull-right" type="submit">Save</button>
                    </div>
                    <?php echo form_close(); ?>

                </div>

                <div class="modal-footer">

                </div>
            </div>
        </div>
    </div>

    <script>
        $(document).on("click", "#add_in", function() {
            $("#in_modal .add_title").show();
            $("#in_modal .edit_title").hide();
            $("#in_modal").modal("show");
            $("#in_modal #hid").val('');
        })

        // appValidateForm($("#category_form"), {
        //     name: "required",
        // });
    </script>

    </body>

    </html>