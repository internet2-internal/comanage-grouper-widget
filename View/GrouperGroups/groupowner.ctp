<?php $this->extend('/GrouperGroups/base'); ?>
<?php echo $this->element('Components/navigation', array('active' => 'groupowner')); ?>
<?php echo $this->element('Components/search', array('active' => 'groupowner')); ?>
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
        <?php foreach ($groupergroupsowner as $group): ?>
            <tr>
                <td><?php echo $this->Html->link(
                    isset($group['name']) ? $group['name'] : "No Name",
                    array(
                        'controller' => 'groupergroups',
                        'action' => 'groupinfo',
                        '?' => array('groupname' => urlencode($group['name']))
                    ),
                    array(
                        'data-toggle' => 'popover',
                        'data-content' => $this->element('Components/groupproperties', array(
                            'group' => $group
                        )),
                        'data-html' => 'true',
                        'data-trigger' => 'hover',
                        'data-placement' => 'top'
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
        <?php endforeach; ?>
        </tbody>
    </table>
    <script type="text/javascript">
        $(function () {
            $('[data-toggle="popover"]').popover()
        })
    </script>
</div>
