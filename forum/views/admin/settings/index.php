<?php

/** @var \Ilch\View $this */
?>
<h1><?=$this->getTrans('settings') ?></h1>
<form method="POST">
    <?=$this->getTokenField() ?>
    <div class="row mb-3">
        <label for="threadsPerPageInput" class="col-xl-2 col-form-label">
            <?=$this->getTrans('threadsPerPage') ?>:
        </label>
        <div class="col-xl-1">
            <input type="number"
                   class="form-control"
                   id="threadsPerPageInput"
                   name="threadsPerPage"
                   min="1"
                   value="<?=$this->escape($this->get('threadsPerPage')) ?>" />
        </div>
    </div>
    <div class="row mb-3">
        <label for="postsPerPageInput" class="col-xl-2 col-form-label">
            <?=$this->getTrans('postsPerPage') ?>:
        </label>
        <div class="col-xl-1">
            <input type="number"
                   class="form-control"
                   id="postsPerPageInput"
                   name="postsPerPage"
                   min="1"
                   value="<?=$this->escape($this->get('postsPerPage')) ?>" />
        </div>
    </div>
    <div class="row mb-3">
        <label for="floodIntervalInput" class="col-xl-2 col-form-label">
            <?=$this->getTrans('floodInterval') ?>:
        </label>
        <div class="col-xl-1">
            <input type="number"
                   class="form-control"
                   id="floodIntervalInput"
                   name="floodInterval"
                   min="0"
                   value="<?=$this->escape($this->get('floodInterval')) ?>" />
        </div>
    </div>
    <div class="row mb-3">
        <label for="excludeFloodProtection" class="col-xl-2 col-form-label">
            <?=$this->getTrans('excludeFloodProtection') ?>:
        </label>
        <div class="col-xl-4">
            <select class="choices-select form-control"
                    id="excludeFloodProtection"
                    name="groups[]"
                    data-placeholder="<?=$this->getTrans('excludeFloodProtection') ?>"
                    multiple>
                <?php
                /** @var \Modules\User\Models\Group $group */
                foreach ($this->get('groupList') as $group) {
                    ?>
                    <option value="<?=$group->getId() ?>"
                        <?php
                        foreach ($this->get('excludeFloodProtection') as $assignedGroup) {
                            if ($group->getId() == $assignedGroup) {
                                echo 'selected="selected"';
                                break;
                            }
                        } ?>>
                        <?=$this->escape($group->getName()) ?>
                    </option>
                    <?php
                }
                ?>
            </select>
        </div>
    </div>
    <div class="row mb-3">
        <div class="col-xl-2 col-form-label">
            <?=$this->getTrans('postVoting') ?>:
        </div>
        <div class="col-xl-4">
            <div class="flipswitch">
                <input type="radio" class="flipswitch-input" id="postVoting-on" name="postVoting" value="1" <?=($this->get('postVoting') == '1') ? 'checked="checked"' : '' ?> />
                <label for="postVoting-on" class="flipswitch-label flipswitch-label-on"><?=$this->getTrans('on') ?></label>
                <input type="radio" class="flipswitch-input" id="postVoting-off" name="postVoting" value="0" <?=($this->get('postVoting') != '1') ? 'checked="checked"' : '' ?> />
                <label for="postVoting-off" class="flipswitch-label flipswitch-label-off"><?=$this->getTrans('off') ?></label>
                <span class="flipswitch-selection"></span>
            </div>
        </div>
    </div>
    <div class="row mb-3">
        <div class="col-xl-2 col-form-label">
            <?=$this->getTrans('topicSubscription') ?>:
        </div>
        <div class="col-xl-4">
            <div class="flipswitch">
                <input type="radio" class="flipswitch-input" id="topicSubscription-on" name="topicSubscription" value="1" <?=($this->get('topicSubscription') == '1') ? 'checked="checked"' : '' ?> />
                <label for="topicSubscription-on" class="flipswitch-label flipswitch-label-on"><?=$this->getTrans('on') ?></label>
                <input type="radio" class="flipswitch-input" id="topicSubscription-off" name="topicSubscription" value="0" <?=($this->get('topicSubscription') != '1') ? 'checked="checked"' : '' ?> />
                <label for="topicSubscription-off" class="flipswitch-label flipswitch-label-off"><?=$this->getTrans('off') ?></label>
                <span class="flipswitch-selection"></span>
            </div>
        </div>
    </div>
    <div class="row mb-3">
        <div class="col-xl-2 col-form-label">
            <?=$this->getTrans('DESCPostorder') ?>:
        </div>
        <div class="col-xl-4">
            <div class="flipswitch">
                <input type="radio" class="flipswitch-input" id="DESCPostorder-on" name="DESCPostorder" value="1" <?=($this->get('DESCPostorder') == '1') ? 'checked="checked"' : '' ?> />
                <label for="DESCPostorder-on" class="flipswitch-label flipswitch-label-on"><?=$this->getTrans('on') ?></label>
                <input type="radio" class="flipswitch-input" id="DESCPostorder-off" name="DESCPostorder" value="0" <?=($this->get('DESCPostorder') != '1') ? 'checked="checked"' : '' ?> />
                <label for="DESCPostorder-off" class="flipswitch-label flipswitch-label-off"><?=$this->getTrans('off') ?></label>
                <span class="flipswitch-selection"></span>
            </div>
        </div>
    </div>
    <h2><?=$this->getTrans('boxSettings') ?></h2>
    <div class="row mb-3">
        <label for="boxForumLimit" class="col-xl-2 col-form-label">
            <?=$this->getTrans('boxForumLimit') ?>
        </label>
        <div class="col-xl-1">
            <input type="number"
                   class="form-control"
                   id="boxForumLimit"
                   name="boxForumLimit"
                   min="1"
                   value="<?=($this->get('boxForumLimit') != '') ? $this->escape($this->get('boxForumLimit')) : 5 ?>" />
        </div>
    </div>
    <h2><?=$this->getTrans('reportSettings') ?></h2>
    <div class="row mb-3">
        <div class="col-xl-2 col-form-label">
            <?=$this->getTrans('reportingPosts') ?>:
        </div>
        <div class="col-xl-4">
            <div class="flipswitch">
                <input type="radio" class="flipswitch-input" id="reportingPosts-on" name="reportingPosts" value="1" <?=($this->get('reportingPosts') == '1') ? 'checked="checked"' : '' ?> />
                <label for="reportingPosts-on" class="flipswitch-label flipswitch-label-on"><?=$this->getTrans('on') ?></label>
                <input type="radio" class="flipswitch-input" id="reportingPosts-off" name="reportingPosts" value="0" <?=($this->get('reportingPosts') != '1') ? 'checked="checked"' : '' ?> />
                <label for="reportingPosts-off" class="flipswitch-label flipswitch-label-off"><?=$this->getTrans('off') ?></label>
                <span class="flipswitch-selection"></span>
            </div>
        </div>
    </div>
    <div class="row mb-3">
        <div class="col-xl-2 col-form-label">
            <?=$this->getTrans('reportNotificationEMail') ?>:
        </div>
        <div class="col-xl-4">
            <div class="flipswitch">
                <input type="radio" class="flipswitch-input" id="reportNotificationEMail-on" name="reportNotificationEMail" value="1" <?=($this->get('reportNotificationEMail') == '1') ? 'checked="checked"' : '' ?> />
                <label for="reportNotificationEMail-on" class="flipswitch-label flipswitch-label-on"><?=$this->getTrans('on') ?></label>
                <input type="radio" class="flipswitch-input" id="reportNotificationEMail-off" name="reportNotificationEMail" value="0" <?=($this->get('reportNotificationEMail') != '1') ? 'checked="checked"' : '' ?> />
                <label for="reportNotificationEMail-off" class="flipswitch-label flipswitch-label-off"><?=$this->getTrans('off') ?></label>
                <span class="flipswitch-selection"></span>
            </div>
        </div>
    </div>
    <h2><?=$this->getTrans('iconSettings') ?></h2>
    <p class="text-muted small"><?=$this->getTrans('iconSettingsHint') ?></p>
    <?php
    $colorOptions = ['text-primary','text-secondary','text-muted','text-success','text-danger','text-warning','text-info','text-light','text-dark','text-white'];
    $iconCfg = [
        ['classKey' => 'forum_icon_new_class',   'colorKey' => 'forum_icon_new_color',          'label' => 'iconNew',         'showClass' => true],
        ['classKey' => 'forum_icon_read_class',  'colorKey' => 'forum_icon_read_color',         'label' => 'iconRead',        'showClass' => true],
        ['classKey' => 'forum_icon_locked_class','colorKey' => 'forum_icon_locked_color',       'label' => 'iconLocked',      'showClass' => true],
        ['classKey' => 'forum_icon_locked_class','colorKey' => 'forum_icon_locked_unread_color','label' => 'iconLockedUnread','showClass' => false],
    ];
    foreach ($iconCfg as $cfg) :
        $classVal = (string)($this->get($cfg['classKey']) ?: 'fa-solid fa-comments');
        $colorVal = (string)($this->get($cfg['colorKey']) ?: 'text-muted');
    ?>
        <div class="row mb-3 align-items-center">
            <label class="col-xl-2 col-form-label"><?=$this->getTrans($cfg['label']) ?></label>
            <div class="col-xl-5 d-flex align-items-center gap-2">
                <?php if ($cfg['showClass']) : ?>
                    <input type="text" class="form-control form-control-sm" name="<?=$cfg['classKey'] ?>"
                           value="<?=$this->escape($classVal) ?>" placeholder="fa-solid fa-comments" style="max-width:220px;">
                <?php endif; ?>
                <select name="<?=$cfg['colorKey'] ?>" class="form-select form-select-sm" style="max-width:160px;">
                    <?php foreach ($colorOptions as $cls) : ?>
                        <option value="<?=$cls ?>" <?=($colorVal === $cls) ? 'selected' : '' ?>><?=$cls ?></option>
                    <?php endforeach; ?>
                </select>
                <i class="<?=$this->escape($classVal) ?> <?=$this->escape($colorVal) ?> fa-lg"></i>
            </div>
        </div>
    <?php endforeach; ?>
    <?=$this->getSaveBar() ?>
</form>

<script>
    $(document).ready(function() {
        new Choices('#excludeFloodProtection', {
            ...choicesOptions,
            searchEnabled: true
        })
    });
</script>
