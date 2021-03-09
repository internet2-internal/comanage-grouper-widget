<?php $this->extend('/GrouperGroups/base'); ?>
<?php $this->Html->addCrumb('Group configuration'); ?>
<?php
$baseUrl = 'https://grouper.staging.at.internet2.edu/grouper/';
$path = 'grouperUi/app/UiV2Main.index';
$groupOperation = '?operation=UiV2Group.viewGroup&groupId=';
$groupUrlBase = $baseUrl . $path . $groupOperation;
$attrOperation = '?operation=UiV2AttributeDefName.viewAttributeDefName&attributeDefNameId=';
$attrUrlBase = $baseUrl . $path . $attrOperation;
?>

<div>
    <div class="border-bottom py-4 mb-4 d-flex justify-content-between">
        <h2><strong>Group: </strong><?php echo $groupergroupsdetail['friendlyName']; ?></h2>
        <div class="d-flex align-items-center">
            <?php if ($isuserowner === 'T') : ?>
                <button class="btn btn-grouper btn btn-primary mr-2" data-toggle="modal" data-target="#subscribers">View Subscribers <i class="fa fa-group"></i></button>
            <?php endif ?>
            <a href="<?php echo $groupUrlBase . $groupergroupsdetail['uuid']; ?>" class="btn btn-grouper btn btn-success mt-0" target="_blank" role="button">
                View in Grouper &nbsp;
                <i class="fa fa-external-link"></i>
            </a>
        </div>
    </div>
    <div class="row">
        <div class="col-xl-6 col-xs-12 group-details mb-4">
            <div class="d-flex align-items-center mb-3">
                <h3 class="mb-1">Group Properties</h3>
                <?php if ($isuserowner === 'T') : ?>
                    <button class="btn btn-grouper btn btn-primary btn btn-sm ml-4">
                        Edit Group
                        <i class="fa fa-pencil fa-sm"></i>
                    </button>
                <?php endif; ?>
            </div>


            <?php echo $this->element('Components/groupproperties', array(
                'group' => $groupergroupsdetail
            )); ?>

        </div>
        <div class="col-xl-6 col-xs-12">
            <div class="table-responsive">
                <h3>Attributes</h3>
                <?php echo $this->element('Components/groupattributes', array(
                    'attributes' => $groupergroupsdetail['attributes'],
                    'baseUrl' => $attrUrlBase
                )); ?>
            </div>
        </div>
    </div>
</div>

<?php if ($isuserowner === 'T') : ?>
    <div class="modal modal-primary fade" tabindex="-1" id="subscribers">
        <div class="modal-dialog modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Subscribers</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <?php echo $this->element('Components/subscriberList', array('subscribers' => $groupergroupssubscribers)); ?>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-grouper btn btn-link" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>