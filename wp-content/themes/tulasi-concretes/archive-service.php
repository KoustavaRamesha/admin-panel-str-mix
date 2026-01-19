<?php
/**
 * Archive Template for Services
 *
 * @package Tulasi_Concretes
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>

<!-- Page Header -->
<section class="page-header"
    style="background: linear-gradient(135deg, var(--color-dark) 0%, var(--color-secondary-dark) 100%); padding: 150px 0 80px; margin-top: 0;">
    <div class="container">
        <div class="page-header__content text-center" style="color: var(--color-white);">
            <span class="section__subtitle">
                <?php esc_html_e('What We Offer', 'tulasi-concretes'); ?>
            </span>
            <h1 class="page-header__title" style="color: var(--color-white);">
                <?php esc_html_e('All Services', 'tulasi-concretes'); ?>
            </h1>
            <p style="color: rgba(255,255,255,0.8); max-width: 600px; margin: 0 auto;">
                <?php esc_html_e('Explore our complete range of concrete solutions', 'tulasi-concretes'); ?>
            </p>
        </div>
    </div>
</section>

<!-- Services Archive -->
<section class="section">
    <div class="container">
        <?php if (have_posts()): ?>
            <div class="grid grid--3">
                <?php
                while (have_posts()):
                    the_post();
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
                                stroke="currentColor" stroke-width="2">
                                <line x1="5" y1="12" x2="19" y2="12" />
                                <polyline points="12 5 19 12 12 19" />
                            </svg>
                        </a>
                    </div>
                    <?php
                endwhile;
                ?>
            </div>

            <!-- Pagination -->
            <div class="text-center mt-2xl">
                <?php
                the_posts_pagination(array(
                    'mid_size' => 2,
                    'prev_text' => '&larr; ' . esc_html__('Previous', 'tulasi-concretes'),
                    'next_text' => esc_html__('Next', 'tulasi-concretes') . ' &rarr;',
                ));
                ?>
            </div>

        <?php else: ?>
            <div class="text-center" style="padding: var(--space-4xl) 0;">
                <h2>
                    <?php esc_html_e('No Services Found', 'tulasi-concretes'); ?>
                </h2>
                <p style="color: var(--color-secondary-light);">
                    <?php esc_html_e('Services will be displayed here once added.', 'tulasi-concretes'); ?>
                </p>
                <a href="<?php echo esc_url(home_url('/')); ?>" class="btn btn--primary"
                    style="margin-top: var(--space-lg);">
                    <?php esc_html_e('Back to Home', 'tulasi-concretes'); ?>
                </a>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section">
    <div class="container">
        <div class="cta-section__content">
            <h2 class="cta-section__title">
                <?php esc_html_e('Need a Custom Solution?', 'tulasi-concretes'); ?>
            </h2>
            <p class="cta-section__description">
                <?php esc_html_e('Contact us to discuss your specific requirements.', 'tulasi-concretes'); ?>
            </p>
            <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="btn btn--secondary btn--lg">
                <?php esc_html_e('Get in Touch', 'tulasi-concretes'); ?>
            </a>
        </div>
    </div>
</section>

<?php get_footer(); ?>