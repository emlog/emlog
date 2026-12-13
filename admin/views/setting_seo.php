<?php defined('EMLOG_ROOT') || exit('access denied!'); ?>
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h4 mb-0 text-gray-800"><?= _lang('setting'); ?></h1>
</div>
<div class="panel-heading">
    <ul class="nav nav-pills">
        <li class="nav-item"><a class="nav-link" href="./setting.php"><?= _lang('setting_basic'); ?></a></li>
        <li class="nav-item"><a class="nav-link" href="./setting.php?action=user"><?= _lang('setting_user'); ?></a></li>
        <li class="nav-item"><a class="nav-link" href="./setting.php?action=mail"><?= _lang('setting_mail'); ?></a></li>
        <li class="nav-item"><a class="nav-link active" href="./setting.php?action=seo"><?= _lang('setting_seo'); ?></a></li>
        <li class="nav-item"><a class="nav-link" href="./setting.php?action=ai"><?= _lang('setting_ai'); ?></a></li>
        <li class="nav-item"><a class="nav-link" href="./setting.php?action=api"><?= _lang('setting_api'); ?></a></li>
        <li class="nav-item"><a class="nav-link" href="./setting.php?action=backup">备份/还原</a></li>
        <li class="nav-item"><a class="nav-link" href="./blogger.php"><?= _lang('setting_profile'); ?></a></li>
    </ul>
</div>
<div class="card shadow mb-4 mt-2">
    <div class="card-body">
        <form action="setting.php?action=seo_save" method="post" name="seo_setting_form" id="seo_setting_form">
            <h4><?= _lang('article_link'); ?></h4>
            <div class="table-responsive">
                <table class="table table-striped">
                    <tbody>
                        <tr>
                            <td>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="permalink" id="permalink0" value="0" <?= $ex0 ?>>
                                    <label class="form-check-label" for="permalink0"><?= _lang('link_format_default'); ?></label>
                                </div>
                            </td>
                            <td><span class="permalink_url"><?= BLOG_URL ?>?post=1</span></td>
                        </tr>
                        <tr>
                            <td>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="permalink" id="permalink1" value="1" <?= $ex1 ?>>
                                    <label class="form-check-label" for="permalink1"><?= _lang('link_format_file'); ?></label>
                                </div>
                            </td>
                            <td><span class="permalink_url"><?= BLOG_URL ?>post-1.html</span></td>
                        </tr>
                        <tr>
                            <td>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="permalink" id="permalink2" value="2" <?= $ex2 ?>>
                                    <label class="form-check-label" for="permalink2"><?= _lang('link_format_dir'); ?></label>
                                </div>
                            </td>
                            <td><span class="permalink_url"><?= BLOG_URL ?>post/1</span></td>
                        </tr>
                        <tr>
                            <td>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="permalink" id="permalink3" value="3" <?= $ex3 ?>>
                                    <label class="form-check-label" for="permalink3"><?= _lang('link_format_category'); ?></label>
                                </div>
                            </td>
                            <td><span class="permalink_url"><?= BLOG_URL ?>category/1.html</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="custom-control custom-switch">
                <input class="custom-control-input" type="checkbox" value="y" name="isalias" id="isalias" <?= $isalias ?> />
                <label class="custom-control-label" for="isalias"><?= _lang('enable_link_alias'); ?>：<span class="permalink_url"><?= BLOG_URL ?>abc</span></label>
            </div>
            <div class="custom-control custom-switch">
                <input class="custom-control-input" type="checkbox" value="y" name="isalias_html" id="isalias_html" <?= $isalias_html ?> />
                <label class="custom-control-label" for="isalias_html"><?= _lang('enable_link_alias_html'); ?>：<span class="permalink_url"><?= BLOG_URL ?>abc.html</span></label>
            </div>
            <div class="custom-control custom-switch">
                <input class="custom-control-input" type="checkbox" value="y" name="is_sample_url" id="is_sample_url" <?= $is_sample_url ?> />
                <label class="custom-control-label" for="is_sample_url"><?= _lang('enable_simple_url'); ?></label>
            </div>
            <div class="alert alert-warning mt-3">
                <div><?= _lang('url_rewrite_warning'); ?></div>
                <div class="mt-2 d-flex flex-wrap align-items-center small">
                    <a href="#nginxRuleCollapse" class="alert-link mr-3" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="nginxRuleCollapse" id="toggleNginxRule">
                        <i class="icofont-rounded-right"></i> <?= _lang('nginx_rewrite_rule'); ?>
                    </a>
                    <span><?= _lang('more_rewrite_rules'); ?>：<a href="https://www.emlog.net/docs/faq" target="_blank" class="alert-link"><?= _lang('faq'); ?> <i class="icofont-external-link"></i></a></span>
                </div>
                <div class="collapse mt-2" id="nginxRuleCollapse">
                    <div class="position-relative">
                        <pre class="bg-light border rounded p-2 mb-0 small text-dark" id="nginxRuleCode"><code>location / {
    index index.php index.html;
    if (!-e $request_filename){
        rewrite ^/(.*)$ /index.php last;
    }
}</code></pre>
                        <button type="button" class="btn btn-sm btn-outline-secondary position-absolute" id="copyNginxRule" style="top: 6px; right: 6px;">
                            <i class="icofont-ui-copy"></i>
                        </button>
                    </div>
                </div>
            </div>
            <h4 class="mt-4"><?= _lang('header_info'); ?></h4>
            <div class="form-group">
                <label><?= _lang('site_browser_title'); ?></label>
                <input class="form-control" value="<?= $site_title ?>" name="site_title">
            </div>
            <div class="form-group">
                <label><label><?= _lang('site_keywords'); ?></label></label>
                <input class="form-control" value="<?= $site_key ?>" name="site_key">
            </div>
            <div class="form-group">
                <label><label><?= _lang('site_description'); ?></label></label>
                <textarea name="site_description" class="form-control"><?= $site_description ?></textarea>
            </div>
            <div class="form-group">
                <label><?= _lang('article_title_style'); ?></label>
                <select name="log_title_style" class="form-control">
                    <option value="0" <?= $opt0 ?>><?= _lang('article_title'); ?></option>
                    <option value="1" <?= $opt1 ?>><?= _lang('article_site_title'); ?></option>
                    <option value="2" <?= $opt2 ?>><?= _lang('article_site_browser_title'); ?></option>
                </select>
            </div>
            <input name="token" id="token" value="<?= LoginAuth::genToken() ?>" type="hidden" />
            <input type="submit" value="<?= _lang('save_setting'); ?>" class="btn btn-sm btn-success" />
        </form>
    </div>
</div>

<!-- 更多SEO功能区域 -->
<div class="card shadow mb-4">
    <div class="card-header">
        <h5 class="mb-0"><?= _lang('more_seo_feature'); ?></h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-3 mb-3">
                <div class="card h-100">
                    <div class="card-body d-flex flex-column align-items-center justify-content-center">
                        <a type="button" class="" href="store.php?keyword=站点地图">
                            <?= _lang('sitemap_plugin'); ?>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card h-100">
                    <div class="card-body d-flex flex-column align-items-center justify-content-center">
                        <a type="button" class="" href="store.php?keyword=站点推送-爬虫记录">
                            <?= _lang('spider_log_plugin'); ?>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card h-100">
                    <div class="card-body d-flex flex-column align-items-center justify-content-center">
                        <a type="button" class="" href="store.php?action=plu&sid=2">
                            <?= _lang('more_seo_plugins'); ?>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    $(function() {
        setTimeout(hideActived, 3600);
        $("#menu_category_sys").addClass('active');
        $("#menu_sys").addClass('show');
        $("#menu_setting").addClass('active');

        // 提交表单
        $("#seo_setting_form").submit(function(event) {
            event.preventDefault();
            submitForm("#seo_setting_form");
        });

        // 切换 Nginx 伪静态规则展开/收起图标
        $("#nginxRuleCollapse").on("show.bs.collapse", function() {
            $("#toggleNginxRule i").removeClass("icofont-rounded-right").addClass("icofont-rounded-down");
        }).on("hide.bs.collapse", function() {
            $("#toggleNginxRule i").removeClass("icofont-rounded-down").addClass("icofont-rounded-right");
        });

        // 复制 Nginx 伪静态规则
        $("#copyNginxRule").click(function() {
            var codeText = $("#nginxRuleCode").text();
            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(codeText).then(function() {
                    cocoMessage.success('<?= _lang('copy_success'); ?>', 2000);
                });
            } else {
                var $temp = $("<textarea>");
                $("body").append($temp);
                $temp.val(codeText).select();
                document.execCommand("copy");
                $temp.remove();
                cocoMessage.success('<?= _lang('copy_success'); ?>', 2000);
            }
        });
    });
</script>