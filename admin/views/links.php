<?php defined('EMLOG_ROOT') || exit('access denied!'); ?>
<?= FlashMsg::renderLinkAlerts(); ?>
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h4 mb-0 text-gray-800"><?= _lang('link'); ?></h1>
    <a href="#" class="btn btn-sm btn-success shadow-sm mt-4" data-toggle="modal" data-target="#linkModel"><i class="icofont-plus"></i> <?= _lang('add_link'); ?></a>
</div>
<form action="link.php?action=link_taxis" id="link_form" method="post">
    <input type="hidden" name="token" value="<?= LoginAuth::genToken() ?>" />
    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover" id="dataTable">
                    <thead>
                        <tr>
                            <th width="40"><input type="checkbox" id="checkAllItem" /></th>
                            <th><?= _lang('name'); ?></th>
                            <th><?= _lang('link'); ?></th>
                            <th><?= _lang('operation'); ?></th>
                        </tr>
                    </thead>
                    <tbody class="checkboxContainer">
                        <?php
                        if (empty($links)):
                            $emptyAction = '<a href="#" class="btn btn-sm btn-success" data-toggle="modal" data-target="#linkModel">' . _lang('add_link') . '</a>';
                            echo View::renderEmptyTableRow(4, _lang('no_link_yet'), _lang('no_link_desc'), $emptyAction);
                        else:
                            foreach ($links as $key => $value):
                                doAction('adm_link_display');
                        ?>
                            <tr>
                                <td>
                                    <input type="checkbox" name="link_ids[]" class="ids" value="<?= $value['id'] ?>" />
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <span class="drag-handle text-muted mr-2" style="cursor: move;" title="拖动排序"><i class="icofont-navigation-menu"></i></span>
                                        <div class="flex-shrink-0">
                                            <?php if ($value['icon']): ?>
                                                <img src="<?= $value['icon'] ?>" height="35" width="35" class="rounded" />
                                            <?php else: ?>
                                                <img src="<?= './views/images/null.png' ?>" height="35" width="35" class="rounded" />
                                            <?php endif; ?>
                                        </div>
                                        <div class="flex-grow-1 ms-3">
                                            <div class="align-items-center mb-3">
                                                <p class="mb-0 m-2">
                                                    <input name="link[]" value="<?= $value['id'] ?>" type="hidden" />
                                                    <a href="#" data-toggle="modal" data-target="#linkModel"
                                                        data-linkid="<?= $value['id'] ?>"
                                                        data-sitename="<?= $value['sitename'] ?>"
                                                        data-siteurl="<?= $value['siteurl'] ?>"
                                                        data-rss="<?= isset($value['rss']) ? $value['rss'] : '' ?>"
                                                        data-icon="<?= $value['icon'] ?>"
                                                        data-description="<?= $value['description'] ?>"><?= $value['sitename'] ?></a>
                                                    <?php if ($value['hide'] === 'y'): ?>
                                                        <span class="badge badge-warning"><?= _lang('hidden'); ?></span>
                                                    <?php endif ?>
                                                </p>
                                                <p class="mb-0 m-2 small"><?= $value['description'] ?></p>
                                            </div>
                                        </div>
                                    </div>

                                </td>
                                <td>
                                    <div><a href="<?= $value['siteurl'] ?>" target="_blank"><?= subString($value['siteurl'], 0, 39) ?></a></div>
                                    <?php if (!empty($value['rss'])): ?>
                                        <div class="mt-1"><a href="<?= $value['rss'] ?>" target="_blank" class="small text-muted" title="<?= $value['rss'] ?>"><span class="badge badge-light border text-secondary">RSS</span> <?= subString($value['rss'], 0, 35) ?></a></div>
                                    <?php endif ?>
                                </td>
                                <td>
                                    <?php if ($value['hide'] == 'n'): ?>
                                        <a href="link.php?action=hide&amp;linkid=<?= $value['id'] ?>&amp;token=<?= LoginAuth::genToken() ?>" class="badge badge-primary"><?= _lang('hide'); ?></a>
                                    <?php else: ?>
                                        <a href="link.php?action=show&amp;linkid=<?= $value['id'] ?>&amp;token=<?= LoginAuth::genToken() ?>" class="badge badge-warning"><?= _lang('show'); ?></a>
                                    <?php endif ?>
                                    <a href="javascript: em_confirm(<?= $value['id'] ?>, 'link', '<?= LoginAuth::genToken() ?>');" class="badge badge-danger"><?= _lang('delete'); ?></a>
                                </td>
                            </tr>
                        <?php
                            endforeach;
                        endif;
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php if (!empty($links)): ?>
        <div class="list_footer">
            <input type="submit" value="<?= _lang('save_sort'); ?>" class="btn btn-sm btn-success mr-2 shadow-sm" />
            <button type="button" class="btn btn-outline-secondary btn-sm mr-2" id="selectAllBtn"><?= _lang('select_all') ?></button>
            <a href="javascript: link_batch_delete();" class="btn btn-sm btn-outline-danger"><?= _lang('delete') ?></a>
        </div>
    <?php endif; ?>
</form>
<?php if (!empty($links)): ?>
    <div class="text-center small"><?= _lang('total') ?> <?= $link_count ?></div>
<?php endif; ?>

<!--编辑链接弹窗-->
<div class="modal fade" id="linkModel" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-0">
                <h5 class="modal-title" id="exampleModalLabel"><?= _lang('link'); ?></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form action="link.php?action=save" method="post" name="link" id="link">
                <div class="modal-body">
                    <div class="form-group">
                        <label for="sitename"><?= _lang('name'); ?> <span class="text-danger">*</span></label>
                        <input class="form-control" id="sitename" maxlength="255" name="sitename" required>
                    </div>
                    <div class="form-group">
                        <label for="siteurl"><?= _lang('address'); ?> <span class="text-danger">*</span></label>
                        <input class="form-control" id="siteurl" maxlength="255" name="siteurl" type="url" required>
                    </div>
                    <div class="form-group">
                        <label for="rss"><?= _lang('rss_url'); ?></label>
                        <input class="form-control" id="rss" maxlength="512" name="rss" type="url" placeholder="https://">
                    </div>
                    <div class="form-group">
                        <label for="icon"><?= _lang('icon_url'); ?></label>
                        <div class="input-group">
                            <input class="form-control" id="icon" name="icon" type="url" placeholder="https://">
                            <div class="input-group-append">
                                <button class="btn btn-outline-secondary" type="button" data-toggle="modal" data-target="#mediaModal" data-mode="link"><?= _lang('select') ?></button>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="description"><?= _lang('description'); ?></label>
                        <textarea name="description" id="description" maxlength="512" type="text" class="form-control"></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <input type="hidden" value="" name="linkid" id="linkid" />
                    <input name="token" id="token" value="<?= LoginAuth::genToken() ?>" type="hidden" />
                    <button type="button" class="btn btn-sm btn-light" data-dismiss="modal"><?= _lang('cancel'); ?></button>
                    <button type="submit" class="btn btn-sm btn-success"><?= _lang('save'); ?></button>
                    <span id="alias_msg_hook"></span>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include View::getAdmView('media_lib'); ?>

<script>
    function insert_link_icon(url) {
        $('#icon').val(url);
        $('#mediaModal').modal('hide');
    }

    $(function() {
        $("#menu_category_view").addClass('active');
        $("#menu_view").addClass('show');
        $("#menu_link").addClass('active');
        setTimeout(hideActived, 3600);

        // 编辑链接
        $('#linkModel').on('show.bs.modal', function(event) {
            var button = $(event.relatedTarget)
            var linkid = button.data('linkid')
            var sitename = button.data('sitename')
            var siteurl = button.data('siteurl')
            var rss = button.data('rss')
            var icon = button.data('icon')
            var description = button.data('description')
            var modal = $(this)
            modal.find('.modal-body #sitename').val(sitename || '')
            modal.find('.modal-body #siteurl').val(siteurl || '')
            modal.find('.modal-body #rss').val(rss || '')
            modal.find('.modal-body #icon').val(icon || '')
            modal.find('.modal-body #description').val(description || '')
            modal.find('.modal-footer #linkid').val(linkid || '')
        })

        // 提交表单
        $("#link_form").submit(function(event) {
            event.preventDefault();
            submitForm("#link_form");
        });

        // 修复多层模态窗口关闭导致的滚动失效问题
        $('#mediaModal').on('hidden.bs.modal', function() {
            if ($('#linkModel').hasClass('show')) {
                $('body').addClass('modal-open');
            }
        });

        // 初始化树形拖拽排序与折叠
        initTreeSortable({
            hasHierarchy: false
        });
    });

    /**
     * 批量删除友情链接
     */
    window.link_batch_delete = function() {
        if (getChecked('ids') === false) {
            infoAlert('<?= _lang('select_operate_link') ?>');
            return;
        }
        delAlert2('', '<?= _lang('delete_link_confirm') ?>', function() {
            var form = $("#link_form");
            form.attr("action", "link.php?action=del&token=<?= LoginAuth::genToken() ?>");
            form.off("submit");
            form.submit();
        });
    };
</script>