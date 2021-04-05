<?php
$this->extend('/GrouperGroups/base');
$this->Html->addCrumb(_txt('pl.grouperlite.title.groupcreate'));

$model = $this->name;
?>
<hr />
<div class="mt-4">
    <div class="row">
        <div class="col-lg-9 col-xs-12 col-xl-6">
            <div class="create-group">
                <div>Stems coming in are: Id=stem</div>
                <?php foreach($grouperstems as $grouperstem) : ?>
                  <div>Value=<?php echo $grouperstem['name'] ?> Display=<?php echo $grouperstem['displayName'] ?></div>
                <?php endforeach; ?>

                <?php echo $this->Form->create(false, array(
                    'url' => array('controller' => 'grouper_groups', 'action' => 'groupcreate')
                )); ?>
                <?php
                if (!empty($this->plugin)) {
                    if (file_exists(APP . "Plugin/" . $this->plugin . "/View/" . $model . "/groupfields.inc")) {
                        include(APP . "Plugin/" . $this->plugin . "/View/" . $model . "/groupfields.inc");
                    } elseif (file_exists(LOCAL . "Plugin/" . $this->plugin . "/View/" . $model . "/groupfields.inc")) {
                        include(LOCAL . "Plugin/" . $this->plugin . "/View/" . $model . "/groupfields.inc");
                    }
                } else {
                    include(APP . "View/" . $model . "/groupfields.inc");
                }
                ?>
                <?php echo $this->Form->end(); ?>
            </div>
        </div>
    </div>
</div>