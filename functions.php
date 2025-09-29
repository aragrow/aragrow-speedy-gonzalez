<?php
/**
 * Aragrow Speedy Gonzalez Theme Functions
 *
 * Ultra-fast WordPress theme built for speed and performance.
 * Loads in under 1 second with modular architecture.
 *
 * @package Aragrow_Speedy_Gonzalez
 * @since 1.0.0
 */


// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Define theme constants
define('ARAGROW_THEME_VERSION', '1.0.0');
define('ARAGROW_THEME_DIR', get_template_directory());
define('ARAGROW_THEME_URI', get_template_directory_uri());

add_action('init', function() {
    error_log('ARAGROW_THEME_DIR: ' . (defined('ARAGROW_THEME_DIR') ? ARAGROW_THEME_DIR : 'NOT DEFINED'));
    error_log('ARAGROW_THEME_URI: ' . (defined('ARAGROW_THEME_URI') ? ARAGROW_THEME_URI : 'NOT DEFINED'));
    error_log('Blocks dir exists: ' . (is_dir(ARAGROW_THEME_DIR . '/blocks') ? 'YES' : 'NO'));
});

/**
 * Autoload theme classes
 */
spl_autoload_register(function ($class_name) {
    error_log("Loading class: " . $class_name);
    if (strpos($class_name, 'Aragrow_') === 0) {
        $class_file = ARAGROW_THEME_DIR . '/inc/class-' . strtolower(str_replace('_', '-', substr($class_name, 8))) . '.php';
        if (file_exists($class_file)) {
            require_once $class_file;
        }
    }
});

/**
 * Main Theme Setup Class
 */
if ( ! class_exists( 'Aragrow_Theme' ) ) {

    class Aragrow_Theme {
        
        /**
         * Initialize theme
         */
        public function __construct() {

            //add_action('after_setup_theme', [$this, 'setup']);
            add_action('wp_enqueue_scripts', [$this, 'enqueue_assets']);
            add_action('enqueue_block_editor_assets', [$this, 'enqueue_editor_assets']);
            add_action('init', [$this, 'register_blocks']);

            // Initialize theme modules
            Aragrow_Setup::instance();
            Aragrow_Assets::instance();
            Aragrow_Blocks::instance();
            Aragrow_Customizer::instance();
            Aragrow_Header::instance();
        }
        
        /**
         * Theme setup
         */
        public function setup() {
            print(__CLASS__);
            // Add theme support
            add_theme_support('post-thumbnails');
            add_theme_support('title-tag');
            add_theme_support('html5', [
                'search-form',
                'comment-form',
                'comment-list',
                'gallery',
                'caption',
                'style',
                'script'
            ]);
            add_theme_support('customize-selective-refresh-widgets');
            add_theme_support('responsive-embeds');
            
            // Gutenberg support
            add_theme_support('wp-block-styles');
            add_theme_support('align-wide');
            add_theme_support('editor-styles');
            add_theme_support('block-templates');
            add_theme_support('block-template-parts');
            
            // Custom logo
            add_theme_support('custom-logo', [
                'height'      => 60,
                'width'       => 240,
                'flex-width'  => true,
                'flex-height' => true,
            ]);

            add_theme_support( 'menus' );
            // Register navigation menus
            register_nav_menus([
                'primary' => __('Primary Menu', 'aragrow-speedy-gonzalez'),
                'footer'  => __('Footer Menu', 'aragrow-speedy-gonzalez'),
            ]);
            
            // Load text domain
            load_theme_textdomain('aragrow-speedy-gonzalez', ARAGROW_THEME_DIR . '/languages');
            
            // Add editor styles
            add_editor_style('assets/css/editor-style.css');

        }
        
        /**
         * Enqueue frontend assets
         */
        public function enqueue_assets() {
            // Main stylesheet (already included via style.css)
            wp_enqueue_style(
                'aragrow-style',
                get_stylesheet_uri(),
                [],
                ARAGROW_THEME_VERSION
            );
            
            // Critical CSS inline (for performance)
            $critical_css = $this->get_critical_css();
            if ($critical_css) {
                wp_add_inline_style('aragrow-style', $critical_css);
            }
            
            // Main JavaScript (only if needed)
            if ($this->needs_javascript()) {
                wp_enqueue_script(
                    'aragrow-main',
                    ARAGROW_THEME_URI . '/assets/js/main.js',
                    [],
                    ARAGROW_THEME_VERSION,
                    true
                );
            }
            
            // Comment reply script
            if (is_singular() && comments_open() && get_option('thread_comments')) {
                wp_enqueue_script('comment-reply');
            }
        }
        
        /**
         * Enqueue editor assets
         */
        public function enqueue_editor_assets() {
            wp_enqueue_style(
                'aragrow-editor-style',
                ARAGROW_THEME_URI . '/assets/css/editor-style.css',
                [],
                ARAGROW_THEME_VERSION
            );
        }
        
        /**
         * Register custom blocks
         */
        public function register_blocks() {
            $blocks_dir = ARAGROW_THEME_DIR . '/blocks';
            
            if (is_dir($blocks_dir)) {
                $blocks = glob($blocks_dir . '/*/block.json');
                
                foreach ($blocks as $block_json) {
                    $block_dir = dirname($block_json);
                    register_block_type($block_dir);
                }
            }
        }
        
        /**
         * Get critical CSS for inline injection
         */
        private function get_critical_css() {
            // Return minimal critical CSS for above-the-fold content
            return '
                body{font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,sans-serif}
                .wp-site-blocks{max-width:1200px;margin:0 auto;padding:0 1rem}
                img{max-width:100%;height:auto}
            ';
        }
        
        /**
         * Check if JavaScript is needed
         */
        private function needs_javascript() {
            // Only load JS when actually needed
            return (
                is_singular() && comments_open() ||
                has_nav_menu('primary') ||
                is_customize_preview()
            );
        }

    }

} // End If

/**
 * Performance Optimizations
 */
if ( ! class_exists( 'Aragrow_Performance' ) ) {
    
    class Aragrow_Performance {
        
        public function __construct() {
            add_action('init', [$this, 'optimize_wordpress']);
            add_action('wp_enqueue_scripts', [$this, 'dequeue_unnecessary_scripts'], 100);
            add_filter('wp_resource_hints', [$this, 'add_resource_hints'], 10, 2);
        }
        
        /**
         * Optimize WordPress for speed
         */
        public function optimize_wordpress() {
            // Remove unnecessary WordPress features
            remove_action('wp_head', 'wp_generator');
            remove_action('wp_head', 'wlwmanifest_link');
            remove_action('wp_head', 'rsd_link');
            remove_action('wp_head', 'wp_shortlink_wp_head');
            remove_action('wp_head', 'adjacent_posts_rel_link_wp_head');
            
            // Disable emojis
            remove_action('wp_head', 'print_emoji_detection_script', 7);
            remove_action('wp_print_styles', 'print_emoji_styles');
            remove_action('admin_print_scripts', 'print_emoji_detection_script');
            remove_action('admin_print_styles', 'print_emoji_styles');
            
            // Remove query strings from static resources
            add_filter('script_loader_src', [$this, 'remove_query_strings'], 15, 1);
            add_filter('style_loader_src', [$this, 'remove_query_strings'], 15, 1);
        }
        
        /**
         * Dequeue unnecessary scripts
         */
        public function dequeue_unnecessary_scripts() {
            // Remove jQuery migrate
            if (!is_admin()) {
                wp_deregister_script('jquery-migrate');
            }
            
            // Remove block library CSS if not needed
            if (!$this->has_blocks()) {
                wp_dequeue_style('wp-block-library');
                wp_dequeue_style('wp-block-library-theme');
            }
        }
        
        /**
         * Add resource hints for performance
         */
        public function add_resource_hints($urls, $relation_type) {
            if ('dns-prefetch' === $relation_type) {
                $urls[] = '//fonts.googleapis.com';
                $urls[] = '//fonts.gstatic.com';
            }
            return $urls;
        }
        
        /**
         * Remove query strings from static resources
         */
        public function remove_query_strings($src) {
            if (strpos($src, 'ver=')) {
                $src = remove_query_arg('ver', $src);
            }
            return $src;
        }
        
        /**
         * Check if current page has blocks
         */
        private function has_blocks() {
            if (is_singular()) {
                global $post;
                return has_blocks($post->post_content);
            }
            return false;
        }
    }

}

/**
 * Initialize theme
 */
function aragrow_init() {
    new Aragrow_Theme();
    new Aragrow_Performance();
}
add_action('after_setup_theme', 'aragrow_init');

/**
 * Utility Functions
 */

/**
 * Get theme version
 */
function aragrow_get_version() {
    return ARAGROW_THEME_VERSION;
}

/**
 * Check if we're in development mode
 */
function aragrow_is_dev() {
    return defined('WP_DEBUG') && WP_DEBUG;
}

/**
 * Conditional asset loading
 */
function aragrow_maybe_enqueue_style($handle, $src, $deps = [], $media = 'all') {
    if (aragrow_is_dev() || !file_exists(ARAGROW_THEME_DIR . '/assets/css/' . $handle . '.min.css')) {
        wp_enqueue_style($handle, $src, $deps, ARAGROW_THEME_VERSION, $media);
    } else {
        wp_enqueue_style($handle, str_replace('.css', '.min.css', $src), $deps, ARAGROW_THEME_VERSION, $media);
    }
}

/**
 * Get template part with fallback
 */
function aragrow_get_template_part($slug, $name = null, $args = []) {
    if ($args && is_array($args)) {
        extract($args);
    }
    
    $templates = [];
    if ($name) {
        $templates[] = "{$slug}-{$name}.php";
    }
    $templates[] = "{$slug}.php";
    
    $located = locate_template($templates);
    if ($located) {
        include $located;
    }
}

/**
 * Custom excerpt length
 */
function aragrow_excerpt_length($length) {
    return 20;
}
add_filter('excerpt_length', 'aragrow_excerpt_length');

/**
 * Custom excerpt more
 */
function aragrow_excerpt_more($more) {
    return '...';
}
add_filter('excerpt_more', 'aragrow_excerpt_more');