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
        <div class="col-12 col-lg-8 col-xl-6">
            <div class="border rounded">
                <div class="row no-gutters">
                    <div class="col-xs-5 col-md-5">
                        <div class="p-4 h-100 d-flex flex-md-column justify-content-center flex-row align-items-center">
                            <?php print $this->Html->image('GrouperLite.grouper-logo.png', array('class' => 'logo-fluid')); ?>
                        </div>
                    </div>
                    <div class="col-xs-7 col-md-7">
                        <div class="p-4 h-100 d-flex flex-column justify-content-center">
                            <a class="btn btn-primary" href="<?php print $this->Html->url(
                                                                    array(
                                                                        'plugin' => "grouper_lite",
                                                                        'controller' => 'GrouperGroups',
                                                                        'action' => 'groupoptin',
                                                                        'co' => $coid,
                                                                        'glid' => $glid
                                                                    )
                                                                ); ?>">
                                <?php echo _txt('pl.grouperlite.nav.groups-can-join'); ?>
                            </a>
                            <a class="btn btn-primary mt-1" href="<?php print $this->Html->url(
                                                                        array(
                                                                            'plugin' => "grouper_lite",
                                                                            'controller' => 'GrouperGroups',
                                                                            'action' => 'groupmember',
                                                                            'co' => $coid,
                                                                            'glid' => $glid
                                                                        )
                                                                    ); ?>">
                                <?php echo _txt('pl.grouperlite.nav.memberships'); ?>

                            </a>
                            <a class="btn btn-primary mt-1" href="<?php print $this->Html->url(
                                                                        array(
                                                                            'plugin' => "grouper_lite",
                                                                            'controller' => 'GrouperGroups',
                                                                            'action' => 'groupowner',
                                                                            'co' => $coid,
                                                                            'glid' => $glid
                                                                        )
                                                                    ); ?>">
                                <?php echo _txt('pl.grouperlite.nav.groups-presided'); ?>

                            </a>
                            <!--<a class="list-group-item list-group-item-action d-flex justify-content-between align-items-center" href="#" tabindex="-1" aria-disabled="true">
                    <?php //echo _txt('pl.grouperlite.nav.email-lists'); 
                    ?>
                </a>
                <a class="list-group-item list-group-item-action d-flex justify-content-between align-items-center" href="#" tabindex="-1" aria-disabled="true">
                    <?php //echo _txt('pl.grouperlite.nav.email-lists-managed'); 
                    ?>
                </a>
                -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>