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
$args[] = $co_grouper_lite_widgets[0]['CoDashboardWidget']['co_dashboard_id'];
$this->Html->addCrumb(_txt('ct.co_dashboards.1'), $args);

$args = array();
$args['plugin'] = null;
$args['controller'] = 'co_dashboard_widgets';
$args['action'] = 'index';
$args['codashboard'] = $co_grouper_lite_widgets[0]['CoDashboardWidget']['co_dashboard_id'];
$this->Html->addCrumb(_txt('ct.co_dashboard_widgets.1'), $args);

$crumbTxt = _txt('op.' . $this->action . '-a', array(filter_var($co_grouper_lite_widgets[0]['CoDashboardWidget']['description'], FILTER_SANITIZE_SPECIAL_CHARS)));
$this->Html->addCrumb($crumbTxt);

if(isset($vv_dwid)) {
  print $this->Form->hidden('co_dashboard_widget_id', array('default' => $vv_dwid)) . "\n";
}

?>
<ul id="<?php print $this->action; ?>_co_grouper_lite" class="fields form-list form-list-admin">
    <li>
      <div class="field-name">
        <div class="field-title">
          <?php print ($e ? $this->Form->label('identifier_type', _txt('pl.grouperlite.config.identifier')) : _txt('pl.grouperlite.config.identifier')); ?>
          <span class="required">*</span>
        </div>
        <div class="field-desc">
          <?php print _txt('pl.grouperlite.config.identifier.desc'); ?>
        </div>
      </div>
      <div class="field-info">
        <?php
        $attrs['value'] = $vv_config['CoGrouperLiteWidget']['identifier_type'] ?? "";
        $attrs['empty'] = empty($attrs['value']);

        if($e) {
          print $this->Form->select('identifier_type',
                                    $vv_available_types,
                                    $attrs);

          if($this->Form->isFieldError('identifier_type')) {
            print $this->Form->error('identifier_type');
          }
        } elseif (!empty($vv_config['CoGrouperLiteWidget']['identifier_type'])) {
            print filter_var($vv_available_types[ $vv_config['CoGrouperLiteWidget']['identifier_type'] ],FILTER_SANITIZE_SPECIAL_CHARS);
        }
        ?>
      </div>
    </li>
    <li>
        <div class="field-name">
            <div class="field-title">
                <?php print($e ? $this->Form->label('grouper_url', _txt('pl.grouperlite.config.grouper-url')) : _txt('pl.grouperlite.config.grouper-url')); ?>
                <span class="required">*</span>
                <br /><sub>
                    <?php print($e ? $this->Form->label('grouper_url', _txt('pl.grouperlite.config.grouper-url-subscript')) : _txt('pl.grouperlite.config.grouper-url-subscript')); ?>
                </sub>
            </div>
        </div>
        <div class="field-info">
            <?php
            $attrs = array();
            $attrs['value'] = ($vv_config['CoGrouperLiteWidget']['grouper_url'] ?? '');
            $attrs['empty'] = true;
            $attrs['required'] = true;

            if ($e) {
                print $this->Form->input('grouper_url', $attrs);

                if ($this->Form->isFieldError('grouper_url')) {
                    print $this->Form->error('grouper_url');
                }
            } elseif (!empty($vv_config['CoGrouperLiteWidget']['grouper_url'])) {
                print filter_var($vv_config['CoGrouperLiteWidget']['grouper_url'], FILTER_SANITIZE_SPECIAL_CHARS);
            }
            ?>
        </div>
    </li>
    <li>
        <div class="field-name">
            <div class="field-title">
                <?php print($e ? $this->Form->label('conn_url', _txt('pl.grouperlite.config.grouper-ws-url')) : _txt('pl.grouperlite.config.grouper-url')); ?>
                <span class="required">*</span>
            </div>
        </div>
        <div class="field-info">
            <?php
            $attrs = array();
            $attrs['value'] = ($vv_config['CoGrouperLiteWidget']['conn_url'] ?? '');
            $attrs['empty'] = true;
            $attrs['required'] = true;

            if ($e) {
                print $this->Form->input('conn_url', $attrs);

                if ($this->Form->isFieldError('conn_url')) {
                    print $this->Form->error('conn_url');
                }
            } elseif (!empty($vv_config['CoGrouperLiteWidget']['conn_url'])) {
                print filter_var($vv_config['CoGrouperLiteWidget']['conn_url'], FILTER_SANITIZE_SPECIAL_CHARS);
            }
            ?>
        </div>
    </li>
    <li>
        <div class="field-name">
            <div class="field-title">
                <?php print($e ? $this->Form->label('conn_ver', _txt('pl.grouperlite.config.grouper-ws-version')) : _txt('pl.grouperlite.config.grouper-ws-version')); ?>
                <span class="required">*</span>
            </div>
        </div>
        <div class="field-info">
            <?php
            $attrs = array();
            $attrs['value'] = ($vv_config['CoGrouperLiteWidget']['conn_ver'] ?? '');
            $attrs['empty'] = true;
            $attrs['required'] = true;

            if ($e) {
                print $this->Form->input('conn_ver', $attrs);

                if ($this->Form->isFieldError('conn_ver')) {
                    print $this->Form->error('conn_ver');
                }
            } elseif (!empty($vv_config['CoGrouperLiteWidget']['conn_ver'])) {
                print filter_var($vv_config['CoGrouperLiteWidget']['conn_ver'], FILTER_SANITIZE_SPECIAL_CHARS);
            }
            ?>
        </div>
    </li>
    <li>
        <div class="field-name">
            <div class="field-title">
                <?php print($e ? $this->Form->label('conn_user', _txt('pl.grouperlite.config.grouper-ws-un')) : _txt('pl.grouperlite.config.grouper-ws-un')); ?>
                <span class="required">*</span>
            </div>
        </div>
        <div class="field-info">
            <?php
            $attrs = array();
            $attrs['value'] = ($vv_config['CoGrouperLiteWidget']['conn_user'] ?? '');
            $attrs['empty'] = true;
            $attrs['required'] = true;

            if ($e) {
                print $this->Form->input('conn_user', $attrs);

                if ($this->Form->isFieldError('conn_user')) {
                    print $this->Form->error('conn_user');
                }
            } elseif (!empty($vv_config['CoGrouperLiteWidget']['conn_user'])) {
                print filter_var($vv_config['CoGrouperLiteWidget']['conn_user'], FILTER_SANITIZE_SPECIAL_CHARS);
            }
            ?>
        </div>
    </li>
    <li>
        <div class="field-name">
            <div class="field-title">
                <?php print($e ? $this->Form->label('conn_pass', _txt('pl.grouperlite.config.grouper-ws-pw')) : _txt('pl.grouperlite.config.grouper-ws-pw')); ?>
                <span class="required">*</span>
            </div>
        </div>
        <div class="field-info">
            <?php
            $attrs = array();
            $attrs['value'] = ($vv_config['CoGrouperLiteWidget']['conn_pass'] ?? '');
            $attrs['empty'] = true;
            $attrs['required'] = true;

            if ($e) {
                print $this->Form->password('conn_pass', $attrs);

                if ($this->Form->isFieldError('conn_pass')) {
                    print $this->Form->error('conn_pass');
                }
            } elseif (!empty($vv_config['CoGrouperLiteWidget']['conn_pass'])) {
                // XXX We do not print the password
                print '';
            }
            ?>
        </div>
    </li>
    <li>
        <div class="field-name">
            <div class="field-title">
                <?php print($e ? $this->Form->label('adhoc_heading', _txt('pl.grouperlite.config.ad-hoc-heading')) : _txt('pl.grouperlite.config.ad-hoc-heading')); ?>
            </div>
        </div>
        <div class="field-info">
            <?php
            $attrs = array();
            $attrs['value'] = ($vv_config['CoGrouperLiteWidget']['adhoc_heading'] ?? '');
            $attrs['empty'] = true;
            $attrs['required'] = false;

            if ($e) {
                print $this->Form->input('adhoc_heading', $attrs);

                if ($this->Form->isFieldError('adhoc_heading')) {
                    print $this->Form->error('adhoc_heading');
                }
            } elseif (!empty($vv_config['CoGrouperLiteWidget']['adhoc_heading'])) {
                print filter_var($vv_config['CoGrouperLiteWidget']['adhoc_heading'], FILTER_SANITIZE_SPECIAL_CHARS);
            }
            ?>
        </div>
    </li>
    <li>
        <div class="field-name">
            <div class="field-title">
                <?php print($e ? $this->Form->label('wg_heading', _txt('pl.grouperlite.config.wg-heading')) : _txt('pl.grouperlite.config.wg-heading')); ?>
            </div>
        </div>
        <div class="field-info">
            <?php
            $attrs = array();
            $attrs['value'] = ($vv_config['CoGrouperLiteWidget']['wg_heading'] ?? '');
            $attrs['empty'] = true;
            $attrs['required'] = false;

            if ($e) {
                print $this->Form->input('wg_heading', $attrs);

                if ($this->Form->isFieldError('wg_heading')) {
                    print $this->Form->error('wg_heading');
                }
            } elseif (!empty($vv_config['CoGrouperLiteWidget']['wg_heading'])) {
                print filter_var($vv_config['CoGrouperLiteWidget']['wg_heading'], FILTER_SANITIZE_SPECIAL_CHARS);
            }
            ?>
        </div>
    </li>
    <li>
        <div class="field-name">
            <div class="field-title">
              <?= ($e ? $this->Form->label('act_as_grp_name', _txt('pl.grouperlite.config.act-as-grp-name')) : _txt(
                'pl.grouperlite.config.act-as-grp-name'
              )) ?>
            </div>
            <div class="field-desc">
              <?= _txt('pl.grouperlite.config.act-as-grp-name.desc') ?>
            </div>
        </div>
        <div class="field-info">
            <?php
            $attrs = array();
            $attrs['value'] = ($vv_config['CoGrouperLiteWidget']['act_as_grp_name'] ?? '');
            $attrs['empty'] = true;
            $attrs['required'] = false;

            if ($e) {
                print $this->Form->input('act_as_grp_name', $attrs);

                if ($this->Form->isFieldError('act_as_grp_name')) {
                    print $this->Form->error('act_as_grp_name');
                }
            } else {
                if (!empty($vv_config['CoGrouperLiteWidget']['act_as_grp_name'])) {
                    print filter_var($vv_config['CoGrouperLiteWidget']['act_as_grp_name'], FILTER_SANITIZE_SPECIAL_CHARS);
                }
            }
            ?>
        </div>
    </li>
    <li>
        <div class="field-name">
            <div class="field-title">
                <?php print($e ? $this->Form->label('default_collapse', _txt('pl.grouperlite.config.default-collapse')) : _txt('pl.grouperlite.config.default-collapse')); ?>
            </div>
        </div>
        <div class="field-info">
            <?php
            if ($e) {
                print $this->Form->radio('default_collapse', array(
                    'collapsed' => 'True',
                    'expanded' => 'False'
                ), array(
                    'value' => $vv_config['CoGrouperLiteWidget']['default_collapse'],
                    'legend' => false,
                    'separator' => '&nbsp;&nbsp;'
                ));

                if ($this->Form->isFieldError('default_collapse')) {
                    print $this->Form->error('default_collapse');
                }
            } else {
                if (!empty($vv_config['CoGrouperLiteWidget']['default_collapse'])) {
                    print filter_var($vv_config['CoGrouperLiteWidget']['default_collapse'], FILTER_SANITIZE_SPECIAL_CHARS);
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
