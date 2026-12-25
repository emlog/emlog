<?php defined('EMLOG_ROOT') || exit('access denied!'); ?>
<?= FlashMsg::renderUserAlerts(); ?>
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h4 mb-0 text-gray-800"><?= _lang('user') ?></h1>
    <div>
        <a href="data.php?action=credits" class="btn btn-sm btn-outline-secondary shadow-sm mt-4 mr-1"><?= _lang('credits') ?>记录</a>
        <a href="#" class="btn btn-sm btn-success shadow-sm mt-4" data-toggle="modal" data-target="#exampleModal"><i class="icofont-plus"></i> <?= _lang('add_user') ?></a>
    </div>
</div>
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <div class="row justify-content-between">
            <div class="form-inline">
                <div id="f_t_order" class="mx-1">
                    <select name="order" id="order" onChange="selectOrder(this);" class="form-control">
                        <option value="date" <?= (empty($order)) ? 'selected' : '' ?>><?= _lang('order_date') ?></option>
                        <option value="update" <?= ($order === 'update') ? 'selected' : '' ?>><?= _lang('order_update') ?></option>
                        <option value="admin" <?= ($order === 'admin') ? 'selected' : '' ?>><?= _lang('order_admin') ?></option>
                        <option value="forbid" <?= ($order === 'forbid') ? 'selected' : '' ?>><?= _lang('order_forbid') ?></option>
                    </select>
                </div>
            </div>
            <form action="user.php" method="get" class="mt-2 mt-md-0">
                <div class="input-group">
                    <div class="input-group-prepend">
                        <select name="field" class="custom-select bg-light text-secondary border-right-0" style="border-top-right-radius: 0; border-bottom-right-radius: 0; cursor: pointer; width: auto; min-width: 78px; padding-left: 0.65rem; padding-right: 1.85rem;">
                            <option value="email" <?= (empty($field) || $field === 'email') ? 'selected' : '' ?>><?= _lang('email') ?></option>
                            <option value="nickname" <?= ($field === 'nickname') ? 'selected' : '' ?>><?= _lang('nickname') ?></option>
                            <option value="username" <?= ($field === 'username') ? 'selected' : '' ?>><?= _lang('username') ?></option>
                        </select>
                    </div>
                    <input type="text" name="keyword" value="<?= htmlspecialchars($keyword) ?>" class="form-control" placeholder="<?= _lang('search_user_placeholder') ?>" aria-label="Search" style="max-width: 200px;">
                    <div class="input-group-append">
                        <button class="btn btn-success" type="submit">
                            <i class="icofont-search-2"></i>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <div class="card-body">
        <form action="user.php?action=operate_user" method="post" name="form_user" id="form_user">
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover dataTable no-footer" id="adm_comment_list">
                    <thead>
                        <tr>
                            <th><input type="checkbox" id="checkAllItem" /></th>
                            <th><?= _lang('avatar') ?></th>
                            <th><?= _lang('nickname') ?></th>
                            <th><?= _lang('email') ?>/<?= _lang('username') ?></th>
                            <th><?= _lang('login_ip') ?></th>
                            <th><?= _lang('active_time') ?></th>
                            <th><?= _lang('create_time') ?></th>
                            <th><?= _lang('operation') ?></th>
                        </tr>
                    </thead>
                    <tbody class="checkboxContainer">
                        <?php
                        foreach ($users as $key => $val):
                            $userInfo = User::getUserByUid($val['uid']);
                            $avatar = User::getAvatar(isset($userInfo['photo']) ? $userInfo['photo'] : '');
                            $forbid = $val['state'] == 1;
                            $isFounder = User::isFounder($val['role_raw'], $val['uid']);
                            $user_log_num = User::getLogNumOfUser($val['uid']);
                        ?>
                            <tr>
                                <td style="width: 19px;">
                                    <input type="checkbox" name="user_ids[]" value="<?= $val['uid'] ?>" class="ids" />
                                </td>
                                <td style="width: 25px;"><img src="<?= $avatar ?>" height="35" width="35" class="rounded-circle" /></td>
                                <td>
                                    <a href="user.php?action=edit&uid=<?= $val['uid'] ?>"><?= empty($val['name']) ? $val['login'] : $val['name'] ?></a>
                                    <span class="small"><?= $val['role'] ?></span>
                                    <?php if ($forbid): ?>
                                        <span class="badge badge-warning"><?= _lang('forbidden') ?></span>
                                    <?php endif ?>
                                    <br />
                                    <span class="small mr-2"> ID:<?= $val['uid'] ?></span>
                                    <span class="small mr-2"><?= _lang('article') ?>:<a href="article.php?uid=<?= $val['uid'] ?>"><?= $user_log_num ?></a></span>
                                    <span class="small"> <?= _lang('credits') ?>:<a href="data.php?action=credits&uid=<?= $val['uid'] ?>"><?= $val['credits'] ?></a></span>
                                </td>
                                <td>
                                    <div><?= $val['email'] ?></div>
                                    <?php if (!empty($val['login'])): ?>
                                        <div class="small text-muted"><?= $val['login'] ?></div>
                                    <?php endif ?>
                                </td>
                                <td><?= $val['ip'] ?></td>
                                <td><?= $val['update_time'] ?></td>
                                <td class="small"><?= $val['create_time'] ?></td>
                                <td>
                                    <?php if (UID != $val['uid'] && !$isFounder): ?>
                                        <a href="javascript: em_confirm(<?= $val['uid'] ?>, 'del_user', '<?= LoginAuth::genToken() ?>');" class="badge badge-danger"><?= _lang('delete') ?></a>
                                        <?php if ($forbid): ?>
                                            <a href="user.php?action=unforbid&uid=<?= $val['uid'] ?>&token=<?= LoginAuth::genToken() ?>" class="badge badge-success"><?= _lang('unforbid') ?></a>
                                        <?php else: ?>
                                            <a href="javascript: em_confirm(<?= $val['uid'] ?>, 'forbid_user', '<?= LoginAuth::genToken() ?>');" class="badge badge-warning"><?= _lang('forbid') ?></a>
                                        <?php endif ?>
                                    <?php endif ?>
                                </td>
                            </tr>
                        <?php endforeach ?>
                    </tbody>
                </table>
            </div>
            <input name="operate" id="operate" value="" type="hidden" />
        </form>
        <div class="form-inline">
            <button type="button" class="btn btn-outline-secondary btn-sm mr-2" id="selectAllBtn"><?= _lang('select_all') ?></button>
            <div class="btn-group">
                <button class="btn btn-success btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-expanded="false"><?= _lang('operation') ?></button>
                <div class="dropdown-menu">
                    <a href="javascript:useract('forbid');" class="dropdown-item text-warning"><?= _lang('forbid') ?></a>
                    <a href="javascript:useract('unforbid');" class="dropdown-item"><?= _lang('unforbid') ?></a>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="page"><?= $pageurl ?></div>
<div class="d-flex justify-content-center mb-4 small">
    <form action="user.php" method="get" class="form-inline d-flex flex-wrap justify-content-center align-items-center">
        <label for="perpage_num" class="mr-2"><?= _lang('total') ?> <?= $userCount ?>, <?= _lang('per_page') ?></label>
        <select name="perpage_num" id="perpage_num" class="form-control form-control-sm w-auto" onChange="this.form.submit();">
            <option value="10" <?= ($perPage == 10) ? 'selected' : '' ?>>10</option>
            <option value="20" <?= ($perPage == 20) ? 'selected' : '' ?>>20</option>
            <option value="50" <?= ($perPage == 50) ? 'selected' : '' ?>>50</option>
            <option value="100" <?= ($perPage == 100) ? 'selected' : '' ?>>100</option>
            <option value="500" <?= ($perPage == 500) ? 'selected' : '' ?>>500</option>
        </select>
    </form>
</div>

<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-0">
                <h5 class="modal-title" id="exampleModalLabel"><?= _lang('add_user') ?></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="user.php?action=new" method="post" autocomplete="off">
                <div class="modal-body">
                    <div class="form-group">
                        <label for="role"><?= _lang('user_group') ?></label>
                        <select name="role" id="role" class="form-control">
                            <option value="writer"><?= _lang('role_writer') ?></option>
                            <option value="editor"><?= _lang('role_editor') ?></option>
                            <option value="admin"><?= _lang('role_admin') ?></option>
                        </select>
                    </div>
                    <div class="alert alert-warning">
                        <?= _lang('user_group_intro_1') ?><br>
                        <?= _lang('user_group_intro_2') ?><br>
                        <?= _lang('user_group_intro_3') ?><br>
                    </div>
                    <div class="form-group">
                        <label for="email"><?= _lang('login_email') ?></label>
                        <input type="email" name="email" id="email" class="form-control" value="<?= $email ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="password"><?= _lang('password_min_6') ?></label>
                        <input class="form-control" id="password" minlength="6" name="password" autocomplete="new-password" type="password" required>
                    </div>
                    <div class="form-group">
                        <label for="password2"><?= _lang('password_repeat') ?></label>
                        <input class="form-control" id="password2" minlength="6" name="password2" type="password" required>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <input name="token" id="token" value="<?= LoginAuth::genToken() ?>" type="hidden" />
                    <button type="button" class="btn btn-sm btn-light" data-dismiss="modal"><?= _lang('cancel') ?></button>
                    <button type="submit" class="btn btn-sm btn-success"><?= _lang('save') ?></button>
                    <span id="alias_msg_hook"></span>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
    $(document).ready(function() {
        initPageScripts();
    });

    function initPageScripts() {
        setTimeout(hideActived, 3600);
        $("#menu_user").addClass('active');
        initCheckboxSelectAll('#checkAllItem', '.checkboxContainer');
        initShortcutBar();
    }

    function selectOrder(obj) {
        window.open("./user.php?order=" + obj.value, "_self");
    }

    function useract(act) {
        if (getChecked('ids') === false) {
            infoAlert('<?= _lang('select_user') ?>');
            return;
        }

        if (act === 'forbid') {
            delAlert2('', '<?= _lang('confirm_forbid_user') ?>', function() {
                    $("#operate").val("forbid");
                    $("#form_user").submit();
                },
                '<?= _lang('forbid') ?>')
            return;
        }

        if (act === 'unforbid') {
            delAlert2('', '<?= _lang('confirm_unforbid_user') ?>', function() {
                    $("#operate").val("unforbid");
                    $("#form_user").submit();
                },
                '<?= _lang('unforbid') ?>')
            return;
        }

        $("#operate").val(act);
        $("#form_user").submit();
    }
</script>
