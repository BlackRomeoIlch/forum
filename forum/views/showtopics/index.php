<?php

/** @var \Ilch\View $this */

/** @var \Modules\Forum\Models\ForumItem $forum */

use Ilch\Date;

$forum = $this->get('forum');
/** @var \Modules\Forum\Models\ForumItem $cat */
$cat = $this->get('cat');
/** @var bool $forumEdit */
$forumEdit = $this->get('forumEdit');
/** @var \Modules\Forum\Models\ForumTopic[]|null $topics */
$topics = $this->get('topics');
/** @var \Modules\Forum\Models\ForumPost[]|null $posts */
$posts = $this->get('posts');
/** @var array $postTopicRelation */
$postTopicRelation = $this->get('postTopicRelation');
$adminAccess = null;
if ($this->getUser()) {
    $adminAccess = $this->getUser()->isAdmin();
}
/** @var bool $DESCPostorder */
$DESCPostorder = $this->get('DESCPostorder');
/** @var int $postsPerPage */
$postsPerPage = $this->get('postsPerPage');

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
                <li class="breadcrumb-item"><a href="<?=$this->getUrl(['controller' => 'showcat', 'action' => 'index', 'id' => $cat->getId()]) ?>"><?=$cat->getTitle() ?></a></li>
                <li class="breadcrumb-item active" aria-current="page"><?=$forum->getTitle() ?></li>
            </ol>
        </nav>

        <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <?php if ($this->getUser()) : ?>
                    <a href="<?=$this->getUrl(['controller' => 'newtopic', 'action' => 'index', 'id' => $forum->getId()]) ?>" class="btn btn-sm btn-primary">
                        <i class="fa-solid fa-plus me-1"></i><?=$this->getTrans('createNewTopic') ?>
                    </a>
                <?php else : ?>
                    <?php $_SESSION['redirect'] = $this->getRouter()->getQuery(); ?>
                    <a href="<?=$this->getUrl(['module' => 'user', 'controller' => 'login', 'action' => 'index']) ?>" class="btn btn-sm btn-primary">
                        <i class="fa-solid fa-user me-1"></i><?=$this->getTrans('loginTopic') ?>
                    </a>
                <?php endif; ?>
                <?php if ($this->getUser()) : ?>
                    <a href="<?=$this->getUrl(['controller' => 'showtopics', 'action' => 'marktopicsasread', 'forumid' => $this->getRequest()->getParam('forumid')], null, true) ?>" class="btn btn-sm btn-outline-secondary">
                        <i class="fa-solid fa-check-double me-1"></i><?=$this->getTrans('markTopicsAsRead') ?>
                    </a>
                <?php endif; ?>
            </div>
            <div>
                <?=$pagination->getHtml($this, ['action' => 'index', 'forumid' => $this->getRequest()->getParam('forumid')]) ?>
            </div>
        </div>

        <?php if ($forumEdit) : ?>
            <form name="editForm" method="POST">
                <?=$this->getTokenField() ?>
        <?php endif; ?>

        <div class="card shadow-sm mb-3">
            <div class="card-header d-flex align-items-center justify-content-between py-2">
                <span class="fw-bold"><?=$this->getTrans('topics') ?></span>
                <div class="d-flex gap-3 small text-muted d-none d-md-flex">
                    <span style="min-width:80px; text-align:center;"><?=$this->getTrans('replies') ?> / <?=$this->getTrans('views') ?></span>
                    <span class="d-none d-lg-block" style="min-width:160px;"><?=$this->getTrans('lastPost') ?></span>
                    <?php if ($forumEdit) : ?>
                        <span><input type="checkbox" class="check_all" id="allTopics" data-childs="check_topics" /></span>
                    <?php endif; ?>
                </div>
            </div>
            <div class="list-group list-group-flush">
                <?php if (!empty($topics)) : ?>
                    <?php foreach ($topics as $topic) : ?>
                        <?php $lastPost = $posts[$postTopicRelation[$topic->getId()]] ?>
                        <?php
                        if ($this->getUser()) {
                            if ($topic->getStatus() == 0 && $lastPost->getRead()) {
                                $iconClass = $this->get('iconReadClass') . ' ' . $this->get('iconReadColor');
                            } elseif ($topic->getStatus() == 1 && $lastPost->getRead()) {
                                $iconClass = $this->get('iconLockedClass') . ' ' . $this->get('iconLockedColor');
                            } elseif ($topic->getStatus() == 1) {
                                $iconClass = $this->get('iconLockedClass') . ' ' . $this->get('iconLockedUnreadColor');
                            } else {
                                $iconClass = $this->get('iconNewClass') . ' ' . $this->get('iconNewColor');
                            }
                        } elseif ($topic->getStatus() == 1) {
                            $iconClass = $this->get('iconLockedClass') . ' ' . $this->get('iconLockedColor');
                        } else {
                            $iconClass = $this->get('iconReadClass') . ' ' . $this->get('iconReadColor');
                        }
                        ?>
                        <div class="list-group-item d-flex align-items-center gap-3 p-3 <?=($topic->getType() == '1') ? 'topic-pinned' : '' ?>">
                            <div class="topic-status-icon flex-shrink-0 text-center">
                                <?php if ($topic->getType() == '1') : ?>
                                    <i class="fa-solid fa-thumbtack text-warning fa-lg" title="<?=$this->getTrans('pinned') ?>"></i>
                                <?php else : ?>
                                    <i class="<?=$iconClass ?> fa-lg"></i>
                                <?php endif; ?>
                            </div>
                            <div class="flex-grow-1 min-width-0">
                                <div>
                                    <?php
                                    if ($forum->getPrefixes() != '' && $topic->getTopicPrefix()->getId() > 0) {
                                        $prefixIds = explode(',', $forum->getPrefixes());
                                        array_unshift($prefixIds, '');

                                        foreach ($prefixIds as $prefixId) {
                                            if ($topic->getTopicPrefix()->getId() == $prefixId) {
                                                echo '<span class="badge bg-secondary me-1">' . $this->escape($topic->getTopicPrefix()->getPrefix()) . '</span>';
                                                break;
                                            }
                                        }
                                    }
                                    ?>
                                    <a href="<?=$this->getUrl(['controller' => 'showposts', 'action' => 'index', 'topicid' => $topic->getId()]) ?>" class="fw-bold">
                                        <?=$this->escape($topic->getTopicTitle()) ?>
                                    </a>
                                </div>
                                <div class="small text-muted mt-1">
                                    <?=$this->getTrans('by') ?>
                                    <a href="<?=$this->getUrl(['module' => 'user', 'controller' => 'profil', 'action' => 'index', 'user' => $topic->getAuthor()->getId()]) ?>">
                                        <?=$this->escape($topic->getAuthor()->getName()) ?>
                                    </a>
                                    »
                                    <?php $date = new Date($topic->getDateCreated()); ?>
                                    <?=$date->format('d.m.y - H:i', true) ?>
                                </div>
                            </div>
                            <div class="d-none d-md-block text-center small text-muted" style="min-width:80px;">
                                <div><strong><?=$topic->getCountPosts() - 1 ?></strong></div>
                                <div><?=$topic->getVisits() ?></div>
                            </div>
                            <div class="d-none d-lg-block small" style="min-width:160px;">
                                <div class="d-flex align-items-center gap-2">
                                    <a href="<?=$this->getUrl(['module' => 'user', 'controller' => 'profil', 'action' => 'index', 'user' => $lastPost->getAutor()->getId()]) ?>" title="<?=$this->escape($lastPost->getAutor()->getName()) ?>">
                                        <img style="width:32px;height:32px;object-fit:cover;" class="rounded-circle" src="<?=$this->getBaseUrl($lastPost->getAutor()->getAvatar()) ?>" alt="<?=$this->escape($lastPost->getAutor()->getName()) ?>">
                                    </a>
                                    <div class="min-width-0">
                                        <a href="<?=$this->getUrl(['module' => 'user', 'controller' => 'profil', 'action' => 'index', 'user' => $lastPost->getAutor()->getId()]) ?>">
                                            <?=$this->escape($lastPost->getAutor()->getName()) ?>
                                        </a>
                                        <a href="<?=$this->getUrl(['controller' => 'showposts', 'action' => 'index', 'topicid' => $topic->getId(), 'page' => $DESCPostorder ? 1 : ceil($topic->getCountPosts() / $postsPerPage)]) ?>#<?=$lastPost->getId() ?>" title="<?=$this->getTrans('viewLastPost') ?>">
                                            <i class="fa-solid fa-arrow-right small text-muted"></i>
                                        </a>
                                        <br>
                                        <?php $date = new Date($lastPost->getDateCreated()); ?>
                                        <span class="text-muted"><?=$date->format('d.m.y - H:i', true) ?></span>
                                    </div>
                                </div>
                            </div>
                            <?php if ($forumEdit) : ?>
                                <div class="flex-shrink-0">
                                    <input type="checkbox" name="check_topics[]" value="<?=$topic->getId() ?>" />
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                <?php else : ?>
                    <div class="text-center text-muted p-4">
                        <?=$this->getTrans('noThreads') ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <?php if ($this->getUser()) : ?>
                    <a href="<?=$this->getUrl(['controller' => 'newtopic', 'action' => 'index', 'id' => $forum->getId()]) ?>" class="btn btn-sm btn-primary">
                        <i class="fa-solid fa-plus me-1"></i><?=$this->getTrans('createNewTopic') ?>
                    </a>
                <?php else : ?>
                    <?php $_SESSION['redirect'] = $this->getRouter()->getQuery(); ?>
                    <a href="<?=$this->getUrl(['module' => 'user', 'controller' => 'login', 'action' => 'index']) ?>" class="btn btn-primary">
                        <i class="fa-solid fa-user me-1"></i><?=$this->getTrans('loginTopic') ?>
                    </a>
                <?php endif; ?>
            </div>
            <div>
                <?=$pagination->getHtml($this, ['action' => 'index', 'forumid' => $this->getRequest()->getParam('forumid')]) ?>
            </div>
        </div>

        <div class="d-flex align-items-center gap-2 flex-wrap mb-3">
            <?php if ($adminAccess || ($this->getUser() && $this->getUser()->hasAccess('module_forum'))) : ?>
                <?php if (!$forumEdit) : ?>
                    <form method="post">
                        <?=$this->getTokenField() ?>
                        <button class="btn btn-sm btn-outline-secondary" name="forumEdit" value="forumEdit"><?=$this->getTrans('forumEdit') ?></button>
                    </form>
                <?php else : ?>
                    <button class="btn btn-sm btn-outline-secondary" name="topicDelete" value="topicDelete" id="topicDelete" OnClick="SetAction1()" disabled><?=$this->getTrans('topicDelete') ?></button>
                    <button class="btn btn-sm btn-outline-secondary" name="topicMove" value="topicMove" id="topicMove" OnClick="SetAction2()" disabled><?=$this->getTrans('topicMove') ?></button>
                    <button class="btn btn-sm btn-outline-secondary" name="topicChangeStatus" value="topicChangeStatus" id="topicChangeStatus" OnClick="SetAction3()" disabled><?=$this->getTrans('topicChangeStatus') ?></button>
                    <button class="btn btn-sm btn-outline-secondary" name="topicChangeType" value="topicChangeType" id="topicChangeType" OnClick="SetAction4()" disabled><?=$this->getTrans('topicChangeType') ?></button>

                    <script>
                        function SetAction1() {
                            document.forms["editForm"].action = "<?=$this->getUrl(['controller' => 'showtopics', 'action' => 'delete', 'forumid' => $forum->getId()]) ?>";
                        }

                        function SetAction2() {
                            document.forms["editForm"].action = "<?=$this->getUrl(['controller' => 'edittopic', 'action' => 'index', 'forumid' => $forum->getId()]) ?>";
                        }

                        function SetAction3() {
                            document.forms["editForm"].action = "<?=$this->getUrl(['controller' => 'edittopic', 'action' => 'status', 'forumid' => $forum->getId()]) ?>";
                        }

                        function SetAction4() {
                            document.forms["editForm"].action = "<?=$this->getUrl(['controller' => 'edittopic', 'action' => 'type', 'forumid' => $forum->getId()]) ?>";
                        }
                    </script>
                <?php endif; ?>
            <?php endif; ?>
        </div>

        <?php if ($forumEdit) : ?>
            </form>
        <?php endif; ?>
    </div>
<?php else : ?>
    <?php
    header('location: ' . $this->getUrl(['controller' => 'index', 'action' => 'index', 'access' => 'noaccess']));
    exit;
    ?>
<?php endif; ?>

<script>
$('input[type=checkbox]').change(function () {
    let checked = false,
        checkedBoxes = 0,
        checkboxes = document.getElementsByName('check_topics[]'),
        allCheckbox = document.getElementById('allTopics');

    if (allCheckbox && allCheckbox.checked) {
        checked = true;
    }

    for (i = 0; i < checkboxes.length; i++) {
        if (checkboxes[i].checked) {
            checked = true;
            checkedBoxes++;
        }
    }

    if (checkedBoxes === 0) {
        checked = false;
    }

    if (!checked) {
        $('#topicDelete').prop('disabled', true);
        $('#topicMove').prop('disabled', true);
        $('#topicChangeStatus').prop('disabled', true);
        $('#topicChangeType').prop('disabled', true);
    } else {
        $('#topicDelete').prop('disabled', false);
        $('#topicMove').prop('disabled', false);
        $('#topicChangeStatus').prop('disabled', false);
        $('#topicChangeType').prop('disabled', false);
    }
});
</script>
