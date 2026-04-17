<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div id="wrapper">
    <div class="content">
        <div class="row">
            <div class="col-sm-12">
                <!-- <div class="panel-group" id="ai-configuration-accordion" role="tablist" aria-multiselectable="true">

                    <div class="panel_s">
                        <div class="panel-body">
                            <h4 class="no-margin"><i class="fa fa-cog"></i> Global AI Configuration</h4>
                            <hr class="hr-panel-heading" />

                            <?php echo form_open(admin_url('ai_builder/save_global_settings')); ?>

                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="default_provider">Default Provider for New Agents</label>
                                        <select name="default_provider" class="selectpicker" data-width="100%">
                                            <option value="ollama" <?php echo (isset($ai_settings['default_provider']) && $ai_settings['default_provider'] == 'ollama')
                                                                        ? 'selected' : ''; ?>>Ollama (Local)</option>
                                            <option value="openai" <?php echo (isset($ai_settings['default_provider']) && $ai_settings['default_provider'] == 'openai')
                                                                        ? 'selected' : ''; ?>>OpenAI</option>
                                            <option value="anthropic" <?php echo (isset($ai_settings['default_provider']) && $ai_settings['default_provider'] ==
                                                                            'anthropic') ? 'selected' : ''; ?>>Anthropic (Claude)</option>
                                        </select>
                                    </div>
                                    <hr />
                                </div>

                                <div class="col-md-4">
                                    <div class="well">
                                        <h5><i class="fa fa-server"></i> Ollama (Local)</h5>
                                        <div class="form-group">
                                            <label>Base URL</label>
                                            <input type="text" name="ollama_base_url" class="form-control" value="<?php echo $ai_settings['ollama_base_url'] ??
                                                                                                                        'http://127.0.0.1:11434'; ?>">
                                        </div>
                                        <div class="form-group">
                                            <label>Default Model</label>
                                            <input type="text" name="ollama_default_model" class="form-control" value="<?php echo $ai_settings['ollama_default_model']
                                                                                                                            ?? 'mistral'; ?>">
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="well">
                                        <h5><i class="fa fa-bolt"></i> OpenAI</h5>
                                        <div class="form-group">
                                            <label>API Key</label>
                                            <input type="password" name="openai_api_key" class="form-control" value="<?php echo $ai_settings['openai_api_key'] ?? '';
                                                                                                                        ?>" placeholder="sk-...">
                                        </div>
                                        <div class="form-group">
                                            <label>Default Model</label>
                                            <input type="text" name="openai_default_model" class="form-control" value="<?php echo $ai_settings['openai_default_model']
                                                                                                                            ?? 'gpt-4o-mini'; ?>">
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="well">
                                        <h5><i class="fa fa-brain"></i> Anthropic</h5>
                                        <div class="form-group">
                                            <label>API Key</label>
                                            <input type="password" name="anthropic_api_key" class="form-control" value="<?php echo $ai_settings['anthropic_api_key'] ??
                                                                                                                            ''; ?>" placeholder="x-api-key...">
                                        </div>
                                        <div class="form-group">
                                            <label>Default Model</label>
                                            <input type="text" name="anthropic_default_model" class="form-control" value="<?php echo
                                                                                                                            $ai_settings['anthropic_default_model'] ?? 'claude-3-5-sonnet'; ?>">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="text-right">
                                <button type="submit" class="btn btn-primary">Save Global Settings</button>
                            </div>

                            <?php echo form_close(); ?>
                        </div>
                    </div>
                </div> -->

                <div class="panel-group" id="ai-configuration-accordion" role="tablist" aria-multiselectable="true">
                    <div class="panel_s">
                        <!-- Accordion Header -->
                        <div class="panel-heading" role="tab" id="headingConfig" style="background: #f9fafb;">
                            <h4 class="panel-title">
                                <a role="button" data-toggle="collapse" data-parent="#ai-configuration-accordion" href="#collapseConfig" aria-expanded="false"
                                    aria-controls="collapseConfig" class="display-block">
                                    <i class="fa fa-cog"></i> Global AI Configuration
                                    <span class="pull-right"><i class="fa fa-chevron-down"></i></span>
                                </a>
                            </h4>
                        </div>

                        <!-- Collapsible Content -->
                        <div id="collapseConfig" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingConfig">
                            <div class="panel-body">
                                <?php echo form_open(admin_url('ai_builder/save_global_settings')); ?>

                                <div class="row">
                                    <!-- Provider Selection -->
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="default_provider">Default Provider for New Agents</label>
                                            <select name="default_provider" class="selectpicker" data-width="100%">
                                                <option value="ollama" <?php echo (isset($ai_settings['default_provider']) && $ai_settings['default_provider'] ==
                                                                            'ollama') ? 'selected' : ''; ?>>Ollama (Local)</option>
                                                <option value="openai" <?php echo (isset($ai_settings['default_provider']) && $ai_settings['default_provider'] ==
                                                                            'openai') ? 'selected' : ''; ?>>OpenAI</option>
                                                <option value="anthropic" <?php echo (isset($ai_settings['default_provider']) && $ai_settings['default_provider'] ==
                                                                                'anthropic') ? 'selected' : ''; ?>>Anthropic (Claude)</option>
                                            </select>
                                        </div>
                                        <hr />
                                    </div>

                                    <!-- Ollama Settings -->
                                    <div class="col-md-4">
                                        <div class="well well-sm">
                                            <h5><i class="fa fa-server"></i> Ollama (Local)</h5>
                                            <div class="form-group">
                                                <label>Base URL</label>
                                                <input type="text" name="ollama_base_url" class="form-control" value="<?php echo $ai_settings['ollama_base_url'] ??
                                                                                                                            'http://127.0.0.1:11434'; ?>">
                                            </div>
                                            <div class="form-group">
                                                <label>Default Model</label>
                                                <input type="text" name="ollama_default_model" class="form-control" value="<?php echo
                                                                                                                            $ai_settings['ollama_default_model'] ?? 'mistral'; ?>">
                                            </div>
                                        </div>
                                    </div>

                                    <!-- OpenAI Settings -->
                                    <div class="col-md-4">
                                        <div class="well well-sm">
                                            <h5><i class="fa fa-bolt"></i> OpenAI</h5>
                                            <div class="form-group">
                                                <label>API Key</label>
                                                <input type="password" name="openai_api_key" class="form-control" value="<?php echo $ai_settings['openai_api_key']
                                                                                                                                ?? ''; ?>" placeholder="sk-...">
                                            </div>
                                            <div class="form-group">
                                                <label>Default Model</label>
                                                <input type="text" name="openai_default_model" class="form-control" value="<?php echo
                                                                                                                            $ai_settings['openai_default_model'] ?? 'gpt-4o-mini'; ?>">
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Anthropic Settings -->
                                    <div class="col-md-4">
                                        <div class="well well-sm">
                                            <h5><i class="fa fa-brain"></i> Anthropic</h5>
                                            <div class="form-group">
                                                <label>API Key</label>
                                                <input type="password" name="anthropic_api_key" class="form-control" value="<?php echo
                                                                                                                            $ai_settings['anthropic_api_key'] ?? ''; ?>" placeholder="x-api-key...">
                                            </div>
                                            <div class="form-group">
                                                <label>Default Model</label>
                                                <input type="text" name="anthropic_default_model" class="form-control" value="<?php echo
                                                                                                                                $ai_settings['anthropic_default_model'] ?? 'claude-3-5-sonnet'; ?>">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="text-right">
                                    <button type="submit" class="btn btn-primary">Save Global Settings</button>
                                </div>

                                <?php echo form_close(); ?>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
            <div class="col-sm-12">

                <div class="panel_s">
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-sm-12 mbot15">
                                <?php if (isset($needs_sync) && $needs_sync) : ?>
                                    <div class="alert alert-info">
                                        New modules detected! Please sync to create AI Agents for them.
                                        <a href="<?php echo admin_url('ai_builder/sync_modules'); ?>" class="btn btn-primary pull-right" style="margin-top:-5px;">
                                            Sync Agents Now
                                        </a>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="col-sm-3">
                                <ul class="nav navbar-pills navbar-pills-flat nav-tabs nav-stacked">
                                    <?php
                                    foreach ($system_modules as $module) {
                                        if (isset($module['headers']) && !empty($module['headers']) && isset($module['headers']['module_name'])) {
                                            if ($module['system_name'] == 'ai_builder') {
                                                continue;
                                            }
                                            if (!check_module_has_agent($module['system_name'])) {
                                                continue;
                                            }
                                    ?>
                                            <li style="display: flex; justify-content: space-between; align-items: center; margin-right: 10px;" class="<?php echo isset($agent) && $agent->module_name == $module['system_name'] ? 'active' : ''; ?>">
                                                <a href="<?php echo admin_url('ai_builder/settings?module=' . $module['system_name']); ?>">
                                                    <?php echo $module['headers']['module_name']; ?>
                                                </a>
                                                <?php
                                                if ($module['activated'] == 0) {
                                                    echo '<i class="fa fa-exclamation-circle text-danger" title="This module is inactive"></i>';
                                                }
                                                ?>

                                            </li>
                                    <?php }
                                    }
                                    ?>
                                </ul>
                            </div>
                            <div class="col-sm-9">
                                <?php
                                if (isset($agent)) {
                                    $this->load->view('agent_chat_view', ['agent' => $agent]);
                                } else {
                                ?>
                                    <div class="alert alert-info">
                                        <?php echo _l('select_a_module_to_view_its_agent_settings'); ?>
                                    </div>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <div id="new_version"></div>
            <?php init_tail(); ?>

            <script>
                $(function() {

                    $('#sync_modules').on('click', function() {
                        $.post(admin_url + 'ai_builder/sync_modules', function(response) {
                            response = JSON.parse(response);
                            if (response.success) {
                                alert('Modules synced successfully');
                                location.reload();
                            } else {
                                alert('Error syncing modules');
                            }
                        });
                    });

                    // $(document).on('click', '#edit_agent', function() {
                    //     var agent_id = $(this).data('agent_id');
                    //     // open modal to edit agent setting like prompt and model and other thing
                    //     $('#edit_module_agent_modal').remove();
                    //     $.get(admin_url + 'ai_builder/agent_modal?agent_id=' + agent_id, function(response) {
                    //         $('body').append(response);
                    //         $('#edit_module_agent_modal').modal('show');
                    //     });
                    // });

                });

                $(function() {
                    // 1. When Edit button is clicked
                    $('.edit-agent-btn').on('click', function() {
                        var id = $(this).data('agent_id');

                        $.get(admin_url + 'ai_builder/get_agent_details/' + id, function(response) {
                            var agent = JSON.parse(response);

                            // Populate basic fields
                            $('#agent_id').val(agent.id);
                            $('#agent_name').val(agent.agent_name);
                            $('#modal_agent_name_title').text(agent.agent_name);
                            $('#is_active').prop('checked', agent.is_active == 1);

                            // Set Provider and Trigger Model Load
                            $('#provider_select').selectpicker('val', agent.provider);
                            updateModelList(agent.provider, agent.model);

                            // Set TinyMCE Content
                            if (tinymce.get('system_prompt')) {
                                tinymce.get('system_prompt').setContent(agent.system_prompt);
                            } else {
                                $('#system_prompt').val(agent.system_prompt);
                            }

                            $('#edit_agent_modal').modal('show');
                        });
                    });

                    // 2. Handle Provider Change
                    $('#provider_select').on('change', function() {
                        var provider = $(this).val();
                        updateModelList(provider);
                    });

                    function updateModelList(provider, selectedModel = null) {
                        $.get(admin_url + 'ai_builder/get_models_for_provider/' + provider, function(response) {
                            var models = JSON.parse(response);
                            var $modelSelect = $('#model_select');
                            $modelSelect.empty();

                            $.each(models, function(i, model) {
                                var selected = (model === selectedModel) ? 'selected' : '';
                                $modelSelect.append('<option value="' + model + '" ' + selected + '>' + model + '</option>');
                            });
                        });
                    }
                });

                $(function() {
                    var chatContainer = $('#chat-container');
                    var chatInput = $('#chat-input');
                    var sendBtn = $('#send-btn');
                    var agent_id = '<?php echo $agent->id; ?>';

                    // Scroll to bottom of chat
                    function scrollToBottom() {
                        if (chatContainer.length > 0) {
                            chatContainer.scrollTop(chatContainer[0].scrollHeight);
                        }
                    }
                    scrollToBottom();

                    // Handle Send Button Click
                    sendBtn.on('click', function() {
                        var message = chatInput.val().trim();
                        if (message === '') return;

                        // Append User Message to UI immediately
                        appendMessage('user', message);
                        chatInput.val('');
                        $('#no-messages-note').remove();
                        scrollToBottom();

                        // Show loading state
                        sendBtn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Thinking...');

                        // AJAX to send to your controller
                        $.post(admin_url + 'ai_builder/send_message', {
                            agent_id: agent_id,
                            message: message,
                            // CSRF protection for Perfex
                            '<?php echo $this->security->get_csrf_token_name(); ?>': '<?php echo $this->security->get_csrf_hash(); ?>'
                        }).done(function(response) {
                            try {
                                response = JSON.parse(response);
                                if (response.success) {
                                    appendMessage('assistant', response.ai_message);
                                } else {
                                    alert_float('danger', response.error || 'Failed to get response');
                                }
                            } catch (e) {
                                console.error('Response is not valid JSON:', response);
                                alert_float('danger', 'Server returned invalid response');
                            }
                        }).fail(function(xhr) {
                            alert_float('danger', 'Server Error: ' + xhr.statusText);
                        }).always(function() {
                            sendBtn.prop('disabled', false).html('<i class="fa fa-paper-plane"></i> Send');
                            scrollToBottom();
                        });
                    });

                    // Handle Enter key to send
                    chatInput.on('keypress', function(e) {
                        if (e.which == 13 && !e.shiftKey) {
                            e.preventDefault();
                            sendBtn.click();
                        }
                    });

                    // function appendMessage(role, text) {
                    //     var now = new Date().toLocaleString();
                    //     var html = '<div class="chat-message ' + role + '">' +
                    //         '<div class="message-content">' + escapeHtml(text).replace(/\n/g, "<br>") + '</div>' +
                    //         '<span class="time">' + now + '</span>' +
                    //         '</div>';
                    //     chatContainer.append(html);
                    // }

                    1
                    function appendMessage(role, text) {
                        var displayBody = text;

                        // Check if the message is the JSON format we expect
                        try {
                            var json = JSON.parse(text);
                            if (json.notes) {
                                displayBody = json.notes; // Only show the 'notes' to the user in the chat bubble

                                // If there are files, you could eventually show a "Code Generated" alert here
                                if (json.files && json.files.length > 0) {
                                    displayBody += '<br><br><div class="alert alert-success">AI has generated ' + json.files.length + ' file(s).</div>';
                                }
                            }
                        } catch (e) {
                            // If it's not JSON, just show the raw text
                            displayBody = text;
                        }

                        var now = new Date().toLocaleString();
                        var html = '<div class="chat-message ' + role + '">' +
                            '<div class="message-content">' + displayBody.replace(/\n/g, "<br>") + '</div>' +
                            '<span class="time">' + now + '</span>' +
                            '</div>';
                        $('#chat-container').append(html);
                    }

                    function escapeHtml(text) {
                        var map = {
                            '&': '&amp;',
                            '<': '&lt;',
                            '>': '&gt;',
                            '"': '&quot;',
                            "'": '&#039;'
                        };
                        return text.replace(/[&<>"']/g, function(m) {
                            return map[m];
                        });
                    }
                });
            </script>