<?php

App::uses('GrouperHTTPWrapper', 'GrouperLite.Lib/');
App::uses('GrouperAPIException', 'GrouperLite.Lib/');

class GrouperApiAccess
{
  private $config;
  private $http;

  private $_urlServlet = '/grouper-ws/servicesRest/';

  public function __construct()
  {
    $this->http = new GrouperHTTPWrapper();

    //$connections = ConnectionManager::enumConnectionObjects();
    //var_dump($connections);
    //$this->config = $connections['grouperapi'];
    $connUrl = Configure::read('GrouperLite.connUrl');
    $connVer = Configure::read('GrouperLite.connVer');

    $this->config['fullUrl'] = $connUrl. $this->_urlServlet . $connVer;

    $this->http->setUser(Configure::read('GrouperLite.connUser'));
    $this->http->setPassword(Configure::read('GrouperLite.connPass'));
  }

  public function getGrouperUser($queryData)
  {
    $userId = $queryData['conditions']['userId'];

    $this->http->setHeader(array('Content-Type' => 'application/json', 'Accept' => 'application/json'));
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
    $results = $this->http->sendRequest('GET', $connectionUrl, $formData);

    if (isset($results['WsGetSubjectsResults']['wsSubjects'][0]['id']) && $results['WsGetSubjectsResults']['wsSubjects'][0]['id'] != NULL) {
      return $results['WsGetSubjectsResults']['wsSubjects'][0]['id'];
    }

    return array();
  }


  public function getGrouperUserGroups($queryData)
  {
    $userId = $queryData['conditions']['userId'];

    $connectionUrl = "{$this->config['fullUrl']}/subjects/{$userId}/groups";

    $results = $this->http->sendRequest('GET', $connectionUrl);

    if (isset($results['WsGetGroupsLiteResult']['wsGroups']) && $results['WsGetGroupsLiteResult']['wsGroups'] != NULL) {
      return $results['WsGetGroupsLiteResult']['wsGroups'];
    }

    return array();
  }

  public function grouperGroupLeaveOrJoin($queryData)
  {
    $groupName = $queryData['conditions']['groupName'];
    $subjectId = $queryData['conditions']['userId'];
    $groupLeaveOrJoin = $queryData['conditions']['LeaveJoin'];
    $groupName = urlencode($groupName);

    if ($groupLeaveOrJoin == "Leave") {
      $memberRequest = "WsRestDeleteMemberRequest";
    } elseif ($groupLeaveOrJoin == "Join") {
      $memberRequest = "WsRestAddMemberRequest";
    } else {
      $memberRequest = '';
      //TODO Log and throw error
    }

    $groupToLeave = array(
      $memberRequest => array(
        "actAsSubjectLookup" => array(
          "subjectId" => $subjectId
        ),
        "replaceAllExisting" => "F",
        "subjectLookups" => array(
          array("subjectId" => $subjectId)
        )
      )
    );

    $this->http->setHeader(array('Content-Type' => 'application/json', 'Accept' => 'application/json'));

    $connectionUrl = "{$this->config['fullUrl']}/groups/{$groupName}/members";

    $results = $this->http->sendRequest('PUT', $connectionUrl, json_encode($groupToLeave));

    if (isset($results['WsAddMemberResults']['wsGroupAssigned']) && $results['WsAddMemberResults']['wsGroupAssigned'] != NULL) {
      $groupAssigned = $results['WsAddMemberResults']['wsGroupAssigned']['name'];
      if ($groupAssigned == urldecode($groupName)) {
        return true;
      }
    }

    return false;
  }

  public function getGrouperGroups($queryData)
  {
    $groupType = $queryData['conditions']['groupType'];
    $subjectID = $queryData['conditions']['userId'];

    if ($groupType == 'Optins') {
      $groupsToShow = array(
        "WsRestGetMembershipsRequest" => array(
          "fieldName" => "optins",
          "wsSubjectLookups" => array(
            array("subjectId" => "GrouperAll")
          )
        )
      );
    } elseif ($groupType == 'Owner') {
      $groupsToShow = array(
        "WsRestGetMembershipsRequest" => array(
          "fieldName" => "admin",
          "wsSubjectLookups" => array(
            array("subjectId" => $subjectID)
          )
        )
      );
    } else {
      $groupsToShow = array();
      //TODO - Throw error
    }

    $this->http->setHeader(array('Content-Type' => 'application/json', 'Accept' => 'application/json'));

    $connectionUrl = "{$this->config['fullUrl']}/memberships";

    $results = $this->http->sendRequest('POST', $connectionUrl, json_encode($groupsToShow));

    if (isset($results['WsGetMembershipsResults']['wsGroups']) && $results['WsGetMembershipsResults']['wsGroups'] != NULL) {
      return $results['WsGetMembershipsResults']['wsGroups'];
    }

    return array();
  }

  public function searchGrouperGroups($queryData) {

    $subjectID = $queryData['conditions']['userId'];
    $search = $queryData['conditions']['search'];

    $groupsFiltered = array(
      "WsRestFindGroupsRequest" => array(
        "actAsSubjectLookup" => array("subjectId" => $subjectID),
        "wsQueryFilter" => array(
          "queryFilterType" => "FIND_BY_GROUP_NAME_APPROXIMATE",
          "groupName" => $search
        )
      )
    );

    $this->http->setHeader(array('Content-Type' => 'application/json', 'Accept' => 'application/json'));

    $connectionUrl = "{$this->config['fullUrl']}/groups";

    $results = $this->http->sendRequest('POST', $connectionUrl, json_encode($groupsFiltered));

    if (isset($results['WsFindGroupsResults']['groupResults']) && $results['WsFindGroupsResults']['groupResults'] != NULL) {
      return $results['WsFindGroupsResults']['groupResults'];
    }

    return array();
  }

  public function getGrouperGroupDescription($queryData)
  {
    $groupName = $queryData['conditions']['groupName'];

    $groupName = urlencode($groupName);

    $connectionUrl = "{$this->config['fullUrl']}/groups/{$groupName}/memberships";

    $results = $this->http->sendRequest('GET', $connectionUrl);

    if (isset($results['WsGetMembershipsResults']['wsGroups']) && $results['WsGetMembershipsResults']['wsGroups'] != NULL) {
      return $results['WsGetMembershipsResults']['wsGroups'];
    }

    return array();
  }

  public function createUpdateGroup($queryData) {
    //TODO - Need to add checking for missing ':'
    //Currently only supporting create group, but can update a group with this call!

    $groupName = $queryData['conditions']['groupName'];
    $stemName = $queryData['conditions']['stemName'];
    $subjectId = $queryData['conditions']['userId'];
    $groupDescription = $queryData['conditions']['groupDescription'];

    $newGroupToSave = $stemName . $groupName;

    $groupToSave = array(
      "WsRestGroupSaveRequest" => array(
        "actAsSubjectLookup" => array(
          "subjectId" => $subjectId
        ),
        "wsGroupToSaves" => array(
          array(
            "wsGroup" => array(
              "description" => $groupDescription,
              "name" => $newGroupToSave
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

    $results = $this->http->sendRequest('POST', $connectionUrl, json_encode($groupToSave));

    if (isset($results['WsGroupSaveResults']['results']['resultMetadata']['resultCode'])) {
      if (stripos($results['WsGroupSaveResults']['results']['resultMetadata']['resultCode'], "Success", 0) !== false) {
        return true;
      }
    }
    return false;
  }

  public function getStemGroups($queryData) {
    //Tried using UUID query but only returned me the specific stem that the UUID asked for, no children

    // Need to pass in the full stem path, so thing like sandbox:app:sympa are good!
    $stemName = $queryData['conditions']['stemName'];
    $subjectId = $queryData['conditions']['userId'];

    $stemToFind = array(
      "WsRestFindStemsRequest" => array(
        "actAsSubjectLookup" => array(
          "subjectId" => $subjectId
        ),
        "wsStemQueryFilter" => array(
          "stemQueryFilterType" => "FIND_BY_STEM_NAME_APPROXIMATE",
          "stemName" => $stemName
        )
      )
    );

    $this->http->setHeader(array('Content-Type' => 'application/json', 'Accept' => 'application/json'));
    $connectionUrl = "{$this->config['fullUrl']}/stems";

    $results = $this->http->sendRequest('POST', $connectionUrl, json_encode($stemToFind));

    if (isset($results['WsFindStemsResults']['stemResults']) && $results['WsFindStemsResults']['stemResults'] != NULL) {
      return $results['WsFindStemsResults']['stemResults'];
    }
    return array();
  }

  public function getGroupAttributes($queryData) {
    // Need to pass in the full stem path, so thing like sandbox:app:sympa are good!
    $groupName = $queryData['conditions']['groupName'];

    $stemToFind = array(
      "WsRestGetAttributeAssignmentsRequest" => array(
        "attributeAssignType" => "group",
        "includeAssignmentsOnAssignments" => "T",
        "wsOwnerGroupLookups" => array(
          array(
            "groupName" => $groupName
          )
        )
      )
    );

    $this->http->setHeader(array('Content-Type' => 'application/json', 'Accept' => 'application/json'));
    $connectionUrl = "{$this->config['fullUrl']}/attributeAssignments";

    $results = $this->http->sendRequest('POST', $connectionUrl, json_encode($stemToFind));

    if (isset($results['WsGetAttributeAssignmentsResults']['wsAttributeDefNames']) && $results['WsGetAttributeAssignmentsResults']['wsAttributeDefNames'] != NULL) {
      return $results['WsGetAttributeAssignmentsResults']['wsAttributeDefNames'];
    }
    return array();
  }

}
