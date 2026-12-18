$(function () {
    const $list = $('#task-list');

    $list.sortable({
        items: '.task',
        cursor: 'move',
        placeholder: 'task-placeholder',
        forcePlaceholderSize: true,
        update: function () {
            $.ajax({
                url: $list.data('reorder-url'),
                method: 'PATCH',
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                data: {
                    project_id: $list.data('project'),
                    tasks: $list.sortable('toArray', { attribute: 'data-id' }),
                },
            }).done(function () {
                $list.find('.task .priority').each(function (index) {
                    $(this).text(index + 1);
                });
            }).fail(function () {
                $list.sortable('cancel');
                alert('Could not save the new order. Please try again.');
            });
        },
    });
});
