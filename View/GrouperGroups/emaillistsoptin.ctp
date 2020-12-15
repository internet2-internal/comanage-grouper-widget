<?php $this->extend('/GrouperGroups/base'); ?>
<?php $this->Html->addCrumb('Email lists I can join'); ?>
<?php echo $this->element('Components/navigation', array('active' => 'emaillistsoptin')); ?>
<?php echo $this->element('Components/search', array('active' => 'emaillistsoptin')); ?>

<?php $this->Html->addCrumb('Group Optin/Optout'); ?>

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
            <tr>
                <td><?php echo $this->Html->link(
                    isset($group['name']) ? $group['name'] : "No Name",
                    array(
                        'controller' => 'groupergroups',
                        'action' => 'emaillistinfo',
                        '?' => array('groupname' => urlencode($group['name']))
                    )
                ) ?></td>
                <td><?php echo isset($group['description']) ? $group['description'] : _txt('pl.grouperlite.value.descr.zerostate'); ?></td>
                <td><?php echo isset($group['enabled']) && $group['enabled'] === 'T' ? _txt('pl.grouperlite.value.enabled') : _txt('pl.grouperlite.value.disabled'); ?></td>
                <td>
                    <button class="btn btn-raised btn-block btn-success" type="submit">
                        <?php echo _txt('pl.grouperlite.action.subscribe') ?>
                        <i class="fa fa-<?php echo $member ? 'user-times' : 'users'; ?> fa-sm"></i>
                    </button>
                </td>
            </tr>
        </tbody>
    </table>
</div>
