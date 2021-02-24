<?php $this->extend('/GrouperGroups/base'); ?>
<?php $this->Html->addCrumb('Email lists I manage'); ?>
<?php echo $this->element('Components/navigation-emaillists', array('active' => 'emaillistsmanage', 'create' => true)); ?>
<?php echo $this->element('Components/search', array('active' => 'emaillistsmanaged')); ?>
<div class="">
    <table class="table table-striped w-100">
        <thead>
            <tr>
                <th class="group name"><?php echo _txt('pl.grouperlite.table.name'); ?></th>
                <th class="group description"><?php echo _txt('pl.grouperlite.table.description'); ?></th>
                <th class="group groups"><?php echo _txt('pl.grouperlite.table.groups'); ?></th>
                <th class="group groups"><?php echo _txt('pl.grouperlite.table.open'); ?></th>
                <th class="group action text-center"><?php echo _txt('pl.grouperlite.table.action'); ?></th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><?php echo $this->Html->link(
                        isset($group['name']) ? $group['domain'] . ':' . $group['name'] : "No Name",
                        array(
                            'controller' => 'groupergroups',
                            'action' => 'emaillistinfo',
                            '?' => array('groupname' => urlencode($group['name']))
                        )
                    ) ?></td>
                <td><?php echo isset($group['description']) ? $group['description'] : "No Description"; ?></td>
                <td>
                    <a href="#">Subscribers (10)</a> |
                    <a href="#">Moderators (2)</a> |
                    <a href="#">Owners (1)</a>
                </td>
                <td><?php echo isset($group['open']) && $group['open'] === 'T' ? 'Open' : 'Moderated'; ?></td>
                <td class="text-right">
                    <span class="d-flex flex-column flex-lg-row justify-content-between align-items-center">
                        <button class="btn btn-grouper btn btn-raised btn btn-primary w-50 mr-1">
                            <?php echo _txt('pl.grouperlite.action.edit-group'); ?> &nbsp;
                            <i class="fa fa-pencil fa-sm"></i>
                        </button>
                        <button class="btn btn-grouper btn btn-raised btn btn-danger w-50 ml-1">
                            <?php echo _txt('pl.grouperlite.action.disable-group'); ?> &nbsp;
                            <i class="fa fa-ban fa-sm"></i>
                        </button>
                    </span>
                </td>
            </tr>
        </tbody>
    </table>
</div>