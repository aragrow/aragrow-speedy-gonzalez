<?php
/**
 * Header shim — keeps WP happy and delegates markup to template-parts/header.php
 *
 * @package Aragrow_Speedy_Gonzalez
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// If a specific header template exists (header-{name}.php) WP will prefer it
// when you call get_header( 'name' ). Otherwise this file is used.
get_template_part( 'template-parts/header' );