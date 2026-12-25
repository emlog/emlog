<?php

/**
 * user model
 * @package EMLOG
 * 
 */

class User_Model
{

    private $db;
    private $table;
    private $table_blog;
    private $table_credits_log;

    public function __construct()
    {
        $this->db = Database::getInstance();
        $this->table = DB_PREFIX . 'user';
        $this->table_blog = DB_PREFIX . 'blog';
        $this->table_credits_log = DB_PREFIX . 'user_credits_log';
    }

    /**
     * 构建用户列表筛选条件 SQL
     *
     * @param string $email 邮箱关键词
     * @param string $nickname 昵称关键词
     * @param string $username 用户名关键词
     * @return string SQL 条件片段
     */
    private function buildUserSearchCondition($email = '', $nickname = '', $username = '')
    {
        $condition = '';
        if ($email !== '') {
            $safeEmail = $this->db->escape_string($email);
            $condition .= " and email like '%$safeEmail%'";
        }
        if ($nickname !== '') {
            $safeNickname = $this->db->escape_string($nickname);
            $condition .= " and nickname like '%$safeNickname%'";
        }
        if ($username !== '') {
            $safeUsername = $this->db->escape_string($username);
            $condition .= " and username like '%$safeUsername%'";
        }
        return $condition;
    }

    /**
     * 获取用户列表
     *
     * @param string $email 邮箱
     * @param string $nickname 昵称
     * @param string $order 排序规则
     * @param int $page 页码
     * @param int $perpage_num 每页数量
     * @param string $username 用户名
     * @return array 用户列表数组
     */
    public function getUsers($email = '', $nickname = '', $order = '', $page = 1, $perpage_num = 20, $username = '')
    {
        $condition = $this->buildUserSearchCondition($email, $nickname, $username);
        $limit = '';
        if ($page) {
            $startId = ($page - 1) * $perpage_num;
            $limit = "LIMIT $startId, " . $perpage_num;
        }
        switch ($order) {
            case 'update':
                $condition .= ' ORDER BY update_time DESC';
                break;
            case 'admin':
                $condition .= " ORDER BY role IN('admin','editor') DESC";
                break;
            case 'forbid':
                $condition .= " ORDER BY state DESC";
                break;
            default:
                $condition .= ' ORDER BY uid DESC';
        }
        $res = $this->db->query("SELECT * FROM $this->table where 1=1 $condition $limit");
        $users = [];
        while ($row = $this->db->fetch_array($res)) {
            $row['name'] = htmlspecialchars($row['nickname']);
            $row['login'] = htmlspecialchars($row['username']);
            $row['email'] = htmlspecialchars($row['email']);
            $row['description'] = htmlspecialchars($row['description']);
            $row['create_time'] = date("Y-m-d H:i", $row['create_time']);
            $row['update_time'] = smartDate($row['update_time']);
            $row['role_raw'] = $row['role'];
            $row['em_phone'] = isset($row['em_phone']) ? htmlspecialchars($row['em_phone']) : '';
            $row['em_name'] = isset($row['em_name']) ? htmlspecialchars($row['em_name']) : '';
            $row['em_id_num'] = isset($row['em_id_num']) ? htmlspecialchars($row['em_id_num']) : '';
            $row['role'] = User::getRoleName($row['role'], (int)$row['uid']);
            $users[] = $row;
        }
        return $users;
    }

    public function getOneUser($uid)
    {
        $uid = (int)$uid;
        $row = $this->db->once_fetch_array("select * from $this->table where uid=$uid");

        if (empty($row)) {
            return [];
        }

        $row['username'] = htmlspecialchars($row['username']);
        $row['name_orig'] = $row['nickname'];
        $row['nickname'] = htmlspecialchars(empty($row['nickname']) ? $row['username'] : $row['nickname']);
        $row['email'] = htmlspecialchars($row['email']);
        $row['em_phone'] = isset($row['em_phone']) ? htmlspecialchars($row['em_phone']) : '';
        $row['em_name'] = isset($row['em_name']) ? htmlspecialchars($row['em_name']) : '';
        $row['em_id_num'] = isset($row['em_id_num']) ? htmlspecialchars($row['em_id_num']) : '';
        $row['photo'] = htmlspecialchars($row['photo']);
        $row['description_orig'] = $row['description'];
        $row['description'] = htmlspecialchars($row['description']);
        $row['state'] = (int)$row['state'];
        $row['credits'] = (int)$row['credits'];

        return $row;
    }

    /**
     * 根据用户名、邮箱或手机号获取用户信息
     */
    public function getUserDataByLogin($account)
    {
        if (empty($account)) {
            return false;
        }
        $account = $this->db->escape_string($account);
        $ret = $this->db->once_fetch_array("SELECT * FROM " . DB_PREFIX . "user WHERE username = '$account'");
        if (!$ret) {
            $ret = $this->db->once_fetch_array("SELECT * FROM " . DB_PREFIX . "user WHERE email = '$account'");
            if (!$ret) {
                $ret = $this->db->once_fetch_array("SELECT * FROM " . DB_PREFIX . "user WHERE em_phone = '$account'");
                if (!$ret) {
                    return false;
                }
            }
        }
        $userData['nickname'] = htmlspecialchars($ret['nickname']);
        $userData['username'] = htmlspecialchars($ret['username']);
        $userData['password'] = $ret['password'];
        $userData['uid'] = $ret['uid'];
        $userData['role'] = $ret['role'];
        $userData['photo'] = $ret['photo'];
        $userData['email'] = $ret['email'];
        $userData['em_phone'] = isset($ret['em_phone']) ? htmlspecialchars($ret['em_phone']) : '';
        $userData['em_name'] = isset($ret['em_name']) ? htmlspecialchars($ret['em_name']) : '';
        $userData['em_id_num'] = isset($ret['em_id_num']) ? htmlspecialchars($ret['em_id_num']) : '';
        $userData['description'] = $ret['description'];
        $userData['ip'] = $ret['ip'];
        $userData['credits'] = (int)$ret['credits'];
        $userData['create_time'] = $ret['create_time'];
        $userData['update_time'] = $ret['update_time'];
        $userData['state'] = (int)$ret['state'];
        return $userData;
    }

    /**
     * 根据手机号获取用户信息
     *
     * @param string $phone 手机号码
     * @return array|false 用户信息或 false
     */
    public function getUserDataByPhone($phone)
    {
        if (empty($phone)) {
            return false;
        }
        $phone = $this->db->escape_string(trim($phone));
        $ret = $this->db->once_fetch_array("SELECT * FROM " . DB_PREFIX . "user WHERE em_phone = '$phone'");
        if (!$ret) {
            return false;
        }
        $userData = [];
        $userData['nickname'] = htmlspecialchars($ret['nickname']);
        $userData['username'] = htmlspecialchars($ret['username']);
        $userData['password'] = $ret['password'];
        $userData['uid'] = $ret['uid'];
        $userData['role'] = $ret['role'];
        $userData['photo'] = $ret['photo'];
        $userData['email'] = $ret['email'];
        $userData['em_phone'] = isset($ret['em_phone']) ? htmlspecialchars($ret['em_phone']) : '';
        $userData['em_name'] = isset($ret['em_name']) ? htmlspecialchars($ret['em_name']) : '';
        $userData['em_id_num'] = isset($ret['em_id_num']) ? htmlspecialchars($ret['em_id_num']) : '';
        $userData['description'] = $ret['description'];
        $userData['ip'] = $ret['ip'];
        $userData['credits'] = (int)$ret['credits'];
        $userData['create_time'] = $ret['create_time'];
        $userData['update_time'] = $ret['update_time'];
        $userData['state'] = (int)$ret['state'];
        return $userData;
    }

    /**
     * 根据身份证号获取用户信息
     *
     * @param string $idNum 身份证号
     * @return array|false 用户信息或 false
     */
    public function getUserDataByIdNum($idNum)
    {
        if (empty($idNum)) {
            return false;
        }
        $idNum = $this->db->escape_string(trim($idNum));
        $ret = $this->db->once_fetch_array("SELECT * FROM " . DB_PREFIX . "user WHERE em_id_num = '$idNum'");
        if (!$ret) {
            return false;
        }
        $userData = [];
        $userData['nickname'] = htmlspecialchars($ret['nickname']);
        $userData['username'] = htmlspecialchars($ret['username']);
        $userData['password'] = $ret['password'];
        $userData['uid'] = $ret['uid'];
        $userData['role'] = $ret['role'];
        $userData['photo'] = $ret['photo'];
        $userData['email'] = $ret['email'];
        $userData['em_phone'] = isset($ret['em_phone']) ? htmlspecialchars($ret['em_phone']) : '';
        $userData['em_name'] = isset($ret['em_name']) ? htmlspecialchars($ret['em_name']) : '';
        $userData['em_id_num'] = isset($ret['em_id_num']) ? htmlspecialchars($ret['em_id_num']) : '';
        $userData['description'] = $ret['description'];
        $userData['ip'] = $ret['ip'];
        $userData['credits'] = (int)$ret['credits'];
        $userData['create_time'] = $ret['create_time'];
        $userData['update_time'] = $ret['update_time'];
        $userData['state'] = (int)$ret['state'];
        return $userData;
    }

    public function updateUser($userData, $uid)
    {
        $uid = (int)$uid;
        $utctimestamp = time();
        $Item = ["update_time=$utctimestamp"];
        foreach ($userData as $key => $data) {
            $Item[] = "$key='$data'";
        }
        $upStr = implode(',', $Item);
        $this->db->query("update $this->table set $upStr where uid=$uid");
    }

    /**
     * 根据邮箱获取用户信息（逐字节忽略 ASCII 大小写精确匹配，防止数据库排序规则重音折叠）
     *
     * @param string $mail 邮箱地址
     * @return array|false 用户信息或 false
     */
    public function getUserDataByEmail($mail)
    {
        $mail = trim($mail);
        if (empty($mail)) {
            return false;
        }
        $escapedMail = $this->db->escape_string($mail);
        $res = $this->db->query("SELECT * FROM $this->table WHERE email = '$escapedMail'");
        $ret = false;
        while ($row = $this->db->fetch_array($res)) {
            if (isset($row['email']) && strtolower($row['email']) === strtolower($mail)) {
                $ret = $row;
                break;
            }
        }
        if (!$ret) {
            return false;
        }
        $userData = [];
        $userData['nickname'] = htmlspecialchars($ret['nickname']);
        $userData['username'] = htmlspecialchars($ret['username']);
        $userData['password'] = $ret['password'];
        $userData['uid'] = $ret['uid'];
        $userData['role'] = $ret['role'];
        $userData['photo'] = $ret['photo'];
        $userData['email'] = $ret['email'];
        $userData['em_phone'] = isset($ret['em_phone']) ? htmlspecialchars($ret['em_phone']) : '';
        $userData['em_name'] = isset($ret['em_name']) ? htmlspecialchars($ret['em_name']) : '';
        $userData['em_id_num'] = isset($ret['em_id_num']) ? htmlspecialchars($ret['em_id_num']) : '';
        $userData['description'] = $ret['description'];
        $userData['ip'] = $ret['ip'];
        $userData['credits'] = (int)$ret['credits'];
        $userData['create_time'] = $ret['create_time'];
        $userData['update_time'] = $ret['update_time'];
        $userData['state'] = (int)$ret['state'];
        return $userData;
    }

    /**
     * 根据邮箱更新用户信息（先精确匹配用户ID，防止数据库排序规则误更新其他账户）
     *
     * @param array $userData 用户数据
     * @param string $mail 邮箱地址
     * @return void
     */
    public function updateUserByMail($userData, $mail)
    {
        $user = $this->getUserDataByEmail($mail);
        if (!$user || empty($user['uid'])) {
            return;
        }
        $this->updateUser($userData, (int)$user['uid']);
    }

    /**
     * 根据手机号更新用户信息
     *
     * @param array $userData 用户数据
     * @param string $phone 手机号码
     * @return void
     */
    public function updateUserByPhone($userData, $phone)
    {
        $phone = $this->db->escape_string(trim($phone));
        $timestamp = time();
        $Item = ["update_time=$timestamp"];
        foreach ($userData as $key => $data) {
            $Item[] = "$key='$data'";
        }
        $upStr = implode(',', $Item);
        $this->db->query("update $this->table set $upStr where em_phone='$phone'");
    }

    /**
     * 添加用户
     *
     * @param string $username 用户名
     * @param string $mail 邮箱
     * @param string $password 密码
     * @param string $role 角色
     * @param string $phone 手机号码
     * @return int 新增用户的UID
     */
    public function addUser($username, $mail, $password, $role, $phone = '')
    {
        $timestamp = time();
        $nickname = getRandStr(8, false);
        $phone = $this->db->escape_string(trim($phone));
        $sql = "insert into $this->table (username,email,password,nickname,role,em_phone,create_time,update_time) values('$username','$mail','$password','$nickname','$role','$phone',$timestamp,$timestamp)";
        $this->db->query($sql);
        return $this->db->insert_id();
    }

    public function deleteUser($uid)
    {
        $uid = (int)$uid;
        $this->db->query("update $this->table_blog set author=1, checked='y' where author=$uid");
        $this->db->query("delete from $this->table_credits_log where uid=$uid");
        $this->db->query("delete from $this->table where uid=$uid");
    }

    public function forbidUser($uid)
    {
        $uid = (int)$uid;
        $this->db->query("update $this->table set state=1 where uid=$uid");
    }

    public function unforbidUser($uid)
    {
        $uid = (int)$uid;
        $this->db->query("update $this->table set state=0 where uid=$uid");
    }

    /**
     * check the username exists
     *
     * @param string $user_name
     * @param int $uid 兼容更新作者资料时用户名未变更情况
     * @return boolean
     */
    public function isUserExist($user_name, $uid = '')
    {
        $uid = (int)$uid;
        if (empty($user_name)) {
            return false;
        }
        $subSql = $uid ? 'and uid!=' . $uid : '';
        $data = $this->db->once_fetch_array("SELECT COUNT(*) AS total FROM $this->table WHERE username='$user_name' $subSql");
        return $data['total'] > 0;
    }

    public function isNicknameExist($nickname, $uid = '')
    {
        if (empty($nickname)) {
            return FALSE;
        }
        $subSql = $uid ? 'and uid!=' . $uid : '';
        $data = $this->db->once_fetch_array("SELECT COUNT(*) AS total FROM $this->table WHERE nickname='$nickname' $subSql");
        return $data['total'] > 0;
    }

    public function isMailExist($mail, $uid = '')
    {
        if (empty($mail)) {
            return FALSE;
        }
        $subSql = $uid ? 'and uid!=' . $uid : '';
        $data = $this->db->once_fetch_array("SELECT COUNT(*) AS total FROM $this->table WHERE email='$mail' $subSql");
        return $data['total'] > 0;
    }

    /**
     * 检查手机号是否已被占用
     *
     * @param string $phone 手机号码
     * @param int $uid 排除的UID
     * @return bool
     */
    public function isPhoneExist($phone, $uid = '')
    {
        $phone = trim($phone);
        if (empty($phone)) {
            return false;
        }
        $phone = $this->db->escape_string($phone);
        $uid = (int)$uid;
        $subSql = $uid ? 'and uid!=' . $uid : '';
        $data = $this->db->once_fetch_array("SELECT COUNT(*) AS total FROM $this->table WHERE em_phone='$phone' $subSql");
        return isset($data['total']) && $data['total'] > 0;
    }

    /**
     * 检查身份证号是否已被占用
     *
     * @param string $idNum 身份证号
     * @param int $uid 排除的UID
     * @return bool
     */
    public function isIdNumExist($idNum, $uid = '')
    {
        $idNum = trim($idNum);
        if (empty($idNum)) {
            return false;
        }
        $idNum = $this->db->escape_string($idNum);
        $uid = (int)$uid;
        $subSql = $uid ? 'and uid!=' . $uid : '';
        $data = $this->db->once_fetch_array("SELECT COUNT(*) AS total FROM $this->table WHERE em_id_num='$idNum' $subSql");
        return isset($data['total']) && $data['total'] > 0;
    }

    /**
     * 获取符合条件的用户总数
     *
     * @param string $email 邮箱
     * @param string $nickname 昵称
     * @param string $username 用户名
     * @return int|string 用户总数
     */
    public function getUserCount($email = '', $nickname = '', $username = '')
    {
        $condition = $this->buildUserSearchCondition($email, $nickname, $username);
        $data = $this->db->once_fetch_array("SELECT COUNT(*) AS total FROM $this->table where 1=1 $condition");
        return $data['total'];
    }

    /**
     * 增加用户的积分并记录变更日志
     *
     * @param int $uid 用户UID
     * @param int $count 增加的积分数
     * @param string $action 变动类型
     * @param string $remark 变动说明
     * @return bool
     */
    public function addCredits($uid, $count, $action = '', $remark = '')
    {
        $uid = (int)$uid;
        $count = (int)$count;
        if ($count <= 0) {
            return true;
        }
        $this->db->query("UPDATE $this->table SET credits=credits+$count WHERE uid=$uid");
        $this->addCreditsLog($uid, $count, $action, $remark);
        return true;
    }

    /**
     * 减少用户的积分并记录变更日志
     *
     * @param int $uid 用户UID
     * @param int $count 减少的积分数
     * @param string $action 变动类型
     * @param string $remark 变动说明
     * @return bool
     */
    public function reduceCredits($uid, $count, $action = '', $remark = '')
    {
        $uid = (int)$uid;
        $count = (int)$count;
        if ($count <= 0) {
            return true;
        }
        $user = $this->getOneUser($uid);
        $current = isset($user['credits']) ? (int)$user['credits'] : 0;
        $this->db->query("UPDATE $this->table SET credits = IF(credits >= $count, credits - $count, 0) WHERE uid = $uid");
        $actual = $current >= $count ? $count : $current;
        if ($actual > 0) {
            $this->addCreditsLog($uid, -$actual, $action, $remark);
        }
        return true;
    }

    /**
     * 记录积分变更日志
     *
     * @param int $uid 用户UID
     * @param int $credits 变动积分（正数增加，负数减少）
     * @param string $action 变动类型
     * @param string $remark 变动说明
     * @return bool
     */
    public function addCreditsLog($uid, $credits, $action = '', $remark = '')
    {
        $uid = (int)$uid;
        $credits = (int)$credits;
        if ($uid <= 0 || $credits === 0) {
            return false;
        }
        $action = trim($action);
        $remark = trim($remark);
        if (function_exists('mb_substr')) {
            $action = mb_substr($action, 0, 32, 'UTF-8');
            $remark = mb_substr($remark, 0, 255, 'UTF-8');
        } else {
            $action = substr($action, 0, 32);
            $remark = substr($remark, 0, 255);
        }
        $action = $this->db->escape_string($action);
        $remark = $this->db->escape_string($remark);
        $createTime = time();
        $sql = "INSERT INTO $this->table_credits_log (uid, action, credits, remark, create_time) VALUES ($uid, '$action', $credits, '$remark', $createTime)";
        $this->db->query($sql);
        doAction('credits_change', $uid, $credits, $action, $remark);
        return true;
    }

    /**
     * 构建积分变更日志查询条件 SQL
     *
     * @param int $uid 用户UID（0表示查询全部用户）
     * @param array $filters 筛选条件（action/direction/remark/start_date/end_date）
     * @return string WHERE 子句
     */
    private function buildCreditsLogWhere($uid = 0, $filters = array())
    {
        $conditions = array();
        $uid = (int)$uid;
        if ($uid > 0) {
            $conditions[] = "l.uid = $uid";
        }
        if (is_array($filters)) {
            if (!empty($filters['action'])) {
                $safeAction = $this->db->escape_string(trim($filters['action']));
                $conditions[] = "l.action = '$safeAction'";
            }
            if (!empty($filters['direction'])) {
                if ($filters['direction'] === 'in') {
                    $conditions[] = 'l.credits > 0';
                } elseif ($filters['direction'] === 'out') {
                    $conditions[] = 'l.credits < 0';
                }
            }
            if (!empty($filters['remark'])) {
                $safeRemark = $this->db->escape_string(trim($filters['remark']));
                $conditions[] = "l.remark LIKE '%$safeRemark%'";
            }
            if (!empty($filters['start_date'])) {
                $startRaw = trim($filters['start_date']);
                $startTs = strtotime(strpos($startRaw, ' ') !== false ? $startRaw : $startRaw . ' 00:00:00');
                if ($startTs !== false) {
                    $conditions[] = 'l.create_time >= ' . (int)$startTs;
                }
            }
            if (!empty($filters['end_date'])) {
                $endRaw = trim($filters['end_date']);
                $endTs = strtotime(strpos($endRaw, ' ') !== false ? $endRaw : $endRaw . ' 23:59:59');
                if ($endTs !== false) {
                    $conditions[] = 'l.create_time <= ' . (int)$endTs;
                }
            }
        }
        return empty($conditions) ? '' : 'WHERE ' . implode(' AND ', $conditions);
    }

    /**
     * 获取积分变更日志列表
     *
     * @param int $uid 用户UID（0表示查询全部用户）
     * @param int $page 页码
     * @param int $perpage_num 每页数量
     * @param array $filters 筛选条件
     * @return array
     */
    public function getCreditsLogs($uid = 0, $page = 1, $perpage_num = 20, $filters = array())
    {
        $page = max(1, (int)$page);
        $perpage_num = max(1, (int)$perpage_num);
        $condition = $this->buildCreditsLogWhere($uid, $filters);
        $startId = ($page - 1) * $perpage_num;
        $sql = "SELECT l.*, u.username, u.nickname FROM $this->table_credits_log l LEFT JOIN $this->table u ON l.uid = u.uid $condition ORDER BY l.id DESC LIMIT $startId, $perpage_num";
        $res = $this->db->query($sql);
        $logs = [];
        while ($row = $this->db->fetch_array($res)) {
            $row['id'] = (int)$row['id'];
            $row['uid'] = (int)$row['uid'];
            $row['credits'] = (int)$row['credits'];
            $row['create_time'] = (int)$row['create_time'];
            $logs[] = $row;
        }
        return $logs;
    }

    /**
     * 获取积分变更日志总数
     *
     * @param int $uid 用户UID（0表示查询全部用户）
     * @param array $filters 筛选条件
     * @return int
     */
    public function getCreditsLogCount($uid = 0, $filters = array())
    {
        $condition = $this->buildCreditsLogWhere($uid, $filters);
        $data = $this->db->once_fetch_array("SELECT COUNT(*) AS total FROM $this->table_credits_log l $condition");
        return isset($data['total']) ? (int)$data['total'] : 0;
    }

    /**
     * 获取积分变动统计汇总（新增积分、消费积分、净变化、参与人数、变动笔数）
     *
     * @param int $uid 用户UID（0表示统计全部用户）
     * @param array $filters 筛选条件
     * @return array
     */
    public function getCreditsSummary($uid = 0, $filters = array())
    {
        $condition = $this->buildCreditsLogWhere($uid, $filters);
        $sql = "SELECT "
            . "COUNT(*) AS log_count, "
            . "COUNT(DISTINCT l.uid) AS user_count, "
            . "COALESCE(SUM(CASE WHEN l.credits > 0 THEN l.credits ELSE 0 END), 0) AS added, "
            . "COALESCE(SUM(CASE WHEN l.credits < 0 THEN -l.credits ELSE 0 END), 0) AS consumed "
            . "FROM $this->table_credits_log l $condition";
        $data = $this->db->once_fetch_array($sql);

        $added = isset($data['added']) ? (int)$data['added'] : 0;
        $consumed = isset($data['consumed']) ? (int)$data['consumed'] : 0;
        return array(
            'added' => $added,
            'consumed' => $consumed,
            'net' => $added - $consumed,
            'users' => isset($data['user_count']) ? (int)$data['user_count'] : 0,
            'count' => isset($data['log_count']) ? (int)$data['log_count'] : 0,
        );
    }

    /**
     * 获取积分日志中出现过的变动类型列表
     *
     * @return array
     */
    public function getCreditsLogActions()
    {
        $actions = array();
        $res = $this->db->query("SELECT DISTINCT action FROM $this->table_credits_log WHERE action != '' ORDER BY action ASC");
        while ($row = $this->db->fetch_array($res)) {
            $act = isset($row['action']) ? trim((string)$row['action']) : '';
            if ($act !== '') {
                $actions[] = $act;
            }
        }
        return $actions;
    }

    /**
     * 按积分日志主键 ID 列表批量删除积分记录
     *
     * @param array $ids 积分记录 ID 数组
     * @return int 实际删除的记录数
     */
    public function deleteCreditsLogsByIds($ids)
    {
        if (!is_array($ids) || empty($ids)) {
            return 0;
        }
        $cleanIds = array();
        foreach ($ids as $id) {
            $id = (int)$id;
            if ($id > 0) {
                $cleanIds[$id] = $id;
            }
        }
        if (empty($cleanIds)) {
            return 0;
        }
        $idList = implode(',', $cleanIds);
        $this->db->query("DELETE FROM $this->table_credits_log WHERE id IN ($idList)");
        return (int)$this->db->affected_rows();
    }

    public function updateUserActivityTime($uid)
    {
        $uid = (int)$uid;
        $timestamp = time();
        $this->db->query("UPDATE $this->table SET update_time=$timestamp WHERE uid=$uid");
    }
}
