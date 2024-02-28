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
App::uses('CoGrouperLite', 'GrouperLiteWidget.Model/');
App::uses('GrouperGroup', 'GrouperLiteWidget.Model/');
App::uses('Identifier', 'Model');

/**
 * Class GrouperGroupsController
 * Main Class for Grouper Lite functionality
 *
 */
class GrouperGroupsController extends GrouperLiteWidgetAppController
{
  public $helpers = array('Html', 'Form', 'Flash');

  // Dynamic properties are deprecated, so we will define the property here
  protected $userId = null;

  public $uses = array(
    'GrouperLiteWidget.GrouperGroup',
    'GrouperLiteWidget.CoGrouperLiteWidget',
    'Identifier',
    'CoPerson');

  public $components = array('Flash', 'Paginator', 'RequestHandler', 'Security' => array(
    'validatePost' => false,
    'csrfUseOnce' => false
  ));

  public $name = 'GrouperGroups';

  /**
   * Overrides parent beforeFilter to verify that Session contains the correct API settings.
   *
   * @return CakeResponse|void|null
   *
   */
  public function beforeFilter()
  {
    parent::beforeFilter();

    if(empty($this->request->params['named']['glid'])) {
      throw new InvalidArgumentException(_txt('er.grouperlite.glid'),
                                             HttpStatusCodesEnum::HTTP_BAD_REQUEST);
    }

    $this->Security->unlockedActions = array(
      'removeSubscriber',
      'addSubscriber',
      'joinGroup',
      'leaveGroup',
      'groupMember',
      'groupOptin',
      'groupOwner'
    );

    if ($this->request->is('ajax')) {
      $this->response->disableCache();
      $this->RequestHandler->addInputType('json', array('json_decode', true));
    }

    // Get the config
    $args = array();
    $args['conditions']['CoGrouperLiteWidget.id'] = $this->request->params["named"]["glid"];
    $args['contain'] = false;
    $cfg = $this->CoGrouperLiteWidget->find('first', $args);
    // Set the config so that everybody can access it
    $this->CoGrouperLiteWidget->setConfig($cfg);
  }

  /**
   * Callback after controller methods are invoked but before views are rendered.
   * - precondition: Request Handler component has set $this->request
   *
   * @since  COmanage Registry v4.4.0
   */

  public function beforeRender() {
    parent::beforeRender();
    $cfg = $this->CoGrouperLiteWidget->getConfig();
    $this->set('vv_config', $cfg);

    $this->set('title', _txt('pl.grouperlite.title.groupmember'));
    $this->set('vv_is_user_owner', $this->GrouperGroup->isUserGroupOwner($this->userId ?? '', $cfg) );
//    $this->set('vv_is_template_user', $this->GrouperGroup->isTemplateUser($this->userId ?? '', $cfg) );
//    $this->set('vv_is_grouper_visible', $this->GrouperGroup->isGrouperVisible($this->userId ?? '', $cfg));
    $this->set('vv_coid', $this->cur_co['Co']['id']);
  }

  /**
   * No true Index page, so sent to default page of My Membership
   *
   * @return CakeResponse Redirect to MyMembership page
   */
  public function index(): void
  {}

  /**
   * @return void
   */
  public function groupMember(): void
  {
    $this->render('index');
  }

  /**
   * @return void
   */
  public function groupOptin(): void
  {
    $this->render('index');
  }

  /**
   * @return void
   */
  public function groupOwner(): void
  {
    $this->render('index');
  }

  /**
   * Show all members of a group
   * Called from all pages via AJAX call
   *
   */
  public function groupSubscribers(): void
  {
    $groupName = urldecode($this->request->query['groupname']);
    $subscribers = 0;

//    //Need to see if coming from AdHoc or from a WG (Working Group)
//    $groupNameFormatted = strpos($groupName, ':') === false ? 'ref:incommon-collab:' . $groupName . ':users'
//                                                                   : $groupName;

    try {
      $subscribers = $this->GrouperGroup->getGroupMembers($this->userId,
                                                          $groupName,
                                                          $this->CoGrouperLiteWidget->getConfig());
    } catch (Exception $e) {
      CakeLog::write('error', __METHOD__ . ': ' . var_export($e->getMessage(), true));

      $this->Flash->set(_txt('pl.grouperlite.message.flash.group-detail-members-failed'), array('key' => 'error'));
    }

    if(count($subscribers) < 1){
      $this->restResponse(HttpStatusCodesEnum::HTTP_NOT_FOUND, ErrorsEnum::Error);
    } elseif (count($subscribers) == 1
              && $subscribers[0]['sourceId'] === 'NoAccess') {
      $this->restResponse(HttpStatusCodesEnum::HTTP_FORBIDDEN, ErrorsEnum::NoAccess);
    }

    $this->set(compact('subscribers'));
    $this->set('_serialize', 'subscribers');
  }

  /**
   * Add a new member to a group
   * Called from all pages via AJAX call
   *
   * @throws JsonException
   * @throws Exception
   */
  public function addSubscriber(): void
  {
    $this->layout     = null;
    $this->autoRender = false;

    $groupName = urldecode($this->request->query['group']);
    $addUserId = urldecode($this->request->query['userId']);

    // Need to see if coming from AdHoc or from a WG (Working Group)
    // todo: Investigate further
    // XXX groupJoin is not using this formatted syntax???
//    $groupNameFormatted = strpos($groupName, ':') === false ? 'ref:incommon-collab:' . $groupName . ':users'
//                                                                   : $groupName;

    try {
      if(!$this->GrouperGroup->addGroupMember($this->userId,
                                              $groupName,
                                              $addUserId,
                                              $this->CoGrouperLiteWidget->getConfig())) {
        // The Request returned unsuccessful, but we have not more infomration. In this case we will just return
        // forbidden since we do not actually now what happened
        $this->restResponse(HttpStatusCodesEnum::HTTP_FORBIDDEN);
      }
    } catch (Exception $e) {
      CakeLog::write('error', __METHOD__ . ': ' . var_export($e->getMessage(), true));
      throw $e;
    }

    $this->restResponse(HttpStatusCodesEnum::HTTP_CREATED);
  }

  /**
   * Perform a "keyword" search for CO People, sort of like the CO Dashboard
   * cross controller search, but intended specifically for "people finder"
   * search while you type API calls.
   *
   * @since  COmanage Registry v3.3.0
   */

  public function findSubscriber(): void
  {
    $this->request->allowMethod('ajax');
    $this->layout = 'ajax';

    // What search mode should we use?
    if(empty($this->request->query['mode'])) {
      $this->Api->restResultHeader(HttpStatusCodesEnum::HTTP_BAD_REQUEST, 'Mode Not Specified');
      return;
    }

    $matches = $this->GrouperGroup->findForPicker($this->cur_co['Co']['id'],
                                                  $this->request->query['mode'],
                                                  $this->request->query['term'] ?? null);

    $this->set(compact('matches'));
    $this->set('_serialize', 'matches');
  }

  /**
   * Remove a member from a group
   * Called from all pages via AJAX call
   *
   * TODO: We need to appropriately handle Unathenticated call. We have to bubble up the response and do something.
   * @throws JsonException
   */
  public function removeSubscriber(): void
  {
    $this->layout     = null;
    $this->autoRender = false;

    $groupName = urldecode($this->request->query['group']);
    $remUserId = urldecode($this->request->query['userId']);

    //Need to see if coming from AdHoc or from a WG (Working Group)
//    $groupNameFormatted = (strpos($groupName, ':') === false) ? 'ref:incommon-collab:' . $groupName . ':users'
//                                                                     : $groupName;

    try {
      if(!$this->GrouperGroup->removeGroupMember($this->userId,
                                                 $groupName,
                                                 $remUserId,
                                                 $this->CoGrouperLiteWidget->getConfig())) {
        // The Request returned unsuccessful, but we have not more infomration. In this case we will just return
        // forbidden since we do not actually now what happened
        $this->restResponse(HttpStatusCodesEnum::HTTP_FORBIDDEN);
      }
    } catch (Exception $e) {
      CakeLog::write('error', __METHOD__ . ': ' . var_export($e->getMessage(), true));
      throw $e;
    }

    $this->restResponse(HttpStatusCodesEnum::HTTP_OK);
  }

  /**
   * Listing of all Grouper Groups owned/admin by User Or search those Grouper Groups
   */
  public function groupOwnerApi() {
    //Set initial setting
    $scope = [
      'userId' => $this->userId
    ];

    if (isset($this->request->query['search'])) {
      $searchCriteria = urldecode($this->request->query['search']);
      $this->set('searchcriteria', $searchCriteria);
      //Add settings for search Owned Groups
      $scope['method'] = 'getSearchedGroups';
      $scope['searchcriteria'] = $searchCriteria;
      $scope['searchpage'] = 'ownerGroups';
      $errorHint = 'Search';
    } else {
      $scope['method'] = 'getOwnedGroups';
      $errorHint = '';
    }
    try {
      $func = $scope['method'];
      $groupowners = $this->GrouperGroup->$func($scope,
                                                $this->CoGrouperLiteWidget->getConfig());
    } catch (Exception $e) {
      CakeLog::write('error', __METHOD__ . "::{$errorHint}: " . var_export($e->getMessage(), true));
      $this->restResponse(HttpStatusCodesEnum::HTTP_INTERNAL_SERVER_ERROR, ErrorsEnum::Exception);

      $this->set('groupsowners', array());
      $this->Flash->set(_txt('pl.grouperlite.message.flash.owner-group-failed'), array('key' => 'error'));
      return;
    }

    $this->set(compact('groupowners'));
    $this->set('_serialize', 'groupowners');
  }

  /**
   * Returns all Groups that the User is a member of in Grouper
   * This includes self-joined Optin Groups, as well as required Groups User cannot leave
   *
   */
  public function groupMemberApi() {
    //Set initial setting
    $scope = [
      'userId' => $this->userId
    ];

    if (isset($this->request->query['search'])) {
      $searchCriteria = urldecode($this->request->query['search']);
      $this->set('searchcriteria', $searchCriteria);

      //Add settings for search Member Groups
      $scope['method'] = 'getSearchedGroups';
      $scope['searchcriteria'] = $searchCriteria;
      $scope['searchpage'] = 'filteredMemberOfGroups';
      $scope['ContainsWG'] = true;
      $errorHint = 'Search';
    } else {
      //Add setting for Group Membership
      $scope['method'] = 'filteredMemberOfGroups';
      $errorHint = '';
    }

    try {
      $func = $scope['method'];
      $data = $this->GrouperGroup->$func($scope,
                                         $this->CoGrouperLiteWidget->getConfig());
      $finalData = $this->breakoutGroups($data);
    } catch (Exception $e) {
      CakeLog::write('error', __METHOD__ . "::{$errorHint}: " . var_export($e->getMessage(), true));

      $this->restResponse(HttpStatusCodesEnum::HTTP_INTERNAL_SERVER_ERROR, ErrorsEnum::Exception);
      $this->set('groupmemberships', []);
      $this->set('wgmemberships', []);

      $this->Flash->set('Your Member Group cannot be found, please try again later.', array('key' => 'error'));
      return;
    }

    $this->set(compact('finalData'));
    $this->set('_serialize', 'finalData');
  }

  /**
   * Display all Groups a User can Join
   */
  public function groupOptinApi() {
    //Set initial setting
    $scope = [
      'userId' => $this->userId
    ];

    if (isset($this->request->query['search'])) {
      $searchCriteria = urldecode($this->request->query['search']);
      $this->set('searchcriteria', $searchCriteria);
      //Add settings for search Optin's
      $scope['method'] = 'getSearchedGroups';
      $scope['searchcriteria'] = $searchCriteria;
      $scope['searchpage'] = 'optinGroups';
      $errorHint = 'Search';

    } else {
      $scope['method'] = 'optinGroups';
      $errorHint = '';
    }
    try {
      $func = $scope['method'];
      $groupoptins = $this->GrouperGroup->$func($scope,
                                                $this->CoGrouperLiteWidget->getConfig());
    } catch (Exception $e) {
      CakeLog::write('error', __METHOD__ . "::{$errorHint}: " . var_export($e->getMessage(), true));
      $this->restResponse(HttpStatusCodesEnum::HTTP_INTERNAL_SERVER_ERROR, ErrorsEnum::Exception);
      $this->set('groupoptins', array());

      $this->Flash->set('An error occurred with the Optin Groups, please try again later.', array('key' => 'error'));
      return;
    }

    $this->set(compact('groupoptins'));
    $this->set('_serialize', 'groupoptins');
  }


  /**
   * Create a new Grouper Group via Grouper Template
   * Note: This is tightly coupled code to requirements, so view is hardcoded to reflect current reqs. Will need
   * to update when reqs change or are updated!!!
   *
   */
  public function groupCreateTemplate()
  {
    if ($this->request->is('post')) {
      try {
        $status = $this->GrouperGroup->createGroupWithTemplate($this->userId,
                                                               $this->request->data,
                                                               $this->CoGrouperLiteWidget->getConfig());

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
   * Process to join a group displayed on the "Optin" page
   *
   * @throws Exception
   */
  public function joinGroup(): void
  {
    $this->layout     = null;
    $this->autoRender = false;
    // todo: add Subscriber and joinGroup should accept the same query parameters. Currently the join Group
    //       accepts a GroupName, while the addSubscriber accepts a group parameter
    $groupName    = urldecode($this->request->query['GroupName']);

    try {
      // Add myself
      if(!$this->GrouperGroup->addGroupMember($this->userId,
                                              $groupName,
                                              $this->userId,
                                              $this->CoGrouperLiteWidget->getConfig())) {
        // The Request returned unsuccessful, but we have not more infomration. In this case we will just return
        // forbidden since we do not actually now what happened
        $this->restResponse(HttpStatusCodesEnum::HTTP_FORBIDDEN);
      }
    } catch (Exception $e) {
      CakeLog::write('error', __METHOD__ . ': ' . var_export($e->getMessage(), true));
      throw $e;
    }

    $this->restResponse(HttpStatusCodesEnum::HTTP_CREATED);
  }

  /**
   * Process to leave a group displayed on the "Member Of" page
   *
   */
  public function leaveGroup(): void
  {
    $this->layout     = null;
    $this->autoRender = false;
    $groupName    = urldecode($this->request->query['GroupName']);

    try {
      if(!$this->GrouperGroup->removeGroupMember($this->userId,
                                                 $groupName,
                                                 $this->userId,
                                                 $this->CoGrouperLiteWidget->getConfig())) {
        // The Request returned unsuccessful, but we have not more infomration. In this case we will just return
        // forbidden since we do not actually now what happened
        $this->restResponse(HttpStatusCodesEnum::HTTP_FORBIDDEN);
      }
    } catch (Exception $e) {
      CakeLog::write('error', __METHOD__ . ': ' . var_export($e->getMessage(), true));
      throw $e;
    }

    $this->restResponse(HttpStatusCodesEnum::HTTP_OK);
  }

  /**
   * NOTE: All permissions will be done on the Grouper side. All Authenticated users will be able to
   * use this plugin for self-admin of groups.
   *
   * Authorization for this Controller, called by Auth component
   * - precondition: Session.Auth holds data used for authz decisions
   * - postcondition: $permissions set with calculated permissions
   *
   * @return array|bool Permissions
   * @since  COmanage Registry v3.2.0
   */
  function isAuthorized(): array|bool
  {
    $roles = $this->Role->calculateCMRoles();
    $cfg = $this->CoGrouperLiteWidget->getConfig();
    // Find the identifier
    $args = array();
    $args['conditions']['Identifier.type'] = $cfg['CoGrouperLiteWidget']['identifier_type'];
    $args['conditions']['Identifier.status'] = SuspendableStatusEnum::Active;
    $args['conditions']['Identifier.co_person_id'] = $roles['copersonid'];
    $args['contain'] = false;

    $identifiers = $this->Identifier->find('first', $args);
    if(!empty($identifiers)
       && is_array($identifiers)
       && isset($identifiers['Identifier']['identifier'])
    ) {
      $this->userId = $identifiers['Identifier']['identifier'];
    }

    // Determine what operations this user can perform
    // Construct the permission set for this user, which will also be passed to the view.
    //Note: Leaving in current format, in case need to restrict certain pages, can just remove true and add params.
    $p = array();

    $p['index'] = true;
    $p['groupowner'] = true;
    $p['groupownerapi'] = true;
    $p['groupoptin'] = true;
    $p['groupoptinapi'] = true;
    $p['groupmember'] = true;
    $p['groupmemberapi'] = true;
    $p['getBaseConfig'] = true;
    $p['groupSubscribers'] = true;
    $p['addSubscriber'] = true;
    $p['findSubscriber'] = true;
    $p['removeSubscriber'] = true;
    
    $p['groupCreate'] = true;
    $p['joinGroup'] = true;
    $p['leaveGroup'] = true;
    $p['groupcreatetemplate'] = true;

    $this->set('permissions', $p);

    return ($p[$this->action]);
  }

  /**
   * Breakout Working Groups from AdHoc Groups for display purposes in UI.
   *
   * @param array $recordSet
   * @return array[]
   *
   */
  private function breakoutGroups(array $recordSet)
  {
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
      'adhoc' => $notWGData,
      'working' => $wgData
    );
  }

  /**
   * Override the default sanity check performed in AppController
   *
   * @since  COmanage Registry v4.3.0
   * @return Boolean True if sanity check is successful
   */

  public function verifyRequestedId(): bool
  {
    return true;
  }


  /**
   * For Models that accept a CO ID, find the provided CO ID.
   * - precondition: A coid must be provided in $this->request (params or data)
   *
   * @since  COmanage Registry v4.3.0
   * @return Integer The CO ID if found, or -1 if not
   */

  public function parseCOID($data = null): int {
    if(!empty($this->request->params['named']['co'])) {
      return (int)$this->request->params['named']['co'];
    }
    if(!empty($this->request->params['named']['glid'])) {
      $connectionInfo = $this->CoGrouperLiteWidget->findById($this->passedArgs['glid']);
      $this->CoGrouperLiteWidget->CoDashboardWidget->CoDashboard->id = $connectionInfo['CoDashboardWidget']['co_dashboard_id'];
      $co_id = $this->CoGrouperLiteWidget->CoDashboardWidget->CoDashboard->field('co_id');

      if(!empty($co_id)) {
        return (int)$co_id;
      }
    }

    return -1;
  }

  /**
   *
   * @param   integer       $status       HTTP result code
   * @param   array         $body         HTTP result comment
   * @param   string        $contentType  HTTP Response content Type
   * @param                 $statusTxt    $contentType    Status text
   *
   * @throws JsonException
   * @since  COmanage Registry v4.4.4
   */

  public function restResponse(int $status,
                               array $body=[],
                               string $contentType = 'json',
                               ?string $statusTxt = null): void
  {
    if(isset($statusTxt)) {
      // We need to update the text associated with $status
      $this->response->httpCodes(array($status => $statusTxt));
    }

    $this->response->type($contentType);
    $this->response->statusCode($status);
    $this->response->body(json_encode($body, JSON_THROW_ON_ERROR));
    $this->response->send();
  }
}