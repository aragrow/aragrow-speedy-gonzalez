<?php
/**
 * Hero Block Template
 *
 * This template renders the hero block on the front end.
 *
 * @package Aragrow_Speedy_Gonzalez
 * @since 1.0.0
 */

// Exit if accessed directly.
if (!defined('ABSPATH')) {
    exit;
}

// Get block attributes
$title = $attributes['title'] ?? '';
$subtitle = $attributes['subtitle'] ?? '';
$button_text = $attributes['buttonText'] ?? '';
$button_url = $attributes['buttonUrl'] ?? '';
$alignment = $attributes['alignment'] ?? 'center';
$bg_image = $attributes['backgroundImage'] ?? null;

// Prepare background style
$bg_style = '';
if ($bg_image && isset($bg_image['url'])) {
    $bg_style = 'background-image: url(' . esc_url($bg_image['url']) . ');';
}
?>

<div class="aragrow-hero aragrow-hero--<?php echo esc_attr($alignment); ?>" style="<?php echo esc_attr($bg_style); ?>">
    <div class="aragrow-hero__content">
        <?php if ($title): ?>
            <h1 class="aragrow-hero__title"><?php echo esc_html($title); ?></h1>
        <?php endif; ?>

        <?php if ($subtitle): ?>
            <p class="aragrow-hero__subtitle"><?php echo esc_html($subtitle); ?></p>
        <?php endif; ?>

        <?php if ($button_text && $button_url): ?>
            <a href="<?php echo esc_url($button_url); ?>" class="aragrow-hero__button wp-block-button__link">
                <?php echo esc_html($button_text); ?>
            </a>
        <?php endif; ?>
    </div>
</div>