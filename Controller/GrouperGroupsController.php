<?php
/**
 * COmanage Registry Grouper Lite Widget Groups Controller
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

App::uses('Validator', 'Vendor/cakephp/Validation');
App::uses('CoGrouperLite', 'GrouperLite.Model/');
App::uses('GrouperGroup', 'GrouperLite.Model/');
App::uses('Identifier', 'Model');

/**
 * Class GrouperGroupsController
 * Main Class for Grouper Lite functionality
 *
 */
class GrouperGroupsController extends GrouperLiteAppController
{
  public $helpers = array('Html', 'Form', 'Flash');
  public $uses = array('GrouperLite.GrouperGroup', 'CoPerson');
  public $components = array('Flash', 'Paginator', 'RequestHandler', 'Security' => array(
    'validatePost' => false,
    'csrfUseOnce' => false
  ));

  public $name = 'GrouperGroups';

  //Unfortunately we cannot go below 20 since that is the default and if change to below 20 will not show
  //page navigation unless change record count and go back to lower number on Display record selection!!  Sucks!
  public $paginate = array(
    //Default records per page.
    'limit' => 20,
    'maxlimit' => 100,
    'page' => 1
  );

  /**
   * Overrides parent beforeFilter to verify that Session contains the correct API settings.
   *
   * @return CakeResponse|void|null
   *
   */
  public function beforeFilter()
  {
    parent::beforeFilter();

    $this->Security->unlockedActions = array('removeSubscriber', 'addSubscriber');

    //Need to find which plugin instance choosing, if more than one from cm_co_grouper_lites
    // table being used in COmanage.
    $grouperConnData = $this->Session->read('Plugin.Grouper.Api');
    if ($this->Session->check('Plugin.Grouper.Api.id') && count($grouperConnData) == 10) {
      if (isset($this->passedArgs['glid'])) {
        if ($this->Session->read('Plugin.Grouper.Api.id') !== $this->passedArgs['glid']) {
          $this->setConnection();
        }
      }
    } else {
      if (!isset($this->passedArgs['glid'])) {
        //If user links directly to GrouperLite url, will be redirected to main index to choose an
        //appropriate Dashboard Widget.
        return $this->redirect('/');
      }
      $this->setConnection();
    }

    //Also check for CO of Organization
    if (!$this->Session->check('Plugin.Grouper.Api.co')) {
      $this->Session->write('Plugin.Grouper.Api.co', $this->passedArgs['co']);
    }
  }

  /**
   * Adding Grouper Conn info to SESSION for use in Lib/GrouperApiAccess.php
   */
  private function setConnection()
  {
    $this->Session->write('Plugin.Grouper.Api.id', $this->passedArgs['glid']);
    $this->Session->write('Plugin.Grouper.Api.co', $this->passedArgs['co']);

    //Now get the setup Dasboard instance from db for connection info.
    $getConnInfo = new CoGrouperLite();
    $connectionInfo = $getConnInfo->findById($this->passedArgs['glid']);
    $this->Session->write('Plugin.Grouper.Api.url', $connectionInfo['CoGrouperLite']['conn_url']);
    $this->Session->write('Plugin.Grouper.Api.version', $connectionInfo['CoGrouperLite']['conn_ver']);
    $this->Session->write('Plugin.Grouper.Api.user', $connectionInfo['CoGrouperLite']['conn_user']);
    $this->Session->write('Plugin.Grouper.Api.pass', $connectionInfo['CoGrouperLite']['conn_pass']);
    $this->Session->write('Plugin.Grouper.Api.grouperUrl', $connectionInfo['CoGrouperLite']['grouper_url']);

    $this->Session->write('Plugin.Grouper.Api.adHocHeading', $connectionInfo['CoGrouperLite']['adhoc_heading']);
    $this->Session->write('Plugin.Grouper.Api.wgHeading', $connectionInfo['CoGrouperLite']['wg_heading']);
    $this->Session->write('Plugin.Grouper.Api.defaultCollapse', $connectionInfo['CoGrouperLite']['default_collapse']);
  }

  /**
   * No true Index page, so sent to default page of My Membership
   *
   * @return CakeResponse Redirect to MyMembership page
   */
  public function index()
  {
    return $this->redirect(
      array('controller' => 'grouper_groups', 'action' => 'groupmember')
    );
  }


  /**
   * Show all members of a group
   * Called from all pages via AJAX call
   *
   */
  public function groupSubscribers()
  {
    $groupName = urldecode($this->request->query['groupname']);

    if ($this->request->is('ajax')) {
      $this->response->disableCache();
    }

    //Need to see if coming from AdHoc or from a WG (Working Group)
    if (strpos($groupName, ':') === false) {
      $groupNameFormatted = 'ref:incommon-collab:' . $groupName . ':users';
    } else {
      $groupNameFormatted = $groupName;
    }

    //Set initial
    $scope = [
      'groupName' => $groupNameFormatted
    ];

    try {
      $subscribers = $this->GrouperGroup->membersInGroup($scope, $this->userId);

    } catch (Exception $e) {
      CakeLog::write('error', __METHOD__ . ': ' . var_export($e->getMessage(), true));

      $this->Flash->set(_txt('pl.grouperlite.message.flash.group-detail-members-failed'), array('key' => 'error'));
    }
    if(count($subscribers) < 1){
      $this->response->type('json');
      $this->response->statusCode(403);
      //$this->response->body(json_encode(array('status' => 'ERROR', 'message' => 'NO ACCESS')));
      $this->response->send();
      $subscribers = '';
    }
      $this->set(compact('subscribers'));
      $this->set('_serialize', 'subscribers');

  }

  /**
   * Add a new member to a group
   * Called from all pages via AJAX call
   *
   */
  public function addSubscriber()
  {
    $groupName = urldecode($this->request->query['group']);
    $addUserId = urldecode($this->request->query['userId']);

    if ($this->request->is('ajax')) {
      $this->response->disableCache();
    }

    //Need to see if coming from AdHoc or from a WG (Working Group)
    if (strpos($groupName, ':') === false) {
      $groupNameFormatted = 'ref:incommon-collab:' . $groupName . ':users';
    } else {
      $groupNameFormatted = $groupName;
    }

    //Set initial
    $scope = [
      'groupName' => $groupNameFormatted,
      'addUserId' => $addUserId
    ];

    try {
      $resultAdd = $this->GrouperGroup->addMemberToGroup($scope, $this->userId);

    } catch (Exception $e) {
      CakeLog::write('error', __METHOD__ . ': ' . var_export($e->getMessage(), true));
      $subscribers = 'ERROR';

      $this->Flash->set(_txt('pl.grouperlite.message.flash.group-detail-members-failed'), array('key' => 'error'));
    }

    if ($resultAdd == 'SUCCESS') {
      // Do nothing
    } elseif ($resultAdd == 'EXCEPTION') {
      $this->response->type('json');
      $this->response->statusCode(404);
      $this->response->body(json_encode(array('status' => 'ERROR', 'message' => 'EXCEPTION')));
      $this->response->send();
      $resultAdd = '';
    } else {
      $this->response->type('json');
      $this->response->statusCode(401);
      $this->response->body(json_encode(array('status' => 'ERROR', 'message' => 'ERROR')));
      $this->response->send();
      $resultAdd = '';
    }
    $this->set(compact('resultAdd'));
    $this->set('_serialize', 'resultAdd');

  }

  /**
   * The majority of this code is copied from the find() function in the CoPeopleController that was added by
   * Arlen. Eventually this will become a component, so for now just tweaking the code needed for the Grouper plugin
   * to work.
   *
   */
  public function findSubscriber()
  {

    if ($this->request->is('ajax')) {
      $this->response->disableCache();
    }

    // $groupName = urldecode($this->request->query['group']);
    $findUserId = urldecode($this->request->query['term']);
    $co = urldecode($this->request->query['co']);

    $mode = urldecode($this->request->query['mode']);

    // jquery Autocomplete sends the search as url?term=foo
    $coPersonIds = array();
    if(!empty($findUserId)) {
      // Leverage model specific keyword search

      // Note EmailAddress and Identifier don't support substring search
      foreach(array('Name', 'EmailAddress', 'Identifier') as $m) {
        $hits = $this->CoPerson->$m->search($co, $findUserId, 25);

        foreach($hits as $hit) {
          if ($hit['CoPerson']['status'] == 'A') {
            $coPersonIds[] = $hit['CoPerson']['id'];
          }
        }
        // $coPersonIds = array_merge($coPersonIds, Hash::extract($hits, '{n}.CoPerson.id'));
      }
    }

    $coPersonIds = array_unique($coPersonIds);

    // Look up additional information to provide hints as to which person is which.
    // We only do this when there are relatively small numbers of results to
    // avoid making a bunch of database queries early in the search.

    $matches = array();

    if(count($coPersonIds) > 100) {
      // We don't return large sets to avoid slow performance

      $this->response->type('json');
      $this->response->statusCode(401);
      $this->response->body(json_encode(array('status' => 'ERROR', 'message' => 'Too Many Results')));
      $this->response->send();
      $matches = '';
    } else {
      $people = $this->CoPerson->filterPicker($co, $coPersonIds, $mode);
      $pickerEmailType = $this->Co->CoSetting->getPersonPickerEmailType($co);
      $pickerIdentifierType = $this->Co->CoSetting->getPersonPickerIdentifierType($co);
      $pickerDisplayTypes = $this->Co->CoSetting->getPersonPickerDisplayTypes($co);

      foreach($people as $p) {
        $label = generateCn($p['Name'][0]);
        $idArr = $p['Identifier'];
        $emailArr = $p['EmailAddress'];
        $email = '';
        $emailLabel = '';
        $id = '';
        $idLabel = '';

        // Iterate over the email array
        if(!empty($emailArr) && !empty($pickerEmailType)) {
          if(!empty($pickerDisplayTypes)) {
            $emailLabel = _txt('fd.extended_type.generic.label', array(_txt('fd.email_address.mail'), $pickerEmailType));
          }
          else {
            $emailLabel = _txt('fd.email_address.mail') . ': ';
          }
          foreach($emailArr as $e) {
            if($e['type'] == $pickerEmailType) {
              $email = $e['mail'] . ' ' . $pickerDisplayTypes;
              break;
            }
          }
        }

        // Set the identifier for display (and limit it to 30 characters max)
        if(!empty($idArr[0]['identifier']) && !empty($pickerIdentifierType)) {
          if(!empty($pickerDisplayTypes)) {
            $idLabel = _txt('fd.extended_type.generic.label', array(_txt('fd.identifier.identifier'), $pickerIdentifierType));
          }
          else {
            $idLabel = _txt('fd.identifier.identifier') . ': ';
          }
          foreach($idArr as $i) {
            if($i['type'] == $pickerIdentifierType) {
              //$id = mb_strimwidth($i['identifier'], 0, 30, '...');
              $id = $i['identifier'];
              break;
            }
          }
        }

        $matches[] = array(
          'value' => $p['CoPerson']['id'],
          'label' => $label,
          'email' => $email,
          'emailLabel' => $emailLabel,
          'identifier' => $id,
          'identifierLabel' => $idLabel
        );
      }
    }

    $this->set(compact('matches'));
    $this->set('_serialize', 'matches');
  }

  /**
   * Remove a member from a group
   * Called from all pages via AJAX call
   *
   */
  public function removeSubscriber()
  {
    $groupName = urldecode($this->request->query['group']);
    $remUserId = urldecode($this->request->query['userId']);

    if ($this->request->is('ajax')) {
      $this->response->disableCache();
    }

    //Need to see if coming from AdHoc or from a WG (Working Group)
    if (strpos($groupName, ':') === false) {
      $groupNameFormatted = 'ref:incommon-collab:' . $groupName . ':users';
    } else {
      $groupNameFormatted = $groupName;
    }

    //Set initial
    $scope = [
      'groupName' => $groupNameFormatted,
      'remUserId' => $remUserId
    ];

    try {
      $resultRemove = $this->GrouperGroup->removeMemberToGroup($scope, $this->userId);

    } catch (Exception $e) {
      CakeLog::write('error', __METHOD__ . ': ' . var_export($e->getMessage(), true));

      $this->Flash->set(_txt('pl.grouperlite.message.flash.group-detail-members-failed'), array('key' => 'error'));
    }

    if ($resultRemove == 'SUCCESS') {
      // Do nothing
    } else {
      $this->response->type('json');
      $this->response->statusCode(404);
      $this->response->body(json_encode(array('status' => 'ERROR', 'message' => 'ERROR')));
      $this->response->send();
      $resultRemove = '';
    }
    $this->set(compact('resultRemove'));
    $this->set('_serialize', 'resultRemove');
  }

  /**
   * Listing of all Grouper Groups owned/admin by User Or search those Grouper Groups
   */
  public function groupOwner()
  {
    $this->set('title', _txt('pl.grouperlite.title.groupowner'));

    //Set initial settings for pagination
    $scope = [
      'userId' => $this->userId,
      'page' => ($this->passedArgs['page'] ?? $this->paginate['page']),
      'limit' => ($this->passedArgs['limit'] ?? $this->paginate['limit']),
    ];

    if (isset($this->request->data['search'])) {
      $searchCriteria = urldecode($this->request->data['search']);
      $this->set('searchcriteria', $searchCriteria);

      try {
        //Add settings for search Owned Groups
        $scope['method'] = 'getSearchedGroups';
        $scope['searchcriteria'] = $searchCriteria;
        $scope['searchpage'] = 'ownerGroups';

        $data = $this->Paginator->paginate('GrouperGroup', $scope);

        $this->set('groupsowners', $data);

      } catch (Exception $e) {
        CakeLog::write('error', __METHOD__ . ' Search: ' . var_export($e->getMessage(), true));

        $this->set('groupsowners', array());
        $this->Flash->set(_txt('pl.grouperlite.message.flash.owner-group-failed'), array('key' => 'error'));
        return;
      }
    } else {
      try {
        $scope['method'] = 'ownerGroups';

        $data = $this->Paginator->paginate('GrouperGroup', $scope);

        $this->set('groupsowners', $data);

      } catch (Exception $e) {
        CakeLog::write('error', __METHOD__ . ': ' . var_export($e->getMessage(), true));

        $this->set('groupsowners', array());
        $this->set('wgowners', array());
        $this->Flash->set(_txt('pl.grouperlite.message.flash.owner-group-failed'), array('key' => 'error'));
        return;
      }

    }

    $this->set('grouperbaseurl', $this->Session->read('Plugin.Grouper.Api.grouperUrl'));
    $this->set('isuserowner', $this->GrouperGroup->isUserOwner($this->userId));
    $this->set('isTemplateUser', $this->GrouperGroup->isTemplateUser($this->userId));
    $this->set('isGrouperVisible', $this->GrouperGroup->isGrouperVisible($this->userId));
    $config = [
      "defaultCollapse" => CakeSession::read('Plugin.Grouper.Api.defaultCollapse'),
      "adHocHeading" => CakeSession::read('Plugin.Grouper.Api.adHocHeading'),
      "wgHeading" => CakeSession::read('Plugin.Grouper.Api.wgHeading'),
      'co' => CakeSession::read('Plugin.Grouper.Api.co')
    ];
    $this->set('config', $config);
  }


  /**
   * Returns all Groups that the User is a member of in Grouper
   * This includes self-joined Optin Groups, as well as required Groups User cannot leave
   *
   */
  public function groupMember()
  {
    $this->set('title', _txt('pl.grouperlite.title.groupmember'));

    //Set initial settings for pagination
    $scope = [
      'userId' => $this->userId,
      'page' => ($this->passedArgs['page'] ?? $this->paginate['page']),
      'limit' => ($this->passedArgs['limit'] ?? $this->paginate['limit']),
    ];

    if (isset($this->request->data['search'])) {
      $searchCriteria = urldecode($this->request->data['search']);
      $this->set('searchcriteria', $searchCriteria);

      try {
        //Add settings for search Member Groups
        $scope['method'] = 'getSearchedGroups';
        $scope['searchcriteria'] = $searchCriteria;
        $scope['searchpage'] = 'filteredMemberOfGroups';
        $scope['ContainsWG'] = true;

        $data = $this->Paginator->paginate('GrouperGroup', $scope);

        $finalData = $this->breakoutGroups($data);

        $this->set('groupmemberships', $finalData['adHocGroups']);
        $this->set('wgmemberships', $finalData['workingGroups']);

      } catch (Exception $e) {
        CakeLog::write('error', __METHOD__ . ' Search: ' . var_export($e->getMessage(), true));

        $this->Flash->set("Your Search Group cannot be found, please try again later.", array('key' => 'error'));
        $this->set('groupmemberships', array());
        $this->set('wgmemberships', array());
        return;
      }
    } else {
      try {
        //Add setting for Group Membership
        $scope['method'] = 'filteredMemberOfGroups';

        $data = $this->Paginator->paginate('GrouperGroup', $scope);

        $finalData = $this->breakoutGroups($data);

        $this->set('groupmemberships', $finalData['adHocGroups']);
        $this->set('wgmemberships', $finalData['workingGroups']);

      } catch (Exception $e) {
        CakeLog::write('error', __METHOD__ . ': ' . var_export($e->getMessage(), true));

        $this->Flash->set("Your Member Group cannot be found, please try again later.", array('key' => 'error'));
        $this->set('groupmemberships', array());
        $this->set('wgmemberships', array());
        return;
      }
    }
    $this->set('grouperbaseurl', $this->Session->read('Plugin.Grouper.Api.grouperUrl'));
    $this->set('isuserowner', $this->GrouperGroup->isUserOwner($this->userId));
    $this->set('isTemplateUser', $this->GrouperGroup->isTemplateUser($this->userId));
    $this->set('isGrouperVisible', $this->GrouperGroup->isGrouperVisible($this->userId));
    $config = [
      "defaultCollapse" => CakeSession::read('Plugin.Grouper.Api.defaultCollapse'),
      "adHocHeading" => CakeSession::read('Plugin.Grouper.Api.adHocHeading'),
      "wgHeading" => CakeSession::read('Plugin.Grouper.Api.wgHeading'),
      'co' => CakeSession::read('Plugin.Grouper.Api.co')
    ];
    $this->set('config', $config);
  }

  /**
   * Display all Groups a User can Join
   */
  public function groupOptin()
  {
    $this->set('title', _txt('pl.grouperlite.title.groupoptin'));


    //Set initial settings for pagination
    $scope = [
      'userId' => $this->userId,
      'page' => ($this->passedArgs['page'] ?? $this->paginate['page']),
      'limit' => ($this->passedArgs['limit'] ?? $this->paginate['limit']),
    ];

    if (isset($this->request->data['search']) || isset($this->request->query['search'])) {
      if(isset($this->request->data['search'])){
        $searchCriteria = urldecode($this->request->data['search']);
      } else {
        $searchCriteria = urldecode($this->request->query['search']);
      }

      $this->set('searchcriteria', $searchCriteria);

      try {
        //Add settings for search Optin's
        $scope['method'] = 'getSearchedGroups';
        $scope['searchcriteria'] = $searchCriteria;
        $scope['searchpage'] = 'optinGroups';

        $data = $this->Paginator->paginate('GrouperGroup', $scope);

        $this->set('groupoptins', $data);

      } catch (Exception $e) {
        CakeLog::write('error', __METHOD__ . 'Search: ' . var_export($e->getMessage(), true));

        $this->Flash->set("Your Optin Group Search cannot be found, please try again later.", array('key' => 'error'));
        $this->set('groupoptins', array());
        $this->set('wgoptins', array());
        return;
      }
    } else {
      try {
        //Add settings for optinGroups
        $scope['method'] = 'optinGroups';

        $data = $this->Paginator->paginate('GrouperGroup', $scope);

        $this->set('groupoptins', $data);

      } catch (Exception $e) {
        CakeLog::write('error', __METHOD__ . ': ' . var_export($e->getMessage(), true));
        $this->Flash->set("An error occurred with the Optin Groups, please try again later.", array('key' => 'error'));
        $this->set('groupoptins', array());
        $this->set('wgoptins', array());
        return;
      }
    }
    $this->set('isuserowner', $this->GrouperGroup->isUserOwner($this->userId));
    $this->set('isTemplateUser', $this->GrouperGroup->isTemplateUser($this->userId));
    $this->set('isGrouperVisible', $this->GrouperGroup->isGrouperVisible($this->userId));
    $config = [
      "defaultCollapse" => CakeSession::read('Plugin.Grouper.Api.defaultCollapse'),
      "adHocHeading" => CakeSession::read('Plugin.Grouper.Api.adHocHeading'),
      "wgHeading" => CakeSession::read('Plugin.Grouper.Api.wgHeading'),
      'co' => CakeSession::read('Plugin.Grouper.Api.co')
    ];
    $this->set('config', $config);
  }

  /**
   * Create a new Grouper Group via Grouper Template
   * Note: This is tightly coupled code to requirements, so view is hardcoded to reflect current reqs. Will need
   * to update when reqs change or are updated!!!
   *
   * Editing via a template will not be supported in this version of the plugin - Bill Kaufman
   *
   */
  public function groupCreateTemplate()
  {
    if ($this->request->is('post')) {
      try {
        $status = $this->GrouperGroup->createGroupWithTemplate($this->userId, $this->request->data);

        if ($status['status'] !== true) {
          $this->Flash->set($status['message'], array('key' => 'error'));
        } else {
          $this->Flash->set("Success in creating group!", array('key' => 'success'));
          return $this->redirect(array('action' => 'groupowner'));
        }

      } catch (Exception $e) {
        CakeLog::write('error', __METHOD__ . ': ' . var_export($e->getMessage(), true));
        $this->Flash->set(var_export($e->getMessage(), true), array('key' => 'error'));
      }
    }
    $this->set('title', _txt('pl.grouperlite.title.templatecreate'));
  }

  /**
   * ======================== NOT BEING USED  ========================
   *
   * Delete a Grouper Group via Grouper Template
   */
  public function groupDeleteTemplate()
  {
    if (!$this->GrouperGroup->deleteGroupWithTemplate($this->userId, $this->request->data)) {
      $this->Flash->set("Error in deleting group!", array('key' => 'error'));
      return $this->redirect(array('action' => 'groupoptin'));
    }

    $this->set('title', _txt('pl.grouperlite.title.templatecreate'));
  }

  /**
   * ======================== NOT BEING USED  ========================
   *
   * @return CakeResponse|void|null
   * @deprecated
   *
   */
  public function groupCreate()
  {
    if ($this->request->is('post')) {
      if (!$this->GrouperGroup->createUpdateGroup($this->userId, $this->request->data)) {
        $this->Flash->set("Error in creating group!", array('key' => 'error'));
      } else {
        $this->Flash->set("Your Group has been created!", array('key' => 'success'));
      }
      return $this->redirect(array('action' => 'groupOwner'));
    }

    $this->set('title', _txt('pl.grouperlite.title.groupcreate'));
    $this->set('grouperstems', $this->GrouperGroup->getOwnedStems($this->userId));
  }


  /**
   * ======================== NOT BEING USED  ========================
   *
   * @return CakeResponse|null
   */
  public function groupDelete()
  {
    if (!$this->GrouperGroup->deleteGroup($this->userId, $this->request->data)) {
      $this->Flash->set("Error in deleting group!", array('key' => 'error'));
    } else {
      $this->Flash->set("Your Group has been deleted!", array('key' => 'success'));
    }

    $this->set('grouperstems', $this->GrouperGroup->getOwnedStems($this->userId));
    return $this->redirect(array('action' => 'groupOwner'));
  }


  /**
   * Process to join a group displayed on the "Optin" page
   *
   * @return CakeResponse Redirect back to "Optin" page
   */
  public function joinGroup()
  {
    if ($this->request->is('post')) {
      $name = $this->request->data['GroupName'];
      $display = $this->request->data['GroupDisplayName'];

      try {
        if ($this->GrouperGroup->joinGroup($this->userId, $name)) {
          $this->Flash->set(
            _txt('pl.grouperlite.message.flash.join-group-success', array(filter_var($display, FILTER_SANITIZE_SPECIAL_CHARS))),
            array('key' => 'success')
          );
        } else {
          $this->Flash->set(_txt('pl.grouperlite.message.flash.join-group-failed', array(filter_var($display, FILTER_SANITIZE_SPECIAL_CHARS))), array('key' => 'error'));
        }
      } catch (Exception $e) {
        CakeLog::write('error', __METHOD__ . ': ' . var_export($e->getMessage(), true));
        $this->Flash->set(_txt('pl.grouperlite.message.flash.join-group-error'), array('key' => 'error'));
      }
    } else {
      $this->Flash->set(_txt('pl.grouperlite.message.flash.join-group-error'));
    }

    return $this->redirect(array('action' => 'groupoptin'));
  }

  /**
   * Process to leave a group displayed on the "Member Of" page
   *
   * @return CakeResponse Redirect back to "Member Of" page
   */
  public function leaveGroup()
  {
    if ($this->request->is('post')) {
      $name = $this->request->data['GroupName'];
      $display = $this->request->data['GroupDisplayName'];

      try {
        if ($this->GrouperGroup->leaveGroup($this->userId, $name)) {
          $this->Flash->set(
            _txt('pl.grouperlite.message.flash.leave-group-success', array(filter_var($display, FILTER_SANITIZE_SPECIAL_CHARS))),
            array('key' => 'success')
          );
        } else {
          $this->Flash->set(_txt('pl.grouperlite.message.flash.leave-group-failed', array(filter_var($display, FILTER_SANITIZE_SPECIAL_CHARS))), array('key' => 'error'));
        }
      } catch (Exception $e) {
        CakeLog::write('error', __METHOD__ . ': ' . var_export($e->getMessage(), true));
        $this->Flash->set(_txt('pl.grouperlite.message.flash.leave-group-error'), array('key' => 'error'));
      }

    } else {
      $this->Flash->set(_txt('pl.grouperlite.message.flash.leave-group-error'), array('key' => 'error'));
    }

    return $this->redirect(array('action' => 'groupmember'));
  }

  /**
   * NOTE: All permissions will be done on the Grouper side. All Authenticated users will be able to
   * use this plugin for self-admin of groups.
   *
   * Authorization for this Controller, called by Auth component
   * - precondition: Session.Auth holds data used for authz decisions
   * - postcondition: $permissions set with calculated permissions
   *
   * @return Array Permissions
   * @since  COmanage Registry v3.2.0
   */
  function isAuthorized()
  {
    $roles = $this->Role->calculateCMRoles();

    //TODO - This is needed for my dev enviro since I do not log in via I2 IdP
    // BEGIN ===============================================
    if ($this->Session->check('Auth.User.username')) {
      $this->userId = $this->Session->read('Auth.User.username');
    }
    // END ===============================================

    //TODO - Need to make the following code configurable in getting the user ID. In this case the code is
    // specific to the needs of I2.
    // BEGIN ===============================================

<<<<<<< Updated upstream
    /*$uid=$this->Session->read('Auth.User.co_person_id');
    $username=$this->Session->read('Auth.User.username');
    error_log("HUBING ================ " . $username);

    switch ($username) {
      case "chubing@internet2.edu":
        error_log("username is " . $username);
        $uid=32;
        break;
      case "pcaskey@internet2.edu":
        error_log("username is " . $username);
        $uid=28;
        break;
      case "ij@internet2.edu":
        error_log("username is " . $username);
        $uid=6842;
        break;
      case "aaschenbrener@internet2.edu":
        error_log("username is " . $username);
        $uid=13643;
        // 12430 in dev
        break;
      case "sho@internet2.edu":
        error_log("username is " . $username);
        $uid=6103;
        break;
      case "wkaufman@internet2.edu":
        error_log("username is " . $username);
        $uid=6830;
        break;
    }
    error_log("UID IS  ================ " . $uid);

    if ($this->Session->check('Plugin.Grouper.UserId')) {
      $this->userId = $this->Session->read('Plugin.Grouper.UserId');
    } else {
      $this->userId = $this->getUserId($uid);
      $this->Session->write('Plugin.Grouper.UserId', $this->userId);
    }
    // END ===============================================
    */
=======
//    $uid=$this->Session->read('Auth.User.co_person_id');
//    $username=$this->Session->read('Auth.User.username');
//    error_log("HUBING ================ " . $username);
//
//    switch ($username) {
//      case "chubing@internet2.edu":
//        error_log("username is " . $username);
//        $uid=32;
//        break;
//      case "pcaskey@internet2.edu":
//        error_log("username is " . $username);
//        $uid=28;
//        break;
//      case "ij@internet2.edu":
//        error_log("username is " . $username);
//        $uid=6842;
//        break;
//      case "aaschenbrener@internet2.edu":
//        error_log("username is " . $username);
//        $uid=13643;
//        // 12430 in dev
//        break;
//      case "sho@internet2.edu":
//        error_log("username is " . $username);
//        $uid=6103;
//        break;
//      case "wkaufman@internet2.edu":
//        error_log("username is " . $username);
//        $uid=6830;
//        break;
//    }
//    error_log("UID IS  ================ " . $uid);
//
//    if ($this->Session->check('Plugin.Grouper.UserId')) {
//      $this->userId = $this->Session->read('Plugin.Grouper.UserId');
//    } else {
//      $this->userId = $this->getUserId($uid);
//      $this->Session->write('Plugin.Grouper.UserId', $this->userId);
//    }
    // END ===============================================
>>>>>>> Stashed changes

    // Determine what operations this user can perform
    // Construct the permission set for this user, which will also be passed to the view.
    //Note: Leaving in current format, in case need to restrict certain pages, can just remove true and add params.
    $p = array();

    $p['index'] = true;
    $p['groupinfo'] = true;
    $p['membersingroup'] = true;
    $p['groupowner'] = true;
    $p['groupmember'] = true;
    $p['groupSubscribers'] = true;
    $p['addSubscriber'] = true;
    $p['findSubscriber'] = true;
    $p['removeSubscriber'] = true;
    $p['groupoptin'] = true;
    $p['emaillistsoptin'] = true;
    $p['emaillistsmember'] = true;
    $p['emaillistsmanage'] = true;
    $p['groupcreate'] = true;
    $p['groupdelete'] = true;
    $p['joingroup'] = true;
    $p['leavegroup'] = true;
    $p['groupcreatetemplate'] = true;

    $this->set('permissions', $p);

    return ($p[$this->action]);
  }

  public function emaillistsOptin()
  {
    $this->set('title', _txt('pl.grouperlite.title.emaillists-join'));

    //Set initial settings for pagination
    $scope = [
      'userId' => $this->userId,
      'page' => ($this->passedArgs['page'] ?? $this->paginate['page']),
      'limit' => ($this->passedArgs['limit'] ?? $this->paginate['limit']),
    ];

    if (isset($this->request->data['search'])) {
      $searchCriteria = urldecode($this->request->data['search']);
      $this->set('searchcriteria', $searchCriteria);

      try {
        //Add setting for Group Membership
        $scope['method'] = 'getSearchedGroups';
        $scope['searchcriteria'] = $searchCriteria;
        $scope['searchpage'] = 'optinEmailGroups';
        $scope['emailonly'] = true;

        $data = $this->Paginator->paginate('GrouperGroup', $scope);

        $this->set('emailgroups', $data);

      } catch (Exception $e) {
        CakeLog::write('error', __METHOD__ . ' Search: ' . var_export($e->getMessage(), true));

        $this->Flash->set("Your Email Optin List cannot be found, please try again later.", array('key' => 'error'));
        $this->set('emailgroups', array());
        return;
      }
    } else {
      try {
        //Add setting for Group Membership
        $scope['method'] = 'optinEmailGroups';
        $scope['emailonly'] = true;

        $data = $this->Paginator->paginate('GrouperGroup', $scope);

        $this->set('emailgroups', $data);

      } catch (Exception $e) {
        CakeLog::write('error', __METHOD__ . ' Search: ' . var_export($e->getMessage(), true));

        $this->Flash->set("An error occurred with the Optin Email Lists, please try again later.", array('key' => 'error'));
        $this->set('emailgroups', array());
        return;
      }
    }

    $this->set('isuserowner', $this->GrouperGroup->isUserOwner($this->userId));
    $this->set('isTemplateUser', $this->GrouperGroup->isTemplateUser($this->userId));
    $this->set('isGrouperVisible', $this->GrouperGroup->isGrouperVisible($this->userId));
  }

  public function emaillistsMember()
  {
    $this->set('title', _txt('pl.grouperlite.title.emaillists-member'));

    //Set initial settings for pagination
    $scope = [
      'userId' => $this->userId,
      'page' => ($this->passedArgs['page'] ?? $this->paginate['page']),
      'limit' => ($this->passedArgs['limit'] ?? $this->paginate['limit']),
    ];

    if (isset($this->request->data['search'])) {
      $searchCriteria = urldecode($this->request->data['search']);
      $this->set('searchcriteria', $searchCriteria);

      try {
        //Add setting for Group Membership
        $scope['method'] = 'getSearchedGroups';
        $scope['searchcriteria'] = $searchCriteria;
        $scope['searchpage'] = 'filteredMemberOfEmails';
        $scope['emailonly'] = true;

        $data = $this->Paginator->paginate('GrouperGroup', $scope);

        $this->set('emailgroups', $data);

      } catch (Exception $e) {
        CakeLog::write('error', __METHOD__ . ' Search: ' . var_export($e->getMessage(), true));

        $this->Flash->set("Your Email Group cannot be found, please try again later.", array('key' => 'error'));
        $this->set('emailgroups', array());
        return;
      }
    } else {
      try {
        //Add setting for Group Membership
        $scope['method'] = 'filteredMemberOfEmails';
        $scope['emailonly'] = true;

        $data = $this->Paginator->paginate('GrouperGroup', $scope);

        $this->set('emailgroups', $data);

      } catch (Exception $e) {
        CakeLog::write('error', __METHOD__ . ' Search: ' . var_export($e->getMessage(), true));

        $this->Flash->set("Your Email Group cannot be found, please try again later.", array('key' => 'error'));
        $this->set('emailgroups', array());
        return;
      }
    }

    $this->set('isuserowner', $this->GrouperGroup->isUserOwner($this->userId));
    $this->set('isTemplateUser', $this->GrouperGroup->isTemplateUser($this->userId));
    $this->set('isGrouperVisible', $this->GrouperGroup->isGrouperVisible($this->userId));
  }

  public function emaillistsManage()
  {
    $this->set('title', _txt('pl.grouperlite.title.emaillists-manage'));
    // mock data
    $this->set('group', array(
      'member' => true,
      'name' => 'Email List 1',
      'domain' => 'internet2',
      'description' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit.',
      'enabled' => 'T'
    ));

    $this->set('isuserowner', $this->GrouperGroup->isUserOwner($this->userId));
    $this->set('isTemplateUser', $this->GrouperGroup->isTemplateUser($this->userId));
    $this->set('isGrouperVisible', $this->GrouperGroup->isGrouperVisible($this->userId));
  }


  private function getUserId($id)
  {
    $args = array();
    $args['conditions']['Identifier.co_person_id'] = $id;
    $args['conditions']['Identifier.type'] = 'I2CollabPN';
    $args['conditions']['Identifier.status'] = SuspendableStatusEnum::Active;
    $args['contain'] = false;

    $Identifier = new Identifier();
    $grouper_identifier = $Identifier->find('first', $args);

    return $grouper_identifier['Identifier']['identifier'];
  }

  /**
   * Breakout Working Groups from AdHoc Groups for display purposes in UI.
   *
   * @param array $recordSet
   * @param string $type 'basic' = view in Member page, 'admin' = view in Admin page, 'optin' = View in Optin page
   * @return array[]
   *
   */
  private function breakoutGroups(array $recordSet, $type = 'basic')
  {
    //TODO - May move this logic down into the GrouperGroup model file, once all is agreed upon.
    $wgData = array();
    $notWGData = array();
    //Parse out the Working Groups from the Ad-hoc groups
    foreach ($recordSet as $record) {
      if (isset($record['WGName'])) {
        $wgData[] = $record;
      } else {
        $notWGData[] = $record;
      }
    }

    return array(
      'adHocGroups' => $notWGData,
      'workingGroups' => $wgData
    );
  }

  /**
   * Eliminating canned description added by Grouper on creation of a WG in Grouper
   *
   * @param $description
   * @return string
   *
   */
  private function hackDescription($description)
  {
    //Verify description has period in it.
    if (strpos($description, ".") === false) {
      return $description;
    }

    $newString = substr($description, strpos($description, ".") + 1);
    return trim($newString);
  }
}