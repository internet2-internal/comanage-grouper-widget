<?php
/**
 * COmanage Registry Grouper Lite Widget Groups Model
 *
 * Portions licensed to the University Corporation for Advanced Internet
 * Development, Inc. ("UCAID") under one or more contributor license agreements.
 * See the NOTICE file distributed with this work for additional information
 * regarding copyright ownership.
 *
 * UCAID licenses this file to you under the Apache License, Version 2.0
 * (the "License"); you may not use this file except in compliance with the
 * License. You may obtain a copy of the License at:
 *
 * http://www.apache.org/licenses/LICENSE-2.0
 *
 * Unless required by applicable law or agreed to in writing, software
 * distributed under the License is distributed on an "AS IS" BASIS,
 * WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
 * See the License for the specific language governing permissions and
 * limitations under the License.
 *
 * @link          http://www.internet2.edu/comanage COmanage Project
 * @package       registry-plugin
 * @since         COmanage Registry v3.2.0
 * @license       Apache License, Version 2.0 (http://www.apache.org/licenses/LICENSE-2.0)
 */

App::uses('GrouperApiAccess', 'GrouperLite.Lib/');
App::uses('GrouperAttribute', 'GrouperLite.Model/');

/***
 * Class GrouperGroup
 *
 * Model class that does most of the heavy lifting in Grouper Lite Widget
 */
class GrouperGroup extends GrouperLiteAppModel
{
  //TODO - Add input validation, possibly???
  /** @var string $name used by CakePHP for locating model */
  public $name = "GrouperGroup";

  /** @var GrouperApiAccess $grouperAPI */
  public $grouperAPI = null;

  //TODO - get name of Friendly name attribute that can be used for pulling the friendly name
  private $friendly = 'sandbox:testAttributeName';

  /**
   * Used to instantiate API class
   *
   * Tried to use the constructor for GrouperGroup to set this but it was triggering the GrouperAPIAccess class
   * to instantiate before the Controller was able populate the connection settings from the DB into the Session,
   * so error was being thrown.
   * Now will call this before each function call to verify set.
   */
  private function initApi() {
    if ($this->grouperAPI == null) {
      $this->grouperAPI = new GrouperApiAccess();
    }
  }


  private function memberOfGroups($userId) {
    $this->initApi();

    $args = array();
    $args['conditions']['userId'] = $userId;

    return $this->grouperAPI->getGrouperMemberOfGroups($args);
  }

  /**
   * Return all Groups that a User belongs to in Grouper.
   * Will also compare against  Optin Groups to determine if User given option to Optout of the Group
   *
   * @param string $userId Id of User
   * @return array Records of Groups in Grouper that the User belongs to
   * @throws GrouperLiteException
   *
   */
  public function filteredMemberOfGroups(string $userId) {
    $this->initApi();

    $memberOfGroups = $this->memberOfGroups($userId);

    $args = array();
    $args['conditions']['userId'] = $userId;
    // Determine which groups can be left by user, if want.
    $optInGroups = $this->grouperAPI->getOptinGroups($args);

    foreach($memberOfGroups as &$memberOfGroup) {
      foreach($optInGroups as $key => $value) {
        if ($value['name'] == $memberOfGroup['name']) {
          //Match!
          $memberOfGroup['member'] = true;
          //Remove Optin group since already found and now less loops
          unset($optInGroups[$key]);
          break;
        }
      }
    }

    return $this->getFriendlyName($memberOfGroups);
  }

  public function groupDescriptions($groupName) {
    $this->initApi();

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
    $this->initApi();

    $args = array();
    $args['conditions']['LeaveJoin'] = 'Leave';
    $args['conditions']['userId'] = $userId;
    $args['conditions']['groupName'] = $groupName;

    return $this->grouperAPI->grouperGroupLeaveOrJoin($args);
  }

  public function joinGroup($userId, $groupName) {
    $this->initApi();

    $args = array();
    $args['conditions']['LeaveJoin'] = 'Join';
    $args['conditions']['userId'] = $userId;
    $args['conditions']['groupName'] = $groupName;

    return $this->grouperAPI->grouperGroupLeaveOrJoin($args);
  }

  public function ownerGroups($userId) {
    $this->initApi();

    $args = array();
    $args['conditions']['userId'] = $userId;

    $ownGroups = $this->grouperAPI->getOwnerGroups($args);
    $ownerGroups = $this->getFriendlyName($ownGroups);

    return $ownerGroups;

  }

  /**
   * Get all Groups with Optin attribute set
   * Will Match up with Groups User is a member of to determine which Optin groups the user is
   * already a member of.
   *
   * @param string $userId Id of user
   * @return array Listing of Optin groups available in Grouper
   * @throws GrouperLiteException Captured in Controller
   */
  public function optinGroups(string $userId) {
    $this->initApi();

    $args = array();
    $args['conditions']['userId'] = $userId;

    $joinOrLeave = $this->grouperAPI->getOptinGroups($args);
    $userGroups = $this->memberOfGroups($userId);
    if(isset($joinOrLeave['errorMessage'])){
      return $joinOrLeave;
    }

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
    $groupsToOptin = $this->getFriendlyName($joinOrLeave);
    return $groupsToOptin;
  }

  public function createGroup($userId, $groupName, $stemName, $groupDesc) {
    $this->initApi();

    $args = array();
    $args['conditions']['groupType'] = 'Optins';
    $args['conditions']['userId'] = $userId;
    $args['conditions']['groupName'] = $groupName;
    $args['conditions']['stemName'] = $stemName;
    $args['conditions']['groupDescription'] = $groupDesc;

    return $this->grouperAPI->createUpdateGroup($args);
  }

  public function getOwnerStems($userId) {
    $this->initApi();

    $args = array();
    $args['conditions']['userId'] = $userId;

    return $this->grouperAPI->getOwnerStems($args);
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
    $this->initApi();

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

  /**
   * Determine if result set contains friendly name, if so add as a new attribute in result set
   *
   * @param array $groups Current result set of Groups
   * @return array Same result set with added param for friendly name
   * @throws GrouperLiteException
   *
   */
  private function getFriendlyName(array $groups) {
    $this->initApi();

    foreach ($groups as &$group) {
      $group['friendlyName'] = $group['displayName'];
      $attributes = $this->grouperAPI->getGroupAttributes(array('conditions' => array('groupName' => $group['displayName'])));
      foreach ($attributes as $attribute) {
        if ($attribute['attributeDefNameName'] == $this->friendly) {
          if (isset($attribute['wsAttributeAssignValues']['valueSystem'])) {
            $group['friendlyName'] = $attribute['wsAttributeAssignValues']['valueSystem'];
          }
          break;
        }
      }
    }
    return $groups;
  }

}
