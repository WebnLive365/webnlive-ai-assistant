<?php
/**
 * WebnLive AI Assistant - Admin Menu Management
 *
 * @package WebnLive_AI_ASSISTANT
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Add admin menus and submenus for WP AI Content Pro plugin.
 */
function webnlive_ai_assistant_add_admin_menus() {
    // Main menu with shorter menu title
    add_menu_page(
        __( 'WebnLive AI Assistant', 'webnlive-ai-assistant' ), // Page title
        __( 'AI Assistant', 'webnlive-ai-assistant' ),   // Menu title (shortened)
        'manage_options',                     // Capability
        'webnlive_ai_assistant_main_menu',                  // Menu slug
        'webnlive_ai_assistant_main_menu_page',             // Callback function
        'dashicons-networking',               // Menu icon
        20                                    // Position
    );

    // Submenu - Dashboard
    add_submenu_page(
        'webnlive_ai_assistant_main_menu',                  // Parent menu slug
        __( 'Dashboard', 'webnlive-ai-assistant' ),        // Page title
        __( 'Dashboard', 'webnlive-ai-assistant' ),        // Submenu title
        'manage_options',                     // Capability
        'webnlive_ai_assistant_dashboard',                 // Submenu slug
        'webnlive_ai_assistant_main_menu_page'             // Callback function (same as main menu if needed)
    );

    // Submenu - General Settings
    add_submenu_page(
        'webnlive_ai_assistant_main_menu',
        __( 'General Settings', 'webnlive-ai-assistant' ),
        __( 'General Settings', 'webnlive-ai-assistant' ),
        'manage_options',
        'webnlive_ai_assistant_general_settings',
        'webnlive_ai_assistant_general_settings_page'
    );

    // Submenu - AI Content Generator
    add_submenu_page(
        'webnlive_ai_assistant_main_menu',
        __( 'AI Content Generator', 'webnlive-ai-assistant' ),
        __( 'AI Content Generator', 'webnlive-ai-assistant' ),
        'manage_options',
        'webnlive_ai_assistant_content_generator',
        'webnlive_ai_assistant_content_generator_page'
    );

    // Submenu - Contact Us
    add_submenu_page(
        'webnlive_ai_assistant_main_menu',
        __( 'Contact Us', 'webnlive-ai-assistant' ),
        __( 'Contact Us', 'webnlive-ai-assistant' ),
        'manage_options',
        'webnlive_ai_assistant_contact_us',
        'webnlive_ai_assistant_contact_us_page'
    );

    // Remove the default submenu
    remove_submenu_page( 'webnlive_ai_assistant_main_menu', 'webnlive_ai_assistant_main_menu' );
}
add_action( 'admin_menu', 'webnlive_ai_assistant_add_admin_menus' );