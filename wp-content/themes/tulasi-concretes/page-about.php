<?php
/**
 * Template Name: About Page
 *
 * @package Tulasi_Concretes
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

get_header();

// Get customizer values
$company_story = tulasi_get_option('tulasi_company_story', 'Founded with a vision to provide superior quality concrete solutions, Tulasi Concretes has grown to become a trusted name in the construction industry. With over 15 years of experience, we have successfully completed numerous residential, commercial, and industrial projects.');
$mission = tulasi_get_option('tulasi_mission', 'To deliver the highest quality concrete products and construction services while maintaining the highest standards of safety, reliability, and customer satisfaction.');
$vision = tulasi_get_option('tulasi_vision', 'To be the leading concrete solutions provider, recognized for innovation, sustainability, and excellence in every project we undertake.');
?>

<!-- Page Header -->
<section class="page-header"
    style="background: linear-gradient(135deg, var(--color-dark) 0%, var(--color-secondary-dark) 100%); padding: 150px 0 80px; margin-top: 0;">
    <div class="container">
        <div class="page-header__content text-center" style="color: var(--color-white);">
            <span class="section__subtitle">
                <?php esc_html_e('Who We Are', 'tulasi-concretes'); ?>
            </span>
            <h1 class="page-header__title" style="color: var(--color-white);">
                <?php esc_html_e('About Tulasi Concretes', 'tulasi-concretes'); ?>
            </h1>
            <p style="color: rgba(255,255,255,0.8); max-width: 600px; margin: 0 auto;">
                <?php esc_html_e('Building strong foundations and lasting relationships since 2009', 'tulasi-concretes'); ?>
            </p>
        </div>
    </div>
</section>

<!-- Company Story Section -->
<section class="section" id="our-story">
    <div class="container">
        <div class="about-story">
            <div class="about-story__content">
                <span class="section__subtitle">
                    <?php esc_html_e('Our Story', 'tulasi-concretes'); ?>
                </span>
                <h2>
                    <?php esc_html_e('Building Excellence Since Day One', 'tulasi-concretes'); ?>
                </h2>
                <?php echo wp_kses_post(wpautop($company_story)); ?>

                <p>
                    <?php esc_html_e('Our commitment to quality, combined with cutting-edge technology and a skilled team, has made us the preferred choice for concrete solutions across the region. We take pride in every project, big or small, and strive to exceed expectations with every pour.', 'tulasi-concretes'); ?>
                </p>

                <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="btn btn--primary">
                    <?php esc_html_e('Work With Us', 'tulasi-concretes'); ?>
                </a>
            </div>
            <div class="about-story__image">
                <?php if (has_post_thumbnail()): ?>
                    <?php the_post_thumbnail('large'); ?>
                <?php else: ?>
                    <div
                        style="background: linear-gradient(135deg, var(--color-secondary) 0%, var(--color-dark) 100%); width: 100%; height: 400px; border-radius: var(--radius-lg); display: flex; align-items: center; justify-content: center;">
                        <img src="<?php echo esc_url(TULASI_THEME_URI . '/assets/images/logo.png'); ?>"
                            alt="<?php bloginfo('name'); ?>" style="max-width: 200px; opacity: 0.5;">
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<!-- Mission & Vision Section -->
<section class="section section--gray" id="mission-vision">
    <div class="container">
        <div class="section__header">
            <span class="section__subtitle">
                <?php esc_html_e('Our Purpose', 'tulasi-concretes'); ?>
            </span>
            <h2 class="section__title">
                <?php esc_html_e('Mission & Vision', 'tulasi-concretes'); ?>
            </h2>
        </div>

        <div class="mission-vision">
            <div class="mission-vision__card">
                <div class="mission-vision__icon">🎯</div>
                <h3 class="mission-vision__title">
                    <?php esc_html_e('Our Mission', 'tulasi-concretes'); ?>
                </h3>
                <p>
                    <?php echo esc_html($mission); ?>
                </p>
            </div>
            <div class="mission-vision__card">
                <div class="mission-vision__icon">🔭</div>
                <h3 class="mission-vision__title">
                    <?php esc_html_e('Our Vision', 'tulasi-concretes'); ?>
                </h3>
                <p>
                    <?php echo esc_html($vision); ?>
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Core Values Section -->
<section class="section" id="values">
    <div class="container">
        <div class="section__header">
            <span class="section__subtitle">
                <?php esc_html_e('What Drives Us', 'tulasi-concretes'); ?>
            </span>
            <h2 class="section__title">
                <?php esc_html_e('Our Core Values', 'tulasi-concretes'); ?>
            </h2>
        </div>

        <div class="grid grid--4">
            <div class="service-card text-center">
                <div class="service-card__icon" style="margin: 0 auto var(--space-lg);">🏆</div>
                <h4 class="service-card__title">
                    <?php esc_html_e('Quality', 'tulasi-concretes'); ?>
                </h4>
                <p class="service-card__description">
                    <?php esc_html_e('We never compromise on the quality of our products and services', 'tulasi-concretes'); ?>
                </p>
            </div>
            <div class="service-card text-center">
                <div class="service-card__icon" style="margin: 0 auto var(--space-lg);">🤝</div>
                <h4 class="service-card__title">
                    <?php esc_html_e('Integrity', 'tulasi-concretes'); ?>
                </h4>
                <p class="service-card__description">
                    <?php esc_html_e('Honesty and transparency are at the core of everything we do', 'tulasi-concretes'); ?>
                </p>
            </div>
            <div class="service-card text-center">
                <div class="service-card__icon" style="margin: 0 auto var(--space-lg);">⚡</div>
                <h4 class="service-card__title">
                    <?php esc_html_e('Innovation', 'tulasi-concretes'); ?>
                </h4>
                <p class="service-card__description">
                    <?php esc_html_e('Constantly improving and adopting new technologies', 'tulasi-concretes'); ?>
                </p>
            </div>
            <div class="service-card text-center">
                <div class="service-card__icon" style="margin: 0 auto var(--space-lg);">🌱</div>
                <h4 class="service-card__title">
                    <?php esc_html_e('Sustainability', 'tulasi-concretes'); ?>
                </h4>
                <p class="service-card__description">
                    <?php esc_html_e('Committed to environmentally responsible practices', 'tulasi-concretes'); ?>
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Team Section -->
<section class="section section--dark" id="team">
    <div class="container">
        <div class="section__header">
            <span class="section__subtitle">
                <?php esc_html_e('Our People', 'tulasi-concretes'); ?>
            </span>
            <h2 class="section__title">
                <?php esc_html_e('Meet Our Team', 'tulasi-concretes'); ?>
            </h2>
            <p class="section__description" style="color: rgba(255,255,255,0.7);">
                <?php esc_html_e('The dedicated professionals behind Tulasi Concretes success', 'tulasi-concretes'); ?>
            </p>
        </div>

        <div class="grid grid--4">
            <?php
            $team_members = get_posts(array(
                'post_type' => 'team_member',
                'posts_per_page' => 8,
                'orderby' => 'menu_order',
                'order' => 'ASC',
            ));

            if (!empty($team_members)) {
                foreach ($team_members as $member) {
                    $position = get_post_meta($member->ID, '_team_position', true);
                    $linkedin = get_post_meta($member->ID, '_team_linkedin', true);
                    $twitter = get_post_meta($member->ID, '_team_twitter', true);
                    $email = get_post_meta($member->ID, '_team_email', true);
                    ?>
                    <div class="team-member">
                        <div class="team-member__image-wrapper">
                            <?php if (has_post_thumbnail($member->ID)): ?>
                                <?php echo get_the_post_thumbnail($member->ID, 'tulasi-team', array('class' => 'team-member__image')); ?>
                            <?php else: ?>
                                <div class="team-member__image"
                                    style="background: var(--color-secondary); display: flex; align-items: center; justify-content: center; font-size: 80px; color: var(--color-primary);">
                                    <?php echo esc_html(mb_substr($member->post_title, 0, 1)); ?>
                                </div>
                            <?php endif; ?>
                            <div class="team-member__social">
                                <?php if ($email): ?>
                                    <a href="mailto:<?php echo esc_attr($email); ?>" class="team-member__social-link"
                                        aria-label="Email">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z" />
                                            <polyline points="22,6 12,13 2,6" />
                                        </svg>
                                    </a>
                                <?php endif; ?>
                                <?php if ($linkedin): ?>
                                    <a href="<?php echo esc_url($linkedin); ?>" class="team-member__social-link" target="_blank"
                                        rel="noopener noreferrer" aria-label="LinkedIn">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                                            fill="currentColor">
                                            <path
                                                d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z" />
                                            <rect x="2" y="9" width="4" height="12" />
                                            <circle cx="4" cy="4" r="2" />
                                        </svg>
                                    </a>
                                <?php endif; ?>
                                <?php if ($twitter): ?>
                                    <a href="<?php echo esc_url($twitter); ?>" class="team-member__social-link" target="_blank"
                                        rel="noopener noreferrer" aria-label="Twitter">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                                            fill="currentColor">
                                            <path
                                                d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z" />
                                        </svg>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                        <h4 class="team-member__name" style="color: var(--color-white);">
                            <?php echo esc_html($member->post_title); ?>
                        </h4>
                        <p class="team-member__role">
                            <?php echo esc_html($position); ?>
                        </p>
                    </div>
                    <?php
                }
                wp_reset_postdata();
            } else {
                // Default team members when no CPT entries exist
                $default_team = array(
                    array('name' => 'Rajesh Tulasi', 'position' => 'Founder & CEO'),
                    array('name' => 'Priya Sharma', 'position' => 'Operations Director'),
                    array('name' => 'Vikram Kumar', 'position' => 'Technical Manager'),
                    array('name' => 'Anita Reddy', 'position' => 'Quality Assurance Head'),
                );

                foreach ($default_team as $member):
                    ?>
                    <div class="team-member">
                        <div class="team-member__image-wrapper">
                            <div class="team-member__image"
                                style="background: var(--color-secondary); display: flex; align-items: center; justify-content: center; font-size: 80px; color: var(--color-primary); aspect-ratio: 1;">
                                <?php echo esc_html(mb_substr($member['name'], 0, 1)); ?>
                            </div>
                        </div>
                        <h4 class="team-member__name" style="color: var(--color-white);">
                            <?php echo esc_html($member['name']); ?>
                        </h4>
                        <p class="team-member__role">
                            <?php echo esc_html($member['position']); ?>
                        </p>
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
                <?php esc_html_e('Ready to Build Together?', 'tulasi-concretes'); ?>
            </h2>
            <p class="cta-section__description">
                <?php esc_html_e('Let us help you bring your construction project to life with quality concrete solutions.', 'tulasi-concretes'); ?>
            </p>
            <div class="cta-section__buttons">
                <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="btn btn--secondary btn--lg">
                    <?php esc_html_e('Contact Us Today', 'tulasi-concretes'); ?>
                </a>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>