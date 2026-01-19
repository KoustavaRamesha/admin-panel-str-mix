<?php
/**
 * Single Post Template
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
    style="background: linear-gradient(135deg, var(--color-dark) 0%, var(--color-secondary-dark) 100%); padding: 150px 0 80px; margin-top: 0; position: relative;">
    <?php if (has_post_thumbnail()): ?>
        <div style="position: absolute; inset: 0; z-index: 1;">
            <?php the_post_thumbnail('tulasi-hero', array('style' => 'width: 100%; height: 100%; object-fit: cover; opacity: 0.3;')); ?>
        </div>
        <div
            style="position: absolute; inset: 0; background: linear-gradient(135deg, rgba(26, 26, 26, 0.9) 0%, rgba(74, 74, 74, 0.7) 100%); z-index: 2;">
        </div>
    <?php endif; ?>

    <div class="container" style="position: relative; z-index: 3;">
        <div class="page-header__content text-center" style="color: var(--color-white);">
            <?php
            $categories = get_the_category();
            if (!empty($categories)):
                ?>
                <span class="section__subtitle">
                    <?php echo esc_html($categories[0]->name); ?>
                </span>
            <?php endif; ?>
            <h1 class="page-header__title" style="color: var(--color-white);">
                <?php the_title(); ?>
            </h1>
            <div style="color: rgba(255,255,255,0.7); font-size: var(--text-sm);">
                <span>
                    <?php echo esc_html(get_the_date()); ?>
                </span>
                <span style="margin: 0 10px;">•</span>
                <span>
                    <?php echo esc_html(get_the_author()); ?>
                </span>
            </div>
        </div>
    </div>
</section>

<!-- Post Content -->
<section class="section">
    <div class="container">
        <div style="display: grid; grid-template-columns: 1fr 350px; gap: var(--space-3xl);">

            <!-- Main Content -->
            <article class="post-content">
                <?php
                while (have_posts()):
                    the_post();
                    ?>
                    <div class="entry-content" style="line-height: 1.8; font-size: var(--text-lg);">
                        <?php the_content(); ?>
                    </div>

                    <?php
                    // Post Tags
                    $tags = get_the_tags();
                    if (!empty($tags)):
                        ?>
                        <div
                            style="margin-top: var(--space-2xl); padding-top: var(--space-xl); border-top: 1px solid var(--color-light);">
                            <strong>
                                <?php esc_html_e('Tags:', 'tulasi-concretes'); ?>
                            </strong>
                            <?php foreach ($tags as $tag): ?>
                                <a href="<?php echo esc_url(get_tag_link($tag->term_id)); ?>"
                                    style="display: inline-block; padding: var(--space-xs) var(--space-sm); background: var(--color-light); border-radius: var(--radius-sm); margin: var(--space-xs); font-size: var(--text-sm);">
                                    <?php echo esc_html($tag->name); ?>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <!-- Author Bio -->
                    <div
                        style="margin-top: var(--space-2xl); padding: var(--space-xl); background: var(--color-light); border-radius: var(--radius-lg);">
                        <div style="display: flex; gap: var(--space-lg); align-items: center;">
                            <?php echo get_avatar(get_the_author_meta('ID'), 80, '', '', array('style' => 'border-radius: 50%;')); ?>
                            <div>
                                <h4 style="margin-bottom: var(--space-xs);">
                                    <?php the_author(); ?>
                                </h4>
                                <?php if (get_the_author_meta('description')): ?>
                                    <p style="margin: 0; color: var(--color-secondary-light); font-size: var(--text-sm);">
                                        <?php echo esc_html(get_the_author_meta('description')); ?>
                                    </p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Post Navigation -->
                    <div
                        style="margin-top: var(--space-2xl); display: grid; grid-template-columns: 1fr 1fr; gap: var(--space-lg);">
                        <?php
                        $prev_post = get_previous_post();
                        $next_post = get_next_post();
                        ?>

                        <?php if ($prev_post): ?>
                            <a href="<?php echo esc_url(get_permalink($prev_post->ID)); ?>"
                                style="padding: var(--space-lg); background: var(--color-light); border-radius: var(--radius-lg); text-decoration: none;">
                                <span style="font-size: var(--text-sm); color: var(--color-secondary-light);">&larr;
                                    <?php esc_html_e('Previous', 'tulasi-concretes'); ?>
                                </span>
                                <h5 style="margin: var(--space-xs) 0 0; color: var(--color-dark);">
                                    <?php echo esc_html($prev_post->post_title); ?>
                                </h5>
                            </a>
                        <?php else: ?>
                            <div></div>
                        <?php endif; ?>

                        <?php if ($next_post): ?>
                            <a href="<?php echo esc_url(get_permalink($next_post->ID)); ?>"
                                style="padding: var(--space-lg); background: var(--color-light); border-radius: var(--radius-lg); text-decoration: none; text-align: right;">
                                <span style="font-size: var(--text-sm); color: var(--color-secondary-light);">
                                    <?php esc_html_e('Next', 'tulasi-concretes'); ?> &rarr;
                                </span>
                                <h5 style="margin: var(--space-xs) 0 0; color: var(--color-dark);">
                                    <?php echo esc_html($next_post->post_title); ?>
                                </h5>
                            </a>
                        <?php endif; ?>
                    </div>

                    <?php
                    // Comments
                    if (comments_open() || get_comments_number()):
                        comments_template();
                    endif;
                    ?>
                    <?php
                endwhile;
                ?>
            </article>

            <!-- Sidebar -->
            <aside class="sidebar">
                <?php if (is_active_sidebar('sidebar-1')): ?>
                    <?php dynamic_sidebar('sidebar-1'); ?>
                <?php else: ?>
                    <!-- Recent Posts Widget -->
                    <div
                        style="background: var(--color-light); padding: var(--space-xl); border-radius: var(--radius-lg); margin-bottom: var(--space-lg);">
                        <h4
                            style="margin-bottom: var(--space-lg); padding-bottom: var(--space-md); border-bottom: 2px solid var(--color-primary);">
                            <?php esc_html_e('Recent Posts', 'tulasi-concretes'); ?>
                        </h4>
                        <?php
                        $recent_posts = get_posts(array(
                            'numberposts' => 5,
                            'post__not_in' => array(get_the_ID()),
                        ));

                        if (!empty($recent_posts)):
                            foreach ($recent_posts as $post):
                                ?>
                                <a href="<?php echo esc_url(get_permalink($post->ID)); ?>"
                                    style="display: block; padding: var(--space-sm) 0; border-bottom: 1px solid rgba(0,0,0,0.05); text-decoration: none; color: var(--color-secondary);">
                                    <span style="display: block; font-weight: 600; color: var(--color-dark);">
                                        <?php echo esc_html($post->post_title); ?>
                                    </span>
                                    <span style="font-size: var(--text-xs); color: var(--color-secondary-light);">
                                        <?php echo esc_html(get_the_date('', $post->ID)); ?>
                                    </span>
                                </a>
                                <?php
                            endforeach;
                            wp_reset_postdata();
                        endif;
                        ?>
                    </div>

                    <!-- Categories Widget -->
                    <div
                        style="background: var(--color-light); padding: var(--space-xl); border-radius: var(--radius-lg); margin-bottom: var(--space-lg);">
                        <h4
                            style="margin-bottom: var(--space-lg); padding-bottom: var(--space-md); border-bottom: 2px solid var(--color-primary);">
                            <?php esc_html_e('Categories', 'tulasi-concretes'); ?>
                        </h4>
                        <?php
                        $categories = get_categories(array('hide_empty' => true));
                        foreach ($categories as $category):
                            ?>
                            <a href="<?php echo esc_url(get_category_link($category->term_id)); ?>"
                                style="display: flex; justify-content: space-between; padding: var(--space-sm) 0; border-bottom: 1px solid rgba(0,0,0,0.05); text-decoration: none; color: var(--color-secondary);">
                                <span>
                                    <?php echo esc_html($category->name); ?>
                                </span>
                                <span
                                    style="background: var(--color-primary); color: var(--color-dark); padding: 2px 8px; border-radius: var(--radius-sm); font-size: var(--text-xs);">
                                    <?php echo esc_html($category->count); ?>
                                </span>
                            </a>
                            <?php
                        endforeach;
                        ?>
                    </div>

                    <!-- CTA Widget -->
                    <div
                        style="background: var(--color-dark); color: var(--color-white); padding: var(--space-xl); border-radius: var(--radius-lg); text-align: center;">
                        <h4 style="color: var(--color-white); margin-bottom: var(--space-md);">
                            <?php esc_html_e('Need Concrete Solutions?', 'tulasi-concretes'); ?>
                        </h4>
                        <p style="font-size: var(--text-sm); color: rgba(255,255,255,0.7); margin-bottom: var(--space-lg);">
                            <?php esc_html_e('Contact us for a free quote', 'tulasi-concretes'); ?>
                        </p>
                        <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="btn btn--primary">
                            <?php esc_html_e('Get Quote', 'tulasi-concretes'); ?>
                        </a>
                    </div>
                <?php endif; ?>
            </aside>
        </div>
    </div>
</section>

<style>
    @media (max-width: 1024px) {
        .section>.container>div {
            grid-template-columns: 1fr !important;
        }

        .sidebar {
            order: -1;
        }
    }
</style>

<?php get_footer(); ?>