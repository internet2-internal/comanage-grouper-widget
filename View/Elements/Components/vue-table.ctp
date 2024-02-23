<script type="module">
    <?php if(Configure::read('debug') > 0): ?>
    import GrouperGroupsView from '<?= $this->webroot ?>grouper_lite_widget/js/grouper-groups-view.js?time=<?php print time()?>';
    <?php else: ?>
    import GrouperGroupsView from '<?= $this->webroot ?>grouper_lite_widget/js/grouper-groups-view.js';
    <?php endif; ?>

    const app = Vue.createApp({
        data() {
            return {
                groups: <?= $groupData ?>,
                columns: <?= $columns ?>,
                config: {
                    adhocHeading: "<?= $vv_config['CoGrouperLiteWidget']['adhoc_heading'] ?: 'Ad-hoc groups' ?>",
                    wgHeading: "<?= $vv_config['CoGrouperLiteWidget']['wg_heading'] ?: 'Working groups' ?>",
                    collapsed: <?= $vv_config['CoGrouperLiteWidget']['default_collapse'] == 'collapsed' ? 'true' : 'false' ?>,
                    optAction: "<?= $optAction ?? 'none' ?>",
                    members: <?= isset($members) && $members ? 'true' : 'false' ?>,
                    add: <?= isset($addSubscribers) && $addSubscribers ? 'true' : 'false' ?>
                },
                owner: <?= $treatAsOwner ? 'true' : 'false' ?>,
                url: "<?= $actionUrl ?? 'null' ?>",
            }
        },
        provide: {
            txt: {
                groups: "<?= _txt('pl.grouperlite.dashboard.heading.groups'); ?>",
                leave: "<?= _txt('pl.grouperlite.action.leave') ?>",
                descrZeroState: "<?= _txt('pl.grouperlite.value.descr.zerostate') ?>",
                members: "<?= _txt('pl.grouperlite.action.members') ?>",
                email: "<?= _txt('pl.grouperlite.value.email') ?>",
                close: "<?= _txt('pl.grouperlite.action.close') ?>",
                remove: "<?= _txt('pl.grouperlite.action.remove-user') ?>",
                addUser: "<?= _txt('pl.grouperlite.action.add-user') ?>",
                search: "<?= _txt('pl.grouperlite.search.tags.text') ?>",
                noaccess: "<?= _txt('pl.grouperlite.members.noaccess') ?>",
                empty: "<?= _txt('pl.grouperlite.members.empty') ?>",
                join: "<?= _txt('pl.grouperlite.action.join') ?>"
            },
            api: {
                co: <?= $vv_coid ?>,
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
                remove: "<?= $this->webroot ?>grouper_lite_widget/grouper_groups/removeSubscriber/co:<?= $vv_coid ?>/glid:<?= $vv_config['CoGrouperLiteWidget']['id'] ?>",
                add: "<?= $this->webroot ?>grouper_lite_widget/grouper_groups/addSubscriber/co:<?= $vv_coid ?>/glid:<?= $vv_config['CoGrouperLiteWidget']['id'] ?>",
                group: "<?= $this->webroot ?>grouper_lite_widget/grouper_groups/groupSubscribers/co:<?= $vv_coid ?>/glid:<?= $vv_config['CoGrouperLiteWidget']['id'] ?>",
            },
            tabs: [
                {
                    order: 1,
                    label: "<?= _txt('pl.grouperlite.nav.memberships') ?>",
                    id: 'memberships'
                },
                {
                    order: 2,
                    label: "<?= _txt('pl.grouperlite.nav.groups-can-join') ?>",
                    id: 'join'
                },
                {
                    order: 3,
                    label: "<?= _txt('pl.grouperlite.nav.groups-presided') ?>",
                    id: 'manage'
                },
            ]
        },
        mounted() {
            if (!this.owner) {
                this.columns = this.columns.filter(c => c.value !== 'role');
            }
        },
        components: {
            GrouperGroupsView
        }
    }).mount('#grouper-lite-widget');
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
    <?php print $this->element('pagination', array(
        'goto' => false,
        'limit' => false,
        'numbers' => false,
        'counter' => true,
        'class' => 'counter'
    )); ?>
    <div id="grouper-lite-widget">
        <grouper-groups-view
                :groups="groups"
                :columns="columns"
                :config="config"
                :owner="owner"
                :action="config.optAction"
                :url="url"
            >
            <template v-slot:actionform="actionform">
                <?= $this->Form->create(false, array(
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
                    <em class="material-icons mt-0 ml-1" aria-hidden="true">{{ actionform.actionicon }}</em>
                </button>
                <?= $this->Form->end(null); ?>
            </template>
        </grouper-groups-view>
    </div>
        
    <?php print $this->element("pagination", array(
        'goto' => false,
        'limit' => true,
        'numbers' => true,
        'counter' => false
    )); ?>
</div>
