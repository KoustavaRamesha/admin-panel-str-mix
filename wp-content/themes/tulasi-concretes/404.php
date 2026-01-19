<?php
/**
 * 404 Error Template
 *
 * @package Tulasi_Concretes
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>

<!-- 404 Section -->
<section class="section" style="min-height: 70vh; display: flex; align-items: center;">
    <div class="container">
        <div class="text-center">
            <div style="font-size: 150px; font-weight: bold; color: var(--color-primary); line-height: 1;">404</div>
            <h1 style="margin-bottom: var(--space-lg);">
                <?php esc_html_e('Page Not Found', 'tulasi-concretes'); ?>
            </h1>
            <p style="color: var(--color-secondary-light); max-width: 500px; margin: 0 auto var(--space-2xl);">
                <?php esc_html_e('Sorry, the page you are looking for might have been removed, had its name changed, or is temporarily unavailable.', 'tulasi-concretes'); ?>
            </p>

            <div style="display: flex; gap: var(--space-md); justify-content: center; flex-wrap: wrap;">
                <a href="<?php echo esc_url(home_url('/')); ?>" class="btn btn--primary btn--lg">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                        <polyline points="9 22 9 12 15 12 15 22" />
                    </svg>
                    <?php esc_html_e('Back to Home', 'tulasi-concretes'); ?>
                </a>
                <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="btn btn--secondary btn--lg">
                    <?php esc_html_e('Contact Us', 'tulasi-concretes'); ?>
                </a>
            </div>

            <div style="margin-top: var(--space-3xl);">
                <p style="color: var(--color-secondary-light); margin-bottom: var(--space-md);">
                    <?php esc_html_e('You might want to check out:', 'tulasi-concretes'); ?>
                </p>
                <ul
                    style="list-style: none; display: flex; gap: var(--space-lg); justify-content: center; flex-wrap: wrap;">
                    <li><a href="<?php echo esc_url(home_url('/services/')); ?>">
                            <?php esc_html_e('Our Services', 'tulasi-concretes'); ?>
                        </a></li>
                    <li><a href="<?php echo esc_url(home_url('/projects/')); ?>">
                            <?php esc_html_e('Our Projects', 'tulasi-concretes'); ?>
                        </a></li>
                    <li><a href="<?php echo esc_url(home_url('/about/')); ?>">
                            <?php esc_html_e('About Us', 'tulasi-concretes'); ?>
                        </a></li>
                </ul>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>