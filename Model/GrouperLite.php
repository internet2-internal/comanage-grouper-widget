<?php


class GrouperLite extends AppModel {
  // Define class name for cake
  public $name = "GrouperLite";

  // Required by COmanage Plugins
  public $cmPluginType = "dashboardwidget";

  // Association rules from this model to other models
  public $belongsTo = array(
  );

  public $hasMany = array(
  );

  // Validation rules for table elements
  public $validate = array(
  );

  public function cmPluginMenus() {
    return array(
      /*"cogroups" => array(
        'Grouper groups' => array(
          'controller' => "groupergroups",
          'action'     => "groupoptin"
        )
      )*/
    );
  }


}