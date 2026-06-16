jQuery(document).ready(function ($) {
    // Popup open
    $('#generate-content-btn').on('click', function (e) {
        e.preventDefault(); // Stop the default action
        $('#wp-aicb-popup').fadeIn(); // Display popup
    });

    // Close popup
    $('#wp-aicb-close-btn, .wp-aicb-popup-overlay').on('click', function () {
        $('#wp-aicb-popup').fadeOut(); // Close popup
    });

    // Ajax request handler
    $('#wp-aicb-generate-btn').on('click', function () {
        var prompt = $('#wp-aicb-prompt').val(); // Take input

        // AJAX request
        $.ajax({
            url: ajaxurl, // WordPress AJAX URL
            method: 'POST',
            data: {
                action: 'wp_aicb_generate_content',
                prompt: prompt
            },
            success: function (response) {
                if (response.success) {
                    alert('Content Generated: ' + response.data); // Success message
                } else {
                    alert('Error: ' + response.data.message); // Error message
                }
            },
            error: function () {
                alert('AJAX request failed!'); // AJAX fail message
            }
        });
    });
});