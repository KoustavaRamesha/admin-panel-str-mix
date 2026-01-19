<?php
/**
 * Template Name: Services Page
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
                <?php esc_html_e('Our Services', 'tulasi-concretes'); ?>
            </h1>
            <p style="color: rgba(255,255,255,0.8); max-width: 600px; margin: 0 auto;">
                <?php esc_html_e('Comprehensive concrete solutions for residential, commercial, and industrial projects', 'tulasi-concretes'); ?>
            </p>
        </div>
    </div>
</section>

<!-- Services List Section -->
<section class="section" id="services-list">
    <div class="container">
        <div class="grid grid--3">
            <?php
            $services = get_posts(array(
                'post_type' => 'service',
                'posts_per_page' => -1,
                'orderby' => 'menu_order',
                'order' => 'ASC',
            ));

            if (!empty($services)) {
                foreach ($services as $service) {
                    $icon = get_post_meta($service->ID, '_service_icon', true);
                    $short_desc = get_post_meta($service->ID, '_service_short_desc', true);
                    $excerpt = !empty($short_desc) ? $short_desc : wp_trim_words($service->post_content, 20, '...');
                    ?>
                    <div class="service-card">
                        <div class="service-card__icon">
                            <?php echo esc_html($icon ?: '🏗️'); ?>
                        </div>
                        <h3 class="service-card__title">
                            <?php echo esc_html($service->post_title); ?>
                        </h3>
                        <p class="service-card__description">
                            <?php echo esc_html($excerpt); ?>
                        </p>
                        <a href="<?php echo esc_url(get_permalink($service->ID)); ?>" class="service-card__link">
                            <?php esc_html_e('Learn More', 'tulasi-concretes'); ?>
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="5" y1="12" x2="19" y2="12" />
                                <polyline points="12 5 19 12 12 19" />
                            </svg>
                        </a>
                    </div>
                    <?php
                }
                wp_reset_postdata();
            } else {
                // Default services when no CPT entries exist
                $default_services = array(
                    array(
                        'title' => 'Ready-Mix Concrete',
                        'icon' => '🏗️',
                        'desc' => 'High-quality ready-mix concrete delivered fresh to your construction site. We offer various grades and mixes tailored to your specific requirements, ensuring optimal strength and durability.',
                    ),
                    array(
                        'title' => 'Concrete Slabs',
                        'icon' => '🔲',
                        'desc' => 'Professional concrete slab installation for driveways, patios, garages, and commercial flooring. Our expert team ensures level, crack-resistant surfaces built to last.',
                    ),
                    array(
                        'title' => 'Foundation Work',
                        'icon' => '🏠',
                        'desc' => 'Solid foundation construction for residential and commercial buildings. We handle everything from excavation to pouring, ensuring your structure has a stable base.',
                    ),
                    array(
                        'title' => 'Industrial Flooring',
                        'icon' => '🏭',
                        'desc' => 'Heavy-duty industrial floor solutions designed to withstand heavy machinery, foot traffic, and chemical exposure. Multiple finish options available.',
                    ),
                    array(
                        'title' => 'Concrete Repairs',
                        'icon' => '🔧',
                        'desc' => 'Expert repair and restoration services for damaged concrete structures. We fix cracks, spalling, and structural issues to extend the life of your concrete.',
                    ),
                    array(
                        'title' => 'Decorative Concrete',
                        'icon' => '✨',
                        'desc' => 'Beautiful stamped, stained, and polished concrete solutions for aesthetic appeal. Transform ordinary concrete into stunning decorative surfaces.',
                    ),
                    array(
                        'title' => 'Retaining Walls',
                        'icon' => '🧱',
                        'desc' => 'Structural retaining walls for slope stabilization and landscaping. Engineered for strength and designed to complement your property.',
                    ),
                    array(
                        'title' => 'Concrete Pumping',
                        'icon' => '🚛',
                        'desc' => 'Professional concrete pumping services for hard-to-reach areas. Our modern pump trucks ensure efficient delivery to any location on your site.',
                    ),
                    array(
                        'title' => 'Commercial Projects',
                        'icon' => '🏢',
                        'desc' => 'Large-scale commercial concrete solutions including parking structures, warehouse floors, and multi-story building foundations.',
                    ),
                );

                foreach ($default_services as $service):
                    ?>
                    <div class="service-card">
                        <div class="service-card__icon">
                            <?php echo esc_html($service['icon']); ?>
                        </div>
                        <h3 class="service-card__title">
                            <?php echo esc_html($service['title']); ?>
                        </h3>
                        <p class="service-card__description">
                            <?php echo esc_html($service['desc']); ?>
                        </p>
                        <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="service-card__link">
                            <?php esc_html_e('Get Quote', 'tulasi-concretes'); ?>
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="5" y1="12" x2="19" y2="12" />
                                <polyline points="12 5 19 12 12 19" />
                            </svg>
                        </a>
                    </div>
                    <?php
                endforeach;
            }
            ?>
        </div>
    </div>
</section>

<!-- Why Choose Us Section -->
<section class="section section--gray" id="why-choose">
    <div class="container">
        <div class="section__header">
            <span class="section__subtitle">
                <?php esc_html_e('Why Tulasi Concretes', 'tulasi-concretes'); ?>
            </span>
            <h2 class="section__title">
                <?php esc_html_e('Why Choose Our Services', 'tulasi-concretes'); ?>
            </h2>
        </div>

        <div class="grid grid--4">
            <div class="service-card text-center">
                <div class="service-card__icon"
                    style="margin: 0 auto var(--space-lg); background-color: var(--color-dark);">
                    <span style="color: var(--color-primary);">✓</span>
                </div>
                <h4 class="service-card__title">
                    <?php esc_html_e('Quality Assured', 'tulasi-concretes'); ?>
                </h4>
                <p class="service-card__description">
                    <?php esc_html_e('All our concrete products undergo rigorous quality testing', 'tulasi-concretes'); ?>
                </p>
            </div>
            <div class="service-card text-center">
                <div class="service-card__icon"
                    style="margin: 0 auto var(--space-lg); background-color: var(--color-dark);">
                    <span style="color: var(--color-primary);">⏰</span>
                </div>
                <h4 class="service-card__title">
                    <?php esc_html_e('On-Time Delivery', 'tulasi-concretes'); ?>
                </h4>
                <p class="service-card__description">
                    <?php esc_html_e('We understand the importance of timely delivery in construction', 'tulasi-concretes'); ?>
                </p>
            </div>
            <div class="service-card text-center">
                <div class="service-card__icon"
                    style="margin: 0 auto var(--space-lg); background-color: var(--color-dark);">
                    <span style="color: var(--color-primary);">💪</span>
                </div>
                <h4 class="service-card__title">
                    <?php esc_html_e('Expert Team', 'tulasi-concretes'); ?>
                </h4>
                <p class="service-card__description">
                    <?php esc_html_e('Skilled professionals with years of industry experience', 'tulasi-concretes'); ?>
                </p>
            </div>
            <div class="service-card text-center">
                <div class="service-card__icon"
                    style="margin: 0 auto var(--space-lg); background-color: var(--color-dark);">
                    <span style="color: var(--color-primary);">💰</span>
                </div>
                <h4 class="service-card__title">
                    <?php esc_html_e('Competitive Pricing', 'tulasi-concretes'); ?>
                </h4>
                <p class="service-card__description">
                    <?php esc_html_e('Best quality at fair and transparent pricing', 'tulasi-concretes'); ?>
                </p>
            </div>
        </div>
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
                <?php esc_html_e('Contact us to discuss your specific requirements. We tailor our services to meet your unique project needs.', 'tulasi-concretes'); ?>
            </p>
            <div class="cta-section__buttons">
                <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="btn btn--secondary btn--lg">
                    <?php esc_html_e('Request a Quote', 'tulasi-concretes'); ?>
                </a>
                <?php
                $phone = tulasi_get_option('tulasi_phone', '+91 12345 67890');
                ?>
                <a href="tel:<?php echo esc_attr(preg_replace('/[^0-9+]/', '', $phone)); ?>"
                    class="btn btn--white btn--lg">
                    <?php esc_html_e('Call Us', 'tulasi-concretes'); ?>
                </a>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>