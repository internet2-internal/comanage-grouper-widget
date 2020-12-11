<?php

App::uses('GrouperApiAccess', 'GrouperLite.Lib/');

class GrouperUser extends GrouperLiteAppModel
{
  //TODO - Add input validation
  //TODO - Remove the returns, since just used for debugging and testing.
  public $name = "GrouperGroup";
  public $grouperAPI;

  public function __construct()
  {
    $this->grouperAPI = new GrouperApiAccess();
  }

  public function getUser($userId)
  {
    $args = array();
    $args['conditions']['userId'] = $userId;
    return $this->grouperAPI->getGrouperUser($args);
  }

}
