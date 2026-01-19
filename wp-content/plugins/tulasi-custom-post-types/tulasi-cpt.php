<?php
/**
 * Plugin Name: Tulasi Custom Post Types
 * Plugin URI: https://tulasiconcretes.com
 * Description: Custom post types for Tulasi Concretes - Services, Projects, Testimonials, and Team Members
 * Version: 1.0.0
 * Author: Tulasi Concretes
 * License: GPL v2 or later
 * Text Domain: tulasi-cpt
 *
 * SECURITY NOTES:
 * - All user inputs are sanitized using WordPress sanitization functions
 * - Nonces are used for all form submissions
 * - Capability checks are performed for all admin operations
 * - Direct file access is prevented
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Register Custom Post Types
 */
function tulasi_register_post_types()
{

    // =====================================================
    // SERVICES Custom Post Type
    // =====================================================
    $service_labels = array(
        'name' => _x('Services', 'Post Type General Name', 'tulasi-cpt'),
        'singular_name' => _x('Service', 'Post Type Singular Name', 'tulasi-cpt'),
        'menu_name' => __('Services', 'tulasi-cpt'),
        'name_admin_bar' => __('Service', 'tulasi-cpt'),
        'archives' => __('Service Archives', 'tulasi-cpt'),
        'attributes' => __('Service Attributes', 'tulasi-cpt'),
        'parent_item_colon' => __('Parent Service:', 'tulasi-cpt'),
        'all_items' => __('All Services', 'tulasi-cpt'),
        'add_new_item' => __('Add New Service', 'tulasi-cpt'),
        'add_new' => __('Add New', 'tulasi-cpt'),
        'new_item' => __('New Service', 'tulasi-cpt'),
        'edit_item' => __('Edit Service', 'tulasi-cpt'),
        'update_item' => __('Update Service', 'tulasi-cpt'),
        'view_item' => __('View Service', 'tulasi-cpt'),
        'view_items' => __('View Services', 'tulasi-cpt'),
        'search_items' => __('Search Service', 'tulasi-cpt'),
        'not_found' => __('Not found', 'tulasi-cpt'),
        'not_found_in_trash' => __('Not found in Trash', 'tulasi-cpt'),
        'featured_image' => __('Service Image', 'tulasi-cpt'),
        'set_featured_image' => __('Set service image', 'tulasi-cpt'),
        'remove_featured_image' => __('Remove service image', 'tulasi-cpt'),
        'use_featured_image' => __('Use as service image', 'tulasi-cpt'),
    );

    $service_args = array(
        'label' => __('Service', 'tulasi-cpt'),
        'description' => __('Concrete services offered by Tulasi Concretes', 'tulasi-cpt'),
        'labels' => $service_labels,
        'supports' => array('title', 'editor', 'thumbnail', 'excerpt', 'page-attributes'),
        'hierarchical' => false,
        'public' => true,
        'show_ui' => true,
        'show_in_menu' => true,
        'menu_position' => 5,
        'menu_icon' => 'dashicons-hammer',
        'show_in_admin_bar' => true,
        'show_in_nav_menus' => true,
        'can_export' => true,
        'has_archive' => 'services',
        'exclude_from_search' => false,
        'publicly_queryable' => true,
        'capability_type' => 'post',
        'show_in_rest' => true,
        'rewrite' => array('slug' => 'service', 'with_front' => false),
    );

    register_post_type('service', $service_args);

    // =====================================================
    // PROJECTS Custom Post Type
    // =====================================================
    $project_labels = array(
        'name' => _x('Projects', 'Post Type General Name', 'tulasi-cpt'),
        'singular_name' => _x('Project', 'Post Type Singular Name', 'tulasi-cpt'),
        'menu_name' => __('Projects', 'tulasi-cpt'),
        'name_admin_bar' => __('Project', 'tulasi-cpt'),
        'archives' => __('Project Archives', 'tulasi-cpt'),
        'attributes' => __('Project Attributes', 'tulasi-cpt'),
        'parent_item_colon' => __('Parent Project:', 'tulasi-cpt'),
        'all_items' => __('All Projects', 'tulasi-cpt'),
        'add_new_item' => __('Add New Project', 'tulasi-cpt'),
        'add_new' => __('Add New', 'tulasi-cpt'),
        'new_item' => __('New Project', 'tulasi-cpt'),
        'edit_item' => __('Edit Project', 'tulasi-cpt'),
        'update_item' => __('Update Project', 'tulasi-cpt'),
        'view_item' => __('View Project', 'tulasi-cpt'),
        'view_items' => __('View Projects', 'tulasi-cpt'),
        'search_items' => __('Search Project', 'tulasi-cpt'),
        'not_found' => __('Not found', 'tulasi-cpt'),
        'not_found_in_trash' => __('Not found in Trash', 'tulasi-cpt'),
        'featured_image' => __('Project Image', 'tulasi-cpt'),
        'set_featured_image' => __('Set project image', 'tulasi-cpt'),
        'remove_featured_image' => __('Remove project image', 'tulasi-cpt'),
        'use_featured_image' => __('Use as project image', 'tulasi-cpt'),
    );

    $project_args = array(
        'label' => __('Project', 'tulasi-cpt'),
        'description' => __('Completed projects by Tulasi Concretes', 'tulasi-cpt'),
        'labels' => $project_labels,
        'supports' => array('title', 'editor', 'thumbnail', 'excerpt'),
        'hierarchical' => false,
        'public' => true,
        'show_ui' => true,
        'show_in_menu' => true,
        'menu_position' => 6,
        'menu_icon' => 'dashicons-building',
        'show_in_admin_bar' => true,
        'show_in_nav_menus' => true,
        'can_export' => true,
        'has_archive' => 'projects',
        'exclude_from_search' => false,
        'publicly_queryable' => true,
        'capability_type' => 'post',
        'show_in_rest' => true,
        'rewrite' => array('slug' => 'project', 'with_front' => false),
    );

    register_post_type('project', $project_args);

    // =====================================================
    // TESTIMONIALS Custom Post Type
    // =====================================================
    $testimonial_labels = array(
        'name' => _x('Testimonials', 'Post Type General Name', 'tulasi-cpt'),
        'singular_name' => _x('Testimonial', 'Post Type Singular Name', 'tulasi-cpt'),
        'menu_name' => __('Testimonials', 'tulasi-cpt'),
        'name_admin_bar' => __('Testimonial', 'tulasi-cpt'),
        'archives' => __('Testimonial Archives', 'tulasi-cpt'),
        'all_items' => __('All Testimonials', 'tulasi-cpt'),
        'add_new_item' => __('Add New Testimonial', 'tulasi-cpt'),
        'add_new' => __('Add New', 'tulasi-cpt'),
        'new_item' => __('New Testimonial', 'tulasi-cpt'),
        'edit_item' => __('Edit Testimonial', 'tulasi-cpt'),
        'update_item' => __('Update Testimonial', 'tulasi-cpt'),
        'view_item' => __('View Testimonial', 'tulasi-cpt'),
        'search_items' => __('Search Testimonials', 'tulasi-cpt'),
        'not_found' => __('Not found', 'tulasi-cpt'),
        'not_found_in_trash' => __('Not found in Trash', 'tulasi-cpt'),
        'featured_image' => __('Client Photo', 'tulasi-cpt'),
        'set_featured_image' => __('Set client photo', 'tulasi-cpt'),
        'remove_featured_image' => __('Remove client photo', 'tulasi-cpt'),
        'use_featured_image' => __('Use as client photo', 'tulasi-cpt'),
    );

    $testimonial_args = array(
        'label' => __('Testimonial', 'tulasi-cpt'),
        'description' => __('Client testimonials', 'tulasi-cpt'),
        'labels' => $testimonial_labels,
        'supports' => array('title', 'editor', 'thumbnail'),
        'hierarchical' => false,
        'public' => false,
        'show_ui' => true,
        'show_in_menu' => true,
        'menu_position' => 7,
        'menu_icon' => 'dashicons-format-quote',
        'show_in_admin_bar' => true,
        'show_in_nav_menus' => false,
        'can_export' => true,
        'has_archive' => false,
        'exclude_from_search' => true,
        'publicly_queryable' => false,
        'capability_type' => 'post',
        'show_in_rest' => true,
    );

    register_post_type('testimonial', $testimonial_args);

    // =====================================================
    // TEAM MEMBERS Custom Post Type
    // =====================================================
    $team_labels = array(
        'name' => _x('Team Members', 'Post Type General Name', 'tulasi-cpt'),
        'singular_name' => _x('Team Member', 'Post Type Singular Name', 'tulasi-cpt'),
        'menu_name' => __('Team', 'tulasi-cpt'),
        'name_admin_bar' => __('Team Member', 'tulasi-cpt'),
        'archives' => __('Team Archives', 'tulasi-cpt'),
        'all_items' => __('All Team Members', 'tulasi-cpt'),
        'add_new_item' => __('Add New Team Member', 'tulasi-cpt'),
        'add_new' => __('Add New', 'tulasi-cpt'),
        'new_item' => __('New Team Member', 'tulasi-cpt'),
        'edit_item' => __('Edit Team Member', 'tulasi-cpt'),
        'update_item' => __('Update Team Member', 'tulasi-cpt'),
        'view_item' => __('View Team Member', 'tulasi-cpt'),
        'search_items' => __('Search Team Members', 'tulasi-cpt'),
        'not_found' => __('Not found', 'tulasi-cpt'),
        'not_found_in_trash' => __('Not found in Trash', 'tulasi-cpt'),
        'featured_image' => __('Team Member Photo', 'tulasi-cpt'),
        'set_featured_image' => __('Set team member photo', 'tulasi-cpt'),
        'remove_featured_image' => __('Remove team member photo', 'tulasi-cpt'),
        'use_featured_image' => __('Use as team member photo', 'tulasi-cpt'),
    );

    $team_args = array(
        'label' => __('Team Member', 'tulasi-cpt'),
        'description' => __('Team members at Tulasi Concretes', 'tulasi-cpt'),
        'labels' => $team_labels,
        'supports' => array('title', 'editor', 'thumbnail', 'page-attributes'),
        'hierarchical' => false,
        'public' => false,
        'show_ui' => true,
        'show_in_menu' => true,
        'menu_position' => 8,
        'menu_icon' => 'dashicons-groups',
        'show_in_admin_bar' => true,
        'show_in_nav_menus' => false,
        'can_export' => true,
        'has_archive' => false,
        'exclude_from_search' => true,
        'publicly_queryable' => false,
        'capability_type' => 'post',
        'show_in_rest' => true,
    );

    register_post_type('team_member', $team_args);
}
add_action('init', 'tulasi_register_post_types', 0);

/**
 * Register Custom Taxonomies
 */
function tulasi_register_taxonomies()
{

    // Project Categories
    $project_cat_labels = array(
        'name' => _x('Project Categories', 'Taxonomy General Name', 'tulasi-cpt'),
        'singular_name' => _x('Project Category', 'Taxonomy Singular Name', 'tulasi-cpt'),
        'menu_name' => __('Categories', 'tulasi-cpt'),
        'all_items' => __('All Categories', 'tulasi-cpt'),
        'parent_item' => __('Parent Category', 'tulasi-cpt'),
        'parent_item_colon' => __('Parent Category:', 'tulasi-cpt'),
        'new_item_name' => __('New Category Name', 'tulasi-cpt'),
        'add_new_item' => __('Add New Category', 'tulasi-cpt'),
        'edit_item' => __('Edit Category', 'tulasi-cpt'),
        'update_item' => __('Update Category', 'tulasi-cpt'),
        'view_item' => __('View Category', 'tulasi-cpt'),
        'separate_items_with_commas' => __('Separate categories with commas', 'tulasi-cpt'),
        'add_or_remove_items' => __('Add or remove categories', 'tulasi-cpt'),
        'choose_from_most_used' => __('Choose from the most used', 'tulasi-cpt'),
        'popular_items' => __('Popular Categories', 'tulasi-cpt'),
        'search_items' => __('Search Categories', 'tulasi-cpt'),
        'not_found' => __('Not Found', 'tulasi-cpt'),
    );

    $project_cat_args = array(
        'labels' => $project_cat_labels,
        'hierarchical' => true,
        'public' => true,
        'show_ui' => true,
        'show_admin_column' => true,
        'show_in_nav_menus' => true,
        'show_tagcloud' => false,
        'show_in_rest' => true,
        'rewrite' => array('slug' => 'project-category'),
    );

    register_taxonomy('project_category', array('project'), $project_cat_args);

    // Service Categories
    $service_cat_labels = array(
        'name' => _x('Service Categories', 'Taxonomy General Name', 'tulasi-cpt'),
        'singular_name' => _x('Service Category', 'Taxonomy Singular Name', 'tulasi-cpt'),
        'menu_name' => __('Categories', 'tulasi-cpt'),
        'all_items' => __('All Categories', 'tulasi-cpt'),
        'add_new_item' => __('Add New Category', 'tulasi-cpt'),
        'edit_item' => __('Edit Category', 'tulasi-cpt'),
        'update_item' => __('Update Category', 'tulasi-cpt'),
        'search_items' => __('Search Categories', 'tulasi-cpt'),
        'not_found' => __('Not Found', 'tulasi-cpt'),
    );

    $service_cat_args = array(
        'labels' => $service_cat_labels,
        'hierarchical' => true,
        'public' => true,
        'show_ui' => true,
        'show_admin_column' => true,
        'show_in_nav_menus' => true,
        'show_tagcloud' => false,
        'show_in_rest' => true,
        'rewrite' => array('slug' => 'service-category'),
    );

    register_taxonomy('service_category', array('service'), $service_cat_args);
}
add_action('init', 'tulasi_register_taxonomies', 0);

/**
 * Add Meta Boxes for Custom Fields
 */
function tulasi_add_meta_boxes()
{
    // Service Meta Box
    add_meta_box(
        'tulasi_service_details',
        __('Service Details', 'tulasi-cpt'),
        'tulasi_service_meta_box_callback',
        'service',
        'normal',
        'high'
    );

    // Project Meta Box
    add_meta_box(
        'tulasi_project_details',
        __('Project Details', 'tulasi-cpt'),
        'tulasi_project_meta_box_callback',
        'project',
        'normal',
        'high'
    );

    // Testimonial Meta Box
    add_meta_box(
        'tulasi_testimonial_details',
        __('Testimonial Details', 'tulasi-cpt'),
        'tulasi_testimonial_meta_box_callback',
        'testimonial',
        'normal',
        'high'
    );

    // Team Member Meta Box
    add_meta_box(
        'tulasi_team_details',
        __('Team Member Details', 'tulasi-cpt'),
        'tulasi_team_meta_box_callback',
        'team_member',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'tulasi_add_meta_boxes');

/**
 * Service Meta Box Callback
 * SECURITY: Nonce field added, all outputs escaped
 */
function tulasi_service_meta_box_callback($post)
{
    wp_nonce_field('tulasi_service_meta_box', 'tulasi_service_meta_box_nonce');

    $icon = get_post_meta($post->ID, '_service_icon', true);
    $short_desc = get_post_meta($post->ID, '_service_short_desc', true);
    ?>
    <table class="form-table">
        <tr>
            <th><label for="service_icon">
                    <?php esc_html_e('Service Icon (Emoji or Icon Class)', 'tulasi-cpt'); ?>
                </label></th>
            <td>
                <input type="text" id="service_icon" name="service_icon" value="<?php echo esc_attr($icon); ?>"
                    class="regular-text">
                <p class="description">
                    <?php esc_html_e('Enter an emoji (e.g., 🏗️) or icon class', 'tulasi-cpt'); ?>
                </p>
            </td>
        </tr>
        <tr>
            <th><label for="service_short_desc">
                    <?php esc_html_e('Short Description', 'tulasi-cpt'); ?>
                </label></th>
            <td>
                <textarea id="service_short_desc" name="service_short_desc" rows="3"
                    class="large-text"><?php echo esc_textarea($short_desc); ?></textarea>
                <p class="description">
                    <?php esc_html_e('Brief description for service cards (max 150 characters)', 'tulasi-cpt'); ?>
                </p>
            </td>
        </tr>
    </table>
    <?php
}

/**
 * Project Meta Box Callback
 * SECURITY: Nonce field added, all outputs escaped
 */
function tulasi_project_meta_box_callback($post)
{
    wp_nonce_field('tulasi_project_meta_box', 'tulasi_project_meta_box_nonce');

    $client = get_post_meta($post->ID, '_project_client', true);
    $location = get_post_meta($post->ID, '_project_location', true);
    $date = get_post_meta($post->ID, '_project_date', true);
    $featured = get_post_meta($post->ID, '_project_featured', true);
    $gallery = get_post_meta($post->ID, '_project_gallery', true);
    $video = get_post_meta($post->ID, '_project_video', true);
    ?>
    <table class="form-table">
        <tr>
            <th><label for="project_client">
                    <?php esc_html_e('Client Name', 'tulasi-cpt'); ?>
                </label></th>
            <td><input type="text" id="project_client" name="project_client" value="<?php echo esc_attr($client); ?>"
                    class="regular-text"></td>
        </tr>
        <tr>
            <th><label for="project_location">
                    <?php esc_html_e('Project Location', 'tulasi-cpt'); ?>
                </label></th>
            <td><input type="text" id="project_location" name="project_location"
                    value="<?php echo esc_attr($location); ?>" class="regular-text"></td>
        </tr>
        <tr>
            <th><label for="project_date">
                    <?php esc_html_e('Completion Date', 'tulasi-cpt'); ?>
                </label></th>
            <td><input type="date" id="project_date" name="project_date" value="<?php echo esc_attr($date); ?>"></td>
        </tr>
        <tr>
            <th><label for="project_featured">
                    <?php esc_html_e('Featured Project', 'tulasi-cpt'); ?>
                </label></th>
            <td>
                <input type="checkbox" id="project_featured" name="project_featured" value="1" <?php checked($featured, '1'); ?>>
                <label for="project_featured">
                    <?php esc_html_e('Display on homepage', 'tulasi-cpt'); ?>
                </label>
            </td>
        </tr>
        <tr>
            <th><label for="project_video">
                    <?php esc_html_e('Video URL', 'tulasi-cpt'); ?>
                </label></th>
            <td>
                <input type="url" id="project_video" name="project_video" value="<?php echo esc_url($video); ?>"
                    class="large-text">
                <p class="description">
                    <?php esc_html_e('YouTube or Vimeo URL (optional)', 'tulasi-cpt'); ?>
                </p>
            </td>
        </tr>
        <tr>
            <th><label for="project_gallery">
                    <?php esc_html_e('Gallery Images', 'tulasi-cpt'); ?>
                </label></th>
            <td>
                <input type="hidden" id="project_gallery" name="project_gallery"
                    value="<?php echo esc_attr($gallery); ?>">
                <button type="button" class="button" id="upload_gallery_button">
                    <?php esc_html_e('Add Gallery Images', 'tulasi-cpt'); ?>
                </button>
                <div id="gallery_preview" style="margin-top: 10px;">
                    <?php
                    if (!empty($gallery)) {
                        $image_ids = explode(',', $gallery);
                        foreach ($image_ids as $image_id) {
                            $image_url = wp_get_attachment_image_url(intval($image_id), 'thumbnail');
                            if ($image_url) {
                                echo '<img src="' . esc_url($image_url) . '" style="width: 80px; height: 80px; object-fit: cover; margin-right: 5px; margin-bottom: 5px;">';
                            }
                        }
                    }
                    ?>
                </div>
            </td>
        </tr>
    </table>
    <?php
}

/**
 * Testimonial Meta Box Callback
 * SECURITY: Nonce field added, all outputs escaped
 */
function tulasi_testimonial_meta_box_callback($post)
{
    wp_nonce_field('tulasi_testimonial_meta_box', 'tulasi_testimonial_meta_box_nonce');

    $client_name = get_post_meta($post->ID, '_testimonial_client_name', true);
    $company = get_post_meta($post->ID, '_testimonial_company', true);
    $rating = get_post_meta($post->ID, '_testimonial_rating', true) ?: 5;
    ?>
    <table class="form-table">
        <tr>
            <th><label for="testimonial_client_name">
                    <?php esc_html_e('Client Name', 'tulasi-cpt'); ?>
                </label></th>
            <td><input type="text" id="testimonial_client_name" name="testimonial_client_name"
                    value="<?php echo esc_attr($client_name); ?>" class="regular-text"></td>
        </tr>
        <tr>
            <th><label for="testimonial_company">
                    <?php esc_html_e('Company/Position', 'tulasi-cpt'); ?>
                </label></th>
            <td><input type="text" id="testimonial_company" name="testimonial_company"
                    value="<?php echo esc_attr($company); ?>" class="regular-text"></td>
        </tr>
        <tr>
            <th><label for="testimonial_rating">
                    <?php esc_html_e('Rating', 'tulasi-cpt'); ?>
                </label></th>
            <td>
                <select id="testimonial_rating" name="testimonial_rating">
                    <?php for ($i = 1; $i <= 5; $i++): ?>
                        <option value="<?php echo esc_attr($i); ?>" <?php selected($rating, $i); ?>>
                            <?php echo esc_html($i); ?>
                            <?php esc_html_e('Stars', 'tulasi-cpt'); ?>
                        </option>
                    <?php endfor; ?>
                </select>
            </td>
        </tr>
    </table>
    <p class="description">
        <?php esc_html_e('Enter the testimonial text in the main editor above.', 'tulasi-cpt'); ?>
    </p>
    <?php
}

/**
 * Team Member Meta Box Callback
 * SECURITY: Nonce field added, all outputs escaped
 */
function tulasi_team_meta_box_callback($post)
{
    wp_nonce_field('tulasi_team_meta_box', 'tulasi_team_meta_box_nonce');

    $position = get_post_meta($post->ID, '_team_position', true);
    $linkedin = get_post_meta($post->ID, '_team_linkedin', true);
    $twitter = get_post_meta($post->ID, '_team_twitter', true);
    $email = get_post_meta($post->ID, '_team_email', true);
    ?>
    <table class="form-table">
        <tr>
            <th><label for="team_position">
                    <?php esc_html_e('Position/Role', 'tulasi-cpt'); ?>
                </label></th>
            <td><input type="text" id="team_position" name="team_position" value="<?php echo esc_attr($position); ?>"
                    class="regular-text"></td>
        </tr>
        <tr>
            <th><label for="team_email">
                    <?php esc_html_e('Email', 'tulasi-cpt'); ?>
                </label></th>
            <td><input type="email" id="team_email" name="team_email" value="<?php echo esc_attr($email); ?>"
                    class="regular-text"></td>
        </tr>
        <tr>
            <th><label for="team_linkedin">
                    <?php esc_html_e('LinkedIn URL', 'tulasi-cpt'); ?>
                </label></th>
            <td><input type="url" id="team_linkedin" name="team_linkedin" value="<?php echo esc_url($linkedin); ?>"
                    class="large-text"></td>
        </tr>
        <tr>
            <th><label for="team_twitter">
                    <?php esc_html_e('Twitter/X URL', 'tulasi-cpt'); ?>
                </label></th>
            <td><input type="url" id="team_twitter" name="team_twitter" value="<?php echo esc_url($twitter); ?>"
                    class="large-text"></td>
        </tr>
    </table>
    <p class="description">
        <?php esc_html_e('Enter the team member bio in the main editor above.', 'tulasi-cpt'); ?>
    </p>
    <?php
}

/**
 * Save Meta Box Data
 * SECURITY: Nonce verification, capability check, and input sanitization
 */
function tulasi_save_meta_boxes($post_id)
{
    // Check autosave
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    // Check user capability
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    // Save Service Meta
    if (
        isset($_POST['tulasi_service_meta_box_nonce']) &&
        wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['tulasi_service_meta_box_nonce'])), 'tulasi_service_meta_box')
    ) {

        if (isset($_POST['service_icon'])) {
            update_post_meta($post_id, '_service_icon', sanitize_text_field(wp_unslash($_POST['service_icon'])));
        }
        if (isset($_POST['service_short_desc'])) {
            update_post_meta($post_id, '_service_short_desc', sanitize_textarea_field(wp_unslash($_POST['service_short_desc'])));
        }
    }

    // Save Project Meta
    if (
        isset($_POST['tulasi_project_meta_box_nonce']) &&
        wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['tulasi_project_meta_box_nonce'])), 'tulasi_project_meta_box')
    ) {

        if (isset($_POST['project_client'])) {
            update_post_meta($post_id, '_project_client', sanitize_text_field(wp_unslash($_POST['project_client'])));
        }
        if (isset($_POST['project_location'])) {
            update_post_meta($post_id, '_project_location', sanitize_text_field(wp_unslash($_POST['project_location'])));
        }
        if (isset($_POST['project_date'])) {
            update_post_meta($post_id, '_project_date', sanitize_text_field(wp_unslash($_POST['project_date'])));
        }
        update_post_meta($post_id, '_project_featured', isset($_POST['project_featured']) ? '1' : '0');
        if (isset($_POST['project_gallery'])) {
            update_post_meta($post_id, '_project_gallery', sanitize_text_field(wp_unslash($_POST['project_gallery'])));
        }
        if (isset($_POST['project_video'])) {
            update_post_meta($post_id, '_project_video', esc_url_raw(wp_unslash($_POST['project_video'])));
        }
    }

    // Save Testimonial Meta
    if (
        isset($_POST['tulasi_testimonial_meta_box_nonce']) &&
        wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['tulasi_testimonial_meta_box_nonce'])), 'tulasi_testimonial_meta_box')
    ) {

        if (isset($_POST['testimonial_client_name'])) {
            update_post_meta($post_id, '_testimonial_client_name', sanitize_text_field(wp_unslash($_POST['testimonial_client_name'])));
        }
        if (isset($_POST['testimonial_company'])) {
            update_post_meta($post_id, '_testimonial_company', sanitize_text_field(wp_unslash($_POST['testimonial_company'])));
        }
        if (isset($_POST['testimonial_rating'])) {
            $rating = intval($_POST['testimonial_rating']);
            $rating = max(1, min(5, $rating)); // Ensure between 1-5
            update_post_meta($post_id, '_testimonial_rating', $rating);
        }
    }

    // Save Team Member Meta
    if (
        isset($_POST['tulasi_team_meta_box_nonce']) &&
        wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['tulasi_team_meta_box_nonce'])), 'tulasi_team_meta_box')
    ) {

        if (isset($_POST['team_position'])) {
            update_post_meta($post_id, '_team_position', sanitize_text_field(wp_unslash($_POST['team_position'])));
        }
        if (isset($_POST['team_email'])) {
            update_post_meta($post_id, '_team_email', sanitize_email(wp_unslash($_POST['team_email'])));
        }
        if (isset($_POST['team_linkedin'])) {
            update_post_meta($post_id, '_team_linkedin', esc_url_raw(wp_unslash($_POST['team_linkedin'])));
        }
        if (isset($_POST['team_twitter'])) {
            update_post_meta($post_id, '_team_twitter', esc_url_raw(wp_unslash($_POST['team_twitter'])));
        }
    }
}
add_action('save_post', 'tulasi_save_meta_boxes');

/**
 * Flush rewrite rules on activation
 */
function tulasi_cpt_activation()
{
    tulasi_register_post_types();
    tulasi_register_taxonomies();
    flush_rewrite_rules();
}
register_activation_hook(__FILE__, 'tulasi_cpt_activation');

/**
 * Flush rewrite rules on deactivation
 */
function tulasi_cpt_deactivation()
{
    flush_rewrite_rules();
}
register_deactivation_hook(__FILE__, 'tulasi_cpt_deactivation');

/**
 * Add admin columns for custom post types
 */
function tulasi_add_admin_columns($columns)
{
    $new_columns = array();
    foreach ($columns as $key => $value) {
        $new_columns[$key] = $value;
        if ('title' === $key) {
            $new_columns['thumbnail'] = __('Image', 'tulasi-cpt');
        }
    }
    return $new_columns;
}
add_filter('manage_service_posts_columns', 'tulasi_add_admin_columns');
add_filter('manage_project_posts_columns', 'tulasi_add_admin_columns');
add_filter('manage_testimonial_posts_columns', 'tulasi_add_admin_columns');
add_filter('manage_team_member_posts_columns', 'tulasi_add_admin_columns');

/**
 * Populate admin columns
 */
function tulasi_populate_admin_columns($column, $post_id)
{
    if ('thumbnail' === $column) {
        if (has_post_thumbnail($post_id)) {
            echo get_the_post_thumbnail($post_id, array(50, 50));
        } else {
            echo '<span style="color: #999;">' . esc_html__('No image', 'tulasi-cpt') . '</span>';
        }
    }
}
add_action('manage_service_posts_custom_column', 'tulasi_populate_admin_columns', 10, 2);
add_action('manage_project_posts_custom_column', 'tulasi_populate_admin_columns', 10, 2);
add_action('manage_testimonial_posts_custom_column', 'tulasi_populate_admin_columns', 10, 2);
add_action('manage_team_member_posts_custom_column', 'tulasi_populate_admin_columns', 10, 2);
