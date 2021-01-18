<?php

App::uses('Validator', 'Vendor/cakephp/Validation');


class GrouperGroupsController extends GrouperLiteAppController
{
  public $helpers = array('Html', 'Form', 'Flash');
  public $components = array('Flash');

  public $name = 'GrouperGroups';

  public function index() {
    return $this->redirect(
        array('controller' => 'GrouperGroups', 'action' => 'groupoptin')
    );
  }


  public function groupUser()
  {
    $this->set('title', _txt('pl.grouperlite.title.root'));

    $this->set('groupergroupsmember', $this->GrouperGroup->optinGroups($this->userId));
  }

  public function groupInfo()
  {
    $name = urldecode($this->request->query['groupname']);
    $details = $this->GrouperGroup->groupDescriptions($name);

    $this->set('groupname', $name);
    $this->set('title', _txt('pl.grouperlite.title.groupinfo'));
    $this->set('groupergroupsdetail', $details[0]);
  }

  public function groupOwner()
  {
    $this->set('title', _txt('pl.grouperlite.title.groupowner'));
    if (isset($this->request->data['search'])){
      $searchCriteria = urldecode($this->request->data['search']);
      $this->set('groupergroupsowner', $this->GrouperGroup->getSearchedGroups($this->userId, $searchCriteria, 'groupOwner'));
      $this->set('searchcriteria', $searchCriteria);
    } else {
      $this->set('groupergroupsowner', $this->GrouperGroup->ownerGroups($this->userId));
    }

  }

  public function groupMember()
  {
    $this->set('title', _txt('pl.grouperlite.title.groupmember'));
    if (isset($this->request->data['search'])){
      $searchCriteria = urldecode($this->request->data['search']);
      $this->set('groupergroupsowner', $this->GrouperGroup->getSearchedGroups($this->userId, $searchCriteria, 'groupMember'));
      $this->set('searchcriteria', $searchCriteria);
    } else {
      $this->set('groupergroupsmember', $this->GrouperGroup->filteredMemberOfGroups($this->userId));
    }

  }

  public function groupOptin()
  {
    $this->set('title', _txt('pl.grouperlite.title.groupoptin'));

    if (isset($this->request->data['search'])){
      $searchCriteria = urldecode($this->request->data['search']);
      $this->set('groupergroupoptin', $this->GrouperGroup->getSearchedGroups($this->userId, $searchCriteria, 'groupOptin'));
      $this->set('searchcriteria', $searchCriteria);
    } else {
      $this->set('groupergroupoptin', $this->GrouperGroup->optinGroups($this->userId));
    }
  }

  public function emailListsOptin()
  {
    $this->set('title', _txt('pl.grouperlite.title.emaillists'));
    // mock data
    $this->set('group', array(
        'member' => true,
        'name' => 'Email List 1',
        'description' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit.',
        'enabled' => 'T'
    ));
  }

  public function emailListsManaged()
  {
    $this->set('title', _txt('pl.grouperlite.title.emaillistsmanaged'));
    // mock data
    $this->set('group', array(
        'member' => true,
        'name' => 'Email List 1',
        'description' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit.',
        'enabled' => 'T'
    ));
  }

  public function emailListInfo()
  {
    $this->set('title', _txt('pl.grouperlite.title.emaillistsinfo'));
    // mock data
    $this->set('groupergroupsdetail', array(
        'member' => true,
        'uuid' => 'abc123xyz789',
        'displayExtension' => 'email-list-1',
        'extension' => 'email-list-1',
        'displayName' => 'Email List 1',
        'typeOfGroup' => 'list',
        'name' => 'Email List 1',
        'description' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit.',
        'enabled' => 'T',
        'attributes' => array()
    ));
  }

  public function groupCreateForm() {
    $this->set('title', _txt('pl.grouperlite.title.groupcreate'));
  }

  public function groupCreate()
  {
    $name = urldecode($this->request->data['name']);
    $set = urldecode($this->request->data['set']);
    $descr = urldecode($this->request->data['description']);
    // Debugger::dump($this->request->data);
    $this->set('groupergroupadded', $this->GrouperGroup->createGroup($this->userId, $name, $set, $descr));
  }

  public function joinGroup()
  {
    if ($this->request->is('post')) {
      $name = $this->request->data['GroupName'];
      if($this->GrouperGroup->joinGroup($this->userId, $name)) {
        $this->Flash->success(_txt('You have been added to the group!'));
      } else {
        $this->Flash->error(_txt('You are unable to join the group!'));
      }
      return $this->redirect(array('action' => 'groupoptin'));
    }
    $this->Flash->error(_txt('An error occurred in joining the group, please try again later.'));

  }

  public function leaveGroup()
  {
    if ($this->request->is('post')) {
      $name = $this->request->data['GroupName'];
      if($this->GrouperGroup->leaveGroup($this->userId, $name)) {
        $this->Flash->success(_txt('You have been deleted from the group!'));
      } else {
        $this->Flash->error(_txt('You are unable to delete the group!'));
      }
      return $this->redirect(array('action' => 'groupoptin'));
    }
    $this->Flash->error(_txt('An error occurred in leaving the group, please try again later.'));
  }

  /**
   * Authorization for this Controller, called by Auth component
   * - precondition: Session.Auth holds data used for authz decisions
   * - postcondition: $permissions set with calculated permissions
   *
   * @since  COmanage Registry v3.2.0
   * @return Array Permissions
   */
  function isAuthorized() {
    //TODO - I am not sure how much of COmanage roles will be needed, but will need to tweak this to meet our needs.
    //TODO - Use Grouper user controller to pull in user information.
    $roles = $this->Role->calculateCMRoles();

    //TODO - this is about all we need right now.
    if($this->Session->check('Auth.User.username')) {
      $this->userId = $this->Session->read('Auth.User.username');
    }

    // Construct the permission set for this user, which will also be passed to the view.
    $p = array();

    // Determine what operations this user can perform

    // Delete an existing CO Provisioning Target?
    $p['delete'] = ($roles['cmadmin'] || $roles['coadmin']);

    // Edit an existing CO Provisioning Target?
    $p['edit'] = ($roles['cmadmin'] || $roles['coadmin']);

    // View all existing CO Provisioning Targets?
    $p['index'] = ($roles['cmadmin'] || $roles['coadmin']);

    // View an existing CO Provisioning Target?
    $p['view'] = ($roles['cmadmin'] || $roles['coadmin']);

    $this->set('permissions', $p);
    //return($p[$this->action]);
    return true;
  }

}
