<!--nocache-->
<?php $this->extend('/GrouperGroups/base'); ?>
<?php $this->Html->addCrumb(_txt('pl.grouperlite.nav.groups-can-join')); ?>
<?php echo $this->element('GrouperLiteWidget.Components/navigation-groups', array('active' => 'groupoptin')); ?>
<?php echo $this->element('GrouperLiteWidget.Components/search', array('active' => 'groupoptin')); ?>
<?php echo $this->element('GrouperLiteWidget.Components/vue-table', array(
    'groupData' => json_encode(array(
        'adhoc' => $groupoptins,
        'working' => array()
    )),
    'treatAsOwner' => false,
    'columns' => json_encode(array(
        array('value' => 'name', 'label' => _txt('pl.grouperlite.table.name')),
        array('value' => 'description', 'label' => _txt('pl.grouperlite.table.description')),
        array('value' => 'action', 'label' => _txt('pl.grouperlite.table.action')),
    )),
    'optAction' => "joingroup",
    'actionUrl' => $this->Html->url([
        'controller' => 'grouper_groups',
        'action' => 'joingroup',
        'co' => $vv_coid,
        'glid' => $vv_config['CoGrouperLiteWidget']['id'],
    ]),
)); ?>
<?php if (count($groupoptins) < 1) : ?>
  <div class="alert alert-info">
    <p class="lead mb-0 text-center"><?php echo _txt('pl.grouperlite.groups.zero-state'); ?></p>
  </div>
<?php endif; ?>