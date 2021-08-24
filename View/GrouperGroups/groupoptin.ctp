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
            <button type="button" class="btn btn-link btn-text collapse-btn fw-bold m-0" data-toggle="collapse" data-target=".collapse-adhoc-group-parent" role="button" aria-expanded="false">
              Ad-hoc groups
              <i class="fa fa-caret-up fa-sm"></i>
            </button>
          </td>
        </tr>
        <?php foreach ($groupoptins as $key => $group) : ?>
          <tr class="collapse collapse-adhoc-group-parent show">
            <td class="pl-3"><a href="<?php echo $this->Html->url(
                                        array(
                                          'controller' => 'grouper_groups',
                                          'action' => 'groupinfo',
                                          '?' => array('groupname' => urlencode($group['name']))
                                        )
                                      ) ?>" title="<?php echo $group['name']; ?>"><?php echo $group['friendlyName'] ?? "No Name"; ?></a>
            </td>
            <td><?php echo $group['description'] ?? _txt('pl.grouperlite.value.descr.zerostate'); ?></td>
            <td>
              <?php echo $this->element('GrouperLite.Components/optAction', array(
                'member' => $group['member'],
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
            <button type="button" class="btn btn-link btn-text collapse-btn fw-bold m-0" data-toggle="collapse" data-target=".collapse-wg-working-group-parent" role="button" aria-expanded="false">
              Working groups
              <i class="fa fa-caret-up fa-sm"></i>
            </button>
          </td>
        </tr>
        <?php foreach ($wgoptins as $i => $wgoptin) : ?>
          <tr class="table- collapse collapse-wg-working-group-parent show">
            <td colspan="<?php echo $numColumns - 2; ?>">
              <span class="h6"><?php echo $wgoptin['WGName'] ?? "No Name"; ?></span>
            </td>
            <td>
              <?php echo $wgoptin['workingDesc'] ?? " "; ?>
            </td>
            <td>
              <?php echo $this->element('GrouperLite.Components/optAction', array(
                'member' => $wgoptin['member'],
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
<?php endif; ?>
<?php if (count($groupoptins) < 1 && count($wgoptins) < 1) : ?>
  <div class="alert alert-info">
    <p class="lead mb-0 text-center"><?php echo _txt('pl.grouperlite.groups.zero-state'); ?></p>
  </div>
<?php endif; ?>