<?php $this->extend('/GrouperGroups/base'); ?>
<?php
$baseUrl = 'https://grouper.staging.at.internet2.edu/grouper/';
$path = 'grouperUi/app/UiV2Main.index';
$groupOperation = '?operation=UiV2Group.viewGroup&groupId=';
$groupUrlBase = $baseUrl.$path.$groupOperation;
$attrOperation = '?operation=UiV2AttributeDefName.viewAttributeDefName&attributeDefNameId=';
$attrUrlBase = $baseUrl.$path.$attrOperation;
?>

<div>
    <div class="border-bottom py-4 mb-4 d-flex justify-content-between">
        <h2><strong>Group: </strong><?php echo $groupergroupsdetail['displayName']; ?></h2>
        <div>
            <a href="<?php echo $groupUrlBase.$groupergroupsdetail['uuid']; ?>" class="btn btn-grouper btn btn-primary btn btn-raised" target="_blank" role="button">
                View Group in Grouper &nbsp;
                <i class="fa fa-external-link"></i>
            </a>
        </div>
    </div>
    <div class="row">
        <div class="col-xl-6 col-xs-12 group-details">
            <h3>Group Properties</h3>
            <div class="form-group row no-gutters bg-lighter">
                <label for="folder" class="col-sm-3 col-form-label font-weight-bold">Display Name:</label>
                <div class="col-sm-9 form-control-plaintext">
                    <?php echo $groupergroupsdetail['displayName']; ?>
                </div>
            </div>
            <div class="form-group row no-gutters bg-light">
                <label for="folder" class="col-sm-3 col-form-label font-weight-bold">Grouper Name:</label>
                <div class="col-sm-9 form-control-plaintext">
                    <?php echo $groupergroupsdetail['name']; ?>
                </div>
            </div>
            <div class="form-group row no-gutters bg-lighter">
                <label for="folder" class="col-sm-3 col-form-label font-weight-bold">Display Extension:</label>
                <div class="col-sm-9 form-control-plaintext">
                    <?php echo $groupergroupsdetail['displayExtension']; ?>
                </div>
            </div>
            <div class="form-group row no-gutters bg-light">
                <label for="folder" class="col-sm-3 col-form-label font-weight-bold">Extension:</label>
                <div class="col-sm-9 form-control-plaintext">
                    <?php echo $groupergroupsdetail['extension']; ?>
                </div>
            </div>
            <div class="form-group row no-gutters bg-lighter">
                <label for="name" class="col-sm-3 col-form-label font-weight-bold">Enabled:</label>
                <div class="col-sm-9 form-control-plaintext">
                    <?php echo $groupergroupsdetail['enabled']; ?>
                </div>
            </div>
            <div class="form-group row no-gutters bg-light">
                <label for="folder" class="col-sm-3 col-form-label font-weight-bold">Type of Group:</label>
                <div class="col-sm-9 form-control-plaintext">
                    <?php echo $groupergroupsdetail['typeOfGroup']; ?>
                </div>
            </div>
            <div class="form-group row no-gutters bg-lighter">
                <label for="name" class="col-sm-3 col-form-label font-weight-bold">UUID:</label>
                <div class="col-sm-9 form-control-plaintext">
                    <?php echo $groupergroupsdetail['uuid']; ?>
                </div>
            </div>
        </div>
        <div class="col-xl-6 col-xs-12">
            <div class="table-responsive">
                <h3>Attributes</h3>
                <table class="table table-striped w-100">
                    <thead>
                        <tr>
                            <th class="attr descr">Attribute name</th>
                            <th class="attr definition">Attribute description</th>
                            <th class="attr action">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($groupergroupsdetail['attributes'] as $attr): ?>
                            <tr>
                                <td><a href="/"><?php echo $attr['displayName']; ?></a></td>
                                <td><?php echo $attr['description'] ?></td>
                                <td>
                                    <a href="<?php echo $attrUrlBase.$attr['uuid']; ?>" class="btn btn-grouper btn btn-primary btn btn-raised btn btn-block" target="_blank" role="button">
                                        View <i class="fa fa-external-link"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
