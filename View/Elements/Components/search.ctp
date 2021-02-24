<script type="text/javascript">
    $(function() {
        var collapse = $(".collapse"),
            btn btn-grouper = $(".adv-search-link"),
            open = false;

        btn btn-grouper.addClass("active");
        collapse.hide();
        btn btn-grouper.click(function(ev) {
            ev.preventDefault();
            open = !open;
            collapse.slideToggle();
            btn btn-grouper.toggleClass('active');
            btn btn-grouper.find('.fa').toggleClass('fa-caret-down').toggleClass('fa-caret-up');
        });
    });
</script>
<?php echo $this->Form->create(false, array(
    'url' => array('controller' => 'groupergroups', 'action' => $active),
    'class' => 'search mb-4'
)); ?>
<div id="search-grouper-form">
    <div class="d-flex">
        <div class="input-group input-group-search">
            <?php echo $this->Form->input("search", array('label' => false, 'class' => 'form-control', 'value' => isset($searchcriteria) ? $searchcriteria : '')) ?>
            <!--<input type="text" name="search" class="form-control" value="<?php echo isset($searchcriteria) ? $searchcriteria : ''; ?>" /> -->
            <div class="input-group-append">
                <?php if (isset($searchcriteria) && $searchcriteria !== '') { ?>
                    <button class="btn btn-grouper btn-outline-secondary" type="button" value="Clear" id="reset-search">
                        <i class="fa fa-times fa-lg"></i>
                    </button>
                <?php } ?>
                <button class="btn btn-grouper btn-primary px-4" type="submit" value="Submit">
                    <i class="fa fa-search"></i>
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
<!--
    <div id class="my-2 collapse bg-light border-light py-3 px-4">
        <div class="row">
            <div class="col col-lg-6 col-12">
                <label for="adv-search-name">Display Name</label>
                <input type="text" name="" class="form-control" id="adv-search-name" />
            </div>
            <div class="col col-lg-6 col-12">
                <label for="adv-search-open">Open</label>
                <select class="custom-select" id="adv-search-open">
                    <option>Open</option>
                    <option>Closed</option>
                </select>
            </div>
        </div>
        <div class="row">
            <div class="col col-lg-6 col-12">
                <label for="adv-search-descr">Description</label>
                <input type="text" class="form-control" id="adv-search-descr" />
            </div>
            <div class="col col-lg-6 col-12">
                <label for="adv-search-auto">Automatic</label>
                <select class="custom-select" id="adv-search-auto">
                    <option>True</option>
                    <option>False</option>
                </select>
            </div>
        </div>
        <div class="row">
            <div class="col col-lg-6 col-12">
                <label for="adv-search-status">Status</label>
                <select class="custom-select" id="adv-search-status">
                    <option>All</option>
                    <option>Active</option>
                    <option>Inactive</option>
                </select>
            </div>
            <div class="col col-lg-6 col-12">
                <label for="adv-search-type">Type</label>
                <select class="custom-select" id="adv-search-type">
                    <option>All</option>
                    <option>Other</option>
                </select>
            </div>
        </div>
        <div class="row">
            <div class="col col-lg-6 col-12">
                <label for="adv-search-users">User</label>
                <input type="text" name="" class="form-control" id="adv-search-users" />
            </div>
            <div class="col col-lg-6 col-12 d-flex justify-content-end align-items-end">
                <button class="btn btn-grouper btn btn-primary btn btn-raised">Filter Groups</button>
            </div>
        </div>
    </div>
    <div class="d-flex justify-content-end align-items-end my-2">
        <button class="btn btn-grouper btn btn-link adv-search-link">
            <i class="fa fa-caret-down"></i>
            &nbsp;advanced search
        </button>
    </div>
    -->
<?php echo $this->Form->end(); ?>