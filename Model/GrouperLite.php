<?php


class GrouperLite extends AppModel {
  // Define class name for cake
  public $name = "GrouperLite";

  // Required by COmanage Plugins
  public $cmPluginType = "dashboardwidget";

  public function cmPluginMenus() {
    return array(
      "cogroups" => array(
        'Grouper groups' => array(
          'controller' => "groupergroups",
          'action'     => "groupoptin"
        )
      )
    );
  }


}