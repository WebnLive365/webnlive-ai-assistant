<?php
// Prevent direct access to this file
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
/**
 * Content generator page callback.
 */
function webnlive_ai_assistant_content_generator_page() {
    // Get default API method and model from settings
    $default_api_method = get_option( 'webnlive_ai_assistant_default_api_method', 'openai' );
    $default_api_model  = get_option( 'webnlive_ai_assistant_default_api_model', 'gpt-3.5-turbo' );
    
    // Initialize selected method/model with defaults
    $selected_api_method = $default_api_method;
    $selected_api_model  = $default_api_model;
    
    // Capability check: only allow users who can manage options
    if ( ! current_user_can( 'manage_options' ) ) {
        wp_die( esc_html__( 'You do not have sufficient permissions to access this page.', 'webnlive-ai-assistant' ) );
    }
    
    // Process POST only if nonce is valid
    if ( isset( $_POST['webnlive_ai_assistant_nonce'] ) && 
         wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['webnlive_ai_assistant_nonce'] ) ), 'webnlive_ai_assistant_action' ) ) {
    
        if ( ! empty( $_POST['webnlive_ai_assistant_api_method'] ) ) {
            $selected_api_method = sanitize_text_field( wp_unslash( $_POST['webnlive_ai_assistant_api_method'] ) );
        }
    
        if ( ! empty( $_POST['webnlive_ai_assistant_api_model'] ) ) {
            $selected_api_model = sanitize_text_field( wp_unslash( $_POST['webnlive_ai_assistant_api_model'] ) );
        }
    }
    
    // Get available models for JS or display
    $models = webnlive_ai_assistant_get_models_by_method( $selected_api_method );

    ?>
    <div class="wrap">
        <h1><?php esc_html_e( 'WebnLive AI Assistant - AI Content Generator', 'webnlive-ai-assistant' ); ?></h1>
        
        <!-- Container with styling -->
        <div class="webnlive-ai-assistant-promt-box-container">
            <form method="post">
                
                <!-- Prompt Box -->
                <label for="webnlive_ai_assistant_prompt_box">
                    <?php esc_html_e( 'Enter Your Prompt:', 'webnlive-ai-assistant' ); ?>
                </label>
                <textarea 
                    id="webnlive_ai_assistant_prompt_box" 
                    class="webnlive-ai-assistant-textarea-wrap" 
                    name="webnlive_ai_assistant_prompt_box" 
                    rows="2"><?php
                        if ( isset( $_POST['webnlive_ai_assistant_nonce'] ) &&
                             wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['webnlive_ai_assistant_nonce'] ) ), 'webnlive_ai_assistant_action' ) &&
                             isset( $_POST['webnlive_ai_assistant_prompt_box'] ) ) {
                
                            echo esc_textarea( sanitize_text_field( wp_unslash( $_POST['webnlive_ai_assistant_prompt_box'] ) ) );
                
                        } else {
                            echo '';
                        }
                ?></textarea>
                
				<!-- API Method and Model Selection -->
			<div class="api-method-model-wrap">
				<div class="api-method-model-inner">
					<label for="webnlive_ai_assistant_api_method"><?php esc_html_e( 'API Method:', 'webnlive-ai-assistant' ); ?></label>
					<select id="webnlive_ai_assistant_api_method" name="webnlive_ai_assistant_api_method">
					   <option value="openai" <?php selected($selected_api_method, 'openai'); ?>><?php esc_html_e('OpenAI', 'webnlive-ai-assistant'); ?></option>
							<option value="gemini" <?php selected($selected_api_method, 'gemini'); ?>><?php esc_html_e('Gemini', 'webnlive-ai-assistant'); ?></option>
							<option value="openrouter" <?php selected($selected_api_method, 'openrouter'); ?>><?php esc_html_e('OpenRouter', 'webnlive-ai-assistant'); ?></option>
					</select>
				</div>

            <div class="api-method-model-inner">
                <label for="webnlive_ai_assistant_api_model"><?php esc_html_e( 'API Model:', 'webnlive-ai-assistant' ); ?></label>
                <select id="webnlive_ai_assistant_api_model" name="webnlive_ai_assistant_api_model">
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

			<!-- Adjustment Button with Plus Icon in Center Alignment -->
			<div>
				<button type="submit" id="webnlive_ai_assistant_adjustment_btn" class="advance-option-btn">
					<?php esc_html_e('Advanced Options', 'webnlive-ai-assistant'); ?>
					<span class="dashicons dashicons-plus-alt"></span>
				</button>
			</div>

</div>

<!-- Call WPAccordionCommonFiles -->		
<?php
// Call WebnLive Accordion Common Files
$webnlive_ai_assistant_file_path = plugin_dir_path( __FILE__ ) . 'class-accordion-common.php';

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

<?php
    if ( isset( $_POST['webnlive_ai_assistant_generate_content'] ) ) {
        
        // Fail-early: capability check
        if ( ! current_user_can( 'edit_posts' ) ) {
            wp_die( esc_html__( 'You do not have permission to generate content.', 'webnlive-ai-assistant' ) );
        }
        
        // Fail-early: nonce verification
        if ( ! isset( $_POST['webnlive_ai_assistant_nonce'] ) || 
             ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['webnlive_ai_assistant_nonce'] ) ), 'webnlive_ai_assistant_action' ) ) {
            wp_die( esc_html__( 'Security check failed.', 'webnlive-ai-assistant' ) );
        }
        
        // Input validation
        if ( empty( $_POST['webnlive_ai_assistant_prompt_box'] ?? '' ) ) {
            echo '<div class="webnlive-ai-assistant-error">' . esc_html__( 'Please write a prompt before generating content.', 'webnlive-ai-assistant' ) . '</div>';
        } elseif ( empty( $_POST['webnlive_ai_assistant_api_method'] ?? '' ) ) {
            echo '<div class="webnlive-ai-assistant-error">' . esc_html__( 'Please select an API method.', 'webnlive-ai-assistant' ) . '</div>';
        } elseif ( empty( $_POST['webnlive_ai_assistant_api_model'] ?? '' ) ) {
            echo '<div class="webnlive-ai-assistant-error">' . esc_html__( 'Please select an API model.', 'webnlive-ai-assistant' ) . '</div>';
        } else {
            // Safe to process inputs
            $prompt = sanitize_text_field( wp_unslash( $_POST['webnlive_ai_assistant_prompt_box'] ?? '' ) );
            $selected_api_method = sanitize_text_field( wp_unslash( $_POST['webnlive_ai_assistant_api_method'] ?? '' ) );
            $selected_api_model = sanitize_text_field( wp_unslash( $_POST['webnlive_ai_assistant_api_model'] ?? '' ) );

        // Generate content
        $generated_content = webnlive_ai_assistant_generate_content( $prompt, $selected_api_method, $selected_api_model );

        // Format the generated content
        $formatted_content = trim($generated_content);
        $formatted_content = preg_replace('/\n\s*#/', "\n#", $formatted_content);

        // Markdown heading conversion
        $formatted_content = preg_replace_callback('/^(#{1,4})\s*(.*?)$/m', function ($matches) {
            $level = strlen($matches[1]);
            return "<h{$level}>{$matches[2]}</h{$level}>";
        }, $formatted_content);

        // Markdown list and emphasis formatting
        $formatted_content = preg_replace('/\n\*\s*(.*?)\n/', "\n<ul><li>$1</li></ul>\n", $formatted_content);
        $formatted_content = preg_replace('/\n\-\s*(.*?)\n/', "\n<ul><li>$1</li></ul>\n", $formatted_content);
        $formatted_content = preg_replace('/\*\*(.*?)\*\*/', '<strong>$1</strong>', $formatted_content);
        $formatted_content = preg_replace('/\*(.*?)\*/', '<em>$1</em>', $formatted_content);

        // Paragraph formatting
        $formatted_content = '<p>' . preg_replace('/\n\s*\n/', '</p><p>', $formatted_content) . '</p>';

        // Output content
        echo '<h2>' . esc_html__( 'Generated Content:', 'webnlive-ai-assistant' ) . '</h2>';
        echo '<form method="post">';
        wp_editor( $formatted_content, 'webnlive_ai_assistant_generated_content', [
            'textarea_name' => 'webnlive_ai_assistant_generated_content',
            'textarea_rows' => 10,
            'teeny' => false,
            'media_buttons' => true
        ]);
        echo '<br><input type="submit" name="webnlive_ai_assistant_save_content" value="' . esc_attr__( 'Save Content', 'webnlive-ai-assistant' ) . '" class="button-primary" />';
        echo '</form>';
    }
}
?>
				
        <div class="generate-content-wrapper">
            <input type="submit" name="webnlive_ai_assistant_generate_content" id="webnlive_ai_assistant_generate_content_btn" 
                   value="<?php esc_attr_e('Generate Content', 'webnlive-ai-assistant'); ?>" 
                   class="webnlive-ai-assistant-generate-btn">
        </div>
        
        <!-- Loading Spinner and Modal Preview -->
            <div id="webnlive-ai-assistant-loader-container">
                <div class="webnlive-ai-assistant-spinner"></div>
                <p class="spinner-text">
                    <?php esc_html_e('Content Generating... Please wait.', 'webnlive-ai-assistant'); ?>
                 </p>
            </div>
            
                <div id="webnlive_ai_assistant_preview_modal" class="webnlive-ai-assistant-preview-modal">
                    <h3><?php esc_html_e('Preview Generated Content', 'webnlive-ai-assistant'); ?></h3>
                    <div id="webnlive_ai_assistant_preview_content">
                    </div>
                    <div style="text-align: right;">
                        <button id="webnlive_ai_assistant_copy_content" class="button-secondary"><?php esc_html_e('Copy', 'webnlive-ai-assistant'); ?></button>
                        <button id="webnlive_ai_assistant_insert_content" class="button-primary"><?php esc_html_e('Insert', 'webnlive-ai-assistant'); ?></button>
                    </div>
                </div>
            			
                    				<!-- Title Field -->
                    <div class="title-wrapper">
                        <label for="aicb_title"><?php esc_html_e( 'Title:', 'webnlive-ai-assistant' ); ?></label>
                        <input 
                            type="text" 
                            name="aicb_title" 
                            id="aicb_title" 
                            class="regular-text" 
                            placeholder="Enter the title here" 
                            value="<?php echo isset( $_POST['aicb_title'] ) ? esc_attr( sanitize_text_field( wp_unslash( $_POST['aicb_title'] ) ) ) : ''; ?>"        
                            required 
                          />
                        
                        <button 
                            type="button" 
                            id="suggest_title" 
                            class="suggest-title-btn"
                            title="Title will be generated automatically, don't worry you may edit it anyway!">
                            
                            <?php esc_html_e( 'Suggest Title', 'webnlive-ai-assistant' ); ?>
                            
                            <!-- Default Tooltip Icon -->
                            <span class="dashicons dashicons-info"></span>
                        </button>
                    </div>
	
            </form>
        </div>
    </div>

		<!-- TinyMCE Editor -->
        <div class="tinymce-editor-area">
            <label for="webnlive_ai_assistant_tinymce_content"><?php esc_html_e('Edit Content:', 'webnlive-ai-assistant'); ?></label>
            <?php
            $default_content = '';
        
            if ( isset( $_POST['webnlive_ai_assistant_nonce'] ) &&
                 wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['webnlive_ai_assistant_nonce'] ) ), 'webnlive_ai_assistant_action' ) &&
                 isset( $_POST['webnlive_ai_assistant_tinymce_content'] ) ) {
        
                $default_content = wp_kses_post( wp_unslash( $_POST['webnlive_ai_assistant_tinymce_content'] ) );
        
            } else {
                $default_content = 'Your desired content will appear here...';
            }
        
            $editor_id       = 'webnlive_ai_assistant_tinymce_content';
            $editor_settings = [
                'textarea_name' => 'webnlive_ai_assistant_tinymce_content',
                'textarea_rows' => 15,
                'media_buttons' => true,
                'teeny'         => false,
                'quicktags'     => true,
            ];
        
            wp_editor( $default_content, $editor_id, $editor_settings );
            ?>
        </div>

		<!-- Excerpt -->
        <div class="webnlive-ai-assistant-excerpt">
            <label for="webnlive_ai_assistant_excerpt" class="webnlive-ai-assistant-excerpt-label">
                <?php esc_html_e('Excerpt:', 'webnlive-ai-assistant'); ?>
            </label>
        
            <!-- Tooltip Icon -->
            <span class="dashicons dashicons-info" title="<?php esc_attr_e('Provide a short excerpt for your content. Don\'t worry it will be generated automatically but you may edit it as you want!', 'webnlive-ai-assistant'); ?>"></span>
        
            <textarea id="webnlive_ai_assistant_excerpt" 
                      class="webnlive-ai-assistant-excerpt-textarea" 
                      name="webnlive_ai_assistant_excerpt" 
                      rows="2"><?php
                if ( isset( $_POST['webnlive_ai_assistant_nonce'] ) &&
                     wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['webnlive_ai_assistant_nonce'] ) ), 'webnlive_ai_assistant_action' ) &&
                     isset( $_POST['webnlive_ai_assistant_excerpt'] ) ) {
        
                    // Unslahed + sanitized + escaped
                    $excerpt_sanitized = sanitize_textarea_field( wp_unslash( $_POST['webnlive_ai_assistant_excerpt'] ) );
                    echo esc_textarea( $excerpt_sanitized );
        
                } else {
                    echo '';
                }
            ?></textarea>
        </div>

		<!-- Feature Image -->
		<div class="webnlive-ai-assistant-featured-image">
			<label for="webnlive_ai_assistant_feature_image"><?php esc_html_e('Feature Image:', 'webnlive-ai-assistant'); ?></label>
			<input type="file" name="webnlive_ai_assistant_feature_image" id="webnlive_ai_assistant_feature_image">
		</div>


		<!-- Category, Post Type, and Post Status Selection -->
		<div class="category-post-ts-wrap">
			<!-- Category Selection -->
			<div class="category-post-inner">
				<label for="webnlive_ai_assistant_category"><?php esc_html_e('Select Category:', 'webnlive-ai-assistant'); ?></label>
				<?php
				wp_dropdown_categories([
				   'name'             => 'webnlive_ai_assistant_category',
					'id'               => 'webnlive_ai_assistant_category',
					'class'            => 'postform',
					'show_option_all'  => esc_html__('All Categories', 'webnlive-ai-assistant'),
					'selected'         => isset($_POST['webnlive_ai_assistant_category']) ? absint($_POST['webnlive_ai_assistant_category']) : 0,
					'taxonomy'         => 'category', // Ensure we're pulling from the default post categories
					'hide_empty'       => false, // This ensures even empty categories will show up
				]);
				?>
			</div>
			
<?php
// Fail-early capability check
if ( ! current_user_can( 'edit_posts' ) ) {
    wp_die( esc_html__( 'You do not have permission to access this page.', 'webnlive-ai-assistant' ) );
}
?>

<!-- Form Start -->
<form id="webnlive_ai_assistant_post_form">
    <!-- Post Type Selection -->
    <div class="post-type-select-wrap">
        <label for="webnlive_ai_assistant_post_type"><?php esc_html_e('Post Type:', 'webnlive-ai-assistant'); ?></label>
        <select id="webnlive_ai_assistant_post_type" class="post-type-select" name="webnlive_ai_assistant_post_type">
            <option value="post"><?php esc_html_e('Post', 'webnlive-ai-assistant'); ?></option>
            <option value="page"><?php esc_html_e('Page', 'webnlive-ai-assistant'); ?></option>
        </select>
    </div>

    <!-- Post Status Selection -->
    <div class="post-type-select-wrap">
        <label for="webnlive_ai_assistant_post_status"><?php esc_html_e('Post Status:', 'webnlive-ai-assistant'); ?></label>
        <select id="webnlive_ai_assistant_post_status" name="webnlive_ai_assistant_post_status" class="post-type-select">
            <option value="draft" selected><?php esc_html_e('Draft', 'webnlive-ai-assistant'); ?></option>
            <option value="publish"><?php esc_html_e('Publish', 'webnlive-ai-assistant'); ?></option>
        </select>
    </div>

    <!-- Save as Draft Button -->
    <button type="submit" id="publish_button" class="save-as-btn" title="Click to publish the post">
        <?php esc_html_e( 'Save as Draft', 'webnlive-ai-assistant' ); ?>
    </button>
</form>
<!-- Form End -->
	
</div>

<?php
}
add_action( 'wp_ajax_webnlive_ai_assistant_generate_content', 'webnlive_ai_assistant_generate_content_handler' );

// Handle AJAX request to save the post
add_action('wp_ajax_webnlive_ai_assistant_save_post', 'webnlive_ai_assistant_save_post_function');
function webnlive_ai_assistant_save_post_function() {

    // 1. Nonce verification
    if (
        ! isset( $_POST['nonce'] ) ||
        ! wp_verify_nonce(
            sanitize_text_field( wp_unslash( $_POST['nonce'] ) ),
            'webnlive_ai_assistant_nonce'
        )
    ) {
        wp_send_json_error( [ 'message' => __( 'Security verification failed.', 'webnlive-ai-assistant' ) ] );
        return;
    }

    // 2. Capability check
    if ( ! current_user_can( 'edit_posts' ) ) {
        wp_send_json_error( [ 'message' => __( 'You do not have permission to perform this action.', 'webnlive-ai-assistant' ) ] );
        return;
    }

    // 3. Required fields check
    if ( ! isset( $_POST['post_type'], $_POST['post_status'], $_POST['post_content'] ) ) {
        wp_send_json_error( [ 'message' => __( 'Missing required post data.', 'webnlive-ai-assistant' ) ] );
        return;
    }

    // 4. Sanitize inputs
    $post_type    = sanitize_text_field( wp_unslash( $_POST['post_type'] ) );
    $post_status  = sanitize_text_field( wp_unslash( $_POST['post_status'] ) );
    $post_content = wp_kses_post( wp_unslash( $_POST['post_content'] ) );

    // 5. Validate post type
    $allowed_types = array( 'post', 'page' );
    if ( ! in_array( $post_type, $allowed_types, true ) ) {
        $post_type = 'post';
    }

    // 6. Validate post status
    $allowed_statuses = array( 'draft', 'publish', 'pending', 'future' );
    if ( ! in_array( $post_status, $allowed_statuses, true ) ) {
        $post_status = 'draft';
    }

    // 7. Prepare post title
    $post_title = isset( $_POST['post_title'] ) && $_POST['post_title'] !== ''
        ? sanitize_text_field( wp_unslash( $_POST['post_title'] ) )
        : 'Generated Post Title';

    // 8. Prepare post category
    $post_category = isset( $_POST['post_category'] ) && absint( wp_unslash( $_POST['post_category'] ) ) > 0
        ? absint( wp_unslash( $_POST['post_category'] ) )
        : 1; // Default to Uncategorized

    // 9. Prepare post data
    $post_data = array(
        'post_title'   => $post_title,
        'post_content' => $post_content,
        'post_status'  => $post_status,
        'post_author'  => get_current_user_id(),
        'post_type'    => $post_type,
        'post_date'    => current_time( 'mysql' ),
    );

    // 10. Insert post into the database
    $post_id = wp_insert_post( $post_data );

    if ( ! is_wp_error( $post_id ) ) {
        // Assign category
        wp_set_post_categories( $post_id, array( $post_category ) );
        wp_send_json_success( [ 'message' => __( 'Post saved successfully.', 'webnlive-ai-assistant' ), 'post_id' => $post_id ] );
    } else {
        wp_send_json_error( [ 'message' => __( 'Failed to insert the post.', 'webnlive-ai-assistant' ) ] );
    }
}

function webnlive_ai_assistant_generate_content_handler() {
    // 1. Nonce verification
    if (
        ! isset( $_POST['nonce'] ) ||
        ! wp_verify_nonce(
            sanitize_text_field( wp_unslash( $_POST['nonce'] ) ),
            'webnlive_ai_assistant_nonce'
        )
    ) {
        wp_send_json_error( [ 'error' => __( 'Security verification failed.', 'webnlive-ai-assistant' ) ] );
        return; // Stop execution immediately
    }

    // 2 Capability check (ensure only authorized users can execute)
    if ( ! current_user_can( 'edit_posts' ) ) {
        wp_send_json_error( [ 'error' => __( 'You do not have permission to perform this action.', 'webnlive-ai-assistant' ) ] );
        return;
    }

    // Check required fields
    if ( ! isset( $_POST['prompt'], $_POST['api_method'], $_POST['api_model'] ) ) {
        wp_send_json_error( [ 'error' => __( 'Invalid request data.', 'webnlive-ai-assistant' ) ] );
        return;
    }

    // Sanitize inputs
    $prompt     = sanitize_text_field( wp_unslash( $_POST['prompt'] ) );
    $api_method = sanitize_text_field( wp_unslash( $_POST['api_method'] ) );
    $api_model  = sanitize_text_field( wp_unslash( $_POST['api_model'] ) );

    // Call your content generation function here
    $generated_content = webnlive_ai_assistant_generate_content( $prompt, $api_method, $api_model );

    if ( ! $generated_content ) {
        wp_send_json_error( [ 'error' => __( 'Content generation failed.', 'webnlive-ai-assistant' ) ] );
        return;
    }

    wp_send_json_success( [ 'generated_content' => $generated_content ] );
}

// Render Content Generator Page
function webnlive_ai_assistant_render_content_generator_page() {
    
    // Nonce verification before processing form data
    $nonce = isset($_POST['nonce']) ? sanitize_text_field( wp_unslash($_POST['nonce']) ) : '';
    if ( ! $nonce || ! wp_verify_nonce( $nonce, 'webnlive_ai_assistant_nonce' ) ) {
        wp_die( esc_html__( 'Security verification failed.', 'webnlive-ai-assistant' ), '', [ 'back_link' => true ] );
    }
    
    // Capability check
    if ( ! current_user_can( 'edit_posts' ) ) {
        wp_die( esc_html__( 'You do not have permission to access this page.', 'webnlive-ai-assistant' ), '', [ 'back_link' => true ] );
    }
    
    // Get default API method and model from settings
    $default_api_method = get_option( 'webnlive_ai_assistant_default_api_method', 'openai' );
    $default_api_model  = get_option( 'webnlive_ai_assistant_default_api_model', 'gpt-3.5-turbo' );
    
    // Handle submitted values (for override functionality)
    $selected_api_method = isset($_POST['api_method']) ? sanitize_text_field( wp_unslash( $_POST['api_method'] ) ) : $default_api_method;
    $selected_api_model  = isset($_POST['api_model']) ? sanitize_text_field( wp_unslash( $_POST['api_model'] ) ) : $default_api_model;

    // Get all models for JavaScript use
    $models = webnlive_ai_assistant_get_models_by_method(''); // Get models for all API methods

    ?>
    <div class="wrap">
        <h1><?php esc_html_e('Content Generator', 'webnlive-ai-assistant'); ?></h1>
        
        <form method="post" action="">
            <?php wp_nonce_field( 'webnlive_ai_assistant_action', 'webnlive_ai_assistant_nonce' ); ?>
            <!-- API Method -->
            <label for="api_method"><?php esc_html_e('Select API Method', 'webnlive-ai-assistant'); ?></label>
            <select name="api_method" id="api_method">
                <option value="openai" <?php selected($selected_api_method, 'openai'); ?>><?php esc_html_e('OpenAI', 'webnlive-ai-assistant'); ?></option>
                <option value="gemini" <?php selected($selected_api_method, 'gemini'); ?>><?php esc_html_e('Gemini', 'webnlive-ai-assistant'); ?></option>
                <option value="openrouter" <?php selected($selected_api_method, 'openrouter'); ?>><?php esc_html_e('OpenRouter', 'webnlive-ai-assistant'); ?></option>
            </select>

            <!-- API Model -->
            <br><br>
            <label for="api_model"><?php esc_html_e('Select API Model', 'webnlive-ai-assistant'); ?></label>
            <select name="api_model" id="api_model">
                <?php
                // Get models for the selected API method
                $models_for_method = webnlive_ai_assistant_get_models_by_method($selected_api_method);
                foreach ($models_for_method as $model_value => $model_label) {
                    printf(
                        '<option value="%s" %s>%s</option>',
                        esc_attr($model_value),
                        selected($selected_api_model, $model_value, false),
                        esc_html($model_label)
                    );
                }
                ?>
            </select>

            <br><br>
            <input type="submit" name="webnlive_ai_assistant_generate_content" value="<?php esc_attr_e('Generate Content', 'webnlive-ai-assistant'); ?>" class="button-primary" />
        </form>
    </div>
    <?php
}

function webnlive_ai_assistant_content_generator_enqueue_scripts( $hook ) {
    // Only load on the specific admin page
    // phpcs:ignore WordPress.Security.NonceVerification.Recommended
    if ( isset( $_GET['page'] ) && sanitize_text_field( wp_unslash( $_GET['page'] ) ) === 'webnlive_ai_assistant_content_generator' ) {
        
        // Capability check: only allow users who can edit posts
        if ( ! current_user_can( 'edit_posts' ) ) {
            return;
        }

        // Enqueue CSS
        wp_enqueue_style(
            'webnlive-ai-assistant-content-generator-style',
            plugin_dir_url( __DIR__ ) . 'assets/css/class-content-generator.css',
            array(),
            '1.0.0'
        );

        // Enqueue JS
        wp_enqueue_script(
            'webnlive-ai-assistant-content-generator-script',
            plugin_dir_url( __DIR__ ) . 'assets/js/class-content-generator.js',
            array( 'jquery' ),
            '1.0.0',
            true
        );

        // All Data in One Object
        $localized_data = array(
            'ajax_url' => admin_url( 'admin-ajax.php' ),
            'nonce'    => wp_create_nonce( 'webnlive_ai_assistant_nonce' ),
            'models'   => webnlive_ai_assistant_get_models_by_method( '' ),

            'messages' => array(
                // data group
                'title_required'   => esc_html__( 'Please enter a title before saving.', 'webnlive-ai-assistant' ),
                'content_required' => esc_html__( 'Please generate content before saving.', 'webnlive-ai-assistant' ),
                'save_success'     => esc_html__( 'Post has been saved successfully!', 'webnlive-ai-assistant' ),
                'save_error'       => esc_html__( 'Error saving the post. Please try again.', 'webnlive-ai-assistant' ),
                'fetch_error'      => esc_html__( 'Failed to communicate with the server.', 'webnlive-ai-assistant' ),

                // config group
                'empty_prompt'     => __( 'Prompt cannot be empty. Please enter a prompt to generate content.', 'webnlive-ai-assistant' ),
                'select_api_method'=> __( 'Please select an API method.', 'webnlive-ai-assistant' ),
                'select_api_model' => __( 'Please select an API model.', 'webnlive-ai-assistant' ),
                'post_saved'       => __( 'Post has been saved successfully!', 'webnlive-ai-assistant' ),
                'server_error'     => __( 'Failed to communicate with the server.', 'webnlive-ai-assistant' ),
                'copy_success'     => __( 'Content copied to clipboard!', 'webnlive-ai-assistant' ),
                'editor_missing'   => __( 'Editor not found.', 'webnlive-ai-assistant' ),
                'generate_error'   => __( 'An error occurred while generating content.', 'webnlive-ai-assistant' ),
            ),
        );

        // Localize once
        wp_localize_script(
            'webnlive-ai-assistant-content-generator-script',
            'webnlive_ai_assistant',
            $localized_data
        );
    }
}
add_action( 'admin_enqueue_scripts', 'webnlive_ai_assistant_content_generator_enqueue_scripts' );

// Helper function: Get models by API method
function webnlive_ai_assistant_get_models_by_method( $api_method ) {
    // Define API Models
	$models = [
		'openai' => [
			'gpt-4' => __( 'GPT-4: Advanced & Multi-motive', 'webnlive-ai-assistant' ),
			'gpt-3.5-turbo' => __( 'GPT-3.5 Turbo: Faster & Cost-efficient', 'webnlive-ai-assistant' ),
		],
		
		'gemini' => [
            'gemini 2.0 flash-lite' => __( 'Gemini 2.0 Flash-Lite: Fast & Efficient Performance', 'webnlive-ai-assistant' ),
            'gemini 2.0 flash'      => __( 'Gemini 2.0 Flash: High-Performance Model for Complex Tasks', 'webnlive-ai-assistant' ),
            'gemini 2.0 pro'        => __( 'Gemini 2.0 Pro: Advanced Pro Version for High-Level Projects', 'webnlive-ai-assistant' ),
        ],
		
        'openrouter' => [
            'google/gemma-3-27b-it:free' => __( 'Google 3-27b it: Multimodality, Improved Math (Free)', 'webnlive-ai-assistant' ),
            'rekaai/reka-flash-3:free' => __( 'Rekaai Flash-3: Best for Chat, Coding (free)', 'webnlive-ai-assistant' ),
            'cognitivecomputations/dolphin3.0-r1-mistral-24b:free' => __( 'Dolphin 3.0 R1: Best for Coding, Math (Free)', 'webnlive-ai-assistant' ),
            'deepseek/deepseek-r1-distill-llama-70b:free' => __( 'DeepSeek R1 Distill Liama: enabling competitive performance (free)', 'webnlive-ai-assistant' ),
            'google/gemma-3n-e4b-it:free' => __( 'Google Gemma 3N E4B IT: Multimodality, Improved Math (Free)', 'webnlive-ai-assistant' ),
            'meta-llama/llama-3.3-8b-instruct:free' => __( 'Meta LLaMA 3.3 8B Instruct: Instruction-tuned, Efficient & Free', 'webnlive-ai-assistant' ),
        ],

	];

    // Return models for the selected API method, or all methods if empty
    return $api_method ? (isset($models[$api_method]) ? $models[$api_method] : []) : $models;
}