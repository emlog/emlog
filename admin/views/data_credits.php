<?php defined('EMLOG_ROOT') || exit('access denied!'); ?>
<?= FlashMsg::renderDataAlerts(); ?>
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h4 mb-0 text-gray-800"><?= _lang('data_credits'); ?></h1>
    <?php if ($uid > 0): ?>
        <a href="data.php?action=credits" class="btn btn-sm btn-outline-secondary shadow-sm mt-4"><?= _lang('credits_view_all_users') ?></a>
    <?php endif; ?>
</div>
<?php if (!empty($targetUser)): ?>
    <div class="alert alert-info py-2 mb-3">
        <?= _lang('credits_filter_user') ?>: <?= htmlspecialchars(!empty($targetUser['nickname']) ? $targetUser['nickname'] : $targetUser['username'], ENT_QUOTES, 'UTF-8') ?> (UID: <?= (int)$uid ?>)
    </div>
<?php endif; ?>
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <form action="data.php" method="get" id="creditsFilterForm">
            <input type="hidden" name="action" value="credits">
            <div class="form-inline flex-wrap">
                <select name="log_action" class="form-control form-control-sm m-1" onchange="this.form.submit();">
                    <option value=""><?= _lang('credits_all_actions') ?></option>
                    <?php foreach ($actionOptions as $actionOption): ?>
                        <option value="<?= htmlspecialchars($actionOption, ENT_QUOTES, 'UTF-8') ?>" <?= $logAction === $actionOption ? 'selected' : '' ?>><?= htmlspecialchars($actionOption, ENT_QUOTES, 'UTF-8') ?></option>
                    <?php endforeach; ?>
                </select>
                <select name="direction" class="form-control form-control-sm m-1" onchange="this.form.submit();">
                    <option value=""><?= _lang('credits_all_directions') ?></option>
                    <option value="in" <?= $direction === 'in' ? 'selected' : '' ?>><?= _lang('credits_direction_in') ?></option>
                    <option value="out" <?= $direction === 'out' ? 'selected' : '' ?>><?= _lang('credits_direction_out') ?></option>
                </select>
                <input type="text" name="start_date" value="<?= htmlspecialchars($startDate, ENT_QUOTES, 'UTF-8') ?>" class="form-control form-control-sm datepicker m-1" style="width: 155px;" placeholder="<?= _lang('start_date') ?>" title="<?= _lang('start_date') ?>" autocomplete="off">
                <input type="text" name="end_date" value="<?= htmlspecialchars($endDate, ENT_QUOTES, 'UTF-8') ?>" class="form-control form-control-sm datepicker m-1" style="width: 155px;" placeholder="<?= _lang('end_date') ?>" title="<?= _lang('end_date') ?>" autocomplete="off">
                <input type="text" name="remark" value="<?= htmlspecialchars($remark, ENT_QUOTES, 'UTF-8') ?>" class="form-control form-control-sm m-1" placeholder="<?= _lang('credits_remark_placeholder') ?>">
                <input type="number" min="1" step="1" name="uid" value="<?= $uid > 0 ? (int)$uid : '' ?>" class="form-control form-control-sm m-1" style="width: 110px;" placeholder="<?= _lang('uid_placeholder') ?>">
                <button class="btn btn-sm btn-success m-1" type="submit" title="<?= _lang('search') ?>">
                    <i class="icofont-search-2"></i>
                </button>
            </div>
        </form>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover dataTable no-footer">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th><?= _lang('user') ?></th>
                        <th><?= _lang('credits_action_type') ?></th>
                        <th><?= _lang('credits_change_amount') ?></th>
                        <th><?= _lang('credits_remark') ?></th>
                        <th><?= _lang('time') ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($logs)): ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4"><?= _lang('credits_empty') ?></td>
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
                                    <a href="data.php?action=credits&uid=<?= (int)$val['uid'] ?>"><?= htmlspecialchars($displayName, ENT_QUOTES, 'UTF-8') ?></a>
                                    <span class="small text-muted">(ID:<?= (int)$val['uid'] ?>)</span>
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
<div class="text-center small mb-3"><?= _lang('total') ?> <?= (int)$logCount ?></div>
<script>
    function onDatepickerClose(dateText, inst) {
        var $input = $(inst.input);
        if ($input.closest('#creditsFilterForm').length && dateText !== $input.data('prev-val')) {
            $input.data('prev-val', dateText);
            document.getElementById('creditsFilterForm').submit();
        }
    }
    $(function() {
        $("#menu_category_data").addClass('active');
        $("#menu_data").addClass('show');
        $("#menu_data_credits").addClass('active');
        $('#creditsFilterForm .datepicker').each(function() {
            $(this).data('prev-val', $(this).val());
        });
        setTimeout(hideActived, 3600);
    });
</script>
