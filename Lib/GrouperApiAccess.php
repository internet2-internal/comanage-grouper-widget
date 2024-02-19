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

App::uses('GrouperHTTPWrapper', 'GrouperLiteWidget.Lib/');
App::uses('GrouperLiteWidgetException', 'GrouperLiteWidget.Lib/');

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
   * @throws GrouperLiteWidgetException If issue with Grouper WS connection
   */
  public function __construct(array $cfg)
  {

    $this->http = new GrouperHTTPWrapper();

    if (empty($cfg['CoGrouperLiteWidget']['id'])) {
      throw new GrouperLiteWidgetException('No GrouperLite instance captured');
    }

    $connUrl = $cfg['CoGrouperLiteWidget']['conn_url'];
    $connVer = $cfg['CoGrouperLiteWidget']['conn_ver'];

    $this->config['fullUrl'] = $connUrl . $this->_urlServlet . $connVer;

    $this->http->setUser($cfg['CoGrouperLiteWidget']['conn_user']);
    $this->http->setPassword($cfg['CoGrouperLiteWidget']['conn_pass']);
  }

  /**
   * Add a member to a specific Grouper Group
   *
   * @param array $queryData Array of conditions for querying
   *
   * @return string Requests success or not
   * @throws GrouperLiteWidgetException|JsonException
   */
  public function addGrouperGroupMember(array $queryData)
  {
    $groupName = $queryData['groupName'];
    $connectionUrl = "{$this->config['fullUrl']}/groups/$groupName/members";

    //Build request logic
    $usersToAdd = [
      'WsRestAddMemberRequest' => [
        'subjectLookups'     => [
          ['subjectId' => $queryData['addUserId']],
        ],
        'replaceAllExisting' => 'F',
        'actAsSubjectLookup' => [
          'subjectId' => $queryData['userId']
        ]
      ]
    ];

    $this->http->setHeader(['Content-Type' => 'application/json', 'Accept' => 'application/json']);

    try {
      $results = $this->http->sendRequest('PUT', $connectionUrl, json_encode($usersToAdd, JSON_THROW_ON_ERROR));
      CakeLog::write('debug', __METHOD__ . '::connection url: ' . $connectionUrl);
      CakeLog::write('debug', __METHOD__ . '::response: ' . var_export($results, true));
    } catch (Exception $e) {
      CakeLog::write('error', __METHOD__ . ': An error occurred');
      throw $e;
    }

    return $results['WsAddMemberResults']['results'][0]['resultMetadata']['resultCode'] ?? '';
  }

  /**
   * Method used to CREATE a new Group in Grouper via the Working Group Template method.
   *
   * @param array $queryData Array of conditions and data adding new Grouper Group
   * @return array status and error message, if applicable
   * @throws GrouperLiteWidgetException
   *
   */
  public function createGroupWithTemplate(array $queryData)
  {
    //Currently, only supporting create group, need to test if update a group will work!

    $data = $queryData['data'];
    $userId = $queryData['userId'];

    //need to take out SympaDomain if domain not being created.
    if ($data['gsh_input_isSympa'] == 'false') {
      unset($data['gsh_input_sympaDomain'], $data['gsh_input_isSympaModerated']);
    }

    //Build request logic
    $inputFields = [];
    foreach ($data as $key => $value) {
      $inputFields[] = ['name' => $key, 'value' => $value];
    }

    $groupToSave = [
      'WsRestGshTemplateExecRequest' => [
        'gshTemplateActAsSubjectLookup' => [
          'subjectSourceId' => 'ldap',
          'subjectId' => $userId
        ],
        'ownerStemLookup'               => [
          'stemName' => 'ref:incommon-collab'
        ],
        'ownerType'                     => 'stem',
        'configId'                      => 'createNewWorkingGroup',
        'inputs' => $inputFields
      ]
    ];

    $this->http->setHeader(['Content-Type' => 'application/json', 'Accept' => 'application/json']);
    $connectionUrl = "{$this->config['fullUrl']}/gshTemplateExec";

    $status = true;
    $message = '';
    try {
      $results = $this->http->sendRequest('POST', $connectionUrl, json_encode($groupToSave));
      CakeLog::write('debug', __METHOD__ . '::connection url: ' . $connectionUrl);
      CakeLog::write('debug', __METHOD__ . '::response: ' . var_export($results, true));
    } catch (Exception $e) {
      CakeLog::write('error', __METHOD__ . ': An error occurred');
      throw $e;
    }

    if (isset($results['WsGshTemplateExecResult']['resultMetadata']['resultCode'])) {
      $status = false;
      $message = 'An error occurred, please try again later.';

      CakeLog::write('error', __METHOD__ . ': An error occurred in creating your Working Group!');

      if (isset($results['WsGshTemplateExecResult']['gshValidationLines'][0]['validationText'])
        && stripos(
          $results['WsGshTemplateExecResult']['gshValidationLines'][0]['validationText'],
          'already exist',
          0 ) !== false)
      {
        $message = 'There already is a WG named: ' . $data['gsh_input_workingGroupExtension'];
      } elseif (stripos($results['WsGshTemplateExecResult']['resultMetadata']['resultCode'], 'EXCEPTION', 0) !== false) {
        throw new GrouperLiteWidgetException('An error occurred in creating your Working Group!');
      }
    }

    return compact('status', 'message');
  }

  /**
   *
   * For creating/updating Ad-Hoc groups not using the Grouper Template format
   *
   * Create or Update a Group where User is Admin/Owner
   *
   * @param array $queryData Array of conditions and data adding new Grouper Group
   *
   * @return bool True if added or updated successful
   * @throws GrouperLiteWidgetException|JsonException
   */
  public function createUpdateGroup(array $queryData)
  {

    $groupName = htmlentities($queryData['name']);
    $stemName = htmlentities($queryData['stem']);
    $userId = $queryData['userId'];
    $groupDescription = htmlentities($queryData['description']);

    //Group name may be in "friendly" format, so need to do some small conversions before saving.
    $newGroupName = ucfirst(strtolower($groupName));
    $newGroupName = str_replace(' ', '', $newGroupName);

    $newGroupToSave = "$stemName:$newGroupName";

    //Build request logic
    $groupToSave = [
      'WsRestGroupSaveRequest' => [
        'actAsSubjectLookup' => [
          'subjectId' => $userId
        ],
        'wsGroupToSaves' => [
          [
            'wsGroup' => [
              'description'      => $groupDescription,
              'name'             => $newGroupToSave,
              'displayExtension' => $groupName
            ],
            'wsGroupLookup' => [
              'groupName' => $groupDescription
            ]
          ]
        ]
      ]
    ];
    $this->http->setHeader(['Content-Type' => 'application/json', 'Accept' => 'application/json']);
    $connectionUrl = "{$this->config['fullUrl']}/groups";

    try {
      $results = $this->http->sendRequest('POST', $connectionUrl, json_encode($groupToSave, JSON_THROW_ON_ERROR));
      CakeLog::write('debug', __METHOD__ . '::connection url: ' . $connectionUrl);
      CakeLog::write('debug', __METHOD__ . '::response: ' . var_export($results, true));
    } catch (Exception $e) {
      CakeLog::write('error', __METHOD__ . ': An error occurred');
      throw $e;
    }

    return isset($results['WsGroupSaveResults']['results']['resultMetadata']['resultCode'])
                 && $results['WsGroupSaveResults']['results']['resultMetadata']['resultCode'] === GrouperResultCodesEnum::SUCCESS;
  }

  /**
   *
   * Method used to DELETE a Group in Grouper via the Template method.
   *
   * @param array $queryData Array of conditions and data adding new Grouper Group
   *
   * @return bool True if deleted successfully
   * @throws GrouperLiteWidgetException|JsonException
   *
   */
  public function deleteGroupWithTemplate(array $queryData)
  {
    $workingGroupExt = $queryData['workingGroupExt'];
    $userId = $queryData['userId'];

    $groupToDelete = [
      'WsRestGshTemplateExecRequest' => [
        'gshTemplateActAsSubjectLookup' => [
          'subjectSourceId' => 'ldap',
          'subjectId' => $userId
        ],
        'ownerStemLookup'               => [
          'stemName' => 'ref:incommon-collab'
        ],
        'ownerType'                     => 'stem',
        'configId'                      => 'createWorkingGroup',
        'inputs' => [
          [
            'name'  => 'gsh_input_workingGroupExtension',
            'value' => $workingGroupExt
          ]
        ]
      ]
    ];

    $this->http->setHeader(['Content-Type' => 'application/json', 'Accept' => 'application/json']);
    $connectionUrl = "{$this->config['fullUrl']}/gshTemplateExec";

    try {
      $results = $this->http->sendRequest('POST', $connectionUrl, json_encode($groupToDelete, JSON_THROW_ON_ERROR));
      CakeLog::write('debug', __METHOD__ . '::connection url: ' . $connectionUrl);
      CakeLog::write('debug', __METHOD__ . '::response: ' . var_export($results, true));
    } catch (Exception $e) {
      CakeLog::write('error', __METHOD__ . ': An error occurred');
      throw $e;
    }

    if (isset($results['WsGshTemplateExecResult']['resultMetadata']['resultCode']) && stripos(
        $results['WsGshTemplateExecResult']['resultMetadata']['resultCode'],
        'SUCCESS',
        0
      ) !== false) {
      return true;
    }

    return false;
  }

  /**
   * Used to be used for Grouper group info page.
   *
   * Grouper Group information plus a listing of attributes in Grouper for that given Group
   *
   * @param array $queryData Array of conditions for querying
   *
   * @return array Record of Grouper attributes for given GroupName
   * @throws GrouperLiteWidgetException|JsonException
   */
  public function getGrouperGroupInfo(array $queryData)
  {
    $groupName = $queryData['groupName'];
    $groupInfo = [];

    //Build request logic
    $stemToFind = [
      'WsRestGetAttributeAssignmentsRequest' => [
        'attributeAssignType'             => 'group',
        'includeAssignmentsOnAssignments' => 'T',
        'wsOwnerGroupLookups'             => [
          [
            'groupName' => $groupName,
          ]
        ]
      ]
    ];
    $this->http->setHeader(['Content-Type' => 'application/json', 'Accept' => 'application/json']);
    $connectionUrl = "{$this->config['fullUrl']}/attributeAssignments";

    try {
      $results = $this->http->sendRequest('POST', $connectionUrl, json_encode($stemToFind, JSON_THROW_ON_ERROR));
      CakeLog::write('debug', __METHOD__ . '::connection url: ' . $connectionUrl);
      CakeLog::write('debug', __METHOD__ . '::response: ' . var_export($results, true));

    } catch (Exception $e) {
      CakeLog::write('error', __METHOD__ . ': An error occurred');
      throw $e;
    }

    //Get the group information
    if (isset($results['WsGetAttributeAssignmentsResults']['wsGroups'])) {
      $groupInfo = $results['WsGetAttributeAssignmentsResults']['wsGroups'];
    }

    //Now get the Group Attributes and add them to group
    $groupInfo[0]['attributes'] = $results['WsGetAttributeAssignmentsResults']['wsAttributeAssigns'] ?? [];

    return $groupInfo;
  }

  /**
   * Get Groups that User is a member of from Grouper.
   *
   * Note: Params added at end make sure that the groups returned can only be viewed by the member logged into
   * Grouper Lite
   *
   * @param   string       $userId
   *
   * @return array Membership records that User is a member of in Grouper
   *
   * @throws GrouperLiteWidgetException
   */
  public function getGrouperMemberOfGroups(string $userId)
  {
    if(empty($userId)) {
      return [];
    }

    $connectionUrl = "{$this->config['fullUrl']}/subjects/{$userId}/groups?"
                     . 'wsLiteObjectType=WsRestGetGroupsLiteRequest'
                     . "&actAsSubjectId={$userId}";
    try {
      $results = $this->http->sendRequest('GET', $connectionUrl);
      CakeLog::write('debug', __METHOD__ . '::response: ' . var_export($results, true));
      CakeLog::write('debug', __METHOD__ . '::connection url: ' . $connectionUrl);
    } catch (Exception $e) {
      CakeLog::write('error', __METHOD__ . ': An error occurred');
      throw $e;
    }

    return $results['WsGetGroupsLiteResult']['wsGroups'] ?? [];
  }

  /**
   * Get members associated to a specific Grouper Group
   *
   * @param array $queryData Array of conditions for querying
   *
   * @return array Listing of Members belonging to Grouper Group
   * @throws GrouperLiteWidgetException|JsonException
   */
  public function getMembersInGroup(array $queryData) {
    //Build request logic
    $usersToShow = [
      'WsRestGetMembersRequest' => [
        'actAsSubjectLookup' => [
          'subjectId' => $queryData['userId']
        ],
        'wsGroupLookups' => [
          ['groupName' => $queryData['groupName']]
        ],
        'subjectAttributeNames' => ['name']
      ]
    ];

    $connectionUrl = "{$this->config['fullUrl']}/groups";
    $this->http->setHeader(['Content-Type' => 'application/json', 'Accept' => 'application/json']);

    try {
      $results = $this->http->sendRequest('POST', $connectionUrl, json_encode($usersToShow, JSON_THROW_ON_ERROR));
      CakeLog::write('debug', __METHOD__ . '::connection url: ' . $connectionUrl);
      CakeLog::write('debug', __METHOD__ . '::response: ' . var_export($results, true));
    } catch (Exception $e) {
      CakeLog::write('error', __METHOD__ . ': An error occurred');
      throw $e;
    }

    // Parse out relevant records to send front end
    if(isset($results['WsGetMembersResults']['results'][0]['resultMetadata']['resultCode'])
      && $results['WsGetMembersResults']['results'][0]['resultMetadata']['resultCode'] == 'GROUP_NOT_FOUND') {
      return [
        [
          'sourceId' => 'NoAccess',
          'name'     => '',
          'id'       => ''
        ]
      ];
    }

    return $results['WsGetMembersResults']['results'][0]['wsSubjects'] ?? [];
  }

  /**
   * Gets all available Optin/OptOut groups in Grouper
   *
   * Returns Optin/OptOut groups that can be joined/left
   *
   * @param array $queryData Array of conditions for querying
   * @return array Optin groups from Grouper
   * @throws GrouperLiteWidgetException
   *
   */
  public function getOptionalGroups(array $queryData)
  {

    try {
      $results = $this->useMembershipUrl($queryData);
      CakeLog::write('debug', __METHOD__ . '::response: ' . var_export($results, true));
    } catch (Exception $e) {
      CakeLog::write('error', __METHOD__ . ': An error occurred');
      throw $e;
    }
    return $results['WsGetMembershipsResults']['wsGroups'] ?? [];
  }

  /**
   * Gets all groups in Grouper where user is an admin/owner or has update privs
   *
   * @param array $queryData Array of conditions for querying
   * @return array Array of groups from Grouper
   * @throws GrouperLiteWidgetException
   *
   */
  public function getOwnedGroups(array $queryData)
  {
    try {
      $queryData['groupType'] = 'admin';
      $resultsAdmin = $this->useMembershipUrl($queryData);
      CakeLog::write('debug', __METHOD__ . '::response admins: ' . var_export($resultsAdmin, true));

      $queryData['groupType'] = 'update';
      $resultsUpdate = $this->useMembershipUrl($queryData);
      CakeLog::write('debug', __METHOD__ . '::response updates: ' . var_export($resultsUpdate, true));
    } catch (Exception $e) {
      CakeLog::write('error', __METHOD__ . ': An error occurred');
      throw $e;
    }

    return $this->removeDuplicates($resultsAdmin['WsGetMembershipsResults']['wsGroups'] ?? [],
                                   $resultsUpdate['WsGetMembershipsResults']['wsGroups'] ?? []);
  }

  /**
   * Potential use was for creating adhoc group by a user, not associated to WG.
   *
   * Gets all Stems/Folders where User is admin/owner
   *
   * @param array $queryData Array of conditions for querying
   * @return array Array of Stems/Folders from Grouper
   * @throws GrouperLiteWidgetException
   */
  public function getOwnedStems(array $queryData)
  {
    $queryData['groupType'] = 'stemAdmin';

    try {
      $results = $this->useMembershipUrl($queryData);
    } catch (Exception $e) {
      CakeLog::write('error', __METHOD__ . ': An error occurred');
      throw $e;
    }
    return $results['WsGetMembershipsResults']['wsStems'] ?? [];
  }

  /**
   * For Optin groups, calls Grouper WS to join a group
   *
   * @param   string  $userId
   * @param   string  $groupName
   *
   * @return bool True if join or leave successful, False if not
   * @throws GrouperLiteWidgetException
   * @throws JsonException
   */
  public function joinGrouperGroup(string $userId, string $groupName)
  {
    if(empty($userId) || empty($groupName)) {
      return false;
    }

    //Build request logic
    $groupCommand = [
      'WsRestAddMemberRequest' => [
        'actAsSubjectLookup' => [
          'subjectId' => $userId
        ],
        'replaceAllExisting' => 'F',
        'subjectLookups' => [
          ['subjectId' => $userId]
        ]
      ]
    ];

    $this->http->setHeader(['Content-Type' => 'application/json', 'Accept' => 'application/json']);
    $connectionUrl = "{$this->config['fullUrl']}/groups/{$groupName}/members";

    try {
      $results = $this->http->sendRequest('PUT', $connectionUrl, json_encode($groupCommand, JSON_THROW_ON_ERROR));
      CakeLog::write('debug', __METHOD__ . '::connection url: ' . $connectionUrl);
      CakeLog::write('debug', __METHOD__ . '::response: ' . var_export($results, true));
    } catch (Exception $e) {
      CakeLog::write('error', __METHOD__ . ': An error occurred');
      throw $e;
    }

    return isset($results['WsAddMemberResults']['wsGroupAssigned'])
      && $results['WsAddMemberResults']['wsGroupAssigned']['name'] == urldecode($groupName);
  }

  /**
   * For Optin groups, calls Grouper WS to join or leave a group
   *
   * @param array $queryData Array of conditions for querying
   *
   * @return bool True if join or leave successful, False if not
   * @throws GrouperLiteWidgetException|JsonException
   */
  public function leaveGrouperGroup(string $userId,  string $groupName)
  {
    if(empty($userId) || empty($groupName)) {
      return false;
    }

    //Build request logic
    $groupCommand = [
      '$memberRequest' => [
        'actAsSubjectLookup' => [
          'subjectId' => $userId
        ],
        'replaceAllExisting' => 'F',
        'subjectLookups' => [
          ['subjectId' => $userId]
        ]
      ]
    ];

    $this->http->setHeader(['Content-Type' => 'application/json', 'Accept' => 'application/json']);
    $connectionUrl = "{$this->config['fullUrl']}/groups/{$groupName}/members";

    try {
      $results = $this->http->sendRequest('PUT', $connectionUrl, json_encode($groupCommand, JSON_THROW_ON_ERROR));
      CakeLog::write('debug', __METHOD__ . '::connection url: ' . $connectionUrl);
      CakeLog::write('debug', __METHOD__ . '::response: ' . var_export($results, true));
    } catch (Exception $e) {
      CakeLog::write('error', __METHOD__ . ': An error occurred');
      throw $e;
    }

    return isset($results['WsDeleteMemberResults']['wsGroup'])
           && $results['WsDeleteMemberResults']['wsGroup']['name'] == urldecode($groupName);
  }

  /**
   * Is the user member of the Group
   *
   * @param   string  $groupName
   * @param   string  $userId
   *
   * @return bool
   *
   * @throws GrouperLiteWidgetException
   */
  public function isMemberOf(string $groupName, string $userId): bool
  {
    if(empty($userId) || empty($groupName)) {
      return [];
    }

    $groupNameEncoded = $this->urlGrouperEncode($groupName);

    $connectionUrl = "{$this->config['fullUrl']}/groups"
                     . "/{$groupNameEncoded}/members/{$userId}";
    try {
      $results = $this->http->sendRequest('GET', $connectionUrl);
      CakeLog::write('debug', __METHOD__ . '::response: ' . var_export($results, true));
      CakeLog::write('debug', __METHOD__ . '::connection url: ' . $connectionUrl);
    } catch (Exception $e) {
      CakeLog::write('error', __METHOD__ . ': An error occurred');
      throw $e;
    }

    return isset($results['WsHasMemberLiteResul']['resultMetadata']['resultCode'])
           && $results['WsHasMemberLiteResul']['resultMetadata']['resultCode'] === GrouperResultCodesEnum::IS_MEMBER;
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
   * Remove a member from a specific Grouper Group
   *
   * @param   array  $queryData  Array of conditions for querying
   *
   * @return string Requests success or not
   *
   * @throws GrouperLiteWidgetException
   * @throws JsonException
   */
  public function removeGrouperGroupMember(array $queryData)
  {
    $groupName = $queryData['groupName'];
    $connectionUrl = "{$this->config['fullUrl']}/groups/$groupName/members";

    //Build request logic
    $userToDelete = [
      'WsRestDeleteMemberRequest' => [
        'subjectLookups' => [
          ['subjectId' => $queryData['remUserId']],
        ],
        'actAsSubjectLookup' => [
          'subjectId' => $queryData['userId']
        ]
      ]
    ];

    $this->http->setHeader(['Content-Type' => 'application/json', 'Accept' => 'application/json']);

    try {
      $results = $this->http->sendRequest('POST',
                                          $connectionUrl, json_encode($userToDelete,
                                                                      JSON_THROW_ON_ERROR));
      CakeLog::write('debug', __METHOD__ . '::connection url: ' . $connectionUrl);
      CakeLog::write('debug', __METHOD__ . '::response: ' . var_export($results, true));
    } catch (Exception $e) {
      CakeLog::write('error', __METHOD__ . ': An error occurred');
      throw $e;
    }

    // Parse out relevant records to send front end
    return $results['WsDeleteMemberResults']['results'][0]['resultMetadata']['resultCode'] ?? '';
  }

  /**
   * Properly encode the attribute for the URL
   *
   * @param   string  $url
   *
   * @return string
   */
  public function urlGrouperEncode(string $url) {
    $url = urlencode($url);
    return str_replace(':', '%3A', $url);
  }

  /**
   * Used for requests made to Membership endpoint in Grouper WS
   *
   * @param array $queryData Array of conditions for querying
   * @return array Group records associated to calling method
   * @throws GrouperLiteWidgetException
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
      $subjectId = 'GrouperAll';
    } elseif ($groupType == 'admin' || $groupType == 'update' || $groupType == 'stemAdmin') {
      $subjectId = $userId;
    } else {
      CakeLog::write('error', __METHOD__ . ": Option of {$groupType} is not supported");
      throw new GrouperLiteWidgetException("Option of {$groupType} is not supported");
    }

    //Build request logic
    $groupsToShow = [];
    $groupsToShow['WsRestGetMembershipsRequest']['fieldName'] = $groupType;
    $groupsToShow['WsRestGetMembershipsRequest']['wsSubjectLookups'][0]['subjectId'] = $subjectId;

    if ($groupType == 'optins'
        || $groupType == 'optouts') {
      // Build request logic, 2 subjectId's, second is for when user in "Secret" Optin/Optout Group
      $groupsToShow['WsRestGetMembershipsRequest']['wsSubjectLookups'][1]['subjectId'] = $userId;
    }

    $this->http->setHeader(array('Content-Type' => 'application/json', 'Accept' => 'application/json'));
    $connectionUrl = "{$this->config['fullUrl']}/memberships";

    try {
      $results = $this->http->sendRequest('POST', $connectionUrl, json_encode($groupsToShow));
      CakeLog::write('debug', __METHOD__ . '::connection url: ' . $connectionUrl);
      CakeLog::write('debug', __METHOD__ . '::response: ' . var_export($results, true));
    } catch (Exception $e) {
      CakeLog::write('error', __METHOD__ . ': An error occurred');
      throw $e;
    }

    return $results;
  }
}
