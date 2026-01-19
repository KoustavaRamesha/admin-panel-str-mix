<?php
/**
 * Footer Template
 *
 * @package Tulasi_Concretes
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Get theme options
$phone = tulasi_get_option('tulasi_phone', '+91 12345 67890');
$email = tulasi_get_option('tulasi_email', 'info@tulasiconcretes.com');
$address = tulasi_get_option('tulasi_address', '123 Construction Road, Industrial Area, City - 123456');
$hours = tulasi_get_option('tulasi_hours', 'Mon - Sat: 8:00 AM - 6:00 PM');
?>

</main><!-- #main-content -->

<footer id="site-footer" class="site-footer">
    <div class="footer__main">
        <div class="container">
            <div class="footer__grid">
                <!-- Brand Column -->
                <div class="footer__brand">
                    <a href="<?php echo esc_url(home_url('/')); ?>" class="footer__logo">
                        <img src="<?php echo esc_url(TULASI_THEME_URI . '/assets/images/logo.png'); ?>"
                            alt="<?php bloginfo('name'); ?>">
                        <span class="footer__logo-text">
                            Tulasi <span>Concretes</span>
                        </span>
                    </a>
                    <p class="footer__description">
                        <?php echo esc_html(get_bloginfo('description') ?: 'Your trusted partner for quality concrete solutions. We deliver excellence in every pour, building strong foundations for your dreams.'); ?>
                    </p>
                    <?php tulasi_social_icons('footer__social'); ?>
                </div>

                <!-- Quick Links -->
                <div class="footer__column">
                    <h4 class="footer__column-title">
                        <?php esc_html_e('Quick Links', 'tulasi-concretes'); ?>
                    </h4>
                    <?php
                    if (has_nav_menu('footer')) {
                        wp_nav_menu(array(
                            'theme_location' => 'footer',
                            'menu_class' => 'footer__links',
                            'container' => false,
                            'fallback_cb' => false,
                            'depth' => 1,
                        ));
                    } else {
                        ?>
                        <ul class="footer__links">
                            <li><a href="<?php echo esc_url(home_url('/')); ?>">
                                    <?php esc_html_e('Home', 'tulasi-concretes'); ?>
                                </a></li>
                            <li><a href="<?php echo esc_url(home_url('/about/')); ?>">
                                    <?php esc_html_e('About Us', 'tulasi-concretes'); ?>
                                </a></li>
                            <li><a href="<?php echo esc_url(home_url('/services/')); ?>">
                                    <?php esc_html_e('Our Services', 'tulasi-concretes'); ?>
                                </a></li>
                            <li><a href="<?php echo esc_url(home_url('/projects/')); ?>">
                                    <?php esc_html_e('Projects', 'tulasi-concretes'); ?>
                                </a></li>
                            <li><a href="<?php echo esc_url(home_url('/contact/')); ?>">
                                    <?php esc_html_e('Contact Us', 'tulasi-concretes'); ?>
                                </a></li>
                        </ul>
                        <?php
                    }
                    ?>
                </div>

                <!-- Services -->
                <div class="footer__column">
                    <h4 class="footer__column-title">
                        <?php esc_html_e('Our Services', 'tulasi-concretes'); ?>
                    </h4>
                    <ul class="footer__links">
                        <?php
                        $services = get_posts(array(
                            'post_type' => 'service',
                            'posts_per_page' => 6,
                            'orderby' => 'menu_order',
                            'order' => 'ASC',
                        ));

                        if (!empty($services)) {
                            foreach ($services as $service) {
                                echo '<li><a href="' . esc_url(get_permalink($service->ID)) . '">' . esc_html($service->post_title) . '</a></li>';
                            }
                            wp_reset_postdata();
                        } else {
                            // Default services
                            $default_services = array(
                                'Ready-Mix Concrete',
                                'Concrete Slabs',
                                'Foundation Work',
                                'Flooring Solutions',
                                'Concrete Repairs',
                                'Custom Projects',
                            );
                            foreach ($default_services as $service_name) {
                                echo '<li><a href="' . esc_url(home_url('/services/')) . '">' . esc_html($service_name) . '</a></li>';
                            }
                        }
                        ?>
                    </ul>
                </div>

                <!-- Contact Info -->
                <div class="footer__column">
                    <h4 class="footer__column-title">
                        <?php esc_html_e('Contact Us', 'tulasi-concretes'); ?>
                    </h4>
                    <div class="footer__contact">
                        <div class="footer__contact-item">
                            <span class="footer__contact-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z" />
                                    <circle cx="12" cy="10" r="3" />
                                </svg>
                            </span>
                            <span>
                                <?php echo esc_html($address); ?>
                            </span>
                        </div>
                        <div class="footer__contact-item">
                            <span class="footer__contact-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path
                                        d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
                                </svg>
                            </span>
                            <a href="tel:<?php echo esc_attr(preg_replace('/[^0-9+]/', '', $phone)); ?>">
                                <?php echo esc_html($phone); ?>
                            </a>
                        </div>
                        <div class="footer__contact-item">
                            <span class="footer__contact-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path
                                        d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z" />
                                    <polyline points="22,6 12,13 2,6" />
                                </svg>
                            </span>
                            <a href="mailto:<?php echo esc_attr($email); ?>">
                                <?php echo esc_html($email); ?>
                            </a>
                        </div>
                        <div class="footer__contact-item">
                            <span class="footer__contact-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="10" />
                                    <polyline points="12 6 12 12 16 14" />
                                </svg>
                            </span>
                            <span>
                                <?php echo esc_html($hours); ?>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer Bottom -->
    <div class="footer__bottom">
        <div class="container">
            <div class="footer__bottom-inner">
                <p class="footer__copyright">
                    &copy;
                    <?php echo esc_html(date('Y')); ?>
                    <?php bloginfo('name'); ?>.
                    <?php esc_html_e('All rights reserved.', 'tulasi-concretes'); ?>
                </p>
                <div class="footer__legal-links">
                    <a href="<?php echo esc_url(home_url('/privacy-policy/')); ?>">
                        <?php esc_html_e('Privacy Policy', 'tulasi-concretes'); ?>
                    </a>
                    <a href="<?php echo esc_url(home_url('/terms/')); ?>">
                        <?php esc_html_e('Terms of Service', 'tulasi-concretes'); ?>
                    </a>
                </div>
            </div>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>

</body>

</html>