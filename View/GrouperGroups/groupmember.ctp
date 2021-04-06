<?php $this->extend('/GrouperGroups/base'); ?>
<?php $this->Html->addCrumb(_txt('pl.grouperlite.nav.memberships')); ?>
<?php echo $this->element('GrouperLite.Components/navigation-groups', array('active' => 'groupmember')); ?>
<?php echo $this->element('GrouperLite.Components/search', array('active' => 'groupmember')); ?>
<?php if (count($groupergroupmemberships) > 0) : ?>
    <div class="">
        <?php print $this->element("pagination", array(
            'goto' => false,
            'limit' => false,
            'numbers' => false,
            'counter' => true,
            'class' => 'counter'
        )); ?>
        <table class="table table-striped w-100 mb-0">
            <thead>
                <tr>
                    <th class="group name"><?php echo _txt('pl.grouperlite.table.name'); ?></th>
                    <th class="group description"><?php echo _txt('pl.grouperlite.table.description'); ?></th>
                    <th class="group action text-center"><?php echo _txt('pl.grouperlite.table.action'); ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($groupergroupmemberships as $key => $group) : ?>
                    <tr>
                        <td><a href="<?php echo $this->Html->url(
                                            array(
                                                'controller' => 'grouper_groups',
                                                'action' => 'groupinfo',
                                                '?' => array('groupname' => urlencode($group['name']))
                                            )
                                        ) ?>" title="<?php echo $group['name']; ?>"><?php echo isset($group['friendlyName']) ? $group['friendlyName'] : "No Name"; ?></a></td>
                        <td><?php echo isset($group['description']) ? $group['description'] : _txt('pl.grouperlite.value.descr.zerostate'); ?></td>
                        <td>
                            <?php echo $group['optOut'] ? $this->element('GrouperLite.Components/optAction', array(
                                'member' => $group['optOut'],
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
<?php if (count($groupergroupmemberships) < 1) : ?>
    <div class="alert alert-info">
        <p class="lead mb-0 text-center"><?php echo _txt('pl.grouperlite.groups.zero-state'); ?></p>
    </div>
<?php endif; ?>