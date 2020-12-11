<script type="text/javascript">
$(document).ready(function() {
    var collapse = $(".collapse"),
        btn = $(".adv-search-link"),
        open = false;

    btn.addClass("active");
    collapse.hide();
    btn.click(function(ev){
        ev.preventDefault();
        open = !open;
        collapse.slideToggle();
        btn.toggleClass('active');
        btn.find('.fa').toggleClass('fa-caret-down').toggleClass('fa-caret-up');
    });
});
</script>

<form class="search my-4" method="POST" action="<?php echo $this->Html->url(array('controller' => 'groupergroups', 'action' => $active))?>">
    <div>
        <div class="d-flex">
            <div class="input-group input-group-search">
                <input type="text" name="search" class="form-control" value="<?php echo isset($searchcriteria) ? $searchcriteria : ''; ?>" />
                <div class="input-group-append">
                    <button class="btn btn-outline-secondary px-4" type="submit" value="Submit">
                        <i class="fa fa-search"></i>
                        <span class="ml-2">Search</span>
                    </button>
                </div>
            </div>
        </div>
        <?php if (isset($searchcriteria)) { ?>
        <div class="d-flex px-2 pt-4">
            <button class="btn btn-badge btn-primary badge badge-pill badge-primary">
                Text: <?php echo $searchcriteria; ?>
                <i class="fa fa-times"></i>
            </button>
        </div>
        <?php } ?>
    </div>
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
                <label htmlFor="adv-search-type">Type</label>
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
                <button class="btn btn-primary btn-raised">Filter Groups</button>
            </div>
        </div>
    </div>
    <!--
    <div class="d-flex justify-content-end align-items-end my-2">
        <button class="btn btn-link adv-search-link">
            <i class="fa fa-caret-down"></i>
            &nbsp;advanced search
        </button>
    </div>
    -->
</form>
