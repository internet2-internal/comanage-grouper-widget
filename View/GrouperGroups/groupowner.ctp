<!--nocache-->
<?php $this->extend('/GrouperGroups/base'); ?>
<?php $this->Html->addCrumb(_txt('pl.grouperlite.nav.groups-presided')); ?>
<?php echo $this->element('Components/navigation-groups', array('active' => 'groupowner')); ?>
<?php echo $this->element('Components/search', array('active' => 'groupowner')); ?>
<?php
$columns = array(
    array('value' => 'name', 'label' => _txt('pl.grouperlite.table.name')),
    array('value' => 'role', 'label' => _txt('pl.grouperlite.table.role')),
    array('value' => 'description', 'label' => _txt('pl.grouperlite.table.description')),
    array('value' => 'status', 'label' => _txt('pl.grouperlite.table.status')),
    array('value' => 'action', 'label' => _txt('pl.grouperlite.table.action')),
);

if ($vv_is_user_owner !== 'T') {
  array_splice($columns, 1, 1);
}
?>

<?php echo $this->element('GrouperLiteWidget.Components/vue-table', array(
    'groupData' => json_encode(array(
        'adhoc' => $groupsowners,
        'working' => array()
    )),
    'treatAsOwner' => $vv_is_user_owner === 'T' ? 'true' : 'false',
    'columns' => json_encode($columns),
    'addSubscribers' => true,
    'members' => true
)); ?>


<?php if (count($groupsowners) < 1) : ?>
  <div class="alert alert-info">
    <p class="lead mb-0 text-center"><?php echo _txt('pl.grouperlite.groups.zero-state'); ?></p>
  </div>
<?php endif; ?>
<!--/nocache-->