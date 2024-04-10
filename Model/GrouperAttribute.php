<?php
/**
 * COmanage Registry Grouper Lite Widget Attribute Model
 *
 * Portions licensed to the University Corporation for Advanced Internet
 * Development, Inc. ("UCAID") under one or more contributor license agreements.
 * See the NOTICE file distributed with this work for additional information
 * regarding copyright ownership.
 *
 * UCAID licenses this file to you under the Apache License, Version 2.0
 * (the "License"); you may not use this file except in compliance with the
 * License. You may obtain a copy of the License at:
 *
 * http://www.apache.org/licenses/LICENSE-2.0
 *
 * Unless required by applicable law or agreed to in writing, software
 * distributed under the License is distributed on an "AS IS" BASIS,
 * WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
 * See the License for the specific language governing permissions and
 * limitations under the License.
 *
 * @link          http://www.internet2.edu/comanage COmanage Project
 * @package       registry-plugin
 * @since         COmanage Registry v3.2.0
 * @license       Apache License, Version 2.0 (http://www.apache.org/licenses/LICENSE-2.0)
 */

App::uses('GrouperApiAccess', 'GrouperLiteWidget.Lib/');

/**
 * Class GrouperAttribute
 *
 * Model class to get attributes from Grouper
 */
class GrouperAttribute extends GrouperLiteWidgetAppModel
{

  /** @var string $name used by CakePHP for locating model */
  public $name = "GrouperAttribute";

  /** @var GrouperApiAccess $grouperAPI */
  public $grouperAPI;

  /**
   * Used to instantiate API class
   */
  private function initApi(array $cfg) {
    if ($this->grouperAPI == null) {
      $this->grouperAPI = new GrouperApiAccess($cfg);
    }
  }

  /**
   * Pull attributes for a Group in Grouper
   *
   * @param string $groupName Name of Group
   * @return array Attributes in Grouper for this Group
   * @throws GrouperLiteWidgetException
   */
  public function getGroupAttributes(string $groupName) {
    $this->initApi($cfg);

    try {
      $args = array();
      $args['groupName'] = $groupName;

      return $this->grouperAPI->getGroupAttributes($args);

    } catch (Exception $e) {
      CakeLog::write('error', 'GrouperLite Attribute Model - getGroupAttributes: An error occurred');
      throw $e;
    }
  }

}
