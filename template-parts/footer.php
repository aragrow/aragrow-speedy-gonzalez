<?php
/**
 * The Footer template part
 *
 * Displays the site’s footer.
 *
 * @package Aragrow_Speedy_Gonzalez
 */
?>

</main><!-- #content -->

<footer id="colophon" class="site-footer" role="contentinfo">
    <div class="footer-widgets">
        <?php if ( is_active_sidebar( 'footer-widgets' ) ) : ?>
            <?php dynamic_sidebar( 'footer-widgets' ); ?>
        <?php endif; ?>
    </div>

    <div class="site-info">
        <?php echo('------------------ggggggtgtgkkkkgk'); ?>
        <p>
            <?php
            echo wp_kses_post(
                get_theme_mod(
                    'aragrow_footer_text',
                    sprintf( __( '© %s. All rights reserved.', 'aragrow-speedy-gonzalez' ), date( 'Y' ) )
                )
            );
            ?>
        </p>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>