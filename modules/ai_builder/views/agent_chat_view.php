<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<style>
    /* Chat Container Styles */
    #chat-container {
        height: 500px;
        overflow-y: auto;
        padding: 20px;
        background: #f0f2f5;
        border: 1px solid #ddd;
        border-radius: 4px;
        margin-bottom: 20px;
        display: flex;
        flex-direction: column;
    }

    .chat-message {
        margin-bottom: 15px;
        max-width: 80%;
        padding: 10px 15px;
        border-radius: 15px;
        position: relative;
        word-wrap: break-word;
    }

    .chat-message.user {
        align-self: flex-end;
        background-color: #007bff;
        color: white;
        border-bottom-right-radius: 2px;
    }

    .chat-message.assistant {
        align-self: flex-start;
        background-color: #ffffff;
        color: #333;
        border-bottom-left-radius: 2px;
        border: 1px solid #e0e0e0;
    }

    .chat-message .time {
        font-size: 0.75rem;
        display: block;
        margin-top: 5px;
        opacity: 0.7;
    }

    .chat-footer {
        display: flex;
        gap: 10px;
    }

    #chat-input {
        resize: none;
    }

    .agent-header {
        margin-bottom: 15px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
</style>

<div class="row">
    <div class="col-md-12">
        <div class="panel_s">
            <div class="panel-body">

                <div class="agent-header">
                    <h4 class="no-margin">
                        <i class="fa fa-robot"></i> <?php echo $agent->agent_name; ?>
                        <small>(Module: <?php echo $agent->module_name; ?>)</small>
                    </h4>
                    <div>
                        <!-- add edit button here to edit agent setting like prompt and model and other thing -->
                        <a class="btn btn-default btn-sm edit-agent-btn" data-agent_id="<?php echo $agent->id; ?>">
                            <i class="fa fa-edit"></i> Edit Agent
                        </a>
                        <?php if ($agent->is_active) : ?>
                            <span class="label label-success">Active Agent</span>
                        <?php else : ?>
                            <span class="label label-danger">Inactive Agent</span>
                        <?php endif; ?>
                    </div>
                </div>

                <hr class="hr-panel-heading" />

                <!-- Chat History Area -->
                <div id="chat-container">
                    <?php if (isset($chat_history) && !empty($chat_history)): ?>
                        <?php foreach ($chat_history as $chat): ?>
                            <div class="chat-message <?php echo $chat['role']; ?>">
                                <div class="message-content">
                                    <?php echo nl2br($chat['message']); ?>
                                </div>
                                <span class="time"><?php echo _dt($chat['created_at']); ?></span>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="text-center text-muted" id="no-messages-note">
                            No conversation history yet. Start by asking something!
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Chat Input Area -->
                <div class="chat-footer">
                    <textarea id="chat-input" class="form-control" rows="2" placeholder="Type your instruction for the AI..."></textarea>
                    <button type="button" id="send-btn" class="btn btn-primary">
                        <i class="fa fa-paper-plane"></i> Send
                    </button>
                </div>

            </div>
        </div>
    </div>
</div>

<!-- <div class="modal fade" id="edit_module_agent_modal" tabindex="-1" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content width-100">
            <?php echo form_open_multipart(admin_url('ai_builder/update_module_agent'), ['id' => "edit_module_agent_form"]); ?>

            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">
                    <span class="add-title"><?php echo _l("edit_module_agent") ?></span>
                </h4>
            </div>

            <div class="modal-body">
                <div class="row">
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal"><?php echo _l('close'); ?></button>
                <button type="submit" class="btn btn-primary"><?php echo _l('save'); ?></button>
            </div>

            <?php echo form_close(); ?>

        </div>
    </div>
</div> -->



<!-- Edit Agent Modal -->
<div class="modal fade" id="edit_agent_modal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <?php echo form_open(admin_url('ai_builder/save_agent_settings'), ['id' => 'agent-form']); ?>
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Edit AI Agent: <span id="modal_agent_name_title"></span></h4>
            </div>
            <div class="modal-body">
                <input type="hidden" name="agent_id" id="agent_id">
                <input type="hidden" name="module_name" id="module_name" value="<?php echo $this->input->get('module'); ?>">

                <div class="form-group">
                    <label for="agent_name">Agent Display Name</label>
                    <input type="text" name="agent_name" id="agent_name" class="form-control" required>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="provider">AI Provider</label>
                            <select name="provider" id="provider_select" class="selectpicker" data-width="100%">
                                <option value="ollama">Ollama (Local)</option>
                                <option value="openai">OpenAI</option>
                                <option value="anthropic">Anthropic (Claude)</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="model">Model</label>
                            <select name="model" id="model_select" class="form-control">
                                <!-- Populated via JS -->
                            </select>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="system_prompt">System Prompt (Instructions)</label>
                    <textarea name="system_prompt" id="system_prompt" class="form-control tinymce" rows="10"></textarea>
                </div>

                <div class="checkbox checkbox-primary">
                    <input type="checkbox" name="is_active" id="is_active" checked>
                    <label for="is_active">Agent Active</label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Save Changes</button>
            </div>
        </div>
        <?php echo form_close(); ?>
    </div>
</div>