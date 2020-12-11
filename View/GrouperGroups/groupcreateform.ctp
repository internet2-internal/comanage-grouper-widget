<?php $this->extend('/GrouperGroups/base'); ?>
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
            <form class="create-group" method="POST" action="<?php echo $this->Html->url(
                    array('controller' => 'groupergroups', 'action' => 'groupcreate')
                )?>">
                <div class="form-group row py-2 bg-lighter">
                    <label for="folder" class="col-sm-3 col-form-label">Select a template:</label>
                    <div class="col-sm-9">
                        <select class="custom-select" id="template-select">
                            <option value selected>Open this select menu</option>
                            <option value="1">Template</option>
                            <option value="2">Another template</option>
                            <option value="3">Yet another template</option>
                        </select>
                    </div>
                </div>
                <fieldset id="form" class="">
                    <div class="form-group row py-2 bg-light">
                        <label for="name" class="col-sm-3 col-form-label">Group Name</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" id="name" name="name" />
                            <small id="nameHelp" class="form-text text-muted">
                                Name is the label that identifies this group, and might change.
                            </small>
                        </div>
                    </div>
                    <div class="form-group row py-2 bg-lighter">
                        <label for="folder" class="col-sm-3 col-form-label">Create in this folder:</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" id="folder" name="set" value="sandbox:org:unicon:" readonly />
                            <small id="folderHelp" class="form-text text-muted">
                                Enter a folder name.
                            </small>
                        </div>
                    </div>
                    <div class="form-group row py-2 bg-lighter">
                        <legend class="col-form-label col-sm-3 pt-0">Privileges:</legend>
                        <div class="col-sm-9">
                            <div class="d-flex">
                                <div class="form-check mr-4">
                                    <input class="form-check-input" type="checkbox" name="gridRadios" id="assign-1" value="option1" />
                                    <label class="form-check-label" for="assign-1">
                                        READ
                                        </label>
                                </div>
                                <div class="form-check mr-4">
                                    <input class="form-check-input" type="checkbox" name="gridRadios" id="assign-2" value="option2" />
                                    <label class="form-check-label" for="assign-2">
                                        VIEW
                                    </label>
                                </div>
                                <div class="form-check  mr-4">
                                    <input class="form-check-input" type="checkbox" name="gridRadios" id="assign-3" value="option3" />
                                    <label class="form-check-label" for="assign-3">
                                        OPTIN
                                        </label>
                                </div>
                                <div class="form-check  mr-4">
                                    <input class="form-check-input" type="checkbox" name="gridRadios" id="assign-4" value="option4" />
                                    <label class="form-check-label" for="assign-4">
                                        OPTOUT
                                        </label>
                                </div>
                                <div class="form-check  mr-4">
                                    <input class="form-check-input" type="checkbox" name="gridRadios" id="assign-5" value="option5" />
                                    <label class="form-check-label" for="assign-5">
                                        ATTRIBUTE READ
                                        </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-group row py-2 bg-light">
                        <label for="descr" class="col-sm-3 col-form-label">Description</label>
                        <div class="col-sm-9">
                            <textarea class="form-control" id="descr" rows="5" name="description">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nulla eu tincidunt arcu.</textarea>
                            <small id="descrHelp" class="form-text text-muted">
                                Description contains notes about the group, which could include: what the group represents, why it was created, etc.
                            </small>
                        </div>
                    </div>
                    <div class="form-group row py-2 bg-light">
                        <label for="descr" class="col-sm-3 col-form-label">Subscribers</label>
                        <div class="col-sm-9" id="userselect">
                            <input class="typeahead form-control" type="text" placeholder="Subscribers">
                            <small id="descrHelp" class="form-text text-muted">
                                Select subscribers to add to the group.
                            </small>
                            <div id="subscriber-list" class="my-2"></div>
                        </div>
                    </div>
                    <div class="form-group row py-2 bg-lighter">
                        <div class="col-sm-9 offset-sm-3">
                            <button type="submit" class="btn btn-primary btn-lg btn-raised">Save Group</button>
                        </div>
                    </div>
                </fieldset>
            </form>
        </div>
    </div>
</div>