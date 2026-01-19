<?php
/**
 * Testimonial Card Template Part
 *
 * @package Tulasi_Concretes
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

$client_name = get_post_meta(get_the_ID(), '_testimonial_client', true);
$company = get_post_meta(get_the_ID(), '_testimonial_company', true);
$rating = get_post_meta(get_the_ID(), '_testimonial_rating', true);
$rating = $rating ? intval($rating) : 5;
?>

<div class="testimonial-card">
    <span class="testimonial-card__quote-icon">"</span>
    <div class="testimonial-card__rating">
        <?php echo str_repeat('★', $rating) . str_repeat('☆', 5 - $rating); ?>
    </div>
    <div class="testimonial-card__content">
        <?php the_content(); ?>
    </div>
    <div class="testimonial-card__footer">
        <div class="testimonial-card__author">
            <?php if (has_post_thumbnail()): ?>
                <?php the_post_thumbnail('thumbnail', array('class' => 'testimonial-card__avatar')); ?>
            <?php else: ?>
                <div class="testimonial-card__avatar testimonial-card__avatar--placeholder">
                    <?php echo esc_html(mb_substr($client_name ?: get_the_title(), 0, 1)); ?>
                </div>
            <?php endif; ?>
            <div class="testimonial-card__author-info">
                <h5 class="testimonial-card__name">
                    <?php echo esc_html($client_name ?: get_the_title()); ?>
                </h5>
                <?php if ($company): ?>
                    <p class="testimonial-card__role">
                        <?php echo esc_html($company); ?>
                    </p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>