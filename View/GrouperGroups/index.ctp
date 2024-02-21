<!--nocache-->
<?php $this->extend('/GrouperGroups/base'); ?>
<?= $this->Html->script('GrouperLiteWidget.vue-router.js') ?>
<?php $this->Html->addCrumb(_txt('pl.grouperlite.nav.memberships')); ?>
<?php $treatAsOwner = $vv_is_user_owner === 'T'; ?>
<!--/nocache-->
<div class="d-flex align-items-center mb-4">
    <?php print $this->Html->image('GrouperLiteWidget.Grouper.jpg', array('class' => 'img-fluid mr-2', 'style' => 'height: 50px')); ?>
    <h1 class="h2"><?php echo $title; ?></h1>
</div>

<script type="module">
    <?php $suffix = Configure::read('debug') > 0 ? '?time=' . time() : '' ?>
    import GrouperGroupsView from '<?= $this->webroot ?>grouper_lite_widget/js/grouper-groups-view.js<?= $suffix ?>';
    import GroupMember from '<?= $this->webroot ?>grouper_lite_widget/js/page/GroupMember.js<?= $suffix ?>';
    import GroupOptin from '<?= $this->webroot ?>grouper_lite_widget/js/page/GroupOptin.js<?= $suffix ?>';
    import GroupOwner from '<?= $this->webroot ?>grouper_lite_widget/js/page/GroupOwner.js<?= $suffix ?>';

    <?php
    $baseUrl = $vv_config['CoGrouperLiteWidget']['grouper_url'];
    $path = '/grouper/grouperUi/app/UiV2Main.index';
    $groupOperation = '?operation=UiV2Group.viewGroup&groupId=';
    $grouperUrlBase = $baseUrl . $path . $groupOperation;
    ?>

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
                }
            ]
        },
    ];

    const router = VueRouter.createRouter({
        history: VueRouter.createWebHistory("<?php echo $this->webroot ?>grouper_lite_widget/grouper_groups"),
        routes,
    })
    

    const app = Vue.createApp({
        provide: {
            collapsed: <?php echo $vv_config['CoGrouperLiteWidget']['default_collapse'] == 'collapsed' ? 'true' : 'false'; ?>,
            optAction: "<?php echo isset($optAction) ? $optAction : 'none'; ?>",
            owner: <?php echo $treatAsOwner ? 'true' : 'false'; ?>,
            url: "<?php echo isset($actionUrl) ? $actionUrl : 'null'; ?>",
            grouperUrl: "<?php echo $grouperUrlBase ?>",
            view: "<?php echo $this->action; ?>",
            txt: {
                adhocHeading: "<?php echo $vv_config['CoGrouperLiteWidget']['adhoc_heading'] ?? 'Ad-hoc groups' ; ?>",
                wgHeading: "<?php echo $vv_config['CoGrouperLiteWidget']['wg_heading'] ?? 'Working groups' ; ?>",
                search: "<?php echo _txt('pl.grouperlite.title.search'); ?>",
                searchForGroups: "<?php echo _txt('pl.grouperlite.action.search'); ?>",
                display: "<?php echo _txt('fd.page.limit.display'); ?>",
                records: "<?php echo _txt('fd.page.limit.records'); ?>",
                first: "<?php echo _txt('op.first'); ?>",
                last: "<?php echo _txt('op.last'); ?>",
                previous: "<?php echo _txt('op.previous'); ?>",
                next: "<?php echo _txt('op.next'); ?>",
                groups: "<?php echo _txt('pl.grouperlite.dashboard.heading.groups'); ?>",
                grouper: "<?php echo _txt('pl.grouperlite.action.grouper'); ?>",
                leave: "<?php echo _txt('pl.grouperlite.action.leave') ?>",
                zero: {
                    description: "<?php echo _txt('pl.grouperlite.value.descr.zerostate') ?>",
                    records: "<?php echo _txt('pl.grouperlite.groups.zero-state'); ?>"
                },
                members: "<?php echo _txt('pl.grouperlite.action.members') ?>",
                email: "<?php echo _txt('pl.grouperlite.value.email') ?>",
                close: "<?php echo _txt('pl.grouperlite.action.close') ?>",
                remove: "<?php echo _txt('pl.grouperlite.action.remove-user') ?>",
                addUser: "<?php echo _txt('pl.grouperlite.action.add-user') ?>",
                addSubscriberError: "<?php echo _txt('pl.grouperlite.message.flash.add-subscriber-failed') ?>",
                addSubscriberSuccess: "<?php echo _txt('pl.grouperlite.message.flash.add-subscriber-success') ?>",
                removeSubscriberError: "<?php echo _txt('pl.grouperlite.message.flash.remove-subscriber-failed') ?>",
                removeSubscriberSuccess: "<?php echo _txt('pl.grouperlite.message.flash.remove-subscriber-success') ?>",
                search: "<?php echo _txt('pl.grouperlite.search.tags.text') ?>",
                noaccess: "<?php echo _txt('pl.grouperlite.members.noaccess') ?>",
                empty: "<?php echo _txt('pl.grouperlite.members.empty') ?>",
                join: "<?php echo _txt('pl.grouperlite.action.join') ?>",
                joinSuccess: "<?php echo _txt('pl.grouperlite.message.flash.join-group-success'); ?>",
                joinFailure: "<?php echo _txt('pl.grouperlite.message.flash.join-group-failed'); ?>",
                joinError: "<?php echo _txt('pl.grouperlite.message.flash.join-group-error'); ?>",
                leaveSuccess: "<?php echo _txt('pl.grouperlite.message.flash.leave-group-success'); ?>",
                leaveFailure: "<?php echo _txt('pl.grouperlite.message.flash.leave-group-failure'); ?>",
                leaveError: "<?php echo _txt('pl.grouperlite.message.flash.leave-group-error'); ?>",
                tabs: {
                    memberships: "<?php echo _txt('pl.grouperlite.nav.memberships') ?>",
                    optin: "<?php echo _txt('pl.grouperlite.nav.groups-can-join') ?>",
                    owner: "<?php echo _txt('pl.grouperlite.nav.groups-presided') ?>",
                },
                columns: <?php print_r(json_encode(array(
                    'name' => _txt('pl.grouperlite.table.name'),
                    'role' => _txt('pl.grouperlite.table.role'),
                    'description' => _txt('pl.grouperlite.table.description'),
                    'status' => _txt('pl.grouperlite.table.status'),
                    'action' => _txt('pl.grouperlite.table.action'),
                ))) ?>,
            },
            
            api: {
                co: <?= $vv_coid ?>,
                glid: <?= $vv_config['CoGrouperLiteWidget']['id'] ?>,
                mode: "<?= PeoplePickerModeEnum::All ?>",
                base: "<?= $this->webroot ?>grouper_lite_widget/grouper_groups",
                find: "<?= $this->Html->url(
                  array(
                    'controller' => 'grouper_groups',
                    'action'     => 'findSubscriber',
                    'co' => $vv_coid,
                    'glid' => $vv_config['CoGrouperLiteWidget']['id'],
                  )
                ) ?>",
                join: "<?= $this->Html->url(
                  array(
                    'controller' => 'grouper_groups',
                    'action'     => 'joinGroup',
                    'co' => $vv_coid,
                    'glid' => $vv_config['CoGrouperLiteWidget']['id'],
                  )
                ) ?>",
                leave: "<?= $this->Html->url(
                  array(
                    'controller' => 'grouper_groups',
                    'action'     => 'leaveGroup',
                    'co' => $vv_coid,
                    'glid' => $vv_config['CoGrouperLiteWidget']['id'],
                  )
                ) ?>",
                remove: "<?= $this->webroot ?>grouper_lite_widget/grouper_groups/removeSubscriber/co:<?= $vv_coid ?>/glid:<?= $vv_config['CoGrouperLiteWidget']['id'] ?>",
                add: "<?= $this->webroot ?>grouper_lite_widget/grouper_groups/addSubscriber/co:<?= $vv_coid ?>/glid:<?= $vv_config['CoGrouperLiteWidget']['id'] ?>",
                group: "<?= $this->webroot ?>grouper_lite_widget/grouper_groups/groupSubscribers/co:<?= $vv_coid ?>/glid:<?= $vv_config['CoGrouperLiteWidget']['id'] ?>",
                memberships: "<?= $this->webroot ?>grouper_lite_widget/grouper_groups/groupmemberapi/co:<?= $vv_coid ?>/glid:<?= $vv_config['CoGrouperLiteWidget']['id'] ?>",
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

<style>
.ui-autocomplete {
    max-height: 240px;
    overflow-y: auto;
    overflow-x: hidden;
    padding-right: 20px;
}
</style>

<div class="grouper-table">
    <div id="grouper-lite-widget">
        <router-view></router-view>
    </div>
</div>