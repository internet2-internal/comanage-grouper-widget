<!--nocache-->
<?php $this->extend('/GrouperGroups/base'); ?>
<?php $this->Html->addCrumb(_txt('pl.grouperlite.nav.groups-can-join')); ?>
<?php echo $this->element('GrouperLite.Components/navigation-groups', array('active' => 'groupoptin')); ?>
<?php echo $this->element('GrouperLite.Components/search', array('active' => 'groupoptin')); ?>
<?php
$columns = [
  'name' => 'pl.grouperlite.table.name',
  // 'role' => 'pl.grouperlite.table.role',
  'description' => 'pl.grouperlite.table.description',
  'action' => 'pl.grouperlite.table.action'
];

if ($isuserowner !== 'T') {
  // array_splice($columns, 1, 1);
}

$numColumns = count($columns);

$collapsed = $config['defaultCollapse'] === 'collapsed' ? true : false;

?>
<?php if (count($groupoptins) > 0 || count($wgoptins) > 0) : ?>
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
            <button type="button" class="btn btn-link btn-text collapse-btn <?php echo $collapsed ? 'collapsed' : ''; ?> fw-bold m-0" data-toggle="collapse" data-target=".collapse-adhoc-group-parent" role="button" aria-expanded="<?php echo $collapsed ? 'false' : 'true'; ?>">
              <?php echo $config['adHocHeading'] ?? 'Ad-hoc groups'; ?>
              <em class="material-icons mt-0" aria-hidden="true"><?php echo $collapsed ? 'arrow_drop_down' : 'arrow_right' ?></em>
            </button>
          </td>
        </tr>
        <?php foreach ($groupoptins as $key => $group) : ?>
          <tr class="<?php echo $collapsed ? 'collapse' : 'show'; ?> collapse-adhoc-group-parent">
            <td class="pl-3">
              <span class="grpr-popover-toggle" data-container="body" data-toggle="popover" data-placement="top" data-content="<?php echo $group['name']; ?>">
                <?php echo $group['friendlyName'] ?? "No Name"; ?>
              </span>
            </td>
            <td><?php echo $group['description'] ?? _txt('pl.grouperlite.value.descr.zerostate'); ?></td>
            <td>
              <?php echo $this->element('GrouperLite.Components/optAction', array(
                'member' => false,
                'action' => 'joingroup',
                'group' => $group['name'],
                'idx' => $key
              )); ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
      <tbody>
        <tr class="table-secondary">
          <td colspan="<?php echo $numColumns; ?>">
            <button type="button" class="btn btn-link btn-text collapse-btn <?php echo $collapsed ? 'collapsed' : ''; ?> fw-bold m-0" data-toggle="collapse" data-target=".collapse-wg-working-group-parent" role="button" aria-expanded="<?php echo $collapsed ? 'false' : 'true'; ?>">
              <?php echo $config['wgHeading'] ?? 'Working groups'; ?>
              <em class="material-icons mt-0" aria-hidden="true"><?php echo $collapsed ? 'arrow_drop_down' : 'arrow_right' ?></em>
            </button>
          </td>
        </tr>
        <?php foreach ($wgoptins as $i => $wgoptin) : ?>
          <tr class="<?php echo $collapsed ? 'collapse' : 'show'; ?> collapse-wg-working-group-parent">
            <td colspan="<?php echo $numColumns - 2; ?>">
              <span class="h6"><?php echo $wgoptin['WGShowName'] ?? "No Name"; ?></span>
            </td>
            <td>
              <?php echo $wgoptin['workingDesc'] ?? " "; ?>
            </td>
            <td>
              <?php echo $this->element('GrouperLite.Components/optAction', array(
                'member' => false,
                'action' => 'joingroup',
                'group' => $wgoptin['workingGroupId'],
                'idx' => $key
              )); ?>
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
  <script>
    $('.grpr-popover-toggle').popover({
      placement: 'top',
      trigger: 'hover'
    });
  </script>
<?php endif; ?>
<?php if (count($groupoptins) < 1 && count($wgoptins) < 1) : ?>
  <div class="alert alert-info">
    <p class="lead mb-0 text-center"><?php echo _txt('pl.grouperlite.groups.zero-state'); ?></p>
  </div>
<?php endif; ?>
<!--/nocache-->