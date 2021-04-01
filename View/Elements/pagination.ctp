<?php

/**
 * COmanage Registry Pagination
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
 * @since         COmanage Registry v0.9.4
 * @license       Apache License, Version 2.0 (http://www.apache.org/licenses/LICENSE-2.0)
 */
?>

<?php

$includeCounter = isset($counter) ? $counter : true;
$includeNumbers = isset($numbers) ? $numbers : true;
$includeLimit = isset($limit) ? $limit : true;
$includeGoto = isset($goto) ? $goto : true;

?>

<div class="<?php echo isset($class) ? $class : 'pagination' ?> d-flex justify-content-start align-items-center rounded-0">
    <?php if ($includeCounter) : ?>
        <div class="pagination-element pagination-counter muted">
            <?php
            // pagination information
            print $this->Paginator->counter(array(
                'format' => _txt(is_string($counter) ? $counter : 'pl.grouperlite.pagination.counter')
            ));
            ?>
        </div>
    <?php endif; ?>

    <?php if ($includeNumbers && $this->Paginator->hasPage(2)) : ?>
        <div class="pagination-element pagination-numbers d-flex align-items-center">
            <div class="pagination-first pagination-numbers-link"><?php print $this->Paginator->first(_txt('op.first')); ?></div>
            <div class="pagination-prev pagination-numbers-link">
                <?php
                // Shows the previous link
                print $this->Paginator->prev(
                    _txt('op.previous'),
                    null,
                    null,
                    array('class' => 'disabled')
                );
                ?>
            </div>
            <div class="pagination-numbers-list">
                <?php
                // Shows the page numbers
                print $this->Paginator->numbers(array(
                    'separator' => '',
                    'class' => 'pagination-numbers-item'
                ));
                ?>
            </div>
            <div class="pagination-next pagination-numbers-link">
                <?php
                // Shows the next link
                print $this->Paginator->next(
                    _txt('op.next'),
                    null,
                    null,
                    array('class' => 'disabled')
                );
                ?>
            </div>
            <div class="pagination-last pagination-numbers-link ">
                <?php
                // Shows the last link
                print $this->Paginator->last(_txt('op.last'));
                ?>
            </div>
        </div>
    <?php endif; ?>

    <?php if ($includeGoto && $this->Paginator->hasPage(2)) : ?>
        <?php
        // show the Goto page form if there is more than 1 page
        ?>
        <form id="goto-page" class="pagination-form pagination-element pagination-goto" method="get" onsubmit="gotoPage(this.pageNum.value,
            <?php print $this->Paginator->counter('{:pages}'); ?>,
            '<?php print _txt('er.pagenum.nan'); ?>',
            '<?php print _txt('er.pagenum.exceeded', array($this->Paginator->counter('{:pages}'))); ?>');
            return false;">
            <label for="pageNum"><?php print _txt('fd.page.goto'); ?></label>
            <input type="text" size="3" name="pageNum" id="pageNum" />
            <input type="submit" value="<?php print _txt('op.go'); ?>" />
        </form>
    <?php endif; ?>

    <?php
    // Provide a form for setting the page limit.
    // Default is 25 records, current maximum is 100.
    // For now we will simply hard-code the options from 25 - 100.
    ?>
    <?php if ($includeLimit !== false) : ?>
        <script type="text/javascript">
            var recordCount = '<?php print $this->Paginator->params()['count']; ?>';
            var currentPage = '<?php print $this->Paginator->params()['page']; ?>';
            var currentLimit = '<?php print $this->Paginator->params()['limit']; ?>';
            var currentPath = '<?php print filter_var($this->request->here, FILTER_SANITIZE_SPECIAL_CHARS); ?>';
            var currentAction = '<?php print filter_var($this->request->action, FILTER_SANITIZE_SPECIAL_CHARS); ?>';
        </script>
        <form id="limit-page" class="pagination-form pagination-element pagination-limit d-flex align-items-center" method="get" onsubmit="limitPage(this.pageLimit.value,recordCount,currentPage,currentPath,currentAction); return false;">
            <label for="pageLimit"><?php print _txt('fd.page.limit.display'); ?></label>
            <select name="pageLimit" id="pageLimit">
                <option value="20">20</option>
                <option value="50">50</option>
                <option value="<?php echo $this->Paginator->params()['count'] ?>">All</option>
            </select>
            <p class=""><?php print _txt('fd.page.limit.records'); ?></p>
            <input type="submit" value="<?php print _txt('op.go'); ?>" class="btn btn-primary-light" />
            <script type="text/javascript">
                $(function() {
                    // Check if the currentLimit holds an appropriate value on first load, and set the select option
                    if (currentLimit != '' && (currentLimit == '20' || currentLimit == '50' || currentLimit == '<?php echo $this->Paginator->params()['count'] ?>')) {
                        $("#pageLimit").val(currentLimit);
                    }
                });
            </script>
        </form>
    <?php endif; ?>
</div>