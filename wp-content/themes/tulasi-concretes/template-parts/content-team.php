<?php
/**
 * Team Member Template Part
 *
 * @package Tulasi_Concretes
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

$position = get_post_meta(get_the_ID(), '_team_position', true);
$linkedin = get_post_meta(get_the_ID(), '_team_linkedin', true);
$twitter = get_post_meta(get_the_ID(), '_team_twitter', true);
$email = get_post_meta(get_the_ID(), '_team_email', true);
?>

<div class="team-member">
    <div class="team-member__image-wrapper">
        <?php if (has_post_thumbnail()): ?>
            <?php the_post_thumbnail('tulasi-team', array('class' => 'team-member__image')); ?>
        <?php else: ?>
            <div class="team-member__image team-member__image--placeholder">
                <?php echo esc_html(mb_substr(get_the_title(), 0, 1)); ?>
            </div>
        <?php endif; ?>

        <div class="team-member__social">
            <?php if ($email): ?>
                <a href="mailto:<?php echo esc_attr($email); ?>" class="team-member__social-link"
                    aria-label="<?php esc_attr_e('Email', 'tulasi-concretes'); ?>">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2">
                        <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z" />
                        <polyline points="22,6 12,13 2,6" />
                    </svg>
                </a>
            <?php endif; ?>

            <?php if ($linkedin): ?>
                <a href="<?php echo esc_url($linkedin); ?>" class="team-member__social-link" target="_blank"
                    rel="noopener noreferrer" aria-label="<?php esc_attr_e('LinkedIn', 'tulasi-concretes'); ?>">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z" />
                        <rect x="2" y="9" width="4" height="12" />
                        <circle cx="4" cy="4" r="2" />
                    </svg>
                </a>
            <?php endif; ?>

            <?php if ($twitter): ?>
                <a href="<?php echo esc_url($twitter); ?>" class="team-member__social-link" target="_blank"
                    rel="noopener noreferrer" aria-label="<?php esc_attr_e('Twitter', 'tulasi-concretes'); ?>">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
                        <path
                            d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z" />
                    </svg>
                </a>
            <?php endif; ?>
        </div>
    </div>

    <h4 class="team-member__name">
        <?php the_title(); ?>
    </h4>
    <?php if ($position): ?>
        <p class="team-member__role">
            <?php echo esc_html($position); ?>
        </p>
    <?php endif; ?>
</div>