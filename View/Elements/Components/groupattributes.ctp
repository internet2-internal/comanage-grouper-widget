<?php if (count($attributes) > 0) : ?>
    <table class="table table-striped w-100">
        <thead>
            <tr>
                <th class="attr"><?php echo _txt('pl.grouperlite.table.attribute-name'); ?></th>
                <th class="attr definition"><?php echo _txt('pl.grouperlite.table.attribute-description'); ?></th>
                <th class="attr action"><?php echo _txt('pl.grouperlite.table.action'); ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($attributes as $attr) : ?>
                <tr>
                    <td><?php echo $attr['attributeDefNameName']; ?></td>
                    <td><?php echo $attr['attributeDefName'] ?></td>
                    <td>
                        <a href="<?php echo $baseUrl . $attr['attributeDefNameId']; ?>" class="btn btn-grouper btn btn-primary btn btn-raised btn btn-block" target="_blank" role="button">
                            <?php echo _txt('pl.grouperlite.action.view'); ?> <em class="material-icons mt-0 ml-1" aria-hidden="true">link</em>
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
<?php if (count($attributes) < 1) : ?>
    <div class="alert alert-info">
        <p class="lead mb-0 text-center"><?php echo _txt('pl.grouperlite.attributes.zero-state'); ?></p>
    </div>
<?php endif; ?>