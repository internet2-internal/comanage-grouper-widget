<div class="flash-container">
<?php echo $this->Flash->render(); ?>
</div>
<script type="text/javascript">
    $('.message').click(function (ev) {
        $(this).remove();
    });
</script>