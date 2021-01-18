<?php

App::uses('GrouperApiAccess', 'GrouperLite.Lib/');
App::uses('GrouperAttribute', 'GrouperLite.Model/');

class GrouperGroup extends GrouperLiteAppModel
{
  //TODO - Add input validation, possibly???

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

  /**
   * @var string
   */
  //TODO - get name of Friendly name attribute that can be used for pulling the friendly name
  private $friendly = 'sandbox:testAttributeName';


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

    $ownGroups = $this->grouperAPI->getGrouperGroups($args);

    //Now for each group need to pull in friendly name attribute.
    foreach ($ownGroups as &$ownGroup) {
      $ownGroup['friendlyName'] = $ownGroup['displayName'];
      $attributes = $this->grouperAPI->getGroupAttributes(array('conditions' => array('groupName' => $ownGroup['displayName'])));
      foreach ($attributes as $attribute) {
        if ($attribute['attributeDefNameName'] == $this->friendly) {
          if (isset($attribute['wsAttributeAssignValues'][0]['valueSystem'])) {
            $ownGroup['friendlyName'] = $attribute['wsAttributeAssignValues'][0]['valueSystem'];
          }
          break;
        }
      }
    }

    return $ownGroups;

  }

  public function optinGroups($userId)
  {
    $args = array();
    $args['conditions']['groupType'] = 'Optins';
    $args['conditions']['userId'] = $userId;

    $joinOrLeave = $this->grouperAPI->getGrouperGroups($args);
    $userGroups = $this->userGroups($userId);

    //See if Optin group match any of the groups belong to already.
    foreach ($joinOrLeave as &$groupsJoL) {
      foreach ($userGroups as $userGroup) {
        $groupsJoL['member'] = false;
        if ($groupsJoL['name'] == $userGroup['name']) {
          //Match!!
          $groupsJoL['member'] = true;
          break;
        }
      }
    }

    //Now for each group need to pull in friendly name attribute.
    foreach ($joinOrLeave as &$jol) {
      $jol['friendlyName'] = $jol['displayName'];
      $attributes = $this->grouperAPI->getGroupAttributes(array('conditions' => array('groupName' => $jol['displayName'])));
      foreach ($attributes as $attribute) {
        if ($attribute['attributeDefNameName'] == $this->friendly) {
          if (isset($attribute['wsAttributeAssignValues']['valueSystem'])) {
            $jol['friendlyName'] = $attribute['wsAttributeAssignValues']['valueSystem'];
          }
          break;
        }
      }
    }

    return $joinOrLeave;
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

  /**
   * Search for Groups/Lists related to Search term.
   * Will import all records the user can see and then do search here rather than call Grouper WS Search
   * functionality.  This is due to the fact that the grouperName is autogenerated and this app needs to search
   * attributes which the Grouper WS does not do.
   *
   * @param $userId
   * @param $searchCriteria
   * @param $page
   * @return array
   */
  public function getSearchedGroups($userId, $searchCriteria, $page) {
    $args = array();
    $args['conditions']['userId'] = $userId;

    if($page == 'groupOptin') {
      $pageResults = $this->optinGroups($userId);
    } elseif ($page == 'groupOwner') {
      $pageResults = $this->ownerGroups($userId);
    } else {
      $pageResults = array();
    }

    $returnResults = array();

    foreach($pageResults as $result) {
      $match = preg_grep("/$searchCriteria/i", $result);
      if (!empty($match)) {
        $returnResults[] = $result;
      }
    }

    return $returnResults;
  }


}
