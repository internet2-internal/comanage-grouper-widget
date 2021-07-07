<?php $this->extend('/GrouperGroups/base'); ?>
<?php $this->Html->addCrumb(_txt('pl.grouperlite.nav.memberships')); ?>
<?php echo $this->element('GrouperLite.Components/navigation-groups', array('active' => 'groupmember')); ?>
<?php echo $this->element('GrouperLite.Components/search', array('active' => 'groupmember')); ?>
<?php
$columns = [
    'name' => 'pl.grouperlite.table.name',
    'role' => 'pl.grouperlite.table.role',
    'description' => 'pl.grouperlite.table.description',
    'action' => 'pl.grouperlite.table.action'
];
$numColumns = count($columns);
?>
<?php if (count($groupmemberships) > 0 || count($wgmemberships) > 0) : ?>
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
                    <?php foreach ($columns as $key => $label) : ?>
                        <th class="group <?php echo $key === 'action' ? $key . ' text-center' : $key; ?>"><?php echo _txt($label); ?></th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td colspan="<?php echo $numColumns; ?>">
                        <p class="lead">Ad-hoc groups</p>
                    </td>
                </tr>
                <?php foreach ($groupmemberships as $key => $group) : ?>
                    <tr>
                        <td class="pl-2"><a href="<?php echo $this->Html->url(
                                                        array(
                                                            'controller' => 'grouper_groups',
                                                            'action' => 'groupinfo',
                                                            '?' => array('groupname' => urlencode($group['name']))
                                                        )
                                                    ) ?>" title="<?php echo $group['name']; ?>"><?php echo $group['friendlyName'] ?? "No Name"; ?></a></td>
                        <td>&mdash;</td>
                        <td><?php echo $group['description'] ?? _txt('pl.grouperlite.value.descr.zerostate'); ?></td>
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
            <tbody>
                <?php foreach ($wgmemberships as $wggroup) : ?>
                    <tr>
                        <td colspan="<?php echo $numColumns; ?>">
                            <p class="lead fw-bold"><?php echo $wggroup['WGName'] ?? "No Name"; ?></p>
                        </td>
                    </tr>
                    <?php foreach ($wggroup['Groups'] as $key => $group) : ?>
                        <tr class="pl-2">
                            <td class="pl-2"><a href="<?php echo $this->Html->url(
                                                            array(
                                                                'controller' => 'grouper_groups',
                                                                'action' => 'groupinfo',
                                                                '?' => array('groupname' => urlencode($group['name']))
                                                            )
                                                        ) ?>" title="<?php echo $group['name']; ?>"><?php echo $group['WGApp'] ?? "No Name"; ?></a></td>
                            <td><?php echo $group['WGRole'] ?? _txt('pl.grouperlite.value.descr.zerostate'); ?></td>
                            <td><?php echo $group['description'] ?? _txt('pl.grouperlite.value.descr.zerostate'); ?></td>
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
<?php if (count($groupmemberships) < 1 && count($wgmemberships) < 1) : ?>
    <div class="alert alert-info">
        <p class="lead mb-0 text-center"><?php echo _txt('pl.grouperlite.groups.zero-state'); ?></p>
    </div>
<?php endif; ?>