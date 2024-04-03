<?php
// Action Item Element
$vv_act_as_people = $vv_act_as_people ?? [];
?>

<script type="text/javascript">
  function handleActionRedirect(event) {
    event.preventDefault();
    const input = event.target
    input.setAttribute('disabled', '')
    const form = input.closest('Form')
    // Get the current controller
    const url = new URL(window.location)
    let controller = url.pathname.replace('<?= $this->webroot ?>', '')
                                 .replace('grouper_lite_widget/', '')
                                 .replace('grouper_groups/', '')
                                 .split('/')[0]
    // Add the extra named parameter and resubmit the form
    form.action += `/redirect_act:${controller}`
    form.submit();
  }
</script>

<div class="person-item d-inline-flex w-100 justify-content-between align-items-center">
  <div class="cm-ac-item-wrapper w-75">
    <div class="cm-ac-name">
      <a href="<?= $this->webroot ?>co_people/canvas/3054"  class="spin ignore-invalid"><?= $person['label']?></a>
    </div>
    <div class="cm-ac-subitem cm-ac-email">
      <span class="cm-ac-label"><b><?= $person['emailLabel']?></b></span><?= $person['emailShort']?>
    </div>
    <div class="cm-ac-subitem cm-ac-id">
      <span class="cm-ac-label"><b><?= $person['identifierLabel']?></b></span><?= $person['identifierShort']?>
    </div>
  </div>
  <?php
  print $this->Form->create('ActAsPeople', [
    'id' => 'ActAsPeopleDeleteForm' . $person['value'],
    'inputDefaults' => [
      'label' => false,
      'div' => false
    ],
    'url' => [
      'plugin' => 'grouper_lite_widget',
      'controller' => 'act_as_people',
      'action' => 'delete',
      'co' => $vv_coid,
      'glid' => $vv_config['CoGrouperLiteWidget']['id'],
      'act_as_copersonid' => $person['value'],
      'copersonid' => $vv_copersonid
    ],
    'type' => 'delete'
  ]);
  $options = [
    'label' => 'Disable',
    'onclick' => 'javascript:handleActionRedirect(event)',
    'class' => 'btn btn-grouper btn-fit btn-block btn-danger btn-sm m-1 text-nowrap member-del-btn',
  ];
  echo $this->Form->end($options);
  ?>
</div>
