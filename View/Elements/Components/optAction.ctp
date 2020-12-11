<form method="POST" action="<?php echo $this->Html->url(
    array('controller' => 'groupergroups', 'action' => $action)
)?>">
<input type="hidden" name="GroupName" value="<?php echo $group; ?>" />
  <?php
  // If a token was passed in, submit it as part of the form
  if(!empty($vv_petition_token)) {
    print $this->Form->hidden('token', array('default' => $vv_petition_token)) . "\n";
  }
  ?>
<button class="btn btn-raised btn-block btn-<?php echo $member ? 'danger' : 'success'; ?>" type="submit">
    <?php echo $member ? 'Leave' : 'Join' ?> group &nbsp;
    <i class="fa fa-<?php echo $member ? 'user-times' : 'users'; ?> fa-sm"></i>

</button>
</form>