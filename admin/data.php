<?php

/**
 * data backup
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

/**
 * 校验日期/时间字符串格式是否为 Y-m-d 或 Y-m-d H:i:s
 *
 * @param string $dateStr 日期字符串
 * @return string 合法则返回原值，否则返回空字符串
 */
function normalizeDateParam($dateStr)
{
    $dateStr = trim($dateStr);
    if ($dateStr !== '' && preg_match('/^\d{4}-\d{2}-\d{2}( \d{2}:\d{2}:\d{2})?$/', $dateStr)) {
        return $dateStr;
    }
    return '';
}

/**
 * 识别当前日期筛选属于哪个快捷时间范围
 *
 * @param string $startDate 开始日期
 * @param string $endDate 结束日期
 * @return array 包含 preset 与 label 的数组
 */
function resolveDateRangePreset($startDate, $endDate)
{
    $startDay = $startDate !== '' ? substr($startDate, 0, 10) : '';
    $endDay = $endDate !== '' ? substr($endDate, 0, 10) : '';
    $today = date('Y-m-d');
    $day7 = date('Y-m-d', strtotime('-6 days'));
    $day30 = date('Y-m-d', strtotime('-29 days'));

    if ($startDay === '' && $endDay === '') {
        return array('preset' => 'all', 'label' => _lang('range_all'));
    }
    if ($startDay === $today && $endDay === $today) {
        return array('preset' => 'today', 'label' => _lang('range_today'));
    }
    if ($startDay === $day7 && $endDay === $today) {
        return array('preset' => '7d', 'label' => _lang('range_7d'));
    }
    if ($startDay === $day30 && $endDay === $today) {
        return array('preset' => '30d', 'label' => _lang('range_30d'));
    }
    return array('preset' => 'custom', 'label' => _lang('range_custom'));
}

if (!$action || $action === 'orders') {
    $Order_Model = new Order_Model();
    $orderId = trim(Input::getStrVar('order_id', ''));
    $appName = trim(Input::getStrVar('app_name', ''));
    $payType = trim(Input::getStrVar('pay_type', ''));
    $status = trim(Input::getStrVar('status', ''));
    $allowedStatuses = array('unpaid', 'paid', 'partial_refund', 'refunded');
    if (!in_array($status, $allowedStatuses, true)) {
        $status = '';
    }
    $uid = Input::getIntVar('uid', 0);
    $startDate = normalizeDateParam(Input::getStrVar('start_date', ''));
    $endDate = normalizeDateParam(Input::getStrVar('end_date', ''));
    $page = Input::getIntVar('page', 1);
    $perPage = 20;

    $filters = array(
        'app_name' => $appName,
        'pay_type' => $payType,
        'status' => $status,
        'uid' => $uid,
        'start_date' => $startDate,
        'end_date' => $endDate,
    );

    $orders = $Order_Model->getOrders($page, $perPage, $orderId, $filters);
    $orderSummary = $Order_Model->getOrderSummary($orderId, $filters);
    $orderCount = $orderSummary['count'];
    $filterOptions = $Order_Model->getOrderFilterOptions();
    $dateRangeInfo = resolveDateRangePreset($startDate, $endDate);
    $rangePreset = $dateRangeInfo['preset'];
    $rangeLabel = $dateRangeInfo['label'];
    $hasFilter = ($orderId !== '' || $appName !== '' || $payType !== '' || $status !== '' || $uid > 0 || $startDate !== '' || $endDate !== '');

    $queryParams = array();
    if ($orderId !== '') {
        $queryParams['order_id'] = $orderId;
    }
    if ($appName !== '') {
        $queryParams['app_name'] = $appName;
    }
    if ($payType !== '') {
        $queryParams['pay_type'] = $payType;
    }
    if ($status !== '') {
        $queryParams['status'] = $status;
    }
    if ($uid > 0) {
        $queryParams['uid'] = $uid;
    }
    if ($startDate !== '') {
        $queryParams['start_date'] = $startDate;
    }
    if ($endDate !== '') {
        $queryParams['end_date'] = $endDate;
    }
    $subPage = !empty($queryParams) ? '&' . http_build_query($queryParams) : '';
    $returnParams = $queryParams;
    if ($page > 1) {
        $returnParams['page'] = $page;
    }
    $returnQuery = !empty($returnParams) ? http_build_query($returnParams) : '';
    $pageurl = pagination($orderCount, $perPage, $page, "data.php?action=orders{$subPage}&page=");

    include View::getAdmView('header');
    require_once(View::getAdmView('data_orders'));
    include View::getAdmView('footer');
    View::output();
}

if ($action === 'credits') {
    $User_Model = new User_Model();
    $uid = Input::getIntVar('uid', 0);
    $logAction = trim(Input::getStrVar('log_action', ''));
    $direction = trim(Input::getStrVar('direction', ''));
    if ($direction !== 'in' && $direction !== 'out') {
        $direction = '';
    }
    $remark = trim(Input::getStrVar('remark', ''));
    $startDate = normalizeDateParam(Input::getStrVar('start_date', ''));
    $endDate = normalizeDateParam(Input::getStrVar('end_date', ''));
    $page = Input::getIntVar('page', 1);
    $perPage = 20;

    $filters = array(
        'action' => $logAction,
        'direction' => $direction,
        'remark' => $remark,
        'start_date' => $startDate,
        'end_date' => $endDate,
    );

    $logs = $User_Model->getCreditsLogs($uid, $page, $perPage, $filters);
    $creditsSummary = $User_Model->getCreditsSummary($uid, $filters);
    $logCount = $creditsSummary['count'];
    $dateRangeInfo = resolveDateRangePreset($startDate, $endDate);
    $rangePreset = $dateRangeInfo['preset'];
    $rangeLabel = $dateRangeInfo['label'];
    $actionOptions = $User_Model->getCreditsLogActions();
    $targetUser = $uid > 0 ? $User_Model->getOneUser($uid) : [];
    $hasFilter = ($uid > 0 || $logAction !== '' || $direction !== '' || $remark !== '' || $startDate !== '' || $endDate !== '');

    $queryParams = array();
    if ($uid > 0) {
        $queryParams['uid'] = $uid;
    }
    if ($logAction !== '') {
        $queryParams['log_action'] = $logAction;
    }
    if ($direction !== '') {
        $queryParams['direction'] = $direction;
    }
    if ($remark !== '') {
        $queryParams['remark'] = $remark;
    }
    if ($startDate !== '') {
        $queryParams['start_date'] = $startDate;
    }
    if ($endDate !== '') {
        $queryParams['end_date'] = $endDate;
    }
    $subPage = !empty($queryParams) ? '&' . http_build_query($queryParams) : '';
    $returnParams = $queryParams;
    if ($page > 1) {
        $returnParams['page'] = $page;
    }
    $returnQuery = !empty($returnParams) ? http_build_query($returnParams) : '';
    $pageurl = pagination($logCount, $perPage, $page, "data.php?action=credits{$subPage}&page=");

    include View::getAdmView('header');
    require_once(View::getAdmView('data_credits'));
    include View::getAdmView('footer');
    View::output();
}

if ($action === 'backup') {
    if ((defined('BACKUP_FORBID') && BACKUP_FORBID === true) || (defined('DATA_BACKUP_FORBID') && DATA_BACKUP_FORBID === true)) {
        emMsg(_lang('backup_forbidden'));
    }

    LoginAuth::checkToken();

    $DB = Database::getInstance();
    $tables = $DB->listTables();

    $filename = 'emlog_' . Option::EMLOG_VERSION . '_' . date('Ymd_His');

    // 设置内存限制和执行时间限制
    @ini_set('memory_limit', '512M');
    @set_time_limit(300); // 5分钟

    // 创建临时文件来存储备份数据，避免内存溢出
    $tempFile = tempnam(sys_get_temp_dir(), 'emlog_backup_');
    $fp = fopen($tempFile, 'w');

    if (!$fp) {
        emMsg(_lang('backup_temp_file_error'));
    }

    // 写入备份文件头信息
    fwrite($fp, '#version:emlog ' . Option::EMLOG_VERSION . "\n");
    fwrite($fp, '#dbversion:' . Option::EMLOG_DB_VERSION . "\n");
    fwrite($fp, '#date:' . date('Y-m-d H:i') . "\n");
    fwrite($fp, '#tableprefix:' . DB_PREFIX . "\n");

    // 分批导出每个表的数据
    foreach ($tables as $table) {
        exportDataToFile($table, $fp);
        // 强制释放内存
        if (function_exists('gc_collect_cycles')) {
            gc_collect_cycles();
        }
    }

    fwrite($fp, "\n#the end of backup");
    fclose($fp);

    // 读取临时文件内容并压缩
    $dumpfile = file_get_contents($tempFile);
    unlink($tempFile);

    if (($dumpfile = emZip($filename . '.sql', $dumpfile)) === false) {
        FlashMsg::redirectAdmin('setting', 'error_f', array('action' => 'backup'), 'data_flash_messages');
    }

    // Clear output buffer to prevent any accidental output
    if (ob_get_length()) {
        ob_end_clean();
    }

    header('Content-Type: application/zip');
    header('Content-Disposition: attachment; filename=' . $filename . '.zip');
    header('Pragma: no-cache');
    header('Last-Modified: ' . gmdate('D, d M Y H:i:s') . ' GMT');
    header('Expires: ' . gmdate('D, d M Y H:i:s') . ' GMT');
    echo $dumpfile;
    exit;
}

if ($action === 'import') {
    if ((defined('IMPORT_FORBID') && IMPORT_FORBID === true) || (defined('DATA_IMPORT_FORBID') && DATA_IMPORT_FORBID === true)) {
        emMsg(_lang('import_forbidden'));
    }

    LoginAuth::checkToken();
    $sqlfile = isset($_FILES['sqlfile']) ? $_FILES['sqlfile'] : '';
    if (!$sqlfile) {
        emMsg(_lang('illegal_info'));
    }
    if ($sqlfile['error'] == 1) {
        emMsg(_lang('file_size_exceeds_limit') . ini_get('upload_max_filesize'));
    } elseif ($sqlfile['error'] > 1) {
        emMsg(_lang('upload_error_code') . $sqlfile['error']);
    }
    if (getFileSuffix($sqlfile['name']) == 'zip') {
        $ret = emUnZip($sqlfile['tmp_name'], dirname($sqlfile['tmp_name']), 'backup');
        switch ($ret) {
            case -3:
                FlashMsg::redirectAdmin('setting', 'error_e', array('action' => 'backup'), 'data_flash_messages');
                break;
            case 1:
            case 2:
                FlashMsg::redirectAdmin('setting', 'error_d', array('action' => 'backup'), 'data_flash_messages');
                break;
            case 3:
                FlashMsg::redirectAdmin('setting', 'error_c', array('action' => 'backup'), 'data_flash_messages');
                break;
        }
        $sqlfile['tmp_name'] = dirname($sqlfile['tmp_name']) . '/' . str_replace('.zip', '.sql', $sqlfile['name']);
        if (!file_exists($sqlfile['tmp_name'])) {
            emMsg(_lang('import_zip_only'));
        }
    } elseif (getFileSuffix($sqlfile['name']) != 'sql') {
        emMsg(_lang('import_sql_only'));
    }
    checkSqlFileInfo($sqlfile['tmp_name']);
    importData($sqlfile['tmp_name']);
    $CACHE->updateCache();
    FlashMsg::redirectAdmin('setting', 'active_import', array('action' => 'backup'), 'data_flash_messages');
}

/**
 * 数据库备份函数，使用分页查询和文件写入避免内存溢出
 *
 * @param string $table 表名
 * @param resource $fp 文件句柄
 * @return void
 */
function exportDataToFile($table, $fp)
{
    $DB = Database::getInstance();

    // 写入删除表语句
    fwrite($fp, "DROP TABLE IF EXISTS $table;\n");

    // 获取表结构
    $createtable = $DB->query("SHOW CREATE TABLE $table");
    $create = $DB->fetch_row($createtable);
    fwrite($fp, $create[1] . ";\n\n");

    // 获取表的总行数
    $countResult = $DB->query("SELECT COUNT(*) as total FROM $table");
    $countRow = $DB->fetch_array($countResult);
    $totalRows = $countRow['total'];

    // 如果表为空，直接返回
    if ($totalRows == 0) {
        fwrite($fp, "\n");
        return;
    }

    // 分页参数
    $batchSize = 1000; // 每批处理1000条记录
    $offset = 0;

    // 获取表字段信息
    $fieldsResult = $DB->query("SHOW COLUMNS FROM $table");
    $fields = [];
    while ($field = $DB->fetch_array($fieldsResult)) {
        $fields[] = $field['Field'];
    }
    $fieldsList = '`' . implode('`, `', $fields) . '`';

    // 分批处理数据
    while ($offset < $totalRows) {
        $sql = "SELECT $fieldsList FROM $table LIMIT $offset, $batchSize";
        $rows = $DB->query($sql);

        if (!$rows) {
            break;
        }

        // 处理当前批次的数据
        while ($row = $DB->fetch_array($rows)) {
            $values = [];
            foreach ($fields as $field) {
                $fieldValue = $row[$field];
                if (is_null($fieldValue)) {
                    $values[] = 'NULL';
                } else {
                    $values[] = "'" . $DB->escape_string($fieldValue) . "'";
                }
            }
            fwrite($fp, "INSERT INTO $table ($fieldsList) VALUES (" . implode(',', $values) . ");\n");
        }

        $offset += $batchSize;

        // 强制释放内存
        if (function_exists('gc_collect_cycles')) {
            gc_collect_cycles();
        }
    }

    fwrite($fp, "\n");
}

function checkSqlFileInfo($sqlfile)
{
    $fp = @fopen($sqlfile, 'r');
    if (!$fp) {
        emMsg(_lang('read_backup_error'));
    }
    $dumpinfo = [];
    $line = 0;
    while (!feof($fp)) {
        $a = fgets($fp, 4096);
        if (empty(trim($a, "\t\n\r\0\x0B"))) {
            continue;
        }
        $dumpinfo[] = trim($a);
        $line++;
        if ($line == 10) {
            break;
        }
    }
    fclose($fp);
    if (empty($dumpinfo)) {
        emMsg('该文件不是emlog的数据备份文件');
    }

    // 检查软件类型标识
    if (!preg_match("/#version:emlog\s+pro\s\d+\.\d+\.\d+/", $dumpinfo[0], $matches)) {
        emMsg('该文件不是 emlog pro 的数据备份文件');
    }

    // 尝试解析 dbversion 以及 tableprefix
    $fileDbVersion = null;
    $fileTablePrefix = null;
    $fileSoftwareVersion = null;

    foreach ($dumpinfo as $infoLine) {
        if (strpos($infoLine, '#version:') === 0) {
            if (preg_match("/pro\s\d+\.\d+\.\d+/", $infoLine, $m)) {
                $fileSoftwareVersion = $m[0];
            }
        } elseif (strpos($infoLine, '#dbversion:') === 0) {
            $fileDbVersion = (int)trim(substr($infoLine, 11));
        } elseif (strpos($infoLine, '#tableprefix:') === 0) {
            $fileTablePrefix = trim(substr($infoLine, 13));
        }
    }

    // 优先使用 dbversion 进行数据库结构版本对比
    if (!is_null($fileDbVersion)) {
        if ($fileDbVersion !== Option::EMLOG_DB_VERSION) {
            $versionText = $fileSoftwareVersion ? ' ' . $fileSoftwareVersion : '';
            emMsg('备份文件的数据库结构版本(' . $fileDbVersion . ')与当前系统数据库结构版本(' . Option::EMLOG_DB_VERSION . ')不一致，无法导入。请<a href="https://www.emlog.net/docs/changelog" target="_blank">下载安装</a> ' . $versionText . ' 恢复。');
        }
    } else {
        // 向后兼容旧的备份文件（无 #dbversion 标识）：回退校验软件版本号
        if ($fileSoftwareVersion !== Option::EMLOG_VERSION) {
            $versionText = $fileSoftwareVersion ? ' ' . $fileSoftwareVersion : '';
            emMsg('不是当前版本生成的数据备份，无法导入，请<a href="https://www.emlog.net/docs/changelog" target="_blank">下载安装</a> ' . $versionText . ' 恢复。');
        }
    }

    if ($fileTablePrefix !== DB_PREFIX) {
        $filePrefixText = !empty($fileTablePrefix) ? $fileTablePrefix : '未知';
        emMsg('备份文件中的数据库表前缀(' . $filePrefixText . ')与当前系统数据库表前缀(' . DB_PREFIX . ')不一致');
    }
}

/**
 * 数据导入函数，使用逐行读取避免内存溢出
 * Execute SQL statement of backup file
 */
function importData($filename)
{
    $DB = Database::getInstance();
    $setchar = $DB->getVersion() > '5.5' ? "ALTER DATABASE `" . DB_NAME . "` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;" : '';

    // 设置内存和时间限制，参考导出函数的设置
    @ini_set('memory_limit', '256M');
    @set_time_limit(0);

    // 打开文件进行逐行读取
    $fp = @fopen($filename, 'r');
    if (!$fp) {
        emMsg(_lang('open_backup_error'));
    }

    // 处理BOM头
    $firstLine = fgets($fp, 4096);
    if ($firstLine && checkBOM($firstLine)) {
        $firstLine = substr($firstLine, 3);
    }

    // 执行字符集设置
    if ($setchar) {
        $DB->query($setchar);
    }

    $statement = '';
    $statementCount = 0;
    $delimiter = ';';
    $inSingleQuote = false;
    $inDoubleQuote = false;
    $inBacktick = false;
    $inLineComment = false;
    $inBlockComment = false;
    $escapeNext = false;

    $executeStatement = function ($sql) use ($DB, &$statementCount) {
        $sql = trim($sql);
        if ($sql === '') {
            return;
        }
        if (preg_match('/^CREATE/i', $sql)) {
            $sql = preg_replace('/\sDEFAULT CHARSET=([a-z0-9_]+)/is', '', $sql);
        }
        $result = $DB->query($sql);
        if (!$result && $DB->geterrno() != 0) {
            error_log("SQL执行失败 (语句 {$statementCount}): " . $DB->geterror() . " SQL: " . substr($sql, 0, 200));
        }
        $statementCount++;
        if ($statementCount % 1000 == 0 && function_exists('gc_collect_cycles')) {
            gc_collect_cycles();
        }
    };

    $processLine = function ($line) use (
        &$statement,
        &$delimiter,
        &$inSingleQuote,
        &$inDoubleQuote,
        &$inBacktick,
        &$inLineComment,
        &$inBlockComment,
        &$escapeNext,
        $executeStatement
    ) {
        if (
            trim($statement) === '' &&
            !$inSingleQuote &&
            !$inDoubleQuote &&
            !$inBacktick &&
            !$inLineComment &&
            !$inBlockComment &&
            preg_match('/^\s*DELIMITER\s+(.+)\s*$/i', $line, $matches)
        ) {
            $delimiter = trim($matches[1]);
            if ($delimiter === '') {
                $delimiter = ';';
            }
            $statement = ''; // reset just in case
            return;
        }

        $delimiterLength = strlen($delimiter);
        $lineLength = strlen($line);

        for ($i = 0; $i < $lineLength; $i++) {
            $char = $line[$i];
            $nextChar = ($i + 1 < $lineLength) ? $line[$i + 1] : '';
            $thirdChar = ($i + 2 < $lineLength) ? $line[$i + 2] : '';

            if ($inLineComment) {
                if ($char === "\n" || $char === "\r") {
                    $inLineComment = false;
                    $statement .= $char; // preserve newline for spacing
                }
                continue;
            }

            if ($inBlockComment) {
                $statement .= $char;
                if ($char === '*' && $nextChar === '/') {
                    $inBlockComment = false;
                    $statement .= $nextChar;
                    $i++;
                }
                continue;
            }

            if ($inSingleQuote) {
                $statement .= $char;
                if ($escapeNext) {
                    $escapeNext = false;
                    continue;
                }
                if ($char === '\\') {
                    $escapeNext = true;
                    continue;
                }
                if ($char === '\'') {
                    if ($nextChar === '\'') {
                        $statement .= $nextChar;
                        $i++;
                        continue;
                    }
                    $inSingleQuote = false;
                }
                continue;
            }

            if ($inDoubleQuote) {
                $statement .= $char;
                if ($escapeNext) {
                    $escapeNext = false;
                    continue;
                }
                if ($char === '\\') {
                    $escapeNext = true;
                    continue;
                }
                if ($char === '"') {
                    if ($nextChar === '"') {
                        $statement .= $nextChar;
                        $i++;
                        continue;
                    }
                    $inDoubleQuote = false;
                }
                continue;
            }

            if ($inBacktick) {
                $statement .= $char;
                if ($char === '`') {
                    if ($nextChar === '`') {
                        $statement .= $nextChar;
                        $i++;
                    } else {
                        $inBacktick = false;
                    }
                }
                continue;
            }

            if ($char === '#') {
                $inLineComment = true;
                continue;
            }

            if ($char === '-' && $nextChar === '-' && ($thirdChar === '' || ctype_space($thirdChar))) {
                $inLineComment = true;
                $i++;
                continue;
            }

            if ($char === '/' && $nextChar === '*') {
                $inBlockComment = true;
                $statement .= $char . $nextChar;
                $i++;
                continue;
            }

            if ($char === '\'') {
                $inSingleQuote = true;
                $statement .= $char;
                continue;
            }

            if ($char === '"') {
                $inDoubleQuote = true;
                $statement .= $char;
                continue;
            }

            if ($char === '`') {
                $inBacktick = true;
                $statement .= $char;
                continue;
            }

            if (
                $delimiterLength > 0 &&
                $delimiterLength <= ($lineLength - $i) &&
                substr($line, $i, $delimiterLength) === $delimiter
            ) {
                $executeStatement($statement);
                $statement = '';
                $i += $delimiterLength - 1;
                continue;
            }

            $statement .= $char;
        }
    };

    if ($firstLine !== false) {
        $processLine($firstLine);
    }

    while (!feof($fp)) {
        $line = fgets($fp, 4096);
        if ($line === false) {
            break;
        }
        $processLine($line);
    }

    if (trim($statement) !== '') {
        $executeStatement($statement);
    }

    fclose($fp);

    // 最终内存清理
    if (function_exists('gc_collect_cycles')) {
        gc_collect_cycles();
    }
}

/**
 * check BOM (byte order mark)
 */
function checkBOM($contents)
{
    $charset[1] = substr($contents, 0, 1);
    $charset[2] = substr($contents, 1, 1);
    $charset[3] = substr($contents, 2, 1);
    return ord($charset[1]) == 239 && ord($charset[2]) == 187 && ord($charset[3]) == 191;
}

if ($action === 'del_orders') {
    LoginAuth::checkToken();
    $ids = Input::postIntArray('ids');
    $redirectParams = buildDataRedirectParams('orders', array('order_id', 'app_name', 'pay_type', 'status', 'uid', 'start_date', 'end_date', 'page'));
    if (empty($ids)) {
        FlashMsg::redirectAdmin('data', 'error_no_order', $redirectParams, 'data_flash_messages');
    }
    $Order_Model = new Order_Model();
    $Order_Model->deleteOrdersByIds($ids);
    FlashMsg::redirectAdmin('data', 'active_del_orders', $redirectParams, 'data_flash_messages');
}

if ($action === 'del_credits') {
    LoginAuth::checkToken();
    $ids = Input::postIntArray('ids');
    $redirectParams = buildDataRedirectParams('credits', array('uid', 'log_action', 'direction', 'remark', 'start_date', 'end_date', 'page'));
    if (empty($ids)) {
        FlashMsg::redirectAdmin('data', 'error_no_credits', $redirectParams, 'data_flash_messages');
    }
    $User_Model = new User_Model();
    $User_Model->deleteCreditsLogsByIds($ids);
    FlashMsg::redirectAdmin('data', 'active_del_credits', $redirectParams, 'data_flash_messages');
}

/**
 * 构建数据管理列表操作后的重定向查询参数，保留原筛选条件与页码
 *
 * @param string $action 列表动作名称（orders/credits）
 * @param array $allowedKeys 允许回传的查询参数键名列表
 * @return array
 */
function buildDataRedirectParams($action, $allowedKeys)
{
    $params = array('action' => $action);
    $returnQuery = Input::postStrVar('return_query', '');
    if ($returnQuery !== '' && is_array($allowedKeys)) {
        $parsed = array();
        parse_str($returnQuery, $parsed);
        foreach ($allowedKeys as $key) {
            if (isset($parsed[$key]) && $parsed[$key] !== '') {
                $params[$key] = (string)$parsed[$key];
            }
        }
    }
    return $params;
}

if ($action == 'Cache') {
    Register::isRegServer();
    $CACHE->updateCache();
    FlashMsg::redirectAdmin('setting', 'active_mc', array('action' => 'backup'), 'data_flash_messages');
}
