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

  private $totalRecords = 0;

  /** @var string  Group whose members can create Groups via Template process */
  private $templateCreationGroup = 'ref:workinggroupadmins';

  /** @var string  Group whose members cannot see Grouper button, even if admin */
  private $grouperVisibleGroup = 'app:comanage:LiteUI:grouperVisible';

  private $wgStemsTopLevel = array(
    'ref:incommon-collab',
    'ref:internet2-collab'
  );

  // Current listing of groups that are associated to Working Groups
  private $wgStemsAllGroups = array(
    'app:jira',
    'app:confluence',
    'app:sympa:internet2',
    'app:sympa:incommon',
    'ref:incommon-collab',
    'ref:internet2-collab'
  );

  //Stem for email groups, only email groups using this stem are viewable
  private $emailStem = 'app:sympa';


  /**
   * Verifies if user is an owner/admin of a group and then stores results in Session.
   * Session variable is reset on Group Creation and Group Deletion
   *
   * @param string $userId Id of User
   * @return String T or F
   * @throws GrouperLiteException
   *
   * @see GrouperGroup::resetUserOwner()
   *
   */
  public function isUserOwner(string $userId)
  {
    if (CakeSession::check('Plugin.Grouper.isUserOwner')) {
      return CakeSession::read('Plugin.Grouper.isUserOwner');
    }

    $this->initApi();

    try {
      $args = array();
      $args['userId'] = $userId;

      $ownGroups = $this->grouperAPI->getOwnedGroups($args);

      if (count($ownGroups) > 0) {
        CakeSession::write('Plugin.Grouper.isUserOwner', 'T');
        return 'T';
      }
      CakeSession::write('Plugin.Grouper.isUserOwner', 'F');
      return 'F';

    } catch (Exception $e) {
      CakeLog::write('error', __METHOD__ . ': An error occurred');
      throw $e;
    }
  }

  /**
   * Verifies if user can see the Grouper link button. Even if owner, may be not allowed to see it.
   *
   * @param string $userId Id of User
   * @return String T or F
   * @throws GrouperLiteException
   *
   */
  public function isGrouperVisible(string $userId)
  {
    if (CakeSession::check('Plugin.Grouper.isGrouperVisible')) {
      return CakeSession::read('Plugin.Grouper.isGrouperVisible');
    }

    $this->initApi();

    try {
      $args = array();
      $args['userId'] = $userId;

      $memberOfGroups = $this->grouperAPI->getGrouperMemberOfGroups($args);

      $memberOfGroups = $this->grouperAPI->getGrouperMemberOfGroups($args);

      //now cycle through and see if part of correct group to be able to use template
      $member = 'F';
      foreach ($memberOfGroups as $memberOfGroup) {
        if ($memberOfGroup['name'] == $this->grouperVisibleGroup) {
          $member = 'T';
          break;
        }
      }

      if ($member == 'T') {
        CakeSession::write('Plugin.Grouper.isGrouperVisible', 'T');
        return 'T';
      } else {
        CakeSession::write('Plugin.Grouper.isGrouperVisible', 'F');
        return 'F';
      }

    } catch (Exception $e) {
      CakeLog::write('error', __METHOD__ . ': An error occurred');
      throw $e;
    }
  }


  /**
   * Used to instantiate API class
   *
   * Tried to use the constructor for GrouperGroup to set this but it was triggering the GrouperAPIAccess class
   * to instantiate before the Controller was able populate the connection settings from the DB into the Session,
   * so error was being thrown.
   * Now will call this before each function call to verify set.
   */
  private function initApi()
  {
    if ($this->grouperAPI == null) {
      $this->grouperAPI = new GrouperApiAccess();
    }
  }

  /**
   * NOT BEING USED
   * Listing of members in an email group
   *
   * @param array $conditions Listing of conditions for display of records, including UserId
   * @return array List of members that belong to email group
   * @throws GrouperLiteException
   *
   */
//  public function filteredMemberOfEmails(array $conditions)
//  {
//    $this->initApi();
//
//    try {
//      $memberOfEmails = $this->filteredMemberOfGroups($conditions);
//
//      // Strip out all Groups that are not in app:sympa Stem/Directory
//      foreach ($memberOfEmails as $key => $value) {
//        if (strpos(strtolower($value['name']), $this->emailStem) === false) {
//          unset($memberOfEmails[$key]);
//        }
//      }
//      return array_values($memberOfEmails);
//
//    } catch (Exception $e) {
//      CakeLog::write('error', __METHOD__ . ': An error occurred');
//      throw $e;
//    }
//
//  }

  /**
   * Return all Groups that a User belongs to in Grouper.
   * Will also add OptOut Groups and flag them as joined so can display Optout option in UI.
   *
   * @param array $conditions Listing of conditions for display of records, including UserId
   * @return array Records of Groups from Grouper that the User belongs to
   * @throws GrouperLiteException
   *
   */
  public function filteredMemberOfGroups(array $conditions)
  {
    $this->initApi();

    try {

      $memberOfGroups = $this->memberOfGroups($conditions);

      $conditions['groupType'] = 'optouts';
      // Determine which groups can be left by user, if want.
      $optOutGroups = $this->grouperAPI->getOptionalGroups($conditions);

      foreach ($memberOfGroups as &$memberOfGroup) {
        $memberOfGroup['optOut'] = false;
        foreach ($optOutGroups as $key => $value) {
          if ($value['name'] == $memberOfGroup['name']) {
            //Match!
            $memberOfGroup['optOut'] = true;
            //Remove Optin group since already found and now less loops
            unset($optOutGroups[$key]);
            break;
          }
        }
      }

      $groupResults =  array_values($memberOfGroups);
      return $this->getFriendlyWorkingGroupName($groupResults, 'member');

    } catch (Exception $e) {
      CakeLog::write('error', __METHOD__ . ': An error occurred');
      throw $e;
    }
  }

  /**
   * Internal process used by other functions to fetch Groups the User is a member of
   *
   * @param array $conditions Listing of conditions for display of records, including UserId
   * @return array Records of Groups from Grouper that the User belongs to
   * @throws GrouperLiteException
   *
   */
  private function memberOfGroups(array $conditions)
  {

    try {
      return $this->grouperAPI->getGrouperMemberOfGroups($conditions);

    } catch (Exception $e) {
      CakeLog::write('error', __METHOD__ . ': An error occurred');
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
  public function leaveGroup(string $userId, string $groupName)
  {
    $this->initApi();

    try {
      $args = array();
      $args['LeaveJoin'] = 'Leave';
      $args['userId'] = $userId;
      $args['groupName'] = $groupName;

      return $this->grouperAPI->grouperGroupLeaveOrJoin($args);

    } catch (Exception $e) {
      CakeLog::write('error', __METHOD__ . ': An error occurred');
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
  public function joinGroup(string $userId, string $groupName)
  {
    $this->initApi();

    try {
      $args = array();
      $args['LeaveJoin'] = 'Join';
      $args['userId'] = $userId;
      $args['groupName'] = $groupName;

      return $this->grouperAPI->grouperGroupLeaveOrJoin($args);

    } catch (Exception $e) {
      CakeLog::write('error', __METHOD__ . ': An error occurred');
      throw $e;
    }
  }

  /**
   * Return all Grouper Groups that the User has a role of owner/admin
   *
   * @param array $conditions Listing of conditions for display of records, including UserId
   * @return array
   * @throws GrouperLiteException
   *
   */
  public function ownerGroups(array $conditions)
  {
    $this->initApi();

    try {
      $resultSet = $this->grouperAPI->getOwnedGroups($conditions);
      return $this->getFriendlyName(array_values($resultSet));

    } catch (Exception $e) {
      CakeLog::write('error', __METHOD__ . ': An error occurred');
      throw $e;
    }
  }

  /**
   * Get members associated to a specific Grouper Group
   * NOTE: This list only shows members, it does not pull in other groups that may be attached in Grouper as
   * members
   *
   * @param array $conditions Listing of conditions for display of records
   * @param string $userId Id of User
   * @return array Listing of members in requested Grouper Group
   * @throws GrouperLiteException Captured in Controller
   *
   */
  public function membersInGroup(array $conditions, string $userId)
  {
    $this->initApi();

    $conditions['userId'] = $userId;

    try {
      $groupMembers = $this->grouperAPI->getMembersInGroup($conditions);

      if (count($groupMembers) < 1) {
        return $groupMembers;
      }

      $finalMembers = array();
      foreach ($groupMembers as $member) {
        if ($member['sourceId'] !== 'g:gsa') {
          $finalMembers[] = $member;
        }

      }
      return $finalMembers;

    } catch (Exception $e) {
      CakeLog::write('error', __METHOD__ . ': An error occurred');
      throw $e;
    }
  }

  /**
   * Add a member to a specific Grouper Group
   *
   * @param array $conditions Listing of conditions for display of records
   * @param string $userId Id of User
   * @return string success of Request
   * @throws GrouperLiteException Captured in Controller
   *
   */
  public function addMemberToGroup(array $conditions, string $userId)
  {
    $this->initApi();

    $conditions['userId'] = $userId;

    try {
      $resultAdd = $this->grouperAPI->addMemberToGroup($conditions);

      return $resultAdd;

    } catch (Exception $e) {
      CakeLog::write('error', __METHOD__ . ': An error occurred');
      throw $e;
    }
  }

  /**
   * Remove a member from a specific Grouper Group
   *
   * @param array $conditions Listing of conditions for display of records
   * @param string $userId Id of User
   * @return string success of Request
   * @throws GrouperLiteException Captured in Controller
   *
   */
  public function removeMemberToGroup(array $conditions, string $userId)
  {
    $this->initApi();

    $conditions['userId'] = $userId;

    try {
      $resultRemove = $this->grouperAPI->removeMemberToGroup($conditions);

      return $resultRemove;

    } catch (Exception $e) {
      CakeLog::write('error', __METHOD__ . ': An error occurred');
      throw $e;
    }
  }


  /**
   * Return all Groups the User can JOIN
   * Get all Groups with Optin attribute set and display ones User can join.
   * Will Match up with Groups User is already a member of to determine which Optin groups to not display
   *
   * @param array $conditions Listing of conditions for display of records, including UserId
   * @return array Listing of Optin groups available in Grouper
   * @throws GrouperLiteException Captured in Controller
   */
  public function optinGroups(array $conditions)
  {
    $this->initApi();

    try {
      $conditions['groupType'] = 'optins';

      $joinOrLeave = $this->grouperAPI->getOptionalGroups($conditions);
      $userGroups = $this->memberOfGroups($conditions);

      //See if Optin group match any of the groups user already belongs to.
      foreach ($joinOrLeave as $key => $value) {
        foreach ($userGroups as $userGroup) {
          if ($value['name'] == $userGroup['name']) {
            //Match!!
            //Removing from array since already a member of.
            unset($joinOrLeave[$key]);
            break;
          }
        }
      }

      return $this->getFriendlyName(array_values($joinOrLeave));

    } catch (Exception $e) {
      CakeLog::write('error', __METHOD__ . ': An error occurred');
      throw $e;
    }
  }

  /**
   * Determine if User can use the Grouper Template to create a Working Group.
   *
   * @param string $userId Id of User
   * @return string T for True and F for False
   * @throws GrouperLiteException
   */
  public function isTemplateUser(string $userId)
  {
    if (CakeSession::check('Plugin.Grouper.isTemplateUser')) {
      return CakeSession::read('Plugin.Grouper.isTemplateUser');
    }

    $this->initApi();

    try {
      $args = array();
      $args['userId'] = $userId;

      $memberOfGroups = $this->grouperAPI->getGrouperMemberOfGroups($args);

      //now cycle through and see if part of correct group to be able to use template
      $member = 'F';
      foreach ($memberOfGroups as $memberOfGroup) {
        if ($memberOfGroup['name'] == $this->templateCreationGroup) {
          $member = 'T';
          break;
        }
      }

      if ($member == 'T') {
        CakeSession::write('Plugin.Grouper.isTemplateUser', 'T');
        return 'T';
      }
      CakeSession::write('Plugin.Grouper.isTemplateUser', 'F');
      return 'F';

    } catch (Exception $e) {
      CakeLog::write('error', __METHOD__ . ': An error occurred');
      throw $e;
    }

  }

  /**
   * Create a new Grouper Group using the Template methodology in Grouper
   *
   * @param string $userId Id of User
   * @param array $groupData Data needed to create new Grouper Group via Template
   * @return array status and error message, if applicable
   * @throws GrouperLiteException
   *
   */
  public function createGroupWithTemplate(string $userId, array $groupData)
  {
    $this->initApi();

    try {
      //Need to massage incoming data to meet Grouper Template requirements
      $fields = array(
        'gsh_input_isSympa',
        'gsh_input_isSympaModerated',
        'gsh_input_isOptin',
        'gsh_input_isConfluence',
        'gsh_input_isJira'
      );
      // Template does not except true/false, so convert to string and send that way
      foreach ($fields as $field) {
        ($groupData[$field] == '0') ? $groupData[$field] = 'false' : $groupData[$field] = 'true';
      }

      $args = array();
      $args['userId'] = $userId;
      $args['data'] = $groupData;

      // Reset Session variable that shows if User is an owner or not
      $this->resetUserOwner();

      return $this->grouperAPI->createGroupWithTemplate($args);

    } catch (Exception $e) {
      CakeLog::write('error', __METHOD__ . ': An error occurred');
      throw $e;
    }

  }

  /**
   * Private function used to reset the IsUserOwner Session variable,
   * that maintains the status of a user being an owner/admin of a group
   *
   * @see GrouperGroup::isUserOwner()
   */
  private function resetUserOwner()
  {
    if (CakeSession::check('Plugin.Grouper.isUserOwner')) {
      CakeSession::delete('Plugin.Grouper.isUserOwner');
    }
  }

  /**
   * Search for Groups/Lists related to Search term.
   *
   * Will import all records the user can see and then do search in this code rather than call Grouper WS Search
   * functionality.  This is due to the fact that the grouperName is autogenerated and this app needs to search
   * attributes which the Grouper WS does not do.
   *
   * @param array $conditions Listing of conditions for display of records, including UserId
   * @return array Records that meet search criteria
   * @throws Exception Captured in Controller
   */
  public function getSearchedGroups(array $conditions)
  {
    $this->initApi();

    try {
      //Breakout page where search was called and forward to appropriate method for processing
      $page = $conditions['searchpage'];
      $pageResults = $this->$page($conditions);

      $returnResults = array();
      $searchCriteria = $conditions['searchcriteria'];

      foreach ($pageResults as $result) {
        $match = preg_grep("/$searchCriteria/i", $result);
        if (!empty($match)) {
          $returnResults[] = $result;
        }
      }

      if(isset($conditions['']) && $conditions['getSearchedGroups']){
        return $this->getFriendlyWorkingGroupName($returnResults, 'member');
      } else {
        return $returnResults;
      }

    } catch (Exception $e) {
      CakeLog::write('error', __METHOD__ . ': An error occurred');
      throw $e;
    }
  }


  /**
   * Return array of Working Groups for display on coManage site.
   * Logic is for each WG to have one key=>value of main WG name, then array of all associated
   * Groups.
   *
   * NOTE: This is a major hack due to Grouper not giving us the right logic for displaying, so have to run all
   * groups through a mapped listing of types of Groups in a WG to see if match and then parse and massage to display
   *
   * @param array $groups Listing of Groups
   * @return array Listing of Groups in WG format for display
   *
   */
  private function getFriendlyWorkingGroupName(array $groups, $method)
  {
    $arrayIndex = 0;
    $workingGroups = array();

    //First need to loop through all groups and pull in all top levels
    $topLevelWG = array();
    foreach ($groups as $group) {
      foreach ($this->wgStemsTopLevel as $stem) {
        $len = strlen($stem);
        if (substr(strtolower($group['name']), 0, $len) === $stem) {
          $stemSections = explode(':', $group['name']);
          //Get third section, since will always by after ref:something:here
          if (in_array($stemSections[2], $topLevelWG) === false) {
            $topLevelWG[] = $stemSections[2];
          }
        }
      }
    }

    //Loop through groups to see if possibly part of a Working Group
    foreach ($groups as &$group) {
      foreach ($this->wgStemsAllGroups as $stem) {
        $len = strlen($stem);
        // if match to name of group within WG mapping then start making a WG group array
        if (substr(strtolower($group['name']), 0, $len) === $stem) {
          $tempGroup = $group;
          if ($stem == 'ref:incommon-collab' || $stem == 'ref:internet2-collab') {
            $mainGroup = true;
          } else {
            $mainGroup = false;
          }
          $stemSections = explode(':', $group['name']);
          $displaySections = explode(':', $group['displayName']);
          //Get second to last stem section
          $sectionCount = 2;
          //If group not part of a top level WG, then do not show!
          if (in_array($stemSections[$sectionCount], $topLevelWG) === false) {
            break;
          }
          $tempGroup['WGName'] = $stemSections[$sectionCount];
          $tempGroup['WGShowName'] = $displaySections[$sectionCount];
          // Get user type, which is after the WG name
          if (isset($stemSections[$sectionCount + 1])) {
            $tempGroup['WGRole'] = $stemSections[$sectionCount + 1];
          } else {
            $tempGroup['WGRole'] = '';
          }
          $appCount = 0;
          $appName = '';
          foreach ($stemSections as $stemSection) {
            //Skip first entry
            if ($appCount > 0) {
              if ($appCount < $sectionCount) {
                if ($appCount == 1) {
                  $appName = $stemSection;
                } else {
                  $appName = $appName . " - " . $stemSection;
                }
              }
            }
            $appCount += 1;
          }
          //changed the way email list are displayed to actually show lists email address.
          if ($appName == 'sympa - internet2' || $appName == 'sympa - incommon') {
            if ($appName == 'sympa - internet2') {
              $appName = $tempGroup['WGName'] . '@lists.' . 'internet2.edu';
            } else {
              $appName = $tempGroup['WGName'] . '@lists.' . 'incommon.org';
            }

          }
          $tempGroup['WGApp'] = $appName;
          if ($method == 'member') {
            // Screening out groups owned since this page show memberships not ownership!
//            if ($tempGroup['WGRole'] !== 'admin' && $tempGroup['WGRole'] !== 'owner' && !$mainGroup ) {
//              $workingGroups[] = $tempGroup;
//            }
            if(!$mainGroup) {
              $workingGroups[] = $tempGroup;
              unset($groups[$arrayIndex]);
            }
          } else {
            $workingGroups[] = $tempGroup;
            unset($groups[$arrayIndex]);
          }
        }
      }
      $arrayIndex += 1;
    }
    $finalWorkingGroups = array();

    foreach ($workingGroups as $workingGroup) {
      //Need to set first group in final Working Group array
      if (count($finalWorkingGroups) == 0) {
        $finalWorkingGroups[] = array(
          'WGName' => $workingGroup['WGName'],
          'WGShowName' => $workingGroup['WGShowName'],
          'Groups' => array($workingGroup)
        );
      } else {
        $foundMatch = false;
        foreach ($finalWorkingGroups as &$finalWorkingGroup) {
          if ($finalWorkingGroup['WGName'] == $workingGroup['WGName']) {
            $finalWorkingGroup['WGShowName'] = $workingGroup['WGShowName'];
            $finalWorkingGroup['Groups'][] = $workingGroup;
            $foundMatch = true;
          }
        }
        if (!$foundMatch) {
          $finalWorkingGroups[] = array(
            'WGName' => $workingGroup['WGName'],
            'WGShowName' => $workingGroup['WGShowName'],
            'Groups' => array($workingGroup)
          );
        }
      }
    }

    $friendlyGroups = $this->getFriendlyName(array_values($groups));

    //Now need to add the groups back together for one set
    foreach ($friendlyGroups as $friendlyGroup) {
      $finalWorkingGroups[] = $friendlyGroup;
    }

    return $finalWorkingGroups;
  }


  /**
   * Determine if result set contains friendly name, if so add as a new attribute in result set
   * NOTE: Used by Ad-Hoc groups only, since WG are listed under a Grouping
   *
   * @param array $groups Current result set of Groups
   * @return array Same result set with added param for friendly name
   *
   */
  private function getFriendlyName(array $groups)
  {

    //According to Jira ICPCO-200, will only display the last section of the stem in UI and then hover over for rest.
    foreach ($groups as &$group) {
      $friendlySections = explode(':', $group['displayName']);
      $group['friendlyName'] = end($friendlySections);
    }

    return $groups;
  }

}
