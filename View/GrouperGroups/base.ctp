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

print $this->element('GrouperLite.base-styles');
print $this->Html->css('GrouperLite.co-grouper-plugin') . "\n    ";
print $this->Html->script('vue/vue-3.2.31.global.prod.js');

?>
<?php echo $this->element('GrouperLite.Components/plugins'); ?>

<?php
$this->Html->addCrumb(_txt('pl.grouperlite.crumb.root'), array('controller' => 'grouper_groups', 'action' => 'groupmember'), array('prepend' => true));
?>



<!-- Load JavaScript -->


<div id="grouper-plugin" class="grouper pt-2">
    <div class="d-flex align-items-center mb-4">
        <?php print $this->Html->image('GrouperLite.Grouper.jpg', array('class' => 'img-fluid mr-2', 'style' => 'height: 50px')); ?>
        <h1 class="h2"><?php echo $title; ?></h1>
        <!--<div class="ml-auto"><a href="#">Why Grouper?</a></div>-->
    </div>
    
    <?php echo $this->fetch('content'); ?>
</div>

<script>
    $('.grouper-table .collapse-btn').on('click', function(ev) {
        var btn = $(ev.currentTarget);
        if (btn.hasClass('collapsed')) {
            btn.find('em.material-icons').text('arrow_drop_down');
        } else {
            btn.find('em.material-icons').text('arrow_right');
        }
    });

    $('.collapse-wg-working-group-parent').on('hide.bs.collapse', function(ev) {
        $(this).siblings('.collapse-wg-working-group').collapse('hide');
        $(this).parent().find('.collapse-btn .material-icons').text('arrow_right');
    });
</script>