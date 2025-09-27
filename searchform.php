<?php
/**
 * Custom chat-style search form for Aragrow theme.
 * This file will be used by get_search_form().
 */

$placeholder = __( 'Ask something or search the site…', 'aragrow-speedy-gonzalez' );
?>
<form role="search" method="post" id="searchform" class="aragrow-chat-search-form <?php if (is_front_page()): echo('front-page'); endif;?>">
    <!-- Non-JS fallback: normal search input -->
    <noscript>
        <label for="s" class="screen-reader-text"><?php esc_html_e( 'Search for:', 'aragrow-speedy-gonzalez' ); ?></label>
        <input type="search" id="s" name="s" value="<?php echo get_search_query(); ?>" placeholder="<?php echo esc_attr( $placeholder ); ?>">
        <button type="submit"><?php esc_html_e( 'Search', 'aragrow-speedy-gonzalez' ); ?></button>
    </noscript>

    <!-- JS-enhanced chat UI -->
    <div class="aragrow-chat-widget" aria-live="polite" aria-atomic="false">
        <div class="aragrow-chat-header">
            <div class="aragrow-ai-badge">AI</div>
            <div class="aragrow-headline"><?php esc_html_e( 'Ask the site', 'aragrow-speedy-gonzalez' ); ?></div>
        </div>
        
        <?php if (!is_front_page()): ?>
        <div class="aragrow-chat-messages" id="aragrowChatMessages" tabindex="-1" aria-relevant="additions"></div>
        <?php endif; ?>

        <div class="aragrow-chat-controls">
            <label class="screen-reader-text" for="aragrow-chat-input"><?php esc_html_e( 'Enter search', 'aragrow-speedy-gonzalez' ); ?></label>
            <input id="aragrow-chat-input" name="s" type="text" autocomplete="off" placeholder="<?php echo esc_attr( $placeholder ); ?>" aria-label="<?php esc_attr_e( 'Search or ask a question', 'aragrow-speedy-gonzalez' ); ?>">
            <button class="aragrow-chat-submit" type="submit"><?php esc_html_e( 'Send', 'aragrow-speedy-gonzalez' ); ?></button>
        </div>

        <!-- security token for AJAX -->
        <input type="hidden" name="aragrow_chat_nonce" value="<?php echo esc_attr( wp_create_nonce( 'aragrow_search' ) ); ?>">
    </div>
</form>