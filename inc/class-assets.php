<?php
/**
 * Assets Management Class
 *
 * Handles enqueuing of CSS, JavaScript, and other assets with performance optimization.
 *
 * @package Aragrow_Speedy_Gonzalez
 * @since 1.0.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

if ( ! class_exists( 'Aragrow_Assets' ) ) {

    class Aragrow_Assets {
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
            error_log(__CLASS__);
            add_action('wp_enqueue_scripts', [$this, 'enqueue_frontend_assets']);
            add_action('enqueue_block_editor_assets', [$this, 'enqueue_editor_assets']);
            add_action('wp_head', [$this, 'add_critical_css'], 1);
            add_action('wp_footer', [$this, 'add_inline_scripts'], 99);
            add_filter('style_loader_tag', [$this, 'optimize_css_delivery'], 10, 4);
            add_filter('script_loader_tag', [$this, 'optimize_js_delivery'], 10, 3);
        }
        
        /**
         * Enqueue frontend assets
         */
        public function enqueue_frontend_assets() {
            // Main stylesheet
            wp_enqueue_style(
                'aragrow-style',
                get_stylesheet_uri(),
                [],
                $this->get_file_version(get_stylesheet_directory() . '/style.css')
            );
            
            // Additional CSS files (conditionally loaded)
            $this->maybe_enqueue_conditional_styles();
            
            // Main JavaScript (only when needed)
            if ($this->needs_main_script()) {
                wp_enqueue_script(
                    'aragrow-main',
                    ARAGROW_THEME_URI . '/assets/js/main.js',
                    [],
                    $this->get_file_version(ARAGROW_THEME_DIR . '/assets/js/main.js'),
                    true
                );
                
                // Localize script with theme data
                wp_localize_script('aragrow-main', 'aragrowData', [
                    'ajaxUrl' => admin_url('admin-ajax.php'),
                    'nonce'   => wp_create_nonce('aragrow_nonce'),
                    'isMobile' => wp_is_mobile(),
                    'isRTL'   => is_rtl(),
                ]);
            }
            
            // Navigation script (only if menu exists)
            if (has_nav_menu('primary')) {
                wp_enqueue_script(
                    'aragrow-navigation',
                    ARAGROW_THEME_URI . '/assets/js/navigation.js',
                    [],
                    $this->get_file_version(ARAGROW_THEME_DIR . '/assets/js/navigation.js'),
                    true
                );
            }
            
            // Comment reply script
            if (is_singular() && comments_open() && get_option('thread_comments')) {
                wp_enqueue_script('comment-reply');
            }
            
            // Skip link focus fix for IE11
            wp_enqueue_script(
                'aragrow-skip-link-focus-fix',
                ARAGROW_THEME_URI . '/assets/js/skip-link-focus-fix.js',
                [],
                $this->get_file_version(ARAGROW_THEME_DIR . '/assets/js/skip-link-focus-fix.js'),
                true
            );
        }
        
        /**
         * Enqueue block editor assets
         */
        public function enqueue_editor_assets() {
            // Editor styles
            wp_enqueue_style(
                'aragrow-editor-style',
                ARAGROW_THEME_URI . '/assets/css/editor-style.css',
                ['wp-edit-blocks'],
                $this->get_file_version(ARAGROW_THEME_DIR . '/assets/css/editor-style.css')
            );
            
            // Editor JavaScript
            wp_enqueue_script(
                'aragrow-editor-script',
                ARAGROW_THEME_URI . '/assets/js/editor.js',
                ['wp-blocks', 'wp-dom-ready', 'wp-edit-post'],
                $this->get_file_version(ARAGROW_THEME_DIR . '/assets/js/editor.js'),
                true
            );
        }
        
        /**
         * Add critical CSS inline
         */
        public function add_critical_css() {
            $critical_css = $this->get_critical_css();
            if ($critical_css) {
                echo '<style id="aragrow-critical-css">' . $critical_css . '</style>';
            }
        }
        
        /**
         * Add inline scripts for performance
         */
        public function add_inline_scripts() {
            // Replace 'no-js' class with 'js'
            echo '<script>document.documentElement.className=document.documentElement.className.replace("no-js","js");</script>';
            
            // Preload next page on hover (for better UX)
            if (!wp_is_mobile()) {
                echo '<script>
                    document.addEventListener("DOMContentLoaded",function(){
                        var links=document.querySelectorAll("a[href^=\'/\'], a[href^=\'" . home_url() . "\']");
                        links.forEach(function(link){
                            link.addEventListener("mouseenter",function(){
                                var linkEl=document.createElement("link");
                                linkEl.rel="prefetch";
                                linkEl.href=this.href;
                                document.head.appendChild(linkEl);
                            },{once:true});
                        });
                    });
                </script>';
            }
        }
        
        /**
         * Optimize CSS delivery
         */
        public function optimize_css_delivery($html, $handle, $href, $media) {
            // Add preload for critical CSS files
            if (in_array($handle, ['aragrow-style'])) {
                $html = str_replace("rel='stylesheet'", "rel='preload' as='style' onload=\"this.onload=null;this.rel='stylesheet'\"", $html);
                $html .= '<noscript><link rel="stylesheet" href="' . $href . '" media="' . $media . '"></noscript>';
            }
            
            return $html;
        }
        
        /**
         * Optimize JavaScript delivery
         */
        public function optimize_js_delivery($tag, $handle, $src) {
            // Add async/defer to non-critical scripts
            $async_scripts = ['aragrow-main', 'aragrow-navigation'];
            $defer_scripts = ['aragrow-skip-link-focus-fix'];
            
            if (in_array($handle, $async_scripts)) {
                $tag = str_replace('<script ', '<script async ', $tag);
            } elseif (in_array($handle, $defer_scripts)) {
                $tag = str_replace('<script ', '<script defer ', $tag);
            }
            
            return $tag;
        }
        
        /**
         * Maybe enqueue conditional styles
         */
        private function maybe_enqueue_conditional_styles() {
            // Print styles (only on print)
            wp_enqueue_style(
                'aragrow-print',
                ARAGROW_THEME_URI . '/assets/css/print.css',
                [],
                $this->get_file_version(ARAGROW_THEME_DIR . '/assets/css/print.css'),
                'print'
            );
            
            // Dark mode styles (if supported)
            if ($this->supports_dark_mode()) {
                wp_enqueue_style(
                    'aragrow-dark-mode',
                    ARAGROW_THEME_URI . '/assets/css/dark-mode.css',
                    ['aragrow-style'],
                    $this->get_file_version(ARAGROW_THEME_DIR . '/assets/css/dark-mode.css'),
                    '(prefers-color-scheme: dark)'
                );
            }
            
            // RTL styles
            if (is_rtl()) {
                wp_enqueue_style(
                    'aragrow-rtl',
                    ARAGROW_THEME_URI . '/assets/css/rtl.css',
                    ['aragrow-style'],
                    $this->get_file_version(ARAGROW_THEME_DIR . '/assets/css/rtl.css')
                );
            }
        }
        
        /**
         * Get critical CSS
         */
        private function get_critical_css() {
            // Return minimal critical CSS for above-the-fold content
            return '
                *,*::before,*::after{box-sizing:border-box}
                html{font-size:16px;line-height:1.6}
                body{margin:0;font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,sans-serif;color:#333;background:#fff}
                .wp-site-blocks{max-width:1200px;margin:0 auto;padding:0 1rem}
                img{max-width:100%;height:auto}
                .screen-reader-text{clip:rect(1px,1px,1px,1px);position:absolute!important;height:1px;width:1px;overflow:hidden}
            ';
        }
        
        /**
         * Check if main script is needed
         */
        private function needs_main_script() {
            return (
                has_nav_menu('primary') ||
                is_singular() ||
                is_search() ||
                is_customize_preview()
            );
        }
        
        /**
         * Check if dark mode is supported
         */
        private function supports_dark_mode() {
            return get_theme_mod('aragrow_dark_mode_support', false);
        }
        
        /**
         * Get file version for cache busting
         */
        private function get_file_version($file_path) {
            if (file_exists($file_path)) {
                return filemtime($file_path);
            }
            return ARAGROW_THEME_VERSION;
        }
        
        /**
         * Preload critical resources
         */
        public static function preload_resources() {
            // Preload critical fonts
            $fonts = [
                ARAGROW_THEME_URI . '/assets/fonts/system-font.woff2',
            ];
            
            foreach ($fonts as $font) {
                if (file_exists(str_replace(ARAGROW_THEME_URI, ARAGROW_THEME_DIR, $font))) {
                    echo '<link rel="preload" href="' . esc_url($font) . '" as="font" type="font/woff2" crossorigin>';
                }
            }
        }
        
        /**
         * Get asset URL with version
         */
        public static function get_asset_url($path, $type = 'css') {
            $file_path = ARAGROW_THEME_DIR . '/assets/' . $type . '/' . $path;
            $file_url = ARAGROW_THEME_URI . '/assets/' . $type . '/' . $path;
            
            if (file_exists($file_path)) {
                return add_query_arg('v', filemtime($file_path), $file_url);
            }
            
            return $file_url;
        }
    }
}