<?php

App::uses("CoDashboardWidgetBackend", "Model");

class CoGrouperLite extends CoDashboardWidgetBackend {
  // Define class name for cake
  public $name = "CoGrouperLite";

  // Association rules from this model to other models
  public $belongsTo = array(
    "CoDashboardWidget"
  );

  // Add behaviors
  public $actsAs = array('Containable');

  public $hasMany = array(
  );

  public $duplicatableModels = array(
    "CoGrouperLite" => array(
      "parent" => "CoDashboardWidget",
      "fk"     => "co_dashboard_widget_id"
    )
  );

  // Validation rules for table elements
  public $validate = array(
    'co_dashboard_widget_id' => array(
      'rule' => 'numeric',
      'required' => true,
      'allowEmpty' => false
    )/*,
    'connUrl' => array(
      'rule' => 'alphaNumeric',
      'required' => true,
      'allowEmpty' => false
    ),
    'connVer' => array(
      'rule' => 'alphaNumeric',
      'required' => true,
      'allowEmpty' => false
    ),
    'connUser' => array(
      'rule' => 'alphaNumeric',
      'required' => true,
      'allowEmpty' => false
    ),
    'connPass' => array(
      'rule' => 'alphaNumeric',
      'required' => true,
      'allowEmpty' => false
    ),*/
  );

}