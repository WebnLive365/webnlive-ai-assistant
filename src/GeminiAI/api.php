<?php
// Gemini Content Generation Function
function webnlive_ai_assistant_generate_content_from_gemini( $prompt, $api_key, $api_model = 'gemini-1.5' ) {
    $api_url = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash-latest:generateContent'; // Gemini chat completions endpoint

    $data = [
        'model'       => sanitize_text_field( $api_model ), // Dynamic model, default to 'gemini-1.5'
        'prompt'      => sanitize_text_field( $prompt ),
        'max_tokens'  => 150,
        'temperature' => 0.7,
    ];

    // API call to Gemini
    $response = webnlive_ai_assistant_call_api( $api_url, $data, $api_key );

    // Check for error response from the API
    if ( strpos( $response, 'Error' ) !== false || strpos( $response, 'Rate limit exceeded' ) !== false ) {
        return $response; // Return error message directly
    }

    // Decode JSON response from Gemini
    $decoded_response = json_decode( $response, true );

    // Check if the content exists in the response
    if ( isset( $decoded_response['choices'][0]['text'] ) ) {
        return trim( $decoded_response['choices'][0]['text'] );
    }

    // Handle unexpected response structure
    return __( 'Unexpected response format. Please check the API response.', 'webnlive-ai-assistant' );
}