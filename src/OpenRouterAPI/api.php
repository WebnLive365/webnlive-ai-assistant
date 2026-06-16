<?php
/**
 * Generate content from OpenRouter API using default settings from the user.
 *
 * @param string $prompt The prompt for content generation.
 * @param string $api_key The API key for OpenRouter.
 * @param string $api_model The selected model for content generation.
 *
 * @return string The generated content or an error message.
 */
function webnlive_ai_assistant_generate_content_from_openrouter( $prompt, $api_key = '', $api_model = '' ) {
    // Fetch the API key from settings if not provided dynamically
    if ( empty( $api_key ) ) {
        $api_key = get_option( 'webnlive_ai_assistant_openrouter_api_key' ); // OpenRouter API Key
    }

   // If model is provided via dropdown, use it; otherwise, fall back to default
    if ( empty( $api_model ) ) {
        if ( isset( $_POST['selected_model'], $_POST['webnlive_ai_assistant_nonce'] ) &&
             wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['webnlive_ai_assistant_nonce'] ) ), 'webnlive_ai_assistant_action' ) ) {
    
            $api_model = sanitize_text_field( wp_unslash( $_POST['selected_model'] ) );
        } else {
            $api_model = get_option(
                'webnlive_ai_assistant_openrouter_default_model',
                'google/gemma-3-27b-it:free'
            );
        }
    }

    // Check if API Key is empty
    if ( empty( $api_key ) ) {
        return __( 'The API key for OpenRouter is missing. Please provide a valid API key in the settings.', 'webnlive-ai-assistant' );
    }
    
    // Ensure the model ID is set properly
    if ( empty( $api_model ) ) {
        $api_model = get_option(
            'webnlive_ai_assistant_openrouter_default_model',
            'google/gemma-3-27b-it:free'
        );
    }

    // OpenRouter API endpoint
    $api_url = 'https://openrouter.ai/api/v1/chat/completions';

    // Request payload
    $data = [
        'model' => sanitize_text_field( $api_model ), // Correct model ID here
        'messages' => [
            [
                'role' => 'user',
                'content' => sanitize_text_field( $prompt ),
            ],
        ],
    ];

    // Arguments for the HTTP request
    $args = [
        'headers' => [
            'Authorization' => 'Bearer ' . sanitize_text_field( $api_key ), // OpenRouter API Key
            'Content-Type'  => 'application/json',
        ],
        'body' => wp_json_encode( $data ), // Request body (converted to JSON)
        'method' => 'POST',
        'timeout' => 120,
        'sslverify' => true,
    ];

    // Make the API request
    $response = wp_remote_post( $api_url, $args );

    // Check for errors in the API call
    if ( is_wp_error( $response ) ) {
        return __( 'Error occurred while making the API request. Please try again later.', 'webnlive-ai-assistant' );
    }

    // Retrieve and decode the API response
    $response_body = wp_remote_retrieve_body( $response );
    $decoded_response = json_decode( $response_body, true );

    // Check if response contains the generated text
    if ( isset( $decoded_response['choices'][0]['message']['content'] ) ) {
        return trim( $decoded_response['choices'][0]['message']['content'] );
    }

    if ( isset( $decoded_response['error']['message'] ) ) {
    /* translators: %s will be replaced with the API error message returned by the external API. */
    $api_error = sprintf(
        /* translators: placeholder %s will be replaced by the API error message. */
        __( 'API Error: %s', 'webnlive-ai-assistant' ),
        $decoded_response['error']['message']
        );
    
        return $api_error;
    }

    return __( 'Unexpected response format. Please check the API response.', 'webnlive-ai-assistant' );
}