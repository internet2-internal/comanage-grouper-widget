<?php $this->extend('/GrouperGroups/base'); ?>
<?php $this->Html->addCrumb('Create a Group'); ?>
<hr />
<script type="text/javascript">
    $(document).ready(function () {
        var form = $('#form');
        var selector = $('#template-select')
        selector.on('change', function (ev) {
            if (ev.target.value && ev.target.value !== '') {
                form.removeClass('d-none');
            } else {
                form.addClass('d-none');
            }
        });

        var users = new Bloodhound({
            datumTokenizer: Bloodhound.tokenizers.whitespace,
            queryTokenizer: Bloodhound.tokenizers.whitespace,
            // url points to a json file that contains an array of country names, see
            // https://github.com/twitter/typeahead.js/blob/gh-pages/data/countries.json
            remote: '/files/users.json',
            identify: function(obj) { return obj.email; }
        });

        var subscribers = [];

        // passing in `null` for the `options` arguments will result in the default
        // options being used
        var typeahead = $('#userselect .typeahead').typeahead({
            hint: true,
            highlight: true,
            minLength: 1
        }, {
            name: 'users',
            display: function(obj) { return obj.name; },
            source: users
        });

        var list = $('#subscriber-list');

        typeahead.on('typeahead:select', function (ev, selection) {
            ev.preventDefault();
            typeahead.typeahead('val', null);
            addSubscriber(selection);
        });

        list.delegate('.typeahead-remove', 'click', function (ev) {
            var email = $(ev.currentTarget).data('subscriber');
            removeSubscriber(email);
        });

        function removeSubscriber(email) {
            subscribers = subscribers.filter(function (s) {
                return email !== s.email;
            });
            updateSubscriberList();
        }

        function addSubscriber(sub) {
            subscribers.push(sub);
            updateSubscriberList();
        }

        function updateSubscriberList() {
            list.empty();
            list.html(subscribers.map(function (s) {

                var button = [
                    '<button class="btn btn-text btn-icon ml-2 typeahead-remove" type="button" data-subscriber="'+ s.email +'">',
                        '<span class="sr-only">Remove</span>',
                        '<i class="fa fa-times"></i>',
                    '</button>'
                ].join('');

                return [
                    '<span class="badge badge-pill badge-primary d-inline-flex align-items-center mr-2">',
                        s.name,
                        button,
                        '<input type="hidden" name="subscribers[]" value="'+ s.email +'" />',
                    '</span>'
                ].join('');
            }));
        }

    });
</script>
<div class="mt-4">
    <div class="row">
        <div class="col-lg-9 col-xs-12 col-xl-6">
            <div class="create-group">
            <?php $this->Form->create(false, array(
                'url' => array('controller' => 'groupergroups', 'action' => 'groupcreate')
            )); ?>
                <div class="form-group row py-2 bg-lighter">
                    <?php echo $this->Form->label(false, 'Select a template', array(
                        'for' => 'template-select',
                        'class' => "col-sm-3 col-form-label"
                    )); ?>
                    <div class="col-sm-9">
                        <?php echo $this->Form->input('grouptemplate', array(
                            'label' => false,
                            'class' => 'custom-select',
                            'id' => 'template-select',
                            'options' => array('1' => 'Template', '2' => 'Another template', '3' => 'Yet another template'),
                            'empty' => '(choose one)'
                        )); ?>
                    </div>
                </div>
                <fieldset id="form" class="">
                    <div class="form-group row py-2 bg-light">
                        <?php echo $this->Form->label(false, 'Group Name', array(
                            'for' => 'name',
                            'class' => "col-sm-3 col-form-label"
                        )); ?>
                        <div class="col-sm-9">
                            <?php echo $this->Form->input('grouptemplate', array(
                                'label' => false,
                                'class' => 'form-control',
                                'id' => 'name'
                            )); ?>
                            <small id="nameHelp" class="form-text text-muted">
                                Name is the label that identifies this group, and might change.
                            </small>
                        </div>
                    </div>
                    <div class="form-group row py-2 bg-lighter">
                        <?php echo $this->Form->label(false, 'Create in this folder:', array(
                            'for' => 'folder',
                            'class' => "col-sm-3 col-form-label"
                        )); ?>
                        <div class="col-sm-9">
                            <?php echo $this->Form->input('grouptemplate', array(
                                'label' => false,
                                'class' => 'form-control',
                                'id' => 'folder',
                                'default' => 'sandbox:org:unicon:',
                                'readonly' => true
                            )); ?>
                            <small id="folderHelp" class="form-text text-muted">
                                Enter a folder name.
                            </small>
                        </div>
                    </div>
                    <div class="form-group row py-2 bg-light">
                        <?php echo $this->Form->label(false, 'Description:', array(
                            'for' => 'descr',
                            'class' => "col-sm-3 col-form-label"
                        )); ?>
                        <div class="col-sm-9">
                            <?php echo $this->Form->textarea('description', array(
                                'class' => 'form-control',
                                'id' => 'descr',
                                'rows' => 5
                            )); ?>
                            <small id="descrHelp" class="form-text text-muted">
                                Description contains notes about the group, which could include: what the group represents, why it was created, etc.
                            </small>
                        </div>
                    </div>
                    <div class="form-group row py-2 bg-lighter">
                        <legend class="col-form-label col-sm-3 pt-0">Privileges:</legend>
                        <div class="col-sm-9">
                            <div class="d-flex">
                                <div class="form-check mr-4">
                                    <?php echo $this->Form->checkbox('privelages', array(
                                        'value' => 'READ',
                                        'class' => 'form-check-input',
                                        'id' => 'assign-1',
                                        'hiddenField' => false
                                    )); ?>
                                    <?php echo $this->Form->label(false, 'READ', array(
                                        'for' => 'assign-1',
                                        'class' => "form-check-label"
                                    )); ?>
                                </div>
                                <div class="form-check mr-4">
                                    <?php echo $this->Form->checkbox('privelages', array(
                                        'value' => 'VIEW',
                                        'class' => 'form-check-input',
                                        'id' => 'assign-2',
                                        'hiddenField' => false
                                    )); ?>
                                    <?php echo $this->Form->label(false, 'VIEW', array(
                                        'for' => 'assign-2',
                                        'class' => "form-check-label"
                                    )); ?>
                                </div>
                                <div class="form-check  mr-4">
                                    <?php echo $this->Form->checkbox('privelages', array(
                                        'value' => 'OPTIN',
                                        'class' => 'form-check-input',
                                        'id' => 'assign-3',
                                        'hiddenField' => false
                                    )); ?>
                                    <?php echo $this->Form->label(false, 'OPTIN', array(
                                        'for' => 'assign-3',
                                        'class' => "form-check-label"
                                    )); ?>
                                </div>
                                <div class="form-check  mr-4">
                                    <?php echo $this->Form->checkbox('privelages', array(
                                        'value' => 'OPTOUT',
                                        'class' => 'form-check-input',
                                        'id' => 'assign-4',
                                        'hiddenField' => false
                                    )); ?>
                                    <?php echo $this->Form->label(false, 'OPTOUT', array(
                                        'for' => 'assign-4',
                                        'class' => "form-check-label"
                                    )); ?>
                                </div>
                                <div class="form-check  mr-4">
                                    <?php echo $this->Form->checkbox('privelages', array(
                                        'value' => 'ATTRIBUTE_READ',
                                        'class' => 'form-check-input',
                                        'id' => 'assign-5',
                                        'hiddenField' => false
                                    )); ?>
                                    <?php echo $this->Form->label(false, 'ATTRIBUTE READ', array(
                                        'for' => 'assign-5',
                                        'class' => "form-check-label"
                                    )); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-group row py-2 bg-light">
                        <?php echo $this->Form->label(false, 'Subscribers:', array(
                            'for' => 'subscribers',
                            'class' => "col-sm-3 col-form-label"
                        )); ?>
                        <div class="col-sm-9" id="userselect">
                            <?php echo $this->Form->input('grouptemplate', array(
                                'label' => false,
                                'class' => 'typeahead form-control',
                                'id' => 'name',
                                'placeholder' => 'Find subscribers'
                            )); ?>
                            <small id="descrHelp" class="form-text text-muted">
                                Select subscribers to add to the group.
                            </small>
                            <div id="subscriber-list" class="my-2"></div>
                        </div>
                    </div>
                    <div class="form-group row py-2 bg-lighter">
                        <div class="col-sm-9 offset-sm-3">
                            <?php echo $this->Form->button('Save Group', array(
                                'type' => 'submit',
                                'class' => 'btn btn-primary btn-lg btn-raised'
                            )); ?>
                        </div>
                    </div>
                </fieldset>
            <?php $this->Form->end(); ?>
        </div>
    </div>
</div>