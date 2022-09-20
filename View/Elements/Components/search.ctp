<?php echo $this->Form->create(false, array(
    'url' => array('controller' => 'grouper_groups', 'action' => $active),
    'class' => 'search mb-4'
)); ?>
<div id="search-grouper-form">
    <div class="d-flex">
        <label class="sr-only" for="search"><?php echo _txt('pl.grouperlite.search.tags.text'); ?></label>
        <div class="input-group input-group-search">
            <?php echo $this->Form->input("search", array('label' => false, 'class' => 'form-control', 'value' => isset($searchcriteria) ? $searchcriteria : '')) ?>
            <!--<input type="text" name="search" class="form-control" value="<?php echo isset($searchcriteria) ? $searchcriteria : ''; ?>" /> -->
            <div class="input-group-append">
                <?php if (isset($searchcriteria) && $searchcriteria !== '') { ?>
                    <button class="btn btn-grouper btn-outline-secondary shadow-none" type="button" value="Clear" id="reset-search" aria-label="<?php echo _txt("pl.grouperlite.action.clear"); ?>">
                        <em class="material-icons lg" aria-hidden="true">close</em>
                        <span class="sr-only"><?php echo _txt("pl.grouperlite.action.clear"); ?></span>
                    </button>
                <?php } ?>
                <button class="btn btn-grouper btn-primary px-4" type="submit" value="Submit">
                    <em class="material-icons" aria-hidden="true">search</em>
                    <span class="ml-2"><?php echo _txt('pl.grouperlite.action.search'); ?></span>
                </button>
            </div>
        </div>
    </div>
    <script>
        $(function() {
            $('#reset-search').on('click', function() {
                $('input#search').val('');
                $('#groupoptinForm').submit();
            });
        });
    </script>
</div>
<?php echo $this->Form->end(); ?>