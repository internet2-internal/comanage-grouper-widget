<table class="table table-striped w-100">
    <thead>
        <tr>
            <th class="attr">Attribute name</th>
            <th class="attr definition">Attribute description</th>
            <th class="attr action">Action</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($attributes as $attr): ?>
            <tr>
                <td><?php echo $attr['displayName']; ?></td>
                <td><?php echo $attr['description'] ?></td>
                <td>
                    <a href="<?php echo $baseUrl.$attr['uuid']; ?>" class="btn btn-grouper btn btn-primary btn btn-raised btn btn-block" target="_blank" role="button">
                        View <i class="fa fa-external-link"></i>
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>