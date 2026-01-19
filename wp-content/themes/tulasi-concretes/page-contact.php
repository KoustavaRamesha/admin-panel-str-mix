<?php
/**
 * Template Name: Contact Page
 *
 * @package Tulasi_Concretes
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

get_header();

// Get customizer values
$phone = tulasi_get_option('tulasi_phone', '+91 12345 67890');
$email = tulasi_get_option('tulasi_email', 'info@tulasiconcretes.com');
$address = tulasi_get_option('tulasi_address', '123 Construction Road, Industrial Area, City - 123456');
$hours = tulasi_get_option('tulasi_hours', 'Mon - Sat: 8:00 AM - 6:00 PM');
$map_embed = tulasi_get_option('tulasi_map_embed', '');
?>

<!-- Page Header -->
<section class="page-header"
    style="background: linear-gradient(135deg, var(--color-dark) 0%, var(--color-secondary-dark) 100%); padding: 150px 0 80px; margin-top: 0;">
    <div class="container">
        <div class="page-header__content text-center" style="color: var(--color-white);">
            <span class="section__subtitle">
                <?php esc_html_e('Get In Touch', 'tulasi-concretes'); ?>
            </span>
            <h1 class="page-header__title" style="color: var(--color-white);">
                <?php esc_html_e('Contact Us', 'tulasi-concretes'); ?>
            </h1>
            <p style="color: rgba(255,255,255,0.8); max-width: 600px; margin: 0 auto;">
                <?php esc_html_e('Have questions or need a quote? We\'d love to hear from you. Reach out to us today!', 'tulasi-concretes'); ?>
            </p>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section class="section" id="contact-section">
    <div class="container">
        <div style="display: grid; grid-template-columns: 1fr 1.5fr; gap: var(--space-3xl);">

            <!-- Contact Information -->
            <div class="contact-info">
                <h2 style="margin-bottom: var(--space-xl);">
                    <?php esc_html_e('Contact Information', 'tulasi-concretes'); ?>
                </h2>

                <div class="contact-info__item">
                    <div class="contact-info__icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z" />
                            <circle cx="12" cy="10" r="3" />
                        </svg>
                    </div>
                    <div>
                        <div class="contact-info__label">
                            <?php esc_html_e('Address', 'tulasi-concretes'); ?>
                        </div>
                        <div class="contact-info__value">
                            <?php echo esc_html($address); ?>
                        </div>
                    </div>
                </div>

                <div class="contact-info__item">
                    <div class="contact-info__icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path
                                d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
                        </svg>
                    </div>
                    <div>
                        <div class="contact-info__label">
                            <?php esc_html_e('Phone', 'tulasi-concretes'); ?>
                        </div>
                        <div class="contact-info__value">
                            <a href="tel:<?php echo esc_attr(preg_replace('/[^0-9+]/', '', $phone)); ?>">
                                <?php echo esc_html($phone); ?>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="contact-info__item">
                    <div class="contact-info__icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z" />
                            <polyline points="22,6 12,13 2,6" />
                        </svg>
                    </div>
                    <div>
                        <div class="contact-info__label">
                            <?php esc_html_e('Email', 'tulasi-concretes'); ?>
                        </div>
                        <div class="contact-info__value">
                            <a href="mailto:<?php echo esc_attr($email); ?>">
                                <?php echo esc_html($email); ?>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="contact-info__item">
                    <div class="contact-info__icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10" />
                            <polyline points="12 6 12 12 16 14" />
                        </svg>
                    </div>
                    <div>
                        <div class="contact-info__label">
                            <?php esc_html_e('Business Hours', 'tulasi-concretes'); ?>
                        </div>
                        <div class="contact-info__value">
                            <?php echo esc_html($hours); ?>
                        </div>
                    </div>
                </div>

                <!-- Social Links -->
                <div style="margin-top: var(--space-2xl);">
                    <h4 style="margin-bottom: var(--space-md);">
                        <?php esc_html_e('Follow Us', 'tulasi-concretes'); ?>
                    </h4>
                    <?php tulasi_social_icons('footer__social'); ?>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="contact-form">
                <h3 class="contact-form__title">
                    <?php esc_html_e('Send Us a Message', 'tulasi-concretes'); ?>
                </h3>

                <?php
                // Check if Contact Form 7 is active
                if (function_exists('wpcf7_enqueue_scripts')) {
                    // Try to find a contact form
                    $forms = get_posts(array(
                        'post_type' => 'wpcf7_contact_form',
                        'posts_per_page' => 1,
                    ));

                    if (!empty($forms)) {
                        echo do_shortcode('[contact-form-7 id="' . $forms[0]->ID . '" title="' . $forms[0]->post_title . '"]');
                    } else {
                        // Display default CF7 shortcode placeholder
                        echo '<p>' . esc_html__('Please create a contact form in Contact Form 7 and the form will appear here automatically.', 'tulasi-concretes') . '</p>';
                        // Show fallback form
                        tulasi_display_fallback_form();
                    }
                } else {
                    // Fallback form with AJAX submission
                    tulasi_display_fallback_form();
                }
                ?>
            </div>
        </div>
    </div>
</section>

<?php
/**
 * Display fallback contact form
 * SECURITY: CSRF protection with nonce, client-side validation
 */
function tulasi_display_fallback_form()
{
    ?>
    <form id="tulasi-contact-form" class="tulasi-contact-form" method="post" novalidate>
        <?php wp_nonce_field('tulasi_contact_form', 'tulasi_contact_nonce'); ?>

        <div class="form-row">
            <div class="form-group">
                <label for="contact_name">
                    <?php esc_html_e('Your Name', 'tulasi-concretes'); ?> <span
                        style="color: var(--color-danger);">*</span>
                </label>
                <input type="text" id="contact_name" name="name" required autocomplete="name">
            </div>
            <div class="form-group">
                <label for="contact_email">
                    <?php esc_html_e('Email Address', 'tulasi-concretes'); ?> <span
                        style="color: var(--color-danger);">*</span>
                </label>
                <input type="email" id="contact_email" name="email" required autocomplete="email">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="contact_phone">
                    <?php esc_html_e('Phone Number', 'tulasi-concretes'); ?>
                </label>
                <input type="tel" id="contact_phone" name="phone" autocomplete="tel">
            </div>
            <div class="form-group">
                <label for="contact_service">
                    <?php esc_html_e('Service Required', 'tulasi-concretes'); ?>
                </label>
                <select id="contact_service" name="service">
                    <option value="">
                        <?php esc_html_e('Select a service', 'tulasi-concretes'); ?>
                    </option>
                    <option value="Ready-Mix Concrete">
                        <?php esc_html_e('Ready-Mix Concrete', 'tulasi-concretes'); ?>
                    </option>
                    <option value="Concrete Slabs">
                        <?php esc_html_e('Concrete Slabs', 'tulasi-concretes'); ?>
                    </option>
                    <option value="Foundation Work">
                        <?php esc_html_e('Foundation Work', 'tulasi-concretes'); ?>
                    </option>
                    <option value="Flooring Solutions">
                        <?php esc_html_e('Flooring Solutions', 'tulasi-concretes'); ?>
                    </option>
                    <option value="Concrete Repairs">
                        <?php esc_html_e('Concrete Repairs', 'tulasi-concretes'); ?>
                    </option>
                    <option value="Other">
                        <?php esc_html_e('Other', 'tulasi-concretes'); ?>
                    </option>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label for="contact_subject">
                <?php esc_html_e('Subject', 'tulasi-concretes'); ?>
            </label>
            <input type="text" id="contact_subject" name="subject">
        </div>

        <div class="form-group">
            <label for="contact_message">
                <?php esc_html_e('Your Message', 'tulasi-concretes'); ?> <span
                    style="color: var(--color-danger);">*</span>
            </label>
            <textarea id="contact_message" name="message" rows="5" required></textarea>
        </div>

        <div id="form-message"
            style="display: none; padding: var(--space-md); margin-bottom: var(--space-md); border-radius: var(--radius-md);">
        </div>

        <button type="submit" class="btn btn--primary btn--lg" id="submit-btn">
            <span class="btn-text">
                <?php esc_html_e('Send Message', 'tulasi-concretes'); ?>
            </span>
            <span class="btn-loading" style="display: none;">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" class="spin">
                    <circle cx="12" cy="12" r="10" stroke-dasharray="60" stroke-dashoffset="20" />
                </svg>
                <?php esc_html_e('Sending...', 'tulasi-concretes'); ?>
            </span>
        </button>
    </form>

    <style>
        @keyframes spin {
            100% {
                transform: rotate(360deg);
            }
        }

        .spin {
            animation: spin 1s linear infinite;
        }
    </style>
    <?php
}
?>

<!-- Map Section -->
<?php if (!empty($map_embed)): ?>
    <section class="map-section">
        <iframe src="<?php echo esc_url($map_embed); ?>" width="100%" height="400" style="border:0;" allowfullscreen=""
            loading="lazy" referrerpolicy="no-referrer-when-downgrade"
            title="<?php esc_attr_e('Tulasi Concretes Location', 'tulasi-concretes'); ?>">
        </iframe>
    </section>
<?php else: ?>
    <section class="map-section"
        style="background: var(--color-light); display: flex; align-items: center; justify-content: center;">
        <div class="text-center" style="padding: var(--space-3xl);">
            <svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 24 24" fill="none"
                stroke="var(--color-secondary-light)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
                style="margin-bottom: var(--space-md);">
                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z" />
                <circle cx="12" cy="10" r="3" />
            </svg>
            <p style="color: var(--color-secondary-light);">
                <?php esc_html_e('Add a Google Maps embed URL in the Theme Customizer to display the map here.', 'tulasi-concretes'); ?>
            </p>
        </div>
    </section>
<?php endif; ?>

<style>
    @media (max-width: 1024px) {
        #contact-section>.container>div {
            grid-template-columns: 1fr !important;
        }
    }
</style>

<?php get_footer(); ?>