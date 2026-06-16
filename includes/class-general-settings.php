<?php
/**
 * General Settings for webnlive-ai-assistant Plugin.
 *
 * @package Webnlive_AI_Assistant
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register plugin settings.
 *
 * @return void
 */
function webnlive_ai_assistant_register_settings() {

	// Register settings.
	register_setting(
		'webnlive_ai_assistant_settings_group',
		'webnlive_ai_assistant_default_api_method',
		[
			'sanitize_callback' => 'sanitize_text_field',
		]
	);

	register_setting(
		'webnlive_ai_assistant_settings_group',
		'webnlive_ai_assistant_default_api_model',
		[
			'sanitize_callback' => 'sanitize_text_field',
		]
	);

	register_setting(
		'webnlive_ai_assistant_settings_group',
		'webnlive_ai_assistant_enable_seo',
		[
			'sanitize_callback' => 'webnlive_ai_assistant_sanitize_checkbox',
		]
	);

	register_setting(
		'webnlive_ai_assistant_settings_group',
		'webnlive_ai_assistant_enable_grammar_check',
		[
			'sanitize_callback' => 'webnlive_ai_assistant_sanitize_checkbox',
		]
	);

	register_setting(
		'webnlive_ai_assistant_settings_group',
		'webnlive_ai_assistant_enable_plagiarism_check',
		[
			'sanitize_callback' => 'webnlive_ai_assistant_sanitize_checkbox',
		]
	);

	register_setting(
		'webnlive_ai_assistant_settings_group',
		'webnlive_ai_assistant_openai_api_key',
		[
			'sanitize_callback' => 'sanitize_text_field',
		]
	);

	register_setting(
		'webnlive_ai_assistant_settings_group',
		'webnlive_ai_assistant_gemini_api_key',
		[
			'sanitize_callback' => 'sanitize_text_field',
		]
	);

	register_setting(
		'webnlive_ai_assistant_settings_group',
		'webnlive_ai_assistant_openrouter_api_key',
		[
			'sanitize_callback' => 'sanitize_text_field',
		]
	);

	// Add General Settings Section.
	add_settings_section(
        'webnlive_ai_assistant_general_settings_section',
        null, // empty header safely
        'webnlive_ai_assistant_render_api_keys_accordion',
        'webnlive_ai_assistant_general_settings'
    );

	// Add API method dropdown.
	add_settings_field(
		'webnlive_ai_assistant_select_api_method',
		__( 'Select Default API Method', 'webnlive-ai-assistant' ),
		'webnlive_ai_assistant_render_api_method_dropdown',
		'webnlive_ai_assistant_general_settings',
		'webnlive_ai_assistant_general_settings_section',
		[ 'option' => 'webnlive_ai_assistant_default_api_method' ]
	);

	// Add API model dropdown.
	add_settings_field(
		'webnlive_ai_assistant_default_api_model',
		__( 'Select Default API Model', 'webnlive-ai-assistant' ),
		'webnlive_ai_assistant_render_api_model_dropdown',
		'webnlive_ai_assistant_general_settings',
		'webnlive_ai_assistant_general_settings_section',
		[ 'option' => 'webnlive_ai_assistant_default_api_model' ]
	);

	// Add toggle fields (SEO/Grammar/Plagiarism).
	webnlive_ai_assistant_add_toggle_fields();
}

/**
 * Hook settings registration into admin_init.
 */
add_action( 'admin_init', 'webnlive_ai_assistant_register_settings' );

/**
 * Add toggle fields to general settings.
 *
 * @return void
 */
function webnlive_ai_assistant_add_toggle_fields() {

	// Enable SEO.
	add_settings_field(
		'webnlive_ai_assistant_enable_seo',
		webnlive_ai_assistant_add_tooltip_icon(
			__( 'Enable SEO Optimization', 'webnlive-ai-assistant' ),
			__( 'Enable to prioritize SEO best practices, like keyword optimization and concise structure.', 'webnlive-ai-assistant' )
		),
		'webnlive_ai_assistant_render_switch',
		'webnlive_ai_assistant_general_settings',
		'webnlive_ai_assistant_general_settings_section',
		[ 'option' => 'webnlive_ai_assistant_enable_seo' ]
	);

	// Grammar Checking.
	add_settings_field(
		'webnlive_ai_assistant_enable_grammar_check',
		webnlive_ai_assistant_add_tooltip_icon(
			__( 'Grammar Checking', 'webnlive-ai-assistant' ),
			__( 'Enable to ensure content is grammatically correct and polished.', 'webnlive-ai-assistant' )
		),
		'webnlive_ai_assistant_render_switch',
		'webnlive_ai_assistant_general_settings',
		'webnlive_ai_assistant_general_settings_section',
		[ 'option' => 'webnlive_ai_assistant_enable_grammar_check' ]
	);

	// Plagiarism Checking.
	add_settings_field(
		'webnlive_ai_assistant_enable_plagiarism_check',
		webnlive_ai_assistant_add_tooltip_icon(
			__( 'Plagiarism Checking', 'webnlive-ai-assistant' ),
			__( 'Enable to check and avoid duplicate or plagiarized content.', 'webnlive-ai-assistant' )
		),
		'webnlive_ai_assistant_render_switch',
		'webnlive_ai_assistant_general_settings',
		'webnlive_ai_assistant_general_settings_section',
		[ 'option' => 'webnlive_ai_assistant_enable_plagiarism_check' ]
	);
}

/**
 * Render Plagiarism Checking / Toggle Switch
 *
 * @param array $args Field arguments.
 */
function webnlive_ai_assistant_render_switch( $args ) {
    $option = ! empty( $args['option'] ) ? $args['option'] : '';
    $value  = get_option( $option, 0 );
    ?>
    <label class="webnlive-ai-assistant-switch" for="<?php echo esc_attr( $option ); ?>">
        <input 
            type="checkbox" 
            name="<?php echo esc_attr( $option ); ?>" 
            id="<?php echo esc_attr( $option ); ?>" 
            value="1" 
            <?php checked( 1, $value ); ?> 
        />
        <span class="webnlive-ai-assistant-slider"></span>
    </label>
    <?php
}

/**
 * Render API Method Dropdown
 *
 * @param array $args Field arguments.
 */
function webnlive_ai_assistant_render_api_method_dropdown( $args ) {
    // Define API Methods.
    $api_methods = array( 
        'openai'     => __( 'OpenAI', 'webnlive-ai-assistant' ),
        'gemini'     => __( 'Gemini', 'webnlive-ai-assistant' ),
        'openrouter' => __( 'OpenRouter', 'webnlive-ai-assistant' ),
    );

    $selected_method = get_option( 'webnlive_ai_assistant_default_api_method', 'openai' );
    ?>
    <div class="webnlive-ai-assistant-field-wrapper">
        <select 
            id="webnlive_ai_assistant_default_api_method" 
            name="webnlive_ai_assistant_default_api_method"
            class="regular-text"
        >
            <?php foreach ( $api_methods as $value => $label ) : ?>
                <option 
                    value="<?php echo esc_attr( $value ); ?>" 
                    <?php selected( $selected_method, $value ); ?>
                >
                    <?php echo esc_html( $label ); ?>
                </option>
            <?php endforeach; ?>
        </select>
        <p class="description">
            <?php esc_html_e( 'Select the default API method for content generation.', 'webnlive-ai-assistant' ); ?>
        </p>
    </div>
    <?php
}

/**
 * Render API Model Dropdown
 *
 * @param array $args Field arguments.
 */
function webnlive_ai_assistant_render_api_model_dropdown( $args ) {

    // Define models for each API method
    $models = array(
        'openai' => array(
            'gpt-4'          => __( 'GPT-4: Advanced & Multi-motive', 'webnlive-ai-assistant' ),
            'gpt-3.5-turbo'  => __( 'GPT-3.5 Turbo: Faster & Cost-efficient', 'webnlive-ai-assistant' ),
        ),
        'gemini' => array(
        'gemini-2.0-flash-lite' => __( 'Gemini 2.0 Flash-Lite: Fast & Efficient Performance', 'webnlive-ai-assistant' ),
        'gemini-2.0-flash'      => __( 'Gemini 2.0 Flash: High-Performance Model for Complex Tasks', 'webnlive-ai-assistant' ),
        'gemini-2.0-pro'        => __( 'Gemini 2.0 Pro: Advanced Pro Version for High-Level Projects', 'webnlive-ai-assistant' ),
    ),

        'openrouter' => array(
            'google/gemma-3-27b-it:free' => __( 'Google 3-27b it: Multimodality, Improved Math (Free)', 'webnlive-ai-assistant' ),
            'rekaai/reka-flash-3:free' => __( 'Rekaai Flash-3: Best for Chat, Coding (free)', 'webnlive-ai-assistant' ),
            'cognitivecomputations/dolphin3.0-r1-mistral-24b:free' => __( 'Dolphin 3.0 R1: Best for Coding, Math (Free)', 'webnlive-ai-assistant' ),
            'deepseek/deepseek-r1-distill-llama-70b:free' => __( 'DeepSeek R1 Distill Liama: enabling competitive performance (free)', 'webnlive-ai-assistant' ),
            'google/gemma-3n-e4b-it:free' => __( 'Google Gemma 3N E4B IT: Multimodality, Improved Math (Free)', 'webnlive-ai-assistant' ),
            'meta-llama/llama-3.3-8b-instruct:free' => __( 'Meta LLaMA 3.3 8B Instruct: Instruction-tuned, Efficient & Free', 'webnlive-ai-assistant' ),
        ),

    );

    $selected_method = get_option( 'webnlive_ai_assistant_default_api_method', 'openai' );
    $selected_model  = get_option( 'webnlive_ai_assistant_default_api_model', 'gpt-3.5-turbo' );

    $available_models = isset( $models[ $selected_method ] ) ? $models[ $selected_method ] : array();
    ?>
    <div class="webnlive-ai-assistant-field-wrapper">
        <select 
            id="webnlive_ai_assistant_default_api_model" 
            name="webnlive_ai_assistant_default_api_model" 
            class="regular-text"
            data-selected="<?php echo esc_attr( $selected_model ); ?>"
        >
            <?php foreach ( $available_models as $value => $label ) : ?>
                <option value="<?php echo esc_attr( $value ); ?>" <?php selected( $selected_model, $value ); ?>>
                    <?php echo esc_html( $label ); ?>
                </option>
            <?php endforeach; ?>
        </select>
        <p class="description">
            <?php esc_html_e( 'Select the default API model based on the selected method.', 'webnlive-ai-assistant' ); ?>
        </p>
    </div>
    <?php
}

/**
 * Dynamic Model Update Script
 * This script updates the "Default API Model" dropdown based on selected API method.
 * Using inline JS via admin_footer as per WordPress coding standards for admin pages.
 */
function webnlive_ai_assistant_enqueue_settings_assets($hook) {
    
        // Only load assets on the General Settings admin page
        
        // phpcs:ignore WordPress.Security.NonceVerification.Recommended
        if ( ! isset( $_GET['page'] ) || sanitize_text_field( wp_unslash( $_GET['page'] ) ) !== 'webnlive_ai_assistant_general_settings' ) {
            return;
        }
    
        // Capability check: only allow users who can edit posts
        if ( ! current_user_can( 'edit_posts' ) ) {
            return;
        }
            
        // CSS
        wp_enqueue_style(
            'webnlive-style',
            WEBNLIVE_PLUGIN_URL . 'assets/css/style.css',
            array(),
            filemtime(WEBNLIVE_PLUGIN_PATH . 'assets/css/style.css')
        );
    
        // Frontend / common scripts.js (if needed in admin)
        wp_enqueue_script(
            'webnlive-scripts-js',
            WEBNLIVE_PLUGIN_URL . 'assets/js/scripts.js',
            array('jquery'),
            filemtime(WEBNLIVE_PLUGIN_PATH . 'assets/js/scripts.js'),
            true
        );
    
        // Admin-specific JS
        wp_enqueue_script(
            'webnlive-admin-js',
            WEBNLIVE_PLUGIN_URL . 'assets/js/admin.js',
            array('jquery'),
            filemtime(WEBNLIVE_PLUGIN_PATH . 'assets/js/admin.js'),
            true
        );

    // Inject dynamic models for dropdown
    $models = array(
        'openai' => array(
            'gpt-4' => 'GPT-4: Advanced & Multi-motive',
            'gpt-3.5-turbo' => 'GPT-3.5 Turbo: Faster & Cost-efficient'
        ),
        'gemini' => array(
            'gemini-2.0-flash-lite' => 'Gemini 2.0 Flash-Lite: Fast & Efficient Performance',
            'gemini-2.0-flash'      => 'Gemini 2.0 Flash: High-Performance Model for Complex Tasks',
            'gemini-2.0-pro'        => 'Gemini 2.0 Pro: Advanced Pro Version for High-Level Projects'
    ),

        'openrouter' => array(
            'google/gemma-3-27b-it:free' => 'Google 3-27b it: Multimodality, Improved Math (Free)',
            'rekaai/reka-flash-3:free' => 'Rekaai Flash-3: Best for Chat, Coding (free)',
            'cognitivecomputations/dolphin3.0-r1-mistral-24b:free' => 'Dolphin 3.0 R1: Best for Coding, Math (Free)',
            'deepseek/deepseek-r1-distill-llama-70b:free' => 'DeepSeek R1 Distill Liama: enabling competitive performance (free)',
            'google/gemma-3n-e4b-it:free' => 'Google Gemma 3N E4B IT: Multimodality, Improved Math (Free)',
            'meta-llama/llama-3.3-8b-instruct:free' => 'Meta LLaMA 3.3 8B Instruct: Instruction-tuned, Efficient & Free'
        ),

    );

    // Inject models before both scripts
    wp_add_inline_script(
        'webnlive-scripts-js',
        'const webnliveModels = ' . wp_json_encode($models) . ';',
        'before'
    );
}
add_action('admin_enqueue_scripts', 'webnlive_ai_assistant_enqueue_settings_assets');

/**
 * Add Tooltip Icon to Label
 */
function webnlive_ai_assistant_add_tooltip_icon( $label, $tooltip ) {
    return sprintf(
        '%s <span class="dashicons dashicons-info" title="%s" style="cursor: help; color: #0073aa;"></span>',
        $label,
        esc_attr( $tooltip )
    );
}

// Sanitize API Keys
add_filter( 'sanitize_option_webnlive_ai_assistant_openai_api_key', 'webnlive_ai_assistant_validate_api_key', 10, 2 );
add_filter( 'sanitize_option_webnlive_ai_assistant_gemini_api_key', 'webnlive_ai_assistant_validate_api_key', 10, 2 );
add_filter( 'sanitize_option_webnlive_ai_assistant_openrouter_api_key', 'webnlive_ai_assistant_validate_api_key', 10, 2 );

/**
 * General settings page callback.
 */
function webnlive_ai_assistant_general_settings_page() {
    ?>
    <div class="wrap">
        <h1><?php esc_html_e( 'General Settings', 'webnlive-ai-assistant' ); ?></h1>
        <div class="general-settings-hints">
            <p><strong>Step 1:</strong> Enter your API key from the <strong>API Keys Management section</strong> below and start generating content effortlessly.</p>
            <p><strong>Step 2:</strong> Don’t have an API key? Please visit the provider links listed below (OpenAI, Gemini, OpenRouter) to create one and enter it into the respective field.</p>
            <p><strong>Step 3:</strong> Choose default API methods and models from Select <strong>Default API Method</strong> & <strong>Select Default API Model</strong>—they’ll auto-apply across all pages.</p>
            <p><strong>Step 4:</strong>  Flip the switches to enable basic <strong>SEO-friendly</strong>, <strong>error-free</strong>, and <strong>plagiarism-free</strong> content features for flexible control.
</p>
         </div>
        <form method="post" action="options.php">
            <?php
            settings_fields( 'webnlive_ai_assistant_settings_group' );
            do_settings_sections( 'webnlive_ai_assistant_general_settings' );
            submit_button();
            ?>
        </form>
        
        <?php
        
        // Handle success or error notices after settings are updated
        
        // phpcs:ignore WordPress.Security.NonceVerification.Recommended
            $settings_updated = isset( $_GET['settings-updated'] ) ? sanitize_text_field( wp_unslash( $_GET['settings-updated'] ) ) : '';
            if ( $settings_updated === 'true' || $settings_updated === '1' )  {
            
                // Fetch API keys from settings
                $openai_api_key     = get_option( 'webnlive_ai_assistant_openai_api_key', '' );
                $gemini_api_key     = get_option( 'webnlive_ai_assistant_gemini_api_key', '' );
                $openrouter_api_key = get_option( 'webnlive_ai_assistant_openrouter_api_key', '' );
            
                $errors           = [];
                $success_messages = [];

            // Validate OpenAI API key
            if ( ! empty( $openai_api_key ) ) {
                $validation_result = webnlive_ai_assistant_validate_api_key_with_server( $openai_api_key, 'openai' );
                if ( $validation_result === true ) {
                    $success_messages[] = __( 'OpenAI API Key is valid and saved successfully!', 'webnlive-ai-assistant' );
                } else {
                    $errors[] = $validation_result;
                }
            }

            // Validate Gemini API key
            if ( ! empty( $gemini_api_key ) ) {
                $validation_result = webnlive_ai_assistant_validate_api_key_with_server( $gemini_api_key, 'gemini' );
                if ( $validation_result === true ) {
                    $success_messages[] = __( 'Gemini API Key is valid and saved successfully!', 'webnlive-ai-assistant' );
                } else {
                    $errors[] = $validation_result;
                }
            }

			
			
           // Validate OpenRouter API key
			if ( ! empty( $openrouter_api_key ) ) {
				$validation_result = webnlive_ai_assistant_validate_api_key_with_server( $openrouter_api_key, 'openrouter' );

				if ( is_wp_error( $validation_result ) ) {
					$errors[] = $validation_result->get_error_message();
				} elseif ( $validation_result === true ) {
					$success_messages[] = __( 'OpenRouter API Key is valid and saved successfully!', 'webnlive-ai-assistant' );
				} else {
					$errors[] = __( 'Invalid OpenRouter API Key. Please check and try again.', 'webnlive-ai-assistant' );
				}
			}
			
            // If no API keys provided
            if ( empty( $openai_api_key ) && empty( $gemini_api_key ) && empty( $openrouter_api_key ) ) {
                $errors[] = __( 'Save failed! Please provide at least one valid API key.', 'webnlive-ai-assistant' );
            }

            // Display errors or success messages
            foreach ( $errors as $error ) {
                add_settings_error( 'webnlive_ai_assistant_messages', 'webnlive_ai_assistant_error', $error, 'error' );
            }

            foreach ( $success_messages as $success ) {
                add_settings_error( 'webnlive_ai_assistant_messages', 'webnlive_ai_assistant_success', $success, 'updated' );
            }

            settings_errors( 'webnlive_ai_assistant_messages' );
        }
        ?>
    </div>
    <?php
}

/**
 * Save General Settings
 */
add_action( 'admin_post_webnlive_ai_assistant_save_settings', 'webnlive_ai_assistant_save_settings' );
function webnlive_ai_assistant_save_settings() {
    
    // Capability check
    if ( ! current_user_can( 'manage_options' ) ) {
            wp_die( esc_html__( 'You do not have sufficient permissions to access this page.', 'webnlive-ai-assistant' ) );
    }

   // Verify nonce for security
    if ( ! isset( $_POST['webnlive_ai_assistant_nonce'] ) || 
         ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['webnlive_ai_assistant_nonce'] ) ), 'webnlive_ai_assistant_save_settings_action' ) ) {
    
        wp_die(
            esc_html__( 'Security check failed.', 'webnlive-ai-assistant' )
        );
    }

    // Check and save POST values
    if ( isset( $_POST['webnlive_ai_assistant_default_api_method'] ) ) {
    update_option(
        'webnlive_ai_assistant_default_api_method',
        sanitize_text_field( wp_unslash( $_POST['webnlive_ai_assistant_default_api_method'] ) )
        );
    }
    
    if ( isset( $_POST['webnlive_ai_assistant_default_api_model'] ) ) {
        update_option(
            'webnlive_ai_assistant_default_api_model',
            sanitize_text_field( wp_unslash( $_POST['webnlive_ai_assistant_default_api_model'] ) )
        );
    }

    // Redirect back to settings page with updated query
    wp_safe_redirect( admin_url( 'options-general.php?page=webnlive-ai-assistant-settings&settings-updated=true' ) );
    exit();
}

/**
 * Render API Keys Accordion Section
 */
function webnlive_ai_assistant_render_api_keys_accordion() {
    ?>
    <div class="webnlive-ai-assistant-settings-wrapper">

        <!-- Title -->
        <div class="webnlive-ai-assistant-settings-title">
            <h4><?php esc_html_e( 'API Keys Management', 'webnlive-ai-assistant' ); ?></h4>
        </div>

        <!-- Accordion Wrapper -->
        <div class="webnlive-ai-assistant-accordion-wrapper">

            <!-- OpenAI API Key Accordion -->
            <div class="webnlive-ai-assistant-accordion-item">
                <h5 class="webnlive-ai-assistant-accordion-header is-active">
                    <?php esc_html_e( 'OpenAI', 'webnlive-ai-assistant' ); ?>
                    <span class="webnlive-ai-assistant-accordion-icon">-</span>
                </h5>
                <div class="webnlive-ai-assistant-accordion-content is-visible">
                    <div class="webnlive-ai-assistant-api-key-section">
                        <?php webnlive_ai_assistant_openai_api_key_field(); ?>
                    </div>
                </div>
            </div>

            <!-- Other APIs Accordion -->
            <div class="webnlive-ai-assistant-accordion-item">
                <h5 class="webnlive-ai-assistant-accordion-header">
                    <?php esc_html_e( 'Other APIs', 'webnlive-ai-assistant' ); ?>
                    <span class="webnlive-ai-assistant-accordion-icon">+</span>
                </h5>
                <div class="webnlive-ai-assistant-accordion-content">
                    <div class="webnlive-ai-assistant-api-key-section">
                        <?php webnlive_ai_assistant_gemini_api_key_field(); ?>
                    </div>
                    <div class="webnlive-ai-assistant-api-key-section">
                        <?php webnlive_ai_assistant_openrouter_api_key_field(); ?>
                    </div>
                    <p><?php esc_html_e( 'More API Models Coming Soon...', 'webnlive-ai-assistant' ); ?></p>
                </div>
            </div>

        </div>
    </div>
    <?php
}

/**
 * Output OpenAI API Key field.
 */
function webnlive_ai_assistant_openai_api_key_field() {
    $api_key = get_option( 'webnlive_ai_assistant_openai_api_key', '' );

    webnlive_ai_assistant_render_api_key_field(
        'webnlive_ai_assistant_openai_api_key',
        esc_attr( $api_key ),
        __( 'OpenAI API Key', 'webnlive-ai-assistant' ),
        'https://platform.openai.com/signup',
        __( 'This API key is used for OpenAI services.', 'webnlive-ai-assistant' )
    );
}

/**
 * Output Gemini API Key field.
 */
function webnlive_ai_assistant_gemini_api_key_field() {
    $api_key = get_option( 'webnlive_ai_assistant_gemini_api_key', '' );

    webnlive_ai_assistant_render_api_key_field(
        'webnlive_ai_assistant_gemini_api_key',
        esc_attr( $api_key ),
        __( 'Gemini API Key', 'webnlive-ai-assistant' ),
        'https://ai.google.dev/gemini-api/docs',
        __( 'This API key is used for Gemini AI services.', 'webnlive-ai-assistant' )
    );
}

/**
 * Output OpenRouter API Key field.
 */
function webnlive_ai_assistant_openrouter_api_key_field() {
    $api_key = get_option( 'webnlive_ai_assistant_openrouter_api_key', '' );

    webnlive_ai_assistant_render_api_key_field(
        'webnlive_ai_assistant_openrouter_api_key',
        esc_attr( $api_key ),
        __( 'OpenRouter API Key', 'webnlive-ai-assistant' ),
        'https://www.openrouter.ai/',
        __( 'This API key is required to use OpenRouter services.', 'webnlive-ai-assistant' )
    );
}

/**
 * Enqueue JavaScript for API key visibility toggle.
 */
function webnlive_ai_assistant_enqueue_scripts() {
    $inline_script = 'function webnlive_ai_assistant_toggle_visibility(field_id, icon) {
        var field = document.getElementById(field_id);
        if (field.type === "password") {
            field.type = "text";
            icon.classList.replace("dashicons-visibility", "dashicons-hidden");
        } else {
            field.type = "password";
            icon.classList.replace("dashicons-hidden", "dashicons-visibility");
        }
    };';

    // Attach the inline script to jQuery handle in admin
    wp_add_inline_script( 'jquery', $inline_script );
}
add_action( 'admin_enqueue_scripts', 'webnlive_ai_assistant_enqueue_scripts' );