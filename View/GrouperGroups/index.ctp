<!--nocache-->
<?php $this->extend('/GrouperGroups/base'); ?>
<?php $this->Html->addCrumb(_txt('pl.grouperlite.nav.memberships')); ?>
<!--/nocache-->

<script type="module">
    <?php if(Configure::read('debug') > 0): ?>
    import GrouperGroupsView from '<?php print $this->webroot ?>grouper_lite/js/grouper-groups-view.js?time=<?php print time()?>';
    <?php else: ?>
    import GrouperGroupsView from '<?php print $this->webroot ?>grouper_lite/js/grouper-groups-view.js?time=<?php print time()?>';
    <?php endif; ?>
    
    <?php
    $baseUrl = $config['grouperbaseurl'];
    $path = '/grouper/grouperUi/app/UiV2Main.index';
    $groupOperation = '?operation=UiV2Group.viewGroup&groupId=';
    $grouperUrlBase = $baseUrl . $path . $groupOperation;
    ?>

    const app = Vue.createApp({
        provide: {
            collapsed: <?php echo $config['defaultCollapse'] == 'collapsed' ? 'true' : 'false'; ?>,
            optAction: "<?php echo isset($optAction) ? $optAction : 'none'; ?>",
            allowAddSubscribers: <?php echo isset($addSubscribers) && $addSubscribers ? 'true' : 'false' ?>,
            owner: <?php echo $treatAsOwner ? 'true' : 'false'; ?>,
            url: "<?php echo isset($actionUrl) ? $actionUrl : 'null'; ?>",
            grouperUrl: "<?php echo $grouperUrlBase ?>",
            page: "<?php echo $page; ?>",
            txt: {
                adhocHeading: "<?php echo $config['adHocHeading'] ? $config['adHocHeading'] : 'Ad-hoc groups' ; ?>",
                wgHeading: "<?php echo $config['wgHeading'] ? $config['wgHeading'] : 'Working groups' ; ?>",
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
                search: "<?php echo _txt('pl.grouperlite.search.tags.text') ?>",
                noaccess: "<?php echo _txt('pl.grouperlite.members.noaccess') ?>",
                empty: "<?php echo _txt('pl.grouperlite.members.empty') ?>",
                join: "<?php echo _txt('pl.grouperlite.action.join') ?>",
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
                co: <?php echo $config['co'] ?>,
                gl: <?php echo $config['glid'] ?>,
                mode: "<?php echo PeoplePickerModeEnum::All ?>",
                base: "<?php echo $this->webroot ?>grouper_lite/grouper_groups",
                find: "<?php echo $this->Html->url(
                    array(
                        'controller' => 'grouper_groups',
                        'action' => 'findSubscriber'
                    )
                ); ?>",
                remove: "<?php echo $this->webroot ?>grouper_lite/grouper_groups/removeSubscriber",
                add: "<?php echo $this->webroot ?>grouper_lite/grouper_groups/addSubscriber",
                group: "<?php echo $this->webroot ?>grouper_lite/grouper_groups/groupSubscribers",
                memberships: "<?php echo $this->webroot ?>grouper_lite/grouper_groups/groupmemberapi/co:<?php echo $config['co']; ?>/glid:<?php echo $config['glid']; ?>",
                optin: "<?php echo $this->webroot ?>grouper_lite/grouper_groups/groupoptinapi/co:<?php echo $config['co']; ?>/glid:<?php echo $config['glid']; ?>",
                owner: "<?php echo $this->webroot ?>grouper_lite/grouper_groups/groupownerapi/co:<?php echo $config['co']; ?>/glid:<?php echo $config['glid']; ?>",
            },
        },
        components: {
            GrouperGroupsView
        }
    });

    app.config.unwrapInjectedRef = true;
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
        <grouper-groups-view></grouper-groups-view>
    </div>
</div>
<?php /*
<template v-slot:actionform="actionform">
                <?php echo $this->Form->create(false, array(
                    'url' => array('controller' => 'grouper_groups', 'action' => isset($optAction) ? $optAction : ''),
                    'class' => 'd-flex justify-content-center',
                    'id' => 'group-action'
                )); ?>
                <input type="hidden" name="data[GroupName]" :value="actionform.groupname" />
                <input type="hidden" name="data[GroupDisplayName]" :value="actionform.groupdisplayname" />
                <button
                    :class="actionform.actiontype"
                    class="btn btn-sm btn-block text-nowrap m-1 btn-success" type="submit">
                    {{ actionform.actionlabel }}
                    &nbsp;
                    <em class="material-icons mt-0" aria-hidden="true">{{ actionform.actionicon }}</em>
                </button>
                <?php echo $this->Form->end(null); ?>
            </template>*/ ?>