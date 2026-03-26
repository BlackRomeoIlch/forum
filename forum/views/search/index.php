<?php
/** @var \Ilch\View $this */
use Ilch\Date;
$query   = $this->get('query');
$results = $this->get('results');
?>
<link href="<?=$this->getModuleUrl('static/css/forum.css') ?>" rel="stylesheet">
<script src="<?=$this->getModuleUrl('static/js/forum-theme.js') ?>"></script>
<div id="forum">
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?=$this->getUrl(['controller' => 'index', 'action' => 'index']) ?>"><?=$this->getTrans('forum') ?></a></li>
            <li class="breadcrumb-item active"><?=$this->getTrans('search') ?></li>
        </ol>
    </nav>
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h1 class="mb-0"><?=$this->getTrans('search') ?></h1>
    </div>
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="<?=$this->getUrl(['controller' => 'search', 'action' => 'index']) ?>" class="d-flex gap-2">
                <input type="text" name="q" class="form-control" placeholder="<?=$this->getTrans('searchPlaceholder') ?>" value="<?=$this->escape($query) ?>" minlength="3" required>
                <button type="submit" class="btn btn-primary text-nowrap">
                    <i class="fa-solid fa-magnifying-glass me-1"></i><?=$this->getTrans('search') ?>
                </button>
            </form>
        </div>
    </div>
    <?php if ($query !== '') : ?>
        <h5><?=$this->getTrans('searchResults') ?>: <em><?=$this->escape($query) ?></em></h5>
        <div class="card shadow-sm">
            <div class="list-group list-group-flush">
                <?php if (!empty($results)) : ?>
                    <?php foreach ($results as $topic) : ?>
                        <?php $date = new Date($topic->getDateCreated()); ?>
                        <div class="list-group-item d-flex align-items-center gap-3 p-3">
                            <div class="flex-shrink-0 text-center" style="width:24px">
                                <?php if ($topic->getStatus() == 1) : ?>
                                    <i class="fa-solid fa-lock text-secondary"></i>
                                <?php else : ?>
                                    <i class="fa-solid fa-comments text-primary"></i>
                                <?php endif; ?>
                            </div>
                            <div class="flex-grow-1 min-width-0">
                                <a href="<?=$this->getUrl(['controller' => 'showposts', 'action' => 'index', 'topicid' => $topic->getId()]) ?>" class="fw-semibold text-decoration-none">
                                    <?=$this->escape($topic->getTopicTitle()) ?>
                                </a>
                                <div class="small text-muted">
                                    <?=$this->getTrans('by') ?>
                                    <a href="<?=$this->getUrl(['module' => 'user', 'controller' => 'profil', 'action' => 'index', 'user' => $topic->getAuthor()->getId()]) ?>" class="text-decoration-none"><?=$this->escape($topic->getAuthor()->getName()) ?></a>
                                    · <?=$date->format('d.m.y H:i', true) ?>
                                </div>
                            </div>
                            <div class="d-none d-md-block text-center flex-shrink-0" style="min-width:80px">
                                <div class="small text-muted"><?=$this->getTrans('replies') ?></div>
                                <div class="fw-bold"><?=$topic->getCountPosts() - 1 ?></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else : ?>
                    <div class="list-group-item text-center text-muted p-4">
                        <i class="fa-solid fa-search fa-2x mb-2 d-block"></i>
                        <?=$this->getTrans('noSearchResults') ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
</div>
