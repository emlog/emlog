<?php defined('EMLOG_ROOT') || exit('access denied!'); ?>
<!doctype html>
<html lang="<?= _currentHtmlLang() ?>">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name=renderer content=webkit>
    <title><?= _lang('admin_center') ?> - <?= Option::get('blogname') ?></title>
    <?php if (Option::get('favicon')): ?>
        <link rel="shortcut icon" href="<?= Option::get('favicon') ?>" />
    <?php endif; ?>
    <link rel="stylesheet" type="text/css" href="./editor.md/css/editormd.css?t=<?= Option::EMLOG_VERSION_TIMESTAMP ?>">
    <link rel="stylesheet" type="text/css" href="./views/css/bootstrap-sbadmin-4.5.3.css?t=<?= Option::EMLOG_VERSION_TIMESTAMP ?>">
    <link rel="stylesheet" type="text/css" href="./views/css/css-main.css?t=<?= Option::EMLOG_VERSION_TIMESTAMP ?>">
    <link rel="stylesheet" type="text/css" href="./views/css/icofont/icofont.min.css?t=<?= Option::EMLOG_VERSION_TIMESTAMP ?>">
    <link rel="stylesheet" type="text/css" href="./views/css/dropzone.css?t=<?= Option::EMLOG_VERSION_TIMESTAMP ?>">
    <link rel="stylesheet" type="text/css" href="./views/css/cropper.min.css?t=<?= Option::EMLOG_VERSION_TIMESTAMP ?>">
    <script src="./views/js/jquery.min.3.5.1.js?t=<?= Option::EMLOG_VERSION_TIMESTAMP ?>"></script>
    <script src="./views/js/bootstrap.bundle.min.4.6.js?t=<?= Option::EMLOG_VERSION_TIMESTAMP ?>"></script>
    <script src="./views/js/jquery-ui.min.js?t=<?= Option::EMLOG_VERSION_TIMESTAMP ?>"></script>
    <script src="./views/js/jquery.ui.touch-punch.min.js?t=<?= Option::EMLOG_VERSION_TIMESTAMP ?>"></script>
    <script src="./views/js/jquery.ui.timepicker-addon.min.js?t=<?= Option::EMLOG_VERSION_TIMESTAMP ?>"></script>
    <script src="./views/js/js.cookie-2.2.1.min.js?t=<?= Option::EMLOG_VERSION_TIMESTAMP ?>"></script>
    <script src="./views/js/cropper.min.js?t=<?= Option::EMLOG_VERSION_TIMESTAMP ?>"></script>
    <script>
        var _langJS = <?= json_encode(EmLang::getInstance()->getJsLang()); ?>;
        var em_csrf_token = '<?= LoginAuth::genToken() ?>';
    </script>
    <script src="./views/js/common.js?t=<?= Option::EMLOG_VERSION_TIMESTAMP ?>"></script>
    <script src="./views/components/layer/layer.js?t=<?= Option::EMLOG_VERSION_TIMESTAMP ?>"></script>
    <script src="./views/components/message.min.js?t=<?= Option::EMLOG_VERSION_TIMESTAMP ?>"></script>
    <?php doAction('adm_head') ?>
</head>

<body id="page-top">
    <div id="editor-md-dialog"></div>
    <div id="wrapper">
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion sd-hidden rounded-em-lg m-1" id="accordionSidebar">
            <li class="nav-item active emlog_title" id="menu_home">
                <a class="nav-link" href="./"><?= subString(Option::get('panel_menu_title'), 0, 11) ?: 'EMLOG PRO' ?></a>
            </li>
            <hr class="sidebar-divider my-0">
            <?php if (!Option::isMenuHidden('dashboard')): ?>
                <li class="nav-item" id="menu_panel">
                    <a class="nav-link" href="./"><i class="icofont-dashboard icofont-1x"></i><span><?= _lang('dashboard') ?></span></a>
                </li>
            <?php endif; ?>
            <?php
            $checknum = User::haveEditPermission() ? (isset($sta_cache['checknum']) ? (int)$sta_cache['checknum'] : 0) : 0;
            ?>
            <li class="nav-item" id="menu_category_content">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#menu_content" aria-expanded="true" aria-controls="menu_content">
                    <i class="icofont-pencil-alt-5"></i><span><?= _lang('article') ?><?php if ($checknum > 0): ?><i class="sidebar-update-dot" title="<?= _lang('pending_audit') ?> (<?= $checknum ?>)"></i><?php endif; ?></span>
                </a>
                <div id="menu_content" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar" style="z-index: 1055;">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item" id="menu_write" href="article.php?action=write"><?= _lang('write_article') ?></a>
                        <a class="collapse-item" id="menu_log" href="article.php"><?= _lang('article') ?><?php if ($checknum > 0): ?><i class="sidebar-update-dot" title="<?= _lang('pending_audit') ?> (<?= $checknum ?>)"></i><?php endif; ?></a>
                        <a class="collapse-item" id="menu_draft" href="article.php?draft=1"><?= _lang('draft') ?></a>
                        <?php if (User::isAdmin()): ?>
                            <a class="collapse-item" id="menu_sort" href="sort.php"><?= _lang('category') ?></a>
                            <a class="collapse-item" id="menu_tag" href="tag.php"><?= _lang('tag') ?></a>
                        <?php endif ?>
                    </div>
                </div>
            </li>
            <?php if (!Option::isMenuHidden('comment')): ?>
                <li class="nav-item" id="menu_cm">
                    <?php
                    $hidecmnum = User::haveEditPermission() ? (isset($sta_cache['hidecomnum']) ? (int)$sta_cache['hidecomnum'] : 0) : (isset($sta_cache[UID]['hidecommentnum']) ? (int)$sta_cache[UID]['hidecommentnum'] : 0);
                    ?>
                    <a class="nav-link" href="comment.php">
                        <i class="icofont-comment"></i><span><?= _lang('comment') ?><?php if ($hidecmnum > 0): ?><i class="sidebar-update-dot" title="<?= _lang('pending_audit') ?> (<?= $hidecmnum ?>)"></i><?php endif; ?></span>
                    </a>
                </li>
            <?php endif; ?>
            <?php if (!Option::isMenuHidden('twitter')): ?>
                <li class="nav-item" id="menu_twitter">
                    <a class="nav-link" href="twitter.php"><i class="icofont-penalty-card"></i><span><?= _lang('twitter') ?></span></a>
                </li>
            <?php endif; ?>
            <li class="nav-item" id="menu_media">
                <a class="nav-link" href="media.php"><i class="icofont-image"></i><span><?= _lang('media') ?></span></a>
            </li>
            <?php if (User::isAdmin()): ?>
                <li class="nav-item" id="menu_user">
                    <a class="nav-link" href="user.php"><i class="icofont-user"></i><span><?= _lang('user') ?></span></a>
                </li>
                <li class="nav-item" id="menu_category_view">
                    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#menu_view" aria-expanded="true" aria-controls="menu_view">
                        <i class="icofont-paint"></i><span><?= _lang('appearance') ?></span>
                    </a>
                    <div id="menu_view" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar" style="z-index: 1055;">
                        <div class="bg-white py-2 collapse-inner rounded">
                            <div class="d-flex align-items-center justify-content-between">
                                <a class="collapse-item flex-grow-1 mr-0" id="menu_tpl" href="template.php"><?= _lang('template') ?></a>
                                <a class="collapse-item text-secondary ml-0" id="menu_tpl_setting" href="template.php?setting=1" title="<?= _lang('template_setting') ?>"><i class="icofont-options"></i></a>
                            </div>
                            <a class="collapse-item" id="menu_navi" href="navbar.php"><?= _lang('navbar') ?></a>
                            <a class="collapse-item" id="menu_widget" href="widgets.php"><?= _lang('widget') ?></a>
                            <a class="collapse-item" id="menu_page" href="page.php"><?= _lang('page') ?></a>
                            <a class="collapse-item" id="menu_link" href="link.php"><?= _lang('link') ?></a>
                        </div>
                    </div>
                </li>
                <li class="nav-item" id="menu_category_ext">
                    <a class="nav-link" href="plugin.php"><i class="icofont-plugin"></i><span><?= _lang('plugin') ?></span></a>
                </li>
                <?php if (!Option::isMenuHidden('data')): ?>
                <li class="nav-item" id="menu_category_data">
                    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#menu_data" aria-expanded="true" aria-controls="menu_data">
                        <i class="em-icon-svg"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 6 A8 3 0 1 0 20 6 A8 3 0 1 0 4 6 Z M4 7.8 V12 A8 3 0 0 0 20 12 V7.8 A8 3 0 0 1 4 7.8 Z M4 13.8 V18 A8 3 0 0 0 20 18 V13.8 A8 3 0 0 1 4 13.8 Z"/></svg></i><span><?= _lang('data') ?></span>
                    </a>
                    <div id="menu_data" class="collapse" aria-labelledby="headingUtilities" data-parent="#accordionSidebar">
                        <div class="bg-white py-2 collapse-inner rounded">
                            <a class="collapse-item" id="menu_data_orders" href="data.php"><?= _lang('data_orders') ?></a>
                            <a class="collapse-item" id="menu_data_credits" href="data.php?action=credits"><?= _lang('data_credits') ?></a>
                            <?php doAction('adm_menu_data') ?>
                        </div>
                    </div>
                </li>
                <?php endif; ?>
                <li class="nav-item" id="menu_setting">
                    <a class="nav-link" href="setting.php"><i class="icofont-options"></i><span><?= _lang('setting') ?></span></a>
                </li>
                <?php if (!defined('OFFLINE_MODE') || OFFLINE_MODE !== true): ?>
                <li class="nav-item" id="menu_store">
                    <a class="nav-link" href="store.php"><i class="icofont-shopping-cart"></i><span><?= _lang('store') ?></span></a>
                </li>
                <?php endif ?>
                <hr class="sidebar-divider d-none d-md-block">
                <?php doAction('adm_menu') ?>
                <div class="text-center d-none d-md-inline">
                    <button class="rounded-circle border-0" id="sidebarToggle" type="button"></button>
                </div>
            <?php endif ?>
        </ul>
        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                <div class="container-fluid" id="main-container">
                    <nav class="navbar navbar-expand navbar-light topbar mb-4 mt-1 static-top shadow d-flex justify-content-between rounded-em-lg">
                        <div class="d-flex align-items-center">
                            <button id="sidebarToggleTop" class="btn d-md-none rounded-circle mr-3" type="button">
                                <i class="icofont-navigation-menu"></i>
                            </button>
                            <!-- Avatar, Nickname -->
                            <div class="d-flex align-items-center mr-2">
                                <a class="mr-2" href="blogger.php">
                                    <img src="<?= User::getAvatar(isset($currentUser['photo']) ? $currentUser['photo'] : '') ?>"
                                        alt="avatar" class="rounded-circle border border-mute"
                                        style="width: 26px; height: 26px; object-fit: cover;">
                                </a>
                                <a href="blogger.php" class="text-gray-800 small d-none d-sm-inline" style="text-decoration: none;" title="<?= isset($currentUser['nickname']) ? htmlspecialchars($currentUser['nickname']) : '' ?>"><?= isset($currentUser['nickname']) ? htmlspecialchars(subString($currentUser['nickname'], 0, 8)) : '' ?></a>
                            </div>

                            <?php if (User::isAdmin()): // 仅管理员显示顶部 AI 助手和快捷菜单 
                            ?>
                                <div class="topbar-divider d-none d-sm-block"></div>

                                <!-- AI chat button -->
                                <div id="ai-chat-btn-container" class="d-inline-block align-middle ml-2">
                                    <a href="#" class="mr-2 shortcut-link align-middle" data-toggle="modal" data-target="#aiChatModal" title="AI对话" style="display: inline-block; line-height: 1;">
                                        <svg width="18" height="18" viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg" version="1.1" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" style="vertical-align: middle;">
                                            <rect height="7.5" width="12.5" y="5.75" x="1.75" />
                                            <path d="m10.75 8.75v1.5m-5.5-1.5v1.5m-.5-7.5 3.25 3 3.25-3" />
                                        </svg>
                                    </a>
                                </div>

                                <!-- shortcut bar -->
                                <div id="shortcut-bar-container" class="d-none d-md-inline-block align-middle ml-2">
                                    <div id="shortcut-bar-content" class="d-inline-block text-nowrap">
                                        <?php foreach ($shortcuts as $item): ?>
                                            <a href="<?= htmlspecialchars($item['url'], ENT_QUOTES, 'UTF-8') ?>" class="mr-2 shortcut-link"><?= htmlspecialchars($item['name']) ?></a>
                                        <?php endforeach; ?>
                                        <a href="#" class="mr-2 shortcut-link" data-toggle="modal" data-target="#shortcutModal" title="<?= _lang('add_shortcut') ?>"><i class="icofont-plus"></i></a>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div>
                            <ul class="navbar-nav ml-auto">
                                <li class="nav-item dropdown no-arrow mx-1">
                                    <a class="nav-link" href=".." target="_blank" role="button">
                                        <?php
                                        $blog_name = Option::get('blogname');
                                        echo empty($blog_name) ? _lang('view_site') : subString($blog_name, 0, 12);
                                        ?>
                                    </a>
                                </li>
                                <li class="topbar-divider d-none d-sm-block"></li>
                                <li class="nav-item mx-1">
                                    <a class="nav-link" href="account.php?action=logout" title="<?= _lang('logout') ?>" role="button">
                                        <i class="icofont-logout icofont-1x"></i>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </nav>