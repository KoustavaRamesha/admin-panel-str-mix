<?php
/**
 * Single Service Template
 *
 * @package Tulasi_Concretes
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

get_header();

while (have_posts()):
    the_post();

    $icon = get_post_meta(get_the_ID(), '_service_icon', true);
    $short_desc = get_post_meta(get_the_ID(), '_service_short_desc', true);
    ?>

    <!-- Page Header -->
    <section class="page-header"
        style="background: linear-gradient(135deg, var(--color-dark) 0%, var(--color-secondary-dark) 100%); padding: 150px 0 80px; margin-top: 0;">
        <div class="container">
            <div class="page-header__content text-center" style="color: var(--color-white);">
                <span class="section__subtitle">
                    <?php esc_html_e('Our Services', 'tulasi-concretes'); ?>
                </span>
                <h1 class="page-header__title" style="color: var(--color-white);">
                    <?php the_title(); ?>
                </h1>
                <?php if ($short_desc): ?>
                    <p style="color: rgba(255,255,255,0.8); max-width: 600px; margin: 0 auto;">
                        <?php echo esc_html($short_desc); ?>
                    </p>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Service Content -->
    <section class="section">
        <div class="container">
            <div class="about-story">
                <div class="about-story__content">
                    <?php if ($icon): ?>
                        <div class="service-card__icon" style="margin-bottom: var(--space-lg);">
                            <?php echo esc_html($icon); ?>
                        </div>
                    <?php endif; ?>

                    <div class="service-content">
                        <?php the_content(); ?>
                    </div>

                    <div style="margin-top: var(--space-2xl);">
                        <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="btn btn--primary btn--lg">
                            <?php esc_html_e('Get a Quote for This Service', 'tulasi-concretes'); ?>
                        </a>
                    </div>
                </div>

                <div class="about-story__image">
                    <?php if (has_post_thumbnail()): ?>
                        <?php the_post_thumbnail('large', array('style' => 'border-radius: var(--radius-lg);')); ?>
                    <?php else: ?>
                        <div
                            style="background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-primary-dark) 100%); width: 100%; height: 400px; border-radius: var(--radius-lg); display: flex; align-items: center; justify-content: center;">
                            <span style="font-size: 120px;">
                                <?php echo esc_html($icon ?: '🏗️'); ?>
                            </span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Related Services -->
    <section class="section section--gray">
        <div class="container">
            <div class="section__header">
                <span class="section__subtitle">
                    <?php esc_html_e('Explore More', 'tulasi-concretes'); ?>
                </span>
                <h2 class="section__title">
                    <?php esc_html_e('Other Services', 'tulasi-concretes'); ?>
                </h2>
            </div>

            <div class="grid grid--3">
                <?php
                $related_services = get_posts(array(
                    'post_type' => 'service',
                    'posts_per_page' => 3,
                    'post__not_in' => array(get_the_ID()),
                    'orderby' => 'rand',
                ));

                foreach ($related_services as $service):
                    $service_icon = get_post_meta($service->ID, '_service_icon', true);
                    $service_desc = get_post_meta($service->ID, '_service_short_desc', true);
                    ?>
                    <div class="service-card">
                        <div class="service-card__icon">
                            <?php echo esc_html($service_icon ?: '🏗️'); ?>
                        </div>
                        <h3 class="service-card__title">
                            <?php echo esc_html($service->post_title); ?>
                        </h3>
                        <p class="service-card__description">
                            <?php echo esc_html($service_desc ?: wp_trim_words($service->post_content, 15, '...')); ?>
                        </p>
                        <a href="<?php echo esc_url(get_permalink($service->ID)); ?>" class="service-card__link">
                            <?php esc_html_e('Learn More', 'tulasi-concretes'); ?>
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2">
                                <line x1="5" y1="12" x2="19" y2="12" />
                                <polyline points="12 5 19 12 12 19" />
                            </svg>
                        </a>
                    </div>
                <?php endforeach;
                wp_reset_postdata(); ?>
            </div>

            <div class="text-center mt-2xl">
                <a href="<?php echo esc_url(home_url('/services/')); ?>" class="btn btn--secondary">
                    <?php esc_html_e('View All Services', 'tulasi-concretes'); ?>
                </a>
            </div>
        </div>
    </section>

<?php endwhile; ?>

<?php get_footer(); ?>