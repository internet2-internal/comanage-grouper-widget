<!--nocache-->
<?php
$this->extend('/GrouperGroups/base');

// Add javascript
print $this->Html->script('GrouperLiteWidget.vue-router.js');

// Add Breadcrumb
$this->Html->addCrumb(_txt('pl.grouperlite.title.dashboard'));


$baseUrl = $vv_config['CoGrouperLiteWidget']['grouper_url'];
$path = '/grouper/grouperUi/app/UiV2Main.index';
$groupOperation = '?operation=UiV2Group.viewGroup&groupId=';
$grouperUrlBase = $baseUrl . $path . $groupOperation;

$htmlId = 'act-as-picker';
$suffix = Configure::read('debug') > 0 ? '?time=' . time() : '';
?>
<!--/nocache-->
<div class="d-flex align-items-center mb-4">
    <?= $this->Html->image('GrouperLiteWidget.Grouper.jpg', ['class' => 'img-fluid mr-2', 'style' => 'height: 50px']) ?>
    <h1 class="h2"><?= $vv_title ?></h1>
</div>

<script type="module">
    import GrouperGroupsView from '<?= $this->webroot ?>grouper_lite_widget/js/grouper-groups-view.js<?= $suffix ?>';
    import GroupMember from '<?= $this->webroot ?>grouper_lite_widget/js/page/GroupMember.js<?= $suffix ?>';
    import GroupOptin from '<?= $this->webroot ?>grouper_lite_widget/js/page/GroupOptin.js<?= $suffix ?>';
    import GroupOwner from '<?= $this->webroot ?>grouper_lite_widget/js/page/GroupOwner.js<?= $suffix ?>';
    import UserManager from '<?= $this->webroot ?>grouper_lite_widget/js/page/UserManager.js<?= $suffix ?>';

    const { VueRouter } = window;

    const routes = [
        {
            path: '/',
            component: GrouperGroupsView,
            children: [
                {
                    path: '/groupmember/co:co/glid:glid',
                    component: GroupMember
                },
                {
                    path: '/groupoptin/co:co/glid:glid',
                    component: GroupOptin
                },
                {
                    path: '/groupowner/co:co/glid:glid',
                    component: GroupOwner
                },
                {
                    path: '/usermanager/co:co/glid:glid',
                    component: UserManager
                }
            ]
        },
    ];

    const router = VueRouter.createRouter({
        history: VueRouter.createWebHistory("<?= $this->webroot ?>grouper_lite_widget/grouper_groups"),
        routes,
    })

    // TODO: Create the provides only once
    const app = Vue.createApp({
        provide: {
            collapsed: <?= $vv_config['CoGrouperLiteWidget']['default_collapse'] == 'collapsed' ? 'true' : 'false' ?>,
            optAction: "<?= $optAction ?? 'none' ?>",
            owner: <?= $vv_is_user_owner ? 'true' : 'false' ?>,
            url: "<?= $actionUrl ?? 'null' ?>",
            grouperUrl: "<?= $grouperUrlBase ?>",
            view: "<?= $this->action ?>",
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
                permissions: <?= json_encode($permissions, JSON_THROW_ON_ERROR) ?>,
                co: <?= $vv_coid ?>,
                glid: <?= $vv_config['CoGrouperLiteWidget']['id'] ?>,
                mode: "<?= PeoplePickerModeEnum::All ?>",
                base: "<?= $this->webroot ?>grouper_lite_widget/grouper_groups",
                find: "<?= $this->webroot ?>grouper_lite_widget/grouper_groups/findSubscriber/co:<?= $vv_coid ?>/glid:<?= $vv_config['CoGrouperLiteWidget']['id'] ?>",
                join: "<?= $this->webroot ?>grouper_lite_widget/grouper_groups/joinGroup/co:<?= $vv_coid ?>/glid:<?= $vv_config['CoGrouperLiteWidget']['id'] ?>",
                leave: "<?= $this->webroot ?>grouper_lite_widget/grouper_groups/leaveGroup/co:<?= $vv_coid ?>/glid:<?= $vv_config['CoGrouperLiteWidget']['id'] ?>",
                remove: "<?= $this->webroot ?>grouper_lite_widget/grouper_groups/removeSubscriber/co:<?= $vv_coid ?>/glid:<?= $vv_config['CoGrouperLiteWidget']['id'] ?>",
                add: "<?= $this->webroot ?>grouper_lite_widget/grouper_groups/addSubscriber/co:<?= $vv_coid ?>/glid:<?= $vv_config['CoGrouperLiteWidget']['id'] ?>",
                group: "<?= $this->webroot ?>grouper_lite_widget/grouper_groups/groupSubscribers/co:<?= $vv_coid ?>/glid:<?= $vv_config['CoGrouperLiteWidget']['id'] ?>",
                memberships: "<?= $this->webroot ?>grouper_lite_widget/grouper_groups/groupmemberapi/co:<?= $vv_coid ?>/glid:<?= $vv_config['CoGrouperLiteWidget']['id'] ?>",
                managing: "<?= $this->webroot ?>grouper_lite_widget/grouper_groups/usermanagerapi/co:<?= $vv_coid ?>/glid:<?= $vv_config['CoGrouperLiteWidget']['id'] ?>",
                optin: "<?= $this->webroot ?>grouper_lite_widget/grouper_groups/groupoptinapi/co:<?= $vv_coid ?>/glid:<?= $vv_config['CoGrouperLiteWidget']['id'] ?>",
                owner: "<?= $this->webroot ?>grouper_lite_widget/grouper_groups/groupownerapi/co:<?= $vv_coid ?>/glid:<?= $vv_config['CoGrouperLiteWidget']['id'] ?>",
            },
        },
        components: {
            GrouperGroupsView
        }
    });

    app.config.unwrapInjectedRef = true;
    app.use(router);
    app.mount('#grouper-lite-widget');
</script>

<!--https://materializecss.com/icons.html -->
<div id="content"
     class="<?= isset($permissions['actAsAction']) && $permissions['actAsAction'] ? 'with-sidebar' : '' ?>">
    <div id="grouper-lite-widget" class="mb-2 mb-lg-0">
        <router-view></router-view>
    </div>
    <?php if(isset($permissions['actAsAction']) && $permissions['actAsAction']): ?>
    <div id="right-sidebar">
      <div class="sidebar-content">
        <div class="font-weight-bold d-inline-flex align-items-center w-100">
          <em class="material-icons lg" aria-hidden="true">transfer_within_a_station</em>
          <span class="ml-1">Act As</span>
          <a data-toggle="collapse"
             href="#people-picker-container"
             role="button"
             aria-expanded="false"
             aria-controls="people-picker-container"
             class="ignore-invalid ml-auto order-2">
            <span class="ui-icon ui-icon-search"></span>Find
          </a>
        </div>
        <div class="collapse mb-1 mt-2" id="people-picker-container">
          <?= $this->element('actAsPeopleAutocomplete',
                             compact('vv_config',
                                     'vv_coid',
                                     'vv_is_user_owner',
                                     'htmlId')
          )?>
          <hr style="border-top: dotted 1px;" />
        </div>
        <!--    Current choices we got from the database    -->
        <!--   TODO: Move to element     -->
        <div class="d-inline-flex w-100 justify-content-between align-items-center">
          <div class="cm-ac-item-wrapper w-75">
            <div class="cm-ac-name">
              <a href="<?= $this->webroot ?>co_people/canvas/3054"  class="spin ignore-invalid">John Doe</a>
            </div>
            <div class="cm-ac-subitem cm-ac-email">
              <span class="cm-ac-label">Email (official): </span>nmastoris@admin.grnet.gr
            </div>
            <div class="cm-ac-subitem cm-ac-id">
              <span class="cm-ac-label">Identifier (I2CollabPN): </span>nickmastoris.mastoris@at.in...
            </div>
          </div>
          <button class="btn
                         btn-grouper
                         w-25
                         btn-fit
                         btn-block
                         btn-danger
                         btn-sm
                         m-1
                         text-nowrap
                         member-del-btn"
                  data-personid="1"
                  onclick="javascript:void"
          >Disable</button>

        </div>
        <hr>
      </div>
    </div>
    <?php endif; ?>
</div>