<?php
/**
 * Search Results Template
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
                <?php esc_html_e('Search Results', 'tulasi-concretes'); ?>
            </span>
            <h1 class="page-header__title" style="color: var(--color-white);">
                <?php
                printf(
                    /* translators: %s: search query */
                    esc_html__('Results for: "%s"', 'tulasi-concretes'),
                    '<span style="color: var(--color-primary);">' . get_search_query() . '</span>'
                );
                ?>
            </h1>
            <p style="color: rgba(255,255,255,0.8);">
                <?php
                global $wp_query;
                printf(
                    /* translators: %d: number of results */
                    esc_html(_n('%d result found', '%d results found', $wp_query->found_posts, 'tulasi-concretes')),
                    $wp_query->found_posts
                );
                ?>
            </p>
        </div>
    </div>
</section>

<!-- Search Results -->
<section class="section">
    <div class="container">

        <!-- Search Form -->
        <div style="max-width: 600px; margin: 0 auto var(--space-3xl);">
            <form role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>"
                style="display: flex; gap: var(--space-sm);">
                <input type="search" name="s" value="<?php echo esc_attr(get_search_query()); ?>"
                    placeholder="<?php esc_attr_e('Search...', 'tulasi-concretes'); ?>"
                    style="flex: 1; padding: var(--space-md); border: 2px solid var(--color-light); border-radius: var(--radius-md); font-size: var(--text-base);">
                <button type="submit" class="btn btn--primary">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8" />
                        <path d="m21 21-4.3-4.3" />
                    </svg>
                    <?php esc_html_e('Search', 'tulasi-concretes'); ?>
                </button>
            </form>
        </div>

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
                                <?php the_post_thumbnail('tulasi-service', array('style' => 'width: 100%; height: 180px; object-fit: cover;')); ?>
                            </a>
                        <?php endif; ?>

                        <div
                            style="font-size: var(--text-xs); color: var(--color-primary); text-transform: uppercase; letter-spacing: 1px; margin-bottom: var(--space-sm);">
                            <?php echo esc_html(get_post_type_object(get_post_type())->labels->singular_name); ?>
                        </div>

                        <h3 class="service-card__title" style="font-size: var(--text-lg);">
                            <a href="<?php the_permalink(); ?>" style="color: inherit;">
                                <?php the_title(); ?>
                            </a>
                        </h3>

                        <p class="service-card__description" style="font-size: var(--text-sm);">
                            <?php echo esc_html(wp_trim_words(get_the_excerpt(), 15, '...')); ?>
                        </p>

                        <a href="<?php the_permalink(); ?>" class="service-card__link">
                            <?php esc_html_e('View Details', 'tulasi-concretes'); ?>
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
            <div class="text-center" style="padding: var(--space-3xl) 0;">
                <div style="font-size: 80px; margin-bottom: var(--space-lg);">🔍</div>
                <h2>
                    <?php esc_html_e('No Results Found', 'tulasi-concretes'); ?>
                </h2>
                <p style="color: var(--color-secondary-light); max-width: 500px; margin: 0 auto var(--space-xl);">
                    <?php esc_html_e('Sorry, no content matched your search. Please try different keywords or browse our pages below.', 'tulasi-concretes'); ?>
                </p>

                <div style="display: flex; gap: var(--space-md); justify-content: center; flex-wrap: wrap;">
                    <a href="<?php echo esc_url(home_url('/services/')); ?>" class="btn btn--primary">
                        <?php esc_html_e('Our Services', 'tulasi-concretes'); ?>
                    </a>
                    <a href="<?php echo esc_url(home_url('/projects/')); ?>" class="btn btn--secondary">
                        <?php esc_html_e('Our Projects', 'tulasi-concretes'); ?>
                    </a>
                    <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="btn btn--outline">
                        <?php esc_html_e('Contact Us', 'tulasi-concretes'); ?>
                    </a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php get_footer(); ?>