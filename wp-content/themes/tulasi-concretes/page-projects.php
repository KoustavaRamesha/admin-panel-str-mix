<?php
/**
 * Template Name: Projects Page
 *
 * @package Tulasi_Concretes
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

get_header();

// Get project categories for filter
$project_categories = get_terms(array(
    'taxonomy' => 'project_category',
    'hide_empty' => true,
));
?>

<!-- Page Header -->
<section class="page-header"
    style="background: linear-gradient(135deg, var(--color-dark) 0%, var(--color-secondary-dark) 100%); padding: 150px 0 80px; margin-top: 0;">
    <div class="container">
        <div class="page-header__content text-center" style="color: var(--color-white);">
            <span class="section__subtitle"><?php esc_html_e('Our Portfolio', 'tulasi-concretes'); ?></span>
            <h1 class="page-header__title" style="color: var(--color-white);">
                <?php esc_html_e('Our Projects', 'tulasi-concretes'); ?></h1>
            <p style="color: rgba(255,255,255,0.8); max-width: 600px; margin: 0 auto;">
                <?php esc_html_e('Explore our completed projects showcasing quality workmanship and attention to detail', 'tulasi-concretes'); ?>
            </p>
        </div>
    </div>
</section>

<!-- Projects Gallery Section -->
<section class="section" id="projects-gallery">
    <div class="container">

        <!-- Filter Buttons -->
        <?php if (!empty($project_categories) && !is_wp_error($project_categories)): ?>
            <div class="gallery-filters">
                <button class="gallery-filter active"
                    data-filter="all"><?php esc_html_e('All Projects', 'tulasi-concretes'); ?></button>
                <?php foreach ($project_categories as $category): ?>
                    <button class="gallery-filter" data-filter="<?php echo esc_attr($category->slug); ?>">
                        <?php echo esc_html($category->name); ?>
                    </button>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="gallery-filters">
                <button class="gallery-filter active"
                    data-filter="all"><?php esc_html_e('All Projects', 'tulasi-concretes'); ?></button>
                <button class="gallery-filter"
                    data-filter="commercial"><?php esc_html_e('Commercial', 'tulasi-concretes'); ?></button>
                <button class="gallery-filter"
                    data-filter="residential"><?php esc_html_e('Residential', 'tulasi-concretes'); ?></button>
                <button class="gallery-filter"
                    data-filter="industrial"><?php esc_html_e('Industrial', 'tulasi-concretes'); ?></button>
                <button class="gallery-filter"
                    data-filter="infrastructure"><?php esc_html_e('Infrastructure', 'tulasi-concretes'); ?></button>
            </div>
        <?php endif; ?>

        <!-- Projects Grid -->
        <div class="gallery-grid" id="projects-grid">
            <?php
            $projects = get_posts(array(
                'post_type' => 'project',
                'posts_per_page' => -1,
                'orderby' => 'date',
                'order' => 'DESC',
            ));

            if (!empty($projects)) {
                foreach ($projects as $project) {
                    $categories = get_the_terms($project->ID, 'project_category');
                    $category_slugs = array();
                    $category_name = '';

                    if (!empty($categories) && !is_wp_error($categories)) {
                        foreach ($categories as $cat) {
                            $category_slugs[] = $cat->slug;
                        }
                        $category_name = $categories[0]->name;
                    }

                    $client = get_post_meta($project->ID, '_project_client', true);
                    $location = get_post_meta($project->ID, '_project_location', true);
                    $video = get_post_meta($project->ID, '_project_video', true);
                    ?>
                    <div class="gallery-item project-card"
                        data-category="<?php echo esc_attr(implode(' ', $category_slugs)); ?>">
                        <?php if (has_post_thumbnail($project->ID)): ?>
                            <?php echo get_the_post_thumbnail($project->ID, 'tulasi-project', array('class' => 'project-card__image')); ?>
                        <?php else: ?>
                            <div class="project-card__image"
                                style="background: linear-gradient(135deg, var(--color-secondary) 0%, var(--color-dark) 100%); width: 100%; height: 100%;">
                            </div>
                        <?php endif; ?>

                        <div class="project-card__overlay">
                            <?php if ($category_name): ?>
                                <span class="project-card__category"><?php echo esc_html($category_name); ?></span>
                            <?php endif; ?>
                            <h3 class="project-card__title"><?php echo esc_html($project->post_title); ?></h3>
                            <p class="project-card__description">
                                <?php
                                if ($location) {
                                    echo esc_html($location);
                                } else {
                                    echo esc_html(wp_trim_words($project->post_excerpt ?: $project->post_content, 15, '...'));
                                }
                                ?>
                            </p>
                            <?php if ($video): ?>
                                <span style="color: var(--color-primary); font-size: 12px;">📹
                                    <?php esc_html_e('Video Available', 'tulasi-concretes'); ?></span>
                            <?php endif; ?>
                        </div>

                        <a href="<?php echo esc_url(get_permalink($project->ID)); ?>" class="project-card__link"
                            aria-label="<?php echo esc_attr($project->post_title); ?>"
                            style="position: absolute; inset: 0; z-index: 5;"></a>
                    </div>
                    <?php
                }
                wp_reset_postdata();
            } else {
                // Default projects when no CPT entries exist
                $default_projects = array(
                    array(
                        'title' => 'Commercial Complex Foundation',
                        'category' => 'commercial',
                        'cat_name' => 'Commercial',
                        'location' => 'Mumbai, Maharashtra',
                    ),
                    array(
                        'title' => 'Residential Colony Roads',
                        'category' => 'infrastructure',
                        'cat_name' => 'Infrastructure',
                        'location' => 'Pune, Maharashtra',
                    ),
                    array(
                        'title' => 'Industrial Warehouse Floor',
                        'category' => 'industrial',
                        'cat_name' => 'Industrial',
                        'location' => 'Hyderabad, Telangana',
                    ),
                    array(
                        'title' => 'Villa Foundation Work',
                        'category' => 'residential',
                        'cat_name' => 'Residential',
                        'location' => 'Bangalore, Karnataka',
                    ),
                    array(
                        'title' => 'Shopping Mall Structure',
                        'category' => 'commercial',
                        'cat_name' => 'Commercial',
                        'location' => 'Chennai, Tamil Nadu',
                    ),
                    array(
                        'title' => 'Flyover Construction',
                        'category' => 'infrastructure',
                        'cat_name' => 'Infrastructure',
                        'location' => 'Delhi NCR',
                    ),
                );

                foreach ($default_projects as $project):
                    ?>
                    <div class="gallery-item project-card" data-category="<?php echo esc_attr($project['category']); ?>">
                        <div class="project-card__image"
                            style="background: linear-gradient(135deg, var(--color-secondary) 0%, var(--color-dark) 100%); width: 100%; height: 100%;">
                        </div>
                        <div class="project-card__overlay">
                            <span class="project-card__category"><?php echo esc_html($project['cat_name']); ?></span>
                            <h3 class="project-card__title"><?php echo esc_html($project['title']); ?></h3>
                            <p class="project-card__description"><?php echo esc_html($project['location']); ?></p>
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
            <h2 class="cta-section__title"><?php esc_html_e('Have a Project in Mind?', 'tulasi-concretes'); ?></h2>
            <p class="cta-section__description">
                <?php esc_html_e('Let us help you turn your vision into reality. Contact us for a free consultation and quote.', 'tulasi-concretes'); ?>
            </p>
            <div class="cta-section__buttons">
                <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="btn btn--secondary btn--lg">
                    <?php esc_html_e('Start Your Project', 'tulasi-concretes'); ?>
                </a>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>