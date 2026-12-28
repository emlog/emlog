<?php defined('EMLOG_ROOT') || exit('access denied!'); ?>
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h4 mb-0 text-gray-800"><?= _lang('setting'); ?></h1>
</div>
<div class="panel-heading">
    <ul class="nav nav-pills">
        <li class="nav-item"><a class="nav-link" href="./setting.php"><?= _lang('setting_basic'); ?></a></li>
        <li class="nav-item"><a class="nav-link" href="./setting.php?action=user"><?= _lang('setting_user'); ?></a></li>
        <li class="nav-item"><a class="nav-link" href="./setting.php?action=mail"><?= _lang('setting_mail'); ?></a></li>
        <li class="nav-item"><a class="nav-link" href="./setting.php?action=seo"><?= _lang('setting_seo'); ?></a></li>
        <li class="nav-item"><a class="nav-link active" href="./setting.php?action=ai"><?= _lang('setting_ai'); ?></a></li>
        <li class="nav-item"><a class="nav-link" href="./setting.php?action=api"><?= _lang('setting_api'); ?></a></li>
        <li class="nav-item"><a class="nav-link" href="./setting.php?action=backup">备份/还原</a></li>
        <li class="nav-item"><a class="nav-link" href="./blogger.php"><?= _lang('setting_profile'); ?></a></li>
    </ul>
</div>

<!-- 文本对话模型区域 -->
<div class="card shadow mb-4 mt-2">
    <div class="card-header d-flex align-items-center justify-content-between">
        <h5 class="mb-0"><?= _lang('ai_chat_model'); ?></h5>
        <a href="javascript:;" class="btn btn-sm btn-success" data-toggle="modal" data-target="#addModelModal" data-model-type="chat">
            <i class="icofont-plus"></i> <?= _lang('add_chat_model'); ?>
        </a>
    </div>
    <div class="card-body">
        <div class="row">
            <?php
            // 筛选文本对话模型（没有type字段或type为chat的模型）
            $chatModels = array_filter($aiModels, function ($model) {
                return !isset($model['type']) || $model['type'] === 'chat';
            });
            $chatModelCount = count($chatModels);
            foreach ($chatModels as $k => $val):
                $isCurrent = ($k == $currentModelKey);
                $apiUrl = $val['api_url'];
                $apiUrlDomain = parse_url($apiUrl, PHP_URL_HOST);
                $apiKey = subString($val['api_key'], 0, 8, '******');
                $model = $val['model'];
            ?>
                <div class="col-md-4 mb-3">
                    <div class="card h-100 shadow-sm <?= $isCurrent ? 'border-success' : '' ?>" style="<?= $isCurrent ? 'border-width: 2px;' : '' ?>">
                        <div class="card-body d-flex flex-column justify-content-between">
                            <div>
                                <div class="d-flex align-items-center mb-2">
                                    <h5 class="card-title font-weight-bold mb-0 text-truncate" title="<?= htmlspecialchars($val['model']) ?>">
                                        <?= $model ?>
                                    </h5>
                                    <?php if ($isCurrent): ?>
                                        <span class="badge badge-success px-2 py-1 ml-2 flex-shrink-0"><i class="icofont-check-circled mr-1"></i><?= _lang('enabled'); ?></span>
                                    <?php endif; ?>
                                </div>
                                <div class="mb-3">
                                    <span class="badge badge-light border text-muted" style="font-size: 0.85rem;"><i class="icofont-link mr-1"></i><?= $apiUrlDomain ?></span>
                                </div>
                            </div>
                            <div class="d-flex justify-content-end align-items-center pt-2 border-top">
                                <?php if ($isCurrent): ?>
                                    <a href="javascript:;" class="btn btn-outline-info btn-sm mr-1" data-toggle="modal" data-target="#aiChatModal">
                                        <i class="icofont-ui-chat mr-1"></i><?= _lang('test'); ?>
                                    </a>
                                <?php else: ?>
                                    <a href="./setting.php?action=ai_model&ai_model_key=<?= $k ?>&model_type=chat" class="btn btn-outline-success btn-sm mr-1">
                                        <i class="icofont-check-circled mr-1"></i><?= _lang('set_as_enabled'); ?>
                                    </a>
                                <?php endif; ?>
                                <a href="#" class="edit-link btn btn-outline-primary btn-sm mr-1" data-toggle="modal" data-target="#editModelModal" data-model="<?= $val['model'] ?>" data-url="<?= $val['api_url'] ?>" data-api_key="<?= $apiKey ?>" data-model_key="<?= $k ?>" data-model_type="chat">
                                    <?= _lang('edit'); ?>
                                </a>
                                <?php if ($isCurrent && $chatModelCount > 1): ?>
                                    <a href="javascript: infoAlert('<?= _lang('cannot_delete_enabled_model'); ?>');" class="btn btn-outline-danger btn-sm">
                                        <?= _lang('delete'); ?>
                                    </a>
                                <?php else: ?>
                                    <a href="javascript: em_confirm('<?= $k ?>', 'ai_model', '<?= LoginAuth::genToken() ?>');" class="btn btn-outline-danger btn-sm">
                                        <?= _lang('delete'); ?>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>

        </div>
    </div>
</div>

<!-- 图像生成模型区域 -->
<div class="card shadow mb-4">
    <div class="card-header d-flex align-items-center justify-content-between">
        <h5 class="mb-0"><?= _lang('ai_image_model'); ?></h5>
        <a href="javascript:;" class="btn btn-sm btn-success" data-toggle="modal" data-target="#addModelModal" data-model-type="image">
            <i class="icofont-plus"></i> <?= _lang('add_image_model'); ?>
        </a>
    </div>
    <div class="card-body">
        <div class="row">
            <?php
            // 筛选图像生成模型（type为image的模型）
            $imageModels = array_filter($aiModels, function ($model) {
                return isset($model['type']) && $model['type'] === 'image';
            });
            $imageModelCount = count($imageModels);
            foreach ($imageModels as $k => $val):
                $isCurrent = ($k == $currentImageModelKey);
                $apiUrl = $val['api_url'];
                $apiUrlDomain = parse_url($apiUrl, PHP_URL_HOST);
                $apiKey = subString($val['api_key'], 0, 8, '******');
                $model = $val['model'];
            ?>
                <div class="col-md-4 mb-3">
                    <div class="card h-100 shadow-sm <?= $isCurrent ? 'border-success' : '' ?>" style="<?= $isCurrent ? 'border-width: 2px;' : '' ?>">
                        <div class="card-body d-flex flex-column justify-content-between">
                            <div>
                                <div class="d-flex align-items-center mb-2">
                                    <h5 class="card-title font-weight-bold mb-0 text-truncate" title="<?= htmlspecialchars($val['model']) ?>">
                                        <?= $model ?>
                                    </h5>
                                    <?php if ($isCurrent): ?>
                                        <span class="badge badge-success px-2 py-1 ml-2 flex-shrink-0"><i class="icofont-check-circled mr-1"></i><?= _lang('enabled'); ?></span>
                                    <?php endif; ?>
                                </div>
                                <div class="mb-3">
                                    <span class="badge badge-light border text-muted" style="font-size: 0.85rem;"><i class="icofont-link mr-1"></i><?= $apiUrlDomain ?></span>
                                </div>
                            </div>
                            <div class="d-flex justify-content-end align-items-center pt-2 border-top">
                                <?php if ($isCurrent): ?>
                                    <a href="javascript:;" class="btn btn-outline-info btn-sm mr-1" data-toggle="modal" data-target="#aiImageModal">
                                        <i class="icofont-image mr-1"></i><?= _lang('test'); ?>
                                    </a>
                                <?php else: ?>
                                    <a href="./setting.php?action=ai_model&ai_model_key=<?= $k ?>&model_type=image" class="btn btn-outline-success btn-sm mr-1">
                                        <i class="icofont-check-circled mr-1"></i><?= _lang('set_as_enabled'); ?>
                                    </a>
                                <?php endif; ?>
                                <a href="#" class="edit-link btn btn-outline-primary btn-sm mr-1" data-toggle="modal" data-target="#editModelModal" data-model="<?= $val['model'] ?>" data-url="<?= $val['api_url'] ?>" data-api_key="<?= $apiKey ?>" data-model_key="<?= $k ?>" data-model_type="image">
                                    <?= _lang('edit'); ?>
                                </a>
                                <?php if ($isCurrent && $imageModelCount > 1): ?>
                                    <a href="javascript: infoAlert('<?= _lang('cannot_delete_enabled_model'); ?>');" class="btn btn-outline-danger btn-sm">
                                        <?= _lang('delete'); ?>
                                    </a>
                                <?php else: ?>
                                    <a href="javascript: em_confirm('<?= $k ?>', 'ai_model', '<?= LoginAuth::genToken() ?>');" class="btn btn-outline-danger btn-sm">
                                        <?= _lang('delete'); ?>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>

        </div>
    </div>
</div>

<!-- 应用区域 -->
<div class="card shadow mb-4">
    <div class="card-header">
        <h5 class="mb-0"><?= _lang('ai_app'); ?></h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-3 mb-3">
                <div class="card h-100">
                    <div class="card-body d-flex flex-column align-items-center justify-content-center">
                        <a type="button" class="" data-toggle="modal" data-target="#aiChatModal">
                            <?= _lang('chat_talk'); ?>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card h-100">
                    <div class="card-body d-flex flex-column align-items-center justify-content-center">
                        <a type="button" class="" data-toggle="modal" data-target="#aiImageModal">
                            <?= _lang('generate_image'); ?>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card h-100">
                    <div class="card-body d-flex flex-column align-items-center justify-content-center">
                        <a type="button" class="" href="store.php?keyword=AI超级助手">
                            <?= _lang('ai_writing'); ?>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card h-100">
                    <div class="card-body d-flex flex-column align-items-center justify-content-center">
                        <a type="button" class="" href="store.php?action=plu&keyword=AI">
                            <?= _lang('more_ai_apps'); ?>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    $(function() {
        $("#menu_setting").addClass('active');
        setTimeout(hideActived, 3600);
    });
    $("#setting_ai_form").submit(function(event) {
        event.preventDefault();
        submitForm("#setting_ai_form");
    });

    $(document).ready(function() {
        $('#edit-model-form').submit(function(event) {
            event.preventDefault();
            $('#editModelModal').modal('hide');
        });

        $('.edit-link').click(function() {
            var model = $(this).data('model');
            var url = $(this).data('url');
            var api_key = $(this).data('api_key');
            var model_key = $(this).data('model_key');
            var model_type = $(this).data('model_type') || 'chat';
            $('#editModelModal #edit_ai_model').val(model);
            $('#editModelModal #edit_ai_api_url').val(url);
            $('#editModelModal #edit_ai_api_key').val('').attr('placeholder', api_key);
            $('#editModelModal #ai_model_key').val(model_key);
            $('#editModelModal #ai_model_type').val(model_type);
        });

        // 处理添加模型按钮点击
        $('[data-model-type]').click(function() {
            var modelType = $(this).data('model-type');
            $('#addModelModal #ai_model_type').val(modelType);
            renderAiProviderPresets(modelType);
            if (modelType === 'image') {
                $('#addModelModal .modal-title').text('<?= _lang('add_image_model'); ?>');
                $('#more-config-details').html(getImageModelExamples());
            } else {
                $('#addModelModal .modal-title').text('<?= _lang('add_chat_model'); ?>');
                $('#more-config-details').html(getChatModelExamples());
            }
        });

        $('#ai_provider_preset').on('change', function() {
            var presetUrl = $(this).val();
            if (presetUrl) {
                $('#ai_api_url').val(presetUrl);
            }
        });

        $('#ai_api_url').on('input change', function() {
            syncAiProviderPresetSelect();
        });
    });

    /**
     * 按模型类型获取服务商预设列表
     * @param {string} modelType
     * @returns {Array}
     */
    function getAiProviderPresets(modelType) {
        if (modelType === 'image') {
            return [{
                    label: <?= json_encode(_lang('ai_provider_siliconflow'), JSON_UNESCAPED_UNICODE); ?>,
                    url: 'https://api.siliconflow.cn/v1/images/generations'
                },
                {
                    label: <?= json_encode(_lang('ai_provider_zhipu'), JSON_UNESCAPED_UNICODE); ?>,
                    url: 'https://open.bigmodel.cn/api/paas/v4/images/generations'
                },
                {
                    label: <?= json_encode(_lang('ai_provider_volcengine_doubao'), JSON_UNESCAPED_UNICODE); ?>,
                    url: 'https://ark.cn-beijing.volces.com/api/v3/images/generations'
                },
                {
                    label: 'OpenAI DALL-E',
                    url: 'https://api.openai.com/v1/images/generations'
                }
            ];
        }
        return [{
                label: <?= json_encode(_lang('ai_provider_rainyun'), JSON_UNESCAPED_UNICODE); ?>,
                url: 'https://ai.rainyun.com/v1/chat/completions'
            },
            {
                label: 'DeepSeek',
                url: 'https://api.deepseek.com/v1/chat/completions'
            },
            {
                label: <?= json_encode(_lang('ai_provider_siliconflow'), JSON_UNESCAPED_UNICODE); ?>,
                url: 'https://api.siliconflow.cn/v1/chat/completions'
            },
            {
                label: <?= json_encode(_lang('ai_provider_zhipu'), JSON_UNESCAPED_UNICODE); ?>,
                url: 'https://open.bigmodel.cn/api/paas/v4/chat/completions'
            },
            {
                label: <?= json_encode(_lang('ai_provider_aliyun_qwen'), JSON_UNESCAPED_UNICODE); ?>,
                url: 'https://dashscope.aliyuncs.com/compatible-mode/v1/chat/completions'
            },
            {
                label: <?= json_encode(_lang('ai_provider_volcengine_ark'), JSON_UNESCAPED_UNICODE); ?>,
                url: 'https://ark.cn-beijing.volces.com/api/v3/chat/completions'
            }
        ];
    }

    /**
     * 根据模型类型渲染添加弹窗中的“服务商预设”下拉选项
     * @param {string} modelType
     */
    function renderAiProviderPresets(modelType) {
        var $select = $('#ai_provider_preset');
        var presets = getAiProviderPresets(modelType);
        $select.empty();
        $select.append($('<option>', {
            value: '',
            text: <?= json_encode(_lang('ai_provider_custom'), JSON_UNESCAPED_UNICODE); ?>
        }));
        for (var i = 0; i < presets.length; i++) {
            $select.append($('<option>', {
                value: presets[i].url,
                text: presets[i].label
            }));
        }
        syncAiProviderPresetSelect();
    }

    /**
     * 当用户手动编辑 API URL 时，同步“服务商预设”下拉选中状态
     */
    function syncAiProviderPresetSelect() {
        var currentUrl = ($('#ai_api_url').val() || '').trim();
        var matched = '';
        $('#ai_provider_preset option').each(function() {
            var val = $(this).val();
            if (val && val === currentUrl) {
                matched = val;
                return false;
            }
        });
        $('#ai_provider_preset').val(matched);
    }

    // 获取文本对话模型示例配置
    function getChatModelExamples() {
        return `
            <a href="https://www.rainyun.com/ai/MzI2NDkz_" target="_blank"><?= _lang('ai_provider_rainyun'); ?></a><br>
            API URL：https://ai.rainyun.com/v1/chat/completions<br>
            API Key：<a href="https://www.rainyun.com/ai/MzI2NDkz_" target="_blank"><?= _lang('generate_api_key'); ?></a><br>
            Model：deepseek-v4.1-flash-1214<br>
            <hr>
            <a href="https://www.deepseek.com/" target="_blank">DeepSeek</a><br>
            API URL：https://api.deepseek.com/v1/chat/completions<br>
            API Key：<a href="https://platform.deepseek.com/api_keys" target="_blank"><?= _lang('generate_api_key'); ?></a><br>
            Model：deepseek-flash<br>
            <hr>
            <?= _lang('support_openai_model'); ?>，<a href="https://www.emlog.net/docs/ai/ai_emlog" target="_blank"><?= _lang('more_ai_models'); ?></a><br>
        `;
    }

    // 获取图像生成模型示例配置
    function getImageModelExamples() {
        return `
            <a href="https://cloud.siliconflow.cn/" target="_blank"><?= _lang('ai_provider_siliconflow'); ?></a><br>
            API URL：https://api.siliconflow.cn/v1/images/generations<br>
            API Key：<a href="https://cloud.siliconflow.cn/me/account/ak" target="_blank"><?= _lang('generate_api_key'); ?></a><br>
            Model：Kwai-Kolors/Kolors<br>
            <hr>
            <a href="https://console.volcengine.com/auth/login?redirectURI=%2Fark" target="_blank"><?= _lang('ai_provider_doubao'); ?></a><br>
            API URL：https://ark.cn-beijing.volces.com/api/v3/images/generations<br>
            API Key：<a href="https://console.volcengine.com/auth/login?redirectURI=%2Fark" target="_blank"><?= _lang('generate_api_key'); ?></a><br>
            Model：doubao-seedream-3-0-t2i-250415<br>
            <hr>
            <?= _lang('support_openai_image_model'); ?>，<a href="https://www.emlog.net/docs/ai/ai_emlog" target="_blank"><?= _lang('more_ai_models'); ?></a><br>
        `;
    }
</script>

<!-- Modal for adding custom model -->
<div class="modal fade" id="addModelModal" tabindex="-1" role="dialog" aria-labelledby="addModelModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-0">
                <h5 class="modal-title" id="addModelModalLabel"><?= _lang('add_ai_model'); ?></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="setting.php?action=ai_save" method="post" name="setting_ai_form" id="setting_ai_form">
                <div class="modal-body">
                    <p><?= _lang('ai_provider'); ?>：</p>
                    <div class="form-group">
                        <select class="form-control" id="ai_provider_preset">
                            <option value=""><?= _lang('ai_provider_custom'); ?></option>
                        </select>
                    </div>
                    <p>API URL：</p>
                    <div class="form-group">
                        <input type="url" class="form-control" name="ai_api_url" id="ai_api_url" value="" />
                    </div>
                    <p>API Key：</p>
                    <div class="form-group">
                        <input type="text" class="form-control" name="ai_api_key" id="ai_api_key" value="" />
                    </div>
                    <p>Model：</p>
                    <div class="form-group">
                        <input type="text" class="form-control" name="ai_model" id="ai_model" value="" />
                        <input name="token" id="token" value="<?= LoginAuth::genToken() ?>" type="hidden" />
                        <input name="ai_model_type" id="ai_model_type" value="chat" type="hidden" />
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-sm btn-light" data-dismiss="modal"><?= _lang('cancel'); ?></button>
                    <button type="submit" class="btn btn-sm btn-success"><?= _lang('save'); ?></button>
                </div>
                <div id="more-config-details" class="alert alert-warning m-2"></div>
            </form>
        </div>
    </div>
</div>

<!-- Modal for editing custom model -->
<div class="modal fade" id="editModelModal" tabindex="-1" role="dialog" aria-labelledby="editModelModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-0">
                <h5 class="modal-title" id="editModelModalLabel"><?= _lang('edit_ai_model'); ?></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="setting.php?action=ai_update" method="post" name="edit_model_form" id="edit_model_form">
                <div class="modal-body">
                    <p>API URL：</p>
                    <div class="form-group">
                        <input type="url" class="form-control" value="" name="edit_ai_api_url" id="edit_ai_api_url" />
                    </div>
                    <p>API Key：</p>
                    <div class="form-group">
                        <input type="text" class="form-control" value="" name="edit_ai_api_key" id="edit_ai_api_key" />
                    </div>
                    <p>Model：</p>
                    <div class="form-group">
                        <input type="text" class="form-control" name="edit_ai_model" id="edit_ai_model" value="" />
                        <input type="hidden" name="ai_model_key" id="ai_model_key" value="" />
                        <input type="hidden" name="ai_model_type" id="ai_model_type" value="chat" />
                        <input name="token" id="token" value="<?= LoginAuth::genToken() ?>" type="hidden" />
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-sm btn-light" data-dismiss="modal"><?= _lang('cancel'); ?></button>
                    <button type="submit" class="btn btn-sm btn-success"><?= _lang('save'); ?></button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- AI Image Generation Modal -->
<div class="modal fade" id="aiImageModal" tabindex="-1" role="dialog" aria-labelledby="aiImageModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-lg" role="document">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-0">
                <h5 class="modal-title" id="aiImageModalLabel"><?= _lang('ai_generate_image'); ?></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="image-result" style="min-height: 300px; border: 1px solid #ddd; padding: 20px; margin-bottom: 15px; border-radius: 8px; text-align: center; background-color: #f8f9fa;">
                    <div class="text-muted">
                        <p></p>
                    </div>
                </div>
                <form id="image-form">
                    <div class="form-group">
                        <label for="image-prompt"><?= _lang('image_prompt'); ?></label>
                        <textarea class="form-control" id="image-prompt" placeholder="" rows="3" required></textarea>
                    </div>
                    <div class="form-group">
                        <label for="image-size"><?= _lang('size'); ?>：</label>
                        <input type="text" class="form-control" id="image-size" value="1024x1024" placeholder="<?= _lang('image_size_placeholder'); ?>">
                        <small class="form-text text-muted"><?= _lang('image_size_tip'); ?></small>
                    </div>
                    <div class="text-center">
                        <button class="btn btn-primary" type="submit" id="generate-btn">
                            <?= _lang('generate_image_btn'); ?>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<script>
    $(document).ready(function() {
        // AI Image Generation
        $('#aiImageModal').on('shown.bs.modal', function() {
            $('#image-prompt').focus();
        });

        $('#image-form').submit(function(event) {
            event.preventDefault();
            var prompt = $('#image-prompt').val().trim();
            if (prompt === '') {
                return;
            }

            var size = $('#image-size').val().trim() || '1024x1024';
            var $generateBtn = $('#generate-btn');
            var $imageResult = $('#image-result');

            // 显示生成中状态
            $generateBtn.prop('disabled', true).html('生成中...');
            $imageResult.html('<div class="text-center"><p>正在生成图像，请稍候...</p></div>');

            // 发送生成请求
            $.ajax({
                url: 'ai.php?action=generate_image',
                type: 'POST',
                data: {
                    prompt: prompt,
                    size: size
                },
                dataType: 'json',
                timeout: 60000, // 60秒超时
                success: function(response) {
                    $generateBtn.prop('disabled', false).html('生成图像');

                    if (response.code === 0 && response.data) {
                        // 优先使用本地文件URL，如果没有则使用远程URL
                        var imageUrl = response.data.file_url || (response.data.data && response.data.data[0] && response.data.data[0].url);
                        var localPath = response.data.local_path || '';

                        $imageResult.html(
                            '<div class="text-center">' +
                            '<img src="' + imageUrl + '" class="img-fluid mb-3" style="max-width: 100%; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);" alt="生成的图像">' +
                            '<div class="mt-3">' +
                            '<div class="btn-group" role="group">' +
                            '<a href="' + imageUrl + '" target="_blank" class="btn btn-sm btn-outline-primary">查看原图</a>' +
                            '<a href="media.php" target="_blank" class="btn btn-sm btn-outline-success">资源管理</a>' +
                            '</div>' +
                            '</div>' +
                            '</div>'
                        );
                    } else {
                        var errorMsg = response.msg || '生成失败，请检查AI模型配置';
                        $imageResult.html(
                            '<div class="text-center text-danger">' +
                            '<p>生成失败</p>' +
                            '<p class="small">' + errorMsg + '</p>' +
                            '</div>'
                        );
                    }
                },
                error: function(xhr, status, error) {
                    $generateBtn.prop('disabled', false).html('生成图像');
                    var errorMsg = '请求失败';
                    if (status === 'timeout') {
                        errorMsg = '请求超时，请稍后重试';
                    } else if (xhr.responseJSON && xhr.responseJSON.msg) {
                        errorMsg = xhr.responseJSON.msg;
                    }

                    $imageResult.html(
                        '<div class="text-center text-danger">' +
                        '<p>生成失败</p>' +
                        '<p class="small">' + errorMsg + '</p>' +
                        '</div>'
                    );
                }
            });
        });
    });
</script>