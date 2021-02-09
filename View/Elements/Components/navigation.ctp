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
        <?php /*
        <div class="nav-item">
            <?php
            print $this->Html->link(
                _txt('pl.grouperlite.nav.email-lists'),
                array(
                    'controller' => 'groupergroups',
                    'action' => 'emaillistsoptin'
                ),
                array('class' => array('nav-link', $active == 'emaillistsoptin' ? 'active' : ''))
            )
            ?>
        </div>
        <div class="nav-item">
            <?php
            print $this->Html->link(
                _txt('pl.grouperlite.nav.email-lists-managed'),
                array(
                    'controller' => 'groupergroups',
                    'action' => 'emaillistsmanaged'
                ),
                array('class' => array('nav-link', $active == 'emaillistsmanaged' ? 'active' : ''))
            )
            ?>
        </div>
        */ ?>
    </div>
    <?php if ($isuserowner === 'T') { ?>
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
                <i class="fa fa-plus-circle"></i>&nbsp; <?php echo _txt('pl.grouperlite.nav.create-group'); ?>
            </a>
        </div>
    <?php } ?>
</nav>