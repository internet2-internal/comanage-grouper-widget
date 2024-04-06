<script type="text/javascript">
  $(document).ready(function() {
    $('#people-picker-container').on('shown.bs.collapse', function () {
      $(this).find('input').focus();
    })
  })
</script>

<aside id="right-sidebar">
  <div class="sidebar-content">
    <div class="font-weight-bold d-inline-flex align-items-center w-100">
      <em class="material-icons lg" aria-hidden="true">transfer_within_a_station</em>
      <span class="ml-1"><?= _txt('pl.grouperlite.action.act-as')?></span>
      <a data-toggle="collapse"
         href="#people-picker-container"
         role="button"
         aria-expanded="false"
         aria-controls="people-picker-container"
         class="ignore-invalid ml-auto order-2">
        <span class="ui-icon ui-icon-search"></span><?= _txt('pl.grouperlite.action.find')?>
      </a>
    </div>
    <div class="collapse mb-1 mt-2" id="people-picker-container">
      <?= $this->element('ActAsPeopleAutocomplete',
                         compact('vv_config',
                                 'vv_coid',
                                 'vv_act_as_people',
                                 'vv_is_user_owner',
                                 'htmlId')
      )?>
    </div>
    <?php if(!empty($vv_act_as_people)):?>
      <hr style="border-top: dotted 1px;" />
      <?php foreach($vv_act_as_people as $person): ?>
        <?= $this->element('ActionItem', compact('person')) ?>
      <?php endforeach; ?>
    <?php endif; ?>
    <hr>
  </div>
</aside>


