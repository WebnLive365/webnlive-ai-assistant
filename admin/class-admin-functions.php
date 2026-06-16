<?php
/**
 * WebnLive AI Assistant - Admin Scripts
 *
 * @package WebnLive_AI_Assistant
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Webnlive_AI_Assistant_Admin {

    public function __construct() {
        add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_admin_scripts' ) );
    }

    /**
     * Enqueue admin JS and CSS for specific pages
     *
     * @param string $hook Current admin page hook.
     */
    public function enqueue_admin_scripts( $hook ) {
        global $pagenow;

        // phpcs:ignore WordPress.Security.NonceVerification.Recommended
        if ( isset( $_GET['page'] ) && sanitize_text_field( wp_unslash( $_GET['page'] ) ) === 'webnlive_ai_assistant_content_generator' ) {
            $this->load_common_assets();
        }

        // Post editor pages (for metaboxes)
        if ( in_array( $pagenow, array( 'post.php', 'post-new.php' ), true ) ) {
            $this->load_common_assets();
        }
    }

    /**
     * Load the common JS script and common CSS
     */
    private function load_common_assets() {
        // Common JS
        wp_enqueue_script(
            'webnlive-ai-assistant-common-scripts',
            plugin_dir_url( __FILE__ ) . '../assets/js/common-scripts.js',
            array( 'jquery' ),
            '1.0.0',
            true
        );

        // Common CSS
        wp_enqueue_style(
            'webnlive-ai-assistant-common-style',
            plugin_dir_url( __FILE__ ) . '../assets/css/common-style.css',
            array(),
            '1.0.0'
        );
    }
}

// Initialize admin class
new Webnlive_AI_Assistant_Admin();

/**
 * Generate content based on the selected API method and model.
 *
 * @param string $prompt     The content prompt from the user.
 * @param string $api_method The selected API method (openai, gemini, openrouter).
 * @param string $api_model  The selected API model (e.g., gpt-4, gemini-1).
 * @param string $api_key    Optional. API key for the selected method. Defaults to settings.
 *
 * @return string The generated content or an error message.
 */
function webnlive_ai_assistant_generate_content( $prompt, $api_method = '', $api_model = '', $api_key = '' ) {

	// Sanitize inputs.
	$prompt     = sanitize_text_field( $prompt );
	$api_method = sanitize_text_field( $api_method );
	$api_model  = sanitize_text_field( $api_model );

	// Default API keys from settings.
	$default_keys = [
		'openai'      => get_option( 'webnlive_ai_assistant_openai_api_key' ),
		'gemini'      => get_option( 'webnlive_ai_assistant_gemini_api_key' ),
		'openrouter'  => get_option( 'webnlive_ai_assistant_openrouter_api_key' ),
	];

	// Use provided API key or fallback to default.
	$api_key = ! empty( $api_key ) ? sanitize_text_field( $api_key ) : ( $default_keys[ $api_method ] ?? '' );

	// Check if API key exists.
	if ( empty( $api_key ) ) {
		return sprintf(
			/* translators: %s: API method name */
			__( 'The API key for %s is missing. Please provide a valid API key in the settings.', 'webnlive-ai-assistant' ),
			ucfirst( $api_method )
		);
	}

	// Generate content based on API method.
	switch ( $api_method ) {
		case 'openai':
			return webnlive_ai_assistant_generate_content_from_openai( $prompt, $api_key, $api_model );

		case 'gemini':
			return webnlive_ai_assistant_generate_content_from_gemini( $prompt, $api_key, $api_model );

		case 'openrouter':
			return webnlive_ai_assistant_generate_content_from_openrouter( $prompt, $api_key, $api_model );

		default:
			return __( 'Invalid API method selected. Please choose a valid method.', 'webnlive-ai-assistant' );
	}
}

/**
 * AJAX handler for real-time content generation.
 */
add_action( 'wp_ajax_webnlive_ai_assistant_generate_content', 'webnlive_ai_assistant_generate_content_ajax' );

function webnlive_ai_assistant_generate_content_ajax() {

	// Nonce verification
    if ( ! isset( $_POST['security'] ) || 
         ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['security'] ) ), 'webnlive_ai_assistant_nonce' ) ) {
    
        wp_send_json_error( [ 'message' => __( 'Invalid security token.', 'webnlive-ai-assistant' ) ] );
        wp_die();
    }
    
    // Capability check
    if ( ! current_user_can( 'edit_posts' ) ) {
    	wp_send_json_error( [ 'message' => __( 'You do not have permission to perform this action.', 'webnlive-ai-assistant' ) ] );
    	wp_die();
    }

	// Validate inputs.
	$prompt     = isset( $_POST['prompt'] ) ? sanitize_text_field( wp_unslash( $_POST['prompt'] ) ) : '';
	$api_method = isset( $_POST['api_method'] ) ? sanitize_text_field( wp_unslash( $_POST['api_method'] ) ) : '';
	$api_model  = isset( $_POST['api_model'] ) ? sanitize_text_field( wp_unslash( $_POST['api_model'] ) ) : '';

	if ( empty( $prompt ) || empty( $api_method ) || empty( $api_model ) ) {
		wp_send_json_error( [ 'message' => __( 'Prompt, API method, or model is missing.', 'webnlive-ai-assistant' ) ] );
	}

	// Generate content.
	$result = webnlive_ai_assistant_generate_content( $prompt, $api_method, $api_model );

	// Handle missing API key error.
	if ( strpos( $result, 'API key is missing' ) !== false ) {
		wp_send_json_error( [ 'message' => $result ] );
	}

	// Handle generic errors.
	if ( is_wp_error( $result ) || empty( $result ) ) {
		wp_send_json_error( [ 'message' => __( 'Failed to generate content. Please try again.', 'webnlive-ai-assistant' ) ] );
	}

	wp_send_json_success( [ 'content' => $result ] );
}