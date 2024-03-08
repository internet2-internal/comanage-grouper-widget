<?php

echo $this->Html->meta(
    array('http-equiv' => 'Cache-Control', 'content' => 'no-cache, no-store, must-revalidate'),
    null,
    array('inline' => false)
);
echo $this->Html->meta(
    array('http-equiv' => 'Pragma', 'content' => 'no-cache'),
    null,
    array('inline' => false)
);
echo $this->Html->meta(
    array('http-equiv' => 'Expires', 'content' => '0'),
    null,
    array('inline' => false)
);

print $this->Html->script('GrouperLiteWidget.autocomplete.grouperplugin') . PHP_EOL;
print $this->element('GrouperLiteWidget.base-styles');
print $this->Html->css('GrouperLiteWidget.co-grouper-plugin') . PHP_EOL;


?>

<?php
$this->Html->addCrumb(_txt('pl.grouperlite.crumb.root'),
                      array(
                        'controller' => 'grouper_groups',
                        'action' => 'groupmember'
                      ),
                      array('prepend' => true));
?>

<!-- Load JavaScript -->

<div id="grouper-plugin" class="grouper pt-2">
    <?php echo $this->fetch('content'); ?>
</div>