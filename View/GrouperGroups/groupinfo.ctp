<?php $this->extend('/GrouperGroups/base'); ?>
<?php $this->Html->addCrumb(_txt('pl.grouperlite.title.groupinfo')); ?>
<?php
$baseUrl = $grouperbaseurl;
$path = '/grouper/grouperUi/app/UiV2Main.index';
$groupOperation = '?operation=UiV2Group.viewGroup&groupId=';
$groupUrlBase = $baseUrl . $path . $groupOperation;
$attrOperation = '?operation=UiV2AttributeDefName.viewAttributeDefName&attributeDefNameId=';
$attrUrlBase = $baseUrl . $path . $attrOperation;
?>

<div>
    <div class="border-bottom py-4 mb-4 d-flex justify-content-between">
        <h2><strong><?php echo _txt('pl.grouperlite.group.info.page-heading'); ?></strong> <?php echo $groupergroupsdetail['friendlyName']; ?></h2>
        <div class="d-flex align-items-center">
            <?php if ($isuserowner === 'T') : ?>
                <button class="btn btn-grouper btn btn-primary mr-2" data-toggle="modal" data-target="#subscribers"><?php echo _txt('pl.grouperlite.action.view-members'); ?> <i class="fa fa-group"></i></button>
            <?php endif ?>
            <a href="<?php echo $groupUrlBase . $groupergroupsdetail['uuid']; ?>" class="btn btn-grouper btn btn-success mt-0" target="_blank" role="button">
                <?php echo _txt('pl.grouperlite.action.view-in-grouper'); ?> &nbsp;
                <i class="fa fa-external-link"></i>
            </a>
        </div>
    </div>
    <div class="row">
        <div class="col-xl-6 col-xs-12 group-details mb-4">
            <div class="d-flex align-items-center mb-3">
                <h3 class="mb-1"><?php echo _txt('pl.grouperlite.group.info.properties-heading'); ?></h3>
                <?php /* if ($isuserowner === 'T') : ?>
                    <button class="btn btn-grouper btn btn-primary btn btn-sm ml-4">
                        <?php echo _txt('pl.grouperlite.action.edit'); ?>
                        <i class="fa fa-pencil fa-sm"></i>
                    </button>
                <?php endif; */ ?>
            </div>
            <?php echo $this->element('Components/groupproperties', array(
                'group' => $groupergroupsdetail
            )); ?>
        </div>
        <div class="col-xl-6 col-xs-12">
            <div class="table-responsive">
                <h3><?php echo _txt('pl.grouperlite.group.info.attributes-heading'); ?></h3>
                <?php echo $this->element('Components/groupattributes', array(
                    'attributes' => $groupergroupsdetail['attributes'],
                    'baseUrl' => $attrUrlBase
                )); ?>
            </div>
        </div>
    </div>
</div>

<?php if ($isuserowner === 'T') : ?>
    <div class="modal modal-primary fade" tabindex="-1" id="subscribers" aria-labelledby="modal-title">
        <div class="modal-dialog modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modal-title"><?php echo _txt('pl.grouperlite.group.info.members-heading'); ?></h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <?php echo $this->element('Components/subscriberList', array('subscribers' => $groupergroupssubscribers)); ?>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-grouper btn btn-link" data-dismiss="modal"><?php echo _txt('pl.grouperlite.action.close'); ?></button>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>