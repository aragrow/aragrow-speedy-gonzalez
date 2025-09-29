<?php
/**
 * Blocks Management Class
 *
 * Handles custom Gutenberg blocks, block patterns, and block styles.
 *
 * @package Aragrow_Speedy_Gonzalez
 * @since 1.0.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

if ( ! class_exists( 'Aragrow_Blocks' ) ) {

    class Aragrow_Blocks {
        private static $instance = null;

        public static function instance() {
            if ( null === self::$instance ) {
                self::$instance = new self();
            }
            return self::$instance;
        }

        /**
         * Constructor
         */
        public function __construct() {
            error_log('Initiate: '.__METHOD__);
            
            // Register block categories first, before blocks
            add_filter('block_categories_all', [$this, 'add_block_categories'], 10, 2);
            add_filter( 'block_categories', [ $this, 'add_block_categories' ], 10, 2 );
            // Then register blocks and patterns
            add_action('init', [$this, 'register_blocks']);
            add_action('init', [$this, 'register_block_patterns']);
            add_action('init', [$this, 'register_block_styles']);

            // Editor assets
            add_action('enqueue_block_editor_assets', [$this, 'enqueue_block_editor_assets']);
            
            // Optional: control allowed blocks
            // add_filter('allowed_block_types_all', [$this, 'allowed_block_types'], 10, 2);
        }

        /**
         * Add custom block categories
         * Must run early to be available when blocks are registered
         */
        public function add_block_categories($categories, $context = null) {
            error_log('EXECUTING: '.__METHOD__);
            
            // Add our custom categories at the beginning
            $custom_categories = [
                [
                    'slug'  => 'aragrow',
                    'title' => __('Aragrow', 'aragrow-speedy-gonzalez'),
                    'icon'  => 'admin-customizer',
                ],
                [
                    'slug'  => 'aragrow-patterns',
                    'title' => __('Aragrow Patterns', 'aragrow-speedy-gonzalez'),
                    'icon'  => 'layout',
                ],
            ];
            
            return array_merge($custom_categories, $categories);
        }

        /**
         * Register custom blocks (reads blocks/block.json)
         */
        public function register_blocks() {
            error_log('EXECUTING: '.__METHOD__);

            if ( ! function_exists( 'register_block_type' ) ) {
                error_log( 'Aragrow_Blocks: register_block_type does not exist. Aborting.' );
                return;
            }

            $blocks_dir = ARAGROW_THEME_DIR . '/blocks';

            if (!is_dir($blocks_dir)) {
                error_log( 'Aragrow_Blocks: blocks directory not found: ' . $blocks_dir );
                return;
            }

            // Auto-register all blocks using the full path to block.json
            $block_folders = glob($blocks_dir . '/*', GLOB_ONLYDIR);
            if ( empty( $block_folders ) ) {
                error_log( 'Aragrow_Blocks: no block folders found in ' . $blocks_dir );
                return; // Exit early if no blocks found
            }

            error_log('Found block folders: ' . print_r( $block_folders, true ));
            
            foreach ($block_folders as $block_folder) {
                $block_json_path = $block_folder . '/block.json';

                if (file_exists($block_json_path)) {
                    $block_settings = []; // Additional settings to pass to register_block_type

                    // Read block.json to get the block name and metadata
                    $block_json_content = file_get_contents($block_json_path);
                    $block_metadata = json_decode($block_json_content, true);
                    
                    if (json_last_error() !== JSON_ERROR_NONE) {
                        error_log('Aragrow_Blocks: Invalid JSON in ' . $block_json_path . ' - ' . json_last_error_msg());
                        continue;
                    }
                    
                    $block_name = $block_metadata['name'] ?? null;
                    if (!$block_name) {
                        error_log('Aragrow_Blocks: No block name found in ' . $block_json_path);
                        continue;
                    }
                    
                    error_log('Registering block: ' . $block_name);
                    
                    // Conditionally assign render_callback for known dynamic blocks based on their name
                    if ( 'aragrow/hero' === $block_name && method_exists($this, 'render_hero_block') ) {
                        $block_settings['render_callback'] = [$this, 'render_hero_block'];
                    } elseif ( 'aragrow/featured-posts' === $block_name && method_exists($this, 'render_featured_posts_block') ) {
                        $block_settings['render_callback'] = [$this, 'render_featured_posts_block'];
                    } elseif ( 'aragrow/cta' === $block_name && method_exists($this, 'render_cta_block') ) {
                        $block_settings['render_callback'] = [$this, 'render_cta_block'];
                    }

                    // Register the block (pass the path to block.json and any additional settings)
                    try {
                        $result = register_block_type( $block_json_path, $block_settings );
                        if ($result) {
                            error_log( 'Aragrow_Blocks: Successfully registered block: ' . $block_name );
                        } else {
                            error_log( 'Aragrow_Blocks: Failed to register block: ' . $block_name );
                        }
                    } catch ( Throwable $e ) {
                        // Catch any registration errors so one bad block doesn't stop others
                        error_log( 'Aragrow_Blocks: Error registering block ' . $block_name . ' - ' . $e->getMessage() );
                    }
                } else {
                    error_log( 'Aragrow_Blocks: block.json not found in folder: ' . $block_folder );
                }
            }
        }

        /**
         * Register block patterns
         */
        public function register_block_patterns() {
            error_log('EXECUTING: '.__METHOD__);
            
            if ( ! function_exists( 'register_block_pattern' ) ) {
                error_log( 'Aragrow_Blocks: register_block_pattern does not exist. Aborting.' );
                return;
            }

            // Register pattern category first
            if ( function_exists( 'register_block_pattern_category' ) ) {
                register_block_pattern_category( 'aragrow-patterns', [
                    'label' => __( 'Aragrow Patterns', 'aragrow-speedy-gonzalez' ),
                ] );
            }

            // Hero pattern
            register_block_pattern('aragrow/hero-pattern', [
                'title' => __('Hero Section', 'aragrow-speedy-gonzalez'),
                'description' => __('A hero section with title, subtitle, and call-to-action button.', 'aragrow-speedy-gonzalez'),
                'content' => '<!-- wp:aragrow/hero {"title":"Welcome to Our Site","subtitle":"Fast, modern, and responsive","buttonText":"Get Started","buttonUrl":"#"} /-->',
                'categories' => ['aragrow-patterns'],
            ]);

            // Two column layout
            register_block_pattern('aragrow/two-columns', [
                'title' => __('Two Columns', 'aragrow-speedy-gonzalez'),
                'description' => __('Two column layout with content and image.', 'aragrow-speedy-gonzalez'),
                'content' => '<!-- wp:columns --><div class="wp-block-columns"><!-- wp:column --><div class="wp-block-column"><!-- wp:heading --><h2>Column Title</h2><!-- /wp:heading --><!-- wp:paragraph --><p>Your content here...</p><!-- /wp:paragraph --></div><!-- /wp:column --><!-- wp:column --><div class="wp-block-column"><!-- wp:image --><figure class="wp-block-image"><img alt=""/></figure><!-- /wp:image --></div><!-- /wp:column --></div><!-- /wp:columns -->',
                'categories' => ['aragrow-patterns'],
            ]);

            // CTA pattern
            register_block_pattern('aragrow/cta-pattern', [
                'title' => __('Call to Action', 'aragrow-speedy-gonzalez'),
                'description' => __('A call-to-action section with title, content, and button.', 'aragrow-speedy-gonzalez'),
                'content' => '<!-- wp:aragrow/cta {"title":"Ready to Get Started?","content":"Join thousands of satisfied customers today.","buttonText":"Sign Up Now","buttonUrl":"#"} /-->',
                'categories' => ['aragrow-patterns'],
            ]);
        }

        /**
         * Register block styles
         */
        public function register_block_styles() {
            error_log('EXECUTING: '.__METHOD__);
            
            if ( ! function_exists( 'register_block_style' ) ) {
                error_log( 'Aragrow_Blocks: register_block_style does not exist. Aborting.' );
                return;
            }
            
            // Button styles
            register_block_style('core/button', [
                'name' => 'outline',
                'label' => __('Outline', 'aragrow-speedy-gonzalez'),
            ]);

            register_block_style('core/button', [
                'name' => 'ghost',
                'label' => __('Ghost', 'aragrow-speedy-gonzalez'),
            ]);

            // Heading styles
            register_block_style('core/heading', [
                'name' => 'underline',
                'label' => __('Underline', 'aragrow-speedy-gonzalez'),
            ]);

            // Quote styles
            register_block_style('core/quote', [
                'name' => 'minimal',
                'label' => __('Minimal', 'aragrow-speedy-gonzalez'),
            ]);

            // Group styles
            register_block_style('core/group', [
                'name' => 'shadow',
                'label' => __('Shadow', 'aragrow-speedy-gonzalez'),
            ]);
        }

        /**
         * Enqueue block editor assets
         */
        public function enqueue_block_editor_assets() {
            error_log('EXECUTING: '.__METHOD__);
            
            $js_file = ARAGROW_THEME_DIR . '/assets/js/block-editor.js';
            $css_file = ARAGROW_THEME_DIR . '/assets/css/block-editor.css';
            
            if (file_exists($js_file)) {
                wp_enqueue_script(
                    'aragrow-block-editor',
                    ARAGROW_THEME_URI . '/assets/js/block-editor.js',
                    ['wp-blocks', 'wp-dom-ready', 'wp-edit-post'],
                    ARAGROW_THEME_VERSION,
                    true
                );
            }

            if (file_exists($css_file)) {
                wp_enqueue_style(
                    'aragrow-block-editor-styles',
                    ARAGROW_THEME_URI . '/assets/css/block-editor.css',
                    ['wp-edit-blocks'],
                    ARAGROW_THEME_VERSION
                );
            }
        }

        /**
         * Control allowed block types (optional)
         */
        public function allowed_block_types($allowed_blocks, $context) {
            error_log('EXECUTING: '.__METHOD__);
            // For performance, you can limit blocks here
            // Return true to allow all blocks, or array of specific blocks
            return true;
        }

        /**
         * Render Hero Block
         * Standard signature: ($attributes, $inner_content, $block)
         */
        public function render_hero_block($attributes = [], $inner_content = '', $block = null) {
            error_log('EXECUTING: '.__METHOD__);
            $title = $attributes['title'] ?? '';
            $subtitle = $attributes['subtitle'] ?? '';
            $button_text = $attributes['buttonText'] ?? '';
            $button_url = $attributes['buttonUrl'] ?? '';
            $alignment = $attributes['alignment'] ?? 'center';
            $bg_image = $attributes['backgroundImage'] ?? null;

            $bg_style = '';
            if ($bg_image && isset($bg_image['url'])) {
                $bg_style = 'background-image: url(' . esc_url($bg_image['url']) . ');';
            }

            ob_start();
            ?>
            <div class="aragrow-hero aragrow-hero--<?php echo esc_attr($alignment); ?>" style="<?php echo esc_attr($bg_style); ?>">
                <div class="aragrow-hero__content">
                    <?php if ($title): ?>
                        <h1 class="aragrow-hero__title"><?php echo esc_html($title); ?></h1>
                    <?php endif; ?>

                    <?php if ($subtitle): ?>
                        <p class="aragrow-hero__subtitle"><?php echo esc_html($subtitle); ?></p>
                    <?php endif; ?>

                    <?php if ($button_text && $button_url): ?>
                        <a href="<?php echo esc_url($button_url); ?>" class="aragrow-hero__button wp-block-button__link">
                            <?php echo esc_html($button_text); ?>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
            <?php
            return ob_get_clean();
        }

        /**
         * Render Featured Posts Block
         */
        public function render_featured_posts_block($attributes = [], $inner_content = '', $block = null) {
            error_log('EXECUTING: '.__METHOD__);
            $number_of_posts = $attributes['numberOfPosts'] ?? 3;
            $categories = $attributes['categories'] ?? [];
            $show_excerpt = $attributes['showExcerpt'] ?? true;
            $show_date = $attributes['showDate'] ?? true;

            $args = [
                'posts_per_page' => $number_of_posts,
                'post_status' => 'publish',
            ];

            if (!empty($categories)) {
                $args['category__in'] = $categories;
            }

            $posts = get_posts($args);

            if (empty($posts)) {
                return '<p>' . __('No posts found.', 'aragrow-speedy-gonzalez') . '</p>';
            }

            ob_start();
            ?>
            <div class="aragrow-featured-posts">
                <?php foreach ($posts as $post): ?>
                    <article class="aragrow-featured-post">
                        <?php if (has_post_thumbnail($post->ID)): ?>
                            <div class="aragrow-featured-post__image">
                                <a href="<?php echo esc_url(get_permalink($post->ID)); ?>">
                                    <?php echo get_the_post_thumbnail($post->ID, 'aragrow-featured'); ?>
                                </a>
                            </div>
                        <?php endif; ?>

                        <div class="aragrow-featured-post__content">
                            <h3 class="aragrow-featured-post__title">
                                <a href="<?php echo esc_url(get_permalink($post->ID)); ?>">
                                    <?php echo esc_html(get_the_title($post->ID)); ?>
                                </a>
                            </h3>

                            <?php if ($show_date): ?>
                                <time class="aragrow-featured-post__date">
                                    <?php echo esc_html(get_the_date('', $post->ID)); ?>
                                </time>
                            <?php endif; ?>

                            <?php if ($show_excerpt): ?>
                                <div class="aragrow-featured-post__excerpt">
                                    <?php echo wp_kses_post(get_the_excerpt($post->ID)); ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
            <?php
            return ob_get_clean();
        }

        /**
         * Render CTA Block
         */
        public function render_cta_block($attributes = [], $inner_content = '', $block = null) {
            error_log('EXECUTING: '.__METHOD__);
            $title = $attributes['title'] ?? '';
            $content = $attributes['content'] ?? '';
            $button_text = $attributes['buttonText'] ?? '';
            $button_url = $attributes['buttonUrl'] ?? '';
            $bg_color = $attributes['backgroundColor'] ?? '#f8f9fa';

            ob_start();
            ?>
            <div class="aragrow-cta" style="background-color: <?php echo esc_attr($bg_color); ?>;">
                <div class="aragrow-cta__content">
                    <?php if ($title): ?>
                        <h2 class="aragrow-cta__title"><?php echo esc_html($title); ?></h2>
                    <?php endif; ?>

                    <?php if ($content): ?>
                        <p class="aragrow-cta__text"><?php echo esc_html($content); ?></p>
                    <?php endif; ?>

                    <?php if ($button_text && $button_url): ?>
                        <a href="<?php echo esc_url($button_url); ?>" class="aragrow-cta__button wp-block-button__link">
                            <?php echo esc_html($button_text); ?>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
            <?php
            return ob_get_clean();
        }
    }
}