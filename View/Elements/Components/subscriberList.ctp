<div id="subscriber-picker" class="ui-front">


    <div class="modal modal-members modal-primary fade" tabindex="-1" id="subscribers" aria-labelledby="modal-title">
        <div class="modal-dialog modal-dialog-scrollable modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="modal-title h5" id="modal-title">
                        <?php echo _txt('pl.grouperlite.group.info.members-heading'); ?>:
                        <span id="model-title-group-name"></span>
                    </h3>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        <span class="sr-only">Close</span>
                    </button>
                </div>
                <div class="modal-body loader text-center">
                    <svg id="grouper-loader" class="fade-out-half" role="status" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 300 100">
                        <circle r="20%" cx="15%" cy="50%" color="#000" />
                        <circle r="20%" cx="50%" cy="50%" color="#000" />
                        <circle r="20%" cx="85%" cy="50%" color="#000" />
                    </svg>

                    <p class="sr-only">Loading...</p>
                </div>
                <div class="modal-body msg">
                    <p>You do not have access to view memberships.</p>
                </div>
                <div class="modal-body subs">
                    <?php if ($addSubscribers) : ?>
                        <div class="d-flex mb-4">
                            <?php echo $this->Form->create(false, array(
                                'url' => array('controller' => 'grouper_groups', 'action' => 'groupSubscribers'),
                                'class' => 'add-user-form w-100',
                                'id' => 'add-user-form',
                            )); ?>
                            <label class="sr-only" for="addUser"><?php echo _txt('pl.grouperlite.search.tags.text'); ?></label>
                            <div class="input-group">
                                <?php echo $this->Form->input("addUser", array('label' => false, 'class' => 'form-control', 'value' => isset($searchcriteria) ? $searchcriteria : '')) ?>
                                <!--<input type="text" name="search" class="form-control" value="<?php echo isset($searchcriteria) ? $searchcriteria : ''; ?>" /> -->

                                <div class="input-group-append">
                                    <button id="addUserbutton" class=" btn btn-grouper btn-primary px-4" type="submit" value="Submit">
                                        <em class="material-icons lg" aria-hidden="true">add</em>
                                        <span class="ml-2"><?php echo _txt('pl.grouperlite.action.add-user'); ?></span>
                                    </button>
                                </div>

                            </div>
                            <?php echo $this->Form->end(); ?>
                        </div>
                        <div>
                            <p class="alert alert-danger error"></p>
                        </div>
                    <?php endif; ?>
                    <table class="table table-striped">
                        <tbody id="sub-body"></tbody>
                    </table>
                </div>
                <div class="modal-footer d-flex justify-content-end">
                    <button type="button" class="btn btn-grouper btn-link" data-dismiss="modal"><?php echo _txt('pl.grouperlite.action.close'); ?></button>
                </div>
            </div>
        </div>
    </div>
    <script>
        (function($) {

            var test = [{
                "value": "8",
                "label": "Susan S. Singularity",
                "email": "ssingularity@another.org 1",
                "emailLabel": "Email (official): ",
                "identifier": "",
                "identifierLabel": ""
            }, {
                "value": "4",
                "label": "Susan S. Susanity",
                "email": "ssusanity@newbie.org 1",
                "emailLabel": "Email (official): ",
                "identifier": "",
                "identifierLabel": ""
            }];

            var load, modal, group;
            var loadUrl = '<?php print $this->Html->url(
                                array(
                                    'plugin' => "grouper_lite",
                                    'controller' => 'grouper_groups',
                                    'action' => 'groupSubscribers'
                                )
                            ); ?>';

            var removeUrl = '<?php print $this->Html->url(
                                    array(
                                        'plugin' => "grouper_lite",
                                        'controller' => 'grouper_groups',
                                        'action' => 'removeSubscriber'
                                    )
                                ); ?>';

            var addUrl = '<?php print $this->Html->url(
                                array(
                                    'plugin' => "grouper_lite",
                                    'controller' => 'grouper_groups',
                                    'action' => 'addSubscriber'
                                )
                            ); ?>';
            $('.members-btn').click(function(ev) {
                var $this = $(this);
                group = $this.data('id');
                name = $this.data('name');
                modal = $('#subscribers');
                modal.modal('toggle').on('hide.bs.modal', function() {
                    modal.find('#add-user-form').off('submit', onAddUserSubmit);
                });

                modal.find('#add-user-form').on('submit', onAddUserSubmit);

                load = loadModalData(group, name);
                load();

                attachAutoComplete();
            });

            function attachAutoComplete() {
                $("#addUser").autocomplete({
                    /*source: "< ?php print $this->Html->url(
                                    array(
                                        'controller' => 'grouper_groups',
                                        'action' => 'findSubscriber',
                                        '?' => array('co' => $config['co'])
                                    )
                                ); ?>&mode=All",*/
                    source: [].concat(test, test, test, test, test, test, test, test, test, test, test, test, test, test, test, test, test, test, test),
                    minLength: 3,
                    select: function(event, ui) {
                        // $("#group-add-member").hide();
                        // $("#group-add-member-name").text(ui.item.label).show();
                        $("#addUser").val(ui.item.identifier);
                        // $("#CoGroupMemberCoPersonLabel").val(ui.item.label);
                        $("#addUserbutton").prop('disabled', false).focus();
                        $("#group-add-member-clear-button").show();
                        return false;
                    },
                    search: function(event, ui) {
                        $("#group-add-member-search-container .co-loading-mini").show();
                    },
                    focus: function(event, ui) {
                        event.preventDefault();
                        $("#group-add-member-search-container .co-loading-mini").hide();
                        $("#group-add-member").val(ui.item.label + " (" + ui.item.value + ")");
                    },
                    close: function(event, ui) {
                        $("#group-add-member-search-container .co-loading-mini").hide();
                    }
                }).autocomplete("instance")._renderItem = formatCoPersonAutoselectItem;
            }

            function onAddUserSubmit(ev) {
                ev.preventDefault();
                ev.stopPropagation();
                var form = $(ev.target);
                var field = form.find('#addUser');
                var user = field.val();
                var token = form.find('[name="data[_Token][key]"]').val();

                var data = form.serializeArray().reduce((o, kv) => ({
                    ...o,
                    [kv.name]: kv.value
                }), {});

                onAddUser(user, group, field, data);
            }

            function onRemoveUserSubmit(ev) {
                ev.preventDefault();
                ev.stopPropagation();
                var form = $(ev.target);
                var button = form.find('button');
                var user = button.data('user');
                var data = form.serializeArray().reduce((o, kv) => ({
                    ...o,
                    [kv.name]: kv.value
                }), {});
                onRemoveUser(user, group, button, data);
            }

            function loadModalData(id, name) {
                $('#model-title-group-name').text(name);
                modal.removeClass('error');
                return function() {
                    modal.addClass('loading');
                    clean();
                    $.ajax({
                        method: 'GET',
                        url: loadUrl + '?groupname=' + id,
                        dataType: 'json',
                        success: function(data) {
                            createModalContent(data);
                        },
                        error: function(xhr) {
                            if (xhr.status === 403) {
                                $('#model-title-group-name').text(name + ' (no access)');
                            }
                            modal.addClass('error');
                        },
                        complete: function() {
                            modal.removeClass('loading');
                        }
                    });
                }
            }

            function createModalContent(data) {
                $('#sub-body').html(data.reduce(function(table, item) {
                    var row = [
                        '<tr>',
                        '<td>',
                        item.name,
                        '</td>',
                        '<td>',
                        item.id,
                        '</td>',
                        '<td>',
                        '<?php echo $this->Form->create(false, array(
                                "url" => array(
                                    "controller" => "grouper_groups",
                                    "action" => "removeSubscriber"
                                ),
                                "class" => "remove-user-form",
                                "id" => "remove-user-form"
                            )); ?>',
                        <?php if ($addSubscribers) : ?> '<button data-user="' + item.id + '" class="btn btn-grouper btn-block btn-primary btn-sm m-1 text-nowrap member-del-btn">',
                            '<?php echo _txt('pl.grouperlite.action.remove-user'); ?>',
                            '</button>',
                        <?php endif; ?> '<?php echo $this->Form->end(); ?>',
                        '</td>',
                        '</tr>'
                    ].join('');

                    table += row;
                    return table;
                }, ''));

                $('.remove-user-form').on('submit', onRemoveUserSubmit);
            }

            function clean() {
                $('#subscribers .error').hide();
                $('#add-user-form #addUser').val('');
                $('.member-del-btn').off('click', onRemoveUser);
                // $('#add-user-form').off('submit', onAddUserSubmit);
            }

            function onRemoveUser(user, group, button, data) {
                $('#subscribers .error').hide();
                $.ajax({
                    method: 'DELETE',
                    url: removeUrl + '?group=' + group + '&userId=' + user,
                    dataType: 'json',
                    data: data,
                    success: function(data) {
                        load();
                    },
                    error: function() {
                        $(button).attr('disabled', 'disabled');
                        var err = $('#subscribers .error');
                        err.text('<?php echo _txt('pl.grouperlite.message.user-not-removed-error'); ?>').show();
                    }
                });
            }

            function showButtonSpinner() {
                $('#btn-icon').removeClass('fa-plus').addClass('fa-spinner fa-pulse');
                $('#addUserbutton').attr('disabled', true);
            }

            function hideButtonSpinner() {
                $('#btn-icon').removeClass('fa-spinner fa-pulse').addClass('fa-plus');
                $('#addUserbutton').attr('disabled', false);
            }

            function onAddUser(user, group, field, data) {
                $('#subscribers .error').hide();
                showButtonSpinner();
                $.ajax({
                    method: 'POST',
                    url: addUrl + '?group=' + group + '&userId=' + user,
                    dataType: 'json',
                    data: data,
                    success: function(data) {
                        load();
                        hideButtonSpinner();
                    },
                    error: function(ev) {
                        var msg = ev.status === 404 ?
                            '<?php echo _txt('pl.grouperlite.message.user-not-found-error'); ?>' :
                            ev.status === 401 ?
                            '<?php echo _txt('pl.grouperlite.message.user-authorization-error'); ?>' :
                            '<?php echo _txt('pl.grouperlite.message.user-not-added-error'); ?>';

                        var err = $('#subscribers .error');
                        err.text(msg).show();

                        hideButtonSpinner();
                    }
                });
            }

        })(jQuery);
    </script>
</div>