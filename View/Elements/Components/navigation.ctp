<?php


// selected
?>
<nav id="grouper-plugin-tabs" class="nav nav-tabs mb-4 justify-content-between">
    <div class="d-flex nav-tab-group">
        <div class="nav-item">
            <?php
            print $this->Html->link(
                filter_var('Groups', FILTER_SANITIZE_SPECIAL_CHARS),
                array(
                    'controller' => 'groupergroups',
                    'action' => 'groupoptin'
                ),
                array('class' => array('nav-link', $active == 'groupoptin' ? 'active' : ''))
            )
            ?>
        </div>
        <div class="nav-item">
        <?php
        print $this->Html->link(
            filter_var('Groups I preside over', FILTER_SANITIZE_SPECIAL_CHARS),
            array(
                'controller' => 'groupergroups',
                'action' => 'groupowner'
            ),
            array('class' => array('nav-link', $active == 'groupowner' ? 'active' : ''))
        )
        ?>
        </div>
        <div class="nav-item">
            <a href="" class="nav-link">Email lists</a>
        </div>
        <div class="nav-item">
            <a href="" class="nav-link">Email lists I manage</a>
        </div>
    </div>
    <div class="align-self">
        <?php 
            $createGroupUrl = $this->Html->url(
                array(
                    'controller' => 'groupergroups',
                    'action' => 'groupcreateform'
                )
            );
        ?>
        <a href="<?php echo $createGroupUrl; ?>" class="btn btn-link px-3 py-2">
            <i class="fa fa-plus-circle"></i>&nbsp; Create group
        </a>
    </div>
</nav>