<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>

<style>
    /* Settings Page Specific Styles */
    .ai-settings-container { margin-top: 20px; }
    .module-sidebar { background: #fff; border-radius: 12px; border: 1px solid #e2e8f0; padding: 20px; min-height: 650px; }
    .module-sidebar .nav-pills > li > a { border-radius: 8px; margin-bottom: 8px; padding: 12px 15px; color: #64748b; transition: all 0.2s; display: flex; justify-content: space-between; align-items: center; font-weight: 500; }
    .module-sidebar .nav-pills > li.active > a { background-color: #f1f5f9; color: #2563eb; font-weight: 700; border-left: 4px solid #2563eb; }
    .config-panel { margin-bottom: 20px; border: 1px solid #e2e8f0; border-radius: 12px; overflow: hidden; }
    .config-panel .panel-heading { background: #f8fafc !important; padding: 15px 20px; border-bottom: 1px solid #e2e8f0; }
    .well-custom { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 15px; height: 100%; }
</style>

<div id="wrapper">
    <div class="content">
        <div class="row ai-settings-container">
            <!-- Configuration Sections -->
            <div class="col-md-12">
                <!-- Global Config -->
                <div class="panel-group config-panel" id="ai-configuration-accordion">
                    <div class="panel_s no-margin">
                        <div class="panel-heading"><h4 class="panel-title"><a role="button" data-toggle="collapse" href="#collapseConfig" class="collapsed"><i class="fa fa-cog"></i> Global AI Configuration <i class="fa fa-chevron-down pull-right"></i></a></h4></div>
                        <div id="collapseConfig" class="panel-collapse collapse">
                            <div class="panel-body">
                                <?php echo form_open(admin_url('ai_builder/save_global_settings')); ?>
                                <div class="row">
                                    <div class="col-md-12"><div class="form-group"><label>Default Provider</label><select name="default_provider" class="selectpicker" data-width="100%"><option value="ollama" <?php echo ($ai_settings['default_provider'] ?? '') == 'ollama' ? 'selected' : ''; ?>>Ollama (Local)</option><option value="openai" <?php echo ($ai_settings['default_provider'] ?? '') == 'openai' ? 'selected' : ''; ?>>OpenAI</option><option value="anthropic" <?php echo ($ai_settings['default_provider'] ?? '') == 'anthropic' ? 'selected' : ''; ?>>Anthropic (Claude)</option></select></div></div>
                                    <div class="col-md-4"><div class="well-custom"><h5>Ollama (Local)</h5><input type="text" name="ollama_base_url" class="form-control mbot10" value="<?php echo $ai_settings['ollama_base_url'] ?? 'http://127.0.0.1:11434'; ?>"><input type="text" name="ollama_default_model" class="form-control" value="<?php echo $ai_settings['ollama_default_model'] ?? 'mistral'; ?>"></div></div>
                                    <div class="col-md-4"><div class="well-custom"><h5>OpenAI</h5><input type="password" name="openai_api_key" class="form-control mbot10" value="<?php echo $ai_settings['openai_api_key'] ?? ''; ?>" placeholder="API Key"><input type="text" name="openai_default_model" class="form-control" value="<?php echo $ai_settings['openai_default_model'] ?? 'gpt-4o-mini'; ?>"></div></div>
                                    <div class="col-md-4"><div class="well-custom"><h5>Anthropic</h5><input type="password" name="anthropic_api_key" class="form-control mbot10" value="<?php echo $ai_settings['anthropic_api_key'] ?? ''; ?>" placeholder="API Key"><input type="text" name="anthropic_default_model" class="form-control" value="<?php echo $ai_settings['anthropic_default_model'] ?? 'claude-3-5-sonnet'; ?>"></div></div>
                                </div>
                                <div class="text-right mtop15"><button type="submit" class="btn btn-primary">Save Settings</button></div>
                                <?php echo form_close(); ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Scanning Rules -->
                <div class="panel-group config-panel" id="ai-scanning-accordion">
                    <div class="panel_s no-margin">
                        <div class="panel-heading"><h4 class="panel-title"><a role="button" data-toggle="collapse" href="#collapseScanning" class="collapsed"><i class="fa fa-eye"></i> Scanning Rules (The "Eyes") <i class="fa fa-chevron-down pull-right"></i></a></h4></div>
                        <div id="collapseScanning" class="panel-collapse collapse">
                            <div class="panel-body">
                                <?php echo form_open(admin_url('ai_builder/save_global_settings')); ?>
                                <div class="row">
                                    <div class="col-md-4"><label>Max File Size (KB)</label><input type="number" name="scan_max_file_size" class="form-control" value="<?php echo $ai_settings['scan_max_file_size'] ?? '300'; ?>"></div>
                                    <div class="col-md-4"><label>Allowed Extensions</label><input type="text" name="scan_allowed_extensions" class="form-control" value="<?php echo $ai_settings['scan_allowed_extensions'] ?? 'php,js,css,sql,json'; ?>"></div>
                                    <div class="col-md-4"><label>Ignore Directories</label><input type="text" name="scan_ignore_directories" class="form-control" value="<?php echo $ai_settings['scan_ignore_directories'] ?? 'node_modules,vendor,.git'; ?>"></div>
                                </div>
                                <div class="text-right mtop15"><button type="submit" class="btn btn-primary">Save Rules</button></div>
                                <?php echo form_close(); ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar and Chat Area -->
            <div class="col-md-3">
                <div class="module-sidebar">
                    <h5 class="mbot15">Modules</h5>
                    <ul class="nav nav-pills nav-stacked">
                        <?php foreach ($system_modules as $module) {
                            if ($module['system_name'] == 'ai_builder') continue;
                            if (!check_module_has_agent($module['system_name'])) continue;
                            $isActive = isset($agent) && $agent->module_name == $module['system_name'];
                        ?>
                            <li class="<?php echo $isActive ? 'active' : ''; ?>">
                                <a href="<?php echo admin_url('ai_builder/settings?module=' . $module['system_name']); ?>">
                                    <span><?php echo $module['headers']['module_name']; ?></span>
                                    <?php if ($module['activated'] == 0) echo '<i class="fa fa-pause-circle text-warning"></i>'; ?>
                                </a>
                            </li>
                        <?php } ?>
                    </ul>
                </div>
            </div>

            <div class="col-md-9">
                <?php if (isset($agent)) { $this->load->view('agent_chat_view', ['agent' => $agent]); } else { ?>
                    <div class="panel_s"><div class="panel-body text-center" style="padding:100px;"><h4>Select a module to start building</h4></div></div>
                <?php } ?>
            </div>
        </div>
    </div>
</div>

<?php init_tail(); ?>

<script>
    var fileStorage = {};
    var currentReviewMsgId = null;

    $(function() {
        var activeModule = '<?php echo $agent->module_name ?? ""; ?>';
        var agent_id = '<?php echo $agent->id ?? ""; ?>';
        var chatContainer = $('#chat-container');
        var chatInput = $('#chat-input');
        var sendBtn = $('#send-btn');
        var typingIndicator = $('#ai-typing');

        function scrollToBottom() { if (chatContainer.length) chatContainer.scrollTop(chatContainer[0].scrollHeight); }
        scrollToBottom();

        // Task Upload
        $('#task-upload').on('change', function() {
            var file = this.files[0]; if (!file) return;
            var formData = new FormData();
            formData.append('file', file);
            formData.append('agent_id', agent_id);
            formData.append('<?php echo $this->security->get_csrf_token_name(); ?>', '<?php echo $this->security->get_csrf_hash(); ?>');

            typingIndicator.show(); scrollToBottom();
            $.ajax({
                url: admin_url + 'ai_builder/upload_task',
                type: 'POST', data: formData, processData: false, contentType: false,
                success: function(res) {
                    res = JSON.parse(res);
                    if (res.success) {
                        alert_float('success', res.message);
                        appendMessage('assistant', "Mission document indexed: **" + file.name + "**. I am ready. Should I provide a plan?");
                    }
                    typingIndicator.hide(); scrollToBottom();
                }
            });
        });

        // Review & Apply
        $(document).on('click', '.btn-review-code', function() {
            currentReviewMsgId = $(this).closest('.chat-message').data('id');
            var files = fileStorage[currentReviewMsgId];
            var $list = $('#review-files-list').empty();
            $.each(files, function(i, f) {
                $list.append('<div class="file-review-item mbot20">' +
                    '<div class="code-header"><span><i class="fa fa-file"></i> '+f.path+'</span>' +
                    '<button class="btn btn-default btn-xs copy-code-btn"><i class="fa fa-copy"></i> Copy</button></div>' +
                    '<pre class="code-preview-pre">'+escapeHtml(f.content)+'</pre></div>');
            });
            $('#review_changes_modal').modal('show');
        });

        $(document).on('click', '.copy-code-btn', function() {
            var code = $(this).closest('.file-review-item').find('pre').text();
            var $temp = $("<textarea>"); $("body").append($temp); $temp.val(code).select();
            document.execCommand("copy"); $temp.remove();
            alert_float('success', 'Code copied to clipboard');
        });

        $('#apply-changes-btn').on('click', function() {
            var files = fileStorage[currentReviewMsgId]; if (!files) return;
            var $btn = $(this).prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Applying...');
            $.post(admin_url + 'ai_builder/apply_changes', {
                module_name: activeModule, files: files,
                '<?php echo $this->security->get_csrf_token_name(); ?>': '<?php echo $this->security->get_csrf_hash(); ?>'
            }).done(function(res) {
                res = JSON.parse(res);
                if (res.success) {
                    alert_float('success', res.message);
                    $('#review_changes_modal').modal('hide');
                    if (res.has_migration && confirm('Run migrations?')) runMigration();
                }
            }).always(function() { $btn.prop('disabled', false).html('Apply Changes & Backup'); });
        });

        // Management Actions
        $(document).on('click', '.clear-knowledge-btn', function() {
            if (!confirm('This will wipe the indexed mission documents. Continue?')) return;
            $.get(admin_url + 'ai_builder/clear_knowledge/' + agent_id, function(res) {
                res = JSON.parse(res);
                if (res.success) alert_float('success', res.message);
            });
        });

        function runMigration() {
            $.post(admin_url + 'ai_builder/run_module_migration/' + activeModule, {
                '<?php echo $this->security->get_csrf_token_name(); ?>': '<?php echo $this->security->get_csrf_hash(); ?>'
            }).done(function(res) {
                res = JSON.parse(res);
                alert_float(res.success ? 'success' : 'danger', res.message || res.error);
            });
        }

        // Send Message
        sendBtn.on('click', function() {
            var msg = chatInput.val().trim(); if (!msg) return;
            appendMessage('user', msg); chatInput.val('').css('height', 'auto');
            typingIndicator.show(); scrollToBottom(); sendBtn.prop('disabled', true);
            $.post(admin_url + 'ai_builder/send_message', {
                agent_id: agent_id, message: msg,
                '<?php echo $this->security->get_csrf_token_name(); ?>': '<?php echo $this->security->get_csrf_hash(); ?>'
            }).done(function(res) {
                res = JSON.parse(res);
                if (res.success) appendMessage('assistant', res.ai_message);
                else alert_float('danger', res.error);
            }).always(function() { typingIndicator.hide(); sendBtn.prop('disabled', false); scrollToBottom(); });
        });

        chatInput.on('keydown', function(e) { if (e.which == 13 && !e.shiftKey) { e.preventDefault(); sendBtn.click(); } });

        function appendMessage(role, text) {
            var id = 'msg_' + Date.now();
            var displayBody = text;
            try {
                var json = JSON.parse(text);
                if (json.notes) {
                    displayBody = json.notes;
                    if (json.files && json.files.length > 0) {
                        fileStorage[id] = json.files;
                        displayBody += '<div class="ai-file-alert"><span>'+json.files.length+' updates ready</span><button class="btn-review-code">Review</button></div>';
                    }
                }
            } catch (e) {}
            var html = '<div class="chat-message ' + role + '" data-id="'+id+'"><div class="message-content">' + 
                (role === 'user' ? escapeHtml(displayBody) : displayBody).replace(/\n/g, "<br>") + '</div></div>';
            chatContainer.append(html);
        }

        function escapeHtml(t) { return t.replace(/[&<>"']/g, function(m) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' }[m]; }); }

        // History Processing
        $('.chat-message.assistant').each(function() {
            var text = $(this).find('.message-content').text();
            var id = $(this).data('id') || 'msg_' + Math.random();
            $(this).attr('data-id', id);
            try { var json = JSON.parse(text); if (json.files) fileStorage[id] = json.files; } catch(e) {}
        });

        $('.edit-agent-btn').on('click', function() {
            var id = $(this).data('agent_id');
            $.get(admin_url + 'ai_builder/get_agent_details/' + id, function(res) {
                var a = JSON.parse(res);
                $('#agent_id').val(a.id); $('#agent_name').val(a.agent_name);
                $('#is_active').prop('checked', a.is_active == 1);
                $('#provider_select').selectpicker('val', a.provider);
                updateModelList(a.provider, a.model);
                if (tinymce.get('system_prompt')) tinymce.get('system_prompt').setContent(a.system_prompt);
                $('#edit_agent_modal').modal('show');
            });
        });

        $('#provider_select').on('change', function() { updateModelList($(this).val()); });

        function updateModelList(provider, selectedModel = null) {
            $.get(admin_url + 'ai_builder/get_models_for_provider/' + provider, function(res) {
                var models = JSON.parse(res);
                var $s = $('#model_select').empty();
                $.each(models, function(i, m) { $s.append('<option value="'+m+'" '+(m===selectedModel?'selected':'')+'>'+m+'</option>'); });
            });
        }
    });
</script>
