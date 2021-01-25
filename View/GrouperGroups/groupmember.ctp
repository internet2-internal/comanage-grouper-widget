<?php $this->extend('/GrouperGroups/base'); ?>
<?php $this->Html->addCrumb(_txt('pl.grouperlite.nav.memberships')); ?>
<?php echo $this->element('GrouperLite.Components/navigation', array('active' => 'groupmember')); ?>
<?php echo $this->element('GrouperLite.Components/search', array('active' => 'groupmember')); ?>
<div class="">
    <table class="table table-striped w-100">
        <thead>
            <tr>
                <th class="group name"><?php echo _txt('pl.grouperlite.table.name'); ?></th>
                <th class="group description"><?php echo _txt('pl.grouperlite.table.description'); ?></th>
                <th class="group status"><?php echo _txt('pl.grouperlite.table.status'); ?></th>
                <th class="group action"><?php echo _txt('pl.grouperlite.table.action'); ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($groupergroupmemberships as $group) : ?>
                <tr>
                    <td><?php echo $this->Html->link(
                            isset($group['friendlyName']) ? $group['friendlyName'] : "No Name",
                            array(
                                'controller' => 'groupergroups',
                                'action' => 'groupinfo',
                                '?' => array('groupname' => urlencode($group['name']))
                            )
                        ) ?></td>
                    <td><?php echo isset($group['description']) ? $group['description'] : _txt('pl.grouperlite.value.descr.zerostate'); ?></td>
                    <td><?php echo isset($group['enabled']) && $group['enabled'] === 'T' ? _txt('pl.grouperlite.value.enabled') : _txt('pl.grouperlite.value.disabled'); ?></td>
                    <td>
                        <?php echo $this->element('GrouperLite.Components/optAction', array(
                            'member' => $group['member'],
                            'action' => $group['member'] ? 'leavegroup' : 'joingroup',
                            'group' => $group['name']
                        )); ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>