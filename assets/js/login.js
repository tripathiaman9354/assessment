$(document).ready(function () {
    $('#login-form').on('submit', function (e) {
        e.preventDefault();

        $('#login-message').hide();

        $.ajax({
            url: $('#login-form').attr('action'),
            type: 'POST',
            data: $('#login-form').serialize(),
            dataType: 'json',
            success: function (response) {
                if (response.status == true) {
                    window.location.href = response.redirect;
                } else {
                    $('#login-message').text(response.message).show();
                }
            },
            error: function () {
                $('#login-message').text('Something went wrong. Please try again.').show();
            }
        });
    });

});