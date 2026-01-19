<?php
/**
 * Project Card Template Part
 *
 * @package Tulasi_Concretes
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

$categories = get_the_terms(get_the_ID(), 'project_category');
$category_name = (!empty($categories) && !is_wp_error($categories)) ? $categories[0]->name : '';
$category_slug = (!empty($categories) && !is_wp_error($categories)) ? $categories[0]->slug : '';
$location = get_post_meta(get_the_ID(), '_project_location', true);
$video = get_post_meta(get_the_ID(), '_project_video', true);
?>

<div class="gallery-item project-card" data-category="<?php echo esc_attr($category_slug); ?>">
    <?php if (has_post_thumbnail()): ?>
        <?php the_post_thumbnail('tulasi-project', array('class' => 'project-card__image')); ?>
    <?php else: ?>
        <div class="project-card__image"
            style="background: linear-gradient(135deg, var(--color-secondary) 0%, var(--color-dark) 100%); width: 100%; height: 100%;">
        </div>
    <?php endif; ?>

    <div class="project-card__overlay">
        <?php if ($category_name): ?>
            <span class="project-card__category">
                <?php echo esc_html($category_name); ?>
            </span>
        <?php endif; ?>
        <h3 class="project-card__title">
            <?php the_title(); ?>
        </h3>
        <p class="project-card__description">
            <?php echo esc_html($location ?: wp_trim_words(get_the_excerpt(), 10, '...')); ?>
        </p>
        <?php if ($video): ?>
            <span style="color: var(--color-primary); font-size: 12px;">📹
                <?php esc_html_e('Video Available', 'tulasi-concretes'); ?>
            </span>
        <?php endif; ?>
    </div>

    <a href="<?php the_permalink(); ?>" class="project-card__link" aria-label="<?php the_title_attribute(); ?>"
        style="position: absolute; inset: 0; z-index: 5;"></a>
</div>