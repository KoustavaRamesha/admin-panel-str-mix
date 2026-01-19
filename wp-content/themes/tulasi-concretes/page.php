<?php
/**
 * Default Page Template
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
                <?php the_title(); ?>
            </h1>
        </div>
    </div>
</section>

<!-- Page Content -->
<section class="section">
    <div class="container">
        <?php
        while (have_posts()):
            the_post();
            ?>
            <div class="page-content" style="max-width: 800px; margin: 0 auto;">
                <?php if (has_post_thumbnail()): ?>
                    <div style="margin-bottom: var(--space-2xl);">
                        <?php the_post_thumbnail('large', array('style' => 'width: 100%; border-radius: var(--radius-lg);')); ?>
                    </div>
                <?php endif; ?>

                <div class="entry-content" style="line-height: 1.8;">
                    <?php the_content(); ?>
                </div>

                <?php
                // If comments are open or there's at least one comment
                if (comments_open() || get_comments_number()):
                    comments_template();
                endif;
                ?>
            </div>
            <?php
        endwhile;
        ?>
    </div>
</section>

<?php get_footer(); ?>