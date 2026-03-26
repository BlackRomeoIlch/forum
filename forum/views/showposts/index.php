<?php

/** @var \Ilch\View $this */

use Ilch\Date;

/** @var \Modules\Forum\Mappers\Rank $rankMapper */
$rankMapper = $this->get('rankMapper');
/** @var \Modules\Forum\Models\ForumPost[] $posts */
$posts = $this->get('posts');
/** @var \Modules\Forum\Models\ForumItem $cat */
$cat = $this->get('cat');
/** @var \Modules\Forum\Models\ForumTopic|null $topicpost */
$topicpost = $this->get('post');
/** @var \Modules\Forum\Models\ForumItem $forum */
$forum = $this->get('forum');
/** @var string $prefix */
$prefix = $this->get('prefix');
/** @var array $reportedPostsIds */
$reportedPostsIds = $this->get('reportedPostsIds');
/** @var array $rememberedPostIds */
$rememberedPostIds = $this->get('rememberedPostIds');
$adminAccess = null;
if ($this->getUser()) {
    $adminAccess = $this->getUser()->isAdmin();
}

/** @var \Ilch\Pagination $pagination */
$pagination = $this->get('pagination');
?>

<link href="<?=$this->getModuleUrl('static/css/forum.css') ?>" rel="stylesheet">
<script src="<?=$this->getModuleUrl('static/js/forum-theme.js') ?>"></script>

<?php if ($adminAccess || $forum->getReadAccess()) : ?>
    <div id="forum">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?=$this->getUrl(['controller' => 'index', 'action' => 'index']) ?>"><?=$this->getTrans('forum') ?></a></li>
                <li class="breadcrumb-item"><a href="<?=$this->getUrl(['controller' => 'showcat', 'action' => 'index', 'id' => $cat->getId()]) ?>"><?=$this->escape($cat->getTitle()) ?></a></li>
                <li class="breadcrumb-item"><a href="<?=$this->getUrl(['controller' => 'showtopics', 'action' => 'index', 'forumid' => $forum->getId()]) ?>"><?=$this->escape($forum->getTitle()) ?></a></li>
                <li class="breadcrumb-item active" aria-current="page"><?=$this->escape($prefix . $topicpost->getTopicTitle()) ?></li>
            </ol>
        </nav>

        <div class="row">
            <div class="col-xl-12">
                <?php if ($topicpost->getStatus() == 0) : ?>
                    <?php if ($this->getUser()): ?>
                        <?php if ($adminAccess || $forum->getReplyAccess()) : ?>
                            <a href="<?=$this->getUrl(['controller' => 'newpost', 'action' => 'index', 'topicid' => $this->getRequest()->getParam('topicid')]) ?>" class="btn btn-sm btn-primary">
                                <i class="fa-solid fa-plus me-1"></i><?=$this->getTrans('createNewPost') ?>
                            </a>
                            <?php if ($this->get('topicSubscription')) : ?>
                                <?php if ($this->get('isSubscribed')) : ?>
                                    <a href="<?=$this->getUrl(['action' => 'subscribe', 'topicid' => $this->getRequest()->getParam('topicid')]) ?>" class="btn btn-sm btn-primary">
                                        <i class="fa-solid fa-bell-slash me-1"></i><?=$this->getTrans('unsubscribe') ?>
                                    </a>
                                <?php else : ?>
                                    <a href="<?=$this->getUrl(['action' => 'subscribe', 'topicid' => $this->getRequest()->getParam('topicid')]) ?>" class="btn btn-sm btn-primary">
                                        <i class="fa-solid fa-bell me-1"></i><?=$this->getTrans('subscribe') ?>
                                    </a>
                                <?php endif; ?>
                            <?php endif; ?>
                        <?php endif; ?>
                    <?php else : ?>
                        <?php $_SESSION['redirect'] = $this->getRouter()->getQuery(); ?>
                        <a href="<?=$this->getUrl(['module' => 'user', 'controller' => 'login', 'action' => 'index']) ?>" class="btn btn-sm btn-primary">
                            <i class="fa-solid fa-user me-1"></i><?=$this->getTrans('loginPost') ?>
                        </a>
                    <?php endif; ?>
                <?php else : ?>
                    <div class="btn btn-sm btn-primary disabled">
                        <i class="fa-solid fa-lock me-1"></i><?=$this->getTrans('lockPost') ?>
                    </div>
                <?php endif; ?>
                <?=$pagination->getHtml($this, ['action' => 'index', 'topicid' => $this->getRequest()->getParam('topicid')]) ?>
            </div>
            <div class="col-xl-12">
                <div class="posts-head ilch-head">
                    <?=$this->escape($prefix . $topicpost->getTopicTitle()) ?>
                </div>
            </div>
        </div>

        <?php foreach ($posts as $post) : ?>
            <?php
            $date = new Date($post->getDateCreated());
            $reported = in_array($post->getId(), $reportedPostsIds);
            $remembered = in_array($post->getId(), $rememberedPostIds);
            ?>
            <div id="<?=$post->getId() ?>" class="card mb-3 shadow-sm post <?=($reported) ? 'reported' : '' ?>">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <a href="#<?=$post->getId() ?>" class="text-muted me-1"><i class="fa-solid fa-link fa-xs"></i></a>
                        <?=$this->getTrans('by') ?>
                        <strong>
                            <a href="<?=$this->getUrl(['module' => 'user', 'controller' => 'profil', 'action' => 'index', 'user' => $post->getAutor()->getId()]) ?>" class="ilch-link-red"><?=$this->escape($post->getAutor()->getName()) ?></a>
                        </strong>
                        <span class="text-muted ms-1">» <?=$date->format('d.m.Y H:i:s', true) ?></span>
                    </div>
                    <div class="d-flex gap-1">
                        <?php if ($this->getUser()) : ?>
                            <?php if ($this->getUser()->isAdmin()) : ?>
                                <a href="<?=$this->getUrl(['controller' => 'showposts', 'action' => 'delete', 'id' => $post->getId(), 'topicid' => $this->getRequest()->getParam('topicid'), 'forumid' => $forum->getId()], null, true) ?>" id="delete" class="btn btn-sm btn-outline-secondary" title="<?=$this->getTrans('delete') ?>">
                                    <i class="fa-regular fa-trash-can"></i>
                                </a>
                            <?php endif; ?>
                            <?php if ($this->getUser()->isAdmin() || $this->getUser()->hasAccess('module_forum') || $this->getUser()->getId() == $post->getAutor()->getId()) : ?>
                                <a href="<?=$this->getUrl(['controller' => 'showposts', 'action' => 'edit', 'id' => $post->getId(), 'topicid' => $this->getRequest()->getParam('topicid')]) ?>" class="btn btn-sm btn-outline-secondary" title="<?=$this->getTrans('edit') ?>">
                                    <i class="fa-solid fa-pencil"></i>
                                </a>
                            <?php endif; ?>
                            <?php if ($this->getUser()->isAdmin() || $this->getUser()->hasAccess('module_forum')) : ?>
                                <?php if ($post === reset($posts)) : ?>
                                    <a href="<?=$this->getUrl(['controller' => 'showposts', 'action' => 'lock', 'topicid' => $this->getRequest()->getParam('topicid')], null, true) ?>"
                                       class="btn btn-sm btn-outline-<?=$topicpost->getStatus() == 1 ? 'success' : 'warning' ?>"
                                       title="<?=$topicpost->getStatus() == 1 ? $this->getTrans('unlock') : $this->getTrans('lock') ?>">
                                        <i class="fa-solid <?=$topicpost->getStatus() == 1 ? 'fa-lock-open' : 'fa-lock' ?>"></i>
                                    </a>
                                <?php endif; ?>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="card-body d-flex gap-3">
                    <div class="d-none d-md-block text-center flex-shrink-0" style="min-width:120px;">
                        <a href="<?=$this->getUrl(['module' => 'user', 'controller' => 'profil', 'action' => 'index', 'user' => $post->getAutor()->getId()]) ?>">
                            <img src="<?=$this->getBaseUrl($post->getAutor()->getAvatar()) ?>" alt="<?=$this->getTrans('avatar') ?>" class="rounded-circle mb-2" style="width:80px;height:80px;object-fit:cover;">
                        </a>
                        <div>
                            <a href="<?=$this->getUrl(['module' => 'user', 'controller' => 'profil', 'action' => 'index', 'user' => $post->getAutor()->getId()]) ?>" class="fw-bold ilch-link-red d-block">
                                <?=$this->escape($post->getAutor()->getName()) ?>
                            </a>
                        </div>
                        <div class="mt-1">
                            <?php foreach ($post->getAutor()->getGroups() as $group) : ?>
                                <span class="badge bg-secondary d-block mb-1 forum appearance<?=$group->getId() ?>"><?=$this->escape($group->getName()) ?></span>
                            <?php endforeach; ?>
                        </div>
                        <?php if ($post->getAutorAllPost()) : ?>
                            <div class="small text-muted fst-italic"><?=$this->escape($rankMapper->getRankByPosts($post->getAutorAllPost())->getTitle()) ?></div>
                        <?php endif; ?>
                        <div class="small text-muted mt-1"><?=$this->getTrans('posts') ?>: <?=$post->getAutorAllPost() ?></div>
                        <div class="small text-muted"><?=$this->getTrans('joined') ?>: <?=$post->getAutor()->getDateCreated() ?></div>
                    </div>
                    <div class="flex-grow-1 min-width-0">
                        <div class="ck-content">
                            <?=$this->alwaysPurify($post->getText()) ?>
                        </div>
                        <?php if ($post->getAutor()->getSignature()) : ?>
                            <hr>
                            <div class="ck-content small text-muted"><?=$this->alwaysPurify($post->getAutor()->getSignature()) ?></div>
                        <?php endif; ?>
                    </div>
                </div>
                <?php if ($this->getUser() || $this->get('postVoting')) : ?>
                    <div class="card-footer d-flex align-items-center gap-2 flex-wrap">
                        <?php if ($this->get('postVoting')) : ?>
                            <?php if ($this->getUser() && !$post->isUserHasVoted()) : ?>
                                <a class="btn btn-sm btn-outline-secondary btn-hover-success" href="<?=$this->getUrl(['id' => $post->getId(), 'action' => 'vote', 'topicid' => $this->getRequest()->getParam('topicid')]) ?>" title="<?=$this->getTrans('iLike') ?>">
                                    <i class="fa-solid fa-thumbs-up"></i> <?=$post->getCountOfVotes() ?>
                                </a>
                            <?php elseif ($this->getUser() && $post->isUserHasVoted()) : ?>
                                <button class="btn btn-sm btn-outline-secondary btn-success text-white" disabled>
                                    <i class="fa-solid fa-thumbs-up"></i> <?=$post->getCountOfVotes() ?>
                                </button>
                            <?php else : ?>
                                <button class="btn btn-sm btn-outline-secondary" disabled>
                                    <i class="fa-solid fa-thumbs-up"></i> <?=$post->getCountOfVotes() ?>
                                </button>
                            <?php endif; ?>
                        <?php endif; ?>
                        <?php if ($this->getUser()) : ?>
                            <?php if ($adminAccess || $forum->getReplyAccess()) : ?>
                                <a href="<?=$this->getUrl(['controller' => 'newpost', 'action' => 'index', 'topicid' => $this->getRequest()->getParam('topicid'), 'quote' => $post->getId()]) ?>" class="btn btn-sm btn-outline-secondary">
                                    <i class="fas fa-quote-left me-1"></i><?=$this->getTrans('quote') ?>
                                </a>
                            <?php endif; ?>
                            <?php if (!$reported && $this->get('reportingPosts')) : ?>
                                <a href="<?=$this->getUrl(['action' => 'report', 'topicid' => $this->getRequest()->getParam('topicid'), 'postid' => $post->getId()]) ?>" class="btn btn-sm btn-outline-secondary">
                                    <i class="fa-solid fa-flag me-1"></i><?=$this->getTrans('report') ?>
                                </a>
                            <?php endif; ?>
                            <?php if (!$remembered) : ?>
                                <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#rememberDialog" data-post-id="<?=$post->getId() ?>">
                                    <i class="fa-solid fa-bookmark me-1"></i><?=$this->getTrans('remember') ?>
                                </button>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>

        <div class="topic-actions mb-3">
            <?php if ($topicpost->getStatus() == 0) : ?>
                <?php if ($this->getUser()) : ?>
                    <?php if ($adminAccess || $forum->getReplyAccess()) : ?>
                        <a href="<?=$this->getUrl(['controller' => 'newpost', 'action' => 'index', 'topicid' => $this->getRequest()->getParam('topicid')]) ?>" class="btn btn-sm btn-primary">
                            <i class="fa-solid fa-plus me-1"></i><?=$this->getTrans('createNewPost') ?>
                        </a>
                        <?php if ($this->get('topicSubscription')) : ?>
                            <?php if ($this->get('isSubscribed')) : ?>
                                <a href="<?=$this->getUrl(['action' => 'subscribe', 'topicid' => $this->getRequest()->getParam('topicid')]) ?>" class="btn btn-sm btn-primary">
                                    <i class="fa-solid fa-bell-slash me-1"></i><?=$this->getTrans('unsubscribe') ?>
                                </a>
                            <?php else : ?>
                                <a href="<?=$this->getUrl(['action' => 'subscribe', 'topicid' => $this->getRequest()->getParam('topicid')]) ?>" class="btn btn-sm btn-primary">
                                    <i class="fa-solid fa-bell me-1"></i><?=$this->getTrans('subscribe') ?>
                                </a>
                            <?php endif; ?>
                        <?php endif; ?>
                    <?php endif; ?>
                <?php else : ?>
                    <?php $_SESSION['redirect'] = $this->getRouter()->getQuery(); ?>
                    <a href="<?=$this->getUrl(['module' => 'user', 'controller' => 'login', 'action' => 'index']) ?>" class="btn btn-primary">
                        <i class="fa-solid fa-user me-1"></i><?=$this->getTrans('loginPost') ?>
                    </a>
                <?php endif; ?>
            <?php else : ?>
                <div class="btn btn-sm btn-primary disabled">
                    <i class="fa-solid fa-lock me-1"></i><?=$this->getTrans('lockPost') ?>
                </div>
            <?php endif; ?>
            <?=$pagination->getHtml($this, ['action' => 'index', 'topicid' => $this->getRequest()->getParam('topicid')]) ?>
        </div>
    </div>

    <form id="rememberDialog_form" method="POST" action="<?=$this->getUrl(['controller' => 'rememberedposts', 'action' => 'remember']) ?>">
        <?=$this->getTokenField() ?>
        <div class="modal fade" id="rememberDialog" tabindex="-1" role="dialog" aria-labelledby="rememberDialogTitle" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="rememberDialogTitle"><?=$this->getTrans('rememberDialogTitle') ?></h5>
                    </div>
                    <div class="modal-body">
                        <a href="<?=$this->getUrl(['controller' => 'rememberedposts', 'action' => 'index']) ?>"><?=$this->getTrans('viewRememberedPosts') ?></a>
                        <hr>
                        <p><?=$this->getTrans('noteRememberedPost') ?>:</p>
                        <input type="text"
                               class="form-control"
                               id="note"
                               name="note"
                               maxlength="255" />
                        <input type="hidden"
                               id="postId"
                               name="postId"
                               value="" />
                    </div>
                    <div class="modal-footer">
                        <div id="rememberPostStatus"></div>
                        <button type="submit" class="btn btn-sm btn-primary" id="submitRememberDialog" tabindex="0"><?=$this->getTrans('rememberPost') ?></button>
                        <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal"><?=$this->getTrans('close') ?></button>
                    </div>
                </div>
            </div>
        </div>
    </form>

<?php else : ?>
    <?php
    header('location: ' . $this->getUrl(['controller' => 'index', 'action' => 'index', 'access' => 'noaccess']));
    exit;
    ?>
<?php endif; ?>

<script>
$(document).ready(function() {
    $('a[href^="#"]').on('click',function (e) {
        e.preventDefault();

        var target = this.hash;
        var $target = $(target);
    });

    $("#rememberDialog").on('shown.bs.modal', function (e) {
        let postId = $(e.relatedTarget).data('post-id');

        $(e.currentTarget).find('input[name="postId"]').val(postId);

        $('#rememberDialog_form').submit(function (e) {
            // prevent form submit
            e.preventDefault();

            let formData = $(this).serializeArray();
            let action   = $(this).attr('action');
            let rememberPostStatus = $('#rememberPostStatus');

            $.post(action, {ilch_token: formData[0]['value'], note: formData[1]['value'], postId: formData[2]['value']}, function() {
                rememberPostStatus.append("<?=$this->getTrans('rememberPostSuccess') ?>");
                rememberPostStatus.addClass("alert alert-success");
            }).fail(function() {
                rememberPostStatus.append("<?=$this->getTrans('rememberPostFail') ?>");
                rememberPostStatus.addClass("alert alert-danger");
            });
        });

        $('#submitRememberDialog').click(function(){
            $('#rememberDialog').delay(1000).fadeOut(450);

            setTimeout(function(){
                $('#rememberDialog').modal("hide");
            }, 1500);
        });
    });

    $("#rememberDialog").on('hidden.bs.modal', function () {
        $('#rememberPostStatus').empty();
        $('#rememberPostStatus').removeAttr("class");
        $('#note').val("");
    });

    $("a[id='delete']").click(function(){
        return confirm('<?=$this->getTrans('confirmDeletePost') ?>');
    });
});
</script>
