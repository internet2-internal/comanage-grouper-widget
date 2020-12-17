<?php

App::uses("CoDashboardWidgetBackend", "Model");

class CoGrouperLite extends CoDashboardWidgetBackend {
  // Define class name for cake
  public $name = "CoGrouperLite";

  // Association rules from this model to other models
  public $belongsTo = array(
    "CoDashboardWidget"
  );

}