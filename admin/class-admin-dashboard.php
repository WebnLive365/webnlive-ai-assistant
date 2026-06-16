<?php
/**
 * Admin Dashboard Menu and Page Callback
 *
 * @package webnlive-ai-assistant
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Callback function for the main admin menu page.
 */
function webnlive_ai_assistant_main_menu_page() {

    $webnlive_ai_assistant_template_path = trailingslashit( plugin_dir_path( __FILE__ ) ) . '../templates/class-home-template.php';

	if ( file_exists( $webnlive_ai_assistant_template_path ) ) {
		require_once $webnlive_ai_assistant_template_path;
	} else {
		?>
		<div class="wrap">
			<h1><?php echo esc_html__( 'AI Assistant', 'webnlive-ai-assistant' ); ?></h1>
			<p><?php echo esc_html__( 'Template file not found.', 'webnlive-ai-assistant' ); ?></p>
		</div>
		<?php
	}
}