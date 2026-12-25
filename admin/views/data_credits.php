<?php defined('EMLOG_ROOT') || exit('access denied!'); ?>
<?= FlashMsg::renderDataAlerts(); ?>
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h4 mb-0 text-gray-800"><?= _lang('data_credits'); ?></h1>
    <?php if ($uid > 0): ?>
        <a href="data.php?action=credits" class="btn btn-sm btn-outline-secondary shadow-sm mt-2 mt-sm-0"><?= _lang('credits_view_all_users') ?></a>
    <?php endif; ?>
</div>
<?php
$summaryNet = isset($creditsSummary['net']) ? (int)$creditsSummary['net'] : 0;
$summaryNetText = ($summaryNet > 0 ? '+' : '') . number_format($summaryNet);
$summaryAdded = isset($creditsSummary['added']) ? (int)$creditsSummary['added'] : 0;
$summaryConsumed = isset($creditsSummary['consumed']) ? (int)$creditsSummary['consumed'] : 0;
$summaryUsers = isset($creditsSummary['users']) ? (int)$creditsSummary['users'] : 0;
$summaryCount = isset($creditsSummary['count']) ? (int)$creditsSummary['count'] : 0;
?>
<div class="row mb-3">
    <div class="col-6 col-md-3 mb-2">
        <div class="card shadow-sm h-100 py-2">
            <div class="card-body py-1 px-3">
                <div class="text-xs font-weight-bold text-success text-uppercase mb-1"><?= _lang('credits_added') ?></div>
                <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $summaryAdded > 0 ? '+' . number_format($summaryAdded) : '0' ?></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3 mb-2">
        <div class="card shadow-sm h-100 py-2">
            <div class="card-body py-1 px-3">
                <div class="text-xs font-weight-bold text-danger text-uppercase mb-1"><?= _lang('credits_consumed') ?></div>
                <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $summaryConsumed > 0 ? '-' . number_format($summaryConsumed) : '0' ?></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3 mb-2">
        <div class="card shadow-sm h-100 py-2">
            <div class="card-body py-1 px-3">
                <div class="text-xs font-weight-bold text-info text-uppercase mb-1"><?= _lang('credits_net') ?></div>
                <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $summaryNetText ?></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3 mb-2">
        <div class="card shadow-sm h-100 py-2">
            <div class="card-body py-1 px-3">
                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1"><?= _lang('credits_users') ?></div>
                <div class="h5 mb-0 font-weight-bold text-gray-800">
                    <?= number_format($summaryUsers) ?>
                    <span class="small font-weight-normal text-muted ml-1"><?= sprintf(_lang('credits_count_sub'), number_format($summaryCount)) ?></span>
                </div>
            </div>
        </div>
    </div>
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
                <div class="em-date-range-group m-1" role="group" aria-label="Date range">
                    <button type="button" class="btn <?= $rangePreset === 'all' ? 'active' : '' ?>" data-range="all" data-target-form="creditsFilterForm"><?= _lang('range_all') ?></button>
                    <button type="button" class="btn <?= $rangePreset === 'today' ? 'active' : '' ?>" data-range="today" data-target-form="creditsFilterForm"><?= _lang('range_today') ?></button>
                    <button type="button" class="btn <?= $rangePreset === '7d' ? 'active' : '' ?>" data-range="7d" data-target-form="creditsFilterForm"><?= _lang('range_7d') ?></button>
                    <button type="button" class="btn <?= $rangePreset === '30d' ? 'active' : '' ?>" data-range="30d" data-target-form="creditsFilterForm"><?= _lang('range_30d') ?></button>
                </div>
                <input type="text" name="start_date" value="<?= htmlspecialchars($startDate, ENT_QUOTES, 'UTF-8') ?>" class="form-control form-control-sm datepicker m-1" style="width: 155px;" placeholder="<?= _lang('start_date') ?>" title="<?= _lang('start_date') ?>" autocomplete="off">
                <input type="text" name="end_date" value="<?= htmlspecialchars($endDate, ENT_QUOTES, 'UTF-8') ?>" class="form-control form-control-sm datepicker m-1" style="width: 155px;" placeholder="<?= _lang('end_date') ?>" title="<?= _lang('end_date') ?>" autocomplete="off">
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
                <input type="text" name="remark" value="<?= htmlspecialchars($remark, ENT_QUOTES, 'UTF-8') ?>" class="form-control form-control-sm m-1" placeholder="<?= _lang('credits_remark_placeholder') ?>">
                <input type="number" min="1" step="1" name="uid" value="<?= $uid > 0 ? (int)$uid : '' ?>" class="form-control form-control-sm m-1" style="width: 110px;" placeholder="<?= _lang('uid_placeholder') ?>">
                <button class="btn btn-sm btn-success m-1" type="submit" title="<?= _lang('search') ?>">
                    <i class="icofont-search-2"></i>
                </button>
            </div>
        </form>
    </div>
    <div class="card-body">
        <form action="data.php?action=del_credits" method="post" name="form_credits" id="form_credits">
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover dataTable no-footer">
                    <thead>
                        <tr>
                            <th><input type="checkbox" id="checkAllItem" /></th>
                        <th><?= _lang('user') ?></th>
                        <th><?= _lang('credits_action_type') ?></th>
                        <th><?= _lang('credits_change_amount') ?></th>
                        <th><?= _lang('credits_remark') ?></th>
                        <th><?= _lang('time') ?></th>
                    </tr>
                </thead>
                    <tbody class="checkboxContainer">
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
                                <td style="width: 19px;"><input type="checkbox" name="ids[]" value="<?= (int)$val['id'] ?>" class="ids" /></td>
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
            <input name="token" id="token" value="<?= LoginAuth::genToken() ?>" type="hidden" />
            <input name="return_query" value="<?= htmlspecialchars($returnQuery, ENT_QUOTES, 'UTF-8') ?>" type="hidden" />
            <?php if (!empty($logs)): ?>
                <div class="form-inline">
                    <button type="button" class="btn btn-outline-secondary btn-sm mr-2" id="selectAllBtn"><?= _lang('select_all') ?></button>
                    <div class="btn-group">
                        <button class="btn btn-success btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-expanded="false"><?= _lang('operation') ?></button>
                        <div class="dropdown-menu">
                            <a href="javascript:batchDelCredits();" class="dropdown-item text-danger"><?= _lang('delete') ?></a>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </form>
    </div>
</div>
<div class="page"><?= $pageurl ?></div>
<div class="text-center small mb-3"><?= _lang('total') ?> <?= (int)$logCount ?></div>
<script>
    /**
     * 批量删除选中的积分记录
     *
     * @returns {void}
     */
    function batchDelCredits() {
        if (getChecked('ids') === false) {
            infoAlert('<?= _lang('select_operate_credits') ?>');
            return;
        }
        delAlert2('', '<?= _lang('delete_credits_confirm') ?>', function() {
            $("#form_credits").submit();
        });
    }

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
        $('[data-target-form="creditsFilterForm"][data-range]').on('click', function() {
            var range = $(this).data('range');
            var $form = $('#creditsFilterForm');
            var start = '';
            var end = '';
            if (range !== 'all') {
                var now = new Date();
                var pad = function(n) { return n < 10 ? '0' + n : '' + n; };
                var fmt = function(d) { return d.getFullYear() + '-' + pad(d.getMonth() + 1) + '-' + pad(d.getDate()); };
                end = fmt(now);
                var s = new Date(now.getFullYear(), now.getMonth(), now.getDate());
                if (range === '7d') {
                    s.setDate(s.getDate() - 6);
                } else if (range === '30d') {
                    s.setDate(s.getDate() - 29);
                }
                start = fmt(s);
            }
            $form.find('input[name="start_date"]').val(start);
            $form.find('input[name="end_date"]').val(end);
            $form.submit();
        });
        setTimeout(hideActived, 3600);
    });
</script>
