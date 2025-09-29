<?php
/**
 * Customizer Class
 *
 * Handles WordPress Customizer settings and controls for theme options.
 *
 * @package Aragrow_Speedy_Gonzalez
 * @since 1.0.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

if ( ! class_exists( 'Aragrow_Customizer' ) ) {

    class Aragrow_Customizer {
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
            add_action('customize_register', [$this, 'register_customizer_settings']);
            add_action('customize_preview_init', [$this, 'customize_preview_js']);
            add_action('wp_head', [$this, 'output_custom_css']);
        }
        
        /**
         * Register customizer settings
         */
        public function register_customizer_settings($wp_customize) {
            
            // If theme does not already support custom logo, add minimal support.
            // Prefer enabling custom-logo via theme setup, but ensure it's present.
            if ( ! current_theme_supports( 'custom-logo' ) ) {
                add_theme_support( 'custom-logo', array(
                    'height'      => 80,
                    'height'       => 320,
                    'flex-height' => true,
                    'flex-height'  => true,
                ) );
            }

            // Add theme options panel
            $wp_customize->add_panel('aragrow_theme_options', [
                'title'       => __('Aragrow Theme Options', 'aragrow-speedy-gonzalez'),
                'description' => __('Customize your theme settings for optimal performance.', 'aragrow-speedy-gonzalez'),
                'priority'    => 30,
            ]);

                    // Performance Section
            $this->add_site_section($wp_customize);

            // Performance Section
            $this->add_performance_section($wp_customize);
            
            // Colors Section
            $this->add_colors_section($wp_customize);
            
            // Typography Section
            $this->add_typography_section($wp_customize);
            
            // Layout Section
            $this->add_layout_section($wp_customize);
            
            // Header Section
            $this->add_header_section($wp_customize);
            
            // Footer Section
            $this->add_footer_section($wp_customize);
        }
        
        /**
         * Add performance section
         */
        private function add_site_section($wp_customize) {
            $wp_customize->add_section('aragrow_site', [
                'title'    => __('Site', 'aragrow-speedy-gonzalez'),
                'panel'    => 'aragrow_theme_options',
                'priority' => 5,
            ]);

            // Custom logo (store as attachment ID)
            $wp_customize->add_setting('aragrow_custom_logo', [
                'default'           => get_theme_mod('aragrow_custom_logo', 0),
                'sanitize_callback' => 'absint',
                'transport'         => 'postMessage', // allow live preview; selective refresh will use server-rendered HTML
            ]);

            $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'aragrow_custom_logo', [
                'label'       => __('Site Logo', 'aragrow-speedy-gonzalez'),
                'description' => __('Upload a logo to use for your site. This control stores the attachment ID.', 'aragrow-speedy-gonzalez'),
                'section'     => 'aragrow_site',
                'settings'    => 'aragrow_custom_logo',
            ]));
            // Selective refresh: render server-side HTML into .site-logo selector
            if ( isset( $wp_customize->selective_refresh ) ) {
                $wp_customize->selective_refresh->add_partial( 'aragrow_custom_logo', [
                    'selector'            => '.site-logo', // CSS selector in your theme where the logo HTML appears
                    'render_callback'     => [$this, 'aragrow_render_custom_logo_partial'],
                    'fallback_refresh'    => true,
                ] );
            }

            // Logo sizes: Desktop, Tablet, Mobile
            $wp_customize->add_setting('aragrow_logo_height_desktop', [
                'default'           => 115,
                'sanitize_callback' => 'absint',
                'transport'         => 'postMessage',
            ]);

            $wp_customize->add_control('aragrow_logo_height_desktop', [
                'label'       => __('Logo Height - Desktop (px)', 'aragrow-speedy-gonzalez'),
                'section'     => 'aragrow_site',
                'type'        => 'number',
                'input_attrs' => [
                    'min'  => 50,
                    'max'  => 1000,
                    'step' => 5,
                ],
            ]);

            $wp_customize->add_setting('aragrow_logo_height_tablet', [
                'default'           => 100,
                'sanitize_callback' => 'absint',
                'transport'         => 'postMessage',
            ]);

            $wp_customize->add_control('aragrow_logo_height_tablet', [
                'label'       => __('Logo Height - Tablet / iPad (px)', 'aragrow-speedy-gonzalez'),
                'section'     => 'aragrow_site',
                'type'        => 'number',
                'input_attrs' => [
                    'min'  => 40,
                    'max'  => 800,
                    'step' => 5,
                ],
            ]);

            $wp_customize->add_setting('aragrow_logo_height_mobile', [
                'default'           => 80,
                'sanitize_callback' => 'absint',
                'transport'         => 'postMessage',
            ]);

            $wp_customize->add_control('aragrow_logo_height_mobile', [
                'label'       => __('Logo Height - Mobile (px)', 'aragrow-speedy-gonzalez'),
                'section'     => 'aragrow_site',
                'type'        => 'number',
                'input_attrs' => [
                    'min'  => 30,
                    'max'  => 600,
                    'step' => 5,
                ],
            ]);

            // Optionally use the core custom_logo if the user prefers it (keeps compatibility)
            $wp_customize->add_setting('aragrow_use_core_custom_logo', [
                'default'           => true,
                'sanitize_callback' => 'wp_validate_boolean',
            ]);

            $wp_customize->add_control('aragrow_use_core_custom_logo', [
                'label'   => __('Use core Custom Logo (if enabled)', 'aragrow-speedy-gonzalez'),
                'section' => 'aragrow_site',
                'type'    => 'checkbox',
            ]);
        }

        /**
         * Add performance section
         */
        private function add_performance_section($wp_customize) {
            $wp_customize->add_section('aragrow_performance', [
                'title'    => __('Performance', 'aragrow-speedy-gonzalez'),
                'panel'    => 'aragrow_theme_options',
                'priority' => 10,
            ]);
            
            // Enable dark mode
            $wp_customize->add_setting('aragrow_dark_mode_support', [
                'default'           => false,
                'sanitize_callback' => 'wp_validate_boolean',
            ]);
            
            $wp_customize->add_control('aragrow_dark_mode_support', [
                'label'   => __('Enable Dark Mode Support', 'aragrow-speedy-gonzalez'),
                'section' => 'aragrow_performance',
                'type'    => 'checkbox',
            ]);
            
            // Preload critical resources
            $wp_customize->add_setting('aragrow_preload_resources', [
                'default'           => true,
                'sanitize_callback' => 'wp_validate_boolean',
            ]);
            
            $wp_customize->add_control('aragrow_preload_resources', [
                'label'   => __('Preload Critical Resources', 'aragrow-speedy-gonzalez'),
                'section' => 'aragrow_performance',
                'type'    => 'checkbox',
            ]);
            
            // Lazy load images
            $wp_customize->add_setting('aragrow_lazy_load', [
                'default'           => true,
                'sanitize_callback' => 'wp_validate_boolean',
            ]);
            
            $wp_customize->add_control('aragrow_lazy_load', [
                'label'   => __('Enable Lazy Loading', 'aragrow-speedy-gonzalez'),
                'section' => 'aragrow_performance',
                'type'    => 'checkbox',
            ]);
        }
        
        /**
         * Add colors section
         */
        private function add_colors_section($wp_customize) {
            $wp_customize->add_section('aragrow_colors', [
                'title'    => __('Colors', 'aragrow-speedy-gonzalez'),
                'panel'    => 'aragrow_theme_options',
                'priority' => 20,
            ]);
            
            // Primary color
            $wp_customize->add_setting('aragrow_primary_color', [
                'default'           => '#0073aa',
                'sanitize_callback' => 'sanitize_hex_color',
            ]);
            
            $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'aragrow_primary_color', [
                'label'   => __('Primary Color', 'aragrow-speedy-gonzalez'),
                'section' => 'aragrow_colors',
            ]));
            
            // Secondary color
            $wp_customize->add_setting('aragrow_secondary_color', [
                'default'           => '#005177',
                'sanitize_callback' => 'sanitize_hex_color',
            ]);
            
            $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'aragrow_secondary_color', [
                'label'   => __('Secondary Color', 'aragrow-speedy-gonzalez'),
                'section' => 'aragrow_colors',
            ]));
            
            // Text color
            $wp_customize->add_setting('aragrow_text_color', [
                'default'           => '#333333',
                'sanitize_callback' => 'sanitize_hex_color',
            ]);
            
            $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'aragrow_text_color', [
                'label'   => __('Text Color', 'aragrow-speedy-gonzalez'),
                'section' => 'aragrow_colors',
            ]));
            
            // Background color
            $wp_customize->add_setting('aragrow_background_color', [
                'default'           => '#ffffff',
                'sanitize_callback' => 'sanitize_hex_color',
            ]);
            
            $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'aragrow_background_color', [
                'label'   => __('Background Color', 'aragrow-speedy-gonzalez'),
                'section' => 'aragrow_colors',
            ]));
        }
        
        /**
         * Add typography section
         */
        private function add_typography_section($wp_customize) {
            $wp_customize->add_section('aragrow_typography', [
                'title'    => __('Typography', 'aragrow-speedy-gonzalez'),
                'panel'    => 'aragrow_theme_options',
                'priority' => 30,
            ]);
            
            // Font family
            $wp_customize->add_setting('aragrow_font_family', [
                'default'           => 'system',
                'sanitize_callback' => 'sanitize_text_field',
            ]);
            
            $wp_customize->add_control('aragrow_font_family', [
                'label'   => __('Font Family', 'aragrow-speedy-gonzalez'),
                'section' => 'aragrow_typography',
                'type'    => 'select',
                'choices' => [
                    'system'    => __('System Font Stack', 'aragrow-speedy-gonzalez'),
                    'georgia'   => __('Georgia, serif', 'aragrow-speedy-gonzalez'),
                    'helvetica' => __('Helvetica, sans-serif', 'aragrow-speedy-gonzalez'),
                    'arial'     => __('Arial, sans-serif', 'aragrow-speedy-gonzalez'),
                ],
            ]);
            
            // Base font size
            $wp_customize->add_setting('aragrow_font_size', [
                'default'           => '16',
                'sanitize_callback' => 'absint',
            ]);
            
            $wp_customize->add_control('aragrow_font_size', [
                'label'       => __('Base Font Size (px)', 'aragrow-speedy-gonzalez'),
                'section'     => 'aragrow_typography',
                'type'        => 'number',
                'input_attrs' => [
                    'min'  => 12,
                    'max'  => 24,
                    'step' => 1,
                ],
            ]);
            
            // Line height
            $wp_customize->add_setting('aragrow_line_height', [
                'default'           => '1.6',
                'sanitize_callback' => [$this, 'sanitize_float'],
            ]);
            
            $wp_customize->add_control('aragrow_line_height', [
                'label'       => __('Line Height', 'aragrow-speedy-gonzalez'),
                'section'     => 'aragrow_typography',
                'type'        => 'number',
                'input_attrs' => [
                    'min'  => 1.0,
                    'max'  => 2.0,
                    'step' => 0.1,
                ],
            ]);
        }

        /**
         * Add layout section
         */
        private function add_layout_section($wp_customize) {
            $wp_customize->add_section('aragrow_layout', [
                'title'    => __('Layout', 'aragrow-speedy-gonzalez'),
                'panel'    => 'aragrow_theme_options',
                'priority' => 40,
            ]);
            
            // Container height
            $wp_customize->add_setting('aragrow_container_height', [
                'default'           => '1200',
                'sanitize_callback' => 'absint',
            ]);
            
            $wp_customize->add_control('aragrow_container_height', [
                'label'       => __('Container Max Height (px)', 'aragrow-speedy-gonzalez'),
                'section'     => 'aragrow_layout',
                'type'        => 'number',
                'input_attrs' => [
                    'min'  => 800,
                    'max'  => 1600,
                    'step' => 50,
                ],
            ]);
            
            // Sidebar position
            $wp_customize->add_setting('aragrow_sidebar_position', [
                'default'           => 'right',
                'sanitize_callback' => 'sanitize_text_field',
            ]);
            
            $wp_customize->add_control('aragrow_sidebar_position', [
                'label'   => __('Sidebar Position', 'aragrow-speedy-gonzalez'),
                'section' => 'aragrow_layout',
                'type'    => 'select',
                'choices' => [
                    'left'  => __('Left', 'aragrow-speedy-gonzalez'),
                    'right' => __('Right', 'aragrow-speedy-gonzalez'),
                    'none'  => __('No Sidebar', 'aragrow-speedy-gonzalez'),
                ],
            ]);
        }
        
        /**
         * Add header section
         */
        private function add_header_section($wp_customize) {
            $wp_customize->add_section('aragrow_header', [
                'title'    => __('Header', 'aragrow-speedy-gonzalez'),
                'panel'    => 'aragrow_theme_options',
                'priority' => 50,
            ]);
            
            // Header layout
            $wp_customize->add_setting('aragrow_header_layout', [
                'default'           => 'default',
                'sanitize_callback' => 'sanitize_text_field',
            ]);
            
            $wp_customize->add_control('aragrow_header_layout', [
                'label'   => __('Header Layout', 'aragrow-speedy-gonzalez'),
                'section' => 'aragrow_header',
                'type'    => 'select',
                'choices' => [
                    'default' => __('Default', 'aragrow-speedy-gonzalez'),
                    'minimal' => __('Minimal', 'aragrow-speedy-gonzalez'),
                    'centered' => __('Centered', 'aragrow-speedy-gonzalez'),
                ],
            ]);
            
            // Sticky header
            $wp_customize->add_setting('aragrow_sticky_header', [
                'default'           => false,
                'sanitize_callback' => 'wp_validate_boolean',
            ]);
            
            $wp_customize->add_control('aragrow_sticky_header', [
                'label'   => __('Sticky Header', 'aragrow-speedy-gonzalez'),
                'section' => 'aragrow_header',
                'type'    => 'checkbox',
            ]);
        }
        
        /**
         * Add footer section
         */
        private function add_footer_section($wp_customize) {
            $wp_customize->add_section('aragrow_footer', [
                'title'    => __('Footer', 'aragrow-speedy-gonzalez'),
                'panel'    => 'aragrow_theme_options',
                'priority' => 60,
            ]);
            
            // Footer text
            $wp_customize->add_setting('aragrow_footer_text', [
                'default'           => sprintf(__('© %s. All rights reserved.', 'aragrow-speedy-gonzalez'), date('Y')),
                'sanitize_callback' => 'wp_kses_post',
            ]);
            
            $wp_customize->add_control('aragrow_footer_text', [
                'label'   => __('Footer Text', 'aragrow-speedy-gonzalez'),
                'section' => 'aragrow_footer',
                'type'    => 'textarea',
            ]);
            
            // Show social links
            $wp_customize->add_setting('aragrow_show_social_links', [
                'default'           => true,
                'sanitize_callback' => 'wp_validate_boolean',
            ]);
            
            $wp_customize->add_control('aragrow_show_social_links', [
                'label'   => __('Show Social Links', 'aragrow-speedy-gonzalez'),
                'section' => 'aragrow_footer',
                'type'    => 'checkbox',
            ]);
        }
        
        /**
         * Enqueue customizer preview JavaScript
         */
        public function customize_preview_js() {
            wp_enqueue_script(
                'aragrow-customizer-preview',
                ARAGROW_THEME_URI . '/assets/js/customizer-preview.js',
                ['customize-preview'],
                ARAGROW_THEME_VERSION,
                true
            );
        }
        
        public function aragrow_render_custom_logo_partial() {
            $logo_id = (int) get_theme_mod( 'aragrow_custom_logo', 0 );

            if ( $logo_id ) {
                // Output the image markup (server-side). You can wrap in a link if you want.
                echo '<a class="site-logo" href="' . esc_url( home_url( '/' ) ) . '" rel="home">';
                echo wp_get_attachment_image( $logo_id, 'full', false, [ 'class' => 'site-logo-img' ] );
                echo '</a>';
            } else {
                // Fallback: site title
                printf(
                    '<a class="site-logo site-title" href="%1$s" rel="home">%2$s</a>',
                    esc_url( home_url( '/' ) ),
                    esc_html( get_bloginfo( 'name' ) )
                );
            }
        }

        /**
         * Output custom CSS based on customizer settings
         */
        public function output_custom_css() {
            $css = '';
            
            // Colors
            $primary_color = get_theme_mod('aragrow_primary_color', '#0073aa');
            $secondary_color = get_theme_mod('aragrow_secondary_color', '#005177');
            $text_color = get_theme_mod('aragrow_text_color', '#333333');
            $background_color = get_theme_mod('aragrow_background_color', '#ffffff');
            
            // Typography
            $font_family = get_theme_mod('aragrow_font_family', 'system');
            $font_size = get_theme_mod('aragrow_font_size', 16);
            $line_height = get_theme_mod('aragrow_line_height', 1.6);
            
            // Layout
            $container_height = get_theme_mod('aragrow_container_height', 1200);
            
            // Generate CSS
            $css .= ':root {';
            $css .= '--aragrow-primary-color: ' . esc_attr($primary_color) . ';';
            $css .= '--aragrow-secondary-color: ' . esc_attr($secondary_color) . ';';
            $css .= '--aragrow-text-color: ' . esc_attr($text_color) . ';';
            $css .= '--aragrow-background-color: ' . esc_attr($background_color) . ';';
            $css .= '--aragrow-font-size: ' . esc_attr($font_size) . 'px;';
            $css .= '--aragrow-line-height: ' . esc_attr($line_height) . ';';
            $css .= '--aragrow-container-height: ' . esc_attr($container_height) . 'px;';
            $css .= '}';
            
            // Font family
            if ($font_family !== 'system') {
                $font_stack = $this->get_font_stack($font_family);
                $css .= 'body { font-family: ' . $font_stack . '; }';
            }
            
            // Container height
            $css .= '.wp-site-blocks { max-height: ' . esc_attr($container_height) . 'px; }';
            
            // Output CSS
            if (!empty($css)) {
                echo '<style id="aragrow-customizer-css">' . $css . '</style>';
            }
        }
        
        /**
         * Get font stack for font family
         */
        private function get_font_stack($font_family) {
            $font_stacks = [
                'georgia'   => 'Georgia, "Times New Roman", Times, serif',
                'helvetica' => '"Helvetica Neue", Helvetica, Arial, sans-serif',
                'arial'     => 'Arial, "Helvetica Neue", Helvetica, sans-serif',
            ];
            
            return $font_stacks[$font_family] ?? '-apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif';
        }
        
        /**
         * Sanitize float values
         */
        public function sanitize_float($value) {
            return floatval($value);
        }
        
        /**
         * Get customizer setting with default
         */
        public static function get_setting($setting, $default = '') {
            return get_theme_mod('aragrow_' . $setting, $default);
        }
    }
}