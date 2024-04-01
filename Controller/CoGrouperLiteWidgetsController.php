<?php

App::uses("SDWController", "Controller");

class CoGrouperLiteWidgetsController extends SDWController {

  public $helpers = array('Html', 'Form', 'Flash');
  public $components = array('Flash');

  // Class name, used by Cake
  public $name = "CoGrouperLiteWidgets";

  public $uses = array(
    'GrouperLiteWidget.CoGrouperLiteWidget',
    'Identifier',
    'Co',
  );

  /**
   * Callback after controller methods are invoked but before views are rendered.
   *
   * @since  COmanage Registry v3.2.0
   */

  function beforeRender() {
    parent::beforeRender();

    $this->set('title_for_layout', _txt('pl.grouperlite.config.edit.title'));

    // Gather the available identifier address types for the config form
    $this->set('vv_available_types', $this->Identifier->types($this->cur_co['Co']['id'], 'type'));
    // Pass the config
    $cfg = $this->CoGrouperLiteWidget->getConfig();
    $this->set('vv_config', $cfg);
  }


  /**
   * Render the widget according to the requested user and current configuration.
   *
   * @since  COmanage Registry v4.4.0
   * @param  Integer $id CO Grouper Lite Widget ID
   */
  public function display($id) {
    $cfg = $this->CoGrouperLiteWidget->getConfig();

    $this->set('pl_grouperlite_index_url', Router::url([
      'plugin' => 'grouper_lite',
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

    // Pass the Dashboard Widget configuration
    $args = array();
    $args['conditions']['CoGrouperLiteWidget.id'] = $id;
    $args['contain']['CoDashboardWidget'][] = 'CoDashboard';

    $codw = $this->CoGrouperLiteWidget->find('first', $args);
    $this->set('vv_codw', $codw);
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