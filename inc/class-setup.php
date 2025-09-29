<?php
/**
 * Theme Setup Class
 *
 * Handles theme setup, support features, and WordPress configurations.
 *
 * @package Aragrow_Speedy_Gonzalez
 * @since 1.0.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

if ( ! class_exists( 'Aragrow_Setup' ) ) {

    class Aragrow_Setup {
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
            error_log(__METHOD__);
            add_action('after_setup_theme', [$this, 'theme_setup'],20);
            add_action('widgets_init', [$this, 'register_sidebars']);
            add_action('init', [$this, 'register_image_sizes']);
            add_filter('body_class', [$this, 'body_classes']);
            add_filter('post_class', [$this, 'post_classes']);
            add_action( 'wp_enqueue_scripts', [$this, 'enqueue_chat_search_assets'] );
            add_action( 'wp_ajax_aragrow_search', [$this, 'aragrow_ajax_search'] );
            add_action( 'wp_ajax_nopriv_aragrow_search', [$this, 'aragrow_ajax_search'] );
        }
        
        /**
         * Theme setup
         */
        public function theme_setup() {
            error_log(__METHOD__);

            // Add theme
            // Make theme available for translation
            load_theme_textdomain('aragrow-speedy-gonzalez', ARAGROW_THEME_DIR . '/languages');
            
            // Add default posts and comments RSS feed links to head
            add_theme_support('automatic-feed-links');
            
            // Let WordPress manage the document title
            add_theme_support('title-tag');
            
            // Enable support for Post Thumbnails on posts and pages
            add_theme_support('post-thumbnails');
            
            // Switch default core markup to output valid HTML5
            add_theme_support('html5', [
                'search-form',
                'comment-form',
                'comment-list',
                'gallery',
                'caption',
                'style',
                'script',
                'navigation-widgets',
            ]);
            
            // Set up the WordPress core custom background feature
            add_theme_support('custom-background', [
                'default-color' => 'ffffff',
                'default-image' => '',
            ]);
            
            // Add theme support for selective refresh for widgets
            add_theme_support('customize-selective-refresh-widgets');
            
            // Add support for custom logo
            add_theme_support('custom-logo', [
                'height'      => 60,
                'width'       => 240,
                'flex-width'  => true,
                'flex-height' => true,
                'header-text' => ['site-title', 'site-description'],
            ]);
            
            // Gutenberg support
            add_theme_support('wp-block-styles');
            add_theme_support('responsive-embeds');
            add_theme_support('align-wide');
            add_theme_support('editor-styles');
            add_theme_support('dark-editor-style');
            
            // Block templates and template parts
            add_theme_support('block-templates');
            add_theme_support('block-template-parts');
            
            // Custom line height controls
            add_theme_support('custom-line-height');
            
            // Custom units
            add_theme_support('custom-units');
            
            // Custom spacing
            add_theme_support('custom-spacing');
            
            // Link color control
            add_theme_support('link-color');
            
            // Border controls
            add_theme_support('border');
            
            // Appearance tools
            add_theme_support('appearance-tools');
            
            add_theme_support('menus');
            // Register navigation menus
            register_nav_menus([
                'primary' => __('Primary Navigation', 'aragrow-speedy-gonzalez'),
                'footer'  => __('Footer Navigation', 'aragrow-speedy-gonzalez'),
                'social'  => __('Social Links', 'aragrow-speedy-gonzalez'),
            ]);
           
            // Set content width
            if (!isset($content_width)) {
                $content_width = 800;
            }
        }
        
        /**
        * Enqueue chat-search assets and register AJAX handler
        */
        public function enqueue_chat_search_assets() {
            wp_enqueue_style( 'aragrow-chat-search', get_template_directory_uri() . '/assets/css/aragrow-chat-search.css', [], '1.0' );

            wp_enqueue_script( 'aragrow-chat-search', get_template_directory_uri() . '/assets/js/aragrow-chat-search.js', [], '1.0', true );
            wp_localize_script( 'aragrow-chat-search', 'AragrowChatSearch', [
                'ajax_url' => admin_url( 'admin-ajax.php' ),
                'nonce'    => wp_create_nonce( 'aragrow_search' ),
                'no_results' => __( 'No results found', 'aragrow-speedy-gonzalez' ),
            ] );
        }

        /**
         * AJAX search handler — returns JSON of matched posts/pages
         */
        function aragrow_ajax_search() {
            check_ajax_referer( 'aragrow_search', 'nonce' );

            $q = isset( $_POST['q'] ) ? wp_strip_all_tags( wc_clean( $_POST['q'] ?? '' ) ) : '';

            if ( empty( $q ) ) {
                wp_send_json_error( [ 'message' => __( 'Empty query', 'aragrow-speedy-gonzalez' ) ] );
            }

            $args = [
                's'                 => $q,
                'posts_per_page'    => 6,
                'post_status'       => 'publish',
                'ignore_sticky_posts'=> true,
            ];

            $query = new WP_Query( $args );

            $results = [];
            if ( $query->have_posts() ) {
                while ( $query->have_posts() ) {
                    $query->the_post();
                    $results[] = [
                        'title'   => get_the_title(),
                        'excerpt' => wp_trim_words( get_the_excerpt() ? get_the_excerpt() : get_the_content(), 24, '...' ),
                        'link'    => get_permalink(),
                        'type'    => get_post_type(),
                    ];
                }
                wp_reset_postdata();
            }

            wp_send_json_success( [ 'query' => $q, 'results' => $results ] );
        }

        /**
         * Register widget areas
         */
        public function register_sidebars() {
            register_sidebar([
                'name'          => __('Primary Sidebar', 'aragrow-speedy-gonzalez'),
                'id'            => 'sidebar-1',
                'description'   => __('Add widgets here to appear in your sidebar.', 'aragrow-speedy-gonzalez'),
                'before_widget' => '<section id="%1$s" class="widget %2$s">',
                'after_widget'  => '</section>',
                'before_title'  => '<h3 class="widget-title">',
                'after_title'   => '</h3>',
            ]);
            
            register_sidebar([
                'name'          => __('Footer Widgets', 'aragrow-speedy-gonzalez'),
                'id'            => 'footer-widgets',
                'description'   => __('Add widgets here to appear in your footer.', 'aragrow-speedy-gonzalez'),
                'before_widget' => '<div id="%1$s" class="footer-widget %2$s">',
                'after_widget'  => '</div>',
                'before_title'  => '<h4 class="footer-widget-title">',
                'after_title'   => '</h4>',
            ]);
        }
        
        /**
         * Register custom image sizes
         */
        public function register_image_sizes() {
            // Hero image size
            add_image_size('aragrow-hero', 1200, 600, true);
            
            // Featured image size
            add_image_size('aragrow-featured', 800, 400, true);
            
            // Thumbnail size
            add_image_size('aragrow-thumb', 300, 200, true);
            
            // Square size for social sharing
            add_image_size('aragrow-square', 400, 400, true);
        }
        
        /**
         * Add custom body classes
         */
        public function body_classes($classes) {
            // Add class for JavaScript detection
            $classes[] = 'no-js';
            
            // Add class for mobile detection
            if (wp_is_mobile()) {
                $classes[] = 'is-mobile';
            }
            
            // Add class for singular posts/pages
            if (is_singular()) {
                $classes[] = 'is-singular';
            }
            
            // Add class for pages with sidebar
            if (is_active_sidebar('sidebar-1') && !is_page_template('page-full-width.php')) {
                $classes[] = 'has-sidebar';
            } else {
                $classes[] = 'no-sidebar';
            }
            
            // Add class for custom logo
            if (has_custom_logo()) {
                $classes[] = 'has-custom-logo';
            }
            
            // Add class for navigation menu
            if (has_nav_menu('primary')) {
                $classes[] = 'has-primary-menu';
            }
            
            return $classes;
        }
        
        /**
         * Add custom post classes
         */
        public function post_classes($classes) {
            // Add class for posts with featured images
            if (has_post_thumbnail()) {
                $classes[] = 'has-featured-image';
            }
            
            // Add class for posts with excerpts
            if (has_excerpt()) {
                $classes[] = 'has-excerpt';
            }
            
            return $classes;
        }
        
        /**
         * Get theme mod with fallback
         */
        public static function get_theme_mod($setting, $default = '') {
            return get_theme_mod($setting, $default);
        }
        
        /**
         * Check if we're using block themes
         */
        public static function is_block_theme() {
            return function_exists('wp_is_block_theme') && wp_is_block_theme();
        }
        
        /**
         * Get content width
         */
        public static function get_content_width() {
            global $content_width;
            return $content_width ?: 800;
        }
        
        /**
         * Check if sidebar should be displayed
         */
        public static function show_sidebar() {
            return (
                is_active_sidebar('sidebar-1') &&
                !is_page_template('page-full-width.php') &&
                !is_404()
            );
        }
    }
}