<!--nocache-->
<?php $this->extend('/GrouperGroups/base'); ?>
<?php $this->Html->addCrumb(_txt('pl.grouperlite.nav.groups-presided')); ?>
<?php echo $this->element('Components/navigation-groups', array('active' => 'groupowner')); ?>
<?php echo $this->element('Components/search', array('active' => 'groupowner')); ?>
<?php
$columns = [
  'name' => 'pl.grouperlite.table.name',
  'role' => 'pl.grouperlite.table.role',
  'description' => 'pl.grouperlite.table.description',
  'status' => 'pl.grouperlite.table.status',
  'action' => 'pl.grouperlite.table.action'
];

if ($isuserowner !== 'T') {
  array_splice($columns, 1, 1);
}

$numColumns = count($columns);

$collapsed = $config['defaultCollapse'] === 'collapsed' ? true : false;
?>
<?php if (count($groupsowners) > 0 || count($wgowners) > 0) : ?>
  <div class="grouper-table">
    <?php print $this->element("pagination", array(
      'goto' => false,
      'limit' => false,
      'numbers' => false,
      'counter' => true,
      'class' => 'counter'
    )); ?>
    <table class="table table-bordered w-100 mb-0">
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
            <button type="button" class="btn btn-link btn-text collapse-btn <?php echo $collapsed ? 'collapsed' : ''; ?> fw-bold m-0" data-toggle="collapse" data-target=".collapse-adhoc-group-parent" role="button" aria-expanded="<?php echo $collapsed ? 'false' : 'true'; ?>">
              <?php echo $config['adHocHeading'] ?? 'Ad-hoc groups'; ?>
              <em class="material-icons mt-0" aria-hidden="true"><?php echo $collapsed ? 'arrow_drop_down' : 'arrow_right' ?></em>
            </button>
          </td>
        </tr>
        <?php if (count($groupsowners) < 1) : ?>
          <tr>
            <td colspan="<?php echo $numColumns; ?>">
              You are not a manager of any ad-hoc groups.
            </td>
          </tr>
        <?php endif; ?>
        <?php foreach ($groupsowners as $group) : ?>
          <tr class="<?php echo $collapsed ? 'collapse' : 'show'; ?> collapse-adhoc-group-parent">
            <td class="pl-3">
              <span class="grpr-popover-toggle" data-container="body" data-toggle="popover" data-placement="top" data-content="<?php echo $group['name']; ?>">
                <?php echo $group['friendlyName'] ?? "No Name"; ?>
              </span>
            </td>
            <?php if ($isuserowner === 'T') { ?>
              <td>&mdash;</td>
            <?php } ?>
            <td><?php echo $group['description'] ?? "No Description"; ?></td>
            <td><?php echo isset($group['enabled']) && $group['enabled'] === 'T' ? 'Enabled' : 'Disabled'; ?></td>
            <td class="text-center">
              <span class="d-flex flex-row justify-content-center align-items-center">
                <?php echo $group['optOut'] ? $this->element('GrouperLite.Components/optAction', array(
                  'member' => $group['optOut'],
                  'action' => 'leavegroup',
                  'group' => $group['name'],
                  'idx' => $key
                )) : ''; ?>
                <button class="btn btn-grouper btn-block btn-primary btn-sm m-1 text-nowrap members-btn" data-id="<?php echo urlencode($group['name']) ?>" data-name="<?php echo ($group['friendlyName']); ?>">
                  <?php echo _txt('pl.grouperlite.action.members'); ?> <em class="material-icons mt-0" aria-hidden="true">group</em>
                </button>
                <?php if ($isuserowner === 'T' && $isGrouperVisible === 'T') : ?>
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
                    <em class="material-icons mt-0" aria-hidden="true">link</em>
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
            <button type="button" class="btn btn-link btn-text collapse-btn fw-bold m-0 work-group-heading-btn <?php echo $collapsed ? 'collapsed' : ''; ?>" data-toggle="collapse" data-target=".collapse-wg-working-group-parent" role="button" aria-expanded="<?php echo $collapsed ? 'false' : 'true'; ?>">
              <?php echo $config['wgHeading'] ?? 'Working groups'; ?>
              <em class="material-icons mt-0" aria-hidden="true"><?php echo $collapsed ? 'arrow_drop_down' : 'arrow_right' ?></em>
            </button>
          </td>
        </tr>
        <?php if (!count($wgowners)) : ?>
          <tr class="table-light <?php echo $collapsed ? 'collapse' : 'show'; ?> collapse-wg-working-group-parent">
            <td colspan="<?php echo $numColumns; ?>" class="text-center">None</td>
          </tr>
        <?php endif; ?>
        <?php foreach ($wgowners as $wggroup) : ?>
          <tr class="table-light <?php echo $collapsed ? 'collapse' : 'show'; ?> collapse-wg-working-group-parent">
            <td colspan="<?php echo $numColumns - 3; ?>">
              <button type="button" class="btn btn-link btn-text collapse-btn fw-bold m-0 <?php echo $collapsed ? 'collapsed' : ''; ?>" data-toggle="collapse" data-target=".collapse-wg-<?php echo $wggroup['WGName']; ?>" role="button" aria-expanded="<?php echo $collapsed ? 'false' : 'true'; ?>">
                <?php echo $wggroup['WGShowName'] ?? "No Name"; ?>
                <em class="material-icons mt-0" aria-hidden="true"><?php echo $collapsed ? 'arrow_drop_down' : 'arrow_right' ?></em>
              </button>
            </td>
            <td colspan="2">
              <?php echo $wggroup['workingDesc'] ?? " "; ?>
            </td>
            <td>
              <span class="d-flex flex-row justify-content-center align-items-center">
                <?php echo $wggroup['optOut'] ? $this->element('GrouperLite.Components/optAction', array(
                  'member' => $wggroup['optOut'],
                  'action' => 'leavegroup',
                  'group' => $wggroup['workingGroupId'],
                  'idx' => $key
                )) : ''; ?>
                <button class="btn btn-grouper btn-block btn-primary btn-sm m-1 text-nowrap members-btn" data-id="<?php echo $wggroup['WGName']; ?>" data-name="<?php echo ($wggroup['WGShowName']); ?>">
                  <?php echo _txt('pl.grouperlite.action.members'); ?> <em class="material-icons mt-0" aria-hidden="true">group</em>
                </button>
                <?php if ($isuserowner === 'T' && $isGrouperVisible === 'T') : ?>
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
                    <em class="material-icons mt-0" aria-hidden="true">link</em>
                  </a>
                <?php endif ?>
              </span>
            </td>
          </tr>

          <?php /*foreach ($wgowner['Groups'] as $key => $group) : ?>
            <tr class="<?php echo $collapsed ? 'collapse' : 'show'; ?> collapse-wg-<?php echo $wgowner['WGName']; ?> collapse-wg-working-group" id="collapse-wg-<?php echo $wgowner['WGName'] . '-' . $key; ?>">
              <td class="pl-3"><?php echo $group['WGApp'] ?? "No Name"; ?></td>
              <td><?php echo $group['WGRole'] ?? _txt('pl.grouperlite.value.descr.zerostate'); ?></td>
              <td><?php echo $group['description'] ?? _txt('pl.grouperlite.value.descr.zerostate'); ?></td>
              <td><?php echo isset($group['enabled']) && $group['enabled'] === 'T' ? 'Enabled' : 'Disabled'; ?></td>
              <td class="text-center">
                <span class="d-flex flex-row justify-content-center align-items-center">
                  <?php echo $group['optOut'] ? $this->element('GrouperLite.Components/optAction', array(
                    'member' => $group['optOut'],
                    'action' => 'leavegroup',
                    'group' => $group['name'],
                    'idx' => $key
                  )) : ''; ?>
                  <button class="btn btn-grouper btn-block btn-primary btn-sm m-1 text-nowrap members-btn" data-id="<?php echo urlencode($group['name']) ?>"><?php echo _txt('pl.grouperlite.action.members'); ?> <i class="fa fa-group"></i></button>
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
          <?php endforeach;*/ ?>
          <?php foreach ($wggroup['Groups'] as $key => $group) : ?>
            <tr class="<?php echo $collapsed ? 'collapse' : 'show'; ?> collapse-wg-working-group collapse-wg-<?php echo $wggroup['WGName']; ?>" id="collapse-wg-<?php echo $wggroup['WGName'] . '-' . $key; ?>">
              <td class="pl-3"><?php echo $group['WGApp'] ?? "No Name"; ?></td>
              <?php if ($isuserowner === 'T') : ?>
                <td><?php echo $group['WGRole'] ?? _txt('pl.grouperlite.value.descr.zerostate'); ?></td>
              <?php endif; ?>
              <?php if (strpos($group['WGApp'], '@lists') !== false) : ?>
                <td><?php echo _txt('pl.grouperlite.value.email'); ?></td>
              <?php else : ?>
                <td><?php echo _txt('pl.grouperlite.value.' . strtolower($group['WGApp'])) ?? _txt('pl.grouperlite.value.descr.zerostate'); ?></td>
              <?php endif; ?>
              <td><?php echo isset($group['enabled']) && $group['enabled'] === 'T' ? 'Enabled' : 'Disabled'; ?></td>
              <td></td>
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
  <script>
    $('.grpr-popover-toggle').popover({
      placement: 'top',
      trigger: 'hover'
    });
  </script>
<?php endif; ?>
<?php if (count($groupsowners) < 1 && count($wgowners) < 1) : ?>
  <div class="alert alert-info">
    <p class="lead mb-0 text-center"><?php echo _txt('pl.grouperlite.groups.zero-state'); ?></p>
  </div>
<?php endif; ?>
<?php echo $this->element('Components/subscriberList'); ?>
<!--/nocache-->