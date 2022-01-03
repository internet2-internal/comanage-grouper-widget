<!--
/**
 * COmanage Registry CO Grouper Groups Widgets Fields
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
-->
<?php
// Determine if fields are editable
$addable = ($this->action === "add" && $permissions['add']);
$editable = ($this->action === "edit" && $permissions['edit']);

$e = (!$addable && !$editable) ? false : true;

// We shouldn't get here if we don't have at least read permission, but check just in case

if (!$e && !$permissions['view']) {
    return false;
}

// Add breadcrumbs
print $this->element("coCrumb");

$args = array();
$args['plugin'] = null;
$args['controller'] = 'co_dashboards';
$args['action'] = 'index';
$args['co'] = $cur_co['Co']['id'];
$this->Html->addCrumb(_txt('ct.co_dashboards.pl'), $args);

$args = array();
$args['plugin'] = null;
$args['controller'] = 'co_dashboards';
$args['action'] = 'edit';
$args[] = $co_grouper_lites[0]['CoDashboardWidget']['co_dashboard_id'];
$this->Html->addCrumb(_txt('ct.co_dashboards.1'), $args);

$args = array();
$args['plugin'] = null;
$args['controller'] = 'co_dashboard_widgets';
$args['action'] = 'index';
$args['codashboard'] = $co_grouper_lites[0]['CoDashboardWidget']['co_dashboard_id'];
$this->Html->addCrumb(_txt('ct.co_dashboard_widgets.1'), $args);

$crumbTxt = _txt('op.' . $this->action . '-a', array(filter_var($co_grouper_lites[0]['CoDashboardWidget']['description'], FILTER_SANITIZE_SPECIAL_CHARS)));
$this->Html->addCrumb($crumbTxt);

print $this->Form->hidden('co_dashboard_widget_id', array('default' => $vv_dwid)) . "\n";

?>
<ul id="<?php print $this->action; ?>_co_grouper_lite" class="fields form-list form-list-admin">
    <li>
        <div class="field-name">
            <div class="field-title">
                <?php print($e ? $this->Form->label('grouperUrl', _txt('pl.grouperlite.config.grouper-url')) : _txt('pl.grouperlite.config.grouper-url')); ?>
                <span class="required">*</span>
                <br /><sub>
                    <?php print($e ? $this->Form->label('grouperUrl', _txt('pl.grouperlite.config.grouper-url-subscript')) : _txt('pl.grouperlite.config.grouper-url-subscript')); ?>
                </sub>
            </div>
        </div>
        <div class="field-info">
            <?php
            $attrs = array();
            $attrs['value'] = ($co_grouper_lites[0]['CoGrouperLite']['grouperUrl'] ?? '');
            $attrs['empty'] = true;
            $attrs['required'] = true;

            if ($e) {
                print $this->Form->input('grouperUrl', $attrs);

                if ($this->Form->isFieldError('grouperUrl')) {
                    print $this->Form->error('grouperUrl');
                }
            } else {
                if (!empty($co_grouper_lites[0]['CoGrouperLite']['grouperUrl'])) {
                    print filter_var($co_grouper_lites[0]['CoGrouperLite']['grouperUrl'], FILTER_SANITIZE_SPECIAL_CHARS);
                }
            }
            ?>
        </div>
    </li>
    <li>
        <div class="field-name">
            <div class="field-title">
                <?php print($e ? $this->Form->label('connUrl', _txt('pl.grouperlite.config.grouper-ws-url')) : _txt('pl.grouperlite.config.grouper-url')); ?>
                <span class="required">*</span>
            </div>
        </div>
        <div class="field-info">
            <?php
            $attrs = array();
            $attrs['value'] = ($co_grouper_lites[0]['CoGrouperLite']['connUrl'] ?? '');
            $attrs['empty'] = true;
            $attrs['required'] = true;

            if ($e) {
                print $this->Form->input('connUrl', $attrs);

                if ($this->Form->isFieldError('connUrl')) {
                    print $this->Form->error('connUrl');
                }
            } else {
                if (!empty($co_grouper_lites[0]['CoGrouperLite']['connUrl'])) {
                    print filter_var($co_grouper_lites[0]['CoGrouperLite']['connUrl'], FILTER_SANITIZE_SPECIAL_CHARS);
                }
            }
            ?>
        </div>
    </li>
    <li>
        <div class="field-name">
            <div class="field-title">
                <?php print($e ? $this->Form->label('connVer', _txt('pl.grouperlite.config.grouper-ws-version')) : _txt('pl.grouperlite.config.grouper-version')); ?>
                <span class="required">*</span>
            </div>
        </div>
        <div class="field-info">
            <?php
            $attrs = array();
            $attrs['value'] = ($co_grouper_lites[0]['CoGrouperLite']['connVer'] ?? '');
            $attrs['empty'] = true;
            $attrs['required'] = true;

            if ($e) {
                print $this->Form->input('connVer', $attrs);

                if ($this->Form->isFieldError('connVer')) {
                    print $this->Form->error('connVer');
                }
            } else {
                if (!empty($co_grouper_lites[0]['CoGrouperLite']['connVer'])) {
                    print filter_var($co_grouper_lites[0]['CoGrouperLite']['connVer'], FILTER_SANITIZE_SPECIAL_CHARS);
                }
            }
            ?>
        </div>
    </li>
    <li>
        <div class="field-name">
            <div class="field-title">
                <?php print($e ? $this->Form->label('connUser', _txt('pl.grouperlite.config.grouper-ws-un')) : _txt('pl.grouperlite.config.grouper-un')); ?>
                <span class="required">*</span>
            </div>
        </div>
        <div class="field-info">
            <?php
            $attrs = array();
            $attrs['value'] = ($co_grouper_lites[0]['CoGrouperLite']['connUser'] ?? '');
            $attrs['empty'] = true;
            $attrs['required'] = true;

            if ($e) {
                print $this->Form->input('connUser', $attrs);

                if ($this->Form->isFieldError('connUser')) {
                    print $this->Form->error('connUser');
                }
            } else {
                if (!empty($co_grouper_lites[0]['CoGrouperLite']['connUser'])) {
                    print filter_var($co_grouper_lites[0]['CoGrouperLite']['connUser'], FILTER_SANITIZE_SPECIAL_CHARS);
                }
            }
            ?>
        </div>
    </li>
    <li>
        <div class="field-name">
            <div class="field-title">
                <?php print($e ? $this->Form->label('connPass', _txt('pl.grouperlite.config.grouper-ws-pw')) : _txt('pl.grouperlite.config.grouper-pw')); ?>
                <span class="required">*</span>
            </div>
        </div>
        <div class="field-info">
            <?php
            $attrs = array();
            $attrs['value'] = ($co_grouper_lites[0]['CoGrouperLite']['connPass'] ?? '');
            $attrs['empty'] = true;
            $attrs['required'] = true;

            if ($e) {
                print $this->Form->password('connPass', $attrs);

                if ($this->Form->isFieldError('connPass')) {
                    print $this->Form->error('connPass');
                }
            } else {
                if (!empty($co_grouper_lites[0]['CoGrouperLite']['connPass'])) {
                    print filter_var($co_grouper_lites[0]['CoGrouperLite']['connPass'], FILTER_SANITIZE_SPECIAL_CHARS);
                }
            }
            ?>
        </div>
    </li>

    <li>
        <div class="field-name">
            <div class="field-title">
                <?php print($e ? $this->Form->label('adHocHeading', _txt('pl.grouperlite.config.ad-hoc-heading')) : _txt('pl.grouperlite.config.ad-hoc-heading')); ?>
            </div>
        </div>
        <div class="field-info">
            <?php
            $attrs = array();
            $attrs['value'] = ($co_grouper_lites[0]['CoGrouperLite']['adHocHeading'] ?? '');
            $attrs['empty'] = true;
            $attrs['required'] = false;

            if ($e) {
                print $this->Form->input('adHocHeading', $attrs);

                if ($this->Form->isFieldError('adHocHeading')) {
                    print $this->Form->error('adHocHeading');
                }
            } else {
                if (!empty($co_grouper_lites[0]['CoGrouperLite']['adHocHeading'])) {
                    print filter_var($co_grouper_lites[0]['CoGrouperLite']['adHocHeading'], FILTER_SANITIZE_SPECIAL_CHARS);
                }
            }
            ?>
        </div>
    </li>

    <li>
        <div class="field-name">
            <div class="field-title">
                <?php print($e ? $this->Form->label('wgHeading', _txt('pl.grouperlite.config.wg-heading')) : _txt('pl.grouperlite.config.wg-heading')); ?>
            </div>
        </div>
        <div class="field-info">
            <?php
            $attrs = array();
            $attrs['value'] = ($co_grouper_lites[0]['CoGrouperLite']['wgHeading'] ?? '');
            $attrs['empty'] = true;
            $attrs['required'] = false;

            if ($e) {
                print $this->Form->input('wgHeading', $attrs);

                if ($this->Form->isFieldError('wgHeading')) {
                    print $this->Form->error('wgHeading');
                }
            } else {
                if (!empty($co_grouper_lites[0]['CoGrouperLite']['wgHeading'])) {
                    print filter_var($co_grouper_lites[0]['CoGrouperLite']['wgHeading'], FILTER_SANITIZE_SPECIAL_CHARS);
                }
            }
            ?>
        </div>
    </li>

    <li>

        <div class="field-name">
            <div class="field-title">
                <?php print($e ? $this->Form->label('defaultCollapse', _txt('pl.grouperlite.config.default-collapse')) : _txt('pl.grouperlite.config.default-collapse')); ?>
            </div>
        </div>
        <div class="field-info">
            <?php

            if ($e) {
                print $this->Form->radio('defaultCollapse', array(
                    'collapsed' => 'True',
                    'expanded' => 'False'
                ), array(
                    'value' => $co_grouper_lites[0]['CoGrouperLite']['defaultCollapse'],
                    'legend' => false,
                    'separator' => '&nbsp;&nbsp;'
                ));

                if ($this->Form->isFieldError('defaultCollapse')) {
                    print $this->Form->error('defaultCollapse');
                }
            } else {
                if (!empty($co_grouper_lites[0]['CoGrouperLite']['defaultCollapse'])) {
                    print filter_var($co_grouper_lites[0]['CoGrouperLite']['defaultCollapse'], FILTER_SANITIZE_SPECIAL_CHARS);
                }
            }
            ?>
        </div>
    </li>

    <?php if ($e) : ?>
        <li class="fields-submit">
            <div class="field-name">
                <span class="required"><?php print _txt('fd.req'); ?></span>
            </div>
            <div class="field-info">
                <?php print $this->Form->submit($submit_label); ?>
            </div>
        </li>
    <?php endif; ?>
</ul>
<?php print_r($co_grouper_lites); ?>
<div id="grouper-plugin" class="pt-2">
    <div class="d-flex align-items-center">
        <h2><?php echo $params['title']; ?></h2>
    </div>
</div>