<?php
/**
 * Plugin Name: WebnLive AI Assistant
 * Plugin URI: https://webnlive.com/ai-assistant/
 * Description: WebnLive AI Assistant is an AI & Machine learning based content generation plugin developed especially for WordPress that helps you to create high quality & SEO friendly contents. Use it totally free of cost.
 * Version: 1.0.2
 * Author: MD. ATIKUR RAHMAN ATIK
 * Author URI: https://webnlive.com/
 * Text Domain: webnlive-ai-assistant
 * Requires at least: 5.0
 * Requires PHP: 7.4
 * License: GPL-2.0+
 * License URI: http://www.gnu.org/licenses/gpl-2.0.txt
 */

 // Secure Direct Access Forbidden 
 if ( ! defined( 'ABSPATH' ) ) {
     exit; 
 }
// Add "Settings" link next to the deactivate button
function webnlive_ai_assistant_add_settings_link($links) {
    // Replace 'admin.php?page=your-general-settings-slug' with your actual settings page URL
    $settings_link = '<a href="admin.php?page=webnlive_ai_assistant_general_settings">Settings</a>';
    array_unshift($links, $settings_link);
    return $links;
}

// Hook the function to plugin action links
add_filter('plugin_action_links_' . plugin_basename(__FILE__), 'webnlive_ai_assistant_add_settings_link');

/**
 * Define constants.
 */
define( 'WEBNLIVE_AI_ASSISTANT_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define('WEBNLIVE_PLUGIN_URL', plugin_dir_url(__FILE__));
define('WEBNLIVE_PLUGIN_PATH', plugin_dir_path(__FILE__));
/**
 * Include necessary files.
 */
require_once WEBNLIVE_AI_ASSISTANT_PLUGIN_DIR . 'admin/class-admin-menu.php';

// Include admin dashboard file.
require_once plugin_dir_path( __FILE__ ) . 'admin/class-admin-dashboard.php';

// Add admin menu.
add_action( 'admin_menu', 'webnlive_ai_assistant_register_admin_menu' );

/**
 * Enqueue local Font Awesome CSS for Webnlive AI Assistant plugin
 * CSS in 'css/' and fonts in 'webfonts/' folder
 */

function webnlive_ai_assistant_load_font_awesome() {
    // Use plugin_dir_url to get correct URL of the CSS file
    wp_enqueue_style(
        'webnlive-font-awesome', // Unique handle
        plugin_dir_url( __FILE__ ) . 'assets/font-awesome/css/all.min.css', // Path to local CSS
        array(), // Dependencies
        '5.15.4', // Version
        'all' // Media
    );
}
add_action( 'wp_enqueue_scripts', 'webnlive_ai_assistant_load_font_awesome' );

/**
 * Register the admin menu.
 */
function webnlive_ai_assistant_register_admin_menu() {
}
// Make sure this is loaded before the register_setting call
if ( ! function_exists( 'webnlive_ai_assistant_sanitize_checkbox' ) ) {
    function webnlive_ai_assistant_sanitize_checkbox( $input ) {
        return $input === '1' ? '1' : '0';
    }
}
add_action('admin_init', 'webnlive_ai_assistant_register_settings');

// Include contact functions file.
require_once plugin_dir_path( __FILE__ ) . 'includes/class-contact.php';

// Include General Settings.
require_once plugin_dir_path( __FILE__ ) . 'includes/class-general-settings.php';

// Include the API validation functions
require_once plugin_dir_path( __FILE__ ) . 'includes/class-api-validation.php';

// Include the content generator page
require_once plugin_dir_path( __FILE__ ) . 'includes/class-content-generator.php';

// Include the content generation functions
require_once plugin_dir_path( __FILE__ ) . 'admin/class-admin-functions.php';

$webnlive_ai_assistant_files = [
    'src/OpenAI/api.php',
    'src/GeminiAI/api.php',
    'src/OpenRouterAPI/api.php',
];

foreach ( $webnlive_ai_assistant_files as $webnlive_ai_assistant_file ) {
    $path = plugin_dir_path( __FILE__ ) . $webnlive_ai_assistant_file;
    if ( file_exists( $path ) ) {
        include_once $path;
    }
}

/**
 * Register the TinyMCE plugin for the custom button.
 *
 * @param array $plugins Existing TinyMCE plugins.
 * @return array Updated TinyMCE plugins.
 */
function webnlive_ai_assistant_register_tinymce_plugin( $plugins ) {
    $plugins['ai_content_generator'] = plugin_dir_url( __FILE__ ) . 'js/tinymce-plugin.js';
    return $plugins;
}
/**
 * Register the custom button in TinyMCE editor.
 *
 * @param array $buttons Existing TinyMCE buttons.
 * @return array Updated TinyMCE buttons with custom button.
 */
function webnlive_ai_assistant_register_tinymce_button( $buttons ) {
    $buttons[] = 'ai_content_button'; // Add AI generate button.
    return $buttons;
}
/**
 * Enqueue admin scripts and styles for AI Content Generator.
 */
add_action( 'admin_enqueue_scripts', function () {
    // Enqueue the script
    wp_enqueue_script(
        'ai-content-generator-script',
        plugin_dir_url( __FILE__ ) . 'js/tinymce-plugin.js',
        [ 'jquery' ],
        '1.0',
        true
    );
} );

// Admin Pages CSS & JS Loader
function webnlive_ai_assistant_enqueue_admin_assets( $hook ) {

    // Capability check: only users who can manage options
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }

    // ===== Dashboard Page =====
    if ( $hook === 'toplevel_page_webnlive_ai_assistant_dashboard' || strpos( $hook, 'webnlive_ai_assistant_dashboard' ) !== false ) {
        wp_enqueue_style('webnlive-bootstrap', plugin_dir_url(__FILE__) . 'assets/bootstrap/css/bootstrap.min.css', [], '4.1.1');
        wp_enqueue_style('webnlive-fontawesome', plugin_dir_url(__FILE__) . 'assets/font-awesome/css/all.min.css', [], '5.15.4');
        wp_enqueue_style('webnlive-common-style', plugin_dir_url(__FILE__) . 'assets/css/common-style.css', [], filemtime(plugin_dir_path(__FILE__) . 'assets/css/common-style.css'));
        wp_enqueue_style('webnlive-style', plugin_dir_url(__FILE__) . 'assets/css/style.css', [], filemtime(plugin_dir_path(__FILE__) . 'assets/css/style.css'));

        wp_enqueue_script('webnlive-popper', plugin_dir_url(__FILE__) . 'assets/bootstrap/js/popper.min.js', ['jquery'], '1.14.7', true);
        wp_enqueue_script('webnlive-bootstrap', plugin_dir_url(__FILE__) . 'assets/bootstrap/js/bootstrap.min.js', ['jquery', 'webnlive-popper'], '4.1.1', true);
        wp_enqueue_script('webnlive-scripts', plugin_dir_url(__FILE__) . 'assets/js/scripts.js', ['jquery'], filemtime(plugin_dir_path(__FILE__) . 'assets/js/scripts.js'), true);
    }

    // ===== General Settings Page =====
    
    // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- This code only enqueues admin assets and does not process sensitive input.
    if ( isset( $_GET['page'] ) && $_GET['page'] === 'webnlive_ai_assistant_general_settings' ) {
        wp_enqueue_style(
            'webnlive-style',
            plugin_dir_url(__FILE__) . 'assets/css/style.css',
            [],
            filemtime(plugin_dir_path(__FILE__) . 'assets/css/style.css')
        );
        wp_enqueue_script(
            'webnlive-admin-js',
            plugin_dir_url(__FILE__) . 'assets/js/admin.js',
            ['jquery'],
            filemtime(plugin_dir_path(__FILE__) . 'assets/js/admin.js'),
            true
        );
    }

    // ===== Content Generator Page =====
    
    // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- This code only enqueues admin assets and does not process sensitive input.
    if ( isset( $_GET['page'] ) && $_GET['page'] === 'webnlive_ai_assistant_content_generator' ) {
        wp_enqueue_style(
            'webnlive-content-generator',
            plugin_dir_url(__FILE__) . 'assets/css/class-content-generator.css',
            [],
            '1.0.0'
        );
        wp_enqueue_script(
            'webnlive-content-generator-js',
            plugin_dir_url(__FILE__) . 'assets/js/content-generator.js',
            ['jquery'],
            '1.0.0',
            true
        );
    }

    // ===== Contact Us Page =====
    
    // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- This code only enqueues admin assets and does not process sensitive input.
    if ( isset( $_GET['page'] ) && $_GET['page'] === 'webnlive_ai_assistant_contact_us' ) {
        wp_enqueue_style(
            'webnlive-contact-style',
            plugin_dir_url(__FILE__) . 'assets/css/class-contact.css',
            [],
            filemtime(plugin_dir_path(__FILE__) . 'assets/css/class-contact.css')
        );
    }
}
add_action('admin_enqueue_scripts', 'webnlive_ai_assistant_enqueue_admin_assets');

// Include admin dashboard file.
require_once plugin_dir_path( __FILE__ ) . 'admin/class-metabox.php';