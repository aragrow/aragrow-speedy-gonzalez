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

class Aragrow_Blocks {

    /**
     * Constructor
     */
    public function __construct() {
        error_log(__CLASS__);
        add_action('init', [$this, 'register_blocks']);
        add_action('init', [$this, 'register_block_patterns']);
        add_action('init', [$this, 'register_block_styles']);
        add_action('enqueue_block_editor_assets', [$this, 'enqueue_block_editor_assets']);
        add_filter('block_categories_all', [$this, 'add_block_categories']);
        add_filter('allowed_block_types_all', [$this, 'allowed_block_types']);
    }

    /**
     * Register custom blocks
     */
    public function register_blocks() {
        $blocks_dir = ARAGROW_THEME_DIR . '/blocks';

        // REMOVE THIS DEBUGGING LINE: echo($blocks_dir);exit;

        if (!is_dir($blocks_dir)) {
            return;
        }

        // Auto-register all blocks using the full path to block.json
        $block_folders = glob($blocks_dir . '/*', GLOB_ONLYDIR);

        foreach ($block_folders as $block_folder) {
            $block_json_path = $block_folder . '/block.json';

            if (file_exists($block_json_path)) {
                $block_settings = []; // Initialize an array for additional settings

                // Read block.json to get the block name
                $block_metadata = json_decode(file_get_contents($block_json_path), true);
                $block_name = $block_metadata['name'] ?? null;

                // Conditionally assign render_callback for known dynamic blocks based on their name
                if ( 'aragrow/hero' === $block_name && method_exists( $this, 'render_hero_block' ) ) {
                   // $block_settings['render_callback'] = [$this, 'render_hero_block'];
                }
                // Add similar conditional logic here for other dynamic blocks as you create their block.json files:
                // if ( 'aragrow/featured-posts' === $block_name && method_exists( $this, 'render_featured_posts_block' ) ) {
                //     $block_settings['render_callback'] = [$this, 'render_featured_posts_block'];
                // }
                // if ( 'aragrow/cta' === $block_name && method_exists( $this, 'render_cta_block' ) ) {
                //     $block_settings['render_callback'] = [$this, 'render_cta_block'];
                // }

                // Use the metadata file path and any additional settings (like render_callback)
                register_block_type( $block_json_path, $block_settings );
            }
        }

        // Register dynamic blocks that *do not* use block.json (if any remain)
        $this->register_dynamic_blocks();
    }

    /**
     * Register dynamic blocks that do not use block.json
     *
     * IMPORTANT: 'aragrow/hero' has been removed from here as it now uses block.json.
     * If you create block.json files for 'aragrow/featured-posts' and 'aragrow/cta',
     * they should also be removed from this method and their render_callback added
     * to the 'register_blocks()' method as shown above.
     */
    private function register_dynamic_blocks() {
        // Hero Block is now registered via block.json, so it's removed from here.

        // Featured Posts Block
        register_block_type('aragrow/featured-posts', [
            'category' => 'aragrow',
            'attributes' => [
                'numberOfPosts' => [
                    'type' => 'number',
                    'default' => 3
                ],
                'categories' => [
                    'type' => 'array',
                    'default' => []
                ],
                'showExcerpt' => [
                    'type' => 'boolean',
                    'default' => true
                ],
                'showDate' => [
                    'type' => 'boolean',
                    'default' => true
                ]
            ],
            'render_callback' => [$this, 'render_featured_posts_block']
        ]);

        // CTA Block
        register_block_type('aragrow/cta', [
            'category' => 'aragrow',
            'attributes' => [
                'title' => [
                    'type' => 'string',
                    'default' => ''
                ],
                'content' => [
                    'type' => 'string',
                    'default' => ''
                ],
                'buttonText' => [
                    'type' => 'string',
                    'default' => ''
                ],
                'buttonUrl' => [
                    'type' => 'string',
                    'default' => ''
                ],
                'backgroundColor' => [
                    'type' => 'string',
                    'default' => '#f8f9fa'
                ]
            ],
            'render_callback' => [$this, 'render_cta_block']
        ]);
    }

    /**
     * Register block patterns
     */
    public function register_block_patterns() {
        // Hero pattern
        // NOTE: The 'content' for the hero pattern should reflect the structure of the Aragrow Hero block.
        // It's already correctly using your custom block.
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
            'content' => '<!-- wp:columns -->
                <div class="wp-block-columns">
                    <!-- wp:column -->
                    <div class="wp-block-column">
                        <!-- wp:heading -->
                        <h2>Column Title</h2>
                        <!-- /wp:heading -->
                        <!-- wp:paragraph -->
                        <p>Your content here...</p>
                        <!-- /wp:paragraph -->
                    </div>
                    <!-- /wp:column -->
                    <!-- wp:column -->
                    <div class="wp-block-column">
                        <!-- wp:image -->
                        <figure class="wp-block-image"><img alt=""/></figure>
                        <!-- /wp:image -->
                    </div>
                    <!-- /wp:column -->
                </div>
                <!-- /wp:columns -->',
            'categories' => ['aragrow-patterns'],
        ]);

        // CTA pattern
        // NOTE: The 'content' for the CTA pattern should reflect the structure of the Aragrow CTA block.
        // It's already correctly using your custom block.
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
        wp_enqueue_script(
            'aragrow-block-editor',
            ARAGROW_THEME_URI . '/assets/js/block-editor.js',
            ['wp-blocks', 'wp-dom-ready', 'wp-edit-post'],
            ARAGROW_THEME_VERSION,
            true
        );

        wp_enqueue_style(
            'aragrow-block-editor-styles',
            ARAGROW_THEME_URI . '/assets/css/block-editor.css',
            ['wp-edit-blocks'],
            ARAGROW_THEME_VERSION
        );
    }

    /**
     * Add custom block categories
     */
    public function add_block_categories($categories) {
        return array_merge(
            $categories,
            [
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
            ]
        );
    }

    /**
     * Control allowed block types
     */
    public function allowed_block_types($allowed_blocks) {
        // For performance, you can limit blocks here
        // Return true to allow all blocks, or array of specific blocks
        return true;
    }

    /**
     * Render Hero Block
     */
    public function render_hero_block($attributes) {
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
    public function render_featured_posts_block($attributes) {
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
            return '';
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
    public function render_cta_block($attributes) {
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