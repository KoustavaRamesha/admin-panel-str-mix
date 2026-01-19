<?php
/**
 * Archive Template for Projects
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
            <span class="section__subtitle">
                <?php esc_html_e('Our Portfolio', 'tulasi-concretes'); ?>
            </span>
            <h1 class="page-header__title" style="color: var(--color-white);">
                <?php
                if (is_tax('project_category')) {
                    single_term_title();
                } else {
                    esc_html_e('All Projects', 'tulasi-concretes');
                }
                ?>
            </h1>
            <?php if (is_tax('project_category') && term_description()): ?>
                <p style="color: rgba(255,255,255,0.8); max-width: 600px; margin: 0 auto;">
                    <?php echo esc_html(term_description()); ?>
                </p>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Projects Archive -->
<section class="section">
    <div class="container">

        <!-- Filter Buttons -->
        <?php if (!empty($project_categories) && !is_wp_error($project_categories) && !is_tax('project_category')): ?>
            <div class="gallery-filters">
                <a href="<?php echo esc_url(get_post_type_archive_link('project')); ?>"
                    class="gallery-filter <?php echo !is_tax() ? 'active' : ''; ?>">
                    <?php esc_html_e('All Projects', 'tulasi-concretes'); ?>
                </a>
                <?php foreach ($project_categories as $category): ?>
                    <a href="<?php echo esc_url(get_term_link($category)); ?>"
                        class="gallery-filter <?php echo is_tax('project_category', $category->term_id) ? 'active' : ''; ?>">
                        <?php echo esc_html($category->name); ?>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if (have_posts()): ?>
            <div class="gallery-grid">
                <?php
                while (have_posts()):
                    the_post();
                    $categories = get_the_terms(get_the_ID(), 'project_category');
                    $category_name = (!empty($categories) && !is_wp_error($categories)) ? $categories[0]->name : '';
                    $location = get_post_meta(get_the_ID(), '_project_location', true);
                    ?>
                    <div class="gallery-item project-card">
                        <?php if (has_post_thumbnail()): ?>
                            <?php the_post_thumbnail('tulasi-project', array('class' => 'project-card__image')); ?>
                        <?php else: ?>
                            <div class="project-card__image"
                                style="background: linear-gradient(135deg, var(--color-secondary) 0%, var(--color-dark) 100%); width: 100%; height: 100%;">
                            </div>
                        <?php endif; ?>

                        <div class="project-card__overlay">
                            <?php if ($category_name): ?>
                                <span class="project-card__category">
                                    <?php echo esc_html($category_name); ?>
                                </span>
                            <?php endif; ?>
                            <h3 class="project-card__title">
                                <?php the_title(); ?>
                            </h3>
                            <p class="project-card__description">
                                <?php echo esc_html($location); ?>
                            </p>
                        </div>

                        <a href="<?php the_permalink(); ?>" class="project-card__link"
                            style="position: absolute; inset: 0; z-index: 5;"></a>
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
                    <?php esc_html_e('No Projects Found', 'tulasi-concretes'); ?>
                </h2>
                <p style="color: var(--color-secondary-light);">
                    <?php esc_html_e('Projects will be displayed here once added.', 'tulasi-concretes'); ?>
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
                <?php esc_html_e('Have a Project in Mind?', 'tulasi-concretes'); ?>
            </h2>
            <p class="cta-section__description">
                <?php esc_html_e('Let us help you turn your vision into reality.', 'tulasi-concretes'); ?>
            </p>
            <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="btn btn--secondary btn--lg">
                <?php esc_html_e('Start Your Project', 'tulasi-concretes'); ?>
            </a>
        </div>
    </div>
</section>

<?php get_footer(); ?>