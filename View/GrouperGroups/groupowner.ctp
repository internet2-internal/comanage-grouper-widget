<?php $this->extend('/GrouperGroups/base'); ?>
<?php $this->Html->addCrumb(_txt('pl.grouperlite.nav.groups-presided')); ?>
<?php echo $this->element('Components/navigation-groups', array('active' => 'groupowner')); ?>
<?php echo $this->element('Components/search', array('active' => 'groupowner')); ?>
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
                <th class="group status"><?php echo _txt('pl.grouperlite.table.status'); ?></th>
                <th class="group action text-center"><?php echo _txt('pl.grouperlite.table.action'); ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($groupergroupsowner as $group) : ?>
                <tr>
                    <td><a href="<?php echo $this->Html->url(
                                        array(
                                            'controller' => 'grouper_groups',
                                            'action' => 'groupinfo',
                                            '?' => array('groupname' => urlencode($group['name']))
                                        )
                                    ) ?>" title="<?php echo $group['name']; ?>"><?php echo isset($group['friendlyName']) ? $group['friendlyName'] : "No Name"; ?></a></td>
                    <td><?php echo isset($group['description']) ? $group['description'] : "No Description"; ?></td>
                    <td><?php echo isset($group['enabled']) && $group['enabled'] === 'T' ? 'Enabled' : 'Disabled'; ?></td>
                    <td class="text-center">
                        <span class="d-flex flex-column flex-lg-row justify-content-between align-items-center">
                            <button class="btn btn-grouper btn btn-primary btn btn-block" disabled>
                                <?php echo _txt('pl.grouperlite.action.edit-group'); ?> &nbsp;
                                <i class="fa fa-pencil fa-sm"></i>
                            </button>
                            <button class="btn btn-grouper btn btn-danger btn btn-block ml-1 mt-0" disabled>
                                <?php echo _txt('pl.grouperlite.action.disable-group'); ?> &nbsp;
                                <i class="fa fa-ban fa-sm"></i>
                            </button>
                        </span>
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

<?php if (count($groupergroupsowner) > 0) : ?>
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
                    <th class="group status"><?php echo _txt('pl.grouperlite.table.status'); ?></th>
                    <th class="group action text-center"><?php echo _txt('pl.grouperlite.table.action'); ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($groupergroupsowner as $group) : ?>
                    <tr>
                        <td><a href="<?php echo $this->Html->url(
                                            array(
                                                'controller' => 'grouper_groups',
                                                'action' => 'groupinfo',
                                                '?' => array('groupname' => urlencode($group['name']))
                                            )
                                        ) ?>" title="<?php echo $group['name']; ?>"><?php echo isset($group['friendlyName']) ? $group['friendlyName'] : "No Name"; ?></a></td>
                        <td><?php echo isset($group['description']) ? $group['description'] : "No Description"; ?></td>
                        <td><?php echo isset($group['enabled']) && $group['enabled'] === 'T' ? 'Enabled' : 'Disabled'; ?></td>
                        <td class="text-center">
                            <span class="d-flex flex-column flex-lg-row justify-content-between align-items-center">
                                <button class="btn btn-grouper btn btn-primary btn btn-block" disabled>
                                    <?php echo _txt('pl.grouperlite.action.edit-group'); ?> &nbsp;
                                    <i class="fa fa-pencil fa-sm"></i>
                                </button>
                                <button class="btn btn-grouper btn btn-danger btn btn-block ml-1 mt-0" disabled>
                                    <?php echo _txt('pl.grouperlite.action.disable-group'); ?> &nbsp;
                                    <i class="fa fa-ban fa-sm"></i>
                                </button>
                            </span>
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
<?php if (count($groupergroupsowner) < 1) : ?>
    <div class="alert alert-info">
        <p class="lead mb-0 text-center"><?php echo _txt('pl.grouperlite.groups.zero-state'); ?></p>
    </div>
<?php endif; ?>