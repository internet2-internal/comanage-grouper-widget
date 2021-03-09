
<table class="table table-striped">
    <tbody>
        <?php foreach ($subscribers as $sub) : ?>
            <tr>
                <td><?php echo $sub['name']; ?></td>
                <td><?php echo $sub['id']; ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>