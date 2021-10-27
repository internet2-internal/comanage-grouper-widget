<div class="modal modal-members modal-primary fade" tabindex="-1" id="subscribers" aria-labelledby="modal-title">
    <div class="modal-dialog modal-dialog-scrollable">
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
                <table class="table table-striped">
                    <tbody id="sub-body"></tbody>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-grouper btn-link" data-dismiss="modal"><?php echo _txt('pl.grouperlite.action.close'); ?></button>
            </div>
        </div>
    </div>
</div>
<script>
    var url = '<?php print $this->Html->url(
                    array(
                        'plugin' => "grouper_lite",
                        'controller' => 'grouper_groups',
                        'action' => 'groupSubscribers.json'
                    )
                ); ?>';
    $('.members-btn').click(function(ev) {
        var $this = $(this);
        var id = $this.data('id');
        var modal = $('#subscribers');
        modal.addClass('loading');
        modal.modal('toggle');

        $.ajax({
            url: url + '?groupname=' + id,
            dataType: 'json',
            success: function(data) {
                $('#sub-body').html(data.reduce(function (table, item) {
                    var row = [
                        '<tr>',
                        '<td>',
                        item.name,
                        '</td>',
                        '<td>',
                        item.id,
                        '</td>',
                        '</tr>'
                    ].join('');

                    table += row;
                    return table;
                }, ''))
            },
            error: function() {
                modal.addClass('error');
            },
            complete: function() {
                modal.removeClass('loading');
            }
        })
    });
</script>