<?php

/**
 * Order model
 * @package EMLOG
 * 
 */

class Order_Model
{
    private $db;
    private $table;
    private $userTable;
    private $app_name;

    /**
     * 构造函数
     *
     * @param string $app_name 应用别名
     */
    public function __construct($app_name = '')
    {
        $this->app_name = $app_name;
        $this->db = Database::getInstance();
        $this->table = DB_PREFIX . 'order';
        $this->userTable = DB_PREFIX . 'user';
    }

    function generateOrderNumber()
    {
        $microtime = microtime(true);
        $timestamp = str_replace('.', '', $microtime);
        $randomNumber = em_rand(100000, 999999);
        $orderNumber = $timestamp . $randomNumber;
        return $orderNumber;
    }

    function createOrder($uid, $pay_type, $sku_name, $sku_id, $price)
    {
        $order_id = $this->generateOrderNumber();
        $data = [
            'app_name' => $this->app_name,
            'order_id' => $order_id,
            'order_uid' => $uid,
            'pay_type' => $pay_type,
            'sku_name' => $sku_name,
            'sku_id' => $sku_id,
            'price' => $price,
            'update_time' => time(),
            'create_time' => time()
        ];
        $fields = implode(',', array_keys($data));
        $values = "'" . implode("','", array_map('addslashes', $data)) . "'";
        $sql = sprintf(
            "INSERT INTO `%s` (%s) VALUES (%s)",
            $this->table,
            $fields,
            $values
        );
        $this->db->query($sql);
        return $order_id;
    }

    function updateOrder($orderId, $data)
    {
        $orderId = addslashes($orderId);
        $updates = [];
        foreach ($data as $key => $value) {
            $updates[] = sprintf("%s='%s'", $key, addslashes($value));
        }
        $updates[] = "update_time=" . time();
        $sql = sprintf(
            "UPDATE `%s` SET %s WHERE order_id='%s'",
            $this->table,
            implode(',', $updates),
            $orderId
        );
        $this->db->query($sql);
        return $this->db->affected_rows() > 0;
    }

    function getOrderById($orderId)
    {
        $orderId = addslashes($orderId);
        $sql = sprintf(
            "SELECT * FROM `%s` WHERE order_id='%s'",
            $this->table,
            $orderId
        );
        $order = $this->db->once_fetch_array($sql);
        return $order ? $this->formatOrder($order) : null;
    }

    /**
     * 构建订单查询条件 SQL
     *
     * @param string $orderId 订单号前缀关键词
     * @param array $filters 筛选条件（app_name/pay_type/status/uid/start_date/end_date）
     * @return string WHERE 子句
     */
    private function buildOrderWhere($orderId = '', $filters = array())
    {
        $conditions = array();
        $orderId = trim($orderId);
        if ($orderId !== '') {
            $safeOrderId = $this->db->escape_string($orderId);
            $conditions[] = "o.order_id LIKE '$safeOrderId%'";
        }
        if (is_array($filters)) {
            if (!empty($filters['app_name'])) {
                $safeApp = $this->db->escape_string(trim($filters['app_name']));
                $conditions[] = "o.app_name = '$safeApp'";
            }
            if (!empty($filters['pay_type'])) {
                $safePayType = $this->db->escape_string(trim($filters['pay_type']));
                $conditions[] = "o.pay_type = '$safePayType'";
            }
            if (isset($filters['uid']) && (int)$filters['uid'] > 0) {
                $conditions[] = 'o.order_uid = ' . (int)$filters['uid'];
            }
            if (!empty($filters['status'])) {
                switch ($filters['status']) {
                    case 'unpaid':
                        $conditions[] = 'o.pay_price <= 0 AND o.refund_amount <= 0';
                        break;
                    case 'paid':
                        $conditions[] = 'o.pay_price > 0 AND o.refund_amount <= 0';
                        break;
                    case 'partial_refund':
                        $conditions[] = 'o.refund_amount > 0 AND o.refund_amount < o.pay_price';
                        break;
                    case 'refunded':
                        $conditions[] = 'o.refund_amount > 0 AND o.refund_amount >= o.pay_price';
                        break;
                }
            }
            if (!empty($filters['start_date'])) {
                $startRaw = trim($filters['start_date']);
                $startTs = strtotime(strpos($startRaw, ' ') !== false ? $startRaw : $startRaw . ' 00:00:00');
                if ($startTs !== false) {
                    $conditions[] = 'o.create_time >= ' . (int)$startTs;
                }
            }
            if (!empty($filters['end_date'])) {
                $endRaw = trim($filters['end_date']);
                $endTs = strtotime(strpos($endRaw, ' ') !== false ? $endRaw : $endRaw . ' 23:59:59');
                if ($endTs !== false) {
                    $conditions[] = 'o.create_time <= ' . (int)$endTs;
                }
            }
        }
        return empty($conditions) ? '' : 'WHERE ' . implode(' AND ', $conditions);
    }

    /**
     * 获取全部订单列表
     *
     * @param int $page 页码
     * @param int $perpage 每页数量
     * @param string $orderId 订单号前缀关键词
     * @param array $filters 筛选条件
     * @return array
     */
    function getOrders($page = 1, $perpage = 10, $orderId = '', $filters = array())
    {
        $page = max(1, (int)$page);
        $perpage = max(1, (int)$perpage);
        $where = $this->buildOrderWhere($orderId, $filters);

        $offset = ($page - 1) * $perpage;
        $sql = sprintf(
            "SELECT o.*, u.username AS user_username, u.nickname AS user_nickname FROM `%s` o LEFT JOIN `%s` u ON o.order_uid = u.uid %s ORDER BY o.create_time DESC LIMIT %d OFFSET %d",
            $this->table,
            $this->userTable,
            $where,
            $perpage,
            (int)$offset
        );
        $result = $this->db->query($sql);
        $orders = [];
        while ($row = $this->db->fetch_array($result)) {
            $orders[] = $this->formatOrder($row);
        }
        return $orders;
    }

    /**
     * 获取当前应用的订单列表
     * @param int $page 页码
     * @param int $perpage 每页的订单数量
     * @return array 订单列表
     */
    function getAppOrders($page = 1, $perpage = 10)
    {
        $page = (int)$page;
        $perpage = (int)$perpage;

        $where = "WHERE app_name='$this->app_name'";
        $offset = ($page - 1) * $perpage;
        $sql = sprintf(
            "SELECT * FROM `%s` %s ORDER BY create_time DESC LIMIT %d OFFSET %d",
            $this->table,
            $where,
            (int)$perpage,
            (int)$offset
        );
        $result = $this->db->query($sql);
        $orders = [];
        while ($row = $this->db->fetch_array($result)) {
            $orders[] = $this->formatOrder($row);
        }
        return $orders;
    }

    /**
     * 根据用户ID获取订单列表
     * @param int $userId 用户ID
     * @param int $page 页码
     * @param int $perpage 每页的订单数量
     * @param bool $isPaid 是否只获取已经支付的订单
     * @param string $sku_name 是否只获取某个商品的订单
     * @return array 订单列表
     */
    function getOrdersByUserId($userId, $page = 1, $perpage = 10, $isPaid = false, $sku_name = '', $isRefund = false)
    {
        $userId = (int)$userId;
        $page = (int)$page;
        $perpage = (int)$perpage;

        $where = "WHERE order_uid=$userId AND app_name='$this->app_name'";
        if ($isPaid) {
            $where .= " AND pay_price > 0";
        }
        if ($sku_name) {
            $where .= " AND sku_name = '$sku_name'";
        }
        if ($isRefund) {
            $where .= " AND refund_amount > 0";
        } else {
            $where .= " AND refund_amount = 0";
        }
        $offset = ($page - 1) * $perpage;
        $sql = sprintf(
            "SELECT * FROM `%s` %s ORDER BY create_time DESC LIMIT %d OFFSET %d",
            $this->table,
            $where,
            (int)$perpage,
            (int)$offset
        );
        $result = $this->db->query($sql);
        $orders = [];
        while ($row = $this->db->fetch_array($result)) {
            $orders[] = $this->formatOrder($row);
        }
        return $orders;
    }

    function isOrderPaid($orderId)
    {
        $order = $this->getOrderById($orderId);
        return $order && $order['pay_price'] >= $order['price'];
    }

    function hasPurchasedSku($userId, $skuId, $skuName = '')
    {
        $userId = (int)$userId;
        $skuId = (int)$skuId;

        $sql = sprintf(
            "SELECT COUNT(*) AS total FROM `%s` WHERE order_uid=%d AND sku_id=%d AND pay_price >= price",
            $this->table,
            $userId,
            $skuId
        );

        if (!empty($skuName)) {
            $skuName = addslashes($skuName);
            $sql .= sprintf(" AND sku_name='%s'", $skuName);
        }

        $result = $this->db->once_fetch_array($sql);
        return (int)$result['total'] > 0;
    }

    private function formatOrder($order)
    {
        $order['id'] = (int)$order['id'];
        $order['order_uid'] = (int)$order['order_uid'];
        $order['sku_id'] = (int)$order['sku_id'];
        $order['price'] = (float)$order['price'];
        $order['pay_price'] = (float)$order['pay_price'];
        $order['refund_amount'] = (float)$order['refund_amount'];
        $order['update_timestamp'] = $order['update_time'];
        $order['create_timestamp'] = $order['create_time'];
        $order['update_time'] = date('Y-m-d H:i:s', $order['update_time']);
        $order['create_time'] = date('Y-m-d H:i:s', $order['create_time']);
        $order['out_trade_no'] = (string)$order['out_trade_no'];
        $order['pay_type'] = (string)$order['pay_type'];
        $order['sku_name'] = (string)$order['sku_name'];
        if ($order['refund_amount'] > 0) {
            $order['order_status'] = $order['refund_amount'] >= $order['pay_price'] ? 'refunded' : 'partial_refund';
        } elseif ($order['pay_price'] > 0) {
            $order['order_status'] = 'paid';
        } else {
            $order['order_status'] = 'unpaid';
        }
        return $order;
    }

    /**
     * 获取订单汇总统计（单次聚合查询，包含总数、实付总额、退款总额与净收入）
     *
     * @param string $orderId 订单号前缀关键词
     * @param array $filters 筛选条件
     * @return array
     */
    public function getOrderSummary($orderId = '', $filters = array())
    {
        $where = $this->buildOrderWhere($orderId, $filters);
        $sql = sprintf(
            "SELECT COUNT(*) AS count, COALESCE(SUM(o.pay_price), 0) AS pay_total, COALESCE(SUM(o.refund_amount), 0) AS refund_total FROM `%s` o %s",
            $this->table,
            $where
        );
        $result = $this->db->once_fetch_array($sql);
        $count = isset($result['count']) ? (int)$result['count'] : 0;
        $payTotal = isset($result['pay_total']) ? (float)$result['pay_total'] : 0.0;
        $refundTotal = isset($result['refund_total']) ? (float)$result['refund_total'] : 0.0;
        return array(
            'count' => $count,
            'pay_total' => $payTotal,
            'refund_total' => $refundTotal,
            'net_income' => $payTotal - $refundTotal,
        );
    }

    /**
     * 获取订单筛选项（已出现的应用与支付方式列表）
     *
     * @return array
     */
    public function getOrderFilterOptions()
    {
        $apps = array();
        $payTypes = array();
        $sql = sprintf("SELECT DISTINCT app_name, pay_type FROM `%s`", $this->table);
        $result = $this->db->query($sql);
        while ($row = $this->db->fetch_array($result)) {
            $appName = isset($row['app_name']) ? trim((string)$row['app_name']) : '';
            $payType = isset($row['pay_type']) ? trim((string)$row['pay_type']) : '';
            if ($appName !== '' && !in_array($appName, $apps, true)) {
                $apps[] = $appName;
            }
            if ($payType !== '' && !in_array($payType, $payTypes, true)) {
                $payTypes[] = $payType;
            }
        }
        sort($apps);
        sort($payTypes);
        return array(
            'apps' => $apps,
            'pay_types' => $payTypes,
        );
    }

    /**
     * 获取全部订单总数
     *
     * @param string $orderId 订单号前缀关键词
     * @param array $filters 筛选条件
     * @return int 订单总数
     */
    public function getOrderCount($orderId = '', $filters = array())
    {
        $where = $this->buildOrderWhere($orderId, $filters);
        $sql = sprintf("SELECT COUNT(*) as count FROM `%s` o %s", $this->table, $where);
        $result = $this->db->once_fetch_array($sql);
        return isset($result['count']) ? (int)$result['count'] : 0;
    }

    /**
     * 获取当前应用的订单总数
     * @return int 订单总数
     */
    function getAppOrderCount()
    {
        $sql = sprintf(
            "SELECT COUNT(*) as count FROM `%s` WHERE app_name='%s'",
            $this->table,
            $this->app_name
        );
        $result = $this->db->once_fetch_array($sql);
        return (int)$result['count'];
    }

    /**
     * 获取指定用户的订单总数
     * @param int $userId 用户ID
     * @param bool $isPaid 是否只统计已支付订单
     * @param string $sku_name 商品名称（可选）
     * @return int 订单总数
     */
    function getUserOrderCount($userId, $isPaid = false, $sku_name = '')
    {
        $userId = (int)$userId;
        $where = "WHERE order_uid=$userId AND app_name='$this->app_name'";

        if ($isPaid) {
            $where .= " AND pay_price > 0";
        }

        if ($sku_name) {
            $where .= " AND sku_name='$sku_name'";
        }

        $sql = sprintf(
            "SELECT COUNT(*) as count FROM `%s` %s",
            $this->table,
            $where
        );
        $result = $this->db->once_fetch_array($sql);
        return (int)$result['count'];
    }

    /**
     * 按订单主键 ID 列表批量删除订单
     *
     * @param array $ids 订单 ID 数组
     * @return int 实际删除的记录数
     */
    public function deleteOrdersByIds($ids)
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
        $this->db->query(sprintf("DELETE FROM `%s` WHERE id IN (%s)", $this->table, $idList));
        return (int)$this->db->affected_rows();
    }
}
