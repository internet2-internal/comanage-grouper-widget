<?php $this->extend('/GrouperGroups/base'); ?>
<?php $this->Html->addCrumb(_txt('pl.grouperlite.title.emaillists-manage')); ?>
<?php echo $this->element('Components/navigation-emaillists', array('active' => 'emaillistsmanage', 'create' => true)); ?>
<?php echo $this->element('Components/search', array('active' => 'emaillistsmanaged')); ?>

<?php if (count($emailgroups) > 0) : ?>
    <div class="">
        <table class="table table-striped w-100 mb-0">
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
                            isset($group['name']) ? $group['domain'] . ':' . $group['name'] : "--",
                            array(
                                'controller' => 'grouper_groups',
                                'action' => 'emaillistinfo',
                                '?' => array('groupname' => urlencode($group['name']))
                            )
                        ) ?></td>
                    <td><?php echo isset($group['description']) ? $group['description'] : "--"; ?></td>
                    <td>
                        <a href="#"><?php echo _txt('pl.grouperlite.table.user-type-members'); ?> (10)</a> |
                        <a href="#"><?php echo _txt('pl.grouperlite.table.user-type-moderators'); ?> (2)</a> |
                        <a href="#"><?php echo _txt('pl.grouperlite.table.user-type-owners'); ?> (1)</a>
                    </td>
                    <td><?php echo isset($group['open']) && $group['open'] === 'T' ? _txt('pl.grouperlite.table.status-open') : _txt('pl.grouperlite.table.status-moderated'); ?></td>
                    <td class="text-right">
                        <span class="d-flex flex-column flex-lg-row justify-content-center align-items-center">
                            <button class="btn btn-grouper btn btn-raised btn btn-primary w-50 mr-1" disabled>
                                <?php echo _txt('pl.grouperlite.action.edit-group'); ?> &nbsp;
                                <i class="fa fa-pencil fa-sm"></i>
                            </button>
                            <button class="btn btn-grouper btn btn-raised btn btn-danger ml-1 flex-fill" disabled>
                                <?php echo _txt('pl.grouperlite.action.disable-group'); ?> &nbsp;
                                <i class="fa fa-ban fa-sm"></i>
                            </button>
                        </span>
                    </td>
                </tr>
            </tbody>
        </table>
        <?php print $this->element("pagination", array(
            'goto' => false,
            'limit' => true,
            'numbers' => true,
            'counter' => false
        )); ?>
    </div>
<?php endif; ?>
<?php if (count($emailgroups) < 1) : ?>
    <div class="alert alert-info">
        <p class="lead mb-0 text-center"><?php echo _txt('pl.grouperlite.working-groups.zero-state'); ?></p>
    </div>
<?php endif; ?>