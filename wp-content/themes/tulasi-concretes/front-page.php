<?php
/**
 * Front Page Template (Home Page)
 *
 * @package Tulasi_Concretes
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

get_header();

// Get customizer values with defaults
$hero_tagline = tulasi_get_option('tulasi_hero_tagline', 'Building Strong Foundations');
$hero_title = tulasi_get_option('tulasi_hero_title', 'Quality Concrete Solutions for Every Project');
$hero_desc = tulasi_get_option('tulasi_hero_description', 'Tulasi Concretes delivers premium ready-mix concrete, expert construction services, and reliable solutions for residential and commercial projects.');
$hero_bg = tulasi_get_option('tulasi_hero_bg', '');
$stat_years = tulasi_get_option('tulasi_stat_years', '20+');
$stat_projects = tulasi_get_option('tulasi_stat_projects', '500+');
$stat_clients = tulasi_get_option('tulasi_stat_clients', '200+');
?>

<!-- Hero Section -->
<section class="hero" id="hero">
    <div class="hero__background">
        <?php if (!empty($hero_bg)): ?>
            <img src="<?php echo esc_url($hero_bg); ?>"
                alt="<?php esc_attr_e('Construction background', 'tulasi-concretes'); ?>">
        <?php endif; ?>
    </div>
    <div class="hero__overlay"></div>

    <div class="container">
        <div class="hero__content animate-fade-in-up">
            <span class="hero__subtitle">
                <?php echo esc_html($hero_tagline); ?>
            </span>
            <h1 class="hero__title">
                <?php
                // Split title to highlight key words
                $title_parts = explode(' ', $hero_title);
                $highlight_words = array('Quality', 'Concrete', 'Project');
                foreach ($title_parts as $word) {
                    if (in_array($word, $highlight_words, true)) {
                        echo '<span>' . esc_html($word) . '</span> ';
                    } else {
                        echo esc_html($word) . ' ';
                    }
                }
                ?>
            </h1>
            <p class="hero__description">
                <?php echo esc_html($hero_desc); ?>
            </p>
            <div class="hero__buttons">
                <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="btn btn--primary btn--lg">
                    <?php esc_html_e('Get Free Quote', 'tulasi-concretes'); ?>
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="5" y1="12" x2="19" y2="12" />
                        <polyline points="12 5 19 12 12 19" />
                    </svg>
                </a>
                <a href="<?php echo esc_url(home_url('/projects/')); ?>" class="btn btn--outline btn--lg">
                    <?php esc_html_e('View Projects', 'tulasi-concretes'); ?>
                </a>
            </div>

            <div class="hero__stats">
                <div class="hero__stat">
                    <span class="hero__stat-number">
                        <?php echo esc_html($stat_years); ?>
                    </span>
                    <span class="hero__stat-label">
                        <?php esc_html_e('Years Experience', 'tulasi-concretes'); ?>
                    </span>
                </div>
                <div class="hero__stat">
                    <span class="hero__stat-number">
                        <?php echo esc_html($stat_projects); ?>
                    </span>
                    <span class="hero__stat-label">
                        <?php esc_html_e('Projects Completed', 'tulasi-concretes'); ?>
                    </span>
                </div>
                <div class="hero__stat">
                    <span class="hero__stat-number">
                        <?php echo esc_html($stat_clients); ?>
                    </span>
                    <span class="hero__stat-label">
                        <?php esc_html_e('Happy Clients', 'tulasi-concretes'); ?>
                    </span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Services Section -->
<section class="section section--gray" id="services">
    <div class="container">
        <div class="section__header">
            <span class="section__subtitle">
                <?php esc_html_e('What We Offer', 'tulasi-concretes'); ?>
            </span>
            <h2 class="section__title">
                <?php esc_html_e('Our Concrete Services', 'tulasi-concretes'); ?>
            </h2>
            <p class="section__description">
                <?php esc_html_e('We provide comprehensive concrete solutions for residential, commercial, and industrial projects with unmatched quality and reliability.', 'tulasi-concretes'); ?>
            </p>
        </div>

        <div class="grid grid--3">
            <?php
            $services = get_posts(array(
                'post_type' => 'service',
                'posts_per_page' => 6,
                'orderby' => 'menu_order',
                'order' => 'ASC',
            ));

            if (!empty($services)) {
                foreach ($services as $service) {
                    $icon = get_post_meta($service->ID, '_service_icon', true);
                    get_template_part('template-parts/service-card', null, array(
                        'service' => $service,
                        'icon' => $icon,
                    ));
                }
                wp_reset_postdata();
            } else {
                // Default services when no CPT entries exist
                $default_services = array(
                    array(
                        'title' => 'Ready-Mix Concrete',
                        'desc' => 'High-quality ready-mix concrete delivered fresh to your construction site, ensuring perfect consistency every time.',
                        'icon' => '🏗️',
                    ),
                    array(
                        'title' => 'Concrete Slabs',
                        'desc' => 'Durable concrete slab solutions for driveways, patios, and commercial flooring applications.',
                        'icon' => '🏢',
                    ),
                    array(
                        'title' => 'Foundation Work',
                        'desc' => 'Expert foundation services for residential and commercial buildings, built to last generations.',
                        'icon' => '🏠',
                    ),
                    array(
                        'title' => 'Flooring Solutions',
                        'desc' => 'Industrial and decorative concrete flooring with various finish options and textures.',
                        'icon' => '🔲',
                    ),
                    array(
                        'title' => 'Concrete Repairs',
                        'desc' => 'Professional repair and restoration services to extend the life of your concrete structures.',
                        'icon' => '🔧',
                    ),
                    array(
                        'title' => 'Custom Projects',
                        'desc' => 'Tailored concrete solutions for unique architectural and construction requirements.',
                        'icon' => '✨',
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
                        <a href="<?php echo esc_url(home_url('/services/')); ?>" class="service-card__link">
                            <?php esc_html_e('Learn More', 'tulasi-concretes'); ?>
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

        <div class="text-center mt-2xl">
            <a href="<?php echo esc_url(home_url('/services/')); ?>" class="btn btn--secondary">
                <?php esc_html_e('View All Services', 'tulasi-concretes'); ?>
            </a>
        </div>
    </div>
</section>

<!-- Featured Projects Section -->
<section class="section" id="projects">
    <div class="container">
        <div class="section__header">
            <span class="section__subtitle">
                <?php esc_html_e('Our Portfolio', 'tulasi-concretes'); ?>
            </span>
            <h2 class="section__title">
                <?php esc_html_e('Featured Projects', 'tulasi-concretes'); ?>
            </h2>
            <p class="section__description">
                <?php esc_html_e('Explore our latest completed projects showcasing our expertise in concrete construction and innovation.', 'tulasi-concretes'); ?>
            </p>
        </div>

        <div class="projects-carousel grid grid--3">
            <?php
            $projects = get_posts(array(
                'post_type' => 'project',
                'posts_per_page' => 6,
                'meta_key' => '_project_featured',
                'meta_value' => '1',
                'orderby' => 'date',
                'order' => 'DESC',
            ));

            // If no featured projects, get latest
            if (empty($projects)) {
                $projects = get_posts(array(
                    'post_type' => 'project',
                    'posts_per_page' => 6,
                    'orderby' => 'date',
                    'order' => 'DESC',
                ));
            }

            if (!empty($projects)) {
                foreach ($projects as $project) {
                    $categories = get_the_terms($project->ID, 'project_category');
                    $category = !empty($categories) ? $categories[0]->name : '';
                    get_template_part('template-parts/project-card', null, array(
                        'project' => $project,
                        'category' => $category,
                    ));
                }
                wp_reset_postdata();
            } else {
                // Default projects when no CPT entries exist
                $default_projects = array(
                    array(
                        'title' => 'Commercial Complex Foundation',
                        'category' => 'Commercial',
                        'desc' => 'Large-scale foundation work for a 10-story commercial building.',
                    ),
                    array(
                        'title' => 'Residential Colony Roads',
                        'category' => 'Infrastructure',
                        'desc' => 'Complete road construction for a 200-home residential community.',
                    ),
                    array(
                        'title' => 'Industrial Warehouse Floor',
                        'category' => 'Industrial',
                        'desc' => 'Heavy-duty flooring for a 50,000 sq ft warehouse facility.',
                    ),
                );

                foreach ($default_projects as $project):
                    ?>
                    <div class="project-card">
                        <div class="project-card__image"
                            style="background: linear-gradient(135deg, var(--color-secondary) 0%, var(--color-dark) 100%); width: 100%; height: 100%;">
                        </div>
                        <div class="project-card__overlay">
                            <span class="project-card__category">
                                <?php echo esc_html($project['category']); ?>
                            </span>
                            <h3 class="project-card__title">
                                <?php echo esc_html($project['title']); ?>
                            </h3>
                            <p class="project-card__description">
                                <?php echo esc_html($project['desc']); ?>
                            </p>
                        </div>
                    </div>
                    <?php
                endforeach;
            }
            ?>
        </div>

        <div class="text-center mt-2xl">
            <a href="<?php echo esc_url(home_url('/projects/')); ?>" class="btn btn--primary">
                <?php esc_html_e('View All Projects', 'tulasi-concretes'); ?>
            </a>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section class="section section--dark" id="testimonials">
    <div class="container">
        <div class="section__header">
            <span class="section__subtitle">
                <?php esc_html_e('Client Testimonials', 'tulasi-concretes'); ?>
            </span>
            <h2 class="section__title">
                <?php esc_html_e('What Our Clients Say', 'tulasi-concretes'); ?>
            </h2>
            <p class="section__description" style="color: rgba(255,255,255,0.7);">
                <?php esc_html_e('Hear from our satisfied clients about their experience working with Tulasi Concretes.', 'tulasi-concretes'); ?>
            </p>
        </div>

        <div class="grid grid--3">
            <?php
            $testimonials = get_posts(array(
                'post_type' => 'testimonial',
                'posts_per_page' => 3,
                'orderby' => 'date',
                'order' => 'DESC',
            ));

            if (!empty($testimonials)) {
                foreach ($testimonials as $testimonial) {
                    $client_name = get_post_meta($testimonial->ID, '_testimonial_client_name', true) ?: $testimonial->post_title;
                    $client_company = get_post_meta($testimonial->ID, '_testimonial_company', true);
                    $rating = get_post_meta($testimonial->ID, '_testimonial_rating', true) ?: 5;

                    get_template_part('template-parts/testimonial-card', null, array(
                        'testimonial' => $testimonial,
                        'client_name' => $client_name,
                        'company' => $client_company,
                        'rating' => $rating,
                    ));
                }
                wp_reset_postdata();
            } else {
                // Default testimonials when no CPT entries exist
                $default_testimonials = array(
                    array(
                        'quote' => 'Tulasi Concretes delivered exceptional quality for our commercial project. Their attention to detail and timely delivery exceeded our expectations.',
                        'name' => 'Rajesh Kumar',
                        'company' => 'Kumar Builders Pvt Ltd',
                        'rating' => 5,
                    ),
                    array(
                        'quote' => 'The team was professional from start to finish. Their ready-mix concrete quality is outstanding, and I highly recommend their services.',
                        'name' => 'Priya Sharma',
                        'company' => 'Sharma Constructions',
                        'rating' => 5,
                    ),
                    array(
                        'quote' => 'We have been working with Tulasi Concretes for over 5 years. Their consistency and reliability make them our go-to concrete supplier.',
                        'name' => 'Mohammed Ali',
                        'company' => 'Ali Infrastructure',
                        'rating' => 5,
                    ),
                );

                foreach ($default_testimonials as $testimonial):
                    ?>
                    <div class="testimonial-card">
                        <span class="testimonial-card__quote-icon">"</span>
                        <p class="testimonial-card__content">
                            <?php echo esc_html($testimonial['quote']); ?>
                        </p>
                        <div class="testimonial-card__author">
                            <div class="testimonial-card__avatar"
                                style="background: var(--color-primary); display: flex; align-items: center; justify-content: center; color: var(--color-dark); font-weight: bold; font-size: 24px;">
                                <?php echo esc_html(substr($testimonial['name'], 0, 1)); ?>
                            </div>
                            <div>
                                <div class="testimonial-card__name">
                                    <?php echo esc_html($testimonial['name']); ?>
                                </div>
                                <div class="testimonial-card__role">
                                    <?php echo esc_html($testimonial['company']); ?>
                                </div>
                                <div class="testimonial-card__rating">
                                    <?php for ($i = 0; $i < $testimonial['rating']; $i++): ?>
                                        <span class="testimonial-card__star">★</span>
                                    <?php endfor; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php
                endforeach;
            }
            ?>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section">
    <div class="container">
        <div class="cta-section__content">
            <h2 class="cta-section__title">
                <?php esc_html_e('Ready to Start Your Project?', 'tulasi-concretes'); ?>
            </h2>
            <p class="cta-section__description">
                <?php esc_html_e('Contact us today for a free consultation and quote. Our expert team is ready to help bring your vision to life.', 'tulasi-concretes'); ?>
            </p>
            <div class="cta-section__buttons">
                <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="btn btn--secondary btn--lg">
                    <?php esc_html_e('Contact Us', 'tulasi-concretes'); ?>
                </a>
                <?php
                $phone = tulasi_get_option('tulasi_phone', '+91 12345 67890');
                ?>
                <a href="tel:<?php echo esc_attr(preg_replace('/[^0-9+]/', '', $phone)); ?>"
                    class="btn btn--white btn--lg">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path
                            d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
                    </svg>
                    <?php esc_html_e('Call Now', 'tulasi-concretes'); ?>
                </a>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>