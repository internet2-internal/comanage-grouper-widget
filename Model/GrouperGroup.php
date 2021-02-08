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

  /** @var string $name used by CakePHP for locating model */
  public $name = "GrouperGroup";

  /** @var GrouperApiAccess $grouperAPI */
  public $grouperAPI = null;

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

  /**
   * Verifies if user is an owner/admin of a group and then stores results in Session.
   * Session variable is reset on Group Creation and Group Deletion
   *
   * @see GrouperGroup::resetUserOwner()
   *
   * @param string $userId Id of User
   * @return String T or F
   * @throws GrouperLiteException
   *
   */
  public function isUserOwner(string $userId) {
    if (CakeSession::check('Plugin.Grouper.isUserOwner')) {
      return CakeSession::read('Plugin.Grouper.isUserOwner');
    }

    $this->initApi();

    try {
      $args = array();
      $args['conditions']['userId'] = $userId;

      $ownGroups = $this->grouperAPI->getOwnerGroups($args);

      if (count($ownGroups) > 0) {
        CakeSession::write('Plugin.Grouper.isUserOwner', 'T');
        return 'T';
      }
      CakeSession::write('Plugin.Grouper.isUserOwner', 'F');
      return 'F';

    } catch (Exception $e) {
      CakeLog::write('error', 'GrouperLite Model - isUserOwner: An error occurred');
      throw $e;
    }
  }

  /**
   * Private function used to reset the IsUserOwner Session variable,
   * that maintains the status of a user being an owner/admin of a group
   *
   * @see GrouperGroup::isUserOwner()
   */
  private function resetUserOwner() {
    if (CakeSession::check('Plugin.Grouper.isUserOwner')) {
      CakeSession::delete('Plugin.Grouper.isUserOwner');
    }
  }

  /**
   * Return all Groups that a User belongs to in Grouper.
   * Will also add Optin Groups and flag them as joined so can display Optout option in UI.
   *
   * @param string $userId Id of User
   * @return array Records of Groups from Grouper that the User belongs to
   * @throws GrouperLiteException
   *
   */
  public function filteredMemberOfGroups(string $userId) {
    $this->initApi();

    try {
      $memberOfGroups = $this->memberOfGroups($userId);

      $args = array();
      $args['conditions']['userId'] = $userId;
      // Determine which groups can be left by user, if want.
      $optInGroups = $this->grouperAPI->getOptinGroups($args);

      foreach($memberOfGroups as &$memberOfGroup) {
        foreach($optInGroups as $key => $value) {
          if ($value['name'] == $memberOfGroup['name']) {
            //Match!
            $memberOfGroup['optedin'] = true;
            //Remove Optin group since already found and now less loops
            unset($optInGroups[$key]);
            break;
          }
        }
      }
      return $this->getFriendlyName($memberOfGroups);

    } catch (Exception $e) {
      CakeLog::write('error', 'GrouperLite Model - filteredMemberOfGroups: An error occurred');
      throw $e;
    }
  }

  /**
   * Internal process used by other functions to fetch Groups the User is a member of
   *
   * @param string $userId Id of User
   * @return array Records of Groups from Grouper that the User belongs to
   * @throws GrouperLiteException
   *
   */
  private function memberOfGroups(string $userId) {

    try {
      $args = array();
      $args['conditions']['userId'] = $userId;

      return $this->grouperAPI->getGrouperMemberOfGroups($args);

    } catch (Exception $e) {
      CakeLog::write('error', 'GrouperLite Model - memberOfGroups: An error occurred');
      throw $e;
    }
  }

  /**
   * Gets the Grouper Groups params and values as well as its associated attributes.
   *
   * @param string $groupName Name of Group, do not confuse with DisplayName field!
   * @return array An set of attributes associated to a specific Grouper Group
   * @throws GrouperLiteException
   */
  public function groupDescriptions(string $groupName) {
    $this->initApi();

    try {
      $args = array();
      $args['conditions']['groupName'] = $groupName;

      $groupDescription = $this->grouperAPI->getGrouperGroupDescription($args);
      //make call to get attributes for group
      $grouperAtt = new GrouperAttribute();
      $groupAttributes = $grouperAtt->getGroupAttributes($groupName);

      $groupDescription[0]["attributes"] = $groupAttributes;
      return $groupDescription;

    } catch (Exception $e) {
      CakeLog::write('error', 'GrouperLite Model - groupDescriptions: An error occurred');
      throw $e;
    }

  }

  /**
   * Process for User to Leave a Group
   *
   * @param string $userId Id of User
   * @param string $groupName Name of Group Leaving, do not confuse with DisplayName field!
   * @return bool True|False
   * @throws GrouperLiteException
   *
   */
  public function leaveGroup(string $userId, string $groupName) {
    $this->initApi();

    try {
      $args = array();
      $args['conditions']['LeaveJoin'] = 'Leave';
      $args['conditions']['userId'] = $userId;
      $args['conditions']['groupName'] = $groupName;

      return $this->grouperAPI->grouperGroupLeaveOrJoin($args);

    } catch (Exception $e) {
      CakeLog::write('error', 'GrouperLite Model - leaveGroup: An error occurred');
      throw $e;
    }
  }

  /**
   * Process for User to Join a Group
   *
   * @param string $userId Id of User
   * @param string $groupName Name of Group Joining, do not confuse with DisplayName field!
   * @return bool True|False
   * @throws GrouperLiteException
   *
   */
  public function joinGroup(string $userId, string $groupName) {
    $this->initApi();

    try {
      $args = array();
      $args['conditions']['LeaveJoin'] = 'Join';
      $args['conditions']['userId'] = $userId;
      $args['conditions']['groupName'] = $groupName;

      return $this->grouperAPI->grouperGroupLeaveOrJoin($args);

    } catch (Exception $e) {
      CakeLog::write('error', 'GrouperLite Model - joinGroup: An error occurred');
      throw $e;
    }
  }

  /**
   * Return all Grouper Groups that the User has a role of owner/admin
   *
   * @param string $userId
   * @return array
   * @throws GrouperLiteException
   *
   */
  public function ownerGroups(string $userId) {
    $this->initApi();

    try {
      $args = array();
      $args['conditions']['userId'] = $userId;

      $ownGroups = $this->grouperAPI->getOwnerGroups($args);
      $ownerGroups = $this->getFriendlyName($ownGroups);

      return $ownerGroups;

    } catch (Exception $e) {
      CakeLog::write('error', 'GrouperLite Model - ownerGroups: An error occurred');
      throw $e;
    }
  }

  /**
   * Return all Groups the User can JOIN
   * Get all Groups with Optin attribute set and display ones User can join.
   * Will Match up with Groups User is already a member of to determine which Optin groups to not display
   *
   * @param string $userId Id of user
   * @return array Listing of Optin groups available in Grouper
   * @throws GrouperLiteException Captured in Controller
   */
  public function optinGroups(string $userId) {
    $this->initApi();

    try {
      $args = array();
      $args['conditions']['userId'] = $userId;

      $joinOrLeave = $this->grouperAPI->getOptinGroups($args);
      $userGroups = $this->memberOfGroups($userId);

      //See if Optin group match any of the groups user already belongs to.
      foreach ($joinOrLeave as $key => $value) {
        foreach ($userGroups as $userGroup) {
          if ($value['name'] == $userGroup['name']) {
            //Match!!
            //Removing as already a member of.
            unset($joinOrLeave[$key]);
            break;
          }
        }
      }
      return $this->getFriendlyName($joinOrLeave);

    } catch (Exception $e) {
      CakeLog::write('error', 'GrouperLite Model - optinGroups: An error occurred');
      throw $e;
    }
  }

  /**
   * Creates a new Grouper Group
   *
   * @param string $userId Id of user
   * @param string $groupName Display Name of Group creating, do not confuse with Name field that is ID!
   * @param string $stemName Full Stem (Folder) Name in format of 'stem:substem:subsubstem'
   * @param string $groupDesc Description of Group creating
   * @return bool True if saved | False if already created
   * @throws GrouperLiteException
   *
   */
  public function createGroup(string $userId, string $groupName, string $stemName, string $groupDesc) {
    $this->initApi();

    try {
      $args = array();
      $args['conditions']['groupType'] = 'Optins';
      $args['conditions']['userId'] = $userId;
      $args['conditions']['groupName'] = $groupName;
      $args['conditions']['stemName'] = $stemName;
      $args['conditions']['groupDescription'] = $groupDesc;

      // Reset Session variable that shows if User is an owner or not
      $this->resetUserOwner();

      return $this->grouperAPI->createUpdateGroup($args);

    } catch (Exception $e) {
      CakeLog::write('error', 'GrouperLite Model - createGroup: An error occurred');
      throw $e;
    }
  }

  /**
   * Get Grouper Stems where User has authority to create a Grouper Group
   *
   * @param string $userId Id of User
   * @return array Stem records
   * @throws GrouperLiteException
   */
  public function getOwnerStems(string $userId) {
    $this->initApi();

    try {
      $args = array();
      $args['conditions']['userId'] = $userId;

      return $this->grouperAPI->getOwnerStems($args);

    } catch (Exception $e) {
      CakeLog::write('error', 'GrouperLite Model - getOwnerStems: An error occurred');
      throw $e;
    }
  }

  /**
   * Search for Groups/Lists related to Search term.
   * Will import all records the user can see and then do search in this code rather than call Grouper WS Search
   * functionality.  This is due to the fact that the grouperName is autogenerated and this app needs to search
   * attributes which the Grouper WS does not do.
   *
   * @param string $userId Id of User
   * @param string $searchCriteria Search term entered by user
   * @param string $page Page where search was executed, so can search correct criteria
   * @return array Records that meet search criteria
   * @throws GrouperLiteException Captured in Controller
   */
  public function getSearchedGroups(string $userId, string $searchCriteria, string $page) {
    $this->initApi();

    try {
      // Current list of views that search can be executed from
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

    } catch (Exception $e) {
      CakeLog::write('error', 'GrouperLite Model - getSearchedGroups: An error occurred');
      throw $e;
    }
  }

  /**
   * Determine if result set contains friendly name, if so add as a new attribute in result set
   *
   * @param array $groups Current result set of Groups
   * @return array Same result set with added param for friendly name
   *
   */
  private function getFriendlyName(array $groups) {

    //NOT fetching attributes now, just using name display name as friendly name, if different from name field
    foreach ($groups as &$group) {
      //$group['friendlyName'] = $group['displayName'];
      $nameSections = explode(':', $group['name']);
      $friendlySections = explode(':', $group['displayName']);
      $numberNameSections = count($nameSections);
      for($x = 0; $x < $numberNameSections; $x++){
        if ($nameSections[$x] == $friendlySections[$x]) {
          unset($friendlySections[$x]);
        }
      }
      $group['friendlyName'] = implode(':', $friendlySections);
      if(strlen($group['friendlyName']) == 0 ){
        $group['friendlyName'] = $group['name'];
      }
    }

    return $groups;

    /* Old Process, keeping in case changes back!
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
    }*/
  }

}
