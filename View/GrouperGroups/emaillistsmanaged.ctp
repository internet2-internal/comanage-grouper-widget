<?php $this->extend('/GrouperGroups/base'); ?>
<?php echo $this->element('Components/navigation', array('active' => 'emaillistsmanaged', 'create' => true)); ?>
<?php echo $this->element('Components/search', array('active' => 'emaillistsmanaged')); ?>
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
                <td class="text-right">
                    <button class="btn btn-raised btn-primary">
                        Edit Group &nbsp;
                        <i class="fa fa-edit fa-sm"></i>
                    </button>
                    <button class="btn btn-raised btn-danger">
                        Disable Group &nbsp;
                        <i class="fa fa-trash fa-sm"></i>
                    </button>
                </td>
            </tr>
        </tbody>
    </table>
</div>
