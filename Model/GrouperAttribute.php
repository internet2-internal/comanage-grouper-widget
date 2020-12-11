<?php

App::uses('GrouperApiAccess', 'GrouperLite.Lib/');

class GrouperAttribute extends GrouperLiteAppModel
{
  //TODO - Add input validation

  public $name = "GrouperAttribute";
  public $grouperAPI;

  public function __construct()
  {
    $this->grouperAPI = new GrouperApiAccess();
  }

  public function groupAttributes($groupName)
  {
    $args = array();
    $args['conditions']['groupName'] = $groupName;

    return $this->grouperAPI->getGroupAttributes($args);
  }



}
