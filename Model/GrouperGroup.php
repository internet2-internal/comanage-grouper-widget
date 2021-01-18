<?php

App::uses('GrouperApiAccess', 'GrouperLite.Lib/');
App::uses('GrouperAttribute', 'GrouperLite.Model/');

class GrouperGroup extends GrouperLiteAppModel
{
  //TODO - Add input validation, possibly???

  public $name = "GrouperGroup";
  public $grouperAPI;

  /**
   * @var string
   */
  //TODO - get name of Friendly name attribute that can be used for pulling the friendly name
  private $friendly = 'sandbox:testAttributeName';


  public function __construct() {
    parent::__construct();
    $this->grouperAPI = new GrouperApiAccess();

  }

  private function memberOfGroups($userId) {
    $args = array();
    $args['conditions']['userId'] = $userId;

    return $this->grouperAPI->getGrouperMemberOfGroups($args);
  }


  public function filteredMemberOfGroups($userId) {
    //Need to filter out the optin joined groups

    $memberOfGroups = $this->memberOfGroups($userId);

    $args = array();
    $args['conditions']['userId'] = $userId;
    $optInGroups = $this->grouperAPI->getOptinGroups($args);

    foreach($memberOfGroups as $key => $value) {
      foreach($optInGroups as $optInGroup) {
        if ($optInGroup['name'] == $value['name']) {
          unset($memberOfGroups[$key]);
        }
      }
    }

    return $memberOfGroups;
  }

  public function groupDescriptions($groupName) {
    $args = array();
    $args['conditions']['groupName'] = $groupName;


    $groupDescription = $this->grouperAPI->getGrouperGroupDescription($args);
    //make call to get attributes for group
    $grouperAtt = new GrouperAttribute();
    $groupAttributes = $grouperAtt->groupAttributes($groupName);

    $groupDescription[0]["attributes"] = $groupAttributes;

    return $groupDescription;
  }

  public function leaveGroup($userId, $groupName) {
    $args = array();
    $args['conditions']['LeaveJoin'] = 'Leave';
    $args['conditions']['userId'] = $userId;
    $args['conditions']['groupName'] = $groupName;

    return $this->grouperAPI->grouperGroupLeaveOrJoin($args);
  }

  public function joinGroup($userId, $groupName) {
    $args = array();
    $args['conditions']['LeaveJoin'] = 'Join';
    $args['conditions']['userId'] = $userId;
    $args['conditions']['groupName'] = $groupName;

    return $this->grouperAPI->grouperGroupLeaveOrJoin($args);
  }

  public function ownerGroups($userId) {
    $args = array();
    $args['conditions']['userId'] = $userId;

    $ownGroups = $this->grouperAPI->getOwnerGroups($args);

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

  public function optinGroups($userId) {
    $args = array();
    $args['conditions']['userId'] = $userId;

    $joinOrLeave = $this->grouperAPI->getOptinGroups($args);
    $userGroups = $this->memberOfGroups($userId);

    //See if Optin group match any of the groups belong to already.
    foreach ($joinOrLeave as &$groupsJoL) {
      foreach ($userGroups as $key => $value) {
        $groupsJoL['member'] = false;
        if ($groupsJoL['name'] == $value['name']) {
          //Match!!
          $groupsJoL['member'] = true;
          //I am removing entry for faster processing of loop
          unset($userGroups[$key]);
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

  public function createGroup($userId, $groupName, $stemName, $groupDesc) {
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
    } elseif ($page == 'groupMember') {
      $pageResults = $this->filteredMemberOfGroups($userId);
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
