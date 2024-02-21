<nav id="grouper-plugin-tabs" class="nav nav-tabs mb-4 justify-content-start">
    <div class="d-flex nav-tab-group">
        <div class="nav-item">
            <?php
            print $this->Html->link(
                _txt('pl.grouperlite.nav.emaillists-member'),
                array(
                    'controller' => 'grouper_groups',
                    'action' => 'emaillistsmember',
                    'co' => $vv_coid,
                    'glid' => $vv_config['CoGrouperLiteWidget']['id'],
                ),
                array('class' => array('nav-link', $active == 'emaillistsmember' ? 'active' : ''))
            )
            ?>
        </div>
        <div class="nav-item">
            <?php
            print $this->Html->link(
                _txt('pl.grouperlite.nav.emaillists-join'),
                array(
                    'controller' => 'grouper_groups',
                    'action' => 'emaillistsoptin',
                    'co' => $vv_coid,
                    'glid' => $vv_config['CoGrouperLiteWidget']['id'],
                ),
                array('class' => array('nav-link', $active == 'emaillistsoptin' ? 'active' : ''))
            )
            ?>
        </div>
        <div class="nav-item">
            <?php
            print $this->Html->link(
                _txt('pl.grouperlite.nav.emaillists-manage'),
                array(
                    'controller' => 'grouper_groups',
                    'action' => 'emaillistsmanage',
                    'co' => $vv_coid,
                    'glid' => $vv_config['CoGrouperLiteWidget']['id'],
                ),
                array('class' => array('nav-link', $active == 'emaillistsmanage' ? 'active' : ''))
            )
            ?>
        </div>
    </div>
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
                <i class="fa fa-plus-circle"></i>&nbsp; <?php echo _txt('pl.grouperlite.nav.create-working-group'); ?>
            </a>
        </div>
    <?php } ?>
    <div class="align-self-center ml-auto">
        <?php
        $gotoGroupsUrl = $this->Html->url(
            array(
                'controller' => 'grouper_groups',
                'action' => 'groupmember',
                'co' => $vv_coid,
                'glid' => $vv_config['CoGrouperLiteWidget']['id'],
            )
        );
        ?>
        <a href="<?php echo $gotoGroupsUrl; ?>" class="btn btn-grouper btn btn-link px-3 py-2">
            <i class="fa fa-users"></i>&nbsp; <?php echo _txt('pl.grouperlite.nav.groups'); ?>
        </a>
    </div>
</nav>