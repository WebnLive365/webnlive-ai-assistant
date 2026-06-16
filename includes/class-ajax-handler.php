<?php
// Prevent direct access to this file
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

add_action( 'wp_ajax_webnlive_ai_assistant_generate_content', 'webnlive_ai_assistant_generate_content' );

function webnlive_ai_assistant_generate_content() {
       // 1 Nonce verification and capability check
    $nonce = isset( $_POST['nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['nonce'] ) ) : '';
    
    if ( empty( $nonce ) || ! wp_verify_nonce( $nonce, 'webnlive_ai_assistant_nonce' ) ) {
        wp_send_json_error( [ 'message' => __( 'Invalid security token.', 'webnlive-ai-assistant' ) ] );
        return;
    }
    
    // 2 Capability check (ensure only authorized users can trigger)
    if ( ! current_user_can( 'edit_posts' ) ) {
        wp_send_json_error( [ 'message' => __( 'You do not have permission to perform this action.', 'webnlive-ai-assistant' ) ] );
        return;
    }

    // Validate and sanitize the request
    $prompt = isset( $_POST['prompt'] ) ? sanitize_text_field( wp_unslash( $_POST['prompt'] ) ) : '';
    $model  = isset( $_POST['model'] )  ? sanitize_text_field( wp_unslash( $_POST['model'] ) )  : '';
    
    // Check required fields
    if ( empty( $prompt ) ) {
        wp_send_json_error( [ 'message' => __( 'Prompt is required.', 'webnlive-ai-assistant' ) ] );
        return;
    }
    
    if ( empty( $model ) ) {
        wp_send_json_error( [ 'message' => __( 'A model must be selected.', 'webnlive-ai-assistant' ) ] );
        return;
    }

    // Simulate content generation (Replace with actual API logic)
    $generated_content = sprintf(
        'Here is the generated content based on the prompt "%s" and model "%s".',
        $prompt,
        $model
    );

    // Return the response
    wp_send_json_success( [ 'content' => $generated_content ] );
}