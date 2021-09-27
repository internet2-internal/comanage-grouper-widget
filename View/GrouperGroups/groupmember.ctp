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

if ($isuserowner !== 'T') {
    array_splice($columns, 1, 1);
}

$numColumns = count($columns);
?>
<?php if (count($groupmemberships) > 0 || count($wgmemberships) > 0) : ?>
    <div class="grouper-table">
        <?php print $this->element("pagination", array(
            'goto' => false,
            'limit' => false,
            'numbers' => false,
            'counter' => true,
            'class' => 'counter'
        )); ?>
        <table class="table w-100 mb-0">
            <thead>
                <tr>
                    <?php foreach ($columns as $key => $label) : ?>
                        <th class="group <?php echo $key === 'action' ? $key . ' text-center' : $key; ?>"><?php echo _txt($label); ?></th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
                <tr class="table-secondary">
                    <td colspan="<?php echo $numColumns; ?>">
                        <button type="button" class="btn btn-link btn-text collapse-btn collapsed fw-bold m-0" data-toggle="collapse" data-target=".collapse-adhoc-group-parent" role="button" aria-expanded="false">
                            Ad-hoc groups
                            <i class="fa fa-caret-right fa-sm"></i>
                        </button>
                    </td>
                </tr>
                <?php foreach ($groupmemberships as $key => $group) : ?>
                    <tr class="collapse collapse-adhoc-group-parent">
                        <td class="pl-3">
                            <a href="<?php echo $this->Html->url(
                                            array(
                                                'controller' => 'grouper_groups',
                                                'action' => 'groupinfo',
                                                '?' => array('groupname' => urlencode($group['name']))
                                            )
                                        ) ?>" title="<?php echo $group['name']; ?>">
                                <?php echo $group['friendlyName'] ?? "No Name"; ?>
                            </a>
                        </td>
                        <?php if ($isuserowner === 'T') { ?>
                            <td>&mdash;</td>
                        <?php } ?>
                        <td><?php echo $group['description'] ?? _txt('pl.grouperlite.value.descr.zerostate'); ?></td>
                        <td>
                            <span class="btn-group d-flex flex-row justify-content-center align-items-center">
                                <?php echo $group['optOut'] ? $this->element('GrouperLite.Components/optAction', array(
                                    'member' => $group['optOut'],
                                    'action' => 'leavegroup',
                                    'group' => $group['name'],
                                    'idx' => $key
                                )) : ''; ?>
                                <button class="btn btn-grouper btn-block btn-primary btn-sm my-1 text-nowrap members-btn"
                                    data-id="<?php echo urlencode($group['name']); ?>"><?php echo _txt('pl.grouperlite.action.members'); ?> <i class="fa fa-group"></i></button>
                                <?php if ($isuserowner === 'T') : ?>
                                    <?php
                                    $baseUrl = $grouperbaseurl;
                                    $path = '/grouper/grouperUi/app/UiV2Main.index';
                                    $groupOperation = '?operation=UiV2Group.viewGroup&groupId=';
                                    $groupUrlBase = $baseUrl . $path . $groupOperation;
                                    $attrOperation = '?operation=UiV2AttributeDefName.viewAttributeDefName&attributeDefNameId=';
                                    $attrUrlBase = $baseUrl . $path . $attrOperation;
                                    ?>
                                    <a href="<?php echo $groupUrlBase . $group['uuid']; ?>" class="btn btn-grouper btn-block btn-sm btn-success mt-0 text-nowrap" target="_blank" role="button">
                                        <?php echo _txt('pl.grouperlite.action.grouper'); ?> &nbsp;
                                        <i class="fa fa-external-link"></i>
                                    </a>
                                <?php endif ?>
                            </span>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tbody>
                <tr class="table-secondary">
                    <td colspan="<?php echo $numColumns; ?>">
                        <button type="button" class="btn btn-link btn-text collapse-btn fw-bold m-0" data-toggle="collapse" data-target=".collapse-wg-working-group-parent" role="button" aria-expanded="false">
                            Working groups
                            <i class="fa fa-caret-down fa-sm"></i>
                        </button>
                    </td>
                </tr>
                <?php foreach ($wgmemberships as $wggroup) : ?>
                    <tr class="table-light collapse collapse-wg-working-group-parent show">
                        <td colspan="<?php echo $numColumns - 2; ?>">
                            <button type="button" class="btn btn-link btn-text collapse-btn fw-bold m-0 collapsed" data-toggle="collapse" data-target=".collapse-wg-<?php echo $wggroup['WGName']; ?>" role="button" aria-expanded="false">
                                <?php echo $wggroup['WGName'] ?? "No Name"; ?>
                                <i class="fa fa-caret-right fa-sm"></i>
                            </button>
                        </td>
                        <td>
                            <?php echo $wggroup['workingDesc'] ?? " "; ?>
                        </td>
                        <td>
                            <span class="btn-group d-flex flex-row justify-content-center align-items-center">
                                <?php echo $wggroup['optOut'] ? $this->element('GrouperLite.Components/optAction', array(
                                    'member' => $wggroup['optOut'],
                                    'action' => 'leavegroup',
                                    'group' => $wggroup['workingGroupId'],
                                    'idx' => $key
                                )) : ''; ?>
                                <button class="btn btn-grouper btn-block btn-primary btn-sm my-1 text-nowrap members-btn" data-id="<?php echo $wggroup['WGName']; ?>">
                                    <?php echo _txt('pl.grouperlite.action.members'); ?> <i class="fa fa-group"></i>
                                </button>
                                <?php if ($isuserowner === 'T') : ?>
                                    <?php
                                    $baseUrl = $grouperbaseurl;
                                    $path = '/grouper/grouperUi/app/UiV2Main.index';
                                    $groupOperation = '?operation=UiV2Group.viewGroup&groupId=';
                                    $groupUrlBase = $baseUrl . $path . $groupOperation;
                                    $attrOperation = '?operation=UiV2AttributeDefName.viewAttributeDefName&attributeDefNameId=';
                                    $attrUrlBase = $baseUrl . $path . $attrOperation;
                                    ?>
                                    <a href="<?php echo $groupUrlBase . $wggroup['workingGroupUUID']; ?>" class="btn btn-grouper btn-block btn-sm btn-success mt-0 text-nowrap" target="_blank" role="button">
                                        <?php echo _txt('pl.grouperlite.action.grouper'); ?> &nbsp;
                                        <i class="fa fa-external-link"></i>
                                    </a>
                                <?php endif ?>
                            </span>
                        </td>
                    </tr>
                    <?php foreach ($wggroup['Groups'] as $key => $group) : ?>
                        <tr class="collapse collapse-wg-<?php echo $wggroup['WGName']; ?>" id="collapse-wg-<?php echo $wggroup['WGName'] . '-' . $key; ?>">
                            <td class="pl-3">
                                <a href="<?php echo $this->Html->url(
                                                array(
                                                    'controller' => 'grouper_groups',
                                                    'action' => 'groupinfo',
                                                    '?' => array('groupname' => urlencode($group['name']))
                                                )
                                            ) ?>" title="<?php echo $group['name']; ?>">
                                    <?php echo $group['WGApp'] ?? "No Name"; ?></a>
                            </td>
                            <?php if ($isuserowner === 'T') : ?>
                                <td><?php echo $group['WGRole'] ?? _txt('pl.grouperlite.value.descr.zerostate'); ?></td>
                            <?php endif; ?>
                            <?php if (strpos($group['WGApp'], '@lists') !== false) : ?>
                                <td><?php echo _txt('pl.grouperlite.value.email'); ?></td>
                            <?php else : ?>
                                <td><?php echo _txt('pl.grouperlite.value.' . $group['WGApp']) ?? _txt('pl.grouperlite.value.descr.zerostate'); ?></td>
                            <?php endif; ?>
                            <td>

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
<?php echo $this->element('Components/subscriberList'); ?>