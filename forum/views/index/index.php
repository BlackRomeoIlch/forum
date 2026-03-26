<?php

/** @var View $this */

use Ilch\Date;
use Ilch\View;
use Modules\Forum\Mappers\Forum as ForumMapper;
use Modules\Forum\Models\ForumItem;
use Modules\Forum\Models\ForumStatistics;

/** @var ForumItem[]|null $forumItems */
$forumItems = $this->get('forumItems');
/** @var Modules\User\Models\User[] $usersOnlineList */
$usersOnlineList = $this->get('usersOnlineList');
/** @var Modules\User\Models\User[] $usersWhoWasOnline */
$usersWhoWasOnline = $this->get('usersWhoWasOnline');
/** @var int $usersOnline */
$usersOnline = $this->get('usersOnline');
/** @var int $guestOnline */
$guestOnline = $this->get('guestOnline');
/** @var ForumStatistics $forumStatistics */
$forumStatistics = $this->get('forumStatics');
/** @var array $onlineUsersHighestRankedGroup */
$onlineUsersHighestRankedGroup = $this->get('onlineUsersHighestRankedGroup');

/** @var \Modules\User\Models\User $registNewUser */
$registNewUser = $this->get('registNewUser');

/**
 * @param ForumItem $item
 * @param View $obj
 * @param int|null $i
 */
function rec(ForumItem $item, View $obj, ?int $i)
{
    $DESCPostorder = $obj->get('DESCPostorder');
    $postsPerPage = $obj->get('postsPerPage');

    $subItems = $item->getSubItems();
    $topics = $item->getTopics();
    $lastPost = $item->getLastPost();
    $posts = $item->getPosts();
    $adminAccess = null;
    if ($obj->getUser()) {
        $adminAccess = $obj->getUser()->isAdmin();
    }
    $subItemsFalse = false;
    if (!empty($subItems) && ($item->getType() === 0)) {
        foreach ($subItems as $subItem) {
            if ($adminAccess || $subItem->getReadAccess()) {
                $subItemsFalse = true;
            }
        }
    } ?>
    <?php if ($subItemsFalse && $item->getType() === 0) : ?>
        <div class="card-header fw-bold">
            <i class="fa-solid fa-folder me-2 text-secondary"></i>
            <a href="<?=$obj->getUrl(['controller' => 'showcat', 'action' => 'index', 'id' => $item->getId()]) ?>">
                <?=$obj->escape($item->getTitle()) ?>
            </a>
            <?php if ($item->getDesc() != '') : ?>
                <div class="small fw-normal text-muted"><?=$obj->escape($item->getDesc()) ?></div>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <?php if ($adminAccess || $item->getReadAccess()) : ?>
        <?php if ($item->getType() != 0) : ?>
            <?php
            $isUnread = $obj->getUser() && in_array($item->getId(), $obj->get('containsUnreadTopics'));
            ?>
            <div class="d-flex align-items-center p-3 border-bottom gap-3 forum-item">
                <div class="topic-status-icon flex-shrink-0">
                    <?php if ($isUnread) : ?>
                        <i class="<?=$obj->get('iconNewClass') ?> <?=$obj->get('iconNewColor') ?> fa-lg"></i>
                    <?php else : ?>
                        <i class="<?=$obj->get('iconReadClass') ?> <?=$obj->get('iconReadColor') ?> fa-lg"></i>
                    <?php endif; ?>
                </div>
                <div class="flex-grow-1 min-width-0">
                    <div class="fw-bold">
                        <a href="<?=$obj->getUrl(['controller' => 'showtopics', 'action' => 'index', 'forumid' => $item->getId()]) ?>">
                            <?=$item->getTitle() ?>
                        </a>
                    </div>
                    <?php if ($item->getDesc() != '') : ?>
                        <div class="small text-muted"><?=$item->getDesc() ?></div>
                    <?php endif; ?>
                </div>
                <div class="d-none d-md-block text-center text-nowrap small" style="min-width:90px;">
                    <div><?=$obj->getTrans('topics') ?>: <strong><?=$topics ?></strong></div>
                    <div><?=$obj->getTrans('posts') ?>: <strong><?=$posts ?></strong></div>
                </div>
                <div class="d-none d-lg-block small" style="min-width:180px;">
                    <?php if ($lastPost) : ?>
                        <?php
                        /** @var ForumMapper $forumMapper */
                        $forumMapper = $obj->get('forumMapper');
                        $countPosts = $forumMapper->getCountPostsByTopicId($lastPost->getTopicId()); ?>
                        <div class="d-flex align-items-center gap-2">
                            <a href="<?=$obj->getUrl(['module' => 'user', 'controller' => 'profil', 'action' => 'index', 'user' => $lastPost->getAutor()->getId()]) ?>" title="<?=$obj->escape($lastPost->getAutor()->getName()) ?>">
                                <img style="width:32px;height:32px;object-fit:cover;" class="rounded-circle" src="<?=$obj->getBaseUrl($lastPost->getAutor()->getAvatar()) ?>" alt="<?=$obj->escape($lastPost->getAutor()->getName()) ?>">
                            </a>
                            <div class="min-width-0">
                                <a href="<?=$obj->getUrl(['controller' => 'showposts', 'action' => 'index', 'topicid' => $lastPost->getTopicId()]) ?>" class="d-block text-truncate">
                                    <?=$obj->escape($lastPost->getTopicTitle()) ?>
                                </a>
                                <div class="text-muted">
                                    <?=$obj->getTrans('by') ?>
                                    <a href="<?=$obj->getUrl(['module' => 'user', 'controller' => 'profil', 'action' => 'index', 'user' => $lastPost->getAutor()->getId()]) ?>" title="<?=$obj->escape($lastPost->getAutor()->getName()) ?>">
                                        <?=$obj->escape($lastPost->getAutor()->getName()) ?>
                                    </a>
                                    <a href="<?=$obj->getUrl(['controller' => 'showposts', 'action' => 'index', 'topicid' => $lastPost->getTopicId(), 'page' => ($DESCPostorder ? 1 : ceil($countPosts / $postsPerPage))]) ?>#<?=$lastPost->getId() ?>" title="<?=$obj->getTrans('viewLastPost') ?>">
                                        <i class="fa-solid fa-arrow-right text-muted small"></i>
                                    </a>
                                    <br>
                                    <?php $date = new Date($lastPost->getDateCreated()); ?>
                                    <?=$date->format('d.m.y - H:i', true) ?>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    <?php endif; ?>

    <?php
    if (!empty($subItems) && $i == 0) {
        $i++;
        foreach ($subItems as $subItem) {
            rec($subItem, $obj, $i);
        }
    }
}
?>

<link href="<?=$this->getModuleUrl('static/css/forum.css') ?>" rel="stylesheet">
<script src="<?=$this->getModuleUrl('static/js/forum-theme.js') ?>"></script>

<div id="forum">
    <h1>
        <?=$this->getTrans('forum') ?>
        <?php if ($this->getUser()) : ?>
            <a href="<?=$this->getUrl(['controller' => 'index', 'action' => 'markallasread'], null, true) ?>" class="btn btn-sm btn-outline-secondary float-end">
                <i class="fa-solid fa-check-double me-1"></i><?=$this->getTrans('markAllAsRead') ?>
            </a>
        <?php endif; ?>
    </h1>

    <div class="card shadow-sm mb-3">
        <div class="card-body py-2">
            <form method="GET" action="<?=$this->getUrl(['controller' => 'search', 'action' => 'index']) ?>" class="d-flex gap-2">
                <input type="text" name="q" class="form-control form-control-sm" placeholder="<?=$this->getTrans('searchPlaceholder') ?>" minlength="3" required>
                <button type="submit" class="btn btn-sm btn-outline-secondary text-nowrap">
                    <i class="fa-solid fa-magnifying-glass me-1"></i><?=$this->getTrans('search') ?>
                </button>
            </form>
        </div>
    </div>

    <?php foreach ($forumItems as $item) : ?>
        <div class="card mb-3 shadow-sm overflow-hidden">
            <?php rec($item, $this, $i = null) ?>
        </div>
    <?php endforeach; ?>

    <div class="d-flex flex-wrap gap-2 mb-4">
        <a href="<?=$this->getUrl(['controller' => 'showunansweredtopics', 'action' => 'index']) ?>" class="btn btn-sm btn-outline-secondary">
            <i class="fa-solid fa-comment-slash me-1"></i><?=$this->getTrans('showUnansweredTopics') ?>
        </a>
        <?php if ($this->getUser()) : ?>
            <a href="<?=$this->getUrl(['controller' => 'shownewposts', 'action' => 'index']) ?>" class="btn btn-sm btn-outline-secondary">
                <i class="fa-solid fa-star me-1"></i><?=$this->getTrans('showNewPosts') ?>
            </a>
        <?php endif; ?>
        <a href="<?=$this->getUrl(['controller' => 'showactivetopics', 'action' => 'index']) ?>" class="btn btn-sm btn-outline-secondary">
            <i class="fa-solid fa-fire me-1"></i><?=$this->getTrans('showActiveTopics') ?>
        </a>
        <?php if ($this->getUser()) : ?>
            <a href="<?=$this->getUrl(['controller' => 'rememberedposts', 'action' => 'index']) ?>" class="btn btn-sm btn-outline-secondary">
                <i class="fa-solid fa-bookmark me-1"></i><?=$this->getTrans('showRememberedPosts') ?>
            </a>
        <?php endif; ?>
    </div>

    <div class="row g-3">
        <div class="col-md-6">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h5 class="card-title"><i class="fa-solid fa-user me-1"></i><?=$this->getTrans('activeUser') ?></h5>
                    <p class="mb-1">
                        <a href="<?=$this->getUrl(['module' => 'statistic', 'controller' => 'index', 'action' => 'online']) ?>">
                            <span class="badge bg-primary"><?=$usersOnline + $guestOnline ?></span>
                        </a>
                        <?=$this->getTrans('usersOnline') ?> —
                        <?=$this->getTrans('registeredUsers') ?>: <?=$usersOnline ?>,
                        <?=$this->getTrans('guests') ?>: <?=$guestOnline ?>
                    </p>
                    <div class="d-flex flex-wrap gap-1 mt-2">
                        <?php foreach ($usersOnlineList as $user) : ?>
                            <?php if (!empty($onlineUsersHighestRankedGroup[$user->getId()])) : ?>
                                <a href="<?=$this->getUrl(['module' => 'user', 'controller' => 'profil', 'action' => 'index', 'user' => $user->getId()]) ?>"><span class="forum appearance<?=$onlineUsersHighestRankedGroup[$user->getId()] ?>"><?=$this->escape($user->getName()) ?></span></a>
                            <?php else : ?>
                                <a href="<?=$this->getUrl(['module' => 'user', 'controller' => 'profil', 'action' => 'index', 'user' => $user->getId()]) ?>"><?=$this->escape($user->getName()) ?></a>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                    <?php if (!empty($this->get('listGroups'))) : ?>
                        <div class="mt-2 small text-muted">
                            <i class="fa-solid fa-bars me-1"></i><?=$this->getTrans('legend') ?>:
                            <?php
                            /** @var \Modules\User\Models\Group $group */
                            foreach ($this->get('listGroups') as $group) : ?>
                                <?php if ($group->getName() !== 'Guest') : ?>
                                    <span class="forum appearance<?=$group->getId() ?>"><?=$group->getName() ?></span>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h5 class="card-title"><i class="fa-solid fa-chart-pie me-1"></i><?=$this->getTrans('statistics') ?></h5>
                    <ul class="list-unstyled mb-0">
                        <li class="d-flex justify-content-between border-bottom py-1">
                            <span><?=$this->getTrans('totalPosts') ?></span>
                            <strong><?=$forumStatistics->getCountPosts() ?></strong>
                        </li>
                        <li class="d-flex justify-content-between border-bottom py-1">
                            <span><?=$this->getTrans('totalTopics') ?></span>
                            <strong><?=$forumStatistics->getCountTopics() ?></strong>
                        </li>
                        <li class="d-flex justify-content-between border-bottom py-1">
                            <span><?=$this->getTrans('totalMembers') ?></span>
                            <strong><?=$forumStatistics->getCountUsers() ?></strong>
                        </li>
                        <li class="d-flex justify-content-between py-1">
                            <span><?=$this->getTrans('newMember') ?></span>
                            <a href="<?=$this->getUrl(['module' => 'user', 'controller' => 'profil', 'action' => 'index', 'user' => $registNewUser->getId()]) ?>" title="<?=$this->escape($registNewUser->getName()) ?>"><?=$this->escape($registNewUser->getName()) ?></a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title"><i class="fa-solid fa-users me-1"></i><?=$this->getTrans('whoWasHere') ?></h5>
                    <div class="d-flex flex-wrap gap-1">
                        <?php foreach ($usersWhoWasOnline as $user) : ?>
                            <a href="<?=$this->getUrl(['module' => 'user', 'controller' => 'profil', 'action' => 'index', 'user' => $user->getId()]) ?>"><?=$this->escape($user->getName()) ?></a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex gap-3 mt-3 small text-muted">
        <span><i class="<?=$this->get('iconNewClass') ?> <?=$this->get('iconNewColor') ?> me-1"></i><?=$this->getTrans('legendNewPost') ?></span>
        <span><i class="<?=$this->get('iconReadClass') ?> <?=$this->get('iconReadColor') ?> me-1"></i><?=$this->getTrans('legendReadPost') ?></span>
        <span><i class="<?=$this->get('iconLockedClass') ?> <?=$this->get('iconLockedColor') ?> me-1"></i><?=$this->getTrans('legendThreadLocked') ?></span>
    </div>
</div>
