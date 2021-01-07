<div id="grouper-plugin" class="pt-2">
    <div class="d-flex align-items-center">
        <h2><?php echo $title; ?></h2>
    </div>
</div>
<?php
echo $this->Form->create('CoGrouperLites');
echo $this->Form->input('connUrl');
echo $this->Form->input('connVer');
echo $this->Form->input('connUser');
echo $this->Form->input('connPass');
echo $this->Form->input('id', array('type' => 'hidden'));
echo $this->Form->end('Save Post');
?>