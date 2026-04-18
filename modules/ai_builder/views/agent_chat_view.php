<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<style>
    /* Modern Chat UI Improvements */
    .ai-builder-chat-wrapper {
        display: flex;
        flex-direction: column;
        height: 650px;
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        border: 1px solid #e2e8f0;
        overflow: hidden;
    }

    .agent-header {
        padding: 15px 20px;
        background: #ffffff;
        border-bottom: 1px solid #f1f5f9;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .agent-header h4 {
        margin: 0;
        font-weight: 700;
        color: #0f172a;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    #chat-container {
        flex: 1;
        overflow-y: auto;
        padding: 25px;
        background: #f8fafc;
        display: flex;
        flex-direction: column;
        gap: 15px;
    }

    .chat-message {
        max-width: 85%;
        padding: 12px 18px;
        border-radius: 16px;
        font-size: 14px;
        line-height: 1.6;
        position: relative;
    }

    .chat-message.user {
        align-self: flex-end;
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        color: white;
        border-bottom-right-radius: 4px;
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.2);
    }

    .chat-message.assistant {
        align-self: flex-start;
        background: #ffffff;
        color: #334155;
        border-bottom-left-radius: 4px;
        border: 1px solid #e2e8f0;
    }

    /* Typing Indicator Animation */
    .typing-indicator {
        display: none;
        align-self: flex-start;
        background: #ffffff;
        padding: 12px 18px;
        border-radius: 16px;
        border-bottom-left-radius: 4px;
        border: 1px solid #e2e8f0;
        margin-bottom: 15px;
    }

    .typing-indicator span {
        height: 8px; width: 8px; float: left; margin: 0 1px;
        background-color: #94a3b8; display: block; border-radius: 50%; opacity: 0.4;
    }

    .typing-indicator span:nth-of-type(1) { animation: 1s blink infinite 0.33s; }
    .typing-indicator span:nth-of-type(2) { animation: 1s blink infinite 0.66s; }
    .typing-indicator span:nth-of-type(3) { animation: 1s blink infinite 0.99s; }

    @keyframes blink { 50% { opacity: 1; } }

    .chat-footer {
        padding: 20px;
        background: #fff;
        border-top: 1px solid #f1f5f9;
        display: flex; gap: 10px; align-items: center;
    }

    #chat-input {
        flex: 1; border: 1px solid #e2e8f0; border-radius: 8px;
        padding: 12px 15px; background: #fcfdfe; resize: none;
        min-height: 48px; max-height: 200px;
    }

    .btn-chat-action {
        width: 48px; height: 48px; border-radius: 8px;
        display: flex; align-items: center; justify-content: center;
        border: 1px solid #e2e8f0; background: #fff; color: #64748b;
        transition: all 0.2s;
    }

    .btn-chat-action:hover { background: #f8fafc; color: #2563eb; border-color: #cbd5e1; }
    .btn-chat-send { background: #2563eb; color: #fff; border: none; }
    .btn-chat-send:hover { background: #1d4ed8; color: #fff; }

    /* File Alert & Review Button */
    .ai-file-alert {
        margin-top: 12px; padding: 15px; background: #f0fdf4;
        border: 1px solid #bbf7d0; border-radius: 10px;
        display: flex; justify-content: space-between; align-items: center;
    }

    .btn-review-code {
        background: #10b981; color: white; border: none;
        padding: 8px 16px; border-radius: 6px; font-weight: 600;
        font-size: 13px; transition: all 0.2s;
    }

    .btn-review-code:hover { background: #059669; transform: translateY(-1px); }

    .code-preview-pre {
        background: #1e293b; color: #e2e8f0; padding: 15px;
        margin: 0; font-family: 'Fira Code', 'Consolas', monospace;
        font-size: 13px; line-height: 1.5; max-height: 400px;
        overflow-y: auto; border-radius: 8px;
    }

    .code-header {
        display: flex; justify-content: space-between; align-items: center;
        margin-bottom: 5px; color: #475569; font-size: 12px; font-weight: 600;
    }
</style>

<div class="ai-builder-chat-wrapper">
    <div class="agent-header">
        <div>
            <h4>
                <i class="fa fa-robot text-primary"></i> 
                <span><?php echo $agent->agent_name; ?></span>
            </h4>
            <small class="text-muted">Expert for <strong><?php echo $agent->module_name; ?></strong></small>
        </div>
        <div class="agent-status">
            <div class="btn-group">
                <button type="button" class="btn btn-default btn-xs dropdown-toggle" data-toggle="dropdown">
                    <i class="fa fa-cog"></i> Manage <span class="caret"></span>
                </button>
                <ul class="dropdown-menu dropdown-menu-right">
                    <li><a href="#" class="edit-agent-btn" data-agent_id="<?php echo $agent->id; ?>"><i class="fa fa-sliders"></i> Configuration</a></li>
                    <li><a href="<?php echo admin_url('ai_builder/clear_chat/'.$agent->id.'?module='.$agent->module_name); ?>" onclick="return confirm('Clear conversation history?')"><i class="fa fa-trash"></i> Clear Chat</a></li>
                    <li><a href="#" class="clear-knowledge-btn" data-agent_id="<?php echo $agent->id; ?>"><i class="fa fa-book"></i> Clear Knowledge Base</a></li>
                </ul>
            </div>
            <span class="badge" style="background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; margin-left: 5px;">Active</span>
        </div>
    </div>

    <div id="chat-container">
        <?php if (isset($chat_history) && !empty($chat_history)): ?>
            <?php foreach ($chat_history as $chat): ?>
                <div class="chat-message <?php echo $chat['role']; ?>">
                    <div class="message-content">
                        <?php 
                        $msg = $chat['message'];
                        $json = json_decode($msg, true);
                        if ($json && isset($json['notes'])) {
                            echo nl2br($json['notes']);
                            if (isset($json['files']) && count($json['files']) > 0) {
                                echo '<div class="ai-file-alert">';
                                echo '<span><i class="fa fa-magic"></i> ' . count($json['files']) . ' updates ready</span>';
                                echo '<button class="btn-review-code">Review Changes</button>';
                                echo '</div>';
                            }
                        } else {
                            echo nl2br($msg);
                        }
                        ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="text-center text-muted" id="no-messages-note" style="margin-top: 100px;">
                <div style="background: #fff; display: inline-block; padding: 20px; border-radius: 50%; box-shadow: 0 4px 10px rgba(0,0,0,0.05); margin-bottom: 15px;">
                    <i class="fa fa-bolt fa-2x text-primary"></i>
                </div>
                <p style="font-weight: 600; color: #475569;">Ready to build?</p>
                <p class="small">Upload a task document or type your request below.</p>
            </div>
        <?php endif; ?>

        <div class="typing-indicator" id="ai-typing">
            <span></span><span></span><span></span>
        </div>
    </div>

    <div class="chat-footer">
        <label for="task-upload" class="btn-chat-action" title="Upload Task Document (.txt)" style="margin: 0; cursor: pointer;">
            <i class="fa fa-paperclip"></i>
            <input type="file" id="task-upload" style="display: none;" accept=".txt">
        </label>
        <textarea id="chat-input" rows="1" placeholder="Describe the feature or fix you need..."></textarea>
        <button type="button" id="send-btn" class="btn-chat-action btn-chat-send">
            <i class="fa fa-paper-plane"></i>
        </button>
    </div>
</div>

<!-- Review Modal -->
<div class="modal fade" id="review_changes_modal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content" style="border-radius: 12px; border: none; box-shadow: 0 20px 50px rgba(0,0,0,0.2);">
            <div class="modal-header" style="background: #f8fafc; border-bottom: 1px solid #e2e8f0; border-radius: 12px 12px 0 0;">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title" style="font-weight: 700;"><i class="fa fa-code text-primary"></i> Review & Approve Changes</h4>
            </div>
            <div class="modal-body" style="background: #f1f5f9; padding: 20px;">
                <div id="review-files-list"></div>
            </div>
            <div class="modal-footer" style="background: #f8fafc; border-top: 1px solid #e2e8f0; border-radius: 0 0 12px 12px;">
                <button type="button" class="btn btn-default" data-dismiss="modal">Discard</button>
                <button type="button" id="apply-changes-btn" class="btn btn-success" style="font-weight: 700; padding: 10px 25px;">
                    <i class="fa fa-check-circle"></i> Apply Changes & Backup
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Edit Agent Modal -->
<div class="modal fade" id="edit_agent_modal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <?php echo form_open(admin_url('ai_builder/save_agent_settings'), ['id' => 'agent-form']); ?>
        <div class="modal-content" style="border-radius: 12px;">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Agent Configuration</h4>
            </div>
            <div class="modal-body">
                <input type="hidden" name="agent_id" id="agent_id">
                <input type="hidden" name="module_name" id="module_name" value="<?php echo $this->input->get('module'); ?>">

                <div class="row">
                    <div class="col-md-8"><div class="form-group"><label>Agent Name</label><input type="text" name="agent_name" id="agent_name" class="form-control" required></div></div>
                    <div class="col-md-4"><div class="form-group" style="margin-top: 30px;"><div class="checkbox checkbox-primary"><input type="checkbox" name="is_active" id="is_active" checked><label>Enabled</label></div></div></div>
                </div>

                <div class="row">
                    <div class="col-md-6"><div class="form-group"><label>Brain Provider</label><select name="provider" id="provider_select" class="selectpicker" data-width="100%"><option value="ollama">Ollama (Local)</option><option value="openai">OpenAI (Cloud)</option><option value="anthropic">Claude (Cloud)</option></select></div></div>
                    <div class="col-md-6"><div class="form-group"><label>Model</label><select name="model" id="model_select" class="form-control"></select></div></div>
                </div>

                <div class="form-group"><label>Expert Instructions (System Prompt)</label><textarea name="system_prompt" id="system_prompt" class="form-control tinymce" rows="12"></textarea></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Save Configuration</button>
            </div>
        </div>
        <?php echo form_close(); ?>
    </div>
</div>
