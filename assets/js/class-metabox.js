// All custom JavaScript for the WebnLive AI Assistant Metabox
jQuery(document).ready(function($) {
    
    // Toggle content generator panel
    $('#webnlive_ai_assistant_open_generator').on('click', function() {
        $('#webnlive_ai_assistant_content_generator_section').slideToggle(400);

        if ($('#webnlive_ai_assistant_content_generator_section').is(':visible')) {
            $(this).text(webnlive_ai_assistant.close_text);

            var titleField = $('#titlediv');
            $('#webnlive_ai_assistant_content_generator_section').insertBefore(titleField);
        } else {
            $(this).text(webnlive_ai_assistant.open_text);
        }
    });

});