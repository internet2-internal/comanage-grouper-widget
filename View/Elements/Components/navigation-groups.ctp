<nav id="grouper-plugin-tabs" class="nav nav-tabs mb-4 justify-content-start">
    <div class="d-flex nav-tab-group">
        <div class="nav-item">
            <?php
            print $this->Html->link(
                _txt('pl.grouperlite.nav.memberships'),
                array(
                    'controller' => 'grouper_groups',
                    'action' => 'groupmember',
                    'co' => $vv_coid,
                    'glid' => $vv_config['CoGrouperLiteWidget']['id'],
                ),
                array('class' => array('nav-link', $active == 'groupmember' ? 'active' : ''))
            )
            ?>
        </div>
        <div class="nav-item">
            <?php
            print $this->Html->link(
                _txt('pl.grouperlite.nav.groups-can-join'),
                array(
                    'controller' => 'grouper_groups',
                    'action' => 'groupoptin',
                    'co' => $vv_coid,
                    'glid' => $vv_config['CoGrouperLiteWidget']['id'],
                ),
                array('class' => array('nav-link', $active == 'groupoptin' ? 'active' : ''))
            )
            ?>
        </div>
        <div class="nav-item">
            <?php
            print $this->Html->link(
                _txt('pl.grouperlite.nav.groups-presided'),
                array(
                    'controller' => 'grouper_groups',
                    'action' => 'groupowner',
                    'co' => $vv_coid,
                    'glid' => $vv_config['CoGrouperLiteWidget']['id'],
                ),
                array('class' => array('nav-link', $active == 'groupowner' ? 'active' : ''))
            )
            ?>
        </div>
        <div class="nav-item">
          <?php
          print $this->Html->link(
            _txt('pl.grouperlite.nav.users-presided'),
            array(
              'controller' => 'grouper_groups',
              'action' => 'userowner',
              'co' => $vv_coid,
              'glid' => $vv_config['CoGrouperLiteWidget']['id'],
            ),
            array('class' => array('nav-link', $active == 'groupowner' ? 'active' : ''))
          )
          ?>
        </div>
    </div>
    <?php /* if ($isuserowner === 'T') { ?>
        <div class="align-self-center">
            <?php
            $createGroupUrl = $this->Html->url(
                array(
                    'controller' => 'grouper_groups',
                    'action' => 'groupcreate',
                     'co' => $vv_coid,
                    'glid' => $vv_config['CoGrouperLiteWidget']['id'],
                )
            );
            $createGroupUrl = '#';
            ?>
            <a href="<?php echo $createGroupUrl; ?>" class="btn btn-grouper btn btn-link px-3 py-2 text-muted" disabled>
                <i class="fa fa-plus-circle"></i>&nbsp; <?php echo _txt('pl.grouperlite.nav.create-group'); ?>
            </a>
        </div>
    <?php } */ ?>
    <?php if ($isTemplateUser === 'T') { ?>
        <div class="align-self-center">
            <?php
            $createTemplateGroupUrl = $this->Html->url(
                array(
                    'controller' => 'grouper_groups',
                    'action' => 'groupcreatetemplate',
                    'co' => $vv_coid,
                    'glid' => $vv_config['CoGrouperLiteWidget']['id'],
                )
            );
            ?>
            <a href="<?php echo $createTemplateGroupUrl; ?>" class="btn btn-grouper btn btn-link px-3 py-2">
                <em class="material-icons text-grouper" aria-hidden="true">add_circle</em>&nbsp; <?php echo _txt('pl.grouperlite.nav.create-working-group'); ?>
            </a>
        </div>
    <?php } ?>
    <?php /*
    <div class="align-self-center ml-auto">
        <?php
        $gotoEmailListsUrl = $this->Html->url(
            array(
                'controller' => 'grouper_groups',
                'action' => 'emaillistsmember'
            )
        );
        ?>
        <a href="<?php echo $gotoEmailListsUrl; ?>" class="btn btn-grouper btn btn-link px-3 py-2">
            <i class="fa fa-envelope"></i>&nbsp; <?php echo _txt('pl.grouperlite.nav.emaillists'); ?>
        </a>
    </div>
    */ ?>
</nav>