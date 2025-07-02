// ../assets/js/delete_user_admin.js
$(document).ready(function () {
    $('.delete-user-btn').on('click', function () {
        const uid = $(this).data('uid');
        const row = $(this).closest('tr');

        if (confirm("Are you sure you want to delete this user?")) {
            $.ajax({
                url: '../includes/user_save.php',
                type: 'GET',
                data: { delete: uid },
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
