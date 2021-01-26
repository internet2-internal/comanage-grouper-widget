<?php

App::uses('GrouperHTTPWrapper', 'GrouperLite.Lib/');
App::uses('GrouperAPIException', 'GrouperLite.Lib/');

class GrouperApiAccess
{
  private $config;
  private $http;

  private $_urlServlet = '/grouper-ws/servicesRest/';

  /**
   * GrouperApiAccess constructor.
   * Setting up connection saved in Session from the GrouperLite record being
   * used to access this plugin via Dashboard Widget
   *
   */
  public function __construct() {
    $this->http = new GrouperHTTPWrapper();

    if (!CakeSession::check('Plugin.Grouper.id')) {
      //TODO throw error of some sort
    }

    $connUrl = CakeSession::read('Plugin.Grouper.url');
    $connVer = CakeSession::read('Plugin.Grouper.version');

    $this->config['fullUrl'] = $connUrl. $this->_urlServlet . $connVer;

    $this->http->setUser(CakeSession::read('Plugin.Grouper.user'));
    $this->http->setPassword(CakeSession::read('Plugin.Grouper.pass'));

    //$connections = ConnectionManager::enumConnectionObjects();
    //var_dump($connections);
    //$this->config = $connections['grouperapi'];
    //$connUrl = Configure::read('GrouperLite.connUrl');
    //$connVer = Configure::read('GrouperLite.connVer');

    //$this->config['fullUrl'] = $connUrl. $this->_urlServlet . $connVer;

    //$this->http->setUser(Configure::read('GrouperLite.connUser'));
    //$this->http->setPassword(Configure::read('GrouperLite.connPass'));

  }

  public function getGrouperUser($queryData) {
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


  public function getGrouperMemberOfGroups($queryData) {
    $userId = $queryData['conditions']['userId'];

    $connectionUrl = "{$this->config['fullUrl']}/subjects/{$userId}/groups";

    $results = $this->http->sendRequest('GET', $connectionUrl);

    if (isset($results['WsGetGroupsLiteResult']['wsGroups']) && $results['WsGetGroupsLiteResult']['wsGroups'] != NULL) {
      return $results['WsGetGroupsLiteResult']['wsGroups'];
    }

    return array();
  }

  public function grouperGroupLeaveOrJoin($queryData) {
    $groupName = $queryData['conditions']['groupName'];
    $userId = $queryData['conditions']['userId'];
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

    $results = $this->http->sendRequest('PUT', $connectionUrl, json_encode($groupToLeave));

    if (isset($results['WsAddMemberResults']['wsGroupAssigned']) && $results['WsAddMemberResults']['wsGroupAssigned'] != NULL) {
      $groupAssigned = $results['WsAddMemberResults']['wsGroupAssigned']['name'];
      if ($groupAssigned == urldecode($groupName)) {
        return true;
      }
    }

    return false;
  }

  public function getOptinGroups($queryData) {
    $queryData['conditions']['groupType'] = 'Optins';
    $results = $this->useMembershipUrl($queryData);

    if (isset($results['WsGetMembershipsResults']['wsGroups']) && $results['WsGetMembershipsResults']['wsGroups'] != NULL) {
      return $results['WsGetMembershipsResults']['wsGroups'];
    }

    return array();
  }

  public function getOwnerGroups($queryData) {
    $queryData['conditions']['groupType'] = 'Owner';
    $results = $this->useMembershipUrl($queryData);

    if (isset($results['WsGetMembershipsResults']['wsGroups']) && $results['WsGetMembershipsResults']['wsGroups'] != NULL) {
      return $results['WsGetMembershipsResults']['wsGroups'];
    }

    return array();
  }

  public function getOwnerStems($queryData) {
    $queryData['conditions']['groupType'] = 'StemOwner';
    $results = $this->useMembershipUrl($queryData);

    if (isset($results['WsGetMembershipsResults']['wsStems']) && $results['WsGetMembershipsResults']['wsStems'] != NULL) {
      return $results['WsGetMembershipsResults']['wsStems'];
    }

    return array();
  }

  private function useMembershipUrl($queryData) {
    $groupType = $queryData['conditions']['groupType'];
    $userId = $queryData['conditions']['userId'];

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
      return array();
      //TODO - Throw error
    }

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

    return $this->http->sendRequest('POST', $connectionUrl, json_encode($groupsToShow));
  }


  public function getGrouperGroupDescription($queryData) {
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
    $userId = $queryData['conditions']['userId'];
    $groupDescription = $queryData['conditions']['groupDescription'];

    $newGroupToSave = $stemName . $groupName;

    $groupToSave = array(
      "WsRestGroupSaveRequest" => array(
        "actAsSubjectLookup" => array(
          "subjectId" => $userId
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

  public function getGroupAttributes($queryData) {
    // Need to pass in the full stem path, so thing like sandbox:app:sympa are good!
    $groupName = $queryData['conditions']['groupName'];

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

    $results = $this->http->sendRequest('POST', $connectionUrl, json_encode($stemToFind));

    if (isset($results['WsGetAttributeAssignmentsResults']['wsAttributeAssigns']) && $results['WsGetAttributeAssignmentsResults']['wsAttributeAssigns'] != NULL) {
      return $results['WsGetAttributeAssignmentsResults']['wsAttributeAssigns'];
    }
    return array();
  }

}
