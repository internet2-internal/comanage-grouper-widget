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

echo $this->element('GrouperLite.base-styles');

?>

<div class="container-fluid p-0 grouper">
    <div class="row no-gutters">
        <div class="col-xl-6 col-lg-8 col-xs-12">
            <div class="border rounded container ml-0 mr-auto">
                <div class="row no-gutters py-2">
                    <div class="col-xs-12 col-md-6">
                        <div class="p-4 h-100 d-flex flex-md-column justify-content-center flex-row align-items-center">
                            <?php print $this->Html->image('GrouperLite.grouper-logo.png', array('class' => 'logo-fluid')); ?>
                        </div>
                    </div>
                    <div class="col-xs-12 col-md-6">
                        <h3 class="text-center mb-2 mt-2 h6"><em class="material-icons text-grouper" aria-hidden="true">group</em>&nbsp; <?php echo _txt('pl.grouperlite.dashboard.heading.groups'); ?></h3>
                        <div class="px-4 d-flex flex-column justify-content-center align-items-center">
                            <a class="btn btn-primary btn-block text-nowrap" href="<?php print $this->Html->url(
                                                                                        array(
                                                                                            'plugin' => "grouper_lite",
                                                                                            'controller' => 'grouper_groups',
                                                                                            'action' => 'groupmember',
                                                                                            'co' => $coid,
                                                                                            'glid' => $glid
                                                                                        )
                                                                                    ); ?>">
                                <?php echo _txt('pl.grouperlite.nav.memberships'); ?>

                            </a>
                            <a class="btn btn-primary mt-1 btn-block text-nowrap" href="<?php print $this->Html->url(
                                                                                            array(
                                                                                                'plugin' => "grouper_lite",
                                                                                                'controller' => 'grouper_groups',
                                                                                                'action' => 'groupoptin',
                                                                                                'co' => $coid,
                                                                                                'glid' => $glid
                                                                                            )
                                                                                        ); ?>">
                                <?php echo _txt('pl.grouperlite.nav.groups-can-join'); ?>
                            </a>
                            <a class="btn btn-primary mt-1 btn-block text-nowrap" href="<?php print $this->Html->url(
                                                                                            array(
                                                                                                'plugin' => "grouper_lite",
                                                                                                'controller' => 'grouper_groups',
                                                                                                'action' => 'groupowner',
                                                                                                'co' => $coid,
                                                                                                'glid' => $glid
                                                                                            )
                                                                                        ); ?>">
                                <?php echo _txt('pl.grouperlite.nav.groups-presided'); ?>

                            </a>
                        </div>
                    </div>
                    <?php /*
                    <div class="col-xs-12 col-md-6 col-lg-4 border-left">
                        <h3 class="text-center mb-2 mt-2 h6"><i class="fa fa-envelope"></i>&nbsp; <?php echo _txt('pl.grouperlite.dashboard.heading.email-lists'); ?></h3>
                        <div class="px-4 d-flex flex-column justify-content-center align-items-center">
                            <a class="btn btn-secondary btn-block text-nowrap" href="<?php print $this->Html->url(
                                                                                            array(
                                                                                                'plugin' => "grouper_lite",
                                                                                                'controller' => 'grouper_groups',
                                                                                                'action' => 'emaillistsmember',
                                                                                                'co' => $coid,
                                                                                                'glid' => $glid
                                                                                            )
                                                                                        ); ?>">
                                <?php echo _txt('pl.grouperlite.nav.emaillists-member'); ?>

                            </a>
                            <a class="btn btn-secondary mt-1 btn-block text-nowrap" href="<?php print $this->Html->url(
                                                                                                array(
                                                                                                    'plugin' => "grouper_lite",
                                                                                                    'controller' => 'grouper_groups',
                                                                                                    'action' => 'emaillistsoptin',
                                                                                                    'co' => $coid,
                                                                                                    'glid' => $glid
                                                                                                )
                                                                                            ); ?>">
                                <?php echo _txt('pl.grouperlite.nav.emaillists-join'); ?>
                            </a>
                            <a class="btn btn-secondary mt-1 btn-block text-nowrap" href="<?php print $this->Html->url(
                                                                                                array(
                                                                                                    'plugin' => "grouper_lite",
                                                                                                    'controller' => 'grouper_groups',
                                                                                                    'action' => 'emaillistsmanage',
                                                                                                    'co' => $coid,
                                                                                                    'glid' => $glid
                                                                                                )
                                                                                            ); ?>">
                                <?php echo _txt('pl.grouperlite.nav.emaillists-manage'); ?>

                            </a>
                        </div>
                    </div> */ ?>
                </div>
            </div>
        </div>
    </div>
</div>