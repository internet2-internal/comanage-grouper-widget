<div class="modal modal-members modal-primary fade" tabindex="-1" id="subscribers" aria-labelledby="modal-title">
    <div class="modal-dialog modal-dialog-scrollable modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title h5" id="modal-title"><?php echo _txt('pl.grouperlite.group.info.members-heading'); ?></h3>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                    <span class="sr-only">Close</span>
                </button>
            </div>
            <div class="modal-body loader text-center">
                <i class="fa fa-spinner fa-pulse fa-3x fa-fw" aria-hidden="true"></i>
                <p class="sr-only">Loading...</p>
            </div>
            <div class="modal-body msg">
                <p>There was an error retrieving the subscribers.</p>
            </div>
            <div class="modal-body subs">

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
                            <button class="btn btn-grouper btn-primary px-4" type="submit" value="Submit">
                                <i class="fa fa-plus"></i>
                                <span class="ml-2"><?php echo _txt('pl.grouperlite.action.add-user'); ?></span>
                            </button>
                        </div>
                    </div>
                    <?php echo $this->Form->end(); ?>
                </div>
                <table class="table table-striped">
                    <tbody id="sub-body"></tbody>
                </table>

            </div>
            <div class="modal-footer d-flex justify-content-between">
                <div>
                    <p class="alert alert-danger error"></p>
                </div>
                <button type="button" class="btn btn-grouper btn-link" data-dismiss="modal"><?php echo _txt('pl.grouperlite.action.close'); ?></button>
            </div>
        </div>
    </div>
</div>
<script>
    (function($) {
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
                                'action' => 'findSubscriber'
                            )
                        ); ?>';
        $('.members-btn').click(function(ev) {
            var $this = $(this);
            group = $this.data('id');
            modal = $('#subscribers');
            modal.modal('toggle').on('hide.bs.modal', function() {
                modal.find('#add-user-form').off('submit', onAddUserSubmit);
            });

            modal.find('#add-user-form').on('submit', onAddUserSubmit);

            load = loadModalData(group);
            load();
        });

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

        function loadModalData(id) {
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
                    error: function() {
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
                    '<button data-user="' + item.id + '" class="btn btn-grouper btn-block btn-primary btn-sm m-1 text-nowrap member-del-btn">',
                    '<?php echo _txt('pl.grouperlite.action.remove-user'); ?>',
                    '</button>',
                    '<?php echo $this->Form->end(); ?>',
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

        function onAddUser(user, group, field, data) {
            $.ajax({
                method: 'POST',
                url: addUrl + '?co=1&mode=AL&group=' + group + '&userId=' + user,
                dataType: 'json',
                data: data,
                success: function(data) {
                    load();
                },
                error: function(ev) {
                    var msg = ev.status === 404 ?
                        '<?php echo _txt('pl.grouperlite.message.user-not-found-error'); ?>' :
                        ev.status === 401 ?
                        '<?php echo _txt('pl.grouperlite.message.user-authorization-error'); ?>' :
                        '<?php echo _txt('pl.grouperlite.message.user-not-added-error'); ?>';

                    var err = $('#subscribers .error');
                    err.text(msg).show();
                }
            });
        }

    })(jQuery);
</script>