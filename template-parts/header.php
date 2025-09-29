<?php
/**
 * The Header template part
 *
 * Displays the <head> section and everything up until <main>.
 *
 * @package Aragrow_Speedy_Gonzalez
 */
?>
<?php
/**
 * Header template
 *
 * @package Aragrow_Speedy_Gonzalez
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Prefer custom setting, fallback to core custom_logo
$use_core = get_theme_mod( 'aragrow_use_core_custom_logo', true );
$logo_id = $use_core ? get_theme_mod( 'custom_logo' ) : get_theme_mod( 'aragrow_custom_logo', 0 );
$logo_height_desktop = absint( get_theme_mod( 'aragrow_logo_height_desktop', 115 ) );
$logo_height_tablet  = absint( get_theme_mod( 'aragrow_logo_height_tablet', 100 ) );
$logo_height_mobile  = absint( get_theme_mod( 'aragrow_logo_height_mobile', 80 ) );

$style_attr = sprintf(
    '--logo-height-desktop:%dpx;--logo-height-tablet:%dpx;--logo-height-mobile:%dpx;',
    $logo_height_desktop,
    $logo_height_tablet,
    $logo_height_mobile
);

?>
<!DOCTYPE html>
<html <?php language_attributes(); ?> class="no-js">
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header id="masthead" class="site-header" role="banner" aria-label="<?php esc_attr_e( 'Site header', 'aragrow-speedy-gonzalez' ); ?>">
  <div class="header-inner">

    <div class="brand">
  
      <div class="logo">
        <?php $logo_src = wp_get_attachment_image_src( $logo_id, 'full' ); ?>
        <?php if ( $logo_src ) : ?>
          <a class="custom-logo-link" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
            <img class="custom-logo" src="<?php echo esc_url( $logo_src[0] ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
          </a>
        <?php else : ?>
          <a class="site-title-link" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
            <h1 class="site-title" style="margin:0;"><?php bloginfo( 'name' ); ?></h1>
          </a>
        <?php endif; ?>
        <div class="site-title-wrapper">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home" class="site-title-link1" style="text-decoration: none;">
                <h1 class="site-title" style="margin: 0;"><?php bloginfo( 'name' ); ?></h1>
            </a>
            <?php bloginfo( 'description' ); ?>
        </div>
      </div>

     <button
        class="mobile-toggle"
        id="mobile-toggle"
        aria-controls="primary-menu-panel"
        aria-expanded="false"
        aria-label="<?php esc_attr_e( 'Toggle navigation', 'aragrow-speedy-gonzalez' ); ?>"
      >
        <span class="hamburger" aria-hidden="true"><span></span><span></span><span></span></span>
      </button>

    </div><!-- .brand -->

    <!-- Mobile curtain panel (menu + search). Hidden by default via aria-hidden="true" -->
    <div id="primary-menu-panel" class="mobile-panel" aria-hidden="false" aria-labelledby="mobile-toggle">

      <nav id="site-navigation" class="main-navigation" role="navigation" aria-label="<?php esc_attr_e( 'Primary Menu', 'aragrow-speedy-gonzalez' ); ?>">
        <?php
        wp_nav_menu( [
          'theme_location' => 'primary',
          'container'      => '',
          'menu_class'     => 'primary-menu',
          //'fallback_cb'    => '__return_false',
          'depth'          => 2,
        ] );
        ?>
      </nav>
      <div class="mobile-search">
        <?php get_search_form(); ?>
      </div>
    </div><!-- .mobile-panel -->

    <!-- Desktop / tablet navigation (visible from tablet up) -->
    <div class="desktop-controls">
      <nav class="desktop-nav">
        <?php
        wp_nav_menu( [
          'theme_location' => 'primary',
          'container'      => '',
          'menu_class'     => 'primary-menu',
          //'fallback_cb'    => '__return_false',
          'depth'          => 2,
        ] );
        ?>
      </nav>
      <div class="desktop-search">
        <?php get_search_form(); ?>
      </div>
     
    </div><!-- .desktop-controls -->

  </div><!-- .header-inner -->
</header>

<main id="content" class="site-content" tabindex="-1">