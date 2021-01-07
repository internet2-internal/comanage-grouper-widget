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

  public function display($id)
  {
    //$cfg = $this->CoGrouperLite->getConfig();

    $this->set('title', "Grouper Configuration Settings");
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
  /*
  function isAuthorized() {
    $roles = $this->Role->calculateCMRoles();

    // Determine what operations this user can perform

    // Construct the permission set for this user, which will also be passed to the view.
    // Ask the parent to calculate the display permission, based on the configuration.
    // Note that the display permission is set at the Dashboard, not Dashboard Widget level.
    $p = $this->calculateParentPermissions($roles);

    // Delete an existing CO Services Widget?
    $p['delete'] = ($roles['cmadmin'] || $roles['coadmin']);

    // Edit an existing CO Services Widget?
    $p['edit'] = ($roles['cmadmin'] || $roles['coadmin']);

    // View an existing CO Services Widget?
    $p['view'] = ($roles['cmadmin'] || $roles['coadmin']);

    $this->set('permissions', $p);
    return($p[$this->action]);
  }*/

  function isAuthorized()
  {
    return (true);
  }
}