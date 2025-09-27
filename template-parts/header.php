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

<header id="masthead" class="site-header" role="banner">

    <div class="header-top-row" style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 1rem;">

        <div class="branding-and-title" style="display: flex; gap: 1rem; flex-shrink: 1;">

            <?php

            // Get logo widths for different devices
            if ( $logo_id ) {
                // Output responsive image — size attribute optional; you can adjust markup/classes
                $logo_src = wp_get_attachment_image_src( $logo_id, 'full' );
                // Output CSS variables for logo widths
                if ( $logo_src ) {
                    echo '<a class="custom-logo-link" href="' . esc_url( home_url('/') ) . '" rel="home" style="' . esc_attr( $style_attr ) . '">';
                    echo '<img class="custom-logo" src="' . esc_url( $logo_src[0] ) . '" alt="' . esc_attr( get_bloginfo( 'name' ) ) . '">';
                    echo '</a>';
                }
            } else {
                // Fallback: site title
                echo '<a class="site-title" href="' . esc_url( home_url('/') ) . '">' . esc_html( get_bloginfo( 'name' ) ) . '</a>';
            }
            ?>
            <div class="site-title-wrapper">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home" class="site-title-link" style="text-decoration: none;">
                    <h1 class="site-title" style="margin: 0;"><?php bloginfo( 'name' ); ?></h1>
                </a>
                <?php bloginfo( 'description' ); ?>
            </div>

        </div>

        <nav id="site-navigation" class="main-navigation" role="navigation" aria-label="<?php esc_attr_e( 'Primary Menu', 'aragrow-speedy-gonzalez' ); ?>" style="flex-grow: 1; min-width: 200px; margin-left: 10rem;">
            <?php
            wp_nav_menu( [
                'menu_name'      => __('Main Menu', 'aragrow-speedy-gonzalez'),
                'fallback_cb'    => '__return_false',
                'depth'          => 2,
                'menu_class'     => 'primary-menu',
            ] );
            ?>
        </nav>

        <div class="header-search" style="flex-shrink: 0;">
            <?php get_search_form(); ?>
        </div>

    </div>

</header>

<main id="content" class="site-content" tabindex="-1">