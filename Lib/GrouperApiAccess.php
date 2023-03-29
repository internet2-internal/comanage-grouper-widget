<?php
/**
 * COmanage Registry Grouper Lite Widget Grouper API Access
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

App::uses('GrouperHTTPWrapper', 'GrouperLite.Lib/');
App::uses('GrouperLiteException', 'GrouperLite.Lib/');

/**
 * Class GrouperApiAccess
 *
 * Used to access Grouper Web Services for CRUD functionality of groups associated to user
 */
class GrouperApiAccess
{
  // Array for storing settings needed in call to Grouper
  private $config;

  // Instance of Grouper HTTP Wrapper class
  private $http;

  // String used to build out Grouper WS URL
  private $_urlServlet = '/grouper-ws/servicesRest/';

  /**
   * GrouperApiAccess constructor.
   *
   * Setting up connection variables that are passed from Dashboard Widget via Session settings
   * These setting are captured from when user clicks to access Plugin screens from Dashboard Widget to Controller
   *
   * @throws GrouperLiteException If issue with Grouper WS connection
   */
  public function __construct()
  {

    $this->http = new GrouperHTTPWrapper();

    if (!CakeSession::check('Plugin.Grouper.Api.id')) {
      CakeLog::write('error', __METHOD__ . ': No Widget record in Session');
      throw new GrouperLiteException("No GrouperLite instance captured");
    }

    $connUrl = CakeSession::read('Plugin.Grouper.Api.url');
    $connVer = CakeSession::read('Plugin.Grouper.Api.version');

    $this->config['fullUrl'] = $connUrl . $this->_urlServlet . $connVer;

    $this->http->setUser(CakeSession::read('Plugin.Grouper.Api.user'));
    $this->http->setPassword(CakeSession::read('Plugin.Grouper.Api.pass'));
  }

  /**
   * Get Groups that User is a member of from Grouper.
   *
   * Note: Params added at end make sure that the groups returned can only be viewed by the member logged into
   * Grouper Lite
   *
   * @param array $queryData Array of conditions for querying
   * @return array Membership records that User is a member of in Grouper
   * @throws GrouperLiteException
   */
  public function getGrouperMemberOfGroups(array $queryData)
  {

    //Build request logic
    $userId = $queryData['userId'];
    $connectionUrl = "{$this->config['fullUrl']}/subjects/$userId/groups?";
    $connectionUrl .= "wsLiteObjectType=WsRestGetGroupsLiteRequest&actAsSubjectSourceId=ldap&actAsSubjectId=$userId";

    try {
      $results = $this->http->sendRequest('GET', $connectionUrl);

      // Parse out relevant records to send front end
      if (isset($results['WsGetGroupsLiteResult']['wsGroups']) && $results['WsGetGroupsLiteResult']['wsGroups'] != NULL) {
        return $results['WsGetGroupsLiteResult']['wsGroups'];
      }
    } catch (Exception $e) {
      CakeLog::write('error', __METHOD__ . ': An error occurred');
      throw $e;
    }

    return array();
  }

  /**
   * For Optin groups, calls Grouper WS to join or leave a group
   *
   * @param array $queryData Array of conditions for querying
   * @return bool True if join or leave successful, False if not
   * @throws GrouperLiteException
   */
  public function grouperGroupLeaveOrJoin(array $queryData)
  {

    $groupName = $queryData['groupName'];
    $userId = $queryData['userId'];
    $groupLeaveOrJoin = $queryData['LeaveJoin'];
    $groupName = urlencode($groupName);

    if ($groupLeaveOrJoin == "Leave") {
      $memberRequest = "WsRestDeleteMemberRequest";
      $resultResponse = 'WsDeleteMemberResults';
      $resultGroup = 'wsGroup';
    } elseif ($groupLeaveOrJoin == "Join") {
      $memberRequest = "WsRestAddMemberRequest";
      $resultResponse = 'WsAddMemberResults';
      $resultGroup = 'wsGroupAssigned';
    } else {
      CakeLog::write('error', __METHOD__ . ": Option of $groupLeaveOrJoin is not supported");
      throw new GrouperLiteException("Received option of $groupLeaveOrJoin  which is not supported");
    }

    //Build request logic
    $groupCommand = array(
      $memberRequest => array(
        "actAsSubjectLookup" => array(
          "subjectId" => $userId
        ),
        "replaceAllExisting" => "F",
        "subjectLookups" => array(
          array("subjectId" => $userId)
        )
      )
    );

    $this->http->setHeader(array('Content-Type' => 'application/json', 'Accept' => 'application/json'));
    $connectionUrl = "{$this->config['fullUrl']}/groups/$groupName/members";

    try {
      $results = $this->http->sendRequest('PUT', $connectionUrl, json_encode($groupCommand));

      if (isset($results[$resultResponse][$resultGroup]) && $results[$resultResponse][$resultGroup] != NULL) {
        $groupAssigned = $results[$resultResponse][$resultGroup]['name'];
        if ($groupAssigned == urldecode($groupName)) {
          return true;
        }
      }
    } catch (Exception $e) {
      CakeLog::write('error', __METHOD__ . ': An error occurred');
      throw $e;
    }

    return false;
  }

  /**
   * Gets all available Optin/OptOut groups in Grouper
   *
   * Returns Optin/OptOut groups that can be joined/left
   *
   * @param array $queryData Array of conditions for querying
   * @return array Optin groups from Grouper
   * @throws GrouperLiteException
   *
   */
  public function getOptionalGroups(array $queryData)
  {

    try {
      $results = $this->useMembershipUrl($queryData);

      if (isset($results['WsGetMembershipsResults']['wsGroups']) && $results['WsGetMembershipsResults']['wsGroups'] != NULL) {
        return $results['WsGetMembershipsResults']['wsGroups'];
      }
    } catch (Exception $e) {
      CakeLog::write('error', __METHOD__ . ': An error occurred');
      throw $e;
    }
    return array();
  }

  /**
   * Gets all groups in Grouper where user is an admin/owner or has update privs
   *
   * @param array $queryData Array of conditions for querying
   * @return array Array of groups from Grouper
   * @throws GrouperLiteException
   *
   */
  public function getOwnedGroups(array $queryData)
  {

    try {
      $queryData['groupType'] = 'admin';
      $resultsAdmin = $this->useMembershipUrl($queryData);

      $queryData['groupType'] = 'update';
      $resultsUpdate = $this->useMembershipUrl($queryData);

      if (isset($resultsAdmin['WsGetMembershipsResults']['wsGroups']) && $resultsAdmin['WsGetMembershipsResults']['wsGroups'] != NULL) {
        $admins = $resultsAdmin['WsGetMembershipsResults']['wsGroups'];
      } else {
        $admins = array();
      }

      if (isset($resultsUpdate['WsGetMembershipsResults']['wsGroups']) && $resultsUpdate['WsGetMembershipsResults']['wsGroups'] != NULL) {
        $updaters = $resultsUpdate['WsGetMembershipsResults']['wsGroups'];
      } else {
        $updaters = array();
      }

      return $this->removeDuplicates($admins, $updaters);
    } catch (Exception $e) {
      CakeLog::write('error', __METHOD__ . ': An error occurred');
      throw $e;
    }
  }

  /**
   * Removes duplicates where the user is the owner and the updater of the group. Just one line instead of two.
   *
   * @param array $arrOne
   * @param array $arrTwo
   * @return array
   */
  public function removeDuplicates(array $arrOne, array $arrTwo)
  {

    //Determine which array is bigger and use as base
    $countOne = count($arrOne);
    $countTwo = count($arrTwo);
    if ($countOne >= $countTwo) {
      $arrL = $arrOne;
      $arrS = $arrTwo;
    } else {
      $arrL = $arrTwo;
      $arrS = $arrOne;
    }

    foreach ($arrL as $large) {
      foreach ($arrS as $key => $val) {
        if ($large['uuid'] == $val['uuid']) {
          unset($arrS[$key]);
        }
      }
    }

    return array_merge_recursive($arrL, $arrS);
  }

  /**
   * Get members associated to a specific Grouper Group
   *
   * @param array $queryData Array of conditions for querying
   * @return array Listing of Members belonging to Grouper Group
   * @throws GrouperLiteException
   */
  public function getMembersInGroup(array $queryData)
  {

    try {
      //Build request logic
      $usersToShow = array(
        "WsRestGetMembersRequest" => array(
          "actAsSubjectLookup" => array(
            "subjectId" => $queryData['userId']
          ),
          "wsGroupLookups" => array(
            array("groupName" => $queryData['groupName'])
          ),
          "subjectAttributeNames" => array(
            "name"
          )
        )
      );

      $this->http->setHeader(array('Content-Type' => 'application/json', 'Accept' => 'application/json'));
      $connectionUrl = "{$this->config['fullUrl']}/groups";

      $results = $this->http->sendRequest('POST', $connectionUrl, json_encode($usersToShow));

      // Parse out relevant records to send front end
      if(isset($results['WsGetMembersResults']['results'][0]['resultMetadata']['resultCode']) && $results['WsGetMembersResults']['results'][0]['resultMetadata']['resultCode'] != NULL){
        if ($results['WsGetMembersResults']['results'][0]['resultMetadata']['resultCode'] == 'GROUP_NOT_FOUND'){
          return array(array("sourceId" => "NoAccess", "name" => "", "id" => ""));
        }
      }
      if (isset($results['WsGetMembersResults']['results'][0]['wsSubjects']) && $results['WsGetMembersResults']['results'][0]['wsSubjects'] != NULL) {
        return $results['WsGetMembersResults']['results'][0]['wsSubjects'];
      }
    } catch (Exception $e) {
      CakeLog::write('error', __METHOD__ . ': An error occurred');
      throw $e;
    }

    return array();
  }

  /**
   * Add a member to a specific Grouper Group
   *
   * @param array $queryData Array of conditions for querying
   * @return string Requests success or not
   * @throws GrouperLiteException
   */
  public function addMemberToGroup(array $queryData)
  {

    try {
      $groupName = $queryData['groupName'];

      //Build request logic
      $usersToAdd = array(
        "WsRestAddMemberRequest" => array(
          "subjectLookups" => array(
            array("subjectId" => $queryData['addUserId']),
          ),
          "replaceAllExisting" => "F",
          "actAsSubjectLookup" => array(
            "subjectId" => $queryData['userId']
          )
        )
      );

      $this->http->setHeader(array('Content-Type' => 'application/json', 'Accept' => 'application/json'));
      $connectionUrl = "{$this->config['fullUrl']}/groups/$groupName/members";

      $results = $this->http->sendRequest('PUT', $connectionUrl, json_encode($usersToAdd));

      // Parse out relevant records to send front end
      if (isset($results['WsAddMemberResults']['results'][0]['resultMetadata']) && $results['WsAddMemberResults']['results'][0]['resultMetadata'] != NULL) {
        return $results['WsAddMemberResults']['results'][0]['resultMetadata']['resultCode'];
      }
    } catch (Exception $e) {
      CakeLog::write('error', __METHOD__ . ': An error occurred');
      throw $e;
    }

    return "";
  }

  /**
   * Remove a member from a specific Grouper Group
   *
   * @param array $queryData Array of conditions for querying
   * @return string Requests success or not
   * @throws GrouperLiteException
   */
  public function removeMemberToGroup(array $queryData)
  {

    try {
      $groupName = $queryData['groupName'];

      //Build request logic
      $userToDelete = array(
        "WsRestDeleteMemberRequest" => array(
          "subjectLookups" => array(
            array("subjectId" => $queryData['remUserId']),
          ),
          "actAsSubjectLookup" => array(
            "subjectId" => $queryData['userId']
          )
        )
      );

      $this->http->setHeader(array('Content-Type' => 'application/json', 'Accept' => 'application/json'));
      $connectionUrl = "{$this->config['fullUrl']}/groups/$groupName/members";
      $results = $this->http->sendRequest('POST', $connectionUrl, json_encode($userToDelete));

      // Parse out relevant records to send front end
      if (isset($results['WsDeleteMemberResults']['results'][0]['resultMetadata']) && $results['WsDeleteMemberResults']['results'][0]['resultMetadata'] != NULL) {
        return $results['WsDeleteMemberResults']['results'][0]['resultMetadata']['resultCode'];
      }
    } catch (Exception $e) {
      CakeLog::write('error', __METHOD__ . ': An error occurred');
      throw $e;
    }

    return "";
  }

  /**
   * Used for requests made to Membership endpoint in Grouper WS
   *
   * @param array $queryData Array of conditions for querying
   * @return array Group records associated to calling method
   * @throws GrouperLiteException
   *
   * @see getOwnedStems()
   * @see getOptinGroups()
   * @see getOptOutGroups()
   * @see getOwnedGroups()
   */
  private function useMembershipUrl(array $queryData)
  {
    $groupType = $queryData['groupType'];
    $userId = $queryData['userId'];
    
    if ($groupType == 'optins' || $groupType == 'optouts') {
      $subjectId = "GrouperAll";
    } elseif ($groupType == 'admin' || $groupType == 'update' || $groupType == 'stemAdmin') {
      $subjectId = $userId;
    } else {
      CakeLog::write('error', __METHOD__ . ": Option of $groupType is not supported");
      throw new GrouperLiteException("Option of $groupType is not supported");
    }

    if ($groupType == 'optins' || $groupType == 'optouts') {
      //Build request logic, 2 subjectId's, second is for when user in "Secret" Optin/Optout Group
      $groupsToShow = array(
        "WsRestGetMembershipsRequest" => array(
          "fieldName" => $groupType,
          "wsSubjectLookups" => array(
            array("subjectId" => $subjectId),
            array("subjectId" => $userId)
          )
        )
      );
    } else {
      //Build request logic
      $groupsToShow = array(
        "WsRestGetMembershipsRequest" => array(
          "fieldName" => $groupType,
          "wsSubjectLookups" => array(
            array("subjectId" => $subjectId)
          )
        )
      );
    }

    $this->http->setHeader(array('Content-Type' => 'application/json', 'Accept' => 'application/json'));
    $connectionUrl = "{$this->config['fullUrl']}/memberships";

    try {
      return $this->http->sendRequest('POST', $connectionUrl, json_encode($groupsToShow));
    } catch (Exception $e) {
      CakeLog::write('error', __METHOD__ . ': An error occurred');
      throw $e;
    }
  }

  /**
   * Method used to CREATE a new Group in Grouper via the Working Group Template method.
   *
   * @param array $queryData Array of conditions and data adding new Grouper Group
   * @return array status and error message, if applicable
   * @throws GrouperLiteException
   *
   */
  public function createGroupWithTemplate(array $queryData)
  {
    //Currently, only supporting create group, need to test if update a group will work!

    $data = $queryData['data'];
    $userId = $queryData['userId'];

    //need to take out SympaDomain if domain not being created.
    if ($data['gsh_input_isSympa'] == 'false') {
      unset($data['gsh_input_sympaDomain']);
      unset($data['gsh_input_isSympaModerated']);
    }

    //Build request logic
    $inputFields = array();
    foreach ($data as $key => $value) {
      $inputFields[] = array('name' => $key, 'value' => $value);
    }

    $groupToSave = array(
      "WsRestGshTemplateExecRequest" => array(
        "gshTemplateActAsSubjectLookup" => array(
          "subjectSourceId" => "ldap",
          "subjectId" => $userId
        ),
        "ownerStemLookup" => array(
          "stemName" => "ref:incommon-collab"
        ),
        "ownerType" => "stem",
        "configId" => "createNewWorkingGroup",
        "inputs" => $inputFields
      )
    );

    $this->http->setHeader(array('Content-Type' => 'application/json', 'Accept' => 'application/json'));
    $connectionUrl = "{$this->config['fullUrl']}/gshTemplateExec";

    $status = true;
    $message = '';
    try {
      $results = $this->http->sendRequest('POST', $connectionUrl, json_encode($groupToSave));

      if (isset($results['WsGshTemplateExecResult']['resultMetadata']['resultCode'])) {
        if (stripos($results['WsGshTemplateExecResult']['resultMetadata']['resultCode'], "INVALID", 0) !== false) {
          // Need to see what error message is
          if (isset($results['WsGshTemplateExecResult']['gshValidationLines'])) {
            //Just grab first one, since do not want to overload the user with errors, plus they won't understand message
            $errorMessage = $results['WsGshTemplateExecResult']['gshValidationLines'][0]['validationText'];
            $status = false;
            if (stripos($errorMessage, 'already exist', 0) !== false) {
              $message = 'There already is a WG named: ' . $data['gsh_input_workingGroupExtension'];
            } else {
              $message = 'An error occurred, please try again later.';
            }
          } else {
            $status = false;
            $message = 'An error occurred, please try again later.';
          }
        } elseif (stripos($results['WsGshTemplateExecResult']['resultMetadata']['resultCode'], "EXCEPTION", 0) !== false) {
          throw new GrouperLiteException("An error occurred in creating your Working Group!");
        }
      }
    } catch (Exception $e) {
      CakeLog::write('error', __METHOD__ . ': An error occurred');
      throw $e;
    }

    return array(
      'status' => $status,
      'message' => $message
    );

  }

  /**
   * ======================== NOT BEING USED  ========================
   *
   * Method used to DELETE a Group in Grouper via the Template method.
   *
   * @param array $queryData Array of conditions and data adding new Grouper Group
   * @return bool True if deleted successfully
   * @throws GrouperLiteException
   *
   */
  public function deleteGroupWithTemplate(array $queryData)
  {

    $workingGroupExt = $queryData['workingGroupExt'];
    $userId = $queryData['userId'];

    $groupToDelete = array(
      "WsRestGshTemplateExecRequest" => array(
        "gshTemplateActAsSubjectLookup" => array(
          "subjectSourceId" => "ldap",
          "subjectId" => $userId
        ),
        "ownerStemLookup" => array(
          "stemName" => "ref:incommon-collab"
        ),
        "ownerType" => "stem",
        "configId" => "createWorkingGroup",
        "inputs" => array(
          array(
            "name" => "gsh_input_workingGroupExtension",
            "value" => $workingGroupExt
          )
        )
      )
    );

    $this->http->setHeader(array('Content-Type' => 'application/json', 'Accept' => 'application/json'));
    $connectionUrl = "{$this->config['fullUrl']}/gshTemplateExec";

    try {
      $results = $this->http->sendRequest('POST', $connectionUrl, json_encode($groupToDelete));

      if (isset($results['WsGshTemplateExecResult']['resultMetadata']['resultCode'])) {
        if (stripos($results['WsGshTemplateExecResult']['resultMetadata']['resultCode'], "SUCCESS", 0) !== false) {
          return true;
        }
      }
    } catch (Exception $e) {
      CakeLog::write('error', __METHOD__ . ': An error occurred');
      throw $e;
    }
    return false;
  }

  /**
   * ======================== NOT BEING USED  ========================
   *
   * For creating/updating Ad-Hoc groups not using the Grouper Template format
   *
   * Create or Update a Group where User is Admin/Owner
   *
   * @param array $queryData Array of conditions and data adding new Grouper Group
   * @return bool True if added or updated successful
   * @throws GrouperLiteException
   */
  public function createUpdateGroup(array $queryData)
  {

    $groupName = htmlentities($queryData['name']);
    $stemName = htmlentities($queryData['stem']);
    $userId = $queryData['userId'];
    $groupDescription = htmlentities($queryData['description']);
    $privileges = $queryData['privileges'];

    //Group name may be in "friendly" format, so need to do some small conversions before saving.
    $newGroupName = ucfirst(strtolower($groupName));
    $newGroupName = str_replace(' ', '', $newGroupName);

    $newGroupToSave = "$stemName:$newGroupName";

    //Build request logic
    $groupToSave = array(
      "WsRestGroupSaveRequest" => array(
        "actAsSubjectLookup" => array(
          "subjectId" => $userId
        ),
        "wsGroupToSaves" => array(
          array(
            "wsGroup" => array(
              "description" => $groupDescription,
              "name" => $newGroupToSave,
              "displayExtension" => $groupName
            ),
            "wsGroupLookup" => array(
              "groupName" => $groupDescription
            )
          )
        )
      )
    );
    $this->http->setHeader(array('Content-Type' => 'application/json', 'Accept' => 'application/json'));
    $connectionUrl = "{$this->config['fullUrl']}/groups";

    try {
      $results = $this->http->sendRequest('POST', $connectionUrl, json_encode($groupToSave));

      if (isset($results['WsGroupSaveResults']['results']['resultMetadata']['resultCode'])) {
        if (stripos($results['WsGroupSaveResults']['results']['resultMetadata']['resultCode'], "Success", 0) !== false) {
          return true;
        }
      }
    } catch (Exception $e) {
      CakeLog::write('error', __METHOD__ . ': An error occurred');
      throw $e;
    }
    return false;
  }

  /**
   * ======================== NOT BEING USED  ========================
   * Used to be used for Grouper group info page.
   *
   * Grouper Group information plus a listing of attributes in Grouper for that given Group
   *
   * @param array $queryData Array of conditions for querying
   * @return array Record of Grouper attributes for given GroupName
   * @throws GrouperLiteException
   */
  public function getGrouperGroupInfo(array $queryData)
  {
    $groupName = $queryData['groupName'];
    $groupInfo = array();

    //Build request logic
    $stemToFind = array(
      "WsRestGetAttributeAssignmentsRequest" => array(
        "attributeAssignType" => "group",
        "includeAssignmentsOnAssignments" => "T",
        "wsOwnerGroupLookups" => array(
          array(
            "groupName" => $groupName,
          )
        )
      )
    );
    $this->http->setHeader(array('Content-Type' => 'application/json', 'Accept' => 'application/json'));
    $connectionUrl = "{$this->config['fullUrl']}/attributeAssignments";

    try {
      $results = $this->http->sendRequest('POST', $connectionUrl, json_encode($stemToFind));

      //Get the group information
      if (isset($results['WsGetAttributeAssignmentsResults']['wsGroups']) && $results['WsGetAttributeAssignmentsResults']['wsGroups'] != NULL) {
        $groupInfo = $results['WsGetAttributeAssignmentsResults']['wsGroups'];
      }

      //Now get the Group Attributes and add them to group
      if (isset($results['WsGetAttributeAssignmentsResults']['wsAttributeAssigns']) && $results['WsGetAttributeAssignmentsResults']['wsAttributeAssigns'] != NULL) {
        $groupInfo[0]["attributes"] = $results['WsGetAttributeAssignmentsResults']['wsAttributeAssigns'];
      } else {
        $groupInfo[0]["attributes"] = array();
      }

      return $groupInfo;
    } catch (Exception $e) {
      CakeLog::write('error', __METHOD__ . ': An error occurred');
      throw $e;
    }
  }

  /**
   * ======================== NOT BEING USED  ========================
   *
   * Potential use was for creating adhoc group by a user, not associated to WG.
   *
   * Gets all Stems/Folders where User is admin/owner
   *
   * @param array $queryData Array of conditions for querying
   * @return array Array of Stems/Folders from Grouper
   * @throws GrouperLiteException
   */
  public function getOwnedStems(array $queryData)
  {
    $queryData['groupType'] = 'stemAdmin';

    try {
      $results = $this->useMembershipUrl($queryData);

      if (isset($results['WsGetMembershipsResults']['wsStems']) && $results['WsGetMembershipsResults']['wsStems'] != NULL) {
        return $results['WsGetMembershipsResults']['wsStems'];
      }
    } catch (Exception $e) {
      CakeLog::write('error', __METHOD__ . ': An error occurred');
      throw $e;
    }
    return array();
  }

}
