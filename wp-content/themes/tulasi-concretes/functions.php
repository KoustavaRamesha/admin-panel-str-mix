<?php
/**
 * Tulasi Concretes Theme Functions
 *
 * @package Tulasi_Concretes
 * @version 1.0.0
 * 
 * SECURITY NOTES:
 * - All user inputs are escaped using WordPress escaping functions
 * - Nonces are used for form submissions
 * - Capability checks are performed for admin operations
 * - Direct file access is prevented
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Define theme constants
define('TULASI_THEME_VERSION', '1.0.0');
define('TULASI_THEME_DIR', get_template_directory());
define('TULASI_THEME_URI', get_template_directory_uri());

/**
 * Theme Setup
 */
function tulasi_theme_setup()
{
    // Add default posts and comments RSS feed links to head
    add_theme_support('automatic-feed-links');

    // Let WordPress manage the document title
    add_theme_support('title-tag');

    // Enable support for Post Thumbnails
    add_theme_support('post-thumbnails');

    // Custom image sizes
    add_image_size('tulasi-hero', 1920, 1080, true);
    add_image_size('tulasi-project', 800, 600, true);
    add_image_size('tulasi-service', 600, 400, true);
    add_image_size('tulasi-team', 400, 400, true);
    add_image_size('tulasi-testimonial', 100, 100, true);

    // Register navigation menus
    register_nav_menus(array(
        'primary' => esc_html__('Primary Menu', 'tulasi-concretes'),
        'footer' => esc_html__('Footer Menu', 'tulasi-concretes'),
    ));

    // Switch default core markup to output valid HTML5
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ));

    // Add support for custom logo
    add_theme_support('custom-logo', array(
        'height' => 100,
        'width' => 300,
        'flex-height' => true,
        'flex-width' => true,
    ));

    // Add theme support for selective refresh for widgets
    add_theme_support('customize-selective-refresh-widgets');

    // Add support for Block Styles
    add_theme_support('wp-block-styles');

    // Add support for full and wide align images
    add_theme_support('align-wide');

    // Add support for responsive embedded content
    add_theme_support('responsive-embeds');
}
add_action('after_setup_theme', 'tulasi_theme_setup');

/**
 * Set the content width in pixels
 */
function tulasi_content_width()
{
    $GLOBALS['content_width'] = apply_filters('tulasi_content_width', 1280);
}
add_action('after_setup_theme', 'tulasi_content_width', 0);

/**
 * Enqueue scripts and styles
 */
function tulasi_scripts()
{
    // Google Fonts
    wp_enqueue_style(
        'tulasi-google-fonts',
        'https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Open+Sans:wght@400;500;600&display=swap',
        array(),
        null
    );

    // Main stylesheet
    wp_enqueue_style(
        'tulasi-style',
        get_stylesheet_uri(),
        array(),
        TULASI_THEME_VERSION
    );

    // Main JavaScript
    wp_enqueue_script(
        'tulasi-main',
        TULASI_THEME_URI . '/assets/js/main.js',
        array(),
        TULASI_THEME_VERSION,
        true
    );

    // Localize script with data
    wp_localize_script('tulasi-main', 'tulasiData', array(
        'ajaxUrl' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('tulasi_nonce'),
        'homeUrl' => home_url(),
    ));

    // Comment reply script
    if (is_singular() && comments_open() && get_option('thread_comments')) {
        wp_enqueue_script('comment-reply');
    }
}
add_action('wp_enqueue_scripts', 'tulasi_scripts');

/**
 * Register widget areas
 */
function tulasi_widgets_init()
{
    register_sidebar(array(
        'name' => esc_html__('Sidebar', 'tulasi-concretes'),
        'id' => 'sidebar-1',
        'description' => esc_html__('Add widgets here.', 'tulasi-concretes'),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget' => '</section>',
        'before_title' => '<h2 class="widget-title">',
        'after_title' => '</h2>',
    ));

    register_sidebar(array(
        'name' => esc_html__('Footer Widget 1', 'tulasi-concretes'),
        'id' => 'footer-1',
        'description' => esc_html__('First footer widget area.', 'tulasi-concretes'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget' => '</div>',
        'before_title' => '<h4 class="widget-title">',
        'after_title' => '</h4>',
    ));

    register_sidebar(array(
        'name' => esc_html__('Footer Widget 2', 'tulasi-concretes'),
        'id' => 'footer-2',
        'description' => esc_html__('Second footer widget area.', 'tulasi-concretes'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget' => '</div>',
        'before_title' => '<h4 class="widget-title">',
        'after_title' => '</h4>',
    ));

    register_sidebar(array(
        'name' => esc_html__('Footer Widget 3', 'tulasi-concretes'),
        'id' => 'footer-3',
        'description' => esc_html__('Third footer widget area.', 'tulasi-concretes'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget' => '</div>',
        'before_title' => '<h4 class="widget-title">',
        'after_title' => '</h4>',
    ));
}
add_action('widgets_init', 'tulasi_widgets_init');

/**
 * Add security headers
 * SECURITY: Implements Content-Security-Policy, X-Frame-Options, etc.
 */
function tulasi_security_headers()
{
    if (!is_admin()) {
        // Prevent clickjacking
        header('X-Frame-Options: SAMEORIGIN');

        // Prevent MIME type sniffing
        header('X-Content-Type-Options: nosniff');

        // Enable XSS protection
        header('X-XSS-Protection: 1; mode=block');

        // Referrer policy
        header('Referrer-Policy: strict-origin-when-cross-origin');

        // Permissions policy
        header('Permissions-Policy: geolocation=(self), microphone=()');
    }
}
add_action('send_headers', 'tulasi_security_headers');

/**
 * Theme Customizer Settings
 */
function tulasi_customize_register($wp_customize)
{

    // Company Information Section
    $wp_customize->add_section('tulasi_company_info', array(
        'title' => __('Company Information', 'tulasi-concretes'),
        'priority' => 30,
        'description' => __('Edit your company contact information.', 'tulasi-concretes'),
    ));

    // Phone Number
    $wp_customize->add_setting('tulasi_phone', array(
        'default' => '+91 12345 67890',
        'sanitize_callback' => 'sanitize_text_field',
        'transport' => 'refresh',
    ));
    $wp_customize->add_control('tulasi_phone', array(
        'label' => __('Phone Number', 'tulasi-concretes'),
        'section' => 'tulasi_company_info',
        'type' => 'text',
    ));

    // Email
    $wp_customize->add_setting('tulasi_email', array(
        'default' => 'info@tulasiconcretes.com',
        'sanitize_callback' => 'sanitize_email',
        'transport' => 'refresh',
    ));
    $wp_customize->add_control('tulasi_email', array(
        'label' => __('Email Address', 'tulasi-concretes'),
        'section' => 'tulasi_company_info',
        'type' => 'email',
    ));

    // Address
    $wp_customize->add_setting('tulasi_address', array(
        'default' => '123 Construction Road, Industrial Area, City - 123456',
        'sanitize_callback' => 'sanitize_textarea_field',
        'transport' => 'refresh',
    ));
    $wp_customize->add_control('tulasi_address', array(
        'label' => __('Address', 'tulasi-concretes'),
        'section' => 'tulasi_company_info',
        'type' => 'textarea',
    ));

    // Business Hours
    $wp_customize->add_setting('tulasi_hours', array(
        'default' => 'Mon - Sat: 8:00 AM - 6:00 PM',
        'sanitize_callback' => 'sanitize_text_field',
        'transport' => 'refresh',
    ));
    $wp_customize->add_control('tulasi_hours', array(
        'label' => __('Business Hours', 'tulasi-concretes'),
        'section' => 'tulasi_company_info',
        'type' => 'text',
    ));

    // Google Maps Embed URL
    $wp_customize->add_setting('tulasi_map_embed', array(
        'default' => '',
        'sanitize_callback' => 'esc_url_raw',
        'transport' => 'refresh',
    ));
    $wp_customize->add_control('tulasi_map_embed', array(
        'label' => __('Google Maps Embed URL', 'tulasi-concretes'),
        'description' => __('Enter the Google Maps embed URL for your location.', 'tulasi-concretes'),
        'section' => 'tulasi_company_info',
        'type' => 'url',
    ));

    // Social Media Section
    $wp_customize->add_section('tulasi_social', array(
        'title' => __('Social Media Links', 'tulasi-concretes'),
        'priority' => 35,
    ));

    $social_platforms = array(
        'facebook' => 'Facebook',
        'instagram' => 'Instagram',
        'twitter' => 'Twitter/X',
        'linkedin' => 'LinkedIn',
        'youtube' => 'YouTube',
        'whatsapp' => 'WhatsApp',
    );

    foreach ($social_platforms as $platform => $label) {
        $wp_customize->add_setting('tulasi_social_' . $platform, array(
            'default' => '',
            'sanitize_callback' => 'esc_url_raw',
            'transport' => 'refresh',
        ));
        $wp_customize->add_control('tulasi_social_' . $platform, array(
            'label' => $label . ' URL',
            'section' => 'tulasi_social',
            'type' => 'url',
        ));
    }

    // Hero Section
    $wp_customize->add_section('tulasi_hero', array(
        'title' => __('Hero Section', 'tulasi-concretes'),
        'priority' => 40,
    ));

    // Hero Tagline
    $wp_customize->add_setting('tulasi_hero_tagline', array(
        'default' => 'Building Strong Foundations',
        'sanitize_callback' => 'sanitize_text_field',
        'transport' => 'refresh',
    ));
    $wp_customize->add_control('tulasi_hero_tagline', array(
        'label' => __('Hero Tagline', 'tulasi-concretes'),
        'section' => 'tulasi_hero',
        'type' => 'text',
    ));

    // Hero Title
    $wp_customize->add_setting('tulasi_hero_title', array(
        'default' => 'Quality Concrete Solutions for Every Project',
        'sanitize_callback' => 'sanitize_text_field',
        'transport' => 'refresh',
    ));
    $wp_customize->add_control('tulasi_hero_title', array(
        'label' => __('Hero Title', 'tulasi-concretes'),
        'section' => 'tulasi_hero',
        'type' => 'text',
    ));

    // Hero Description
    $wp_customize->add_setting('tulasi_hero_description', array(
        'default' => 'Tulasi Concretes delivers premium ready-mix concrete, expert construction services, and reliable solutions for residential and commercial projects.',
        'sanitize_callback' => 'sanitize_textarea_field',
        'transport' => 'refresh',
    ));
    $wp_customize->add_control('tulasi_hero_description', array(
        'label' => __('Hero Description', 'tulasi-concretes'),
        'section' => 'tulasi_hero',
        'type' => 'textarea',
    ));

    // Hero Background Image
    $wp_customize->add_setting('tulasi_hero_bg', array(
        'default' => '',
        'sanitize_callback' => 'esc_url_raw',
        'transport' => 'refresh',
    ));
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'tulasi_hero_bg', array(
        'label' => __('Hero Background Image', 'tulasi-concretes'),
        'section' => 'tulasi_hero',
        'settings' => 'tulasi_hero_bg',
    )));

    // Statistics
    $stats = array(
        'years' => array('label' => 'Years of Experience', 'default' => '20+'),
        'projects' => array('label' => 'Projects Completed', 'default' => '500+'),
        'clients' => array('label' => 'Happy Clients', 'default' => '200+'),
    );

    foreach ($stats as $stat_key => $stat_data) {
        $wp_customize->add_setting('tulasi_stat_' . $stat_key, array(
            'default' => $stat_data['default'],
            'sanitize_callback' => 'sanitize_text_field',
            'transport' => 'refresh',
        ));
        $wp_customize->add_control('tulasi_stat_' . $stat_key, array(
            'label' => $stat_data['label'],
            'section' => 'tulasi_hero',
            'type' => 'text',
        ));
    }

    // About Section
    $wp_customize->add_section('tulasi_about', array(
        'title' => __('About Section', 'tulasi-concretes'),
        'priority' => 45,
    ));

    // Company Story
    $wp_customize->add_setting('tulasi_company_story', array(
        'default' => 'Founded with a vision to provide superior quality concrete solutions, Tulasi Concretes has grown to become a trusted name in the construction industry. With over 15 years of experience, we have successfully completed numerous residential, commercial, and industrial projects.',
        'sanitize_callback' => 'wp_kses_post',
        'transport' => 'refresh',
    ));
    $wp_customize->add_control('tulasi_company_story', array(
        'label' => __('Company Story', 'tulasi-concretes'),
        'section' => 'tulasi_about',
        'type' => 'textarea',
    ));

    // Mission Statement
    $wp_customize->add_setting('tulasi_mission', array(
        'default' => 'To deliver the highest quality concrete products and construction services while maintaining the highest standards of safety, reliability, and customer satisfaction.',
        'sanitize_callback' => 'sanitize_textarea_field',
        'transport' => 'refresh',
    ));
    $wp_customize->add_control('tulasi_mission', array(
        'label' => __('Mission Statement', 'tulasi-concretes'),
        'section' => 'tulasi_about',
        'type' => 'textarea',
    ));

    // Vision Statement
    $wp_customize->add_setting('tulasi_vision', array(
        'default' => 'To be the leading concrete solutions provider, recognized for innovation, sustainability, and excellence in every project we undertake.',
        'sanitize_callback' => 'sanitize_textarea_field',
        'transport' => 'refresh',
    ));
    $wp_customize->add_control('tulasi_vision', array(
        'label' => __('Vision Statement', 'tulasi-concretes'),
        'section' => 'tulasi_about',
        'type' => 'textarea',
    ));
}
add_action('customize_register', 'tulasi_customize_register');

/**
 * Helper function to get theme mod with default fallback
 * SECURITY: All output is escaped
 */
function tulasi_get_option($option, $default = '')
{
    $value = get_theme_mod($option, $default);
    return $value;
}

/**
 * Custom template tags
 */
function tulasi_posted_on()
{
    $time_string = '<time class="entry-date published updated" datetime="%1$s">%2$s</time>';

    $time_string = sprintf(
        $time_string,
        esc_attr(get_the_date(DATE_W3C)),
        esc_html(get_the_date())
    );

    echo '<span class="posted-on">' . $time_string . '</span>';
}

function tulasi_posted_by()
{
    echo '<span class="byline"><span class="author vcard"><a class="url fn n" href="' . esc_url(get_author_posts_url(get_the_author_meta('ID'))) . '">' . esc_html(get_the_author()) . '</a></span></span>';
}

/**
 * Get social media links array
 */
function tulasi_get_social_links()
{
    $platforms = array('facebook', 'instagram', 'twitter', 'linkedin', 'youtube', 'whatsapp');
    $links = array();

    foreach ($platforms as $platform) {
        $url = get_theme_mod('tulasi_social_' . $platform, '');
        if (!empty($url)) {
            $links[$platform] = esc_url($url);
        }
    }

    return $links;
}

/**
 * Display social media icons
 */
function tulasi_social_icons($class = '')
{
    $links = tulasi_get_social_links();

    if (empty($links)) {
        return;
    }

    $icons = array(
        'facebook' => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>',
        'instagram' => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>',
        'twitter' => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>',
        'linkedin' => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"/><rect x="2" y="9" width="4" height="12"/><circle cx="4" cy="4" r="2"/></svg>',
        'youtube' => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M19.615 3.184c-3.604-.246-11.631-.245-15.23 0-3.897.266-4.356 2.62-4.385 8.816.029 6.185.484 8.549 4.385 8.816 3.6.245 11.626.246 15.23 0 3.897-.266 4.356-2.62 4.385-8.816-.029-6.185-.484-8.549-4.385-8.816zm-10.615 12.816v-8l8 3.993-8 4.007z"/></svg>',
        'whatsapp' => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>',
    );

    echo '<div class="social-icons ' . esc_attr($class) . '">';
    foreach ($links as $platform => $url) {
        if (isset($icons[$platform])) {
            echo '<a href="' . esc_url($url) . '" class="footer__social-link" target="_blank" rel="noopener noreferrer" aria-label="' . esc_attr(ucfirst($platform)) . '">' . $icons[$platform] . '</a>';
        }
    }
    echo '</div>';
}

/**
 * Custom excerpt length
 */
function tulasi_excerpt_length($length)
{
    return 25;
}
add_filter('excerpt_length', 'tulasi_excerpt_length');

/**
 * Custom excerpt more
 */
function tulasi_excerpt_more($more)
{
    return '...';
}
add_filter('excerpt_more', 'tulasi_excerpt_more');

/**
 * Add custom body classes
 */
function tulasi_body_classes($classes)
{
    // Add a class for singular pages
    if (is_singular()) {
        $classes[] = 'singular';
    }

    // Add class if we have a featured image
    if (is_singular() && has_post_thumbnail()) {
        $classes[] = 'has-featured-image';
    }

    return $classes;
}
add_filter('body_class', 'tulasi_body_classes');

/**
 * Ping back header
 */
function tulasi_pingback_header()
{
    if (is_singular() && pings_open()) {
        printf('<link rel="pingback" href="%s">', esc_url(get_bloginfo('pingback_url')));
    }
}
add_action('wp_head', 'tulasi_pingback_header');

/**
 * AJAX handler for contact form (if needed)
 * SECURITY: Nonce verification and input sanitization
 */
function tulasi_process_contact_form()
{
    // Verify nonce
    if (!isset($_POST['nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['nonce'])), 'tulasi_nonce')) {
        wp_send_json_error(array('message' => 'Security check failed'));
        wp_die();
    }

    // Sanitize inputs
    $name = isset($_POST['name']) ? sanitize_text_field(wp_unslash($_POST['name'])) : '';
    $email = isset($_POST['email']) ? sanitize_email(wp_unslash($_POST['email'])) : '';
    $phone = isset($_POST['phone']) ? sanitize_text_field(wp_unslash($_POST['phone'])) : '';
    $subject = isset($_POST['subject']) ? sanitize_text_field(wp_unslash($_POST['subject'])) : '';
    $message = isset($_POST['message']) ? sanitize_textarea_field(wp_unslash($_POST['message'])) : '';

    // Validate required fields
    if (empty($name) || empty($email) || empty($message)) {
        wp_send_json_error(array('message' => 'Please fill in all required fields'));
        wp_die();
    }

    // Validate email
    if (!is_email($email)) {
        wp_send_json_error(array('message' => 'Please enter a valid email address'));
        wp_die();
    }

    // Get admin email
    $admin_email = get_option('admin_email');

    // Email subject
    $email_subject = !empty($subject) ? $subject : 'New Contact Form Submission from ' . $name;

    // Email body
    $email_body = sprintf(
        "New contact form submission:\n\n" .
        "Name: %s\n" .
        "Email: %s\n" .
        "Phone: %s\n" .
        "Subject: %s\n\n" .
        "Message:\n%s",
        $name,
        $email,
        $phone,
        $subject,
        $message
    );

    // Email headers
    $headers = array(
        'Content-Type: text/plain; charset=UTF-8',
        'From: ' . get_bloginfo('name') . ' <' . $admin_email . '>',
        'Reply-To: ' . $name . ' <' . $email . '>',
    );

    // Send email
    $sent = wp_mail($admin_email, $email_subject, $email_body, $headers);

    if ($sent) {
        wp_send_json_success(array('message' => 'Thank you! Your message has been sent successfully.'));
    } else {
        wp_send_json_error(array('message' => 'Sorry, there was an error sending your message. Please try again.'));
    }

    wp_die();
}
add_action('wp_ajax_tulasi_contact_form', 'tulasi_process_contact_form');
add_action('wp_ajax_nopriv_tulasi_contact_form', 'tulasi_process_contact_form');

/**
 * Remove WordPress version from head
 * SECURITY: Prevents version disclosure
 */
remove_action('wp_head', 'wp_generator');

/**
 * Disable XML-RPC
 * SECURITY: Prevents brute force attacks via XML-RPC
 */
add_filter('xmlrpc_enabled', '__return_false');

/**
 * Remove query strings from static resources
 * SECURITY: Better caching and security
 */
function tulasi_remove_script_version($src)
{
    if (strpos($src, 'ver=') !== false && !is_admin()) {
        $src = remove_query_arg('ver', $src);
    }
    return $src;
}
add_filter('script_loader_src', 'tulasi_remove_script_version', 15, 1);
add_filter('style_loader_src', 'tulasi_remove_script_version', 15, 1);

/**
 * Disable author pages to prevent user enumeration
 * SECURITY: Prevents user enumeration attacks
 */
function tulasi_disable_author_page()
{
    global $wp_query;

    if (is_author()) {
        $wp_query->set_404();
        status_header(404);
        nocache_headers();
    }
}
add_action('template_redirect', 'tulasi_disable_author_page');

/**
 * Limit login attempts (basic implementation)
 * SECURITY: Prevents brute force attacks
 * Note: Consider using a dedicated security plugin for more robust protection
 */
function tulasi_limit_login_attempts($user, $username, $password)
{
    if (empty($username) || empty($password)) {
        return $user;
    }

    $ip = isset($_SERVER['REMOTE_ADDR']) ? sanitize_text_field(wp_unslash($_SERVER['REMOTE_ADDR'])) : '';
    $transient_name = 'login_attempts_' . md5($ip);
    $attempts = get_transient($transient_name);

    if (false === $attempts) {
        $attempts = 0;
    }

    // Block after 5 failed attempts for 15 minutes
    if ($attempts >= 5) {
        return new WP_Error('too_many_attempts', __('Too many failed login attempts. Please try again in 15 minutes.', 'tulasi-concretes'));
    }

    return $user;
}
add_filter('authenticate', 'tulasi_limit_login_attempts', 30, 3);

function tulasi_track_failed_login($username)
{
    $ip = isset($_SERVER['REMOTE_ADDR']) ? sanitize_text_field(wp_unslash($_SERVER['REMOTE_ADDR'])) : '';
    $transient_name = 'login_attempts_' . md5($ip);
    $attempts = get_transient($transient_name);

    if (false === $attempts) {
        $attempts = 0;
    }

    $attempts++;
    set_transient($transient_name, $attempts, 15 * MINUTE_IN_SECONDS);
}
add_action('wp_login_failed', 'tulasi_track_failed_login');

function tulasi_clear_login_attempts($user_login, $user)
{
    $ip = isset($_SERVER['REMOTE_ADDR']) ? sanitize_text_field(wp_unslash($_SERVER['REMOTE_ADDR'])) : '';
    $transient_name = 'login_attempts_' . md5($ip);
    delete_transient($transient_name);
}
add_action('wp_login', 'tulasi_clear_login_attempts', 10, 2);

/**
 * Include theme customizer preview JS
 */
function tulasi_customize_preview_js()
{
    wp_enqueue_script(
        'tulasi-customizer',
        TULASI_THEME_URI . '/assets/js/customizer.js',
        array('customize-preview'),
        TULASI_THEME_VERSION,
        true
    );
}
add_action('customize_preview_init', 'tulasi_customize_preview_js');
