<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

/*
Template Name: WebnLive AI Assistant Home
*/
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
if ( function_exists( 'wp_admin_bar_header' ) ) {
    remove_action( 'wp_head', 'wp_admin_bar_header' );
}
?>

<div class="wrap webnlive-ai-dashboard">
    <h1>WebnLive AI Assistant</h1>
</div>

<div class="main_service_section">
    <!-- Row for Service Cards -->
    <div class="row">
        <div class="service_head">
            <div class="head_top">
                <h3><?php esc_html_e( 'The Remarkable Benefits This Plugin Brings to You!', 'webnlive-ai-assistant' ); ?></h3>
            </div>
            <div class="head_top">
                <p>
                    <?php
                    echo esc_html__( 
                        'This plugin offers a range of powerful features including automated content generation, SEO optimization, plagiarism-free writing, personalized email campaigns, and much more, all designed to enhance your productivity and drive results!',
                        'webnlive-ai-assistant'
                    );
                    ?>
                </p>
            </div>
        </div>
    </div>

    <div class="row w-100">
        <!-- Feature Cards -->
        <?php
        $features = array(
            array(
                'color_class' => 'info',
                'icon'        => 'rocket',
                'title'       => __( 'Automatic Blog Post', 'webnlive-ai-assistant' ),
                'description' => __( 'Quickly create SEO-friendly blog posts. Generate high-quality content effortlessly with AI.', 'webnlive-ai-assistant' ),
                'learn_more'  => array(
                    'title'       => __( 'Automatic Blog Post Generation', 'webnlive-ai-assistant' ),
                    'description' => __( "Create SEO-friendly blog posts in minutes with AI-powered automation. No more struggling with ideas or structure! Our AI analyzes keywords and follows SEO best practices to generate high-quality, engaging content. Need a full article or just an outline? We’ve got you covered! The content is plagiarism-free, easy to read, and perfectly suited for your niche. Customize the tone and style to match your brand’s voice effortlessly. Save time, rank higher, and keep your audience hooked—without the writing stress!", 'webnlive-ai-assistant' ),
                ),
            ),
            array(
                'color_class' => 'success',
                'icon'        => 'shopping-cart',
                'title'       => __( 'Automatic Product Description', 'webnlive-ai-assistant' ),
                'description' => __( 'Effortlessly create compelling product descriptions effortlessly with AI to boost sales.', 'webnlive-ai-assistant' ),
                'learn_more'  => array(
                    'title'       => __( 'Automatic Product Description', 'webnlive-ai-assistant' ),
                    'description' => __( "Generate compelling product descriptions effortlessly with our AI-powered tool! Forget the struggle of writing long, boring descriptions. Our AI turns your products into irresistible must-haves with just a few clicks. It highlights all the juicy details, captures attention, and uses smart SEO techniques to make sure your products show up in search results. Whether it's a quirky gadget or a luxurious beauty item, watch as your product descriptions pop with creativity, charm, and the right keywords to boost sales. Let the AI work its magic while you sit back and relax!", 'webnlive-ai-assistant' ),
                ),
            ),
            array(
                'color_class' => 'warning',
                'icon'        => 'share-alt',
                'title'       => __( 'Social Media Content', 'webnlive-ai-assistant' ),
                'description' => __( 'Instantly create engaging social media content that grabs attention and sparks interaction!', 'webnlive-ai-assistant' ),
                'learn_more'  => array(
                    'title'       => __( 'Social Media Content Generation', 'webnlive-ai-assistant' ),
                    'description' => __( "Create engaging social media content with ease using AI-powered tools. Instantly craft posts, captions, and hashtags that are perfectly tailored for different platforms. Whether it’s for Instagram, Facebook, Twitter, or LinkedIn, AI helps you generate content that captures attention, sparks conversation, and drives engagement. Say goodbye to writer’s block and hello to fresh, creative social media content!", 'webnlive-ai-assistant' ),
                ),
            ),
            array(
                'color_class' => 'primary',
                'icon'        => 'envelope',
                'title'       => __( 'Email Campaign Content', 'webnlive-ai-assistant' ),
                'description' => __( 'Effortlessly generate highly persuasive and engaging email campaign content.', 'webnlive-ai-assistant' ),
                'learn_more'  => array(
                    'title'       => __( 'Email Campaign Content Generation', 'webnlive-ai-assistant' ),
                    'description' => __( "Generate persuasive and engaging email campaign content with ease. Create emails that captivate your audience and drive action. Our AI-powered tool helps you craft attention-grabbing subject lines, compelling body content, and strong calls to action. Whether you’re promoting a product, service, or special offer, your emails will stand out in inboxes. Effortlessly generate high-converting email copy that boosts engagement and increases conversions. Perfect for marketers looking to improve email marketing results and grow their business.", 'webnlive-ai-assistant' ),
                ),
            ),
            array(
                'color_class' => 'danger',
                'icon'        => 'question-circle',
                'title'       => __( 'FAQ Generation', 'webnlive-ai-assistant' ),
                'description' => __( 'Automatically generate relevant and SEO-friendly FAQs to enhance user experience.', 'webnlive-ai-assistant' ),
                'learn_more'  => array(
                    'title'       => __( 'FAQ Generation', 'webnlive-ai-assistant' ),
                    'description' => __( "Easily generate FAQs for any content or product with AI. Save time and effort while creating the most common questions your audience might ask. Boost engagement and provide instant answers to your customers. These AI-powered FAQs are SEO-friendly, ensuring your content ranks higher in search results. With just a few clicks, you can add relevant and helpful questions to your website, making it more user-friendly and informative.", 'webnlive-ai-assistant' ),
                ),
            ),
            array(
                'color_class' => 'warning',
                'icon'        => 'comments',
                'title'       => __( 'Reviews and Testimonial', 'webnlive-ai-assistant' ),
                'description' => __( 'Easily create authentic reviews and testimonials with AI, adding credibility to your brand.', 'webnlive-ai-assistant' ),
                'learn_more'  => array(
                    'title'       => __( 'Reviews and Testimonial Builder', 'webnlive-ai-assistant' ),
                    'description' => __( "Build authentic reviews and testimonials effortlessly with AI. Instantly generate genuine feedback that boosts your product’s credibility. Let AI create compelling reviews and testimonials that speak directly to your audience. With just a few clicks, you'll have trusted opinions to highlight your product’s best features. Trustworthy reviews increase customer confidence and drive sales.", 'webnlive-ai-assistant' ),
                ),
            ),
            array(
                'color_class' => 'primary',
                'icon'        => 'globe',
                'title'       => __( 'Website Content Generation', 'webnlive-ai-assistant' ),
                'description' => __( 'Quickly generate complete website content with AI, including text, headlines, and descriptions.', 'webnlive-ai-assistant' ),
                'learn_more'  => array(
                    'title'       => __( 'Automatic Website Content Generation', 'webnlive-ai-assistant' ),
                    'description' => __( "Generate full website content effortlessly with AI. From catchy headings to engaging text, everything is covered. Let AI help you craft SEO-friendly, high-quality content that boosts your site's visibility. Whether you're building a blog, business site, or e-commerce store, AI-powered tools make content creation fast and easy. Say goodbye to writer's block and hello to a seamless content creation process. Make your website stand out with unique, search-optimized content that keeps your audience hooked.", 'webnlive-ai-assistant' ),
                ),
            ),
            array(
                'color_class' => 'info',
                'icon'        => 'file',
                'title'       => __( 'AI Generated Templates', 'webnlive-ai-assistant' ),
                'description' => __( 'Get access to a variety of AI-powered content templates for different purposes.', 'webnlive-ai-assistant' ),
                'learn_more'  => array(
                    'title'       => __( 'AI-Generated Custom Content Templates', 'webnlive-ai-assistant' ),
                    'description' => __( "Unlock a variety of AI-generated content templates for every need. Whether it's blog posts, social media updates, or product descriptions, we've got you covered. These ready-to-use templates help you save time and create high-quality content fast. Perfect for marketers, bloggers, and business owners looking to stay ahead in the digital world. Effortlessly generate SEO-friendly content tailored to your goals. With our AI-powered templates, you can focus on what matters—growing your business.", 'webnlive-ai-assistant' ),
                ),
            ),
        );

        foreach ( $features as $feature ) :
            ?>
            <div class="col-md-3">
                <div class="card border-<?php echo esc_attr( $feature['color_class'] ); ?> mx-sm-1 p-3">
                    <div class="card border-<?php echo esc_attr( $feature['color_class'] ); ?> shadow text-<?php echo esc_attr( $feature['color_class'] ); ?> p-3 my-card">
                        <span class="fas fa-<?php echo esc_attr( $feature['icon'] ); ?>" aria-hidden="true"></span>
                    </div>
                    <div class="text-<?php echo esc_attr( $feature['color_class'] ); ?> text-center mt-3">
                        <h6><?php echo esc_html( $feature['title'] ); ?></h6>
                    </div>
                    <div class="text-<?php echo esc_attr( $feature['color_class'] ); ?> text-center mt-2">
                        <p><?php echo esc_html( $feature['description'] ); ?></p>
                        <a href="#" class="learn-more-link"
                           data-title="<?php echo esc_attr( $feature['learn_more']['title'] ); ?>"
                           data-description="<?php echo esc_attr( $feature['learn_more']['description'] ); ?>">
                            <?php esc_html_e( 'Learn More', 'webnlive-ai-assistant' ); ?>
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- Video Section (outside the card) -->
<div class="col-md-8 offset-md-2 mt-5">
    <div class="text-info text-center mt-3">
        <h6><?php esc_html_e( 'How It Works - Video Tutorial', 'webnlive-ai-assistant' ); ?></h6>
    </div>
    <div class="text-info text-center mt-2">
        <p><?php esc_html_e( 'Watch this short 5–15 minutes video to learn how to use the plugin and generate content effortlessly.', 'webnlive-ai-assistant' ); ?></p>

        <!-- Instead of iframe, use a safe link -->
        <p class="text-center">
            <a href="https://www.youtube.com/watch?v=p76RQalr1-8" 
               class="button button-primary mt-2" 
               target="_blank" 
               rel="noopener noreferrer">
               <?php esc_html_e( '▶ Watch on YouTube', 'webnlive-ai-assistant' ); ?>
            </a>
        </p>
    </div>
</div>

<!-- Modal Structure -->
<div id="featureModal" class="webnlive-ai-assistant-modal">
    <div class="webnlive-ai-assistant-modal-content">
        <span class="webnlive-ai-assistant-close">&times;</span>
        <h2 id="modalTitle"><?php esc_html_e( 'Feature Title', 'webnlive-ai-assistant' ); ?></h2>
        <p id="modalDescription"><?php esc_html_e( 'Feature details will be shown here...', 'webnlive-ai-assistant' ); ?></p>
    </div>
</div>