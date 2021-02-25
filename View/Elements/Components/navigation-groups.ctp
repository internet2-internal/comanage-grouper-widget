<nav id="grouper-plugin-tabs" class="nav nav-tabs mb-4 justify-content-start">
    <div class="d-flex nav-tab-group">
        <div class="nav-item">
            <?php
            print $this->Html->link(
                _txt('pl.grouperlite.nav.groups-can-join'),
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
                _txt('pl.grouperlite.nav.memberships'),
                array(
                    'controller' => 'groupergroups',
                    'action' => 'groupmember'
                ),
                array('class' => array('nav-link', $active == 'groupmember' ? 'active' : ''))
            )
            ?>
        </div>
        <div class="nav-item">
            <?php
            print $this->Html->link(
                _txt('pl.grouperlite.nav.groups-presided'),
                array(
                    'controller' => 'groupergroups',
                    'action' => 'groupowner'
                ),
                array('class' => array('nav-link', $active == 'groupowner' ? 'active' : ''))
            )
            ?>
        </div>
    </div>
    <?php if ($isuserowner === 'T') { ?>
        <div class="align-self-center">
            <?php
            $createGroupUrl = $this->Html->url(
                array(
                    'controller' => 'groupergroups',
                    'action' => 'groupcreateform'
                )
            );
            ?>
            <a href="<?php echo $createGroupUrl; ?>" class="btn btn-grouper btn btn-link px-3 py-2">
                <i class="fa fa-plus-circle"></i>&nbsp; <?php echo _txt('pl.grouperlite.nav.create-group'); ?>
            </a>
        </div>
    <?php } ?>
    <div class="align-self-center ml-auto">
        <?php
        $gotoEmailListsUrl = $this->Html->url(
            array(
                'controller' => 'groupergroups',
                'action' => 'emaillistsoptin'
            )
        );
        ?>
        <a href="<?php echo $gotoEmailListsUrl; ?>" class="btn btn-grouper btn btn-link px-3 py-2">
            <i class="fa fa-envelope"></i>&nbsp; <?php echo _txt('pl.grouperlite.nav.emaillists'); ?>
        </a>
    </div>
</nav>