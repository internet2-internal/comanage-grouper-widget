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
  public function __construct() {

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
   * NOT BEING USED
   * Get User information from Grouper Web Service
   *
   * @param array $queryData Array of conditions for querying
   * @return array
   * @throws Exception
   */
  public function getGrouperUser(array $queryData) {

    $userId = $queryData['userId'];
    $this->http->setHeader(array('Content-Type' => 'application/json', 'Accept' => 'application/json'));

    // Create attributes want returned from call to Grouper WS
    $formArray = array(
      'WsRestGetSubjectsRequest' => array(
        'subjectAttributeNames' => array(
          'edupersonprincipalname',
          'uid',
          'mail',
          'cn',
          'givenname'
        ),
        'wsSubjectLookups' => array(
          array('subjectIdentifier' => $userId)
        )
      )
    );
    $formData = json_encode($formArray);
    $connectionUrl = $this->config['fullUrl'] . '/subjects';

    try {
      $results = $this->http->sendRequest('GET', $connectionUrl, $formData);

      // Parse out relevant records to send front end
      if (isset($results['WsGetSubjectsResults']['wsSubjects'][0]['id']) && $results['WsGetSubjectsResults']['wsSubjects'][0]['id'] != NULL) {
        return $results['WsGetSubjectsResults']['wsSubjects'][0]['id'];
      }

    } catch (Exception $e) {
      CakeLog::write('error', __METHOD__ . ': An error occurred');
      throw $e;
    }

    return array();
  }

  /**
   * Get Groups that User is a member of from Grouper.
   *
   * @param array $queryData Array of conditions for querying
   * @return array Membership records that User is a member of in Grouper
   * @throws GrouperLiteException
   */
  public function getGrouperMemberOfGroups(array $queryData) {

    //Build request logic
    $userId = $queryData['userId'];
    $connectionUrl = "{$this->config['fullUrl']}/subjects/{$userId}/groups";

    try {
      $results = $this->http->sendRequest('GET', $connectionUrl);

      // Parse out relevant records to send front end
      if (isset($results['WsGetGroupsLiteResult']['wsGroups']) && $results['WsGetGroupsLiteResult']['wsGroups'] != NULL) {
        return $results['WsGetGroupsLiteResult']['wsGroups'];
      }
    } catch (Exception $e) {
      CakeLog::write('error', __METHOD__ .  ': An error occurred');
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
  public function grouperGroupLeaveOrJoin(array $queryData) {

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
      CakeLog::write('error',__METHOD__ .  ": Option of $groupLeaveOrJoin is not supported");
      throw new GrouperLiteException("Receved option of $groupLeaveOrJoin  which is not supported");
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
    $connectionUrl = "{$this->config['fullUrl']}/groups/{$groupName}/members";

    try {
      $results = $this->http->sendRequest('PUT', $connectionUrl, json_encode($groupCommand));

      if (isset($results[$resultResponse][$resultGroup]) && $results[$resultResponse][$resultGroup] != NULL) {
        $groupAssigned = $results[$resultResponse][$resultGroup]['name'];
        if ($groupAssigned == urldecode($groupName)) {
          return true;
        }
      }
    } catch (Exception $e) {
      CakeLog::write('error', __METHOD__ .  ': An error occurred');
      throw $e;
    }

    return false;
  }

  /**
   * Gets all available Optin groups in Grouper
   * Checks to see which Optin groups the user is already a member of
   * Returns Optin groups that can be joined and ones that the user is already joined
   *
   * @param array $queryData Array of conditions for querying
   * @return array Optin groups from Grouper
   * @throws GrouperLiteException
   *
   */
  public function getOptinGroups(array $queryData) {
    $queryData['groupType'] = 'Optins';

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
   * Gets all groups in Grouper where user is an admin/owner
   *
   * @param array $queryData Array of conditions for querying
   * @return array Array of groups from Grouper
   * @throws GrouperLiteException
   *
   */
  public function getOwnedGroups(array $queryData) {
    $queryData['groupType'] = 'Owner';

    try {
      $results = $this->useMembershipUrl($queryData);

      if (isset($results['WsGetMembershipsResults']['wsGroups']) && $results['WsGetMembershipsResults']['wsGroups'] != NULL) {
        return $results['WsGetMembershipsResults']['wsGroups'];
      }
    } catch (Exception $e) {
      CakeLog::write('error', __METHOD__ .  ': An error occurred');
      throw $e;
    }
    return array();
  }


  /**
   * Get members associated to a specific Grouper Group
   *
   * @param array $queryData Array of conditions for querying
   * @return array Listing of Members belonging to Grouper Group
   * @throws GrouperLiteException
   */
  public function getMembersInGroup(array $queryData) {

    //Build request logic
    $usersToShow = array(
      "WsRestGetMembersRequest" => array(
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

    try {
      $results = $this->http->sendRequest('POST', $connectionUrl, json_encode($usersToShow));

      // Parse out relevant records to send front end
      if (isset($results['WsGetMembersResults']['results'][0]['wsSubjects']) && $results['WsGetMembersResults']['results'][0]['wsSubjects'] != NULL) {
        return $results['WsGetMembersResults']['results'][0]['wsSubjects'];
      }
    } catch (Exception $e) {
      CakeLog::write('error', __METHOD__ .  ': An error occurred');
      throw $e;
    }

    return array();
  }

  /**
   * Gets all Stems/Folders where User is admin/owner
   *
   * @param array $queryData Array of conditions for querying
   * @return array Array of Stems/Folders from Grouper
   * @throws GrouperLiteException
   */
  public function getOwnedStems(array $queryData) {
    $queryData['groupType'] = 'StemOwner';

    try {
      $results = $this->useMembershipUrl($queryData);

      if (isset($results['WsGetMembershipsResults']['wsStems']) && $results['WsGetMembershipsResults']['wsStems'] != NULL) {
        return $results['WsGetMembershipsResults']['wsStems'];
      }
    } catch (Exception $e) {
      CakeLog::write('error', __METHOD__ .  ': An error occurred');
      throw $e;
    }
    return array();
  }

  /**
   * Used for requests made to Membership endpoint in Grouper WS
   *
   * @see getOptinGroups()
   * @see getOwnedGroups()
   * @see getOwnedStems()
   *
   * @param array $queryData Array of conditions for querying
   * @return array Group records associated to calling method
   * @throws GrouperLiteException
   */
  private function useMembershipUrl(array $queryData) {
    $groupType = $queryData['groupType'];
    $userId = $queryData['userId'];

    if ($groupType == 'Optins') {
      $fieldName = "optins";
      $subjectId = "GrouperAll";
    } elseif ($groupType == 'Owner') {
      $fieldName = "admin";
      $subjectId = $userId;
    } elseif ($groupType == 'StemOwner') {
      $fieldName = "stemAdmin";
      $subjectId = $userId;
    } else {
      CakeLog::write('error', __METHOD__ .  ": Option of $groupType is not supported");
      throw new GrouperLiteException("Option of $groupType is not supported");
    }

    //Build request logic
    $groupsToShow = array(
      "WsRestGetMembershipsRequest" => array(
        "fieldName" => $fieldName,
        "wsSubjectLookups" => array(
          array("subjectId" => $subjectId)
        )
      )
    );
    $this->http->setHeader(array('Content-Type' => 'application/json', 'Accept' => 'application/json'));
    $connectionUrl = "{$this->config['fullUrl']}/memberships";

    try {
      return $this->http->sendRequest('POST', $connectionUrl, json_encode($groupsToShow));
    } catch (Exception $e) {
      CakeLog::write('error', __METHOD__ .  ': An error occurred');
      throw $e;
    }
  }

  /**
   * Returns a Distinct Grouper Group with its associated values
   *
   * @param array $queryData Array of conditions for querying
   * @return array Array of attributes for a Group
   * @throws GrouperLiteException
   */
  public function getGrouperGroupDescription(array $queryData) {
    $groupName = $queryData['groupName'];

    //Build request logic
    $groupName = urlencode($groupName);
    $connectionUrl = "{$this->config['fullUrl']}/groups/{$groupName}/memberships";

    try {
      $results = $this->http->sendRequest('GET', $connectionUrl);

      if (isset($results['WsGetMembershipsResults']['wsGroups']) && $results['WsGetMembershipsResults']['wsGroups'] != NULL) {
        return $results['WsGetMembershipsResults']['wsGroups'];
      }
    } catch (Exception $e) {
      CakeLog::write('error', __METHOD__ .  ': An error occurred');
      throw $e;
    }
    return array();
  }

  /**
   * Method used to CREATE a new Group in Grouper via the Template method.
   *
   * @param array $queryData Array of conditions and data adding new Grouper Group
   * @return bool True if added successfully
   * @throws GrouperLiteException
   *
   */
  public function createGroupWithTemplate(array $queryData) {
    //Currently only supporting create group, need to test if update a group will work!

    $data = $queryData['data'];
    $userId = $queryData['userId'];

    //Build request logic
    $inputFields = array();
    foreach($data as $key => $value) {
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

    try {
      $results = $this->http->sendRequest('POST', $connectionUrl, json_encode($groupToSave));

      if (isset($results['WsGshTemplateExecResult']['resultMetadata']['resultCode'])) {
        if (stripos($results['WsGshTemplateExecResult']['resultMetadata']['resultCode'], "SUCCESS", 0) !== false) {
          return true;
        }
      }
    } catch (Exception $e) {
      CakeLog::write('error', __METHOD__ .  ': An error occurred');
      throw $e;
    }
    return false;
  }

  /**
   * Method used to DELETE a Group in Grouper via the Template method.
   *
   * @param array $queryData Array of conditions and data adding new Grouper Group
   * @return bool True if deleted successfully
   * @throws GrouperLiteException
   *
   */
  public function deleteGroupWithTemplate(array $queryData) {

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
        "configId" => "createNewWorkingGroup",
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
      $results = $this->http->sendRequest('POST', $connectionUrl, json_encode($groupToSave));

      if (isset($results['WsGshTemplateExecResult']['resultMetadata']['resultCode'])) {
        if (stripos($results['WsGshTemplateExecResult']['resultMetadata']['resultCode'], "SUCCESS", 0) !== false) {
          return true;
        }
      }
    } catch (Exception $e) {
      CakeLog::write('error', __METHOD__ .  ': An error occurred');
      throw $e;
    }
    return false;
  }

  /**
   * For creating/updating Ad-Hoc groups not using the Grouper Template format
   *
   * Create or Update a Group where User is Admin/Owner
   *
   * @param array $queryData Array of conditions and data adding new Grouper Group
   * @return bool True if added or updated successful
   * @throws GrouperLiteException
   */
  public function createUpdateGroup(array $queryData) {
    //TODO Currently only supporting create group, need to test if update a group will work!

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
      CakeLog::write('error', __METHOD__ .  ': An error occurred');
      throw $e;
    }
    return false;
  }

  /**
   * Listing of attributes in Grouper for a given Group Name
   *
   * @param array $queryData Array of conditions for querying
   * @return array Record of Grouper attributes for given GroupName
   * @throws GrouperLiteException
   */
  public function getGroupAttributes(array $queryData) {
    // Need to pass in the full stem path, so thing like sandbox:app:sympa are good!
    $groupName = $queryData['groupName'];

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

      if (isset($results['WsGetAttributeAssignmentsResults']['wsAttributeAssigns']) && $results['WsGetAttributeAssignmentsResults']['wsAttributeAssigns'] != NULL) {
        return $results['WsGetAttributeAssignmentsResults']['wsAttributeAssigns'];
      }
    } catch (Exception $e) {
      CakeLog::write('error', __METHOD__ .  ': An error occurred');
      throw $e;
    }
    return array();
  }

}
