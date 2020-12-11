<?php

App::uses('GrouperApiAccess', 'GrouperLite.Lib/');
App::uses('GrouperAttribute', 'GrouperLite.Model/');

class GrouperGroup extends GrouperLiteAppModel
{
  //TODO - Add input validation

  public $name = "GrouperGroup";
  public $grouperAPI;
  public $validate = array(
    'userId' => array(
      'rule' => 'alphaNumeric',
      'required' => true,
      'message' => 'No UserId was given, please try again.'
    ),
    'groupName' => array(
      'rule' => 'alphaNumeric',
      'required' => true,
      'message' => 'No Group Name was given, please try again.'
    ),
    'groupDesc' => array(
      'rule' => 'alphaNumeric',
      'required' => false,
      'message' => 'There is an error with the Group Description, please try again.'
    ),
    'stemName' => array(
      'rule' => 'alphaNumeric',
      'required' => false,
      'message' => 'Stem Name is incorrect, please try again.'
    ),
  );

  public function __construct()
  {
    parent::__construct();
    $this->grouperAPI = new GrouperApiAccess();
  }

  public function userGroups($userId)
  {
    $args = array();
    $args['conditions']['userId'] = $userId;

    return $this->grouperAPI->getGrouperUserGroups($args);
  }

  public function groupDescriptions($groupName)
  {
    $args = array();
    $args['conditions']['groupName'] = $groupName;


    $groupDescription = $this->grouperAPI->getGrouperGroupDescription($args);
    //make call to get attributes for group
    $grouperAtt = new GrouperAttribute();
    $groupAttributes = $grouperAtt->groupAttributes($groupName);

    $groupDescription[0]["attributes"] = $groupAttributes;

    return $groupDescription;
  }

  public function leaveGroup($userId, $groupName)
  {
    $args = array();
    $args['conditions']['LeaveJoin'] = 'Leave';
    $args['conditions']['userId'] = $userId;
    $args['conditions']['groupName'] = $groupName;

    return $this->grouperAPI->grouperGroupLeaveOrJoin($args);
  }

  public function joinGroup($userId, $groupName)
  {
    $args = array();
    $args['conditions']['LeaveJoin'] = 'Join';
    $args['conditions']['userId'] = $userId;
    $args['conditions']['groupName'] = $groupName;

    return $this->grouperAPI->grouperGroupLeaveOrJoin($args);
  }

  public function ownerGroups($userId)
  {
    $args = array();
    $args['conditions']['groupType'] = 'Owner';
    $args['conditions']['userId'] = $userId;

    return $this->grouperAPI->getGrouperGroups($args);
  }

  public function optinGroups($userId)
  {
    $args = array();
    $args['conditions']['groupType'] = 'Optins';
    $args['conditions']['userId'] = $userId;

    $returnsToJoinOrLeave = $this->grouperAPI->getGrouperGroups($args);
    $userGroups = $this->userGroups($userId);

    foreach ($returnsToJoinOrLeave as &$groupsJoL) {
      foreach ($userGroups as $userGroup) {
        $groupsJoL['member'] = false;
        if ($groupsJoL['name'] == $userGroup['name']) {
          //Match!!
          $groupsJoL['member'] = true;
          break;
        }
      }
    }

    return $returnsToJoinOrLeave;
  }

  public function createGroup($userId, $groupName, $stemName, $groupDesc)
  {
    $args = array();
    $args['conditions']['groupType'] = 'Optins';
    $args['conditions']['userId'] = $userId;
    $args['conditions']['groupName'] = $groupName;
    $args['conditions']['stemName'] = $stemName;
    $args['conditions']['groupDescription'] = $groupDesc;

    return $this->grouperAPI->createUpdateGroup($args);
  }

  public function getStemGroup($userId, $stemName) {
    $args = array();
    $args['conditions']['userId'] = $userId;
    $args['conditions']['stemName'] = $stemName;

    return $this->grouperAPI->getStemGroups($args);
  }

  public function getSearchedGroups($userId, $searchCriteria, $page) {
    $args = array();
    $args['conditions']['userId'] = $userId;
    $args['conditions']['search'] = $searchCriteria;

    $searchResults = $this->grouperAPI->searchGrouperGroups($args);
    if($page == 'groupOptin') {
      $pageResults = $this->optinGroups($userId);
    } elseif ($page == 'groupOwner') {
      $pageResults = $this->ownerGroups($userId);
    } else {
      $pageResults = array();
    }

    $returnResults = array();

    foreach ($pageResults as $pageGroup) {
      foreach ($searchResults as $searchGroup) {
        if ($pageGroup['uuid'] == $searchGroup['uuid']) {
          $returnResults[] = $pageGroup;
          break;
        }
      }
    }

    return $returnResults;
  }


}
