<?php
defined('EMLOG_ROOT') || exit('access denied!');
$isdraft = $draft ? '&draft=1' : '';

$selectedSortName = _lang('view_by_sort');
if ($sid == -1) {
    $selectedSortName = _lang('uncategorized');
} elseif (!empty($sid) && isset($sorts[$sid])) {
    $selectedSortName = $sorts[$sid]['sortname'];
}
?>
<?= FlashMsg::renderArticleAlerts(); ?>
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <?php if (User::haveEditPermission()): ?>
        <h1 class="h4 mb-0 text-gray-800"><?= $draft ? _lang('draft_box') : _lang('article') ?></h1>
        <a href="./article.php?action=write" class="btn btn-sm btn-success shadow-sm mt-4"><i class="icofont-pencil-alt-5"></i> <?= _lang('write_new_article') ?></a>
    <?php else: ?>
        <h1 class="h4 mb-0 text-gray-800"><?= $draft ? _lang('draft') : Option::get("posts_name") ?></h1>
        <div>
            <?php if (!$draft) : ?>
                <a href="article.php?draft=1" class="btn btn-sm btn-primary shadow-sm mt-4"><?= _lang('draft_box') ?></a>
            <?php else: ?>
                <a href="article.php" class="btn btn-sm btn-primary shadow-sm mt-4"><?= Option::get("posts_name") ?></a>
            <?php endif; ?>
            <a href="./article.php?action=write" class="btn btn-sm btn-success shadow-sm mt-4"><i class="icofont-plus"></i> <?= _lang('post_new') ?><?= Option::get("posts_name") ?></a>
        </div>
    <?php endif; ?>
</div>
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <div class="row justify-content-between">
            <div class="form-inline">
                <div id="f_t_sort" class="mx-1">
                    <select name="bysort" id="bysort" onChange="selectSort(this);" class="d-none">
                        <option value="" <?= empty($sid) ? 'selected="selected"' : '' ?>><?= _lang('view_by_sort') ?></option>
                        <?php
                        foreach ($sorts as $key => $value):
                            if ($value['pid'] != 0) {
                                continue;
                            }
                            $flg = $value['sid'] == $sid ? 'selected="selected"' : '';
                        ?>
                            <option value="<?= $value['sid'] ?>" <?= $flg ?>><?= $value['sortname'] ?></option>
                            <?php
                            $children = $value['children'];
                            foreach ($children as $cid):
                                $child = $sorts[$cid];
                                $flg = $child['sid'] == $sid ? 'selected="selected"' : '';
                            ?>
                                <option value="<?= $child['sid'] ?>" <?= $flg ?>>&nbsp; &nbsp; &nbsp; <?= $child['sortname'] ?></option>
                        <?php
                            endforeach;
                        endforeach;
                        ?>
                        <option value="-1" <?= $sid == -1 ? 'selected="selected"' : '' ?>><?= _lang('uncategorized') ?></option>
                    </select>
                    <div class="dropdown sort-searchable-dropdown d-inline-block position-relative" id="filter_sort_search_dropdown" data-select="#bysort" data-default-text="<?= htmlspecialchars(_lang('view_by_sort'), ENT_QUOTES, 'UTF-8') ?>">
                        <button class="form-control text-left d-flex justify-content-between align-items-center bg-white" type="button" id="filterSortDropdownBtn" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="cursor: pointer; width: auto; min-width: 130px;">
                            <span class="text-truncate sort-selected-text mr-2" style="pointer-events: none; max-width: 140px;"><?= htmlspecialchars($selectedSortName, ENT_QUOTES, 'UTF-8') ?></span>
                            <i class="icofont-rounded-down text-muted" style="pointer-events: none;"></i>
                        </button>
                        <div class="dropdown-menu p-2 shadow-sm" aria-labelledby="filterSortDropdownBtn" style="min-width: 180px;">
                            <?php if (count($sorts) > 10): ?>
                                <input type="text" class="form-control form-control-sm mb-2 sort-search-input" placeholder="<?= _lang('search') ?>" autocomplete="off">
                            <?php endif; ?>
                            <div class="sort-dropdown-list">
                                <a href="javascript:;" class="dropdown-item sort-item py-1 px-2 text-truncate rounded <?= empty($sid) ? 'active' : '' ?>" data-value="" data-name="<?= htmlspecialchars(_lang('view_by_sort'), ENT_QUOTES, 'UTF-8') ?>">
                                    <?= _lang('view_by_sort') ?>
                                </a>
                                <?php
                                foreach ($sorts as $key => $value):
                                    if ($value['pid'] != 0) {
                                        continue;
                                    }
                                    $isSelected = $value['sid'] == $sid;
                                ?>
                                    <a href="javascript:;" class="dropdown-item sort-item py-1 px-2 text-truncate rounded <?= $isSelected ? 'active' : '' ?>" data-value="<?= $value['sid'] ?>" data-name="<?= htmlspecialchars($value['sortname'], ENT_QUOTES, 'UTF-8') ?>" title="<?= htmlspecialchars($value['sortname'], ENT_QUOTES, 'UTF-8') ?>">
                                        <?= $value['sortname'] ?>
                                    </a>
                                    <?php
                                    $children = $value['children'];
                                    foreach ($children as $cid):
                                        $child = $sorts[$cid];
                                        $isChildSelected = $child['sid'] == $sid;
                                    ?>
                                        <a href="javascript:;" class="dropdown-item sort-item py-1 px-2 text-truncate rounded pl-4 <?= $isChildSelected ? 'active' : '' ?>" data-value="<?= $child['sid'] ?>" data-name="<?= htmlspecialchars($child['sortname'], ENT_QUOTES, 'UTF-8') ?>" data-pname="<?= htmlspecialchars($value['sortname'], ENT_QUOTES, 'UTF-8') ?>" title="<?= htmlspecialchars($child['sortname'], ENT_QUOTES, 'UTF-8') ?>">
                                            <span class="text-muted mr-1" style="pointer-events: none;">└</span><?= $child['sortname'] ?>
                                        </a>
                                <?php
                                    endforeach;
                                endforeach;
                                ?>
                                <a href="javascript:;" class="dropdown-item sort-item py-1 px-2 text-truncate rounded <?= $sid == -1 ? 'active' : '' ?>" data-value="-1" data-name="<?= htmlspecialchars(_lang('uncategorized'), ENT_QUOTES, 'UTF-8') ?>">
                                    <?= _lang('uncategorized') ?>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <div id="f_t_order" class="mx-1">
                    <select name="order" id="order" onChange="selectOrder(this);" class="form-control">
                        <option value="date" <?= (empty($order)) ? 'selected' : '' ?>><?= _lang('latest_post') ?></option>
                        <option value="top" <?= ($order === 'top') ? 'selected' : '' ?>><?= _lang('top_priority') ?></option>
                        <option value="uncheck" <?= ($order === 'uncheck') ? 'selected' : '' ?>><?= _lang('pending_priority') ?></option>
                        <option value="comm" <?= ($order === 'comm') ? 'selected' : '' ?>><?= _lang('comment_most') ?></option>
                        <option value="view" <?= ($order === 'view') ? 'selected' : '' ?>><?= _lang('view_most') ?></option>
                        <option value="like" <?= ($order === 'like') ? 'selected' : '' ?>><?= _lang('like_most') ?></option>
                        <option value="dislike" <?= ($order === 'dislike') ? 'selected' : '' ?>><?= _lang('dislike_most') ?></option>
                        <option value="collect" <?= ($order === 'collect') ? 'selected' : '' ?>><?= _lang('collect_most') ?></option>
                    </select>
                </div>
            </div>
            <form action="article.php" method="get" class="mt-2 mt-md-0">
                <input type="hidden" name="draft" value="<?= $draft ?>">
                <div class="input-group">
                    <div class="input-group-prepend">
                        <select name="field" class="custom-select bg-light text-secondary border-right-0" style="border-top-right-radius: 0; border-bottom-right-radius: 0; cursor: pointer; width: auto; min-width: 78px; padding-left: 0.65rem; padding-right: 1.85rem;">
                            <option value="title" <?= (empty($field) || $field === 'title') ? 'selected' : '' ?>><?= _lang('title') ?></option>
                            <option value="content" <?= ($field === 'content') ? 'selected' : '' ?>><?= _lang('post_content') ?></option>
                            <option value="all" <?= ($field === 'all') ? 'selected' : '' ?>><?= _lang('all') ?></option>
                        </select>
                    </div>
                    <input type="text" name="keyword" value="<?= htmlspecialchars($keyword) ?>" class="form-control" placeholder="<?= _lang('search_article') ?>" aria-label="Search" style="max-width: 200px;">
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
        <form action="article.php?action=operate_log" method="post" name="form_log" id="form_log">
            <input type="hidden" name="draft" value="<?= $draft ?>">
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover dataTable no-footer">
                    <thead>
                        <tr>
                            <th><input type="checkbox" id="checkAllItem" /></th>
                            <th style="min-width: 240px;"><?= _lang('title') ?></th>
                            <th><?= _lang('comment') ?></th>
                            <th><?= _lang('views') ?></th>
                            <th><?= _lang('like_dislike_collect') ?></th>
                            <th><?= _lang('author') ?></th>
                            <th><?= _lang('category') ?></th>
                            <th><?= _lang('time') ?></th>
                            <th><?= _lang('operation') ?></th>
                        </tr>
                    </thead>
                    <tbody class="checkboxContainer">
                        <?php
                        if (empty($logs)):
                            if (!empty($keyword)):
                                $emptyTitle = _lang('search_no_result');
                                $emptyDesc = '';
                                $emptyAction = '';
                            else:
                                $emptyTitle = $draft ? _lang('no_draft_yet') : _lang('no_article_yet');
                                $emptyDesc = $draft ? _lang('no_draft_desc') : _lang('no_article_desc');
                                $emptyAction = '<a href="article.php?action=write" class="btn btn-sm btn-success">' . ($draft ? _lang('write_new_article') : _lang('write_article')) . '</a>';
                            endif;
                            echo View::renderEmptyTableRow(9, $emptyTitle, $emptyDesc, $emptyAction);
                        else:
                            $multiCheckBtn = false; // 是否显示批量审核驳回按钮
                            foreach ($logs as $key => $value):
                                $sortName = isset($sorts[$value['sortid']]['sortname']) ? $sorts[$value['sortid']]['sortname'] : _lang('unknown_sort');
                                $sortName = $value['sortid'] == -1 ? _lang('uncategorized') : $sortName;
                                $authorInfo = User::getUserByUid($value['author']);
                                $author = !empty($authorInfo['nickname']) ? $authorInfo['nickname'] : _lang('unknown_author');
                                $author_role = isset($authorInfo['role']) ? $authorInfo['role'] : '';
                                $logTags = [];
                                if ($value['tags']) {
                                    $logTags = $Tag_Model->getNamesFromIdStr($value['tags']);
                                }
                        ?>
                            <tr>
                                <td style="width: 20px;"><input type="checkbox" name="blog[]" value="<?= $value['gid'] ?>" class="ids" /></td>
                                <td style="min-width: 240px;">
                                    <a href="article.php?action=edit&gid=<?= $value['gid'] ?>"><?= $value['title'] ?></a>
                                    <a href="<?= Url::log($value['gid']) ?>" target="_blank" class="text-muted ml-2"><i class="icofont-external-link"></i></a>
                                    <?php if ($value['top'] == 'y'): ?><span class="badge small badge-success"><?= _lang('home_top') ?></span><?php endif ?>
                                    <?php if ($value['sortop'] == 'y'): ?><span class="badge small badge-info"><?= _lang('sort_top') ?></span><?php endif ?>
                                    <?php if (!$draft && $value['timestamp'] > time()): ?><span class="badge small badge-warning"><?= _lang('scheduled_post') ?></span><?php endif ?>
                                    <?php if ($value['password']): ?><span class="small" title="<?= _lang('has_password') ?>">🔒</span><?php endif ?>
                                    <?php if ($value['cover']): ?><span class="small" title="<?= _lang('has_cover') ?>">🎨</span><?php endif ?>
                                    <?php if ($value['link']): ?><span class="small" title="<?= _lang('has_link') ?>">🔗</span><?php endif ?>
                                    <?php if (!$draft && $value['checked'] == 'n'): ?>
                                        <span class="badge small badge-secondary"><?= _lang('pending_audit') ?></span>
                                        <?= $value['feedback'] ? '<br><small class="text-secondary">' . _lang('audit_feedback') . $value['feedback'] . '</small>' : '' ?>
                                    <?php endif ?>
                                    <br>
                                    <span class="small"> ID:<?= $value['gid'] ?></span>
                                    <?php if ($value['alias']): ?> <span class="small">(<?= $value['alias'] ?>)</span><?php endif ?>
                                    <?php foreach ($logTags as $tid => $t): ?>
                                        <a href="./article.php?tagid=<?= $tid . $isdraft ?>" class='em-badge small em-badge-tag'><?= htmlspecialchars($t) ?></a>
                                    <?php endforeach; ?>
                                </td>
                                <td><a href="comment.php?gid=<?= $value['gid'] ?>" class="badge badge-primary mx-1 px-2"><?= $value['comnum'] ?></a></td>
                                <td><a href="<?= Url::log($value['gid']) ?>" class="badge badge-success  mx-1 px-2" target="_blank"><?= $value['views'] ?></a></td>
                                <td>
                                    <span class="badge badge-info mx-1 px-2" title="<?= _lang('like_dislike_collect') ?>"><?= $value['like_count'] ?> / <?= $value['dislike_count'] ?> / <?= isset($value['collect_count']) ? $value['collect_count'] : 0 ?></span>
                                </td>
                                <td class="small"><a href="article.php?uid=<?= $value['author'] . $isdraft ?>"><?= $author ?></a></td>
                                <td><a href="article.php?sid=<?= $value['sortid'] . $isdraft ?>" class="badge badge-light-gray"><?= $sortName ?></a></td>
                                <td class="small"><?= $value['date'] ?></td>
                                <td>
                                    <?php if ($draft): ?>
                                        <a href="article.php?action=pub&gid=<?= $value['gid'] ?>" class="badge badge-success"><?= _lang('publish') ?></a>
                                        <a href="javascript: em_confirm(<?= $value['gid'] ?>, 'draft', '<?= LoginAuth::genToken() ?>');" class="badge badge-danger"><?= _lang('delete') ?></a>
                                    <?php else: ?>
                                        <a class="badge badge-primary" href="#" data-tag="<?= implode(',', $logTags) ?>" data-gid="<?= $value['gid'] ?>" data-toggle="modal" data-target="#tagModel"><?= _lang('tag') ?></a>
                                        <a href="javascript: em_confirm(<?= $value['gid'] ?>, 'article', '<?= LoginAuth::genToken() ?>');" class="badge badge-danger"><?= _lang('delete') ?></a>
                                    <?php endif ?>
                                    <?php if (!$draft && User::haveEditPermission() && $value['checked'] == 'n'): ?>
                                        <a class="badge badge-success"
                                            href="article.php?action=operate_log&operate=check&gid=<?= $value['gid'] ?>&token=<?= LoginAuth::genToken() ?>"><?= _lang('audit') ?></a>
                                    <?php endif ?>
                                    <?php
                                    if (!$draft && User::haveEditPermission() && $author_role == User::ROLE_WRITER):
                                        $multiCheckBtn = true;
                                    ?>
                                        <a class="badge badge-warning" href="#" data-gid="<?= $value['gid'] ?>" data-toggle="modal" data-target="#uncheckModel"><?= _lang('reject') ?></a>
                                    <?php endif ?>
                                </td>
                            </tr>
                        <?php
                            endforeach;
                        endif;
                        ?>
                    </tbody>
                </table>
            </div>
            <input name="token" id="token" value="<?= LoginAuth::genToken() ?>" type="hidden" />
            <input name="operate" id="operate" value="" type="hidden" />
            <input name="author" id="author" value="" type="hidden" />
            <?php if (!empty($logs)): ?>
                <div class="form-inline">
                    <button type="button" class="btn btn-outline-secondary btn-sm mr-2" id="selectAllBtn"><?= _lang('select_all') ?></button>
                    <div class="btn-group">
                        <button class="btn btn-success btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-expanded="false"><?= _lang('operation') ?></button>
                        <div class="dropdown-menu">
                            <?php if ($multiCheckBtn): ?>
                                <a href="javascript:logact('check');" class="dropdown-item"><?= _lang('audit') ?></a>
                                <a href="javascript:logact('uncheck');" class="dropdown-item"><?= _lang('reject') ?></a>
                                <hr>
                            <?php endif ?>
                            <?php if ($draft): ?>
                                <a href="javascript:logact('pub');" class="dropdown-item"><?= _lang('publish') ?></a>
                                <a href="javascript:logact('del_draft');" class="dropdown-item text-danger"><?= _lang('delete') ?></a>
                            <?php else: ?>
                                <?php if (User::haveEditPermission()): ?>
                                    <a href="javascript:logact('top');" class="dropdown-item"><?= _lang('home_top') ?></a>
                                    <a href="javascript:logact('sortop');" class="dropdown-item"><?= _lang('sort_top') ?></a>
                                    <a href="javascript:logact('notop');" class="dropdown-item"><?= _lang('cancel_top') ?></a>
                                    <hr>
                                    <a href="javascript:changeAuthorAlert();" class="dropdown-item"><?= _lang('change_author') ?></a>
                                    <hr>
                                <?php endif ?>
                                <a href="javascript:logact('hide');" class="dropdown-item"><?= _lang('put_to_draft') ?></a>
                                <a href="javascript:logact('del');" class="dropdown-item text-danger"><?= _lang('delete') ?></a>
                            <?php endif ?>
                        </div>
                    </div>
                    <select name="sort" id="sort" onChange="changeSort(this);" class="d-none">
                        <option value="" selected="selected"><?= _lang('move_to_sort') ?></option>
                        <?php
                        foreach ($sorts as $key => $value):
                            if ($value['pid'] != 0) {
                                continue;
                            }
                        ?>
                            <option value="<?= $value['sid'] ?>"><?= $value['sortname'] ?></option>
                            <?php
                            $children = $value['children'];
                            foreach ($children as $key):
                                $value = $sorts[$key];
                            ?>
                                <option value="<?= $value['sid'] ?>">&nbsp; &nbsp;
                                    &nbsp; <?= $value['sortname'] ?></option>
                        <?php
                            endforeach;
                        endforeach;
                        ?>
                        <option value="-1"><?= _lang('uncategorized') ?></option>
                    </select>
                    <div class="dropdown sort-searchable-dropdown d-inline-block position-relative m-1" id="batch_sort_search_dropdown" data-default-text="<?= htmlspecialchars(_lang('move_to_sort'), ENT_QUOTES, 'UTF-8') ?>">
                        <button class="form-control form-control-sm text-left d-flex justify-content-between align-items-center bg-white" type="button" id="batchSortDropdownBtn" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="cursor: pointer; width: auto; min-width: 110px;">
                            <span class="text-truncate sort-selected-text mr-2" style="pointer-events: none; max-width: 140px;"><?= _lang('move_to_sort') ?></span>
                            <i class="icofont-rounded-down text-muted" style="pointer-events: none;"></i>
                        </button>
                        <div class="dropdown-menu p-2 shadow-sm" aria-labelledby="batchSortDropdownBtn" style="min-width: 180px;">
                            <?php if (count($sorts) > 10): ?>
                                <input type="text" class="form-control form-control-sm mb-2 sort-search-input" placeholder="<?= _lang('search') ?>" autocomplete="off">
                            <?php endif; ?>
                            <div class="sort-dropdown-list">
                                <?php
                                foreach ($sorts as $key => $value):
                                    if ($value['pid'] != 0) {
                                        continue;
                                    }
                                ?>
                                    <a href="javascript:;" class="dropdown-item sort-item py-1 px-2 text-truncate rounded" data-value="<?= $value['sid'] ?>" data-name="<?= htmlspecialchars($value['sortname'], ENT_QUOTES, 'UTF-8') ?>" title="<?= htmlspecialchars($value['sortname'], ENT_QUOTES, 'UTF-8') ?>">
                                        <?= $value['sortname'] ?>
                                    </a>
                                    <?php
                                    $children = $value['children'];
                                    foreach ($children as $cid):
                                        $child = $sorts[$cid];
                                    ?>
                                        <a href="javascript:;" class="dropdown-item sort-item py-1 px-2 text-truncate rounded pl-4" data-value="<?= $child['sid'] ?>" data-name="<?= htmlspecialchars($child['sortname'], ENT_QUOTES, 'UTF-8') ?>" data-pname="<?= htmlspecialchars($value['sortname'], ENT_QUOTES, 'UTF-8') ?>" title="<?= htmlspecialchars($child['sortname'], ENT_QUOTES, 'UTF-8') ?>">
                                            <span class="text-muted mr-1" style="pointer-events: none;">└</span><?= $child['sortname'] ?>
                                        </a>
                                <?php
                                    endforeach;
                                endforeach;
                                ?>
                                <a href="javascript:;" class="dropdown-item sort-item py-1 px-2 text-truncate rounded" data-value="-1" data-name="<?= htmlspecialchars(_lang('uncategorized'), ENT_QUOTES, 'UTF-8') ?>">
                                    <?= _lang('uncategorized') ?>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </form>
    </div>
</div>
<?php if (!empty($logs)): ?>
    <div class="page"><?= $pageurl ?> </div>
    <div class="d-flex justify-content-center mb-4 small">
        <div class="form-inline d-flex flex-wrap justify-content-center align-items-center">
            <label for="perpage_num" class="mr-2"><?= _lang('total') ?> <?= $logNum ?>, <?= _lang('per_page') ?></label>
            <select name="perpage_num" id="perpage_num" class="form-control form-control-sm w-auto" onChange="changePerPage(this);">
                <option value="10" <?= ($perPage == 10) ? 'selected' : '' ?>>10</option>
                <option value="20" <?= ($perPage == 20) ? 'selected' : '' ?>>20</option>
                <option value="50" <?= ($perPage == 50) ? 'selected' : '' ?>>50</option>
                <option value="100" <?= ($perPage == 100) ? 'selected' : '' ?>>100</option>
                <option value="500" <?= ($perPage == 500) ? 'selected' : '' ?>>500</option>
            </select>
        </div>
        <script>
            function changePerPage(select) {
                const params = new URLSearchParams(window.location.search);
                params.set('perpage_num', select.value);
                params.set('page', '1');
                window.location.search = params.toString();
            }
        </script>
    </div>
<?php endif; ?>
<!--驳回文章-->
<div class="modal fade" id="uncheckModel" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-0">
                <h5 class="modal-title" id="exampleModalLabel"><?= _lang('reject_article') ?></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="article.php?action=operate_log&operate=uncheck&token=<?= LoginAuth::genToken() ?>" method="post">
                <div class="modal-body">
                    <div class="form-group">
                        <textarea name="feedback" type="text" maxlength="512" class="form-control" placeholder="<?= _lang('reject_reason') ?>"></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <input type="hidden" value="" name="gid" id="gid" />
                    <button type="button" class="btn btn-sm btn-light" data-dismiss="modal"><?= _lang('cancel') ?></button>
                    <button type="submit" class="btn btn-sm btn-warning"><?= _lang('reject') ?></button>
                </div>
            </form>
        </div>
    </div>
</div>
<!--打标签-->
<div class="modal fade" id="tagModel" tabindex="-1" role="dialog" aria-labelledby="tagModelLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-0">
                <h5 class="modal-title" id="tagModelLabel"><?= _lang('tag') ?></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="article.php?action=tag" method="post">
                <div class="modal-body">
                    <div class="form-group">
                        <input name="tag" id="tag" class="form-control" value="" />
                        <input type="hidden" value="" name="gid" id="gid" />
                        <small class="text-muted"><?= _lang('tag_tip') ?></small>
                    </div>
                    <?php if ($tags): ?>
                        <div id="tags" class="mb-2">
                            <?php
                            foreach ($tags as $val) {
                                echo " <a class=\"em-badge small em-badge-tag\" href=\"javascript: insertTag('{$val['tagname']}','tag');\">{$val['tagname']}</a> ";
                            }
                            ?>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-sm btn-light" data-dismiss="modal"><?= _lang('cancel') ?></button>
                    <button type="submit" class="btn btn-sm btn-success"><?= _lang('save') ?></button>
                </div>
            </form>
        </div>
    </div>
</div>
<!--更改作者-->
<div class="modal" id="changeAuthorModel" tabindex="-1" role="dialog" aria-labelledby="changeAuthorModelLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-0">
                <h5 class="modal-title" id="changeAuthorModelLabel"><?= _lang('change_author') ?></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <input type="text" id="authorSearchInput" class="form-control" autocomplete="off" placeholder="输入昵称、邮箱、ID或拼音首字母缩写" style="transition: none !important;">
                    <div id="authorSearchResults" class="list-group mt-2" style="max-height: 220px; overflow-y: auto; display: none; border: 1px solid #dee2e6; border-radius: 4px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); z-index: 1050; position: relative;">
                    </div>
                </div>
                <div class="form-group mb-0">
                    <input type="hidden" id="selectedAuthorId" value="">
                </div>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-sm btn-light" data-dismiss="modal"><?= _lang('cancel') ?></button>
                <button type="button" class="btn btn-sm btn-success" id="confirmChangeAuthorBtn" disabled><?= _lang('save') ?></button>
            </div>
        </div>
    </div>
</div>
<script>
    /**
     * 覆盖全局的更改作者提示函数，用于弹出更改作者模态框
     * 
     * @returns {void}
     */
    window.changeAuthorAlert = function() {
        if (getChecked('ids') === false) {
            infoAlert('<?= _lang('select_operate_article') ?>');
            return;
        }
        $('#authorSearchInput').val('').removeClass('is-valid');
        $('#authorSearchResults').empty().hide();
        $('#selectedAuthorId').val('');
        $('#confirmChangeAuthorBtn').prop('disabled', true);
        $('#changeAuthorModel').modal('show');
    };

    function logact(act) {
        if (getChecked('ids') === false) {
            infoAlert('<?= _lang('select_operate_article') ?>');
            return;
        }

        if (act === 'del') {
            layer.confirm('<?= _lang('delete_confirm_content') ?>', {
                title: '<?= _lang('delete_confirm_title') ?>',
                icon: 0,
                btn: ['<?= _lang('put_to_draft') ?>', '<span class="text-danger"><?= _lang('completely_delete') ?></span>', '<?= _lang('cancel') ?>']
            }, function(index) {
                $("#operate").val("hide");
                $("#form_log").submit();
                layer.close(index);
            }, function(index) {
                localStorage.setItem('alert_action_success', '<?= _lang('delete') ?>');
                $("#operate").val(act);
                $("#form_log").submit();
                layer.close(index);
            });
            return;
        }

        if (act === 'del_draft') {
            delAlert2('', '<?= _lang('delete_draft_confirm') ?>', function() {
                localStorage.setItem('alert_action_success', '<?= _lang('delete') ?>');
                $("#operate").val("del");
                $("#form_log").submit();
            })
            return;
        }

        $("#operate").val(act);
        $("#form_log").submit();
    }

    function changeSort(obj) {
        if (getChecked('ids') === false) {
            infoAlert('<?= _lang('select_operate_article') ?>');
            $('#sort').val('');
            $('#batch_sort_search_dropdown .sort-selected-text').text('<?= _lang('move_to_sort') ?>');
            $('#batch_sort_search_dropdown .sort-item').removeClass('active is-highlight');
            return;
        }
        if ($('#sort').val() === '') return;
        $("#operate").val('move');
        $("#form_log").submit();
    }

    function changeAuthor(obj) {
        if (getChecked('ids') === false) {
            infoAlert('<?= _lang('select_operate_article') ?>');
            return;
        }
        if ($('#author').val() === '') return;
        $("#operate").val('change_author');
        $("#form_log").submit();
    }

    /**
     * 按分类筛选文章
     * 
     * @param {HTMLElement|Object} obj 触发选择的原生控件或事件源
     * @returns {void}
     */
    function selectSort(obj) {
        var sid = obj.value;
        var url = (sid !== '' && typeof sid !== 'undefined') ? "./article.php?sid=" + sid + "<?= $isdraft ?>" : "./article.php<?= $draft ? '?draft=1' : '' ?>";
        window.open(url, "_self");
    }

    function selectOrder(obj) {
        window.open("./article.php?order=" + obj.value + "<?= $isdraft ?>", "_self");
    }

    $(function() {
        $("#menu_category_content").addClass('active');
        $("#menu_content").addClass('show');
        $("#menu_<?= $draft ? 'draft' : 'log' ?>").addClass('active');
        setTimeout(hideActived, 3600);

        $('#uncheckModel').on('show.bs.modal', function(event) {
            var button = $(event.relatedTarget)
            var gid = button.data('gid')
            var modal = $(this)
            modal.find('.modal-footer #gid').val(gid)
        })

        $('#tagModel').on('show.bs.modal', function(event) {
            var button = $(event.relatedTarget)
            var tag = button.data('tag')
            var gid = button.data('gid')
            var modal = $(this)
            modal.find('.modal-body #tag').val(tag)
            modal.find('.modal-body #gid').val(gid)
        })

        /**
         * 监听更改作者模态框完全展示后的事件，自动让输入框获得焦点
         * 
         * @returns {void}
         */
        $('#changeAuthorModel').on('shown.bs.modal', function() {
            $('#authorSearchInput').focus();
        });

        // 搜索作者防抖
        var searchTimer = null;

        /**
         * 监听作者搜索输入框的输入事件，并执行防抖异步搜索
         * 
         * @returns {void}
         */
        $('#authorSearchInput').on('input', function() {
            $(this).removeClass('is-valid');
            var term = $.trim($(this).val());
            clearTimeout(searchTimer);

            if (term === '') {
                $('#authorSearchResults').empty().hide();
                return;
            }

            searchTimer = setTimeout(function() {
                $.ajax({
                    url: 'article.php?action=search_author',
                    type: 'GET',
                    data: {
                        term: term
                    },
                    dataType: 'json',
                    success: function(res) {
                        var $results = $('#authorSearchResults');
                        $results.empty();
                        if (res && res.code === 200 && res.data && res.data.length > 0) {
                            $.each(res.data, function(idx, item) {
                                var itemHtml = '<div class="list-group-item list-group-item-action py-2 px-3 search-author-item" style="cursor: pointer;" data-id="' + item.uid + '" data-name="' + item.nickname + '" onclick="window.selectAuthor(this)">';
                                itemHtml += '<strong>' + item.nickname + '</strong>';
                                if (item.email) {
                                    itemHtml += ' <span class="text-muted small ml-1">&lt;' + item.email + '&gt;</span>';
                                }
                                itemHtml += ' <span class="badge badge-light float-right">ID: ' + item.uid + '</span>';
                                itemHtml += '</div>';
                                $results.append(itemHtml);
                            });
                            $results.show();
                        } else {
                            $results.append('<div class="list-group-item text-muted text-center py-2">没有找到相关作者</div>').show();
                        }
                    },
                    error: function() {
                        cocoMessage.error('搜索作者失败，请稍后重试');
                    }
                });
            }, 300);
        });

        /**
         * 选中搜索出来的作者（绑定在列表项的 onclick 事件上）
         * 
         * @param {HTMLElement} ele - 点击的作者列表项元素
         * @returns {void}
         */
        window.selectAuthor = function(ele) {
            var $item = $(ele);
            var uid = $item.attr('data-id');
            var name = $item.attr('data-name');

            $('#authorSearchInput').val(name).addClass('is-valid');
            $('#selectedAuthorId').val(uid);
            $('#confirmChangeAuthorBtn').prop('disabled', false);
            $('#authorSearchResults').hide();
        };

        /**
         * 绑定确定更改作者按钮的点击事件，提交隐藏表单
         * 
         * @returns {void}
         */
        $('#confirmChangeAuthorBtn').on('click', function() {
            var uid = $('#selectedAuthorId').val();
            if (uid) {
                $('#author').val(uid);
                changeAuthor();
                $('#changeAuthorModel').modal('hide');
            }
        });
    });
</script>