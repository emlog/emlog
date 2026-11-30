<?php defined('EMLOG_ROOT') || exit('access denied!'); ?>
<?= FlashMsg::renderPluginAlerts(); ?>
<?php
$all_count = count($plugins);
$active_count = 0;
$inactive_count = 0;
if ($plugins) {
    foreach ($plugins as $val) {
        if ($val['active']) {
            $active_count++;
        } else {
            $inactive_count++;
        }
    }
}
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h4 mb-0 text-gray-800"><?= _lang('plugin') ?></h1>
    <div>
        <a href="store.php?action=plu" class="btn btn-primary btn-sm shadow-sm mt-4 mr-2"><i class="icofont-shopping-cart mr-1"></i><?= _lang('store') ?></a>
        <a href="javascript:em_confirm('', 'inactive_all_plugins', '<?= LoginAuth::genToken() ?>');" class="btn btn-sm btn-danger shadow-sm mt-4"><i class="icofont-close-circled"></i> <?= _lang('close_all_plugins') ?></a>
        <a href="#" class="btn btn-sm btn-success shadow-sm mt-4" data-toggle="modal" data-target="#addModal"><i class="icofont-plus"></i> <?= _lang('install_plugin') ?></a>
    </div>
</div>
<div class="panel-heading d-flex flex-column flex-md-row justify-content-between mb-3">
    <ul class="nav nav-pills justify-content-start mb-2 mb-md-0">
        <li class="nav-item">
            <a class="nav-link active" data-filter="all" href="javascript:void(0);" onclick="pluginFilter('all', this);"><?= _lang('all') ?> <span class="small font-weight-light">(<span id="count_all"><?= $all_count ?></span>)</span></a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-filter="active" href="javascript:void(0);" onclick="pluginFilter('active', this);"><?= _lang('active') ?> <span class="small font-weight-light">(<span id="count_active"><?= $active_count ?></span>)</span></a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-filter="inactive" href="javascript:void(0);" onclick="pluginFilter('inactive', this);"><?= _lang('inactive') ?></a>
        </li>
    </ul>
    <form id="pluginSearchForm" onsubmit="return false;">
        <div class="form-inline search-inputs-nowrap">
            <input type="text" id="pluginSearch" name="keyword" class="form-control m-1 small" placeholder="<?= _lang('search_plugin_placeholder') ?>" aria-label="Search" aria-describedby="basic-addon2">
            <div class="input-group-append">
                <button class="btn btn-sm btn-success" type="button" id="pluginSearchBtn">
                    <i class="icofont-search-2"></i>
                </button>
            </div>
        </div>
    </form>
</div>
<div class="card shadow mb-4">
    <div class="card-body">
        <div class="my-3" id="upMsg"></div>
        <div class="table-responsive">
            <table class="table table-striped table-hover dataTable no-footer">
                <thead>
                    <tr>
                        <th><?= _lang('plugin_name') ?></th>
                        <th><?= _lang('status') ?></th>
                        <th><?= _lang('author') ?></th>
                        <th><?= _lang('version') ?></th>
                        <th><?= _lang('operation') ?></th>
                    </tr>
                </thead>
                <tbody id="pluginTable">
                    <?php
                    if ($plugins):
                        $i = 0;
                        foreach ($plugins as $val):
                            $i++;
                            $plug_state = '';
                            $plug_action = 'active';
                            $plugin_name = $val['Name'];
                            $plugin_setting_url = "";
                            $alias = $val['alias'];
                            if ($val['active']) {
                                $plug_state = 'checked';
                                $plug_action = 'inactive';
                            }
                            if (TRUE === $val['Setting']) {
                                $plugin_setting_url = "./plugin.php?plugin={$val['Plugin']}";
                            }
                            if (!empty($plugin_setting_url) && $val['active']) {
                                $plugin_name = "<a href=\"{$plugin_setting_url}\">{$plugin_name}</a>";
                            }
                    ?>
                            <tr data-active="<?= $val['active'] ?>" data-plugin-alias="<?= $val['Plugin'] ?>" data-plugin-version="<?= $val['Version'] ?>" data-plugin-setting-url="<?= $plugin_setting_url ?>" data-plugin-show-url="<?= $val['ShowUrl'] ?>" data-plugin-name="<?= htmlspecialchars($val['Name']) ?>">
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0">
                                            <img src="<?= $val['preview'] ?>" height="45" width="45" class="rounded" />
                                        </div>
                                        <div class="flex-grow-1 ms-3">
                                            <div class="align-items-center mb-3">
                                                <p class="mb-0 m-2">
                                                    <?= $plugin_name ?>
                                                    <?php if (!empty($val['ShowUrl']) && $val['active']): ?>
                                                        ｜ <a href="<?= $val['ShowUrl'] ?>" target="_blank"><i class="icofont-link icofont-1x"></i></a>
                                                    <?php endif ?>
                                                </p>
                                                <p class="mb-0 m-2 small text-muted" title="<?= htmlspecialchars(strip_tags($val['Description'])) ?>"><?= subString($val['Description'], 0, 80) ?> <?php if (strpos($val['Url'], 'https://www.emlog.net') === 0): ?><a href="<?= $val['Url'] ?>" target="_blank"><?= _lang('more_info') ?>&raquo;</a><?php endif ?></p>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="mt-3">
                                        <input class="mui-switch mui-switch-animbg" type="checkbox" id="sw<?= $i ?>" <?= $plug_state ?> onchange="toggleSwitch('<?= $alias ?>', '<?= 'sw' . $i ?>', '<?= LoginAuth::genToken() ?>')">
                                    </div>
                                </td>
                                <td>
                                    <div class="mt-3">
                                        <?php if ($val['Author'] != ''): ?>
                                            <?php if (strpos($val['AuthorUrl'], 'https://www.emlog.net') === 0): ?>
                                                <a href="<?= $val['AuthorUrl'] ?>" target="_blank"><?= $val['Author'] ?></a>
                                            <?php else: ?>
                                                <?= $val['Author'] ?>
                                            <?php endif ?>
                                        <?php endif ?>
                                    </div>
                                </td>
                                <td>
                                    <div class="mt-3 small">
                                        <div><?= $val['Version'] ?></div>
                                        <div class="mt-1"><span class="badge badge-light text-muted">ID: <?= htmlspecialchars($val['Plugin']) ?></span></div>
                                    </div>
                                </td>
                                <td>
                                    <div class="mt-3">
                                        <a href="javascript: em_confirm('<?= $alias ?>', 'plu', '<?= LoginAuth::genToken() ?>');" class="btn btn-outline-danger btn-sm"><?= _lang('delete') ?></a>
                                        <span class="update-btn"></span>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="addModal">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-0">
                <h5 class="modal-title"><?= _lang('install_plugin') ?></h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="./plugin.php?action=upload_zip" method="post" enctype="multipart/form-data">
                <div class="modal-body px-4">
                    <div class="custom-file">
                        <input type="file" class="custom-file-input" name="pluzip" id="pluzip">
                        <label class="custom-file-label" for="pluzip"><?= _lang('select_plugin_package') ?></label>
                        <input name="token" value="<?= LoginAuth::genToken() ?>" type="hidden" />
                    </div>
                    <small class="form-text text-muted mt-2">
                        <?= _lang('upload_zip_plugin_tips') ?>
                    </small>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-sm btn-light" data-dismiss="modal"><?= _lang('cancel') ?></button>
                    <button type="submit" class="btn btn-sm btn-success"><?= _lang('upload_install') ?></button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // check for upgrade
    $(function() {
        setTimeout(hideActived, 3600);
        $("#menu_category_ext").addClass('active');

        // 监听模板文件上传
        $('#pluzip').on('change', function() {
            var fileName = $(this).get(0).files[0] ? $(this).get(0).files[0].name : '';
            $(this).next('.custom-file-label').text(fileName || '<?= _lang('select_plugin_package') ?>');
        });

        var pluginList = [];
        $('table tbody tr').each(function() {
            var $tr = $(this);
            var pluginAlias = $tr.data('plugin-alias');
            var currentVersion = $tr.data('plugin-version');
            pluginList.push({
                name: pluginAlias,
                version: currentVersion
            });
        });
        <?php if (!defined('OFFLINE_MODE') || OFFLINE_MODE !== true): ?>
        $.ajax({
            url: './plugin.php?action=check_update',
            type: 'POST',
            data: {
                plugins: pluginList
            },
            success: function(response) {
                if (response.code === 0) {
                    var pluginsToUpdate = response.data;
                    localStorage.setItem('emlog_has_plugin_update', (pluginsToUpdate && pluginsToUpdate.length > 0) ? '1' : '0');
                    if (typeof renderAppUpdateDots === 'function') {
                        renderAppUpdateDots();
                    }
                    $.each(pluginsToUpdate, function(index, item) {
                        var $tr = $('table tbody tr[data-plugin-alias="' + item.name + '"]');
                        var $updateBtn = $tr.find('.update-btn');
                        var $updateLink = $('<a>').addClass('btn btn-success btn-sm').text('<?= _lang('update') ?>').attr("href", "javascript:void(0);");
                        $updateLink.on('click', function() {
                            updatePlugin(item.name, $updateLink);
                        });
                        $updateBtn.append($updateLink);
                    });
                } else {
                    $('#upMsg').html('<?= _lang('plugin_update_check_failed') ?>' + response.code).addClass('alert alert-warning');
                }
            },
            error: function(xhr) {
                var responseText = xhr.responseText;
                var responseObject = JSON.parse(responseText);
                var msgValue = responseObject.msg;
                $('#upMsg').html('<?= _lang('plugin_update_check_error') ?>' + msgValue).addClass('alert alert-warning');
            }
        });
        <?php endif ?>

        // Plugin search functionality
        function doPluginSearch() {
            var value = $('#pluginSearch').val().toLowerCase();
            var activeFilter = $('.nav-pills .nav-link.active').data('filter') || 'all';
            $('#pluginTable tr').each(function() {
                var isActive = $(this).data('active');
                var matchesFilter = (activeFilter === 'all') || (activeFilter === 'active' && isActive == 1) || (activeFilter === 'inactive' && isActive == 0);
                var matchesSearch = !value || $(this).text().toLowerCase().indexOf(value) > -1;
                $(this).toggle(matchesFilter && matchesSearch);
            });
        }

        $('#pluginSearch').on('keyup input', doPluginSearch);
        $('#pluginSearchBtn').on('click', doPluginSearch);
    });

    /**
     * 切换插件开关处理
     */
    function toggleSwitch(plugin, id, token) {
        var switchElement = document.getElementById(id);
        var action = switchElement.checked ? 'active' : 'inactive';
        var filter = '';

        togglePluginAjax(plugin, action, token, id, filter);
    }

    /**
     * 异步请求切换插件启用/禁用状态
     */
    function togglePluginAjax(plugin, action, token, switchId, filter) {
        const switchElement = document.getElementById(switchId);
        const originalState = switchElement.checked;

        // 禁用开关防止重复操作
        switchElement.disabled = true;

        $.ajax({
            type: "GET",
            url: "./plugin.php",
            dataType: "json",
            data: {
                action: action,
                plugin: plugin,
                token: token,
                filter: filter
            },
            success: function(response) {
                if (typeof response === 'string') {
                    try {
                        response = JSON.parse(response);
                    } catch (e) {
                        switchElement.checked = !originalState;
                        cocoMessage.error(response.substring(0, 200), 4000);
                        return;
                    }
                }
                if (response && response.code === 0) {
                    cocoMessage.success(response.data);
                    updatePluginSettingLink(switchId, action);
                    updateCurrentCount();
                } else {
                    switchElement.checked = !originalState;
                    var errorMsg = (response && response.msg) ? response.msg : ((response && response.data) ? response.data : (JSON.stringify(response) || '').substring(0, 200));
                    cocoMessage.error(errorMsg || '操作失败', 4000);
                }
            },
            error: function(xhr) {
                switchElement.checked = !originalState;
                var errorMsg = '';
                try {
                    var parsed = JSON.parse(xhr.responseText);
                    if (parsed && parsed.msg) {
                        errorMsg = parsed.msg;
                    }
                } catch (e) {}

                if (!errorMsg) {
                    errorMsg = xhr.responseText ? xhr.responseText.substring(0, 200) : `HTTP ${xhr.status}`;
                }
                cocoMessage.error(errorMsg, 4000);
            },
            complete: function() {
                switchElement.disabled = false;
            }
        });
    }

    /**
     * 实时统计并更新各个 Tab 下的插件数量展示
     */
    function updateCurrentCount() {
        var allCount = $('#pluginTable tr').length;
        var activeCount = $('#pluginTable tr[data-active="1"]').length;
        $('#count_all').text(allCount);
        $('#count_active').text(activeCount);
    }

    /**
     * 更新插件名称链接与设置入口展示状态
     */
    function updatePluginSettingLink(switchId, action) {
        var $tr = $('#' + switchId).closest('tr');
        var isActive = action === 'active' ? 1 : 0;
        $tr.data('active', isActive).attr('data-active', isActive);
        var settingUrl = $tr.data('plugin-setting-url') || '';
        var showUrl = $tr.data('plugin-show-url') || '';
        var pluginName = $tr.data('plugin-name') || '';
        var $nameP = $tr.find('p.mb-0.m-2:not(.small)').first();

        $nameP.empty();
        if (action === 'active') {
            if (settingUrl) {
                $('<a>').attr('href', settingUrl).text(pluginName).appendTo($nameP);
            } else {
                $nameP.text(pluginName);
            }

            if (showUrl) {
                $nameP.append(' ｜ ');
                $('<a>').attr('href', showUrl).attr('target', '_blank').html('<i class="icofont-link icofont-1x"></i>').appendTo($nameP);
            }
        } else {
            $nameP.text(pluginName);
        }
    }

    /**
     * 执行插件在线升级操作
     */
    function updatePlugin(pluginAlias, $updateLink) {
        $updateLink.text('<?= _lang('updating') ?>').prop('disabled', true);
        $.ajax({
            url: './plugin.php?action=upgrade',
            type: 'GET',
            data: {
                alias: pluginAlias,
                token: '<?= LoginAuth::genToken() ?>'
            },
            success: function(response) {
                if (response.code === 0) {
                    location.href = 'plugin.php?action=upgrade_done';
                } else {
                    $updateLink.text('<?= _lang('update') ?>').prop('disabled', false);
                    cocoMessage.error(response.msg, 4000);
                }
            },
            error: function(xhr) {
                $updateLink.text('<?= _lang('update') ?>').prop('disabled', false);
                cocoMessage.error('<?= _lang('update_request_failed') ?>', 4000)
            }
        });
    }

    /**
     * 过滤显示不同状态的插件列表（全部、已开启、已停用）
     */
    function pluginFilter(filter, element) {
        $('.nav-pills .nav-link').removeClass('active');
        $(element).addClass('active');

        var keyword = $('#pluginSearch').val().toLowerCase();

        $('#pluginTable tr').each(function() {
            var isActive = $(this).data('active');
            var matchesFilter = (filter === 'all') || (filter === 'active' && isActive == 1) || (filter === 'inactive' && isActive == 0);
            var matchesSearch = !keyword || $(this).text().toLowerCase().indexOf(keyword) > -1;
            $(this).toggle(matchesFilter && matchesSearch);
        });

        updateCurrentCount();
    }
</script>