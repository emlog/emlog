<?php defined('EMLOG_ROOT') || exit('access denied!'); ?>
<?= FlashMsg::renderTwitterAlerts(); ?>
<h1 class="h4 mb-2 text-gray-800 mb-4"><?= User::haveEditPermission() ? _lang('twitter_note') : Option::get('twitter_name') ?></h1>
<form method="post" action="twitter.php?action=post">
    <div class="form-group">
        <div class="small my-2">
            <a href="#mediaModal" data-toggle="modal" data-target="#mediaModal" data-mode="twitter"><i class="icofont-plus"></i><?= _lang('media_lib') ?></a>
        </div>
        <div id="t"><textarea></textarea></div>
    </div>
    <div class="form-row align-items-center">
        <div class="col-auto">
            <input name="token" id="token" value="<?= LoginAuth::genToken() ?>" type="hidden" />
            <button type="submit" class="btn btn-success btn-sm mb-2"><?= _lang('publish') ?></button>
        </div>
        <div class="col-auto">
            <div class="custom-control custom-switch mb-2">
                <input class="custom-control-input" type="checkbox" value="y" name="private" id="private">
                <label class="custom-control-label" for="private"><?= _lang('private') ?></label>
            </div>
        </div>
    </div>
</form>
<div class="card-columns mt-5">
    <?php
    foreach ($tws as $val):
        $tid = (int)$val['id'];
        $authorInfo = User::getUserByUid($val['author']);
        $author = !empty($authorInfo['nickname']) ? $authorInfo['nickname'] : _lang('unknown_author');
        $private = $val['private'] === 'y';
        $top = $val['top'] === 'y';
        $t_img = $val['t_img'];
        $t = subString(strip_tags($val['t']), 0, 300) . '...';
    ?>
        <div class="card hover-shadow-lg mb-4 <?= $private ? 'border-danger private-card' : '' ?> <?= $top ? 'border-primary' : '' ?>">
            <div style="position: absolute;top: 10px;right: 10px;z-index: 1;display: flex;gap: 5px;">
                <?php if ($top): ?>
                    <span class="top-badge badge badge-primary" title="<?= _lang('top') ?>">
                        <?= _lang('top') ?> <i class="icofont-long-arrow-up"></i>
                    </span>
                <?php endif; ?>
                <?php if ($private): ?>
                    <span class="private-badge badge badge-danger" style="position: static;" title="<?= _lang('private') ?>">
                        <?= _lang('private') ?> <i class="icofont-lock"></i>
                    </span>
                <?php endif; ?>
            </div>
            <div class="card-body pointer-cursor" data-toggle="modal" data-target="#tModal" data-t="<?= htmlspecialchars($val['t']) ?>">
                <?php if (!empty($t_img)): ?>
                    <img class="bd-placeholder-img card-img-top" alt="cover" width="100%" src="<?= $t_img ?>">
                <?php endif ?>
                <div class="markdown t mt-2"><?= $t ?></div>
            </div>
            <div class="card-footer border-0 mt-3 p-3">
                <p class="text-muted small card-text d-flex justify-content-between">
                    <span><?= $val['date'] ?> | by <?= $author ?></span>
                    <span>
                        <a href="twitter.php?action=settop&id=<?= $tid ?>&top=<?= $top ? 'n' : 'y' ?>&token=<?= LoginAuth::genToken() ?>" class="text-muted mr-2"><?= $top ? _lang('cancel_top') : _lang('top') ?></a>
                        <a href="#" class="text-muted" data-toggle="modal" data-target="#editModal" data-id="<?= $val['id'] ?>" data-t="<?= htmlspecialchars($val['t_raw']) ?>"><?= _lang('edit') ?></a>
                        <a href="javascript: em_confirm(<?= $tid ?>, 'tw', '<?= LoginAuth::genToken() ?>');" class="care ml-2"><?= _lang('delete') ?></a>
                    </span>
                </p>
            </div>
        </div>
    <?php endforeach ?>
</div>
<?php include View::getAdmView('media_lib'); ?>
<div class="page"><?= $pageurl ?> </div>
<div class="text-center small mb-3"><?= _lang('total') ?> <?= $twnum ?></div>

<!--编辑微语-->
<div class="modal fade" id="editModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-0">
                <h5 class="modal-title" id="exampleModalLabel"><?= User::haveEditPermission() ? _lang('edit_twitter') : _lang('edit') . Option::get('twitter_name') ?></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="twitter.php?action=update" method="post">
                <div class="modal-body">
                    <div class="form-group">
                        <textarea name="t" id="t" rows="20" type="text" class="form-control"></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <input type="hidden" value="" name="id" id="id" />
                    <input type="hidden" name="token" value="<?= LoginAuth::genToken() ?>" />
                    <button type="button" class="btn btn-sm btn-light" data-dismiss="modal"><?= _lang('cancel') ?></button>
                    <button type="submit" class="btn btn-sm btn-success"><?= _lang('save') ?></button>
                </div>
            </form>
        </div>
    </div>
</div>

<!--预览微语-->
<div class="modal fade" id="tModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-0">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="modal_t"></div>
            </div>
        </div>
    </div>
</div>
<script>
    var Editor;
    $(document).ready(function() {
        initPageScripts();
    });

    function initPageScripts() {
        initShortcutBar();
        var cssLink = document.createElement('link');
        cssLink.rel = 'stylesheet';
        cssLink.type = 'text/css';
        cssLink.href = './views/css/markdown.css?t=' + '<?= Option::EMLOG_VERSION_TIMESTAMP ?>';
        document.head.appendChild(cssLink);

        $.getScript('./editor.md/editormd.js?t=' + '<?= Option::EMLOG_VERSION_TIMESTAMP ?>', function() {
            Editor = editormd("t", {
                width: "100%",
                height: 260,
                toolbarIcons: function() {
                    return ["bold", "del", "italic", "quote", "|", "h1", "h2", "h3", "|", "list-ul", "list-ol", "|",
                        "link", "image", "audio", "video", "|", "preview",
                        "||", "editorTheme", "wordCount"
                    ];
                },
                toolbarCustomIcons: {
                    editorTheme: '<span class="em-editor-theme-switcher" title="<?= _lang('editor_theme_title') ?>">'
                        + '<button type="button" class="em-editor-theme-dot" data-theme="light" title="<?= _lang('editor_theme_light') ?>"></button>'
                        + '<button type="button" class="em-editor-theme-dot" data-theme="soft" title="<?= _lang('editor_theme_soft') ?>"></button>'
                        + '<button type="button" class="em-editor-theme-dot" data-theme="paper" title="<?= _lang('editor_theme_paper') ?>"></button>'
                        + '<button type="button" class="em-editor-theme-dot" data-theme="green" title="<?= _lang('editor_theme_green') ?>"></button>'
                        + '</span>',
                    wordCount: '<span class="editor-word-count" title="<?= _lang('word_count_title') ?>" style="display:inline-block;padding:2px 8px;font-size:12px;color:#888;line-height:24px;user-select:none;"><span id="editor-word-count-num">0</span> <?= _lang('words') ?></span>'
                },
                path: "editor.md/lib/",
                tex: false,
                watch: false,
                htmlDecode: true,
                flowChart: false,
                autoFocus: false,
                lineNumbers: false,
                sequenceDiagram: false,
                imageUpload: true,
                imageFormats: ["jpg", "jpeg", "gif", "png"],
                imageUploadURL: "media.php?action=upload&editor=1",
                videoUpload: false,
                syncScrolling: "single",
                placeholder: "<?= _lang('markdown_placeholder') ?>",
                onload: function() {
                    hooks.doAction("twitter_loaded", this);
                    var _this = this;
                    if (typeof initEditorThemeSwitcher === 'function') {
                        initEditorThemeSwitcher("#t");
                    }
                    updateWordCount(_this.getMarkdown());
                    if (_this.cm) {
                        _this.cm.on("change", function() {
                            updateWordCount(_this.getMarkdown());
                        });
                    }
                },
                onchange: function() {
                    updateWordCount(this.getMarkdown());
                }
            });
            Editor.setToolbarAutoFixed(false);
        });

        $("#menu_twitter").addClass('active');
        setTimeout(hideActived, 3600);

        $('#editModal').on('show.bs.modal', function(event) {
            var button = $(event.relatedTarget);
            var id = button.data('id');
            var t = button.data('t');
            var modal = $(this);
            modal.find('.modal-body #t').val(t);
            modal.find('.modal-footer #id').val(id);
        });

        $('#tModal').on('show.bs.modal', function(event) {
            var button = $(event.relatedTarget);
            var t = button.data('t');
            var modal = $(this);
            modal.find('.modal-body #modal_t').html(t);
        });
    }
</script>