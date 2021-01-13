<?php
$this->extend('/GrouperGroups/base');
$this->Html->addCrumb('Create a Group');

$model = $this->name;
?>
<hr />
<div class="mt-4">
    <div class="row">
        <div class="col-lg-9 col-xs-12 col-xl-6">
            <div class="create-group">
                <?php $this->Form->create(false, array(
                    'url' => array('controller' => 'groupergroups', 'action' => 'groupcreate')
                )); ?>
                <?php
                if (!empty($this->plugin)) {
                    if (file_exists(APP . "Plugin/" . $this->plugin . "/View/" . $model . "/fields.inc")) {
                        include(APP . "Plugin/" . $this->plugin . "/View/" . $model . "/fields.inc");
                    } elseif (file_exists(LOCAL . "Plugin/" . $this->plugin . "/View/" . $model . "/fields.inc")) {
                        include(LOCAL . "Plugin/" . $this->plugin . "/View/" . $model . "/fields.inc");
                    }
                } else {
                    include(APP . "View/" . $model . "/fields.inc");
                }
                ?>
                <?php $this->Form->end(); ?>
            </div>
        </div>
    </div>