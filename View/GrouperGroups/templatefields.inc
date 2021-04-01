<fieldset id="form" class="container-fluid">
    <div class="form-group row py-2 bg-light">
        <?php echo $this->Form->label(false, _txt('pl.grouperlite.form.template.work-group-extension.label'), array(
            'for' => 'gsh_input_workingGroupExtension',
            'class' => "col-sm-3 col-form-label d-flex align-items-center"
        )); ?>
        <div class="col-sm-9">
            <?php echo $this->Form->input('gsh_input_workingGroupExtension', array(
                'label' => false,
                'class' => 'form-control',
                'required' => true,
                'maxlength' => '62',
                'id' => 'gsh_input_workingGroupExtension'
            )); ?>
        </div>
    </div>
    <div class="form-group row py-2 bg-light">
        <?php echo $this->Form->label(false, _txt('pl.grouperlite.form.template.work-group-disp-extension.label'), array(
            'for' => 'gsh_input_workingGroupDisplayExtension',
            'class' => "col-sm-3 col-form-label d-flex align-items-center"
        )); ?>
        <div class="col-sm-9">
            <?php echo $this->Form->input('gsh_input_workingGroupDisplayExtension', array(
                'label' => false,
                'class' => 'form-control',
                'maxlength' => '62',
                'id' => 'gsh_input_workingGroupDisplayExtension'
            )); ?>
        </div>
    </div>
    <div class="form-group row py-2 bg-light">
        <?php echo $this->Form->label(false, _txt('pl.grouperlite.form.template.work-group-description.label'), array(
            'for' => 'gsh_input_workingGroupDescription',
            'class' => "col-sm-3 col-form-label d-flex align-items-center"
        )); ?>
        <div class="col-sm-9">
            <?php echo $this->Form->input('gsh_input_workingGroupDescription', array(
                'label' => false,
                'class' => 'form-control',
                'maxlength' => '62',
                'id' => 'gsh_input_workingGroupDescription'
            )); ?>
        </div>
    </div>
    <fieldset class="form-group row py-2 bg-light">
        <legend class="col-form-label float-sm-left col-sm-3 py-0 d-flex align-items-center"><?php echo _txt('pl.grouperlite.form.template.enable-email-list.label'); ?></legend>
        <div class="col-sm-9 d-flex align-items-center">
            <?php echo $this->Form->input(
                'gsh_input_isSympa',
                array(
                    'label' => true,
                    'class' => 'form-check-input',
                    'legend' => false,
                    'id' => 'gsh_input_isSympa',
                    'before' => '<div class="form-check form-check-inline align-items-center">',
                    'separator' => '</div><div class="form-check form-check-inline">',
                    'after' => '</div>',
                    'options' => array(
                        true => _txt('pl.grouperlite.form.template.value.positive'),
                        false => _txt('pl.grouperlite.form.template.value.negative')
                    ),
                    'type' => 'radio',
                    'default' => true
                )
            ); ?>
        </div>
    </fieldset>
    <fieldset class="form-group row py-2 bg-light sympa-option">
        <legend class="col-form-label float-sm-left col-sm-3 py-0 pl-4 d-flex align-items-center"><?php echo _txt('pl.grouperlite.form.template.domain.label'); ?></legend>
        <div class="col-sm-9 d-flex align-items-center">
            <?php echo $this->Form->input(
                'gsh_input_sympaDomain',
                array(
                    'label' => true,
                    'class' => 'form-check-input',
                    'legend' => false,
                    'id' => 'gsh_input_sympaDomain',
                    'before' => '<div class="form-check form-check-inline">',
                    'separator' => '</div><div class="form-check form-check-inline">',
                    'after' => '</div>',
                    'options' => array(
                        'internet2' => _txt('pl.grouperlite.form.template.value.internet2'),
                        'incommon' => _txt('pl.grouperlite.form.template.value.incommon')
                    ),
                    'type' => 'radio'
                )
            ); ?>
        </div>
    </fieldset>
    <fieldset class="form-group row py-2 bg-light sympa-option">
        <legend class="col-form-label float-sm-left col-sm-3 py-0 pl-4 d-flex align-items-center"><?php echo _txt('pl.grouperlite.form.template.is-moderated.label'); ?></legend>
        <div class="col-sm-9 d-flex align-items-center">
            <?php echo $this->Form->input(
                'gsh_input_isSympaModerated',
                array(
                    'label' => true,
                    'class' => 'form-check-input',
                    'legend' => false,
                    'id' => 'gsh_input_isSympaModerated',
                    'before' => '<div class="form-check form-check-inline">',
                    'separator' => '</div><div class="form-check form-check-inline">',
                    'after' => '</div>',
                    'options' => array(
                        true => _txt('pl.grouperlite.form.template.value.positive'),
                        false => _txt('pl.grouperlite.form.template.value.negative')
                    ),
                    'type' => 'radio',
                    'default' => false
                )
            ); ?>
        </div>
    </fieldset>
    <fieldset class="form-group row py-2 bg-light">
        <legend class="col-form-label float-sm-left col-sm-3 py-0 d-flex align-items-center"><?php echo _txt('pl.grouperlite.form.template.is-optin.label'); ?></legend>
        <div class="col-sm-9 d-flex align-items-center">
            <?php echo $this->Form->input(
                'gsh_input_isOptin',
                array(
                    'label' => true,
                    'class' => 'form-check-input',
                    'legend' => false,
                    'id' => 'gsh_input_isOptin',
                    'before' => '<div class="form-check form-check-inline">',
                    'separator' => '</div><div class="form-check form-check-inline">',
                    'after' => '</div>',
                    'options' => array(
                        true => _txt('pl.grouperlite.form.template.value.positive'),
                        false => _txt('pl.grouperlite.form.template.value.negative')
                    ),
                    'type' => 'radio',
                    'default' => false
                )
            ); ?>
        </div>
    </fieldset>
    <!--<div class="form-group row py-2 bg-light">
        <?php /*echo $this->Form->label(false, "Days for Attestation", array(
            'for' => 'gsh_input_attestationDays',
            'class' => "col-sm-3 col-form-label"
        ));*/ ?>
        <div class="col-sm-9">
            <?php /*echo $this->Form->input('gsh_input_attestationDays', array(
                'label' => false,
                'class' => 'form-control',
                'type' => 'number',
                'default' => '30',
                'min' => '30',
                'max' => '365',
                'id' => 'gsh_input_attestationDays'
            ));*/ ?>
        </div>
    </div>-->
    <fieldset class="form-group row py-2 bg-light">
        <legend class="col-form-label float-sm-left col-sm-3 py-0 d-flex align-items-center"><?php echo _txt('pl.grouperlite.form.template.add-wiki.label'); ?></legend>
        <div class="col-sm-9 d-flex align-items-center">
            <?php echo $this->Form->input(
                'gsh_input_isConfluence',
                array(
                    'label' => true,
                    'class' => 'form-check-input',
                    'legend' => false,
                    'id' => 'gsh_input_isConfluence',
                    'before' => '<div class="form-check form-check-inline">',
                    'separator' => '</div><div class="form-check form-check-inline">',
                    'after' => '</div>',
                    'options' => array(
                        true => _txt('pl.grouperlite.form.template.value.positive'),
                        false => _txt('pl.grouperlite.form.template.value.negative')
                    ),
                    'type' => 'radio',
                    'default' => false
                )
            ); ?>
        </div>
    </fieldset>
    <fieldset class="form-group row py-2 bg-light">
        <legend class="col-form-label float-sm-left col-sm-3 py-0 d-flex align-items-center"><?php echo _txt('pl.grouperlite.form.template.add-project.label'); ?></legend>
        <div class="col-sm-9 d-flex align-items-center">
            <?php echo $this->Form->input(
                'gsh_input_isJira',
                array(
                    'label' => true,
                    'class' => 'form-check-input',
                    'legend' => false,
                    'id' => 'gsh_input_isJira',
                    'before' => '<div class="form-check form-check-inline">',
                    'separator' => '</div><div class="form-check form-check-inline">',
                    'after' => '</div>',
                    'options' => array(
                        true => _txt('pl.grouperlite.form.template.value.positive'),
                        false => _txt('pl.grouperlite.form.template.value.negative')
                    ),
                    'type' => 'radio',
                    'default' => false
                )
            ); ?>
        </div>
    </fieldset>
    <div class="form-group row py-2 bg-lighter">
        <div class="col-sm-9 offset-sm-3">
            <?php echo $this->Form->button(_txt('pl.grouperlite.form.group.action.save'), array(
                'type' => 'submit',
                'class' => 'btn btn-grouper btn-primary btn-lg btn-raised',
                'id' => 'submit'
            )); ?>
        </div>
    </div>
</fieldset>
<script type="text/javascript">
    $(function() {
        var sympaCheck = $('[name="data[gsh_input_isSympa]"]');

        function isChecked(check) {
            return check.filter(':checked').val() > 0 ? true : false;
        }

        function toggleSympaOptions(val) {
            $('.sympa-option')[val ? 'fadeIn' : 'fadeOut'](250);
        }

        sympaCheck.change(function() {
            var checked = isChecked(sympaCheck);
            console.log(checked)
            toggleSympaOptions(checked);
        });

        toggleSympaOptions(isChecked(sympaCheck));

        /*$('#submit').on('click', function(ev) {
            console.log($('#groupcreatetemplateformForm').serializeArray());
            //ev.preventDefault();
        });*/
    });
</script>