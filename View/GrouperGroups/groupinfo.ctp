<!--nocache-->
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
        <h2><strong><?php echo _txt('pl.grouperlite.group.info.page-heading'); ?></strong> <?php echo $groupergroupsdetail['displayExtension']; ?></h2>
        <div class="d-flex align-items-center">

        </div>
    </div>
    <div class="row">
        <div class="col-xl-6 col-xs-12 group-details mb-4">
            <div class="d-flex align-items-center mb-3">
                <h3 class="mb-1"><?php echo _txt('pl.grouperlite.group.info.properties-heading'); ?></h3>
                <?php /* if ($isuserowner === 'T') : ?>
                    <button class="btn btn-grouper btn btn-primary btn btn-sm ml-4">
                        <?php echo _txt('pl.grouperlite.action.edit'); ?>
                        <em class="material-icons mt-0 ml-1" aria-hidden="true">edit</em>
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
<!--/nocache-->