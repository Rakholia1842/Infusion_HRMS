// ../assets/js/delete_user_admin.js
$(document).ready(function () {
    $('.delete-user-btn').on('click', function () {
        const id = $(this).data('id');
        const row = $(this).closest('tr');

        if (confirm("Are you sure you want to delete this designation?")) {
            $.ajax({
                url: '../includes/departments_save.php',
                type: 'GET',
                data: { delete: id },
                success: function (response) {
                    // Remove the row from the table
                    row.fadeOut(300, function () {
                        $(this).remove();
                    });
                },
                error: function () {
                    alert("Something went wrong. Please try again.");
                }
            });
        }
    });
});
