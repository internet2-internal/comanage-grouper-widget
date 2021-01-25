<?php $this->extend('/GrouperGroups/base'); ?>
<?php $this->Html->addCrumb(_txt('pl.grouperlite.nav.groups-presided')); ?>
<?php echo $this->element('Components/navigation', array('active' => 'groupowner')); ?>
<?php echo $this->element('Components/search', array('active' => 'groupowner')); ?>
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
            <?php foreach ($groupergroupsowner as $group) : ?>
                <tr>
                    <td><?php echo $this->Html->link(
                            isset($group['friendlyName']) ? $group['friendlyName'] : "No Name",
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
                        <span class="d-flex flex-column flex-lg-row justify-content-between align-items-center">
                            <button class="btn btn-raised btn-primary w-50 mr-1">
                                <?php echo _txt('pl.grouperlite.action.edit-group'); ?> &nbsp;
                                <i class="fa fa-edit fa-sm"></i>
                            </button>
                            <button class="btn btn-raised btn-danger w-50 ml-1">
                                <?php echo _txt('pl.grouperlite.action.disable-group'); ?> &nbsp;
                                <i class="fa fa-ban fa-sm"></i>
                            </button>
                        </span>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <script type="text/javascript">
        $(function() {
            $('[data-toggle="popover"]').popover()
        })
    </script>
</div>