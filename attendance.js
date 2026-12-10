/* Implemented by Haddad Aya */
$(document).ready(function () {
    $(".present").change(function () {
        let studentId = $(this).data("id");
        let status = $(this).is(":checked") ? 1 : 0;
        $.ajax({
            url: "save_attendance.php",
            type: "POST",
            data: {
                student_id: studentId,
                present: status
            },
            success: function (response) {
                $("#message").html(response);
            },
            error: function () {
                $("#message").html("Error while saving attendance.");
            }
        });
    });
});
