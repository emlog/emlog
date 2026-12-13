<?php defined('EMLOG_ROOT') || exit('access denied!'); ?>
<?= FlashMsg::renderDataAlerts(); ?>
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h4 mb-0 text-gray-800"><?= _lang('data'); ?></h1>
    <?php if ($uid > 0): ?>
        <a href="data.php?action=credits" class="btn btn-sm btn-outline-secondary shadow-sm mt-4">查看全部用户</a>
    <?php endif; ?>
</div>
<div class="panel-heading mb-3">
    <ul class="nav nav-pills">
        <li class="nav-item"><a class="nav-link" href="./data.php">商品订单</a></li>
        <li class="nav-item"><a class="nav-link active" href="./data.php?action=credits">积分记录</a></li>
    </ul>
</div>
<?php if (!empty($targetUser)): ?>
    <div class="alert alert-info py-2 mb-3">
        当前筛选用户：<?= htmlspecialchars(!empty($targetUser['nickname']) ? $targetUser['nickname'] : $targetUser['username'], ENT_QUOTES, 'UTF-8') ?> (UID: <?= $uid ?>)
    </div>
<?php endif; ?>
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <div class="row justify-content-between align-items-center">
            <div class="col-auto">
                <span class="small text-muted">共 <?= $logCount ?> 条记录</span>
                <?php if ($uid > 0): ?>
                    <a href="data.php?action=credits" class="btn btn-sm btn-outline-secondary ml-2">查看全部</a>
                <?php endif; ?>
            </div>
            <form action="data.php" method="get" class="col-auto">
                <input type="hidden" name="action" value="credits">
                <div class="form-inline search-inputs-nowrap">
                    <input type="number" min="1" step="1" name="uid" value="<?= $uid > 0 ? $uid : '' ?>" class="form-control form-control-sm m-1" placeholder="输入用户UID搜索">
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
                        <th>用户</th>
                        <th>变动类型</th>
                        <th>变动<?= _lang('credits') ?></th>
                        <th>说明</th>
                        <th>时间</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($logs)): ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">暂无积分变动记录</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($logs as $val): ?>
                            <?php
                            $displayName = !empty($val['nickname']) ? $val['nickname'] : (isset($val['username']) ? $val['username'] : '');
                            if ($displayName === '') {
                                $displayName = 'UID:' . $val['uid'];
                            }
                            $isPositive = $val['credits'] > 0;
                            $creditsText = ($isPositive ? '+' : '') . $val['credits'];
                            ?>
                            <tr>
                                <td><?= $val['id'] ?></td>
                                <td>
                                    <a href="data.php?action=credits&uid=<?= $val['uid'] ?>"><?= htmlspecialchars($displayName, ENT_QUOTES, 'UTF-8') ?></a>
                                    <span class="small text-muted">(ID:<?= $val['uid'] ?>)</span>
                                </td>
                                <td><code><?= htmlspecialchars($val['action'], ENT_QUOTES, 'UTF-8') ?></code></td>
                                <td>
                                    <span class="font-weight-bold <?= $isPositive ? 'text-success' : 'text-danger' ?>"><?= $creditsText ?></span>
                                </td>
                                <td><?= htmlspecialchars($val['remark'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td class="small"><?= date('Y-m-d H:i:s', $val['create_time']) ?></td>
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
