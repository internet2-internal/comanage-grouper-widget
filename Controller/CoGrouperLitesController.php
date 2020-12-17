<?php

App::uses("SDWController", "Controller");

class CoGrouperLitesController extends SDWController {

  // Class name, used by Cake
  public $name = "CoGrouperLites";

  public function display($id)
  {
    echo 'hi there';
  }

  /**
   * Authorization for this Controller, called by Auth component
   * - precondition: Session.Auth holds data used for authz decisions
   * - postcondition: $permissions set with calculated permissions
   *
   * @since  COmanage Registry v3.2.0
   * @return Array Permissions
   */

  function isAuthorized()
  {
    return (true);
  }
}