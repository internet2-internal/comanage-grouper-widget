<!--nocache-->
<?php $this->extend('/GrouperGroups/base'); ?>
<?php $this->Html->addCrumb(_txt('pl.grouperlite.nav.memberships')); ?>
<?php echo $this->element('GrouperLite.Components/navigation-groups', array('active' => 'groupmember')); ?>
<?php echo $this->element('GrouperLite.Components/search', array('active' => 'groupmember')); ?>

<?php echo $this->element('GrouperLite.Components/vue-table', array(
    'groupData' => json_encode(array(
        'adhoc' => $groupmemberships,
        'working' => $wgmemberships
    )),
    'treatAsOwner' => $isuserowner === 'T' ? 'true' : 'false',
    'columns' => json_encode(array(
        array('value' => 'name', 'label' => _txt('pl.grouperlite.table.name')),
        array('value' => 'role', 'label' => _txt('pl.grouperlite.table.role')),
        array('value' => 'description', 'label' => _txt('pl.grouperlite.table.description')),
        array('value' => 'action', 'label' => _txt('pl.grouperlite.table.action')),
    )),
    'collapsed' => $config['defaultCollapse'] === 'collapsed' ? true : false,
    'optAction' => "leavegroup",
    'actionUrl' => $this->Html->url([
        'controller' => 'grouper_groups', 'action' => 'leavegroup'
    ]),
    'members' => true,
    'addSubscribers' => true,
)); ?>
<?php if (count($groupmemberships) < 1 && count($wgmemberships) < 1) : ?>
    <div class="alert alert-info">
        <p class="lead mb-0 text-center"><?php echo _txt('pl.grouperlite.groups.zero-state'); ?></p>
    </div>
<?php endif; ?>

<!--/nocache-->