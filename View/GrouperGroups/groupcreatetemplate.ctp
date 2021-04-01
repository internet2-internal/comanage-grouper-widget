<?php
$this->extend('/GrouperGroups/base');
$this->Html->addCrumb(_txt('pl.grouperlite.title.templatecreate'));

$model = $this->name;
?>
<hr />
<div class="mt-4">
    <div class="row">
        <div class="col-lg-9 col-xs-12 col-xl-8">
            <div class="create-group">
                <?php echo $this->Form->create(false, array(
                    'url' => array('controller' => 'grouper_groups', 'action' => 'groupcreatetemplate')
                )); ?>
                <?php
                if (!empty($this->plugin)) {
                    if (file_exists(APP . "Plugin/" . $this->plugin . "/View/" . $model . "/templatefields.inc")) {
                        include(APP . "Plugin/" . $this->plugin . "/View/" . $model . "/templatefields.inc");
                    } elseif (file_exists(LOCAL . "Plugin/" . $this->plugin . "/View/" . $model . "/templatefields.inc")) {
                        include(LOCAL . "Plugin/" . $this->plugin . "/View/" . $model . "/templatefields.inc");
                    }
                } else {
                    include(APP . "View/" . $model . "/templatefields.inc");
                }
                ?>
                <?php echo $this->Form->end(); ?>
            </div>
        </div>
    </div>
</div>
