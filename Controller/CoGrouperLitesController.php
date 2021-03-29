<?php

App::uses("SDWController", "Controller");

class CoGrouperLitesController extends SDWController {

  public $helpers = array('Html', 'Form', 'Flash');
  public $components = array('Flash');

  // Class name, used by Cake
  public $name = "CoGrouperLites";

  public $uses = array(
    "GrouperLite.CoGrouperLite"
  );

  /**
   * Callback after controller methods are invoked but before views are rendered.
   *
   * @since  COmanage Registry v3.2.0
   */

  function beforeRender() {
    $this->set('title_for_layout', _txt('pl.grouperlite.config.edit.title'));

    parent::beforeRender();
  }

  public function display($id) {
    $cfg = $this->CoGrouperLite->getConfig();

    $this->set('pl_grouperlite_index_url', Router::url([
      'plugin' => "grouper_lite",
      'controller' => 'grouper_groups',
      'action' => 'index',
      'co' => $this->cur_co['Co']['id'],
      'glid' => $id
    ]));
    $this->set('title_for_layout', _txt('pl.grouperlite.config.display.title'));

    $this->set('coid', $this->cur_co['Co']['id']);
    $this->set('glid', $id);

    // Pass the config so we know which div to overwrite
    $this->set('vv_config', $cfg);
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
    $roles = $this->Role->calculateCMRoles();

    // Determine what operations this user can perform

    // Construct the permission set for this user, which will also be passed to the view.
    // Ask the parent to calculate the display permission, based on the configuration.
    // Note that the display permission is set at the Dashboard, not Dashboard Widget level.
    $p = $this->calculateParentPermissions($roles);

    $p['add'] = ($roles['cmadmin'] || $roles['coadmin']);

    // Delete an existing Grouper Widget
    $p['delete'] = ($roles['cmadmin'] || $roles['coadmin']);

    // Edit an existing Grouper Widget
    $p['edit'] = ($roles['cmadmin'] || $roles['coadmin']);

    // View an existing Grouper Widget
    //Not sure the difference between view and index, so will open both to comembers.
    $p['view'] = ($roles['cmadmin'] || $roles['coadmin'] || $roles['comember']);
    $p['index'] = ($roles['cmadmin'] || $roles['coadmin'] || $roles['comember']);

    $this->set('permissions', $p);
    return ($p[$this->action]);
  }
}