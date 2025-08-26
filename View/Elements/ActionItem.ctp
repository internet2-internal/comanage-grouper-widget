<?php
// Action Item Element
$suffix = Configure::read('debug') > 0 ? '?time=' . time() : '';

?>

<script type="module">
  import Loader from '<?= $this->webroot ?>grouper_lite_widget/js/loader.js<?= $suffix ?>';

  const provided = {
    collapsed: <?= $vv_config['CoGrouperLiteWidget']['default_collapse'] == 'collapsed' ? 'true' : 'false' ?>,
    optAction: "<?= $optAction ?? 'none' ?>",
    owner: <?= $vv_is_user_owner ? 'true' : 'false' ?>,
    url: "<?= $actionUrl ?? 'null' ?>",
    view: "<?= $this->action ?>",
    hasActAs: <?= (int)!empty($vv_act_as_people) ?>,
    actAsPerson: <?= json_encode($vv_act_as_people ?? []) ?>,
    permissions: <?= json_encode($permissions, JSON_THROW_ON_ERROR) ?>,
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
      peoplePickerPlaceHolder: "<?= _txt('op.people.picker.placeholder') ?>",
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
      webroot: "<?= $this->webroot ?>",
      base: "<?= $this->webroot ?>grouper_lite_widget/grouper_groups",
      find: "<?= $this->webroot ?>grouper_lite_widget/grouper_groups/findSubscriber/co:<?= $vv_coid ?>/glid:<?= $vv_config['CoGrouperLiteWidget']['id'] ?>",
      join: "<?= $this->webroot ?>grouper_lite_widget/grouper_groups/joinGroup/co:<?= $vv_coid ?>/glid:<?= $vv_config['CoGrouperLiteWidget']['id'] ?>",
      leave: "<?= $this->webroot ?>grouper_lite_widget/grouper_groups/leaveGroup/co:<?= $vv_coid ?>/glid:<?= $vv_config['CoGrouperLiteWidget']['id'] ?>",
      remove: "<?= $this->webroot ?>grouper_lite_widget/grouper_groups/removeSubscriber/co:<?= $vv_coid ?>/glid:<?= $vv_config['CoGrouperLiteWidget']['id'] ?>",
      add: "<?= $this->webroot ?>grouper_lite_widget/grouper_groups/addSubscriber/co:<?= $vv_coid ?>/glid:<?= $vv_config['CoGrouperLiteWidget']['id'] ?>",
      addActAs: "<?= $this->webroot ?>grouper_lite_widget/act_as_people/upsert/co:<?= $vv_coid ?>/glid:<?= $vv_config['CoGrouperLiteWidget']['id'] ?>",
      deleteActAs: "<?= $this->webroot ?>grouper_lite_widget/act_as_people/delete/co:<?= $vv_coid ?>/glid:<?= $vv_config['CoGrouperLiteWidget']['id'] ?>",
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
        person: <?= json_encode($person) ?>,
        response: []
      }
    },
    components: {
      Loader
    },
    inject: ['txt', 'api'],
    methods: {
      async disableActAsUser() {
        debugger
        const { identifier: ident, label, value: id } = this.person;
        this.loading = true

        const currentUrl = new URL(window.location)
        let controller = currentUrl.pathname.replace('<?= $this->webroot ?>', '')
                                   .replace('grouper_lite_widget/', '')
                                   .replace('grouper_groups/', '')
                                   .split('/')[0]

        // Request URL
        const urlString = window.location.protocol + "//"
                          + window.location.host
                          + this.api.deleteActAs
                          + `/act_as_copersonid:${id}`
                          + `/copersonid:${this.api.coPersonId}`
                          + `/redirect_act:${controller}`
        const url = new URL(urlString);

        // AJAX Request
        const request = new Request(url, {
          headers: new Headers({
            'X-Requested-With': 'XMLHttpRequest', // Ajax Request Header
            "Accept": "application/json",
          }),
          method: "DELETE"
        });

        // Fire request
        const resp = await (fetch(request).catch(error => generateFlash('Network Error', 'error')));

        if (!resp.ok) {
          generateFlash(`Disable ActAs ${this.person.label} failed`, 'error');
          this.loading = false
          let errorResponse = await resp.json();
          return
        }
        this.response = await resp.json();
        // Since we are reloading, we do not want to stop the spinner
        // this.loading = false

        // Force reload here
        window.location.reload();
      },
    },
    template: `
      <Loader :active="loading"/>
      <div v-if="!loading" class="person-item d-inline-flex w-100 justify-content-between align-items-center">
        <div class="cm-ac-item-wrapper w-75">
          <div class="cm-ac-name">
            <a :href="this.api.webroot + 'co_people/canvas/' + person.value"
               class="spin ignore-invalid">{{ this.person.label }}
             </a>
          </div>
          <div class="cm-ac-subitem cm-ac-email">
            <span class="cm-ac-label"><b>{{ this.person.emailLabel }}</b></span>{{ this.person.emailShort }}
          </div>
          <div class="cm-ac-subitem cm-ac-id">
            <span class="cm-ac-label"><b>{{ this.person.identifierLabel }}</b></span>{{ this.person.identifierShort }}
          </div>
        </div>
        <button type="submit"
                @click="disableActAsUser()"
                class="btn btn-grouper w-25 btn-fit btn-block btn-danger btn-sm m-1 text-nowrap member-del-btn">Disable</button
     </div>
    `
  });

  app.config.unwrapInjectedRef = true;
  // For core configurations and texts globally
  for (const [key, value] of Object.entries(provided)) {
    app.provide( key, value);
  }
  // Mount the component and provide a global reference for this app instance.
  app.mount("#action-item-container-<?= $person['value']?>");
</script>

<span id="action-item-container-<?= $person['value']?>"></span>

