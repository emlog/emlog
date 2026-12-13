<?php defined('EMLOG_ROOT') || exit('access denied!'); ?>
<?= FlashMsg::renderDataAlerts(); ?>
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h4 mb-0 text-gray-800"><?= _lang('data'); ?></h1>
</div>
<div class="panel-heading mb-3">
    <ul class="nav nav-pills">
        <li class="nav-item"><a class="nav-link active" href="./data.php">商品订单</a></li>
        <li class="nav-item"><a class="nav-link" href="./data.php?action=credits">积分记录</a></li>
    </ul>
</div>
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <div class="row justify-content-between align-items-center">
            <div class="col-auto">
                <span class="small text-muted">共 <?= $orderCount ?> 条订单</span>
                <?php if ($orderId !== ''): ?>
                    <a href="data.php?action=orders" class="btn btn-sm btn-outline-secondary ml-2">查看全部</a>
                <?php endif; ?>
            </div>
            <form action="data.php" method="get" class="col-auto">
                <input type="hidden" name="action" value="orders">
                <div class="form-inline search-inputs-nowrap">
                    <input type="text" name="order_id" value="<?= htmlspecialchars($orderId, ENT_QUOTES, 'UTF-8') ?>" class="form-control form-control-sm m-1" placeholder="输入订单号搜索">
                    <div class="input-group-append">
                        <button class="btn btn-sm btn-success" type="submit">
                            <i class="icofont-search-2"></i>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover dataTable no-footer">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>订单号</th>
                        <th>支付流水号</th>
                        <th>应用</th>
                        <th>用户</th>
                        <th>商品</th>
                        <th>SKU ID</th>
                        <th>应付金额</th>
                        <th>实付金额</th>
                        <th>退款金额</th>
                        <th>支付方式</th>
                        <th>创建时间</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($orders)): ?>
                        <tr>
                            <td colspan="12" class="text-center text-muted py-4">暂无订单数据，使用有售卖功能的插件或者主题可能产生订单数据</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($orders as $val): ?>
                            <?php
                            $orderUser = User::getUserByUid($val['order_uid']);
                            $displayName = '';
                            if (!empty($orderUser['nickname'])) {
                                $displayName = $orderUser['nickname'];
                            } elseif (!empty($orderUser['username'])) {
                                $displayName = $orderUser['username'];
                            } else {
                                $displayName = 'UID:' . $val['order_uid'];
                            }
                            ?>
                            <tr>
                                <td><?= $val['id'] ?></td>
                                <td><code><?= htmlspecialchars($val['order_id'], ENT_QUOTES, 'UTF-8') ?></code></td>
                                <td>
                                    <?php if (!empty($val['out_trade_no'])): ?>
                                        <code><?= htmlspecialchars($val['out_trade_no'], ENT_QUOTES, 'UTF-8') ?></code>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= htmlspecialchars($val['app_name'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td>
                                    <?= htmlspecialchars($displayName, ENT_QUOTES, 'UTF-8') ?>
                                    <span class="small text-muted">(ID:<?= $val['order_uid'] ?>)</span>
                                </td>
                                <td><?= htmlspecialchars($val['sku_name'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= (int)$val['sku_id'] ?></td>
                                <td><?= number_format($val['price'], 2) ?></td>
                                <td>
                                    <span class="<?= $val['pay_price'] > 0 ? 'text-success font-weight-bold' : 'text-muted' ?>">
                                        <?= number_format($val['pay_price'], 2) ?>
                                    </span>
                                </td>
                                <td><?= number_format($val['refund_amount'], 2) ?></td>
                                <td><?= htmlspecialchars($val['pay_type'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td class="small"><?= htmlspecialchars($val['create_time'], ENT_QUOTES, 'UTF-8') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<div class="page"><?= $pageurl ?></div>
<script>
    $(function() {
        $("#menu_category_sys").addClass('active');
        $("#menu_sys").addClass('show');
        $("#menu_data").addClass('active');
        setTimeout(hideActived, 3600);
    });
</script>
