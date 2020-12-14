<?php $this->extend('/GrouperGroups/base'); ?>
<?php echo $this->element('Components/navigation', array('active' => 'emaillistsoptin')); ?>
<?php echo $this->element('Components/search', array('active' => 'emaillistsoptin')); ?>
<div class="">
    <table class="table table-striped w-100">
        <thead>
            <tr>
                <th class="group name">Name</th>
                <th class="group descr">Description</th>
                <th class="group status">Status</th>
                <th class="group action">Action</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><?php echo $this->Html->link(
                    isset($group['name']) ? $group['name'] : "No Name",
                    array(
                        'controller' => 'groupergroups',
                        'action' => 'emaillistinfo',
                        '?' => array('groupname' => urlencode($group['name']))
                    )
                ) ?></td>
                <td><?php echo isset($group['description']) ? $group['description'] : "No Description"; ?></td>
                <td><?php echo isset($group['enabled']) && $group['enabled'] === 'T' ? 'Enabled' : 'Disabled'; ?></td>
                <td>
                    <?php echo $this->element('Components/optAction', array(
                        'member' => $group['member'],
                        'action' => $group['member'] ? 'leavegroup' : 'joingroup',
                        'group' => $group['name']
                    )); ?>
                </td>
            </tr>
        </tbody>
    </table>
</div>
