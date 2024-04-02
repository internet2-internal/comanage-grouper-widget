<?php

App::uses('Validator', 'Vendor/cakephp/Validation');
App::uses('CoGrouperLite', 'GrouperLiteWidget.Model/');
App::uses('ActAsPerson', 'GrouperLiteWidget.Model/');
App::uses('GrouperGroup', 'GrouperLiteWidget.Model/');


App::uses('Identifier', 'Model');

class ActAsPeopleController extends GrouperLiteWidgetAppController
{
  public $helpers = ['Html', 'Form', 'Flash'];

  // Dynamic properties are deprecated, so we will define the property here
  private $userId;

  public $requires_person = true;

  public $uses = [
    'GrouperLiteWidget.ActAsPerson',
    'GrouperLiteWidget.CoGrouperLiteWidget',
    'GrouperLiteWidget.GrouperGroup',
    'Identifier',
    'CoPerson'
  ];

  public $components = [
    'Flash',
    'RequestHandler',
    'Security' => [
      'validatePost' => false,
      'csrfUseOnce' => false
    ]
  ];


  public $name = 'ActAsPeople';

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
      'add',
      'edit',
      'delete'
    ];

    // Get the config
    $args = array();
    $args['conditions']['CoGrouperLiteWidget.id'] = $this->request->params['named']['glid'];
    $args['contain'] = false;
    $cfg = $this->CoGrouperLiteWidget->find('first', $args);
    // Set the config so that everybody can access it
    $this->CoGrouperLiteWidget->setConfig($cfg);
  }

  /**
   * Add an ActAs user
   *
   * @since  COmanage Registry v4.4.0
   */

  public function add(): void
  {
    $this->layout     = null;
    $this->autoRender = false;

    if(!$this->request->is('restful')
       && !$this->request->is('ajax')) {
      throw new RuntimeException('HTTP Method Not Allowed', HttpStatusCodesEnum::HTTP_METHOD_NOT_ALLOWED);
    }

    $data = $this->request->data;

    try {
      $ret = $this->ActAsPerson->saveAll($data);
    }
    catch(Exception $e) {
      $err = filter_var($e->getMessage(),FILTER_SANITIZE_SPECIAL_CHARS);
    }

    if($ret) {
      // Reread the data so we account for any normalizations
      $args = [];
      $args['conditions']['ActAsPerson.id'] = $this->ActAsPerson->id;
      $args['contain'] = false;
      $data = $this->ActAsPerson->find('first', $args);
      $this->Api->restResultHeader(201, "Added");
      $this->set('ActAsPerson', $this->ActAsPerson->id);
      $this->response->body(json_encode($data['ActAsPerson'], JSON_THROW_ON_ERROR));
    } else {
      $fs = $this->ActAsPerson->invalidFields();

      if(!empty($fs)) {
        $this->Api->restResultHeader(400, 'Invalid Fields');
        $this->set('invalid_fields', $fs);
      } elseif ($e
        && isset(_txt('en.http.status.codes')[$e->getCode()]) )  {
        $this->Api->restResultHeader($e->getCode(), _txt('en.http.status.codes')[$e->getCode()]);
        if(!empty($e->getMessage())) {
          $this->set('vv_error', $e->getMessage());
        }
      } else {
        $this->Api->restResultHeader(500, "Other Error");
      }
    }

    $this->response->send();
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
   * @since  COmanage Registry v4.4.0
   */
  public function isAuthorized(): array|bool
  {
    $roles = $this->Role->calculateCMRoles();
    $pids = $this->parsePersonID($this->request->data);

    $cfg = $this->CoGrouperLiteWidget->getConfig();
    // Find the identifier
    $args = array();
    $args['conditions']['Identifier.type'] = $cfg['CoGrouperLiteWidget']['identifier_type'];
    $args['conditions']['Identifier.status'] = SuspendableStatusEnum::Active;
    $args['conditions']['Identifier.co_person_id'] = !empty($roles['copersonid']) ? $roles['copersonid'] : $pids['copersonid'];
    $args['contain'] = false;

    $identifiers = $this->Identifier->find('first', $args);
    if(!empty($identifiers)
      && is_array($identifiers)
      && isset($identifiers['Identifier']['identifier'])
    ) {
      $this->setUserId($identifiers['Identifier']['identifier']);
    }

    // Find if the user belongs to Group
    $eligibleGroup = $cfg['CoGrouperLiteWidget']['act_as_grp_name'];
    $isActAsEligibilityGroupmember = false;

    if(!empty($eligibleGroup)) {
      $isActAsEligibilityGroupmember = $this->GrouperGroup
                                            ->isGroupMember($this->getUserId(), $eligibleGroup, $cfg);
    }

    // Determine what operations this user can perform
    // Construct the permission set for this user, which will also be passed to the view.
    $p = [];

    $p['add'] = $isActAsEligibilityGroupmember;
    $p['delete'] = $isActAsEligibilityGroupmember;
    $p['edit'] = $isActAsEligibilityGroupmember;
    $p['index'] = $isActAsEligibilityGroupmember;
    $p['view'] = $isActAsEligibilityGroupmember;
    $p['patch'] = $isActAsEligibilityGroupmember;

    $this->set('permissions', $p);

    return ($p[$this->action]);
  }

  /**
   * @return null
   */
  public function getUserId()
  {
    return $this->userId;
  }


  /**
   * @param   null  $userId
   */
  private function setUserId($userId): void
  {
    $this->userId = $userId;
  }
}