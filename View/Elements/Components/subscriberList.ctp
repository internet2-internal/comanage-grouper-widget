<ul class="list-group list-group-flush">
    <?php foreach ($subscribers as $sub): ?>
    <li class="list-group-item"><?php echo $sub['name']; ?> - <?php echo $sub['email']; ?></li>
    <?php endforeach; ?>
</ul>