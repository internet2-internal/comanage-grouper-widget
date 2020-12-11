<?php $this->extend('/GrouperGroups/base'); ?>
<?php echo $this->element('Components/navigation', array('active' => 'groupoptin')); ?>
<?php echo $this->element('Components/search'); ?>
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
        <?php foreach ($groupergroupoptin as $group): ?>
            <tr>
                <td><?php echo $this->Html->link(
                    isset($group['name']) ? $group['name'] : "No Name",
                    array(
                        'controller' => 'groupergroups',
                        'action' => 'groupinfo',
                        '?' => array('groupname' => urlencode($group['name']))
                    )
                ) ?></td>
                <td><?php echo isset($group['description']) ? $group['description'] : "No Description"; ?></td>
                <td><?php echo isset($group['member']) ? $group['member'] : "False"; ?></td>
                <td>
                    <?php echo $this->element('Components/optAction', array(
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
