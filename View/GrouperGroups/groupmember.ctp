<!--nocache-->
<?php $this->extend('/GrouperGroups/base'); ?>
<?php $this->Html->addCrumb(_txt('pl.grouperlite.nav.memberships')); ?>
<?php echo $this->element('GrouperLite.Components/navigation-groups', array('active' => 'groupmember')); ?>
<?php echo $this->element('GrouperLite.Components/search', array('active' => 'groupmember')); ?>
<?php

$collapsed = $config['defaultCollapse'] === 'collapsed' ? true : false;

$collapsed = false;

?>


<script type="module">
    <?php if(Configure::read('debug') > 0): ?>
    import GrouperGroupsView from '<?php print $this->webroot ?>grouper_lite/js/grouper-groups-view.js?time=<?php print time()?>';
    <?php else: ?>
    import GrouperGroupsView from '<?php print $this->webroot ?>grouper_lite/js/grouper-groups-view.js';
    <?php endif; ?>

    const app = Vue.createApp({
        data() {
            return {
                groups: <?php echo json_encode(array(
                    'adhoc' => $groupmemberships,
                    'working' => $wgmemberships
                )) ?>,
                columns: [
                    {value: 'name', label: "<?php print _txt('pl.grouperlite.table.name'); ?>"},
                    {value: 'role', label: "<?php print _txt('pl.grouperlite.table.role'); ?>"},
                    {value: 'description', label: "<?php print _txt('pl.grouperlite.table.description'); ?>"},
                    {value: 'action', label: "<?php print _txt('pl.grouperlite.table.action'); ?>"},
                ],
                config: {
                    adhocHeading: "<?php echo $config['adHocHeading'] ? $config['adHocHeading'] : 'Ad-hoc groups' ; ?>",
                    collapsed: <?php print $collapsed ? 'true' : 'false'; ?>
                },
                owner: <?php echo $isuserowner === 'T' ? 'true' : 'false'; ?>,
                url: "<?php echo $this->Html->url([
                    'controller' => 'grouper_groups', 'action' => 'leavegroup'
                ]) ?>",
                txt: {
                    groups: "<?php echo _txt('pl.grouperlite.dashboard.heading.groups'); ?>",
                    leave: "<?php echo _txt('pl.grouperlite.action.leave') ?>",
                    descrZeroState: "<?php echo _txt('pl.grouperlite.value.descr.zerostate') ?>",
                    members: "<?php echo _txt('pl.grouperlite.action.members') ?>",
                    email: "<?php echo _txt('pl.grouperlite.value.email') ?>"
                }
            }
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

<div class="grouper-table">
    <?php print $this->element("pagination", array(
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
            action="leavegroup"
            :url="url"
            :txt="txt"
        >
        <template v-slot:actionform="actionform">
            <?php echo $this->Form->create(false, array(
                'url' => array('controller' => 'grouper_groups', 'action' => 'leavegroup'),
                'class' => 'd-flex justify-content-center',
                'id' => 'join-group'
            )); ?>
            <input type="hidden" name="data[GroupName]" :value="actionform.groupname" />
            <input type="hidden" name="data[GroupDisplayName]" :value="actionform.groupdisplayname" />
            <button
                class="btn btn-sm btn-block text-nowrap m-1 btn-danger" type="submit">
                {{ txt.leave }}
                &nbsp;
                <em class="material-icons mt-0" aria-hidden="true">{{ 'person_off' }}</em>
            </button>
            <?php echo $this->Form->end(null); ?>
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
<script>
    $('.grpr-popover-toggle').popover({
        placement: 'top',
        trigger: 'hover'
    });
</script>
<?php if (count($groupmemberships) < 1 && count($wgmemberships) < 1) : ?>
    <div class="alert alert-info">
        <p class="lead mb-0 text-center"><?php echo _txt('pl.grouperlite.groups.zero-state'); ?></p>
    </div>
<?php endif; ?>

<?php echo $this->element('Components/subscriberList', array('addSubscribers' => false)); ?>

<!--/nocache-->