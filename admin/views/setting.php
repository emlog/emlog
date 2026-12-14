<?php defined('EMLOG_ROOT') || exit('access denied!'); ?>
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h4 mb-0 text-gray-800"><?= _lang('setting'); ?></h1>
</div>
<div class="panel-heading">
    <ul class="nav nav-pills">
        <li class="nav-item"><a class="nav-link active" href="./setting.php"><?= _lang('setting_basic'); ?></a></li>
        <li class="nav-item"><a class="nav-link" href="./setting.php?action=user"><?= _lang('setting_user'); ?></a></li>
        <li class="nav-item"><a class="nav-link" href="./setting.php?action=mail"><?= _lang('setting_mail'); ?></a></li>
        <li class="nav-item"><a class="nav-link" href="./setting.php?action=seo"><?= _lang('setting_seo'); ?></a></li>
        <li class="nav-item"><a class="nav-link" href="./setting.php?action=ai"><?= _lang('setting_ai'); ?></a></li>
        <li class="nav-item"><a class="nav-link" href="./setting.php?action=api"><?= _lang('setting_api'); ?></a></li>
        <li class="nav-item"><a class="nav-link" href="./setting.php?action=backup">备份/还原</a></li>
        <li class="nav-item"><a class="nav-link" href="./blogger.php"><?= _lang('setting_profile'); ?></a></li>
    </ul>
</div>
<div class="card shadow mb-4 mt-2">
    <div class="card-body">
        <form action="setting.php?action=save" method="post" name="setting_form" id="setting_form">
            <h4><?= _lang('site_info'); ?></h4>
            <div class="form-group">
                <label><?= _lang('site_title'); ?></label>
                <input class="form-control" value="<?= $blogname ?>" name="blogname">
            </div>
            <div class="form-group">
                <label><?= _lang('site_subtitle'); ?></label>
                <textarea name="bloginfo" cols="" rows="3" class="form-control"><?= $bloginfo ?></textarea>
            </div>
            <div class="form-group">
                <label><?= _lang('site_favicon'); ?></label>
                <div>
                    <div class="d-inline-flex align-items-center mb-0">
                        <div role="button" class="border rounded p-1 bg-light text-center d-flex align-items-center justify-content-center" style="width: 42px; height: 42px; cursor: pointer;" data-toggle="modal" data-target="#mediaModal" data-mode="favicon" title="<?= _lang('select'); ?>">
                            <img id="favicon_preview" src="<?= !empty($favicon) ? getFileUrl($favicon) : '' ?>" width="32" height="32" class="rounded" alt="favicon" <?= empty($favicon) ? 'style="display:none;"' : '' ?> />
                            <i id="favicon_placeholder" class="icofont-plus text-muted" <?= !empty($favicon) ? 'style="display:none;"' : '' ?> style="font-size: 18px;"></i>
                        </div>
                        <button type="button" id="favicon_rm" class="btn-sm btn btn-link ml-1" <?php if (empty($favicon)): ?>style="display:none" <?php endif ?>>x</button>
                    </div>
                    <input type="hidden" name="favicon" id="favicon_val" value="<?= $favicon ?>">
                    <small class="form-text text-muted"><?= _lang('site_favicon_desc'); ?></small>
                </div>
            </div>
            <div class="form-group">
                <label><?= _lang('site_url'); ?></label>
                <input class="form-control" value="<?= $blogurl ?>" name="blogurl" type="url" required>
            </div>
            <div class="custom-control custom-switch">
                <input class="custom-control-input" type="checkbox" value="y" name="detect_url" id="detect_url" <?= $conf_detect_url ?> />
                <label class="custom-control-label" for="detect_url"><?= _lang('detect_site_url_desc'); ?></label>
            </div>
            <div class="form-group mt-3">
                <label><?= _lang('site_language'); ?></label>
                <select name="language" style="width:320px;" class="form-control">
                    <?php foreach ($langlist as $key => $value):
                        $ex = $key == $language ? "selected=\"selected\"" : '' ?>
                        <option value="<?= $key ?>" <?= $ex ?>><?= $value ?></option>
                    <?php endforeach ?>
                </select>
            </div>
            <div class="form-group">
                <label><?= _lang('timezone'); ?></label>
                <select name="timezone" style="width:320px;" class="form-control">
                    <?php foreach ($tzlist as $key => $value):
                        $ex = $key == $timezone ? "selected=\"selected\"" : '' ?>
                        <option value="<?= $key ?>" <?= $ex ?>><?= $value ?></option>
                    <?php endforeach ?>
                </select>
            </div>
            <div class="form-group">
                <label><?= _lang('icp_number'); ?></label>
                <input class="form-control" value="<?= $icp ?>" name="icp" />
            </div>
            <div class="form-group">
                <label><?= _lang('footer_info'); ?></label>
                <textarea name="footer_info" rows="6" class="form-control"><?= $footer_info ?></textarea>
            </div>
            <hr>
            <h4><?= _lang('comment_setting'); ?></h4>
            <div class="custom-control custom-switch">
                <input class="custom-control-input" type="checkbox" value="y" name="iscomment" id="iscomment" <?= $conf_iscomment ?> />
                <label class="custom-control-label" for="iscomment"><?= _lang('enable_comment'); ?></label>
            </div>
            <div class="custom-control custom-switch">
                <input class="custom-control-input" type="checkbox" value="y" name="ischkcomment" id="ischkcomment" <?= $conf_ischkcomment ?> />
                <label class="custom-control-label" for="ischkcomment"><?= _lang('comment_audit'); ?></label>
            </div>
            <div class="custom-control custom-switch">
                <input class="custom-control-input" type="checkbox" value="y" name="comment_code" id="comment_code" <?= $conf_comment_code ?> />
                <label class="custom-control-label" for="comment_code"><?= _lang('comment_captcha'); ?></label>
            </div>
            <div class="custom-control custom-switch">
                <input class="custom-control-input" type="checkbox" value="y" name="login_comment" id="login_comment" <?= $conf_login_comment ?> />
                <label class="custom-control-label" for="login_comment"><?= _lang('comment_need_login'); ?></label>
            </div>
            <div class="custom-control custom-switch mb-3">
                <input class="custom-control-input" type="checkbox" value="y" name="comment_paging" id="comment_paging" <?= $conf_comment_paging ?> />
                <label class="custom-control-label" for="comment_paging"><?= _lang('comment_paging'); ?></label>
            </div>
            <div class="form-group form-inline" id="form_comment_pnum" style="<?= empty($conf_comment_paging) ? 'display:none;' : '' ?>">
                <input maxlength="5" style="width:100px;" class="form-control" value="<?= $comment_pnum ?>" name="comment_pnum" id="comment_pnum" type="number" min="0" />
                <label for="comment_pnum" class="ml-2"><?= _lang('comment_per_page'); ?></label>
            </div>
            <div class="form-group form-inline">
                <select name="comment_order" id="comment_order" class="form-control" style="width: 100px;">
                    <option value="newer" <?= $ex3 ?>><?= _lang('newer_first'); ?></option>
                    <option value="older" <?= $ex4 ?>><?= _lang('older_first'); ?></option>
                </select>
                <label for="comment_order" class="ml-2"><?= _lang('comment_order'); ?></label>
            </div>
            <div class="form-group form-inline">
                <input class="form-control" value="<?= $comment_interval ?>" name="comment_interval" id="comment_interval" style="width:100px;" type="number" min="0" />
                <label for="comment_interval" class="ml-2"><?= _lang('comment_interval'); ?></label>
            </div>
            <div class="text-muted mt-2" style="font-size: 0.875rem;">
                <?= _lang('comment_anti_spam_tip'); ?>：<a href="store.php?keyword=反垃圾插件"><?= _lang('install_anti_spam_plugin'); ?></a>
            </div>
            <hr>
            <h4><?= _lang('article_setting'); ?></h4>
            <div class="form-group form-inline">
                <input class="form-control" style="width:100px;" value="<?= $index_lognum ?>" name="index_lognum" id="index_lognum" type="number" min="1" />
                <label for="index_lognum" class="ml-2"><?= _lang('article_per_page'); ?></label>
            </div>
            <div class="form-group form-inline">
                <input maxlength="5" style="width:100px;" value="<?= $rss_output_num ?>" type="number" min="0" class="form-control" name="rss_output_num" id="rss_output_num" />
                <select name="rss_output_fulltext" class="form-control ml-2" style="width:100px;">
                    <option value="y" <?= $ex1 ?>><?= _lang('rss_output_fulltext'); ?></option>
                    <option value="n" <?= $ex2 ?>><?= _lang('rss_output_abstract'); ?></option>
                </select>
                <label for="rss_output_num" class="ml-2"><?= _lang('rss_output'); ?>（0为关闭）</label>
            </div>
            <div class="alert alert-primary">
                <?= _lang('rss_feed_url'); ?>：<?= $blogurl . 'rss.php' ?>
            </div>
            <div class="custom-control custom-switch">
                <input class="custom-control-input" type="checkbox" value="y" name="isfullsearch" id="isfullsearch" <?= $conf_isfullsearch ?> />
                <label class="custom-control-label" for="isfullsearch"><?= _lang('full_text_search'); ?></label>
            </div>
            <div class="text-muted mt-3" style="font-size: 0.875rem;">
                <?= _lang('wysiwyg_editor_tip'); ?>：<a href="store.php?action=plu&sid=20"><?= _lang('install_tinymce_plugin'); ?></a>
            </div>
            <hr>
            <h4><?= _lang('upload_setting'); ?></h4>
            <div class="custom-control custom-switch mb-3">
                <input type="checkbox" value="y" name="isthumbnail" id="isthumbnail" class="custom-control-input" <?= $conf_isthumbnail ?> />
                <label class="custom-control-label" for="isthumbnail"><?= _lang('upload_thumb'); ?></label>
            </div>
            <div class="form-group form-inline" id="form_thumbnail_size" style="<?= empty($conf_isthumbnail) ? 'display:none;' : '' ?>">
                <input maxlength="5" style="width:100px;" class="form-control" value="<?= $att_imgmaxw ?>" name="att_imgmaxw" placeholder="宽" />
                <span class="mx-2 text-muted">x</span>
                <input maxlength="5" style="width:100px;" class="form-control" value="<?= $att_imgmaxh ?>" name="att_imgmaxh" placeholder="高" />
                <label class="ml-2"><?= _lang('max_size'); ?>（<?= _lang('unit_pixels'); ?>）</label>
            </div>
            <hr>
            <h4><?= _lang('panel_setting'); ?></h4>
            <div class="form-group form-inline">
                <input class="form-control" style="width:200px;" value="<?= $panel_menu_title ?>" name="panel_menu_title" id="panel_menu_title">
                <label for="panel_menu_title" class="ml-2"><?= _lang('sidebar_menu_title'); ?></label>
            </div>
            <div class="form-group">
                <div class="d-flex align-items-center flex-wrap">
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-toggle="modal" data-target="#hideMenuModal">
                        <i class="icofont-eye-blocked mr-1"></i><?= _lang('hide_menu'); ?>
                    </button>
                    <span class="ml-3 text-muted"><?= _lang('hidden'); ?>：</span>
                    <span id="hidden_menu_display" class="ml-1"></span>
                </div>
            </div>
            <div class="modal fade" id="hideMenuModal" tabindex="-1" role="dialog" aria-labelledby="hideMenuModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content border-0 shadow">
                        <div class="modal-header border-0">
                            <h5 class="modal-title" id="hideMenuModalLabel"><?= _lang('hide_menu'); ?></h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body py-2">
                            <div class="custom-control custom-switch mb-3">
                                <input class="custom-control-input menu-hide-checkbox" type="checkbox" value="y" name="hide_menu_dashboard" id="hide_menu_dashboard" data-name="<?= _lang('dashboard'); ?>" <?= $conf_hide_menu_dashboard ?> />
                                <label class="custom-control-label" for="hide_menu_dashboard"><?= _lang('dashboard'); ?></label>
                            </div>
                            <div class="custom-control custom-switch mb-3">
                                <input class="custom-control-input menu-hide-checkbox" type="checkbox" value="y" name="hide_menu_comment" id="hide_menu_comment" data-name="<?= _lang('comment'); ?>" <?= $conf_hide_menu_comment ?> />
                                <label class="custom-control-label" for="hide_menu_comment"><?= _lang('comment'); ?></label>
                            </div>
                            <div class="custom-control custom-switch mb-3">
                                <input class="custom-control-input menu-hide-checkbox" type="checkbox" value="y" name="hide_menu_twitter" id="hide_menu_twitter" data-name="<?= _lang('twitter'); ?>" <?= $conf_hide_menu_twitter ?> />
                                <label class="custom-control-label" for="hide_menu_twitter"><?= _lang('twitter'); ?></label>
                            </div>
                            <div class="custom-control custom-switch mb-3">
                                <input class="custom-control-input menu-hide-checkbox" type="checkbox" value="y" name="hide_menu_data" id="hide_menu_data" data-name="<?= _lang('data'); ?>" <?= $conf_hide_menu_data ?> />
                                <label class="custom-control-label" for="hide_menu_data"><?= _lang('data'); ?></label>
                            </div>
                        </div>
                        <div class="modal-footer border-0">
                            <button type="button" class="btn btn-sm btn-light" data-dismiss="modal"><?= _lang('cancel'); ?></button>
                            <button type="button" class="btn btn-sm btn-primary" id="save_hide_menu_btn"><?= _lang('save'); ?></button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="mt-4">
                <a href="https://www.emlog.net/docs/install/config" target="_blank" class="text-secondary"><?= _lang('more_options'); ?> <i class="icofont-external-link"></i></a>
            </div>
            <hr>
            <input name="token" id="token" value="<?= LoginAuth::genToken() ?>" type="hidden" />
            <input type="submit" value="<?= _lang('save_setting'); ?>" class="btn btn-sm btn-success" />
        </form>
    </div>
</div>

<?php include View::getAdmView('media_lib'); ?>

<script>
    /**
     * 插入/选择站点图标
     * @param {string} url 图标URL
     */
    function insert_favicon(url) {
        $("#favicon_preview").attr("src", url).show();
        $("#favicon_placeholder").hide();
        $("#favicon_val").val(url);
        $("#favicon_rm").show();
        $('#mediaModal').modal('hide');
    }

    $(function() {
        $("#menu_setting").addClass('active');
        setTimeout(hideActived, 3600);

        // 提交表单
        $("#setting_form").submit(function(event) {
            event.preventDefault();
            submitForm("#setting_form");
        });

        // 站点图标上传
        // 删除站点图标
        $('#favicon_rm').click(function(e) {
            e.preventDefault();
            e.stopPropagation();
            $("#favicon_preview").attr("src", "").hide();
            $("#favicon_placeholder").show();
            $("#favicon_val").val('');
            $('#favicon_rm').hide();
        });

        // 设置界面: 自动检测站点地址 如果设置“自动检测地址”，则设置 input 为只读，以表示该项是无效的
        if ($("#detect_url").prop("checked")) {
            $("[name=blogurl]").attr("readonly", "readonly")
        }
        $("#detect_url").click(function() {
            if ($(this).prop("checked")) {
                $("[name=blogurl]").attr("readonly", "readonly")
            } else {
                $("[name=blogurl]").removeAttr("readonly")
            }
        });

        // 评论分页开关切换
        $("#comment_paging").change(function() {
            if ($(this).is(':checked')) {
                $("#form_comment_pnum").show();
            } else {
                $("#form_comment_pnum").hide();
            }
        });

        // 上传图片生成缩略图开关切换
        $("#isthumbnail").change(function() {
            if ($(this).is(':checked')) {
                $("#form_thumbnail_size").show();
            } else {
                $("#form_thumbnail_size").hide();
            }
        });

        /**
         * 渲染已隐藏菜单标签列表
         * @return void
         */
        function renderHiddenMenus() {
            var hiddenNames = [];
            $('.menu-hide-checkbox:checked').each(function() {
                var name = $(this).data('name');
                if (name) {
                    hiddenNames.push(name);
                }
            });
            if (hiddenNames.length > 0) {
                var html = '';
                for (var i = 0; i < hiddenNames.length; i++) {
                    html += '<span class="badge badge-secondary mr-1">' + $('<div>').text(hiddenNames[i]).html() + '</span>';
                }
                $('#hidden_menu_display').html(html);
            } else {
                $('#hidden_menu_display').html('<span class="text-muted small"><?= _lang('none'); ?></span>');
            }
        }

        renderHiddenMenus();

        var hideMenuConfirmed = false;
        var originalHideMenuState = {};

        $('#hideMenuModal').on('show.bs.modal', function() {
            hideMenuConfirmed = false;
            $('.menu-hide-checkbox').each(function() {
                originalHideMenuState[$(this).attr('id')] = $(this).prop('checked');
            });
        });

        $('#save_hide_menu_btn').click(function() {
            hideMenuConfirmed = true;
            renderHiddenMenus();
            $('#hideMenuModal').modal('hide');
            submitForm("#setting_form");
        });

        $('#hideMenuModal').on('hidden.bs.modal', function() {
            if (!hideMenuConfirmed) {
                $('.menu-hide-checkbox').each(function() {
                    var id = $(this).attr('id');
                    if (originalHideMenuState.hasOwnProperty(id)) {
                        $(this).prop('checked', originalHideMenuState[id]);
                    }
                });
                renderHiddenMenus();
            }
        });
    });
</script>