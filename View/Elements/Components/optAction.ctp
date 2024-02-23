<?php echo $this->Form->create(false, array(
  'url' => array('controller' => 'grouper_groups', 'action' => $action),
  'class' => 'd-flex justify-content-center',
  'id' => 'join-group.' . $idx
)); ?>
<?php print $this->Form->hidden('GroupName', array('default' => $group, 'id' => 'groupName.' . $idx)); ?>
<?php print $this->Form->hidden('GroupDisplayName', array('default' => $groupDisplay, 'id' => 'groupDisplayName.' . $idx)); ?>
<button class="btn btn-sm btn-<?php echo $member ? 'danger' : 'success'; ?> btn-block text-nowrap m-1" type="submit">
  <?php echo $member ? _txt('pl.grouperlite.action.leave') : _txt('pl.grouperlite.action.join') ?> &nbsp;
  <em class="material-icons mt-0 ml-1" aria-hidden="true"><?php echo $member ? 'person_off' : 'person'; ?></em>
</button>
<?php echo $this->Form->end(); ?>