<?php

/**
 * COmanage Registry Services Widget Display View
 *
 * This widget repurposes the Service Portal by directly
 * rendering the service portal URL (as provided by the controller).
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
 * @package       registry
 * @since         COmanage Registry v3.2.0
 * @license       Apache License, Version 2.0 (http://www.apache.org/licenses/LICENSE-2.0)
 */

// Figure out the widget ID so we can overwrite the dashboard's widget div
$divid = $vv_config['CoGrouperLite']['co_dashboard_widget_id'];
?>
<div class="container-fluid p-0">
    <div class="row no-gutters">
        <div class="col-12 col-lg-6 col-xl-3">
            <div class="list-group list-group-flush" style="">
                <a class="list-group-item list-group-item-action d-flex justify-content-between align-items-center" href="<?php print $this->Html->url(
                                                                                                                                array(
                                                                                                                                    'plugin' => "grouper_lite",
                                                                                                                                    'controller' => 'GrouperGroups',
                                                                                                                                    'action' => 'groupoptin',
                                                                                                                                    'co' => $coid,
                                                                                                                                    'glid' => $glid
                                                                                                                                )
                                                                                                                            ); ?>">
                    <?php echo _txt('pl.grouperlite.nav.groups-can-join'); ?>
                    <i class="fa fa-arrow-right" aria-hidden="true"></i>

                </a>
                <a class="list-group-item list-group-item-action d-flex justify-content-between align-items-center" href="<?php print $this->Html->url(
                                                                                                                                array(
                                                                                                                                    'plugin' => "grouper_lite",
                                                                                                                                    'controller' => 'GrouperGroups',
                                                                                                                                    'action' => 'groupowner',
                                                                                                                                    'co' => $coid,
                                                                                                                                    'glid' => $glid
                                                                                                                                )
                                                                                                                            ); ?>">
                    <?php echo _txt('pl.grouperlite.nav.groups-presided'); ?>
                    <i class="fa fa-arrow-right" aria-hidden="true"></i>

                </a>
                <a class="list-group-item list-group-item-action d-flex justify-content-between align-items-center" href="<?php print $this->Html->url(
                                                                                                                                array(
                                                                                                                                    'plugin' => "grouper_lite",
                                                                                                                                    'controller' => 'GrouperGroups',
                                                                                                                                    'action' => 'groupmember',
                                                                                                                                    'co' => $coid,
                                                                                                                                    'glid' => $glid
                                                                                                                                )
                                                                                                                            ); ?>">
                    <?php echo _txt('pl.grouperlite.nav.memberships'); ?>
                    <i class="fa fa-arrow-right" aria-hidden="true"></i>

                </a>
                <a class="list-group-item list-group-item-action d-flex justify-content-between align-items-center" href="#" tabindex="-1" aria-disabled="true">
                    <?php echo _txt('pl.grouperlite.nav.email-lists'); ?>
                </a>
                <a class="list-group-item list-group-item-action d-flex justify-content-between align-items-center" href="#" tabindex="-1" aria-disabled="true">
                    <?php echo _txt('pl.grouperlite.nav.email-lists-managed'); ?>
                </a>
            </div>
        </div>
    </div>
</div>