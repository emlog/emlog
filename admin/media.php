<?php

/**
 * media
 * @package EMLOG
 * 
 */

/**
 * @var string $action
 * @var object $CACHE
 */

require_once 'globals.php';

$DB = Database::getInstance();

$Media_Model = new Media_Model();
$MediaSortModel = new MediaSort_Model();

if (empty($action)) {
    $sid = Input::getStrVar('sid'); // 分类ID , na未分类
    $page = Input::getIntVar('page', 1);
    $date = Input::getStrVar('date');
    $uid = Input::getIntVar('uid');
    $keyword = Input::getStrVar('keyword');
    $show = Input::getStrVar('show');
    $perpage_num = Input::getIntVar('perpage_num');

    if (!User::haveEditPermission()) {
        $uid = UID;
    }

    if ($show === 'list' || $show === 'grid') {
        if (User::haveEditPermission()) {
            Option::updateOption('media_show_model', $show);
            $CACHE->updateCache('options');
        }
    } else {
        $show = Option::get('media_show_model');
        if ($show !== 'list' && $show !== 'grid') {
            $show = 'grid';
        }
    }

    if ($perpage_num > 0) {
        $perPage = min(200, $perpage_num);
        if (User::haveEditPermission()) {
            Option::updateOption('admin_media_perpage_num', $perPage);
            $CACHE->updateCache('options');
        }
    } else {
        $admin_article_perpage_num = Option::get('admin_media_perpage_num');
        $perPage = $admin_article_perpage_num ? $admin_article_perpage_num : 24;
    }

    $page_url = 'media.php?';
    $page_url .= $sid ? "sid=$sid&" : '';
    $page_url .= $date ? "date=$date&" : '';
    $page_url .= $uid ? "uid=$uid&" : '';
    $page_url .= $keyword ? "keyword=$keyword&" : '';
    $dateTime = $date ? $date . ' 23:59:59' : '';
    $medias = $Media_Model->getMedias($page, $perPage, $uid, $sid, strtotime($dateTime), $keyword);
    $count = $Media_Model->getMediaCount($uid, $sid, strtotime($dateTime), $keyword);
    $page = pagination($count, $perPage, $page, $page_url . 'page=');

    $sorts = $MediaSortModel->getSorts();

    include View::getAdmView(User::haveEditPermission() ? 'header' : 'uc_header');
    require_once(View::getAdmView('media'));
    include View::getAdmView(User::haveEditPermission() ? 'footer' : 'uc_footer');
    View::output();
}

if ($action === 'lib') {
    $sid = Input::getIntVar('sid');
    $page = Input::getIntVar('page', 1);
    $keyword = Input::getStrVar('keyword');
    $uid = User::haveEditPermission() ? null : UID;
    $perPageCount = 12;

    $medias = $Media_Model->getMedias($page, $perPageCount, $uid, $sid, '', $keyword);
    $count = $Media_Model->getMediaCount($uid, $sid, '', $keyword);

    $ret['hasMore'] = !(count($medias) < $perPageCount);
    foreach ($medias as $v) {
        $data['media_id'] = $v['aid'];
        $data['media_alias'] = $v['alias'];
        $data['media_path'] = $v['filepath'];
        $data['media_url'] = rmUrlParams(getFileUrl($v['filepath']));
        $data['media_down_url'] = BLOG_URL . '?resource_alias=' . $v['alias'];
        $data['media_down_url_pub'] = BLOG_URL . '?resource_alias=' . $v['alias'] . '&resource_filename=' . $v['filename_without_ext'];
        $data['media_name'] = $v['filename'];
        $data['attsize'] = $v['attsize'];
        $data['media_type'] = '';
        $data['media_icon'] = "./views/images/fnone.webp";
        if (isImage($v['mimetype'])) {
            $data['media_icon'] = getFileUrl($v['filepath_thum']);
            $data['media_type'] = 'image';
        } elseif (isZip($v['filename'])) {
            $data['media_icon'] = "./views/images/zip.webp";
            $data['media_type'] = 'zip';
        } elseif (isVideo($v['mimetype'])) {
            $data['media_type'] = 'video';
            $data['media_icon'] = "./views/images/video.webp";
        } elseif (isAudio($v['filename'])) {
            $data['media_type'] = 'audio';
            $data['media_icon'] = "./views/images/audio.webp";
        }
        $ret['images'][] = $data;
    }
    Output::ok($ret);
}

if ($action === 'upload') {
    $sid = Input::getIntVar('sid');
    $editor = isset($_GET['editor']) ? 1 : 0; // 是否来自Markdown编辑器的上传
    $attach = isset($_FILES['file']) ? $_FILES['file'] : '';
    if ($editor) {
        $attach = isset($_FILES['editormd-image-file']) ? $_FILES['editormd-image-file'] : '';
    }

    if (!User::haveEditPermission() && Option::get('forbid_user_upload') === 'y') {
        Media::uploadRespond(['message' => '系统关闭了资源上传'], $editor);
    }

    $uploadCheckResult = Media::checkUpload($attach);
    if ($uploadCheckResult !== true) {
        Media::uploadRespond(['message' => $uploadCheckResult], $editor);
    }

    $ret = '';

    addAction('upload_media', 'upload2local');
    doOnceAction('upload_media', $attach, $ret);

    if (empty($ret['success'])) {
        Media::uploadRespond($ret, $editor);
    }

    $aid = $Media_Model->addMedia($ret['file_info'], $sid);
    Media::uploadRespond($ret, $editor, true);
}

if ($action === 'delete') {
    LoginAuth::checkToken();
    $aid = Input::getIntVar('aid');
    $sid = Input::getStrVar('sid');
    $Media_Model->deleteMedia($aid);
    $redirectUrl = 'media.php' . ($sid !== '' ? '?sid=' . rawurlencode($sid) : '');
    emDirect($redirectUrl);
}

if ($action === 'operate_media') {
    $operate = Input::postStrVar('operate');
    $sort = Input::postIntVar('sort');
    $aids = Input::postIntArray('aids', []);
    $sid = Input::postStrVar('sid');
    $baseUrl = 'media.php' . ($sid !== '' ? '?sid=' . rawurlencode($sid) : '');

    LoginAuth::checkToken();
    switch ($operate) {
        case 'del':
            foreach ($aids as $value) {
                $Media_Model->deleteMedia($value);
            }
            emDirect($baseUrl);
            break;
        case 'move':
            foreach ($aids as $id) {
                $Media_Model->updateMedia(['sortid' => $sort], $id);
            }
            $params = $sid !== '' ? array('sid' => $sid) : array();
            FlashMsg::redirectAdmin('media', 'active_mov', $params);
            break;
    }
}

if ($action === 'update_media') {
    $filename = Input::postStrVar('filename');
    $id = Input::postIntVar('id');
    $sid = Input::postStrVar('sid');
    $baseUrl = './media.php' . ($sid !== '' ? '?sid=' . rawurlencode($sid) : '');

    if (empty($filename)) {
        $params = $sid !== '' ? array('sid' => $sid) : array();
        FlashMsg::redirectAdmin('media', 'error_a', $params);
    }

    $Media_Model->updateMedia(["filename" => $filename], $id);
    $params = $sid !== '' ? array('sid' => $sid) : array();
    FlashMsg::redirectAdmin('media', 'active_edit', $params);
}

if ($action === 'add_media_sort') {
    if (!User::isAdmin()) {
        emMsg('权限不足！', './');
    }
    $sortname = Input::postStrVar('sortname');
    if (empty($sortname)) {
        FlashMsg::redirectAdmin('media', 'error_a');
    }

    $MediaSortModel->addSort($sortname);
    FlashMsg::redirectAdmin('media', 'active_add');
}

if ($action === 'update_media_sort') {
    if (!User::isAdmin()) {
        emMsg('权限不足！', './');
    }
    $sortname = Input::postStrVar('sortname');
    $id = Input::postIntVar('id');

    if (empty($sortname)) {
        FlashMsg::redirectAdmin('media', 'error_a');
    }

    $MediaSortModel->updateSort(["sortname" => $sortname], $id);
    FlashMsg::redirectAdmin('media', 'active_edit');
}

if ($action === 'add_external_resource') {
    LoginAuth::checkToken();

    $external_url = Input::postStrVar('external_url');
    $resource_name = Input::postStrVar('resource_name');
    $resource_sort = Input::postIntVar('resource_sort');

    if (empty($external_url)) {
        FlashMsg::redirectAdmin('media', 'error_a');
    }

    if (!filter_var($external_url, FILTER_VALIDATE_URL)) {
        FlashMsg::redirectAdmin('media', 'error_url');
    }

    $parsed_url = parse_url($external_url);
    $url_path = isset($parsed_url['path']) ? $parsed_url['path'] : '';
    $path_info = pathinfo($url_path);

    if (empty($resource_name)) {
        $resource_name = !empty($path_info['basename']) ? $path_info['basename'] : 'external_resource_' . time();
    }

    $file_extension = isset($path_info['extension']) ? strtolower($path_info['extension']) : '';
    $mime_type = get_mimetype($file_extension);

    $file_info = [
        'file_name' => $resource_name,
        'size' => 0,
        'file_path' => $external_url,
        'mime_type' => $mime_type,
        'width' => 0,
        'height' => 0
    ];

    $aid = $Media_Model->addMedia($file_info, $resource_sort);
    FlashMsg::redirectAdmin('media', 'active_add');
}

if ($action === 'del_media_sort') {
    if (!User::isAdmin()) {
        emMsg('权限不足！', './');
    }
    $id = Input::getIntVar('id');

    LoginAuth::checkToken();

    $MediaSortModel->deleteSort($id);
    emDirect("./media.php");
}
