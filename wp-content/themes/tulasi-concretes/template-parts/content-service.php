<?php
/**
 * Service Card Template Part
 *
 * @package Tulasi_Concretes
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

$icon = get_post_meta(get_the_ID(), '_service_icon', true);
$short_desc = get_post_meta(get_the_ID(), '_service_short_desc', true);
?>

<div class="service-card">
    <div class="service-card__icon">
        <?php echo esc_html($icon ?: '🏗️'); ?>
    </div>
    <h3 class="service-card__title">
        <?php the_title(); ?>
    </h3>
    <p class="service-card__description">
        <?php echo esc_html($short_desc ?: wp_trim_words(get_the_excerpt(), 20, '...')); ?>
    </p>
    <a href="<?php the_permalink(); ?>" class="service-card__link">
        <?php esc_html_e('Learn More', 'tulasi-concretes'); ?>
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <line x1="5" y1="12" x2="19" y2="12" />
            <polyline points="12 5 19 12 12 19" />
        </svg>
    </a>
</div>