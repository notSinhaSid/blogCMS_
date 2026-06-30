jQuery(document).ready(function() {
    jQuery('[data-toggle-password]').each(function() {
        jQuery(this).on('click', function() {
            const targetId = jQuery(this).attr('data-toggle-password');
            const input = document.getElementById(targetId);
            if (!input) return;
            const visible = input.type === 'password';
            input.type = visible ? 'text' : 'password';
            const icon = jQuery(this).find('i')[0];
            if (icon) icon.className = visible ? 'bi bi-eye-slash' : 'bi bi-eye';
        });
    });

    jQuery('#loginForm').on('submit', function(event) {
        event.preventDefault();

        const formData = new FormData(this);
        const messageDiv = jQuery('#messageDiv');

        jQuery.ajax({
            url: BASE_URL + '/controllers/userController.php',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    messageDiv.removeClass('text-danger').addClass('text-success text-center').text(response.message);
                    setTimeout(function() {
                        if (response.role === 'admin') {
                            window.location.href = BASE_URL + '/admin/dashboard.php';
                        } else {
                            window.location.href = BASE_URL + '/author/dashboard.php';
                        }
                    }, 2000);
                } else if (response.status === 'error') {
                    messageDiv.removeClass('text-success').addClass('text-danger text-center').text(response.message);
                }
            },
            error: function() {
                messageDiv.removeClass('text-success').addClass('text-danger text-center').text('Something went wrong. Please try again.');
            }
        });
    });
});