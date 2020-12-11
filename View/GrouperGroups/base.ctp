<?php
$this->Html->css('GrouperLite.co-grouper-plugin', array('inline' => false));
?>
        
<div id="grouper-plugin" class="p-4">
    <div class="d-flex align-items-center">
        <h2><?php echo($title); ?></h2>
    </div>
    <?php echo $this->fetch('content'); ?>
</div>