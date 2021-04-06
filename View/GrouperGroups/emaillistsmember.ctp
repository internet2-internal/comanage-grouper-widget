<?php $this->extend('/GrouperGroups/base'); ?>
<?php $this->Html->addCrumb(_txt('pl.grouperlite.title.emaillists-member')); ?>
<?php echo $this->element('Components/navigation-emaillists', array('active' => 'emaillistsmember')); ?>
<?php echo $this->element('Components/search', array('active' => 'emaillistsmember')); ?>

<?php if (count($emailgroups) > 0) : ?>
    <div class="">
        <table class="table table-striped w-100 mb-0">
            <thead>
                <tr>
                    <th class="group name"><?php echo _txt('pl.grouperlite.table.name'); ?></th>
                    <th class="group description"><?php echo _txt('pl.grouperlite.table.description'); ?></th>
                    <th class="group action text-center"><?php echo _txt('pl.grouperlite.table.action'); ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($emailgroups as $key => $group) : ?>
                    <tr>
                        <td><?php echo $this->Html->link(

                                isset($group['name']) ? $group['domain'] . ':' . $group['name'] : "No Name",
                                array(
                                    'controller' => 'grouper_groups',
                                    'action' => 'emaillistinfo',
                                    '?' => array('groupname' => urlencode($group['name']))
                                )
                            ) ?></td>
                        <td><?php echo isset($group['description']) ? $group['description'] : _txt('pl.grouperlite.value.descr.zerostate'); ?></td>
                        <td>
                            <?php echo $group['optedin'] ? $this->element('GrouperLite.Components/optAction', array(
                                'member' => $group['optedin'],
                                'action' => 'leavegroup',
                                'group' => $group['name'],
                                'idx' => $key
                            )) : ''; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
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