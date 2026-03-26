<?php
/** @var \Ilch\View $this */
use Ilch\Date;
$topics = $this->get('topics');
$DESCPostorder = $this->get('DESCPostorder');
$postsPerPage = $this->get('postsPerPage');
?>
<link href="<?=$this->getModuleUrl('static/css/forum.css') ?>" rel="stylesheet">
<script src="<?=$this->getModuleUrl('static/js/forum-theme.js') ?>"></script>
<div id="forum">
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?=$this->getUrl(['controller' => 'index', 'action' => 'index']) ?>"><?=$this->getTrans('forum') ?></a></li>
            <li class="breadcrumb-item active"><?=$this->getTrans('showUnansweredTopics') ?></li>
        </ol>
    </nav>
    <h1><?=$this->getTrans('showUnansweredTopics') ?></h1>
    <div class="card shadow-sm">
        <div class="list-group list-group-flush">
            <?php if (!empty($topics)) : ?>
                <?php foreach ($topics as $topic) : ?>
                    <?php
                    $t = $topic['topic'];
                    $lp = $topic['lastPost'];
                    if ($this->getUser()) {
                        if ($t->getStatus() == 1) { $icon = 'fa-lock text-secondary'; }
                        elseif ($lp->getRead()) { $icon = 'fa-comments text-muted'; }
                        else { $icon = 'fa-comments text-primary'; }
                    } else {
                        $icon = $t->getStatus() == 1 ? 'fa-lock text-secondary' : 'fa-comments text-muted';
                    }
                    $lpDate = new Date($lp->getDateCreated());
                    $tDate  = new Date($t->getDateCreated());
                    ?>
                    <div class="list-group-item d-flex align-items-center gap-3 p-3">
                        <div class="topic-status-icon flex-shrink-0 text-center" style="width:24px">
                            <i class="fa-solid <?=$icon ?>"></i>
                            <?php if ($t->getType() == '1') : ?><i class="fa-solid fa-thumbtack text-warning small"></i><?php endif; ?>
                        </div>
                        <div class="flex-grow-1 min-width-0">
                            <?php
                            if ($topic['forumPrefix'] != '' && $t->getTopicPrefix()->getId() > 0) {
                                $prefixIds = explode(',', $topic['forumPrefix']);
                                array_unshift($prefixIds, '');
                                foreach ($prefixIds as $prefixId) {
                                    if ($t->getTopicPrefix()->getId() == $prefixId) {
                                        echo '<span class="badge bg-secondary me-1">' . $this->escape($t->getTopicPrefix()->getPrefix()) . '</span>';
                                        break;
                                    }
                                }
                            }
                            ?>
                            <a href="<?=$this->getUrl(['controller' => 'showposts', 'action' => 'index', 'topicid' => $t->getId()]) ?>" class="fw-semibold text-decoration-none d-block text-truncate">
                                <?=$this->escape($t->getTopicTitle()) ?>
                            </a>
                            <div class="small text-muted">
                                <?=$this->getTrans('by') ?>
                                <a href="<?=$this->getUrl(['module' => 'user', 'controller' => 'profil', 'action' => 'index', 'user' => $t->getAuthor()->getId()]) ?>" class="text-decoration-none"><?=$this->escape($t->getAuthor()->getName()) ?></a>
                                · <?=$tDate->format('d.m.y H:i', true) ?>
                            </div>
                        </div>
                        <div class="d-none d-md-block text-center flex-shrink-0" style="min-width:80px">
                            <div class="small text-muted"><?=$this->getTrans('replies') ?></div>
                            <div class="fw-bold"><?=$t->getCountPosts() - 1 ?></div>
                            <div class="small text-muted"><?=$this->getTrans('views') ?></div>
                            <div class="fw-bold"><?=$t->getVisits() ?></div>
                        </div>
                        <div class="d-none d-lg-block flex-shrink-0" style="min-width:160px">
                            <div class="d-flex align-items-center gap-2">
                                <a href="<?=$this->getUrl(['module' => 'user', 'controller' => 'profil', 'action' => 'index', 'user' => $lp->getAutor()->getId()]) ?>">
                                    <img src="<?=$this->getBaseUrl($lp->getAutor()->getAvatar()) ?>" class="rounded-circle" width="32" height="32" alt="">
                                </a>
                                <div class="small">
                                    <a href="<?=$this->getUrl(['module' => 'user', 'controller' => 'profil', 'action' => 'index', 'user' => $lp->getAutor()->getId()]) ?>" class="d-block text-decoration-none fw-semibold text-truncate" style="max-width:120px"><?=$this->escape($lp->getAutor()->getName()) ?></a>
                                    <a href="<?=$this->getUrl(['controller' => 'showposts', 'action' => 'index', 'topicid' => $lp->getTopicId(), 'page' => ($DESCPostorder ? 1 : ceil($t->getCountPosts() / $postsPerPage))]) ?>#<?=$lp->getId() ?>" class="text-muted text-decoration-none">
                                        <i class="fa-solid fa-arrow-right small"></i>
                                    </a>
                                    <span class="text-muted d-block"><?=$lpDate->format('d.m.y H:i', true) ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else : ?>
                <div class="list-group-item text-center text-muted p-4">
                    <i class="fa-solid fa-inbox fa-2x mb-2 d-block"></i><?=$this->getTrans('noNewThreads') ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
