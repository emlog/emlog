<?php

/**
 * comments
 *
 * @package EMLOG
 * 
 */

/**
 * @var string $action
 * @var object $CACHE
 */

require_once 'globals.php';

$Comment_Model = new Comment_Model();

if (!$action) {
    $blogId = Input::getIntVar('gid');
    $uid = Input::getIntVar('uid');
    $hide = Input::getStrVar('hide');
    $page = Input::getIntVar('page', 1);
    $perpage_num = Input::getIntVar('perpage_num');

    $addUrl_0 = $uid ? "uid=$uid&" : '';
    $addUrl_1 = $blogId ? "gid=$blogId&" : '';
    $addUrl_2 = $hide ? "hide=$hide&" : '';
    $addUrl = $addUrl_0 . $addUrl_1 . $addUrl_2;

    if ($perpage_num > 0) {
        $perPage = min(200, $perpage_num);
        if (User::haveEditPermission()) {
            Option::updateOption('admin_comment_perpage_num', $perPage);
            $CACHE->updateCache('options');
        }
    } else {
        $admin_comment_perpage_num = Option::get('admin_comment_perpage_num');
        $perPage = $admin_comment_perpage_num ? $admin_comment_perpage_num : 20;
    }

    $comment = $Comment_Model->getCommentsForAdmin($blogId, $uid, $hide, $page, $perPage);
    $cmnum = $Comment_Model->getCommentNum($blogId, $uid, $hide);
    $hideCommNum = $Comment_Model->getCommentNum($blogId, $uid, 'y');
    $pageurl = pagination($cmnum, $perPage, $page, "comment.php?{$addUrl}page=");

    include View::getAdmView(User::haveEditPermission() ? 'header' : 'uc_header');
    require_once(View::getAdmView('comment'));
    include View::getAdmView(User::haveEditPermission() ? 'footer' : 'uc_footer');
    View::output();
}

if ($action === 'del') {
    $id = Input::getIntVar('id');

    LoginAuth::checkToken();

    $Comment_Model->delComment($id);
    $CACHE->updateCache(array('sta', 'comment'));
    emDirect("./comment.php");
}

if ($action === 'delbyip') {
    LoginAuth::checkToken();
    if (!User::haveEditPermission()) {
        emMsg('权限不足！', './');
    }
    $ip = Input::getStrVar('ip');
    $Comment_Model->delCommentByIp($ip);
    $CACHE->updateCache(array('sta', 'comment'));
    emDirect("./comment.php");
}

if ($action === 'pub') {
    LoginAuth::checkToken();
    if (!User::haveEditPermission()) {
        emMsg('权限不足！', './');
    }

    $id = Input::getIntVar('id');

    $Comment_Model->showComment($id);
    doAction('pub_comment', $id);
    $CACHE->updateCache(array('sta', 'comment'));
    FlashMsg::redirectAdmin('comment', 'active_show');
}

if ($action === 'batch_operation') {
    LoginAuth::checkToken();
    $operate = Input::postStrVar('operate');
    $comments = Input::postIntArray('com', []);

    if (empty($comments)) {
        FlashMsg::redirectAdmin('comment', 'error_a');
    }

    switch ($operate) {
        case 'del':
            $Comment_Model->batchComment('delcom', $comments);
            $CACHE->updateCache(array('sta', 'comment'));
            emDirect("./comment.php");
            break;
        case 'hide':
            $Comment_Model->batchComment('hidecom', $comments);
            $CACHE->updateCache(array('sta', 'comment'));
            FlashMsg::redirectAdmin('comment', 'active_hide');
            break;
        case 'pub':
            if (!User::haveEditPermission()) {
                emMsg('权限不足！', './');
            }
            $Comment_Model->batchComment('showcom', $comments);
            $CACHE->updateCache(array('sta', 'comment'));
            FlashMsg::redirectAdmin('comment', 'active_show');
            break;
        case 'top':
            if (!User::haveEditPermission()) {
                emMsg('权限不足！', './');
            }
            $Comment_Model->batchComment('top', $comments);
            FlashMsg::redirectAdmin('comment', 'active_top');
            break;
        case 'untop':
            if (!User::haveEditPermission()) {
                emMsg('权限不足！', './');
            }
            $Comment_Model->batchComment('untop', $comments);
            FlashMsg::redirectAdmin('comment', 'active_untop');
            break;
        default:
            FlashMsg::redirectAdmin('comment', 'error_b');
    }
}

if ($action === 'doreply') {
    LoginAuth::checkToken();

    $reply = Input::postStrVar('reply');
    $commentId = Input::postIntVar('cid');
    $hide = Input::postStrVar('hide', 'n') === 'y' ? 'y' : 'n';

    if (empty($reply)) {
        FlashMsg::redirectAdmin('comment', 'error_c');
    }

    $comment = $Comment_Model->getOneComment($commentId);
    if (empty($comment)) {
        emMsg('评论不存在！', './comment.php');
    }

    // 校验当前用户是否有权操作该评论（防止低权限用户越权回复他人文章评论）
    $Comment_Model->isYoursComment($commentId);

    //回复一条待审核的评论，视为要将其公开（包括回复内容）
    if ($hide == 'y') {
        $Comment_Model->showComment($commentId);
        $hide = 'n';
    }

    $blogId = isset($comment['gid']) ? (int)$comment['gid'] : null;
    $content = '@' . addslashes($comment['poster']) . '：' . $reply;

    $Comment_Model->replyComment($blogId, $commentId, $content, $hide);
    $User_Model = new User_Model();
    $admin_info = $User_Model->getOneUser(UID);
    $admin_poster = isset($admin_info['nickname']) ? $admin_info['nickname'] : '';
    notice::sendNewCommentMail($reply, $blogId, $commentId, $admin_poster);

    $CACHE->updateCache('comment');
    $CACHE->updateCache('sta');
    doAction('comment_reply', $commentId, $reply);
    FlashMsg::redirectAdmin('comment', 'active_rep');
}

if ($action === 'edit') {
    if (!User::haveEditPermission()) {
        emMsg('权限不足！', './');
    }

    $comment = Input::postStrVar('comment');
    $poster = Input::postStrVar('poster');
    $url = Input::postStrVar('url');
    $commentId = Input::postIntVar('cid');

    if (empty($comment)) {
        FlashMsg::redirectAdmin('comment', 'error_e');
    }
    if (strlen($comment) > 60000) {
        FlashMsg::redirectAdmin('comment', 'error_d');
    }
    if (empty($poster)) {
        FlashMsg::redirectAdmin('comment', 'error_poster');
    }
    if (strlen($poster) > 100) {
        FlashMsg::redirectAdmin('comment', 'error_poster_len');
    }
    if ($url !== '') {
        if (strncasecmp($url, 'http://', 7) !== 0 && strncasecmp($url, 'https://', 8) !== 0) {
            $url = 'https://' . $url;
        }
        if (!filter_var($url, FILTER_VALIDATE_URL)) {
            FlashMsg::redirectAdmin('comment', 'error_url');
        }
    }

    $Comment_Model->editComment($commentId, $comment, $poster, $url);
    $CACHE->updateCache('comment');
    doAction('comment_edited', $commentId, $comment, $poster, $url);
    FlashMsg::redirectAdmin('comment', 'active_edit');
}

