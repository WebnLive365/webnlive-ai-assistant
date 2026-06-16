<?php
// OpenAI Content Generation Function with optional Grammar Checking
function webnlive_ai_assistant_generate_content_from_openai( $prompt, $api_key, $api_model = 'gpt-3.5-turbo' ) {
    $api_url = 'https://api.openai.com/v1/chat/completions';

    // Check if grammar checking is enabled in settings before generating content
    $enable_grammar_check = get_option( 'webnlive_ai_assistant_enable_grammar_check' );

    // Prepare the data for the OpenAI API call
    $data = [
        'model'       => sanitize_text_field( $api_model ), // Dynamic model, default to 'gpt-3.5-turbo'
        'messages'    => [
            ['role' => 'system', 'content' => 'You are a helpful assistant.'], // Optional, system instructions
            ['role' => 'user', 'content' => sanitize_text_field( $prompt )],
        ],
        'max_tokens'  => 150,
        'temperature' => 0.7,
    ];

    // API call to OpenAI to generate content
    $response = webnlive_ai_assistant_call_api( $api_url, $data, $api_key );

    // Check for error response from the API
    if ( strpos( $response, 'Error' ) !== false || strpos( $response, 'Rate limit exceeded' ) !== false ) {
        return $response; // Return error message directly
    }

    // Decode JSON response from OpenAI
    $decoded_response = json_decode( $response, true );

    // Check if the content exists in the response
    if ( isset( $decoded_response['choices'][0]['message']['content'] ) ) {
        $generated_content = trim( $decoded_response['choices'][0]['message']['content'] );

        // Only perform grammar check if it's enabled in settings
        if ( $enable_grammar_check === '1' ) {
            // Perform grammar check if enabled
            $generated_content = webnlive_ai_assistant_perform_grammar_check_with_openai( $generated_content, $api_key );
        }

        // Return the generated content with or without grammar check
        return $generated_content;
    }

    // Handle unexpected response format
    return __( 'Unexpected response format. Please check the API response.', 'webnlive-ai-assistant' );
}

// Perform Grammar Check using OpenAI's ChatGPT API
function webnlive_ai_assistant_perform_grammar_check_with_openai( $content, $api_key ) {
    $api_url = 'https://api.openai.com/v1/chat/completions';

    // Send content with instructions to check and correct grammar
    $data = [
        'model'       => 'gpt-3.5-turbo', // Use GPT model for grammar checking
        'messages'    => [
            ['role' => 'system', 'content' => 'You are a helpful assistant that checks and corrects grammar.'],
            ['role' => 'user', 'content' => 'Please check the grammar of the following text and correct it if necessary: ' . $content],
        ],
        'max_tokens'  => 150,
        'temperature' => 0.7,
    ];

    // API call to OpenAI to check grammar
    $response = webnlive_ai_assistant_call_api( $api_url, $data, $api_key );

    // Decode the response from OpenAI
    $decoded_response = json_decode( $response, true );

    // Check if the corrected content exists in the response
    if ( isset( $decoded_response['choices'][0]['message']['content'] ) ) {
        return trim( $decoded_response['choices'][0]['message']['content'] );
    }

    // Handle unexpected response format
    return __( 'Unexpected response format. Please check the API response.', 'webnlive-ai-assistant' );
}