<?php defined('EMLOG_ROOT') || exit('access denied!'); ?>
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h4 mb-0 text-gray-800"><?= _lang('setting'); ?></h1>
</div>
<div class="panel-heading">
    <ul class="nav nav-pills">
        <li class="nav-item"><a class="nav-link" href="./setting.php"><?= _lang('setting_basic'); ?></a></li>
        <li class="nav-item"><a class="nav-link active" href="./setting.php?action=user"><?= _lang('setting_user'); ?></a></li>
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
        <form action="setting.php?action=user_save" method="post" name="user_setting_form" id="user_setting_form">
            <div class="custom-control custom-switch">
                <input class="custom-control-input" type="checkbox" value="y" name="is_signup" id="is_signup" <?= $conf_is_signup ?> />
                <label class="custom-control-label" for="is_signup"><?= _lang('enable_register'); ?></label>
            </div>
            <div class="custom-control custom-switch">
                <input class="custom-control-input" type="checkbox" value="y" name="login_code" id="login_code" <?= $conf_login_code ?>>
                <label class="custom-control-label" for="login_code"><?= _lang('login_captcha'); ?></label>
            </div>
            <div class="custom-control custom-switch">
                <input class="custom-control-input" type="checkbox" value="y" name="email_code" id="email_code" <?= $conf_email_code ?>>
                <label class="custom-control-label" for="email_code"><?= _lang('register_email_code'); ?></label>
            </div>
            <div class="custom-control custom-switch">
                <input class="custom-control-input" type="checkbox" value="y" name="login_email_code" id="login_email_code" <?= $conf_login_email_code ?>>
                <label class="custom-control-label" for="login_email_code"><?= _lang('login_email_code'); ?></label>
            </div>
            <div class="custom-control custom-switch">
                <input class="custom-control-input" type="checkbox" value="y" name="login_phone_code" id="login_phone_code" <?= $conf_login_phone_code ?>>
                <label class="custom-control-label" for="login_phone_code">
                    <?= _lang('login_phone_code'); ?>
                    <?php if (!Sms::isSmsReady()): ?>
                        <a href="./store.php?keyword=短信发送插件" class="small ml-1"><?= _lang('sms_plugin_not_found'); ?></a>
                    <?php endif; ?>
                </label>
            </div>
            <hr>
            <div class="custom-control custom-switch">
                <input class="custom-control-input" type="checkbox" value="y" name="allow_user_twitter" id="allow_user_twitter" <?= $conf_allow_user_twitter ?> />
                <label class="custom-control-label" for="allow_user_twitter"><?= _lang('allow_user_twitter'); ?></label>
            </div>
            <div class="custom-control custom-switch">
                <input class="custom-control-input" type="checkbox" value="y" name="ischkarticle" id="ischkarticle" <?= $conf_ischkarticle ?> />
                <label class="custom-control-label" for="ischkarticle"><?= _lang('register_article_audit'); ?></label>
            </div>
            <div class="custom-control custom-switch">
                <input class="custom-control-input" type="checkbox" value="y" name="article_uneditable" id="article_uneditable" <?= $conf_article_uneditable ?> />
                <label class="custom-control-label" for="article_uneditable"><?= _lang('article_uneditable'); ?></label>
            </div>
            <div class="custom-control custom-switch mb-3">
                <input class="custom-control-input" type="checkbox" value="y" name="allow_user_post" id="allow_user_post" <?= $conf_allow_user_post ?> />
                <label class="custom-control-label" for="allow_user_post"><?= _lang('allow_user_post'); ?></label>
            </div>
            <div class="form-group form-inline" id="form_posts_per_day" style="<?= empty($conf_allow_user_post) ? 'display:none;' : '' ?>">
                <input class="form-control" style="width:100px;" value="<?= $posts_per_day ?>" type="number" min="0" name="posts_per_day" id="posts_per_day" />
                <label for="posts_per_day" class="ml-2"><?= _lang('register_post_limit'); ?></label>
            </div>
            <hr>
            <div class="custom-control custom-switch mb-3">
                <input class="custom-control-input" type="checkbox" value="y" name="forbid_user_upload" id="forbid_user_upload" <?= $conf_forbid_user_upload ?> />
                <label class="custom-control-label" for="forbid_user_upload"><?= _lang('forbid_register_upload'); ?></label>
            </div>
            <div class="form-group form-inline" id="form_att_maxsize" style="<?= !empty($conf_forbid_user_upload) ? 'display:none;' : '' ?>">
                <input type="number" min="0" style="width:100px;" class="form-control" value="<?= $att_maxsize ?>" name="att_maxsize" id="att_maxsize" />
                <label for="att_maxsize" class="ml-2"><?= _lang('register_upload_max'); ?></label>
            </div>
            <div class="form-group form-inline" id="form_att_type" style="<?= !empty($conf_forbid_user_upload) ? 'display:none;' : '' ?>">
                <input maxlength="200" style="width:260px;" class="form-control" value="<?= $att_type ?>" name="att_type" id="att_type" />
                <label for="att_type" class="ml-2"><?= _lang('register_upload_type'); ?>（<?= _lang('separate_by_comma'); ?>）</label>
            </div>
            <hr>
            <div class="form-group form-inline">
                <input class="form-control" style="width:100px;" value="<?= $posts_name ?>" name="posts_name" id="posts_name" />
                <label for="posts_name" class="ml-2"><?= _lang('user_article_alias'); ?>（<?= _lang('alias_example'); ?>）</label>
            </div>
            <div class="form-group form-inline">
                <input class="form-control" style="width:100px;" value="<?= $twitter_name ?>" name="twitter_name" id="twitter_name" />
                <label for="twitter_name" class="ml-2"><?= _lang('user_twitter_alias'); ?>（<?= _lang('twitter_alias_example'); ?>）</label>
            </div>
            <div class="form-group">
                <input name="token" id="token" value="<?= LoginAuth::genToken() ?>" type="hidden" />
                <input type="submit" value="<?= _lang('save_setting'); ?>" class="btn btn-sm btn-success" />
            </div>
        </form>
        <div class="alert alert-warning">
            <b><?= _lang('user_group'); ?></b><br>
            <?= _lang('user_group_intro_1'); ?><br>
            <?= _lang('user_group_intro_2'); ?><br>
            <?= _lang('user_group_intro_3'); ?><br>
        </div>
    </div>
</div>
<script>
    $(function() {
        $("#menu_category_sys").addClass('active');
        $("#menu_sys").addClass('show');
        $("#menu_setting").addClass('active');
        setTimeout(hideActived, 3600);

        // 允许注册用户发文开关切换
        $("#allow_user_post").change(function() {
            if ($(this).is(':checked')) {
                $("#form_posts_per_day").show();
                var postVal = parseInt($("#posts_per_day").val(), 10);
                if (isNaN(postVal) || postVal <= 0) {
                    $("#posts_per_day").val(10);
                }
            } else {
                $("#form_posts_per_day").hide();
            }
        });

        // 禁止注册用户上传图文资源开关切换
        $("#forbid_user_upload").change(function() {
            if ($(this).is(':checked')) {
                $("#form_att_maxsize").hide();
                $("#form_att_type").hide();
            } else {
                $("#form_att_maxsize").show();
                $("#form_att_type").show();
            }
        });

        // 提交表单
        $("#user_setting_form").submit(function(event) {
            event.preventDefault();
            var postVal = parseInt($("#posts_per_day").val(), 10);
            if ($("#allow_user_post").is(':checked') && (isNaN(postVal) || postVal <= 0)) {
                $("#allow_user_post").prop('checked', false);
                $("#form_posts_per_day").hide();
            }
            submitForm("#user_setting_form");
        });
    });
</script>