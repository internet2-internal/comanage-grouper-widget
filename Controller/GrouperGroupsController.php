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
App::uses('ActAsPerson', 'GrouperLiteWidget.Model/');
App::uses('Identifier', 'Model');

/**
 * Class GrouperGroupsController
 * Main Class for Grouper Lite functionality
 *
 */
class GrouperGroupsController extends GrouperLiteWidgetAppController
{
  public $helpers = ['Html', 'Form', 'Flash'];

  // Dynamic properties are deprecated, so we will define the property here
  private $userId = null;
  private $actAsIdentifier = null;

  public $uses = [
    'GrouperLiteWidget.GrouperGroup',
    'GrouperLiteWidget.CoGrouperLiteWidget',
    'GrouperLiteWidget.ActAsPerson',
    'Identifier',
    'CoPerson'
  ];

  public $components = [
    'Flash',
    'Paginator',
    'RequestHandler',
    'Security' => [
      'validatePost' => false,
      'csrfUseOnce' => false
    ]
  ];

  public $name = 'GrouperGroups';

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

    $groupName = $this->request->data['group'];
    $addUserId = $this->request->data['userId'];

    // Need to see if coming from AdHoc or from a WG (Working Group)
    $groupNameFormatted = strpos($groupName, ':') === false ? 'ref:incommon-collab:' . $groupName . ':users'
                                                                   : $groupName;

    try {
      if(!$this->GrouperGroup->addGroupMember($this->getActAsIdentifier(),
                                              $groupNameFormatted,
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
   * Overrides parent beforeFilter to verify that Session contains the correct API settings.
   *
   * @return void
   */
  public function beforeFilter()
  {
    parent::beforeFilter();

    if(empty($this->request->params['named']['glid'])) {
      throw new InvalidArgumentException(_txt('er.grouperlite.glid'),
                                             HttpStatusCodesEnum::HTTP_BAD_REQUEST);
    }
    $this->response->disableCache();
    $this->RequestHandler->addInputType('json', ['json_decode', true]);

    $this->Security->unlockedActions = [
      'removeSubscriber',
      'addSubscriber',
      'joinGroup',
      'leaveGroup',
      'groupMember',
      'groupOptin',
      'groupOwner'
    ];

    // Get the config
    $args = array();
    $args['conditions']['CoGrouperLiteWidget.id'] = $this->request->params['named']['glid'];
    $args['contain'] = false;
    $cfg = $this->CoGrouperLiteWidget->find('first', $args);
    // Set the config so that everybody can access it
    $this->CoGrouperLiteWidget->setConfig($cfg);

    // XXX We will make the ActAs calculations here the beforeRender callback does not always fire
    //     This is happening because we have a mixed schema with API calls as well as MVC structure.
    // Get the ActAs User Data
    $roles = $this->Role->calculateCMRoles();
    $co_person_id = $roles['copersonid'];
    // Get the act as data from the database
    if(!empty($co_person_id)) {
      $args = [];
      $args['conditions']['ActAsPerson.co_person_id'] = $co_person_id;
      $args['contain'] = false;
      $act_as_record = $this->ActAsPerson->find('first', $args);
    }
    $this->set('vv_act_as_people', []);

    // Get ActAs configuration
    if(!empty($act_as_record)) {
      $act_as_person = $this->GrouperGroup->dataConstructForPicker($this->cur_co['Co']['id'],
                                                                   PeoplePickerModeEnum::All,
                                                                   [$act_as_record['ActAsPerson']['act_as_co_person_id']]);
      $this->set('vv_act_as_people', $act_as_person);
      $this->set('vv_act_as_record_id', $act_as_record['ActAsPerson']['id']);
      $act_as_identifier = $this->GrouperGroup->getIdentifierFromPersonId($act_as_record['ActAsPerson']['act_as_co_person_id'],
                                                                          $cfg['CoGrouperLiteWidget']['identifier_type']);
      $this->setActAsIdentifier($act_as_identifier);
    }

    // XXX Localizations
    // Get all the localizations in an array
    global $cm_texts;
    global $cm_lang;

    $texts = [];

    foreach(array_keys($cm_texts[$cm_lang]) as $k) {
      if(!is_array($cm_texts[$cm_lang][$k])
        // Also skip strings that can already be dynamically changed
        && !preg_match('/^em\./', $k)) {
        $texts[$k] = $cm_texts[$cm_lang][$k];
      }
    }

    ksort($texts);

    $this->set('vv_cm_texts', Hash::expand($texts));
  }

  /**
   * Callback after controller methods are invoked but before views are rendered.
   * - Precondition: A request Handler component has set $this->request
   *
   * @since  COmanage Registry v4.4.0
   */

  public function beforeRender() {
    parent::beforeRender();
    $cfg = $this->CoGrouperLiteWidget->getConfig();
    $this->set('vv_config', $cfg);

    $this->set('vv_title', _txt('pl.grouperlite.title.dashboard'));
    $this->set('vv_coid', $this->cur_co['Co']['id']);

    $roles = $this->Role->calculateCMRoles();
    $this->set('vv_copersonid', $roles['copersonid'] ?? null);
    $this->set('vv_picker_mode', PeoplePickerModeEnum::All);

    $this->set('vv_act_as_identifier', $this->getActAsIdentifier());
    $this->set('vv_is_user_owner',
               $this->GrouperGroup->isUserGroupOwner($this->getUserId(),
                                                     $this->getActAsIdentifier(),
                                                     $cfg)
    );
//    $this->set('vv_is_template_user', $this->GrouperGroup->isTemplateUser($this->getUserId(), $cfg) );
//    $this->set('vv_is_grouper_visible', $this->GrouperGroup->isGrouperVisible($this->getUserId(), $cfg));
  }

  /**
   * @return null|string
   */
  public function getActAsIdentifier(): ?string
  {
    // XXX We are anot acting as but we are impersonating an other user. As a result
    //     both the actor and the user need to have the same identifier
    // If the actor Identifier is not set we will return the current user
    return $this->actAsIdentifier ?? $this->getUserId();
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
   * @param   bool  $self   Bypasses the actAsIdentifier condition
   *
   * @return null|string
   */
  public function getUserId(bool $self = false): ?string
  {
    if($self) {
      return $this->userId;
    }
    // XXX We are anot acting as but we are impersonating an other user. As a result
    //     both the actor and the user need to have the same identifier
    return $this->actAsIdentifier ?? $this->userId;
  }

  /**
   * GroupMember vue route for rendering groupmemberapi results
   *
   * @return void
   */
  public function groupMember(): void
  {
    $this->render('index');
  }

  /**
   * GroupOptin vue route for rendering groupoptinapi results
   *
   * @return void
   */
  public function groupOptin(): void
  {
    $this->render('index');
  }

  /**
   * GroupOwner vue route for rendering groupownerapi results
   *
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
   * @throws Exception
   */
  public function groupSubscribers(): void
  {
    $groupName = urldecode($this->request->query['groupname']);
    $subscribers = [];

    //Need to see if coming from AdHoc or from a WG (Working Group)
    $groupNameFormatted = strpos($groupName, ':') === false ? 'ref:incommon-collab:' . $groupName . ':users'
                                                                   : $groupName;

    try {
      $subscribers = $this->GrouperGroup->getGroupMembers($this->getActAsIdentifier(),
                                                          $groupNameFormatted,
                                                          $this->CoGrouperLiteWidget->getConfig());
    } catch (Exception $e) {
      CakeLog::write('error', __METHOD__ . ': ' . var_export($e->getMessage(), true));
      throw $e;
    }

    $this->set(compact('subscribers'));
    $this->set('_serialize', 'subscribers');
  }

  /**
   * Listing of all Grouper Groups owned/admin by User Or search those Grouper Groups
   */
  public function groupOwnerApi(): void {
    //Set initial setting
    $arguments = [
      'userId' => $this->getUserId(),
      'actorUserId' => $this->getActAsIdentifier(),
      'cfg' => $this->CoGrouperLiteWidget->getConfig()
    ];

    if (isset($this->request->query['search'])) {
      $searchCriteria = urldecode($this->request->query['search']);
      $this->set('searchcriteria', $searchCriteria);

      //Add settings for search Owned Groups
      $arguments['searchCriteria'] = $searchCriteria;
      $arguments['searchPage'] = 'getOwnedGroups';

      $func = 'getSearchedGroups';
      $errorHint = 'Search';
    } else {
      $func = 'getOwnedGroups';
      $errorHint = '';
    }
    try {
      $groupowners = $this->GrouperGroup->$func(...$arguments);
    } catch (Exception $e) {
      CakeLog::write('error', __METHOD__ . "::{$errorHint}: " . var_export($e->getMessage(), true));
      $this->restResponse(HttpStatusCodesEnum::HTTP_INTERNAL_SERVER_ERROR, ErrorsEnum::Exception);

      $this->set('groupowners', []);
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
  public function groupMemberApi(): void {
    //Set initial setting
    $arguments = [
      'userId' => $this->getUserId(),
      'actorUserId' => $this->getActAsIdentifier(),
      'cfg' => $this->CoGrouperLiteWidget->getConfig()
    ];

    if (isset($this->request->query['search'])) {
      $searchCriteria = urldecode($this->request->query['search']);
      $this->set('searchcriteria', $searchCriteria);

      //Add settings for search Member Groups
      $arguments['searchCriteria'] = $searchCriteria;
      $arguments['searchPage'] = 'filteredMemberOfGroups';

      $func = 'getSearchedGroups';
      $errorHint = 'Search';
    } else {
      //Add setting for Group Membership
      $func = 'filteredMemberOfGroups';
      $errorHint = '';
    }

    try {
      $data = $this->GrouperGroup->$func(...$arguments);
      $finalData = $this->GrouperGroup->breakoutWrkFromAdHocGroups($data);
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
    $arguments = [
      'userId' => $this->getUserId(),
      'actorUserId' => $this->getActAsIdentifier(),
      'cfg' => $this->CoGrouperLiteWidget->getConfig()
    ];

    if (isset($this->request->query['search'])) {
      $searchCriteria = urldecode($this->request->query['search']);
      $this->set('searchcriteria', $searchCriteria);

      //Add settings for search Optin's
      $arguments['searchCriteria'] = $searchCriteria;
      $arguments['searchPage'] = 'optinGroups';

      $errorHint = 'Search';
      $func = 'getSearchedGroups';
    } else {
      $func = 'optinGroups';
      $errorHint = '';
    }
    try {
      $groupoptins = $this->GrouperGroup->$func(...$arguments);
    } catch (Exception $e) {
      CakeLog::write('error', __METHOD__ . "::{$errorHint}: " . var_export($e->getMessage(), true));
      $this->restResponse(HttpStatusCodesEnum::HTTP_INTERNAL_SERVER_ERROR, ErrorsEnum::Exception);
      $this->set('groupoptins', []);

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
        $status = $this->GrouperGroup->createGroupWithTemplate($this->getActAsIdentifier(),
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
   * No true Index page, so sent to default page of My Membership
   *
   * @return CakeResponse Redirect to MyMembership page
   */
  public function index(): void
  {}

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
  public function isAuthorized(): array|bool
  {
    $roles = $this->Role->calculateCMRoles();
    $this->set('roles', $roles);
    $pids = $this->parsePersonID($this->request->data);

    $cfg = $this->CoGrouperLiteWidget->getConfig();
    // Find the identifier
    $copersonid = !empty($roles['copersonid']) ? $roles['copersonid'] : $pids['copersonid'];

    $identifier = $this->GrouperGroup->getIdentifierFromPersonId($copersonid,
                                                                 $cfg['CoGrouperLiteWidget']['identifier_type']);
    if(empty($identifier)) {
      // Redirect to the dashboard
      $this->Flash->set(
          _txt('er.grouperlite.ident.notfound', array($cfg['CoGrouperLiteWidget']['identifier_type'])),
          array('key' => 'error')
      );
      $this->performRedirect();
    }
    $this->setUserId($identifier);

    // Find if the user belongs to Group
    $eligibleGroup = $cfg['CoGrouperLiteWidget']['act_as_grp_name'];
    $isActAsEligibilityGroupmember = false;
    $isActAsEnabled = !empty($eligibleGroup) && ($this->getUserId(self: true) !== $this->getUserId());

    if(!empty($eligibleGroup)) {
      $isActAsEligibilityGroupmember = $this->GrouperGroup->isGroupMember($this->getUserId(self: true),
                                                                          $eligibleGroup, $cfg);
    }

    // Determine what operations this user can perform
    // Construct the permission set for this user, which will also be passed to the view.

    // XXX In ActAs mode not edit actions are allowed
    $p = [];

    $p['index'] = ($roles['cmadmin'] || $roles['coadmin'] || $roles['comember']);
    $p['groupowner'] = ($roles['cmadmin'] || $roles['coadmin'] || $roles['comember']);
    $p['groupownerapi'] = ($roles['cmadmin'] || $roles['coadmin'] || $roles['comember']);
    $p['groupoptin'] = ($roles['cmadmin'] || $roles['coadmin'] || $roles['comember']);
    $p['groupoptinapi'] = ($roles['cmadmin'] || $roles['coadmin'] || $roles['comember']);
    $p['groupmember'] = ($roles['cmadmin'] || $roles['coadmin'] || $roles['comember']);
    $p['groupmemberapi'] = ($roles['cmadmin'] || $roles['coadmin'] || $roles['comember']);
    $p['getBaseConfig'] = ($roles['cmadmin'] || $roles['coadmin'] || $roles['comember']);
    $p['groupSubscribers'] = ($roles['cmadmin'] || $roles['coadmin'] || $roles['comember']);
    $p['addSubscriber'] = ($roles['cmadmin'] || $roles['coadmin'] || $roles['comember']) && !$isActAsEnabled;
    $p['findSubscriber'] = ($roles['cmadmin'] || $roles['coadmin'] || $roles['comember']);
    $p['usermanager'] = ($roles['cmadmin'] || $roles['coadmin'] || $roles['comember']);
    $p['usermanagerapi'] = ($roles['cmadmin'] || $roles['coadmin'] || $roles['comember']);
    $p['removeSubscriber'] = ($roles['cmadmin'] || $roles['coadmin'] || $roles['comember']) && !$isActAsEnabled;

    $p['groupCreate'] = ($roles['cmadmin'] || $roles['coadmin'] || $roles['comember']) && !$isActAsEnabled;
    $p['joinGroup'] = ($roles['cmadmin'] || $roles['coadmin'] || $roles['comember']) && !$isActAsEnabled;
    $p['leaveGroup'] = ($roles['cmadmin'] || $roles['coadmin'] || $roles['comember']) && !$isActAsEnabled;
    $p['groupcreatetemplate'] = ($roles['cmadmin'] || $roles['coadmin'] || $roles['comember']) && !$isActAsEnabled;
    $p['actAsAction'] = $isActAsEligibilityGroupmember;

    $this->set('permissions', $p);

    return ($p[$this->action]);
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
      if(!$this->GrouperGroup->addGroupMember($this->getActAsIdentifier(),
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
      if(!$this->GrouperGroup->removeGroupMember($this->getActAsIdentifier(),
                                                 $groupName,
                                                 $this->getUserId(),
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
   * Perform a redirect back to the controller's default view.
   * - postcondition: Redirect generated
   *
   * @since  COmanage Registry v4.4.0
   */

  public function performRedirect() {
    // Redirect back to the default index sort

    $this->redirect(array(
                      'controller' => 'co_dashboards',
                      'plugin' => null,
                      'action' => 'dashboard',
                      'co' => $this->cur_co['Co']['id']
                    ));
  }

  /**
   * Remove a member from a group
   *
   * @throws JsonException
   */
  public function removeSubscriber(): void
  {
    $this->layout     = null;
    $this->autoRender = false;

    $groupName = urldecode($this->request->query['group']);
    $remUserId = urldecode($this->request->query['userId']);

    //Need to see if coming from AdHoc or from a WG (Working Group)
    $groupNameFormatted = (strpos($groupName, ':') === false) ? 'ref:incommon-collab:' . $groupName . ':users'
                                                                     : $groupName;

    try {
      if(!$this->GrouperGroup->removeGroupMember($this->getActAsIdentifier(),
                                                 $groupNameFormatted,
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
   *
   * @param   integer       $status       HTTP result code
   * @param   array         $body         HTTP result comment
   * @param   string        $contentType  HTTP Response content Type
   * @param                 $statusTxt    $contentType    Status text
   *
   * @throws JsonException
   * @since  COmanage Registry v4.4.0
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

  /**
   * @param   null|string  $actAsIdentifier
   */
  public function setActAsIdentifier(?string $actAsIdentifier): void
  {
    $this->actAsIdentifier = $actAsIdentifier;
  }

  /**
   * @param   null|string  $userId
   */
  private function setUserId(?string $userId): void
  {
    $this->userId = $userId;
  }

  /**
   * UserManager vue route for rendering
   *
   * @return void
   */
  public function userManager(): void
  {
    $this->render('index');
  }

  /**
   * Display all Groups for the user i manage
   */
  public function userManagerApi(): void
  {
    //Set initial setting
    $cfg = $this->CoGrouperLiteWidget->getConfig();

    if (!isset($this->request->query['memberid'])) {
      $this->restResponse(HttpStatusCodesEnum::HTTP_BAD_REQUEST, ErrorsEnum::Exception);
    }

    $memberId = urldecode($this->request->query['memberid']);

    try {
      $groupsimanage = $this->GrouperGroup->getManagedUsers($this->getActAsIdentifier(),
                                                            $memberId,
                                                            $cfg);
    } catch (Exception $e) {
      CakeLog::write('error', __METHOD__ . '::get Managed Users: ' . var_export($e->getMessage(), true));
      $this->restResponse(HttpStatusCodesEnum::HTTP_INTERNAL_SERVER_ERROR, ErrorsEnum::Exception);

      $this->set('groupsimanage', []);
      return;
    }

    $this->set(compact('groupsimanage'));
    $this->set('_serialize', 'groupsimanage');

  }

  /**
   * Override the default check performed in AppController
   *
   * @since  COmanage Registry v4.3.0
   * @return Boolean True if check is successful
   */

  public function verifyRequestedId(): bool
  {
    return true;
  }
}