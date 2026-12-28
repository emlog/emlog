<?php

/**
 * Service: User
 *
 * @package EMLOG
 * 
 */

class User
{

    const ROLE_ADMIN = 'admin';     // 管理员、创始人
    const ROLE_WRITER = 'writer';   // 注册用户
    const ROLE_VISITOR = 'visitor'; // 游客
    const ROLE_EDITOR = 'editor';   // 内容编辑

    const USER_STATE_FORBID = 1;
    const USER_STATE_NORMAL = 0;

    static function isFounder($role = ROLE, $uid = UID)
    {
        $uid = (int)$uid;
        return $role == self::ROLE_ADMIN && $uid === 1;
    }

    static function isAdmin($role = ROLE)
    {
        return $role == self::ROLE_ADMIN;
    }

    static function isVisitor($role = ROLE)
    {
        return $role == self::ROLE_VISITOR;
    }

    static function isEditor($role = ROLE)
    {
        return $role == self::ROLE_EDITOR;
    }

    static function isWriter($role = ROLE)
    {
        return $role == self::ROLE_WRITER;
    }

    /**
     * @deprecated This function is deprecated and will be removed in the future. Use isWriter instead.
     */
    static function isWiter($role = ROLE)
    {
        return $role == self::ROLE_WRITER;
    }

    /**
     * @deprecated This function is deprecated and will be removed in the future. Use isVisitor instead.
     */
    static function isVistor($role = ROLE)
    {
        return $role == self::ROLE_VISITOR;
    }

    static function haveEditPermission($role = ROLE)
    {
        if (self::isAdmin($role)) {
            return true;
        }
        if (self::isEditor($role)) {
            return true;
        }
        return false;
    }

    static function getRoleName($role, $uid = 0)
    {
        $role_name = '';
        switch ($role) {
            case self::ROLE_ADMIN:
                $role_name = $uid == 1 ? _lang('role_founder') : _lang('role_admin');
                break;
            case self::ROLE_EDITOR:
                $role_name = _lang('role_editor');
                break;
            case self::ROLE_WRITER:
                $role_name = _lang('role_writer');
                break;
            case self::ROLE_VISITOR:
                $role_name = _lang('role_visitor');
                break;
        }
        return $role_name;
    }

    static function checkLoginCode($login_code)
    {
        if (!isset($_SESSION)) {
            session_start();
        }
        $session_code = isset($_SESSION['code']) ? $_SESSION['code'] : '';
        unset($_SESSION['code']);
        if ((!$login_code || $login_code !== $session_code) && Option::get('login_code') === 'y') {
            return false;
        }
        return true;
    }

    /**
     * 校验邮件验证码（可选校验绑定邮箱一致性与有效期）
     *
     * @param string $mail_code 验证码
     * @param string $mail 目标邮箱地址（传入时强制与 Session 中绑定邮箱匹配）
     * @return bool
     */
    static function checkMailCode($mail_code, $mail = '')
    {
        if (!isset($_SESSION)) {
            session_start();
        }
        $session_code = isset($_SESSION['mail_code']) ? $_SESSION['mail_code'] : '';
        $session_mail = isset($_SESSION['mail']) ? $_SESSION['mail'] : '';
        $session_time = isset($_SESSION['mail_code_time']) ? (int)$_SESSION['mail_code_time'] : 0;
        unset($_SESSION['mail_code'], $_SESSION['mail'], $_SESSION['mail_code_time']);

        // 若记录了发送时间，则限制验证码有效期为 15 分钟
        if ($session_time > 0 && time() - $session_time > 900) {
            return false;
        }
        if (empty($mail_code) || empty($session_code) || !hash_equals($session_code, $mail_code)) {
            return false;
        }
        if ($mail !== '' && (empty($session_mail) || strtolower($mail) !== strtolower($session_mail))) {
            return false;
        }
        return true;
    }

    /**
     * 校验找回密码邮件验证码（使用独立 Session 键并校验有效期与绑定信息）
     *
     * @param string $mail_code 验证码
     * @return bool
     */
    static function checkResetMailCode($mail_code)
    {
        if (!isset($_SESSION)) {
            session_start();
        }
        $session_code = isset($_SESSION['reset_mail_code']) ? $_SESSION['reset_mail_code'] : '';
        $session_mail = isset($_SESSION['reset_mail']) ? $_SESSION['reset_mail'] : '';
        $session_time = isset($_SESSION['reset_mail_time']) ? (int)$_SESSION['reset_mail_time'] : 0;
        $session_uid = isset($_SESSION['reset_uid']) ? (int)$_SESSION['reset_uid'] : 0;

        // 验证码单次校验即失效，防止暴力枚举
        unset($_SESSION['reset_mail_code']);

        // 验证码有效期为 15 分钟
        if ($session_time <= 0 || time() - $session_time > 900) {
            unset($_SESSION['reset_uid'], $_SESSION['reset_mail'], $_SESSION['reset_mail_time']);
            return false;
        }

        if (empty($mail_code) || empty($session_code) || empty($session_mail) || $session_uid <= 0) {
            unset($_SESSION['reset_uid'], $_SESSION['reset_mail'], $_SESSION['reset_mail_time']);
            return false;
        }

        if (!hash_equals($session_code, $mail_code)) {
            unset($_SESSION['reset_uid'], $_SESSION['reset_mail'], $_SESSION['reset_mail_time']);
            return false;
        }

        return true;
    }

    /**
     * 校验登录邮箱验证码
     *
     * @param string $mail 邮箱地址
     * @param string $mail_code 验证码
     * @return bool
     */
    static function checkLoginMailCode($mail, $mail_code)
    {
        if (!isset($_SESSION)) {
            session_start();
        }
        $session_code = isset($_SESSION['login_mail_code']) ? $_SESSION['login_mail_code'] : '';
        $session_mail = isset($_SESSION['login_mail']) ? $_SESSION['login_mail'] : '';
        $session_time = isset($_SESSION['login_mail_time']) ? (int)$_SESSION['login_mail_time'] : 0;

        // 验证码有效期为 15 分钟
        if ($session_time > 0 && time() - $session_time > 900) {
            unset($_SESSION['login_mail_code'], $_SESSION['login_mail'], $_SESSION['login_mail_time']);
            return false;
        }

        if (empty($mail_code) || empty($session_code) || strtolower($mail_code) !== strtolower($session_code)) {
            return false;
        }

        if (empty($mail) || strtolower($mail) !== strtolower($session_mail)) {
            return false;
        }

        unset($_SESSION['login_mail_code'], $_SESSION['login_mail'], $_SESSION['login_mail_time']);
        return true;
    }

    /**
     * 校验登录手机短信验证码
     *
     * @param string $phone 手机号码
     * @param string $phone_code 验证码
     * @return bool
     */
    static function checkLoginPhoneCode($phone, $phone_code)
    {
        if (session_status() === PHP_SESSION_NONE) {
            @session_start();
        }
        $session_code = isset($_SESSION['login_phone_code']) ? $_SESSION['login_phone_code'] : '';
        $session_phone = isset($_SESSION['login_phone']) ? $_SESSION['login_phone'] : '';
        $session_time = isset($_SESSION['login_phone_time']) ? (int)$_SESSION['login_phone_time'] : 0;

        // 验证码有效期为 15 分钟
        if ($session_time > 0 && time() - $session_time > 900) {
            unset($_SESSION['login_phone_code'], $_SESSION['login_phone'], $_SESSION['login_phone_time']);
            return false;
        }

        if (empty($phone_code) || empty($session_code) || strtolower($phone_code) !== strtolower($session_code)) {
            return false;
        }

        if (empty($phone) || trim($phone) !== trim($session_phone)) {
            return false;
        }

        unset($_SESSION['login_phone_code'], $_SESSION['login_phone'], $_SESSION['login_phone_time']);
        return true;
    }

    /**
     * 校验当前用户组的访问权限
     *
     * @return void
     */
    static function checkRolePermission()
    {
        $request_uri = strtolower(substr(basename($_SERVER['SCRIPT_NAME']), 0, -4));
        $writer_allowed = ['article', 'media', 'blogger', 'comment', 'index', 'article_save', 'plugin_user'];
        if (Option::get('allow_user_twitter') === 'y') {
            $writer_allowed[] = 'twitter';
        }
        if (ROLE === self::ROLE_WRITER && !in_array($request_uri, $writer_allowed)) {
            emMsg(_lang('user_group_no_permission'), './');
        }
        if (ROLE === self::ROLE_EDITOR && !in_array($request_uri, ['article', 'twitter', 'media', 'blogger', 'comment', 'index', 'article_save', 'plugin_user'])) {
            emMsg(_lang('user_group_no_permission'), './');
        }
    }

    static function getAvatar($avatar_path)
    {
        if (empty($avatar_path)) {
            return BLOG_URL . 'admin/views/images/avatar.svg';
        }
        if (filter_var($avatar_path, FILTER_VALIDATE_URL)) {
            return $avatar_path;
        }
        if (strpos($avatar_path, '../') === false) {
            return getFileUrl('../' . $avatar_path);
        }
        return getFileUrl($avatar_path);
    }

    static function avatar($uid, $mail = '')
    {
        $avatar = '';
        if ($uid) {
            $userModel = new User_Model();
            $user = $userModel->getOneUser($uid);
            $avatar = $user['photo'];
        } elseif ($mail) {
            $avatar = getGravatar($mail);
        }
        return $avatar ?: BLOG_URL . "admin/views/images/avatar.svg";
    }

    static function getUserByUid($uid)
    {
        $uid = (int)$uid;
        if ($uid <= 0) {
            return [];
        }

        global $CACHE;
        $cacheUser = [];
        if (isset($CACHE)) {
            $userCache = $CACHE->readCache('user');
            if (isset($userCache[$uid])) {
                $cacheUser = $userCache[$uid];
            }
        }

        if ($cacheUser) {
            return [
                'uid'              => $uid,
                'nickname'         => isset($cacheUser['name']) ? $cacheUser['name'] : '',
                'name_orig'        => isset($cacheUser['name_orig']) ? $cacheUser['name_orig'] : '',
                'email'            => isset($cacheUser['mail']) ? $cacheUser['mail'] : '',
                'photo'            => isset($cacheUser['avatar']) ? $cacheUser['avatar'] : '',
                'description'      => isset($cacheUser['des']) ? $cacheUser['des'] : '',
                'description_orig' => isset($cacheUser['des_orig']) ? $cacheUser['des_orig'] : '',
                'role'             => isset($cacheUser['role']) ? $cacheUser['role'] : self::ROLE_VISITOR,
            ];
        }

        $userModel = new User_Model();
        return $userModel->getOneUser($uid);
    }

    static function getCurrentUser()
    {
        return self::getUserByUid(UID);
    }

    static function updateUserActivity()
    {
        $uid = UID;
        if (!$uid) {
            return;
        }
        if (!isset($_SESSION)) {
            session_start();
        }

        $lastActivity = isset($_SESSION['last_activity']) ? $_SESSION['last_activity'] : 0;
        $currentTime = time();

        // 每6小时更新一次用户活动时间
        if ($currentTime - $lastActivity >= 21600) { // 21600 seconds = 6 hours
            $userModel = new User_Model();
            $userModel->updateUserActivityTime($uid);
            $_SESSION['last_activity'] = $currentTime;
        }
    }

    /**
     * 获取指定用户（作者）发表的文章数量
     *
     * @param int $uid 用户UID
     * @return int 文章数量
     */
    static function getLogNumOfUser($uid)
    {
        $uid = (int)$uid;
        if ($uid <= 0) {
            return 0;
        }

        $staCache = Cache::getInstance()->readCache('sta');
        if (isset($staCache[$uid]['lognum'])) {
            return (int)$staCache[$uid]['lognum'];
        }

        $logModel = new Log_Model();
        return $logModel->getLogNum('n', "and author=$uid");
    }

    /**
     * 姓名脱敏处理（只显示第一个字符，其他字符用星号替代）
     *
     * @param string $name 姓名
     * @return string 脱敏后的姓名
     */
    static function maskName($name)
    {
        if (empty($name) || !is_string($name)) {
            return '';
        }
        $name = trim($name);
        if ($name === '') {
            return '';
        }
        $len = function_exists('mb_strlen') ? mb_strlen($name, 'UTF-8') : strlen($name);
        if ($len <= 1) {
            return $name;
        }
        $firstChar = function_exists('mb_substr') ? mb_substr($name, 0, 1, 'UTF-8') : substr($name, 0, 1);
        return $firstChar . str_repeat('*', $len - 1);
    }

    /**
     * 身份证/证件号脱敏处理（只显示前三位，其他字符用星号替代）
     *
     * @param string $idCard 身份证号
     * @return string 脱敏后的身份证号
     */
    static function maskIdCard($idCard)
    {
        if (empty($idCard) || !is_string($idCard)) {
            return '';
        }
        $idCard = trim($idCard);
        if ($idCard === '') {
            return '';
        }
        $len = strlen($idCard);
        if ($len <= 3) {
            return $idCard;
        }
        return substr($idCard, 0, 3) . str_repeat('*', $len - 3);
    }
}
