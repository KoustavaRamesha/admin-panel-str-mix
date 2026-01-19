<?php
/**
 * Comments Template
 *
 * @package Tulasi_Concretes
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Don't load if password required
if (post_password_required()) {
    return;
}
?>

<div id="comments" class="comments-area"
    style="margin-top: var(--space-3xl); padding-top: var(--space-2xl); border-top: 1px solid var(--color-light);">

    <?php if (have_comments()): ?>
        <h3 class="comments-title" style="margin-bottom: var(--space-xl);">
            <?php
            $comment_count = get_comments_number();
            printf(
                /* translators: 1: number of comments */
                esc_html(_n('%1$s Comment', '%1$s Comments', $comment_count, 'tulasi-concretes')),
                number_format_i18n($comment_count)
            );
            ?>
        </h3>

        <ol class="comment-list" style="list-style: none; padding: 0;">
            <?php
            wp_list_comments(array(
                'style' => 'ol',
                'short_ping' => true,
                'avatar_size' => 60,
                'callback' => 'tulasi_comment_callback',
            ));
            ?>
        </ol>

        <?php
        the_comments_navigation(array(
            'prev_text' => '&larr; ' . esc_html__('Older Comments', 'tulasi-concretes'),
            'next_text' => esc_html__('Newer Comments', 'tulasi-concretes') . ' &rarr;',
        ));
        ?>

    <?php endif; ?>

    <?php if (!comments_open() && get_comments_number() && post_type_supports(get_post_type(), 'comments')): ?>
        <p class="no-comments"
            style="padding: var(--space-lg); background: var(--color-light); border-radius: var(--radius-md); text-align: center;">
            <?php esc_html_e('Comments are closed.', 'tulasi-concretes'); ?>
        </p>
    <?php endif; ?>

    <?php
    // Custom comment form
    $commenter = wp_get_current_commenter();
    $req = get_option('require_name_email');
    $aria_req = ($req ? " aria-required='true' required" : '');

    comment_form(array(
        'title_reply' => esc_html__('Leave a Comment', 'tulasi-concretes'),
        'title_reply_to' => esc_html__('Reply to %s', 'tulasi-concretes'),
        'cancel_reply_link' => esc_html__('Cancel Reply', 'tulasi-concretes'),
        'label_submit' => esc_html__('Post Comment', 'tulasi-concretes'),
        'submit_button' => '<button type="submit" name="%1$s" id="%2$s" class="btn btn--primary">%4$s</button>',
        'comment_notes_before' => '',
        'comment_notes_after' => '',
        'class_container' => 'comment-respond',
        'class_form' => 'comment-form',
        'fields' => array(
            'author' => '<div class="form-group" style="margin-bottom: var(--space-md);"><label for="author">' . esc_html__('Name', 'tulasi-concretes') . ($req ? ' <span style="color: var(--color-danger);">*</span>' : '') . '</label><input id="author" name="author" type="text" value="' . esc_attr($commenter['comment_author']) . '" style="width: 100%; padding: var(--space-md); border: 2px solid var(--color-light); border-radius: var(--radius-md);"' . $aria_req . ' /></div>',
            'email' => '<div class="form-group" style="margin-bottom: var(--space-md);"><label for="email">' . esc_html__('Email', 'tulasi-concretes') . ($req ? ' <span style="color: var(--color-danger);">*</span>' : '') . '</label><input id="email" name="email" type="email" value="' . esc_attr($commenter['comment_author_email']) . '" style="width: 100%; padding: var(--space-md); border: 2px solid var(--color-light); border-radius: var(--radius-md);"' . $aria_req . ' /></div>',
            'url' => '<div class="form-group" style="margin-bottom: var(--space-md);"><label for="url">' . esc_html__('Website', 'tulasi-concretes') . '</label><input id="url" name="url" type="url" value="' . esc_attr($commenter['comment_author_url']) . '" style="width: 100%; padding: var(--space-md); border: 2px solid var(--color-light); border-radius: var(--radius-md);" /></div>',
        ),
        'comment_field' => '<div class="form-group" style="margin-bottom: var(--space-md);"><label for="comment">' . esc_html__('Comment', 'tulasi-concretes') . ' <span style="color: var(--color-danger);">*</span></label><textarea id="comment" name="comment" rows="6" style="width: 100%; padding: var(--space-md); border: 2px solid var(--color-light); border-radius: var(--radius-md); resize: vertical;" aria-required="true" required></textarea></div>',
    ));
    ?>

</div>

<?php
/**
 * Custom comment callback function
 */
if (!function_exists('tulasi_comment_callback')) {
    function tulasi_comment_callback($comment, $args, $depth)
    {
        ?>
        <li id="comment-<?php comment_ID(); ?>" <?php comment_class('comment-item'); ?> style="padding: var(--space-lg);
    background: var(--color-light); border-radius: var(--radius-lg); margin-bottom: var(--space-md);">
            <div style="display: flex; gap: var(--space-md);">
                <div style="flex-shrink: 0;">
                    <?php echo get_avatar($comment, 60, '', '', array('style' => 'border-radius: 50%;')); ?>
                </div>
                <div style="flex: 1;">
                    <div
                        style="display: flex; justify-content: space-between; align-items: center; margin-bottom: var(--space-sm);">
                        <h5 style="margin: 0;">
                            <?php comment_author(); ?>
                        </h5>
                        <span style="font-size: var(--text-xs); color: var(--color-secondary-light);">
                            <?php
                            printf(
                                /* translators: 1: date, 2: time */
                                esc_html__('%1$s at %2$s', 'tulasi-concretes'),
                                get_comment_date(),
                                get_comment_time()
                            );
                            ?>
                        </span>
                    </div>

                    <?php if ('0' === $comment->comment_approved): ?>
                        <p
                            style="padding: var(--space-sm); background: var(--color-warning); border-radius: var(--radius-sm); font-size: var(--text-sm);">
                            <?php esc_html_e('Your comment is awaiting moderation.', 'tulasi-concretes'); ?>
                        </p>
                    <?php endif; ?>

                    <div class="comment-content" style="margin-bottom: var(--space-sm);">
                        <?php comment_text(); ?>
                    </div>

                    <div class="comment-actions" style="font-size: var(--text-sm);">
                        <?php
                        comment_reply_link(array_merge($args, array(
                            'depth' => $depth,
                            'max_depth' => $args['max_depth'],
                            'before' => '<span style="color: var(--color-primary); cursor: pointer;">',
                            'after' => '</span>',
                        )));

                        edit_comment_link(esc_html__('Edit', 'tulasi-concretes'), ' | <span style="color: var(--color-secondary-light);">', '</span>');
                        ?>
                    </div>
                </div>
            </div>
            <?php
    }
}
?>