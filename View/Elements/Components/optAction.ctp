<?php echo $this->Form->create(false, array(
  'url' => array('controller' => 'grouper_groups', 'action' => $action),
  'class' => 'd-flex justify-content-center'
)); ?>
<?php print $this->Form->hidden('GroupName', array('default' => $group)); ?>
<button class="btn btn-block btn-<?php echo $member ? 'danger' : 'success'; ?>" type="submit">
    <?php echo $member ? _txt('pl.grouperlite.action.leave') : _txt('pl.grouperlite.action.join') ?> &nbsp;
    <i class="fa fa-<?php echo $member ? 'user-times' : 'users'; ?> fa-sm"></i>
</button>
<?php echo $this->Form->end(); ?>