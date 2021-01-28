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
        <h2><strong>Group: </strong><?php echo $groupergroupsdetail['displayName']; ?></h2>
        <div class="d-flex align-items-center">
            <button class="btn btn-primary mr-2">
                Edit Group
                <i class="fa fa-pencil fa-sm"></i>
            </button>
            <a href="<?php echo $groupUrlBase . $groupergroupsdetail['uuid']; ?>" class="btn btn-success mt-0" target="_blank" role="button">
                View in Grouper &nbsp;
                <i class="fa fa-external-link"></i>
            </a>
        </div>
    </div>
    <div class="row">
        <div class="col-xl-6 col-xs-12 group-details mb-4">
            <h3>Group Properties</h3>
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
        <div class="col-xl-6 col-xs-12">
            <h3>Subscribers</h3>
            <hr class="mb-0" />
            <?php echo $this->element('Components/subscriberList', array('subscribers' => array(
                array(
                    "name" => "Galena Munoz",
                    "email" => "ipsum.cursus.vestibulum@urnaconvalliserat.net",
                    "cou" => "Active, Member",
                    "org" => "Eu Corporation"
                ),
                array(
                    "name" => "Doris Santos",
                    "email" => "vitae@non.org",
                    "cou" => "Active, Filesource, Member",
                    "org" => "Aliquam LLC"
                )
            ))); ?>
        </div>
    </div>
</div>