<?php
// Prevent direct access to this file
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Add metabox with a button to trigger the content generation form
function webnlive_ai_assistant_add_content_generator_metabox() {
    add_meta_box(
        'webnlive_ai_assistant_content_generator_metabox', // ID
        __( 'AI Assistant', 'webnlive-ai-assistant' ), // Title
        'webnlive_ai_assistant_content_generator_metabox_callback', // Callback function
        'post', // Post type
        'normal', // Context (Position in the editor, normal will place it below the title field)
        'high' // Priority
    );
}
add_action( 'add_meta_boxes', 'webnlive_ai_assistant_add_content_generator_metabox' );

function webnlive_ai_assistant_admin_assets($hook) {
    global $post;

    if (
        ($hook === 'post.php' || $hook === 'post-new.php') &&
        isset($post) && $post->post_type === 'post'
    ) {
        // CSS
        wp_enqueue_style(
            'webnlive-ai-assistant-admin-style',
            plugin_dir_url(__FILE__) . '../assets/css/class-metabox.css',
            [],
            '1.0.0'
        );

        // JavaScript
        wp_enqueue_script(
            'webnlive-ai-assistant-metabox-js',
            plugin_dir_url(__FILE__) . '../assets/js/class-metabox.js',
            ['jquery'],
            '1.0.1',
            true
        );

        // Localize JS variables (nonce, ajaxurl, error messages)
        wp_localize_script('webnlive-ai-assistant-metabox-js', 'webnlive_ai_assistant', [
            'ajax_url'         => admin_url('admin-ajax.php'),
            'nonce'            => wp_create_nonce('webnlive_ai_assistant_nonce'),
            'prompt_error'     => __('Please write a prompt before generating content.', 'webnlive-ai-assistant'),
            'api_method_error' => __('Please select an API method.', 'webnlive-ai-assistant'),
            'api_model_error'  => __('Please select an API model.', 'webnlive-ai-assistant'),
            'ajax_error'       => __('An unexpected error occurred.', 'webnlive-ai-assistant')
        ]);
    }
}
add_action('admin_enqueue_scripts', 'webnlive_ai_assistant_admin_assets');

/**
 * Render the AI Assistant Content Generator metabox.
 *
 * @param WP_Post $post The current post object.
 */
function webnlive_ai_assistant_content_generator_metabox_callback( $post ) {
    // Get default API method and model from options (with fallbacks).
    $default_api_method = get_option( 'webnlive_ai_assistant_default_api_method', 'openai' );
    $default_api_model  = get_option( 'webnlive_ai_assistant_default_api_model', 'gpt-3.5-turbo' );
    
    // Initialize selected method and model with defaults.
    $selected_api_method = $default_api_method;
    $selected_api_model  = $default_api_model;
    
    // Capability check.
    if ( ! current_user_can( 'edit_posts', $post->ID ) ) {
        return;
    }
    
    if ( isset( $_POST['webnlive_ai_assistant_nonce'] ) && 
     wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['webnlive_ai_assistant_nonce'] ) ), 'webnlive_ai_assistant_action' ) ) {

        $selected_api_method = isset($_POST['webnlive_ai_assistant_api_method'])
            ? sanitize_text_field( wp_unslash($_POST['webnlive_ai_assistant_api_method']) )
            : $default_api_method;
    
        $selected_api_model = isset($_POST['webnlive_ai_assistant_api_model'])
            ? sanitize_text_field( wp_unslash($_POST['webnlive_ai_assistant_api_model']) )
            : $default_api_model;
        }
        
        // Get available models for UI or JavaScript.
        $models = webnlive_ai_assistant_get_models_by_method( $selected_api_method );
        ?>
  
    <!-- AI Assistant Builder Button -->
    <button 
        type="button" 
        id="webnlive_ai_assistant_open_generator" 
        class="webnlive-ai-button">
        <?php esc_html_e( 'AI Assistant', 'webnlive-ai-assistant' ); ?>
        <span class="dashicons dashicons-plus-alt"></span>
    </button>

    <div id="webnlive_ai_assistant_content_generator_section" class="metabox-content-generator-section">
        <!-- Prompt Box Container -->
        <div class="prompt-box-container">
            
            <!-- Prompt Box -->
            <label for="webnlive_ai_assistant_prompt_box">
                <?php esc_html_e( 'Enter Your Prompt:', 'webnlive-ai-assistant' ); ?>
            </label>
            <textarea 
                id="webnlive_ai_assistant_prompt_box" 
                class="metabox-promt-box-textarea" 
                name="webnlive_ai_assistant_prompt_box" 
                rows="2">
            </textarea>

            <!-- API Method and Model Selection -->
            <div class="method_mode_selection">

                <!-- API Method Section -->
                <div class="method_selection_inner">
                    <label for="webnlive_ai_assistant_api_method">
                        <?php esc_html_e( 'API Method:', 'webnlive-ai-assistant' ); ?>
                    </label>
                    <select 
                        id="webnlive_ai_assistant_api_method" 
                        name="webnlive_ai_assistant_api_method" 
                        class="metabox-api-method">
                        <option value="openai" <?php selected( $selected_api_method, 'openai' ); ?>>
                            <?php esc_html_e( 'OpenAI', 'webnlive-ai-assistant' ); ?>
                        </option>
                        <option value="gemini" <?php selected( $selected_api_method, 'gemini' ); ?>>
                            <?php esc_html_e( 'Gemini', 'webnlive-ai-assistant' ); ?>
                        </option>
                        <option value="openrouter" <?php selected( $selected_api_method, 'openrouter' ); ?>>
                            <?php esc_html_e( 'OpenRouter', 'webnlive-ai-assistant' ); ?>
                        </option>
                    </select>
                </div>

                <!-- API Model Section -->
                <div class="model_selection_inner">
                    <label for="webnlive_ai_assistant_api_model">
                        <?php esc_html_e( 'API Model:', 'webnlive-ai-assistant' ); ?>
                    </label>
                    <select 
                        id="webnlive_ai_assistant_api_model" 
                        class="model_selection" 
                        name="webnlive_ai_assistant_api_model">
                        <?php
                        $models_for_method = webnlive_ai_assistant_get_models_by_method( $selected_api_method );
                        foreach ( $models_for_method as $model_value => $model_label ) {
                            printf(
                                '<option value="%s" %s>%s</option>',
                                esc_attr( $model_value ),
                                selected( $selected_api_model, $model_value, false ),
                                esc_html( $model_label )
                            );
                        }
                        ?>
                    </select>
                </div>
            </div><!-- .method_mode_selection -->

            <!-- Generate Content and Advanced Options Buttons -->
            <div class="generate_content_adv_option">
                <button 
                    type="button" 
                    id="webnlive_ai_assistant_generate_content_btn" 
                    class="metabox-generate-btn">
                    <?php esc_html_e( 'Generate & Optimize Content', 'webnlive-ai-assistant' ); ?>
                </button>

                <button 
                    id="webnlive_ai_assistant_adjustment_btn" 
                    class="advance-option-btn">
                    <?php esc_html_e( 'Advanced Options', 'webnlive-ai-assistant' ); ?>
                    <span class="dashicons dashicons-plus-alt"></span>
                </button>
            </div>

            <!-- Call WPAccordionCommonFiles -->
            <?php
            if ( ! defined( 'WEBNLIVE_AI_ASSISTANT_PLUGIN_DIR' ) ) {
                define( 'WEBNLIVE_AI_ASSISTANT_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
            }
            
            $webnlive_ai_assistant_file_path = WEBNLIVE_AI_ASSISTANT_PLUGIN_DIR . 'includes/class-accordion-common.php';
            
            if ( file_exists( $webnlive_ai_assistant_file_path ) ) {
                include $webnlive_ai_assistant_file_path;
            } else {
                if ( is_admin() ) {
                    printf(
                        '<div class="notice notice-error"><p>%s %s</p></div>',
                        esc_html__( 'File not found:', 'webnlive-ai-assistant' ),
                        esc_html( $webnlive_ai_assistant_file_path )
                    );
                }
            }
            ?>

            <!-- Loading Spinner -->
            <div id="webnlive-ai-assistant-loader-container" class="loading-spinner">
                <div class="webnlive-ai-assistant-spinner"></div>
                <p>
                    <?php esc_html_e( 'Content Generating... Please wait.', 'webnlive-ai-assistant' ); ?>
                </p>
            </div>

            <!-- Preview Modal -->
            <div id="webnlive_ai_assistant_preview_modal" class="preview-modal-section">
                <h3>
                    <?php esc_html_e( 'Preview Generated Content', 'webnlive-ai-assistant' ); ?>
                </h3>
                <div id="webnlive_ai_assistant_preview_content" class="preview-content-section"></div>
                <div>
                    <button id="webnlive_ai_assistant_copy_content" class="copy-btn">
                        <?php esc_html_e( 'Copy', 'webnlive-ai-assistant' ); ?>
                    </button>
                    <button 
                        id="webnlive_ai_assistant_insert_content" 
                        class="button button-primary insert-btn">
                        <?php esc_html_e( 'Insert', 'webnlive-ai-assistant' ); ?>
                    </button>
                </div>
            </div>
        </div><!-- .prompt-box-container -->
    </div><!-- .metabox-content-generator-section -->
    <?php
}

/**
 * Enqueue assets for the AI Assistant metabox.
 *
 * @param string $hook The current admin page.
 */
function webnlive_ai_assistant_enqueue_assets( $hook ) {
    global $post;

    // Load only on post edit/add-new pages for 'post' post type
    if ( ( $hook === 'post.php' || $hook === 'post-new.php' ) && isset( $post ) && $post->post_type === 'post' ) {

        // Enqueue CSS
        wp_enqueue_style(
            'webnlive-ai-assistant-metabox-css',
            plugin_dir_url( __FILE__ ) . 'assets/css/class-metabox.css',
            array(),
            '1.0.0'
        );

        // Enqueue JS (Vanilla JS)
        wp_enqueue_script(
            'webnlive-ai-assistant-metabox-js',
            plugin_dir_url( __FILE__ ) . 'assets/js/metabox.js', // Metabox-specific JS
            array(), // No jQuery dependency
            '1.0.0',
            true
        );

        // Localize all messages and data for JS
        wp_localize_script(
            'webnlive-ai-assistant-metabox-js',
            'webnlive_ai_assistant',
            array(
                'ajax_url' => admin_url('admin-ajax.php'),
                'nonce'    => wp_create_nonce('webnlive_ai_assistant_nonce'),
                'messages' => array(
                    'empty_prompt'      => __( 'Please enter a prompt.', 'webnlive-ai-assistant' ),
                    'select_api_method' => __( 'Please select an API method.', 'webnlive-ai-assistant' ),
                    'select_api_model'  => __( 'Please select an API model.', 'webnlive-ai-assistant' ),
                    'editor_missing'    => __( 'Editor not found!', 'webnlive-ai-assistant' ),
                    'generate_error'    => __( 'Failed to generate content.', 'webnlive-ai-assistant' ),
                    'server_error'      => __( 'Server error occurred.', 'webnlive-ai-assistant' ),
                    'copy_success'      => __( 'Content copied to clipboard!', 'webnlive-ai-assistant' ),
                ),
                'models' => webnlive_ai_assistant_get_models_by_method(''),
            )
        );
    }
}
add_action( 'admin_enqueue_scripts', 'webnlive_ai_assistant_enqueue_assets' );

/**
 * Handle content generation AJAX request.
 */
add_action( 'wp_ajax_webnlive_ai_assistant_generate_content', 'webnlive_ai_assistant_generate_content_handler' );
// Handle AJAX content generation for metabox
function webnlive_ai_assistant_generate_metabox_content_handler() {

    // 1. Nonce verification
    if ( ! isset( $_POST['nonce'] ) || 
         ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'webnlive_ai_assistant_generate_content_nonce' ) ) {
    
        wp_send_json_error( [ 'error' => __( 'Security check failed.', 'webnlive-ai-assistant' ) ] );
        wp_die(); // Terminate execution
    }

    // 2 Capability check
    if ( ! current_user_can( 'edit_posts' ) ) {
        wp_send_json_error( [ 'error' => __( 'You do not have permission to perform this action.', 'webnlive-ai-assistant' ) ] );
        wp_die();
    }

    // 3 Validate and sanitize inputs
    $prompt     = isset( $_POST['prompt'] ) ? sanitize_text_field( wp_unslash( $_POST['prompt'] ) ) : '';
    $api_method = isset( $_POST['api_method'] ) ? sanitize_text_field( wp_unslash( $_POST['api_method'] ) ) : '';
    $api_model  = isset( $_POST['api_model'] ) ? sanitize_text_field( wp_unslash( $_POST['api_model'] ) ) : '';

    // 4 Check for required fields
    if ( empty( $prompt ) ) {
        wp_send_json_error( [ 'error' => __( 'Prompt cannot be empty.', 'webnlive-ai-assistant' ) ] );
        wp_die();
    }

    if ( empty( $api_method ) || empty( $api_model ) ) {
        wp_send_json_error( [ 'error' => __( 'API method or model is missing.', 'webnlive-ai-assistant' ) ] );
        wp_die();
    }

    // 5 Check if API Key is configured
    $api_key = get_option( "webnlive_ai_assistant_{$api_method}_api_key" );
    if ( empty( $api_key ) ) {
        wp_send_json_error( [ 'error' => __( 'API Key is not configured.', 'webnlive-ai-assistant' ) ] );
        wp_die();
    }

    // Call the content generation logic (implement webnlive_ai_assistant_generate_content function)
    $generated_content = webnlive_ai_assistant_generate_content( $prompt, $api_method, $api_model );

    // Check if content generation failed
    if ( ! $generated_content ) {
        wp_send_json_error( [ 'error' => __( 'Content generation failed.', 'webnlive-ai-assistant' ) ] );
    }

    // Return generated content
    wp_send_json_success( [ 'generated_content' => $generated_content ] );
}