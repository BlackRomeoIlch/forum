<?php

/** @var \Ilch\View $this */

/** @var \Modules\Forum\Models\ForumItem $cat */
$cat = $this->get('cat');
/** @var \Modules\Forum\Models\ForumTopic $topicpost */
$topicpost = $this->get('topicPost');
/** @var string $postTextAsQuote */
$postTextAsQuote = $this->get('postTextAsQuote');
/** @var \Modules\Forum\Models\ForumItem $forum */
$forum = $this->get('forum');
/** @var string $prefix */
$prefix = $this->get('prefix');
?>

<link href="<?=$this->getModuleUrl('static/css/forum.css') ?>" rel="stylesheet">
<script src="<?=$this->getModuleUrl('static/js/forum-theme.js') ?>"></script>

<div id="forum">
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?=$this->getUrl(['controller' => 'index', 'action' => 'index']) ?>"><?=$this->getTrans('forum') ?></a></li>
            <li class="breadcrumb-item"><a href="<?=$this->getUrl(['controller' => 'showcat', 'action' => 'index', 'id' => $cat->getId()]) ?>"><?=$this->escape($cat->getTitle()) ?></a></li>
            <li class="breadcrumb-item"><a href="<?=$this->getUrl(['controller' => 'showtopics', 'action' => 'index', 'forumid' => $forum->getId()]) ?>"><?=$this->escape($forum->getTitle()) ?></a></li>
            <li class="breadcrumb-item"><a href="<?=$this->getUrl(['controller' => 'showposts', 'action' => 'index', 'topicid' => $this->getRequest()->getParam('topicid')]) ?>"><?=$this->escape($prefix . $topicpost->getTopicTitle()) ?></a></li>
            <li class="breadcrumb-item active"><?=$this->getTrans('newPost') ?></li>
        </ol>
    </nav>
    <div class="card shadow-sm">
        <div class="card-header fw-bold">
            <i class="fa-solid fa-plus me-2"></i><?=$this->getTrans('newPost') ?>
        </div>
        <div class="card-body">
            <form method="POST">
                <?=$this->getTokenField() ?>
                <div class="row mb-3<?=$this->validation()->hasError('text') ? ' has-error' : '' ?>">
                    <div class="col-lg-12">
                        <textarea class="form-control ckeditor"
                                  id="ck_1"
                                  name="text"
                                  toolbar="ilch_html_frontend"><?=(!empty($postTextAsQuote)) ? $this->escape($postTextAsQuote) : $this->originalInput('text') ?></textarea>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-xl-12">
                        <input type="submit"
                               class="btn btn-sm btn-primary"
                               name="saveNewPost"
                               value="<?=$this->getTrans('add') ?>" />
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<?=$this->getDialog('mediaModal', $this->getTrans('media'), '<iframe frameborder="0"></iframe>') ?>
