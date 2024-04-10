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
  // Instance of Grouper HTTP Wrapper class
  private GrouperHTTPWrapper $http;

  // String used to build out Grouper WS URL
  private string $_urlServlet = '/grouper-ws/servicesRest/';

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

    if (empty($cfg['CoGrouperLiteWidget']['id'])
        || empty($cfg['CoGrouperLiteWidget']['conn_url'])
        || empty($cfg['CoGrouperLiteWidget']['conn_user'])
        || empty($cfg['CoGrouperLiteWidget']['conn_pass'])
        || empty($cfg['CoGrouperLiteWidget']['conn_ver'])
    ) {
      throw new \http\Exception\RuntimeException('No GrouperLite instance captured');
    }

    $this->http->setServiceUrl($cfg['CoGrouperLiteWidget']['conn_url'], $cfg['CoGrouperLiteWidget']['conn_ver']);
    $this->http->setUser($cfg['CoGrouperLiteWidget']['conn_user']);
    $this->http->setPassword($cfg['CoGrouperLiteWidget']['conn_pass']);
    // Assume json content responses
    $this->http->setHeader(['Content-Type' => 'application/json', 'Accept' => 'application/json']);
  }

  /**
   * Add a member to a specific Grouper Group
   *
   * @param   string  $actAsUserId
   * @param   string  $groupName
   * @param   string  $addUserId
   *
   * @example https://github.com/Internet2/grouper/blob/b1c7b14e30b3f73f58768fc75cf845ee9f1594ef/grouper-ws/grouper-ws/doc/samples/addMember/WsSampleAddMemberRest2_xml.txt
   * @return bool Requests success or not
   * @throws GrouperLiteWidgetException|JsonException
   */
  public function addGroupMember(string $actAsUserId,
                                 string $groupName,
                                 string $addUserId): bool
  {
    if(empty($actAsUserId)
       || empty($groupName)
       || empty($addUserId)
    ) {
      return false;
    }

    // We have to urlencode the Group Names passed in the url
    $groupName = $this->urlGrouperEncode($groupName);
    $actionEndpoint = "/groups/$groupName/members";

    //Build request logic
    $usersToAdd = [
      'WsRestAddMemberRequest' => [
        'subjectLookups'     => [
          ['subjectId' => $addUserId],
        ],
        'replaceAllExisting' => 'F',
        'actAsSubjectLookup' => [
          'subjectId' => $actAsUserId
        ]
      ]
    ];

    try {
      $results = $this->http->sendRequest('PUT',
                                          $actionEndpoint,
                                          json_encode($usersToAdd, JSON_THROW_ON_ERROR));
    } catch (Exception $e) {
      CakeLog::write('error', __METHOD__ . ': An error occurred');
      throw $e;
    }

    if(isset($results['error']) && $results['error']) {
      $cakeExceptionClass = $results['cakeException'];
      throw new $cakeExceptionClass($results['message']);
    }

    return isset($results['WsAddMemberResults']['wsGroupAssigned'])
           && $results['WsAddMemberResults']['wsGroupAssigned']['name'] === urldecode($groupName);
  }

  /**
   * Method used to CREATE a new Group in Grouper via the Working Group Template method.
   *
   * @param array $queryData Array of conditions and data adding new Grouper Group
   * @return array status and error message, if applicable
   * @throws GrouperLiteWidgetException
   *
   */
  public function createGroupWithTemplate(array $queryData): array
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

    $actionEndpoint = "/gshTemplateExec";

    $status = true;
    $message = '';
    try {
      $results = $this->http->sendRequest('POST',
                                          $actionEndpoint,
                                          json_encode($groupToSave));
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
   * For creating/updating Ad-Hoc groups not using the Grouper Template format
   *
   * Create or Update a Group where User is Admin/Owner
   *
   * @param   string  $actAsUserId
   * @param   string  $groupName
   * @param   string  $stem
   * @param   string  $groupDescription
   *
   * @return bool True if added or updated successful
   * @throws GrouperLiteWidgetException
   * @throws JsonException
   *
   * @example https://github.com/Internet2/grouper/blob/master/grouper-ws/grouper-ws/doc/samples/groupSave/WsSampleGroupSaveRestLite_xml.txt
   */
  public function createUpdateGroup(string $actAsUserId, string $groupName, string $stem, string $groupDescription ): bool
  {
    //Build request logic
    $groupToSave = [
      'WsRestGroupSaveRequest' => [
        'actAsSubjectLookup' => [
          'subjectId' => $actAsUserId
        ],
        'wsGroupToSaves' => [
          [
            'wsGroup' => [
              'description'      => $groupDescription,
              'name'             => "{$stem}:{$groupName}",
              'displayExtension' => $groupName
            ],
            'wsGroupLookup' => [
              'groupName' => $groupDescription
            ]
          ]
        ]
      ]
    ];
    $actionEndpoint = '/groups';

    try {
      $results = $this->http->sendRequest('POST',
                                          $actionEndpoint,
                                          json_encode($groupToSave, JSON_THROW_ON_ERROR));
    } catch (Exception $e) {
      CakeLog::write('error', __METHOD__ . ': An error occurred');
      throw $e;
    }

    if(isset($results['error']) && $results['error']) {
      $cakeExceptionClass = $results['cakeException'];
      throw new $cakeExceptionClass($results['message']);
    }

    // XXX This is not required, since by now i know that the request has succeeded,
    //     but i am leaving it here for the time being
    return isset($results['WsGroupSaveResults']['resultMetadata']['resultCode'])
                 && in_array($results['WsGroupSaveResults']['resultMetadata']['resultCode'],
                             [GrouperResultCodesEnum::SUCCESS, GrouperResultCodesEnum::SUCCESS_UPDATED],
                             true);
  }

  /**
   *
   * Method used to DELETE a Group in Grouper via the Template method.
   *
   * @param   string  $actAsUserId
   * @param   string  $workingGroupExt
   *
   * @return bool True if deleted successfully
   * @throws GrouperLiteWidgetException
   * @throws JsonException
   */
  public function deleteGroupWithTemplate(string $actAsUserId, string $workingGroupExt): bool
  {
    $groupToDelete = [
      'WsRestGshTemplateExecRequest' => [
        'gshTemplateActAsSubjectLookup' => [
          'subjectSourceId' => 'ldap',
          'subjectId' => $actAsUserId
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

    $actionEndpoint = '/gshTemplateExec';

    try {
      $results = $this->http->sendRequest('POST',
                                          $actionEndpoint,
                                          json_encode($groupToDelete, JSON_THROW_ON_ERROR));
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
   * @param   string  $groupName
   *
   * @return array Record of Grouper attributes for given GroupName
   * @throws GrouperLiteWidgetException
   * @throws JsonException
   */
  public function getGroupInfo(string $groupName): array
  {
    if(empty($groupName)) {
      return [];
    }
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
    $actionEndpoint = '/attributeAssignments';

    try {
      $results = $this->http->sendRequest('POST',
                                          $actionEndpoint,
                                          json_encode($stemToFind, JSON_THROW_ON_ERROR));
    } catch (Exception $e) {
      CakeLog::write('error', __METHOD__ . ': An error occurred');
      throw $e;
    }

    //Get the group information
    if (isset($results['WsGetAttributeAssignmentsResults']['wsGroups'])) {
      $groupInfo = $results['WsGetAttributeAssignmentsResults']['wsGroups'];
    }

    // Now get the Group Attributes and add them to group
    $groupInfo[0]['attributes'] = $results['WsGetAttributeAssignmentsResults']['wsAttributeAssigns'] ?? [];

    return $groupInfo;
  }

  /**
   * Returns all the groups the active user is a member of, that they are allowed to see.
   *
   * THIS REQUEST TARGETS THE GROUPS ENDPOINT
   *
   * Note: Params added at end make sure that the groups returned can only be viewed by the member logged into
   * Grouper Lite
   *
   * @param   string  $actAsUserId
   * @param   string  $userId
   *
   * @return array Membership records that User is a member of in Grouper
   *
   * @throws GrouperLiteWidgetException
   */
  public function getUserGroups(string $actAsUserId, string $userId): array
  {
    if(empty($userId) || empty($actAsUserId)) {
      return [];
    }

    $actionEndpoint = "/subjects/{$userId}/groups?"
                     . 'wsLiteObjectType=WsRestGetGroupsLiteRequest'
                     . "&actAsSubjectId={$actAsUserId}";
    try {
      $results = $this->http->sendRequest('GET', $actionEndpoint);
    } catch (Exception $e) {
      CakeLog::write('error', __METHOD__ . ': An error occurred');
      throw $e;
    }

    return $results['WsGetGroupsLiteResult']['wsGroups'] ?? [];
  }

  /**
   * Returns either the groups the user is able to Opt into or can manage the memberships of.
   * Used for requests made to Membership endpoint in Grouper WS
   *
   * THIS REQUEST TARGETS THE MEMBERSHIP ENDPOINT
   *
   * @param   string  $userId
   * @param   string  $actAsUserId
   * @param   string  $groupType
   *
   * @return array Group records associated to calling method
   * @throws GrouperLiteWidgetException
   *
   * @example https://github.com/Internet2/grouper/blob/b1c7b14e30b3f73f58768fc75cf845ee9f1594ef/grouper-ws/grouper-ws/doc/samples/getMemberships/WsSampleGetMembershipsRest2_xml.txt#L20
   *
   * $: > grouperClientAlias --debug --operation=getMembershipsWs --subjectIds=john.b.doe@at.internet2.edu,subjectAll --actAsSubjectId=john.b.doe@at.internet2.edu
   *
   * POST /grouper-ws/servicesRest/5.8.1/memberships HTTP/1.1
   * Connection: close
   * Authorization: Basic xxxxxxxxxxxxxxxx
   * User-Agent: Jakarta Commons-HttpClient/3.1
   * Host: grouper.dev.at.internet2.edu:-1
   * Content-Length: 208
   * Content-Type: application/json; charset=UTF-8
   *
   * {
   *    "WsRestGetMembershipsRequest":{
   *        "actAsSubjectLookup":{
   *            "subjectId":"john.b.doe@at.internet2.edu"
   *         },
   *        "wsSubjectLookups":[
   *            {
   *              "subjectId":"john.b.doe@at.internet2.edu"
   *             },
   *            {
   *              "subjectId":"subjectAll"
   *            }
   *        ]
   *    }
   * }
   */
  public function getUserMemberships(string $userId, string $actAsUserId, string $groupType): array
  {
    if(empty($actAsUserId)
      || empty($userId)
      || empty($groupType)
    ) {
      return [];
    }

    if(!in_array($groupType, [
      GrouperGroupTypeEnum::OPTINS,
      GrouperGroupTypeEnum::OPTOUTS,
      GrouperGroupTypeEnum::ADMIN,
      GrouperGroupTypeEnum::UPDATE,
      GrouperGroupTypeEnum::STEM_ADMIN
    ], true)
    ) {
      CakeLog::write('error', __METHOD__ . ": Option of {$groupType} is not supported");
      throw new BadRequestException("Option of {$groupType} is not supported");
    }

    $isOptinsOrOptouts = in_array($groupType,
                                  [GrouperGroupTypeEnum::OPTINS, GrouperGroupTypeEnum::OPTOUTS],
                                  true);

    // Build request logic
    // XXX This is not working very well?
    $data = [
      'WsRestGetMembershipsRequest' => [
        'fieldName'             => $groupType,
        'actAsSubjectLookup'    => [
          'subjectId' => ($userId !== $actAsUserId) ? $actAsUserId : ''
        ],
        'wsSubjectLookups'      => [
          ['subjectId' => $isOptinsOrOptouts ? GrouperConfigEnums::ALL : $userId]
        ],
      ]
    ];

    if ($isOptinsOrOptouts) {
      // Build request logic, 2 subjectId's, second is for when user in "Secret" Optin/Optout Group
      $data['WsRestGetMembershipsRequest']['wsSubjectLookups'][1]['subjectId'] = $userId;
    }

    $actionEndpoint = '/memberships';

    try {
      $results = $this->http->sendRequest('POST',
                                          $actionEndpoint,
                                          json_encode($data));
    } catch (Exception $e) {
      CakeLog::write('error', __METHOD__ . ': An error occurred');
      throw $e;
    }

    return $results['WsGetMembershipsResults']['wsGroups'] ?? [];
  }

  /**
   * Get members associated to a specific Grouper Group
   *
   * @param   string  $actAsUserId
   * @param   string  $groupName
   *
   * @return array Listing of Members belonging to Grouper Group
   * @throws GrouperLiteWidgetException
   * @throws JsonException
   * @example https://github.com/Internet2/grouper/blob/master/grouper-ws/grouper-ws/doc/samples/getGroups/WsSampleGetGroupsRest_json.txt
   *
   * $: > grouperClientAlias --debug=true --operation=getMembersWs --actAsSubjectId=john.b.doe@at.internet2.edu --subjectAttributeNames=name --groupNames=ref:incommon-collab:co:member
   * WebService: connecting to URL: 'https://grouper.dev.at.internet2.edu/grouper-ws/servicesRest/5.8.1/groups'
   *
   * ################ REQUEST START (indented) ###############
   *
   * POST /grouper-ws/servicesRest/5.8.1/groups HTTP/1.1
   * Connection: close
   * Authorization: Basic xxxxxxxxxxxxxxxx
   * User-Agent: Jakarta Commons-HttpClient/3.1
   * Host: grouper.dev.at.internet2.edu:-1
   * Content-Length: 201
   * Content-Type: application/json; charset=UTF-8
   *
   * {
   *    "WsRestGetMembersRequest":{
   *        "wsGroupLookups":[
   *            {
   *                "groupName":"ref:incommon-collab:co:member"
   *            }
   *        ],
   *        actAsSubjectLookup":{
   *           "subjectId":"john.b.doe@at.internet2.edu"
   *        },
   *        "subjectAttributeNames":[
   *           "name"
   *        ]
   *    }
   * }
   */
  public function getGroupMembers(string $actAsUserId, string $groupName): array
  {
    if(empty($actAsUserId)
      || empty($groupName)
    ) {
      return [];
    }

    //Build request logic
    $usersToShow = [
      'WsRestGetMembersRequest' => [
        'actAsSubjectLookup' => [
          'subjectId' => $actAsUserId
        ],
        'wsGroupLookups' => [
          ['groupName' => $groupName]
        ],
        'subjectAttributeNames' => ['name']
      ]
    ];

    $actionEndpoint = '/groups';

    try {
      $results = $this->http->sendRequest('POST',
                                          $actionEndpoint,
                                          json_encode($usersToShow, JSON_THROW_ON_ERROR));
    } catch (Exception $e) {
      CakeLog::write('error', __METHOD__ . ': An error occurred');
      throw $e;
    }

    if(isset($results['error']) && $results['error']) {
      $cakeExceptionClass = $results['cakeException'];
      throw new $cakeExceptionClass($results['message']);
    }

    return $results['WsGetMembersResults']['results'][0]['wsSubjects'] ?? [];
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
  public function isMemberOfGroup(string $groupName, string $userId): bool
  {
    if(empty($userId) || empty($groupName)) {
      return [];
    }

    $groupNameEncoded = $this->urlGrouperEncode($groupName);

    $actionEndpoint = '/groups'
                     . "/{$groupNameEncoded}/members/{$userId}";
    try {
      $results = $this->http->sendRequest('GET', $actionEndpoint);
    } catch (Exception $e) {
      CakeLog::write('error', __METHOD__ . ': An error occurred');
      throw $e;
    }

    return isset($results['WsHasMemberLiteResult']['resultMetadata']['resultCode'])
           && $results['WsHasMemberLiteResult']['resultMetadata']['resultCode'] === GrouperResultCodesEnum::IS_MEMBER;
  }

  /**
   * Remove a member from a specific Grouper Group
   *
   * @param   string  $actAsUserId   The actor of the remove action
   * @param   string  $groupName     Group to remove the member from
   * @param   string  $removeUserId  User to be removed from the Group
   *
   * @return bool     True on success, false otherwise
   *
   * @throws GrouperLiteWidgetException
   * @throws JsonException
   */
  public function removeGroupMember(string $actAsUserId, string $groupName, string $removeUserId): bool
  {
    if(empty($actAsUserId)
      || empty($groupName)
      || empty($removeUserId)
    ) {
      return false;
    }
    // We have to urlencode the Group Names passed in the url
    $groupName = $this->urlGrouperEncode($groupName);
    $actionEndpoint = "/groups/$groupName/members";

    //Build request logic
    $userToDelete = [
      'WsRestDeleteMemberRequest' => [
        'subjectLookups' => [
          ['subjectId' => $removeUserId],
        ],
        'actAsSubjectLookup' => [
          'subjectId' => $actAsUserId
        ]
      ]
    ];


    try {
      $results = $this->http->sendRequest('POST',
                                          $actionEndpoint,
                                          json_encode($userToDelete, JSON_THROW_ON_ERROR));
    } catch (Exception $e) {
      CakeLog::write('error', __METHOD__ . ': An error occurred');
      throw $e;
    }

    if(isset($results['error']) && $results['error']) {
      $cakeExceptionClass = $results['cakeException'];
      throw new $cakeExceptionClass($results['message']);
    }

    return isset($results['WsDeleteMemberResults']['resultMetadata']['resultCode'])
           && $results['WsDeleteMemberResults']['resultMetadata']['resultCode'] === GrouperResultCodesEnum::SUCCESS;
  }

  /**
   * Properly encode the attribute for the URL
   *
   * @param   string  $url
   *
   * @return string
   */
  public function urlGrouperEncode(string $url): string
  {
    $url = urlencode($url);
    return str_replace(':', '%3A', $url);
  }
}
