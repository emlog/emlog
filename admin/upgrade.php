<?php

/**
 * upgrade
 * @package EMLOG
 * 
 */

/**
 * @var string $action
 * @var object $CACHE
 */

require_once 'globals.php';

if (!User::isAdmin()) {
    emMsg(_lang('user_group_no_permission'), './');
}

if ($action === 'check_update') {
    if (defined('OFFLINE_MODE') && OFFLINE_MODE === true) {
        header('Content-Type: application/json; charset=UTF-8');
        exit(json_encode(['code' => 0, 'data' => []]));
    }
    $emcurl = new EmCurl();
    $emcurl->setPost([
        'emkey'     => Option::get('emkey'),
        'version'   => Option::EMLOG_VERSION,
        'timestamp' => Option::EMLOG_VERSION_TIMESTAMP,
    ]);

    $emcurl->request('https://store.emlog.net/service/upgrade');
    $retStatus = $emcurl->getHttpStatus();
    $response = $emcurl->getRespone();
    header('Content-Type: application/json; charset=UTF-8');
    if ($retStatus !== 200) {
        exit('{"result":"fail"}');
    }
    $r = json_decode($response);
    if ($r->code === 1001) {
        Register::clean();
    }
    exit($response);
}

if ($action === 'update' && User::isAdmin()) {
    LoginAuth::checkToken();

    if (!Register::isRegLocal()) {
        exit('error_register');
    }

    $source = Input::postStrVar('source', '');
    $upsql = Input::postStrVar('upsql', '');

    if (empty($source) || empty($upsql)) {
        exit('error');
    }

    if (!isAllowedUpgradeHost($source) || !isAllowedUpgradeHost($upsql)) {
        exit('error');
    }

    // update database
    $temp_sql_file = emFetchFile($upsql);
    if (!$temp_sql_file) {
        exit('error_down');
    }
    $DB = Database::getInstance();
    $setchar = "ALTER DATABASE `" . DB_NAME . "` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;";
    $sql = file($temp_sql_file);
    array_unshift($sql, $setchar);
    $query = '';
    foreach ($sql as $value) {
        // 只执行当前版本需要的更新
        if (!empty($value) && $value[0] == '#') {
            preg_match("/#\s(pro\s[\.\d]+)/i", $value, $v);
            $ver = isset($v[1]) ? trim($v[1]) : '';
            if (version_compare(Option::EMLOG_VERSION, $ver) > 0) {
                break;
            }
        }
        if (!$value || $value[0] == '#') {
            continue;
        }
        $value = str_replace("{db_prefix}", DB_PREFIX, trim($value));
        $query .= $value;
        if (preg_match("/\;$/i", $value)) {
            $DB->query($query, 1);
            $query = '';
        }
    }
    $CACHE->updateCache();
    @unlink($temp_sql_file);

    // update files
    $temp_zip_file = emFetchFile($source);
    if (!$temp_zip_file) {
        exit('error_down');
    }
    $ret = emUnZip($temp_zip_file, '../', 'update');
    switch ($ret) {
        case 1:
            exit('error_dir');
        case 2:
            exit('error_down');
        case 3:
            exit('error_zip');
    }
    @unlink($temp_zip_file);

    exit('succ');
}

function isAllowedUpgradeHost($url)
{
    if (!filter_var($url, FILTER_VALIDATE_URL)) {
        return false;
    }

    if (strpos($url, '@') !== false || strpos($url, '\\') !== false || strpos($url, '#') !== false) {
        return false;
    }

    $host = strtolower((string)parse_url($url, PHP_URL_HOST));
    $allowedHosts = array('www.emlog.net', 'store.emlog.net');
    return in_array($host, $allowedHosts, true);
}
