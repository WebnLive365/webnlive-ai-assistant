<?php
/**
 * API Validation functions for webnlive-ai-assistant plugin.
 */
/**
 * Sanitize and validate the API key.
 *
 * @param string $api_key The API key to sanitize.
 * @return string Sanitized API key.
 */
function webnlive_ai_assistant_sanitize_api_key( $api_key ) {
    return sanitize_text_field( $api_key );
}
/**
 * Validate the API key after sanitization.
 *
 * @param mixed  $value  The sanitized API key.
 * @param string $option The option name to determine the service.
 * @return mixed The validated API key or an error message.
 */
function webnlive_ai_assistant_validate_api_key( $value, $option ) {
    // Determine the service based on the option name.
    $service = '';

    if ( strpos( $option, 'openai' ) !== false ) {
        $service = 'openai';
    } elseif ( strpos( $option, 'gemini' ) !== false ) {
        $service = 'gemini';
    } elseif ( strpos( $option, 'openrouter' ) !== false ) {
        $service = 'openrouter';
    }

    // Validate the API key with the server if the service is recognized.
    if ( ! empty( $service ) ) {
        $validation_result = webnlive_ai_assistant_validate_api_key_with_server( $value, $service );

        if ( $validation_result !== true ) {
            // Add a settings error if the validation fails.
            add_settings_error(
                $option,
                'invalid_api_key',
                sprintf(
                    /* translators: %s: The service name (e.g., OpenAI, Gemini, OpenRouter) */
                    __( 'The API key for %s is invalid. Please provide a valid API key.', 'webnlive-ai-assistant' ),
                    ucfirst( $service )
                ),
                'error'
            );
        }
    }

    // Return the sanitized API key value.
    return sanitize_text_field( $value );
}

/**
 * Validate API Key with server (for supported services).
 *
 * @param string $api_key The API key to validate.
 * @param string $service The API service to validate against.
 * @return bool|string True if valid, otherwise returns error message.
 */
function webnlive_ai_assistant_validate_api_key_with_server( $api_key, $service ) {
    // Validate the API key format.
    if ( empty( $api_key ) || ! preg_match( '/^[a-zA-Z0-9-+=_]{32,350}$/', $api_key ) ) {
        return __( 'Invalid API Key format. Please provide a valid key.', 'webnlive-ai-assistant' );
    }

    // Define the API URL based on the service.
    $api_url = '';
    $args    = [];

    switch ( $service ) {
        case 'openai':
            $api_url = 'https://api.openai.com/v1/models';
            $args    = [
                'headers' => [
                    'Authorization' => 'Bearer ' . sanitize_text_field( $api_key ),
                ],
            ];
            break;

        case 'gemini':
            $api_url = 'https://generativelanguage.googleapis.com/v1beta2/models';
            $api_url = add_query_arg( 'key', urlencode( $api_key ), $api_url );
            $args    = [
                'method' => 'GET', // Gemini requires GET for validation.
            ];
            break;

        case 'openrouter':
            $api_url = 'https://openrouter.ai/api/v1/';
            $args    = [
                'headers' => [
                    'Authorization' => 'Bearer ' . sanitize_text_field( $api_key ),
                ],
            ];
            break;

        default:
            return __( 'Invalid service specified for validation.', 'webnlive-ai-assistant' );
    }

    // Make the API request.
    $response = wp_remote_request( $api_url, $args );

    // Handle WP_Error.
    if ( is_wp_error( $response ) ) {
        return __( 'Unable to connect to the server. Please check your internet connection or API URL.', 'webnlive-ai-assistant' );
    }

    // Retrieve response code.
    $response_code = wp_remote_retrieve_response_code( $response );
    $response_body = wp_remote_retrieve_body( $response );
    $decoded_body  = json_decode( $response_body, true );

    // Handle various response codes.
    if ( $response_code === 401 ) {
        return __( 'Invalid API Key. Please check and try again.', 'webnlive-ai-assistant' );
    } elseif ( $response_code === 402 ) {
        return __( 'Insufficient credit balance. Please check your billing or subscription.', 'webnlive-ai-assistant' );
    } elseif ( $response_code !== 200 ) {
       if ( $service === 'gemini' && isset( $decoded_body['error']['message'] ) ) {
            $error_message = sanitize_text_field( $decoded_body['error']['message'] );
        
            // translators: %s will be replaced with the error message returned by the Gemini API.
            return sprintf( __( 'Gemini Error: %s', 'webnlive-ai-assistant' ), $error_message );
        }

        if ( $service === 'openrouter' && isset( $decoded_body['error']['message'] ) ) {
            return __( 'Invalid OpenRouter API Key. Please check and try again.', 'webnlive-ai-assistant' );
        }

        return __( 'Unexpected error occurred during API validation.', 'webnlive-ai-assistant' );
    }

    // Validation successful.
    return true;
}

/**
 * Helper function to render API key fields with visibility toggle and info icon.
 *
 * @param string $option_name The option name to save the API key.
 * @param string $api_key     The current API key value.
 * @param string $label       The label for the API key field.
 * @param string $link        A URL to guide users to get their API key.
 * @param string $tooltip     Tooltip text.
 */
function webnlive_ai_assistant_render_api_key_field( $option_name, $api_key, $label, $link, $tooltip ) {
	$field_id = esc_attr( $option_name );
	?>
	<div class="api-key-field">
        <label for="<?php echo esc_attr( $field_id ); ?>">
            <?php echo esc_html( $label ); ?>
        </label>
    
		<div class="api-key-field-inner">
        <input 
            type="password" 
            id="<?php echo esc_attr( $field_id ); ?>" 
            name="<?php echo esc_attr( $field_id ); ?>" 
            value="<?php echo esc_attr( $api_key ); ?>" 
            placeholder="<?php esc_attr_e( 'Enter your API key here...', 'webnlive-ai-assistant' ); ?>" 
        />
         <button 
            type="button" 
            class="api-key-toggle dashicons dashicons-visibility" 
            data-target="<?php echo esc_attr( $field_id ); ?>" 
            aria-label="<?php esc_attr_e( 'Toggle API key visibility', 'webnlive-ai-assistant' ); ?>">
            </button>
        </div>

		<p class="description">
			<span 
				class="dashicons dashicons-info" 
				role="img" 
				aria-label="<?php echo esc_attr( $tooltip ); ?>" 
				title="<?php echo esc_attr( $tooltip ); ?>">
			</span>
		    <?php
            // translators: %s: URL to the API key provider.
            $message = sprintf(
                /* translators: %s: Link to API key provider */
                __( 'No API key? You can get your API key from <a href="%s" target="_blank" rel="noopener noreferrer">here</a>.', 'webnlive-ai-assistant' ),
                esc_url( $link )
            );
            echo wp_kses_post( $message );
            ?>

		</p>
	</div>
	<?php
}

/**
 * Make API Request and Handle Responses
 *
 * @param string $api_url The API endpoint URL.
 * @param array $data The data payload to send.
 * @param string $api_key The API key for authentication.
 * @return string The API response or error message.
 */
function webnlive_ai_assistant_call_api( $api_url, $data, $api_key ) {
    if ( empty( $api_key ) ) {
        return __( 'API Key is missing.', 'webnlive-ai-assistant' );
    }

    // Make the API request
    $response = wp_remote_post(
        esc_url_raw( $api_url ),
        [
            'body'    => wp_json_encode( $data ),
            'headers' => [
                'Authorization' => 'Bearer ' . sanitize_text_field( $api_key ),
                'Content-Type'  => 'application/json',
            ],
            'timeout' => 30,
        ]
    );

   // Check for errors in the response
    if ( is_wp_error( $response ) ) {
        $error_message = esc_html( $response->get_error_message() );
    
        // translators: %s will be replaced with the error message returned by WordPress.
        return sprintf( __( 'Error in content generation: %s', 'webnlive-ai-assistant' ), $error_message );
    }


    // Retrieve response headers and body
    $body    = wp_remote_retrieve_body( $response );
    $decoded = json_decode( $body, true );

    // Check for rate limiting headers
    $remaining_requests = wp_remote_retrieve_header( $response, 'x-ratelimit-remaining' );
    $reset_time         = wp_remote_retrieve_header( $response, 'x-ratelimit-reset' );

    if ( $remaining_requests === '0' ) {
    $wait_time = absint( $reset_time - time() );

        // translators: %d will be replaced with the number of seconds to wait before retrying the request.
        $message = sprintf(
            /* translators: %d will be replaced with the number of seconds to wait before retrying the request. */
            __( 'Rate limit exceeded. Please wait %d seconds and try again later.', 'webnlive-ai-assistant' ),
            $wait_time
        );
    
        return $message;
    }
    

    // Handle specific error responses
    if ( isset( $decoded['error'] ) ) {
    
        $error_type = isset( $decoded['error']['type'] ) ? sanitize_text_field( $decoded['error']['type'] ) : 'unknown_error';
    
        switch ( $error_type ) {
    
            case 'rate_limit_error':
                // translators: Message shown when API rate limit is exceeded.
                return __( 'Rate limit exceeded. Please try again later.', 'webnlive-ai-assistant' );
    
            case 'insufficient_balance':
                // translators: Message shown when user credit balance is too low.
                return __( 'Your credit balance is too low. Please purchase more credits.', 'webnlive-ai-assistant' );
    
            default:
                $error_message = isset( $decoded['error']['message'] ) ? sanitize_text_field( $decoded['error']['message'] ) : __( 'Unknown API error occurred.', 'webnlive-ai-assistant' );
    
                // translators: %s will be replaced with the specific error message returned by the API.
                $message = sprintf( __( 'API Error: %s', 'webnlive-ai-assistant' ), $error_message );
    
                return $message;
        }
    }


    // Parse response based on service-specific formats
    if ( isset( $decoded['choices'][0]['message']['content'] ) ) {
        return sanitize_textarea_field( $decoded['choices'][0]['message']['content'] );
    } elseif ( isset( $decoded['data']['generated_text'] ) ) {
        return sanitize_textarea_field( $decoded['data']['generated_text'] );
    } elseif ( isset( $decoded['output'] ) ) {
        return sanitize_textarea_field( $decoded['output'] );
    }

    // Handle unexpected response format
    return __( 'Unexpected response format. Please check the API response.', 'webnlive-ai-assistant' );
}