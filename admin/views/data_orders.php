<?php defined('EMLOG_ROOT') || exit('access denied!'); ?>
<?= FlashMsg::renderDataAlerts(); ?>
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h4 mb-0 text-gray-800"><?= _lang('data_orders'); ?></h1>
</div>
<div class="row mb-3">
    <div class="col-6 col-md-3 mb-2">
        <div class="card shadow-sm h-100 py-2">
            <div class="card-body py-1 px-3">
                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1"><?= _lang('order_total_count') ?></div>
                <div class="h5 mb-0 font-weight-bold text-gray-800"><?= (int)$orderSummary['count'] ?></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3 mb-2">
        <div class="card shadow-sm h-100 py-2">
            <div class="card-body py-1 px-3">
                <div class="text-xs font-weight-bold text-success text-uppercase mb-1"><?= _lang('order_total_paid') ?></div>
                <div class="h5 mb-0 font-weight-bold text-gray-800"><?= number_format($orderSummary['pay_total'], 2) ?></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3 mb-2">
        <div class="card shadow-sm h-100 py-2">
            <div class="card-body py-1 px-3">
                <div class="text-xs font-weight-bold text-warning text-uppercase mb-1"><?= _lang('order_total_refund') ?></div>
                <div class="h5 mb-0 font-weight-bold text-gray-800"><?= number_format($orderSummary['refund_total'], 2) ?></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3 mb-2">
        <div class="card shadow-sm h-100 py-2">
            <div class="card-body py-1 px-3">
                <div class="text-xs font-weight-bold text-info text-uppercase mb-1"><?= _lang('order_net_income') ?></div>
                <div class="h5 mb-0 font-weight-bold text-gray-800"><?= number_format($orderSummary['net_income'], 2) ?></div>
            </div>
        </div>
    </div>
</div>
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <form action="data.php" method="get" id="orderFilterForm">
            <input type="hidden" name="action" value="orders">
            <div class="form-inline flex-wrap">
                <div class="em-date-range-group m-1" role="group" aria-label="Date range">
                    <button type="button" class="btn <?= $rangePreset === 'all' ? 'active' : '' ?>" data-range="all" data-target-form="orderFilterForm"><?= _lang('range_all') ?></button>
                    <button type="button" class="btn <?= $rangePreset === 'today' ? 'active' : '' ?>" data-range="today" data-target-form="orderFilterForm"><?= _lang('range_today') ?></button>
                    <button type="button" class="btn <?= $rangePreset === '7d' ? 'active' : '' ?>" data-range="7d" data-target-form="orderFilterForm"><?= _lang('range_7d') ?></button>
                    <button type="button" class="btn <?= $rangePreset === '30d' ? 'active' : '' ?>" data-range="30d" data-target-form="orderFilterForm"><?= _lang('range_30d') ?></button>
                </div>
                <input type="text" name="start_date" value="<?= htmlspecialchars($startDate, ENT_QUOTES, 'UTF-8') ?>" class="form-control form-control-sm datepicker m-1" style="width: 155px;" placeholder="<?= _lang('start_date') ?>" title="<?= _lang('start_date') ?>" autocomplete="off">
                <input type="text" name="end_date" value="<?= htmlspecialchars($endDate, ENT_QUOTES, 'UTF-8') ?>" class="form-control form-control-sm datepicker m-1" style="width: 155px;" placeholder="<?= _lang('end_date') ?>" title="<?= _lang('end_date') ?>" autocomplete="off">
                <select name="app_name" class="form-control form-control-sm m-1" onchange="this.form.submit();">
                    <option value=""><?= _lang('order_all_apps') ?></option>
                    <?php foreach ($filterOptions['apps'] as $appOption): ?>
                        <option value="<?= htmlspecialchars($appOption, ENT_QUOTES, 'UTF-8') ?>" <?= $appName === $appOption ? 'selected' : '' ?>><?= htmlspecialchars($appOption, ENT_QUOTES, 'UTF-8') ?></option>
                    <?php endforeach; ?>
                </select>
                <select name="status" class="form-control form-control-sm m-1" onchange="this.form.submit();">
                    <option value=""><?= _lang('order_all_status') ?></option>
                    <option value="unpaid" <?= $status === 'unpaid' ? 'selected' : '' ?>><?= _lang('order_status_unpaid') ?></option>
                    <option value="paid" <?= $status === 'paid' ? 'selected' : '' ?>><?= _lang('order_status_paid') ?></option>
                    <option value="partial_refund" <?= $status === 'partial_refund' ? 'selected' : '' ?>><?= _lang('order_status_partial_refund') ?></option>
                    <option value="refunded" <?= $status === 'refunded' ? 'selected' : '' ?>><?= _lang('order_status_refunded') ?></option>
                </select>
                <select name="pay_type" class="form-control form-control-sm m-1" onchange="this.form.submit();">
                    <option value=""><?= _lang('order_all_pay_types') ?></option>
                    <?php foreach ($filterOptions['pay_types'] as $payOption): ?>
                        <option value="<?= htmlspecialchars($payOption, ENT_QUOTES, 'UTF-8') ?>" <?= $payType === $payOption ? 'selected' : '' ?>><?= htmlspecialchars($payOption, ENT_QUOTES, 'UTF-8') ?></option>
                    <?php endforeach; ?>
                </select>
                <input type="number" min="1" step="1" name="uid" value="<?= $uid > 0 ? (int)$uid : '' ?>" class="form-control form-control-sm m-1" style="width: 110px;" placeholder="<?= _lang('uid_placeholder') ?>">
                <input type="text" name="order_id" value="<?= htmlspecialchars($orderId, ENT_QUOTES, 'UTF-8') ?>" class="form-control form-control-sm m-1" placeholder="<?= _lang('order_id_placeholder') ?>">
                <button class="btn btn-sm btn-success m-1" type="submit" title="<?= _lang('search') ?>">
                    <i class="icofont-search-2"></i>
                </button>
            </div>
        </form>
    </div>
    <div class="card-body">
        <form action="data.php?action=del_orders" method="post" name="form_orders" id="form_orders">
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover dataTable no-footer">
                    <thead>
                        <tr>
                            <th><input type="checkbox" id="checkAllItem" /></th>
                        <th><?= _lang('order_id') ?></th>
                        <th><?= _lang('order_out_trade_no') ?></th>
                        <th><?= _lang('order_app') ?></th>
                        <th><?= _lang('user') ?></th>
                        <th><?= _lang('order_sku_name') ?></th>
                        <th><?= _lang('order_sku_id') ?></th>
                        <th><?= _lang('order_price') ?></th>
                        <th><?= _lang('order_pay_price') ?></th>
                        <th><?= _lang('order_refund_amount') ?></th>
                        <th><?= _lang('status') ?></th>
                        <th><?= _lang('order_pay_type') ?></th>
                        <th><?= _lang('create_time') ?></th>
                    </tr>
                </thead>
                    <tbody class="checkboxContainer">
                        <?php if (empty($orders)): ?>
                            <tr>
                                <td colspan="13" class="text-center text-muted py-4"><?= _lang('order_empty') ?></td>
                            </tr>
                    <?php else: ?>
                        <?php foreach ($orders as $val): ?>
                            <?php
                            $displayName = '';
                            if (!empty($val['user_nickname'])) {
                                $displayName = $val['user_nickname'];
                            } elseif (!empty($val['user_username'])) {
                                $displayName = $val['user_username'];
                            } else {
                                $displayName = 'UID:' . $val['order_uid'];
                            }
                            $statusKey = isset($val['order_status']) ? $val['order_status'] : 'unpaid';
                            if ($statusKey === 'paid') {
                                $statusLabel = _lang('order_status_paid');
                                $statusBadge = 'badge-success';
                            } elseif ($statusKey === 'partial_refund') {
                                $statusLabel = _lang('order_status_partial_refund');
                                $statusBadge = 'badge-warning';
                            } elseif ($statusKey === 'refunded') {
                                $statusLabel = _lang('order_status_refunded');
                                $statusBadge = 'badge-secondary';
                            } else {
                                $statusLabel = _lang('order_status_unpaid');
                                $statusBadge = 'badge-light border';
                            }
                            ?>
                            <tr>
                                <td style="width: 19px;"><input type="checkbox" name="ids[]" value="<?= (int)$val['id'] ?>" class="ids" /></td>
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
                                    <a href="data.php?action=orders&uid=<?= (int)$val['order_uid'] ?>"><?= htmlspecialchars($displayName, ENT_QUOTES, 'UTF-8') ?></a>
                                    <span class="small text-muted">(ID:<?= (int)$val['order_uid'] ?>)</span>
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
                                <td><span class="badge <?= $statusBadge ?>"><?= $statusLabel ?></span></td>
                                <td><?= htmlspecialchars($val['pay_type'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td class="small"><?= htmlspecialchars($val['create_time'], ENT_QUOTES, 'UTF-8') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <input name="token" id="token" value="<?= LoginAuth::genToken() ?>" type="hidden" />
            <input name="return_query" value="<?= htmlspecialchars($returnQuery, ENT_QUOTES, 'UTF-8') ?>" type="hidden" />
            <?php if (!empty($orders)): ?>
                <div class="form-inline">
                    <button type="button" class="btn btn-outline-secondary btn-sm mr-2" id="selectAllBtn"><?= _lang('select_all') ?></button>
                    <div class="btn-group">
                        <button class="btn btn-success btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-expanded="false"><?= _lang('operation') ?></button>
                        <div class="dropdown-menu">
                            <a href="javascript:batchDelOrders();" class="dropdown-item text-danger"><?= _lang('delete') ?></a>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </form>
    </div>
</div>
<div class="page"><?= $pageurl ?></div>
<div class="text-center small mb-3"><?= _lang('total') ?> <?= (int)$orderCount ?></div>
<script>
    /**
     * 批量删除选中的订单记录
     *
     * @returns {void}
     */
    function batchDelOrders() {
        if (getChecked('ids') === false) {
            infoAlert('<?= _lang('select_operate_order') ?>');
            return;
        }
        delAlert2('', '<?= _lang('delete_order_confirm') ?>', function() {
            $("#form_orders").submit();
        });
    }

    function onDatepickerClose(dateText, inst) {
        var $input = $(inst.input);
        if ($input.closest('#orderFilterForm').length && dateText !== $input.data('prev-val')) {
            $input.data('prev-val', dateText);
            document.getElementById('orderFilterForm').submit();
        }
    }
    $(function() {
        $("#menu_category_data").addClass('active');
        $("#menu_data").addClass('show');
        $("#menu_data_orders").addClass('active');
        $('#orderFilterForm .datepicker').each(function() {
            $(this).data('prev-val', $(this).val());
        });
        $('[data-target-form="orderFilterForm"][data-range]').on('click', function() {
            var range = $(this).data('range');
            var $form = $('#orderFilterForm');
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
