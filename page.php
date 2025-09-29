<?php
// Minimal fallback for classic template hierarchy. FSE templates will be used when available.
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
if ( have_posts() ) :
  while ( have_posts() ) : the_post();
    if (!is_front_page()) :
      the_title( '<h1>', '</h1>' );
    endif;
    the_content();
  endwhile;
endif;
get_footer();
?>