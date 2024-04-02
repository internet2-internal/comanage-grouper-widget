<?php
/**
 * COmanage Registry Grouper Lite GrouperLiteActAsPerson Model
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
 * @since         COmanage Registry v4.4.0
 * @license       Apache License, Version 2.0 (http://www.apache.org/licenses/LICENSE-2.0)
 */

class GrouperLiteActAsPerson extends AppModel
{
  public $name = 'GrouperLiteActAsPerson';

  public $cmPluginHasMany = [
    "CoGrouperLiteWidget" => ["GrouperLiteActAsPerson"],
    'CoPerson' => [
      'GrouperLiteActAsPerson' => [
        'className'  => 'GrouperLiteActAsPerson',
        'foreignKey' => 'actor_co_person_id'
      ]
    ],
    'CoPerson' => [
      'GrouperLiteActAsPerson' => [
        'className'  => 'GrouperLiteActAsPerson',
        'foreignKey' => 'act_as_co_person_id'
      ]
    ]
  ];

  // Association rules from this model to other models
  public $belongsTo = [
    'GrouperLiteWidget',
    'ActAsCoPerson' => [
      'className' => 'CoPerson',
      'foreignKey' => 'act_as_co_person_id'
    ],
    'ActorCoPerson' => [
      'className' => 'CoPerson',
      'foreignKey' => 'actor_co_person_id'
    ],
    'CoGrouperLiteWidget'
  ];

  // Validation rules for table elements
  public $validate = [
    'co_grouper_lite_widget_id' => [
      'rule' => 'numeric',
      'required' => true,
      'allowEmpty' => false
    ],
    'act_as_co_person_id' => [
      'rule' => 'numeric',
      'required' => true,
      'allowEmpty' => false
    ],
    'actor_co_person_id' => [
      'rule' => 'numeric',
      'required' => true,
      'allowEmpty' => false
    ],
  ];

}