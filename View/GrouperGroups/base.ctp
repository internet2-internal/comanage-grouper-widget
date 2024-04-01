<?php

print $this->Html->meta(
  ['http-equiv' => 'Cache-Control', 'content' => 'no-cache, no-store, must-revalidate'],
  null,
  ['inline' => false]
);
print $this->Html->meta(
  ['http-equiv' => 'Pragma', 'content' => 'no-cache'],
  null,
  ['inline' => false]
);
print $this->Html->meta(
  ['http-equiv' => 'Expires', 'content' => '0'],
  null,
  ['inline' => false]
);

print $this->Html->script('GrouperLiteWidget.autocomplete.grouperplugin') . PHP_EOL;
print $this->Html->css('GrouperLiteWidget.co-grouper-base') . PHP_EOL;
print $this->Html->css('GrouperLiteWidget.co-grouper-plugin') . PHP_EOL;

$this->Html->addCrumb(_txt('pl.grouperlite.crumb.root'),
                      [
                        'controller' => 'grouper_groups',
                        'action' => 'groupmember'
                      ],
                      ['prepend' => true]
);
?>

<!-- Load JavaScript -->

<div id="grouper-plugin" class="grouper pt-2">
  <?= $this->fetch('content') ?>
</div>