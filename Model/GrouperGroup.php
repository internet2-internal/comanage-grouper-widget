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

App::uses('GrouperApiAccess', 'GrouperLiteWidget.Lib/');
App::uses('GrouperAttribute', 'GrouperLiteWidget.Model/');

/***
 * Class GrouperGroup
 *
 * Model class that does most of the heavy lifting in Grouper Lite Widget
 */
class GrouperGroup extends GrouperLiteWidgetAppModel
{
  // XXX According to the documentation (https://spaces.at.internet2.edu/display/Grouper/UI+Terminology)
  //     the displayExtension is the Friendly Name of the Group.

  /** @var string $name used by CakePHP for locating model */
  public $name = 'GrouperGroup';

  /** @var GrouperApiAccess $grouperAPI */
  private $grouperAPI = null;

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

  // Stem for email groups, only email groups using this stem are viewable
  private $emailStem = 'app:sympa';


  /**
   * Verifies if user is an owner/admin of a group and then stores results in Session.
   * Session variable is reset on Group Creation and Group Deletion
   *
   * @param string $userId Id of User
   * @return String T or F
   * @throws GrouperLiteWidgetException
   *
   * @see GrouperGroup::resetUserOwner()
   *
   * @since  COmanage Registry v4.4.0
   */
  public function isUserOwner(string $userId, array $cfg)
  {
    $this->initApi($cfg);

    try {
      $args = array();
      $args['userId'] = $userId;

      $ownGroups = $this->grouperAPI->getOwnedGroups($args);

      return count($ownGroups) > 0 ? 'T' : 'F';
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
   * @throws GrouperLiteWidgetException
   *
   * @since  COmanage Registry v4.4.0
   */
  public function isGrouperVisible(string $userId, array $cfg)
  {
    $member = 'F';

    $this->initApi($cfg);
    $args = [];
    $args['userId'] = $userId;

    try {
      $memberOfGroups = $this->grouperAPI->getGrouperMemberOfGroups($args,
                                                                    GrouperSpecialGroups::GROUPER_VISIBLE_GROUP);

      foreach ($memberOfGroups as $memberOfGroup) {
        if ($memberOfGroup['name'] == GrouperSpecialGroups::GROUPER_VISIBLE_GROUP) {
          $member = 'T';
          break;
        }
      }
    } catch (Exception $e) {
      CakeLog::write('error', __METHOD__ . ': An error occurred');
      throw $e;
    }

    return $member;
  }

  /**
   * Grouper API Instance Singleton
   *
   * @throws GrouperLiteWidgetException
   *
   * @since  COmanage Registry v4.4.0
   */
  private function initApi(array $cfg) {
    if ($this->grouperAPI === null) {
      $this->grouperAPI = new GrouperApiAccess($cfg);
    }
  }

  /**
   * Return all Groups that a User belongs to in Grouper.
   * Will also add OptOut Groups and flag them as joined so can display Optout option in UI.
   *
   * @param array $conditions Listing of conditions for display of records, including UserId
   * @return array Records of Groups from Grouper that the User belongs to
   * @throws GrouperLiteWidgetException
   *
   * @since  COmanage Registry v4.4.0
   */
  public function filteredMemberOfGroups(array $conditions, array $cfg)
  {
    $this->initApi($cfg);

    try {
      $memberOfGroups = $this->memberOfGroups($conditions);

      $conditions['groupType'] = 'optouts';
      // Determine which groups can be left by user, if want.
      $optOutGroups = $this->grouperAPI->getOptionalGroups($conditions);
      $optOutGroupsNames = Hash::combine($optOutGroups, '{n}.name', '{n}.displayExtension');

      foreach ($memberOfGroups as &$memberOfGroup) {
        $memberOfGroup['optOut'] = isset($optOutGroupsNames[$memberOfGroup['name']]);
      }

      return $this->getFriendlyWorkingGroupName($memberOfGroups, 'member');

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
   * @throws GrouperLiteWidgetException
   *
   * @since  COmanage Registry v4.4.0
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
   * @param array  $cfg the plugin configuration
   *
   * @return bool True|False
   * @throws GrouperLiteWidgetException
   *
   * @since  COmanage Registry v4.4.0
   */
  public function leaveGroup(string $userId, string $groupName, array $cfg)
  {
    $this->initApi($cfg);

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
   * @throws GrouperLiteWidgetException
   *
   * @since  COmanage Registry v4.4.0
   */
  public function joinGroup(string $userId, string $groupName, array $cfg)
  {
    $this->initApi($cfg);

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
   * @throws GrouperLiteWidgetException
   *
   * @since  COmanage Registry v4.4.0
   */
  public function ownerGroups(array $conditions, array $cfg)
  {
    $this->initApi($cfg);

    try {
      return $this->grouperAPI->getOwnedGroups($conditions);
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
   * @throws GrouperLiteWidgetException Captured in Controller
   *
   * @since  COmanage Registry v4.4.0
   */
  public function membersInGroup(array $conditions, string $userId, array $cfg)
  {
    $this->initApi($cfg);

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
   * @throws GrouperLiteWidgetException Captured in Controller
   *
   * @since  COmanage Registry v4.4.0
   */
  public function addMemberToGroup(array $conditions, string $userId, array $cfg)
  {
    $this->initApi($cfg);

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
   * @throws GrouperLiteWidgetException Captured in Controller
   *
   * @since  COmanage Registry v4.4.0
   */
  public function removeMemberToGroup(array $conditions, string $userId, array $cfg)
  {
    $this->initApi($cfg);

    $conditions['userId'] = $userId;

    try {
      return $this->grouperAPI->removeMemberToGroup($conditions);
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
   * @throws GrouperLiteWidgetException Captured in Controller
   *
   * @since  COmanage Registry v4.4.0
   */
  public function optinGroups(array $conditions, array $cfg)
  {
    $this->initApi($cfg);
    $conditions['groupType'] = 'optins';

    try {
      // Groups the user can join or leave
      $joinOrLeave = $this->grouperAPI->getOptionalGroups($conditions);
      // Groups the user is a member of
      $userGroups = $this->memberOfGroups($conditions);
      // Extract the names of the Groups the user is a member of
      $userGroupsNames = Hash::extract($userGroups, '{n}.name');
      // Return the groups the user can join and is not a member of
      return array_filter($joinOrLeave, static fn($value) => !in_array($value['name'], $userGroupsNames));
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
   * @throws GrouperLiteWidgetException
   *
   * @since  COmanage Registry v4.4.0
   */
  public function isTemplateUser(string $userId, array $cfg)
  {
    $member = 'F';

    $this->initApi($cfg);
    $args = array();
    $args['userId'] = $userId;

    try {
      $memberOfGroups = $this->grouperAPI->getGrouperMemberOfGroups($args,
                                                                    GrouperSpecialGroups::TEMPLATE_CREATION_GROUP);
      //now cycle through and see if part of correct group to be able to use template
      foreach ($memberOfGroups as $memberOfGroup) {
        if ($memberOfGroup['name'] == GrouperSpecialGroups::TEMPLATE_CREATION_GROUP) {
          $member = 'T';
          break;
        }
      }

    } catch (Exception $e) {
      CakeLog::write('error', __METHOD__ . ': An error occurred');
      throw $e;
    }

    return $member;
  }

  /**
   * Create a new Grouper Group using the Template methodology in Grouper
   *
   * @param string $userId Id of User
   * @param array $groupData Data needed to create new Grouper Group via Template
   * @return array status and error message, if applicable
   * @throws GrouperLiteWidgetException
   *
   * @since  COmanage Registry v4.4.0
   */
  public function createGroupWithTemplate(string $userId, array $groupData, array $cfg)
  {
    $this->initApi($cfg);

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
   * Search for Groups/Lists related to Search term.
   *
   * Will import all records the user can see and then do search in this code rather than call Grouper WS Search
   * functionality.  This is due to the fact that the grouperName is autogenerated and this app needs to search
   * attributes which the Grouper WS does not do.
   *
   * @param array $conditions Listing of conditions for display of records, including UserId
   * @return array Records that meet search criteria
   * @throws Exception Captured in Controller

   * @since  COmanage Registry v4.4.0
   */
  public function getSearchedGroups(array $conditions, array $cfg)
  {
    $this->initApi($cfg);

    try {
      //Breakout page where search was called and forward to appropriate method for processing
      $page = $conditions['searchpage'];
      $pageResults = $this->$page($conditions);

      $returnResults = array();
      $searchCriteria = $conditions['searchcriteria'];

      foreach ($pageResults as $result) {
        $compare = $result;
        unset($compare['extension']);
        unset($compare['uuid']);
        unset($compare['enabled']);
        unset($compare['typeOfGroup']);
        unset($compare['idIndex']);
        $match = preg_grep("/$searchCriteria/i", $compare);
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
   * Return array of Working Groups for display on COManage site.
   * Logic is for each WG to have one key=>value of main WG name, then array of all associated
   * Groups.
   *
   * NOTE: This is a major hack due to Grouper not giving us the right logic for displaying, so have to run all
   * groups through a mapped listing of types of Groups in a WG to see if match and then parse and massage to display
   *
   * @param array $groups Listing of Groups
   * @return array Listing of Groups in WG format for display

   * @since  COmanage Registry v4.4.0
   */
  private function getFriendlyWorkingGroupName(array $groups, string $method) {
    $arrayIndex = 0;
    $workingGroups = array();


    CakeLog::write('debug', __METHOD__ . '::raw groups: ', print_r($groups, true));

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

    $friendlyGroups = array_values($groups);

    //Now need to add the groups back together for one set
    foreach ($friendlyGroups as $friendlyGroup) {
      $finalWorkingGroups[] = $friendlyGroup;
    }

    return $finalWorkingGroups;
  }
}
