<?php
/**
 * Webnlive AI Assistant Contact Page Functions.
 *
 * @package webnlive-ai-assistant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Render the Contact Us page content.
 *
 * @return void
 */
function webnlive_ai_assistant_contact_us_page() {
	?>
	<div class="webnlive-ai-assistant-container">
		<h1 class="webnlive-ai-assistant-title">
			<?php esc_html_e( 'Contact Us', 'webnlive-ai-assistant' ); ?>
		</h1>

		<h4 class="webnlive-ai-assistant-contact">
			<?php esc_html_e( 'admin@webnlive.com', 'webnlive-ai-assistant' ); ?>
		</h4>

		<div class="webnlive-ai-assistant-faq-container">
			<h2 class="webnlive-ai-assistant-title webnlive-ai-assistant-faq-heading">
				<?php esc_html_e( 'Frequently Asked Questions', 'webnlive-ai-assistant' ); ?>
			</h2>

			<?php
			$faqs = array(
				__( 'How do I install this plugin?', 'webnlive-ai-assistant' ) => __( 'Download the plugin ZIP file, go to your WordPress dashboard > Plugins > Add New > Upload Plugin > Choose File > Install Now, and then Activate.', 'webnlive-ai-assistant' ),
				__( 'Is this plugin completely free?', 'webnlive-ai-assistant' ) => __( 'Yes, this plugin is 100% free to use.', 'webnlive-ai-assistant' ),
				__( 'How can I generate content?', 'webnlive-ai-assistant' ) => __( 'Go to the Content Generator page, select your settings, and click "Generate" to create content.', 'webnlive-ai-assistant' ),
				__( 'Is this plugin SEO-friendly?', 'webnlive-ai-assistant' ) => __( 'Yes, it generates SEO-friendly content and includes features like Meta Description and Internal Linking suggestions.', 'webnlive-ai-assistant' ),
				__( 'Can I customize the plugin settings?', 'webnlive-ai-assistant' ) => __( 'Yes, you can customize various features from the settings page.', 'webnlive-ai-assistant' ),
				__( 'Where can I get support if I face any issues?', 'webnlive-ai-assistant' ) => __( 'You can contact us at admin@webnlive.com or ask questions in the WordPress support forum.', 'webnlive-ai-assistant' ),
			);

			foreach ( $faqs as $question => $answer ) {
				?>
				<details class="webnlive-ai-assistant-faq">
					<summary><?php echo esc_html( $question ); ?></summary>
					<p><?php echo esc_html( $answer ); ?></p>
				</details>
				<?php
			}
			?>
		</div>
	</div>
	<?php
}