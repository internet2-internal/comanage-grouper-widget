<?php

// Get parameters
$baseUrl = $vv_config['CoGrouperLiteWidget']['grouper_url'];
$path = '/grouper/grouperUi/app/UiV2Main.index';
$groupOperation = '?operation=UiV2Group.viewGroup&groupId=';
$grouperUrlBase = $baseUrl . $path . $groupOperation;
$suffix = Configure::read('debug') > 0 ? '?time=' . time() : '';


?>

<script type="module">
  import Autocomplete from '<?= $this->webroot ?>grouper_lite_widget/js/autocomplete.js<?= $suffix ?>';
  import Loader from '<?= $this->webroot ?>grouper_lite_widget/js/loader.js<?= $suffix ?>';

  const provided = {
    collapsed: <?= $vv_config['CoGrouperLiteWidget']['default_collapse'] == 'collapsed' ? 'true' : 'false' ?>,
    optAction: "<?= $optAction ?? 'none' ?>",
    owner: <?= $vv_is_user_owner ? 'true' : 'false' ?>,
    url: "<?= $actionUrl ?? 'null' ?>",
    grouperUrl: "<?= $grouperUrlBase ?>",
    view: "<?= $this->action ?>",
    other: {
      hasActAs: <?= (int)!empty($vv_act_as_people) ?>,
      actAsRecordId: <?= $vv_act_as_record_id ?? -1 ?>,
      actAsPerson: <?= json_encode($vv_act_as_people ?? []) ?>,
      permissions: <?= json_encode($permissions, JSON_THROW_ON_ERROR) ?>,
    },
    txt: {
      adhocHeading: "<?= $vv_config['CoGrouperLiteWidget']['adhoc_heading'] ?? 'Ad-hoc groups' ?>",
      wgHeading: "<?= $vv_config['CoGrouperLiteWidget']['wg_heading'] ?? 'Working groups' ?>",
      search: "<?= _txt('pl.grouperlite.title.search') ?>",
      searchForGroups: "<?= _txt('pl.grouperlite.action.search') ?>",
      display: "<?= _txt('fd.page.limit.display') ?>",
      records: "<?= _txt('fd.page.limit.records') ?>",
      first: "<?= _txt('op.first') ?>",
      last: "<?= _txt('op.last') ?>",
      previous: "<?= _txt('op.previous') ?>",
      next: "<?= _txt('op.next') ?>",
      groups: "<?= _txt('pl.grouperlite.dashboard.heading.groups') ?>",
      grouper: "<?= _txt('pl.grouperlite.action.grouper') ?>",
      leave: "<?= _txt('pl.grouperlite.action.leave') ?>",
      zero: {
        description: "<?= _txt('pl.grouperlite.value.descr.zerostate') ?>",
        records: "<?= _txt('pl.grouperlite.groups.zero-state') ?>"
      },
      members: "<?= _txt('pl.grouperlite.action.members') ?>",
      email: "<?= _txt('pl.grouperlite.value.email') ?>",
      enableActAs: "<?= _txt('pl.grouperlite.action.enable') ?>",
      close: "<?= _txt('pl.grouperlite.action.close') ?>",
      remove: "<?= _txt('pl.grouperlite.action.remove-user') ?>",
      addUser: "<?= _txt('pl.grouperlite.action.add-user') ?>",
      addSubscriberError: "<?= _txt('pl.grouperlite.message.flash.add-subscriber-failed') ?>",
      addSubscriberSuccess: "<?= _txt('pl.grouperlite.message.flash.add-subscriber-success') ?>",
      removeSubscriberError: "<?= _txt('pl.grouperlite.message.flash.remove-subscriber-failed') ?>",
      removeSubscriberSuccess: "<?= _txt('pl.grouperlite.message.flash.remove-subscriber-success') ?>",
      getSubscriberError: "<?= _txt('pl.grouperlite.message.flash.group-detail-members-failed') ?>",
      peoplePickerPlaceHolder: "<?= _txt('op.grm.add.placeholder') ?>",
      memberships: "<?= _txt('pl.grouperlite.action.memberships') ?>",
      noaccess: "<?= _txt('pl.grouperlite.members.noaccess') ?>",
      empty: "<?= _txt('pl.grouperlite.members.empty') ?>",
      join: "<?= _txt('pl.grouperlite.action.join') ?>",
      joinSuccess: "<?= _txt('pl.grouperlite.message.flash.join-group-success') ?>",
      joinFailure: "<?= _txt('pl.grouperlite.message.flash.join-group-failed') ?>",
      joinError: "<?= _txt('pl.grouperlite.message.flash.join-group-error') ?>",
      leaveSuccess: "<?= _txt('pl.grouperlite.message.flash.leave-group-success') ?>",
      leaveFailure: "<?= _txt('pl.grouperlite.message.flash.leave-group-failure') ?>",
      leaveError: "<?= _txt('pl.grouperlite.message.flash.leave-group-error') ?>",
      tabs: {
        memberships: "<?= _txt('pl.grouperlite.nav.memberships') ?>",
        optin: "<?= _txt('pl.grouperlite.nav.groups-can-join') ?>",
        owner: "<?= _txt('pl.grouperlite.nav.groups-presided') ?>",
        manager: "<?= _txt('pl.grouperlite.nav.users-presided') ?>",
      },
      columns: <?= json_encode(['name'        => _txt('pl.grouperlite.table.name'),
                                'role'        => _txt('pl.grouperlite.table.role'),
                                'description' => _txt('pl.grouperlite.table.description'),
                                'status'      => _txt('pl.grouperlite.table.status'),
                                'action'      => _txt('pl.grouperlite.table.action')],
                               JSON_THROW_ON_ERROR) ?>,
    },
    api: {
      co: <?= $vv_coid ?>,
      glid: <?= $vv_config['CoGrouperLiteWidget']['id'] ?>,
      coPersonId: <?= $vv_copersonid ?>,
      mode: "<?= $vv_picker_mode ?>",
      base: "<?= $this->webroot ?>grouper_lite_widget/grouper_groups",
      find: "<?= $this->webroot ?>grouper_lite_widget/grouper_groups/findSubscriber/co:<?= $vv_coid ?>/glid:<?= $vv_config['CoGrouperLiteWidget']['id'] ?>",
      join: "<?= $this->webroot ?>grouper_lite_widget/grouper_groups/joinGroup/co:<?= $vv_coid ?>/glid:<?= $vv_config['CoGrouperLiteWidget']['id'] ?>",
      leave: "<?= $this->webroot ?>grouper_lite_widget/grouper_groups/leaveGroup/co:<?= $vv_coid ?>/glid:<?= $vv_config['CoGrouperLiteWidget']['id'] ?>",
      remove: "<?= $this->webroot ?>grouper_lite_widget/grouper_groups/removeSubscriber/co:<?= $vv_coid ?>/glid:<?= $vv_config['CoGrouperLiteWidget']['id'] ?>",
      add: "<?= $this->webroot ?>grouper_lite_widget/grouper_groups/addSubscriber/co:<?= $vv_coid ?>/glid:<?= $vv_config['CoGrouperLiteWidget']['id'] ?>",
      addActAs: "<?= $this->webroot ?>grouper_lite_widget/act_as_people/upsert/co:<?= $vv_coid ?>/glid:<?= $vv_config['CoGrouperLiteWidget']['id'] ?>",
      group: "<?= $this->webroot ?>grouper_lite_widget/grouper_groups/groupSubscribers/co:<?= $vv_coid ?>/glid:<?= $vv_config['CoGrouperLiteWidget']['id'] ?>",
      memberships: "<?= $this->webroot ?>grouper_lite_widget/grouper_groups/groupmemberapi/co:<?= $vv_coid ?>/glid:<?= $vv_config['CoGrouperLiteWidget']['id'] ?>",
      managing: "<?= $this->webroot ?>grouper_lite_widget/grouper_groups/usermanagerapi/co:<?= $vv_coid ?>/glid:<?= $vv_config['CoGrouperLiteWidget']['id'] ?>",
      optin: "<?= $this->webroot ?>grouper_lite_widget/grouper_groups/groupoptinapi/co:<?= $vv_coid ?>/glid:<?= $vv_config['CoGrouperLiteWidget']['id'] ?>",
      owner: "<?= $this->webroot ?>grouper_lite_widget/grouper_groups/groupownerapi/co:<?= $vv_coid ?>/glid:<?= $vv_config['CoGrouperLiteWidget']['id'] ?>",
    },
  }

  const app = Vue.createApp({
    data() {
      return {
        loading: false,
        rawData: [],
        action: "enableActAs"
        }
    },
    components: {
      Autocomplete,
      Loader
    },
    inject: ['txt', 'api', 'other'],
    methods: {
      async addUser(user) {
        const { identifier: ident, label, value: id } = user;
        this.loading = true

        // Create form
        const formData = new FormData();
        formData.append("act_as_co_person_id", id);
        formData.append("co_person_id", this.api.coPersonId);
        formData.append("co_grouper_lite_widget_id", this.api.glid);
        formData.append("fullname", label);

        // Request URL
        let urlString = window.location.protocol + "//" + window.location.host + this.api.addActAs;
        if(!!this.other.hasActAs) {
          urlString += `/actrecordId:${this.other.actAsRecordId}`
        }
        const url = new URL(urlString);

        // AJAX Request
        const request = new Request(url, {
          headers: new Headers({
            'X-Requested-With': 'XMLHttpRequest',
            "Accept": "application/json",
          }),
          method: "POST",
          body: formData
        });

        // Fire request
        const resp = await (fetch(request).catch(error => generateFlash('Network Error', 'error')));

        if (!resp.ok) {
          generateFlash(`Enabling ActAs ${label} failed`, 'error');
          this.loading = false
          let errorResponse = await resp.json();
          generateFlash(`${errorResponse.message}`, 'error');
          return
        }
        this.rawData = await resp.json();
        // Since we are reloading, we do not want to stop the spinner
        // this.loading = false

        // Force reload here
        window.location.reload();
      },
    },
    template: `
      <Loader :active="loading"/>
      <Autocomplete v-if="!loading"
                    @callback="(item) => addUser(item)"
                    :action="action"
                    :forceDisableBtn="loading"
                    icon=""/>
    `
  });


  app.config.unwrapInjectedRef = true;
  // For core configurations and texts globally
  for (const [key, value] of Object.entries(provided)) {
    app.provide( key, value);
  }
  // Mount the component and provide a global reference for this app instance.
  app.mount("#<?= $htmlId ?>-container");
</script>

<!-- Element to host the app -->
<div id="<?= $htmlId ?>-container" class="cm-autocomplete-container"></div>
