<?php

/**
 * Login authentication
 * @package EMLOG
 * 
 */

class LoginAuth
{

    const LOGIN_ERROR_USER = -1;
    const LOGIN_ERROR_PASSWD = -2;
    const LOGIN_ERROR_FORBID = -3;

    public static function isLogin()
    {
        global $userData;

        if (isset($_COOKIE[AUTH_COOKIE_NAME])) {
            $auth_cookie = $_COOKIE[AUTH_COOKIE_NAME];
        } elseif (isset($_POST[AUTH_COOKIE_NAME])) {
            $auth_cookie = $_POST[AUTH_COOKIE_NAME];
        } else {
            return false;
        }

        if (($userData = self::validateAuthCookie($auth_cookie)) === false) {
            return false;
        }

        return true;
    }

    public static function checkLogin($error_code = NULL)
    {
        if (self::isLogin() === true) {
            return;
        }
        if ($error_code) {
            emDirect(BLOG_URL . "admin/account.php?action=signin&code=$error_code");
        } else {
            emDirect(BLOG_URL . "admin/account.php?action=signin");
        }
    }

    public static function checkLogged()
    {
        if (self::isLogin() === false) {
            return;
        }
        emDirect("./");
    }

    public static function checkUser($username, $password)
    {
        if (empty($username) || empty($password)) {
            return self::LOGIN_ERROR_USER;
        }
        $userData = self::getUserDataByLogin($username);
        if (false === $userData) {
            return self::LOGIN_ERROR_USER;
        }
        $hash = $userData['password'];
        $state = $userData['state'];
        if ($state === User::USER_STATE_FORBID) {
            return self::LOGIN_ERROR_FORBID;
        }
        if (true === self::checkPassword($password, $hash)) {
            return $userData['uid'];
        }
        return self::LOGIN_ERROR_PASSWD;
    }

    public static function getUserDataByLogin($account)
    {
        $User_Model = new User_Model();
        return $User_Model->getUserDataByLogin($account);
    }

    public static function checkPassword($password, $hash)
    {
        global $em_hasher;
        if (empty($em_hasher)) {
            $em_hasher = new PasswordHash(8, true);
        }
        return $em_hasher->CheckPassword($password, $hash);
    }

    /**
     * 设置登录认证 Cookie
     *
     * 勾选“记住我”时 Cookie 与服务端令牌均保留 12 个月；
     * 未勾选时浏览器 Cookie 为会话级（expire=0），但服务端令牌仍设置 24 小时有效期，防止令牌永久有效。
     *
     * @param string $user_login 登录名
     * @param bool $persist 是否记住登录状态
     * @return void
     */
    public static function setAuthCookie($user_login, $persist = false)
    {
        if ($persist) {
            $expiration = time() + 3600 * 24 * 30 * 12;
            $cookie_expiration = $expiration;
        } else {
            // 未勾选“记住我”时浏览器 Cookie 为会话级，但服务端令牌仍限制有效期
            $expiration = time() + 3600 * 24;
            $cookie_expiration = 0;
        }
        $auth_cookie_name = AUTH_COOKIE_NAME;
        $auth_cookie = self::generateAuthCookie($user_login, $expiration);
        $is_secure = self::isHttpsRequest();
        if (PHP_VERSION_ID >= 70300) {
            setcookie($auth_cookie_name, $auth_cookie, array(
                'expires' => $cookie_expiration,
                'path' => '/',
                'domain' => '',
                'secure' => $is_secure,
                'httponly' => true,
                'samesite' => 'Lax',
            ));
        } else {
            setcookie($auth_cookie_name, $auth_cookie, $cookie_expiration, '/; SameSite=Lax', '', $is_secure, true);
        }
    }

    /**
     * 判断当前请求是否为 HTTPS（兼容反向代理）
     *
     * @return bool
     */
    private static function isHttpsRequest()
    {
        if (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && strtolower($_SERVER['HTTP_X_FORWARDED_PROTO']) === 'https') {
            return true;
        }
        if (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' && $_SERVER['HTTPS'] !== '') {
            return true;
        }
        return false;
    }

    private static function generateAuthCookie($user_login, $expiration)
    {
        $key = self::emHash($user_login . '|' . $expiration);
        $hash = hash_hmac('md5', $user_login . '|' . $expiration, $key);

        return $user_login . '|' . $expiration . '|' . $hash;
    }

    private static function emHash($data)
    {
        return hash_hmac('md5', $data, AUTH_KEY);
    }

    /**
     * 校验登录认证 Cookie 的格式、有效期、签名及用户状态
     *
     * @param string $cookie 认证 Cookie 字符串
     * @return array|false 校验通过返回用户数据，否则返回 false
     */
    public static function validateAuthCookie($cookie = '')
    {
        if (empty($cookie)) {
            return false;
        }

        $cookie_elements = explode('|', $cookie);
        if (count($cookie_elements) !== 3) {
            return false;
        }

        list($username, $expiration, $hmac) = $cookie_elements;

        // 拒绝空值、非数字及已过期的令牌（防止 expiration=0 的旧令牌永久有效）
        if (empty($expiration) || !ctype_digit((string)$expiration) || (int)$expiration < time()) {
            return false;
        }

        $key = self::emHash($username . '|' . $expiration);
        $hash = hash_hmac('md5', $username . '|' . $expiration, $key);

        if (!hash_equals($hash, $hmac)) {
            return false;
        }

        $userData = self::getUserDataByLogin($username);
        if (!$userData) {
            return false;
        }
        $state = isset($userData['state']) ? $userData['state'] : 0;
        if ($state !== User::USER_STATE_NORMAL) {
            return false;
        }
        return $userData;
    }

    public static function genToken()
    {
        if (!isset($_SESSION)) {
            session_start();
        }
        if (!empty($_SESSION['em_csrf_token'])) {
            return $_SESSION['em_csrf_token'];
        }
        $token = sha1(getRandStr(32));
        $_SESSION['em_csrf_token'] = $token;
        return $token;
    }

    public static function getToken()
    {
        if (!isset($_SESSION)) {
            session_start();
        }
        $token = '';
        if (!empty($_SESSION['em_csrf_token'])) {
            $token = $_SESSION['em_csrf_token'];
        }
        return $token;
    }

    /**
     * 校验 CSRF Token
     *
     * @return void
     */
    public static function checkToken()
    {
        $token = isset($_REQUEST['token']) ? addslashes($_REQUEST['token']) : '';
        $sessionToken = self::getToken();
        if (defined('STRICT_TOKEN_CHECK') && STRICT_TOKEN_CHECK === true) {
            if (empty($sessionToken) || empty($token) || $token !== $sessionToken) {
                emMsg('Token校验失败，请尝试清理浏览器cookie后刷新页面或者更换浏览器重试');
            }
            return;
        }
        // The session is abnormal, the /tmp directory may not be writable, skip the check
        if (empty($sessionToken)) {
            return;
        }
        if ($token !== $sessionToken) {
            emMsg('Token校验失败，请尝试清理浏览器cookie后刷新页面或者更换浏览器重试');
        }
    }
}
