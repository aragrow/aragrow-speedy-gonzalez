<?php
if ( ! class_exists( 'Aragrow_Header' ) ) {

  class Aragrow_Header {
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
        add_action( 'wp_enqueue_scripts', [ __CLASS__, 'enqueue_assets' ] );
    }

    public static function enqueue_assets() {
      $ver = defined( 'ARAGROW_THEME_VERSION' ) ? ARAGROW_THEME_VERSION : wp_get_theme()->get( 'Version' );
      $dir_uri = get_stylesheet_directory_uri(); // supports child themes

      // css
      wp_enqueue_style(
        'aragrow-header',
        $dir_uri . '/assets/css/header.css',
        [],
        $ver
      );

      // js - DOM ready not strictly required; this doesn't depend on WP globals
      wp_enqueue_script(
        'aragrow-header',
        $dir_uri . '/assets/js/header.js',
        [], // no WP-specific deps needed
        $ver,
        true
      );
    }
  }
  // Initialize
}