<?php
/**
 * The main template file (fallback)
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
            <h1 class="page-header__title" style="color: var(--color-white);">
                <?php
                if (is_home() && !is_front_page()) {
                    single_post_title();
                } elseif (is_archive()) {
                    the_archive_title();
                } elseif (is_search()) {
                    printf(esc_html__('Search Results for: %s', 'tulasi-concretes'), '<span>' . get_search_query() . '</span>');
                } else {
                    esc_html_e('Latest Posts', 'tulasi-concretes');
                }
                ?>
            </h1>
            <?php if (is_archive()): ?>
                <p style="color: rgba(255,255,255,0.8);">
                    <?php the_archive_description(); ?>
                </p>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Content -->
<section class="section">
    <div class="container">
        <?php if (have_posts()): ?>
            <div class="grid grid--3">
                <?php
                while (have_posts()):
                    the_post();
                    ?>
                    <article class="service-card">
                        <?php if (has_post_thumbnail()): ?>
                            <a href="<?php the_permalink(); ?>"
                                style="display: block; margin: calc(var(--space-2xl) * -1); margin-bottom: var(--space-lg); border-radius: var(--radius-lg) var(--radius-lg) 0 0; overflow: hidden;">
                                <?php the_post_thumbnail('tulasi-service', array('style' => 'width: 100%; height: 200px; object-fit: cover;')); ?>
                            </a>
                        <?php endif; ?>

                        <h3 class="service-card__title">
                            <a href="<?php the_permalink(); ?>" style="color: inherit;">
                                <?php the_title(); ?>
                            </a>
                        </h3>

                        <p class="service-card__description">
                            <?php echo esc_html(wp_trim_words(get_the_excerpt(), 20, '...')); ?>
                        </p>

                        <a href="<?php the_permalink(); ?>" class="service-card__link">
                            <?php esc_html_e('Read More', 'tulasi-concretes'); ?>
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2">
                                <line x1="5" y1="12" x2="19" y2="12" />
                                <polyline points="12 5 19 12 12 19" />
                            </svg>
                        </a>
                    </article>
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
                    <?php esc_html_e('Nothing Found', 'tulasi-concretes'); ?>
                </h2>
                <p style="color: var(--color-secondary-light);">
                    <?php esc_html_e('Sorry, but nothing matched your search terms. Please try again with different keywords.', 'tulasi-concretes'); ?>
                </p>
                <a href="<?php echo esc_url(home_url('/')); ?>" class="btn btn--primary"
                    style="margin-top: var(--space-lg);">
                    <?php esc_html_e('Back to Home', 'tulasi-concretes'); ?>
                </a>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php get_footer(); ?>