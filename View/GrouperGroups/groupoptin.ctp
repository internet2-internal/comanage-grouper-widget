<?php $this->extend('/GrouperGroups/base'); ?>
<?php $this->Html->addCrumb(_txt('pl.grouperlite.nav.groups-can-join')); ?>
<?php echo $this->element('GrouperLite.Components/navigation-groups', array('active' => 'groupoptin')); ?>
<?php echo $this->element('GrouperLite.Components/search', array('active' => 'groupoptin')); ?>
<div class="">
    <?php print $this->element("pagination", array(
        'goto' => false,
        'limit' => false,
        'numbers' => false,
        'counter' => true,
        'class' => 'counter'
    )); ?>
    <table class="table table-striped w-100">
        <thead>
            <tr>
                <th class="group name"><?php echo _txt('pl.grouperlite.table.name'); ?></th>
                <th class="group description"><?php echo _txt('pl.grouperlite.table.description'); ?></th>
                <th class="group action text-center"><?php echo _txt('pl.grouperlite.table.action'); ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($groupergroupoptin as $group) : ?>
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
                        <?php echo $this->element('GrouperLite.Components/optAction', array(
                            'member' => $group['member'],
                            'action' => 'joingroup',
                            'group' => $group['name']
                        )); ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <th colspan="5">
                    <?php print $this->element("pagination", array(
                        'goto' => false,
                        'limit' => true,
                        'numbers' => true,
                        'counter' => false
                    )); ?>
                </th>
            </tr>
        </tfoot>
    </table>
</div>