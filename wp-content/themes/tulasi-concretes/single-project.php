<?php
/**
 * Single Project Template
 *
 * @package Tulasi_Concretes
 */

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();

while ( have_posts() ) :
    the_post();
    
    $client   = get_post_meta( get_the_ID(), '_project_client', true );
    $location = get_post_meta( get_the_ID(), '_project_location', true );
    $date     = get_post_meta( get_the_ID(), '_project_date', true );
    $gallery  = get_post_meta( get_the_ID(), '_project_gallery', true );
    $video    = get_post_meta( get_the_ID(), '_project_video', true );
    
    $categories = get_the_terms( get_the_ID(), 'project_category' );
    $category_name = ( ! empty( $categories ) && ! is_wp_error( $categories ) ) ? $categories[0]->name : '';
?>

<!-- Page Header with Featured Image -->
<section class="page-header" style="background: linear-gradient(135deg, var(--color-dark) 0%, var(--color-secondary-dark) 100%); padding: 150px 0 80px; margin-top: 0; position: relative;">
    <?php if ( has_post_thumbnail() ) : ?>
        <div style="position: absolute; inset: 0; z-index: 1;">
            <?php the_post_thumbnail( 'tulasi-hero', array( 'style' => 'width: 100%; height: 100%; object-fit: cover; opacity: 0.3;' ) ); ?>
        </div>
        <div style="position: absolute; inset: 0; background: linear-gradient(135deg, rgba(26, 26, 26, 0.9) 0%, rgba(74, 74, 74, 0.7) 100%); z-index: 2;"></div>
    <?php endif; ?>
    
    <div class="container" style="position: relative; z-index: 3;">
        <div class="page-header__content text-center" style="color: var(--color-white);">
            <?php if ( $category_name ) : ?>
                <span class="section__subtitle"><?php echo esc_html( $category_name ); ?></span>
            <?php endif; ?>
            <h1 class="page-header__title" style="color: var(--color-white);"><?php the_title(); ?></h1>
            <?php if ( $location ) : ?>
                <p style="color: rgba(255,255,255,0.8);">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="vertical-align: middle; margin-right: 5px;"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                    <?php echo esc_html( $location ); ?>
                </p>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Project Details -->
<section class="section">
    <div class="container">
        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: var(--space-3xl);">
            
            <!-- Main Content -->
            <div>
                <h2 style="margin-bottom: var(--space-lg);"><?php esc_html_e( 'Project Overview', 'tulasi-concretes' ); ?></h2>
                <div class="project-content" style="line-height: 1.8; color: var(--color-secondary);">
                    <?php the_content(); ?>
                </div>
                
                <?php if ( $video ) : ?>
                    <div style="margin-top: var(--space-2xl);">
                        <h3 style="margin-bottom: var(--space-lg);"><?php esc_html_e( 'Project Video', 'tulasi-concretes' ); ?></h3>
                        <div style="position: relative; padding-bottom: 56.25%; height: 0; overflow: hidden; border-radius: var(--radius-lg);">
                            <?php
                            // Convert YouTube/Vimeo URLs to embed URLs
                            $embed_url = $video;
                            if ( strpos( $video, 'youtube.com/watch' ) !== false ) {
                                preg_match( '/v=([^&]+)/', $video, $matches );
                                if ( ! empty( $matches[1] ) ) {
                                    $embed_url = 'https://www.youtube.com/embed/' . $matches[1];
                                }
                            } elseif ( strpos( $video, 'youtu.be/' ) !== false ) {
                                preg_match( '/youtu\.be\/([^?]+)/', $video, $matches );
                                if ( ! empty( $matches[1] ) ) {
                                    $embed_url = 'https://www.youtube.com/embed/' . $matches[1];
                                }
                            } elseif ( strpos( $video, 'vimeo.com/' ) !== false ) {
                                preg_match( '/vimeo\.com\/(\d+)/', $video, $matches );
                                if ( ! empty( $matches[1] ) ) {
                                    $embed_url = 'https://player.vimeo.com/video/' . $matches[1];
                                }
                            }
                            ?>
                            <iframe 
                                src="<?php echo esc_url( $embed_url ); ?>" 
                                style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; border: none;"
                                allowfullscreen
                                loading="lazy"
                                title="<?php echo esc_attr( get_the_title() ); ?>">
                            </iframe>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Sidebar -->
            <div>
                <div style="background: var(--color-light); padding: var(--space-xl); border-radius: var(--radius-lg); position: sticky; top: 120px;">
                    <h3 style="margin-bottom: var(--space-lg); padding-bottom: var(--space-md); border-bottom: 2px solid var(--color-primary);">
                        <?php esc_html_e( 'Project Details', 'tulasi-concretes' ); ?>
                    </h3>
                    
                    <?php if ( $client ) : ?>
                        <div style="margin-bottom: var(--space-md);">
                            <strong style="display: block; color: var(--color-dark); margin-bottom: var(--space-xs);">
                                <?php esc_html_e( 'Client', 'tulasi-concretes' ); ?>
                            </strong>
                            <span style="color: var(--color-secondary);"><?php echo esc_html( $client ); ?></span>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ( $location ) : ?>
                        <div style="margin-bottom: var(--space-md);">
                            <strong style="display: block; color: var(--color-dark); margin-bottom: var(--space-xs);">
                                <?php esc_html_e( 'Location', 'tulasi-concretes' ); ?>
                            </strong>
                            <span style="color: var(--color-secondary);"><?php echo esc_html( $location ); ?></span>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ( $date ) : ?>
                        <div style="margin-bottom: var(--space-md);">
                            <strong style="display: block; color: var(--color-dark); margin-bottom: var(--space-xs);">
                                <?php esc_html_e( 'Completed', 'tulasi-concretes' ); ?>
                            </strong>
                            <span style="color: var(--color-secondary);"><?php echo esc_html( date_i18n( get_option( 'date_format' ), strtotime( $date ) ) ); ?></span>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ( $category_name ) : ?>
                        <div style="margin-bottom: var(--space-lg);">
                            <strong style="display: block; color: var(--color-dark); margin-bottom: var(--space-xs);">
                                <?php esc_html_e( 'Category', 'tulasi-concretes' ); ?>
                            </strong>
                            <span style="display: inline-block; padding: var(--space-xs) var(--space-sm); background: var(--color-primary); color: var(--color-dark); border-radius: var(--radius-sm); font-size: var(--text-sm); font-weight: var(--font-semibold);">
                                <?php echo esc_html( $category_name ); ?>
                            </span>
                        </div>
                    <?php endif; ?>
                    
                    <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn btn--primary" style="width: 100%; justify-content: center;">
                        <?php esc_html_e( 'Start Your Project', 'tulasi-concretes' ); ?>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Project Gallery -->
<?php if ( ! empty( $gallery ) ) : ?>
<section class="section section--gray">
    <div class="container">
        <div class="section__header">
            <span class="section__subtitle"><?php esc_html_e( 'Gallery', 'tulasi-concretes' ); ?></span>
            <h2 class="section__title"><?php esc_html_e( 'Project Images', 'tulasi-concretes' ); ?></h2>
        </div>
        
        <div class="gallery-grid">
            <?php
            $image_ids = explode( ',', $gallery );
            foreach ( $image_ids as $image_id ) :
                $image_url = wp_get_attachment_image_url( intval( $image_id ), 'tulasi-project' );
                $full_url  = wp_get_attachment_image_url( intval( $image_id ), 'full' );
                if ( $image_url ) :
                    ?>
                    <a href="<?php echo esc_url( $full_url ); ?>" class="gallery-item" target="_blank" style="display: block; border-radius: var(--radius-lg); overflow: hidden;">
                        <img src="<?php echo esc_url( $image_url ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>" style="width: 100%; height: 250px; object-fit: cover; transition: transform 0.3s ease;">
                    </a>
                    <?php
                endif;
            endforeach;
            ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Related Projects -->
<section class="section">
    <div class="container">
        <div class="section__header">
            <span class="section__subtitle"><?php esc_html_e( 'More Projects', 'tulasi-concretes' ); ?></span>
            <h2 class="section__title"><?php esc_html_e( 'Related Projects', 'tulasi-concretes' ); ?></h2>
        </div>
        
        <div class="grid grid--3">
            <?php
            $related_args = array(
                'post_type'      => 'project',
                'posts_per_page' => 3,
                'post__not_in'   => array( get_the_ID() ),
                'orderby'        => 'rand',
            );
            
            // Try to get projects from same category first
            if ( ! empty( $categories ) && ! is_wp_error( $categories ) ) {
                $related_args['tax_query'] = array(
                    array(
                        'taxonomy' => 'project_category',
                        'field'    => 'term_id',
                        'terms'    => $categories[0]->term_id,
                    ),
                );
            }
            
            $related_projects = get_posts( $related_args );
            
            // If not enough related projects, get any
            if ( count( $related_projects ) < 3 ) {
                unset( $related_args['tax_query'] );
                $related_projects = get_posts( $related_args );
            }

            foreach ( $related_projects as $project ) :
                $project_cats = get_the_terms( $project->ID, 'project_category' );
                $project_cat_name = ( ! empty( $project_cats ) && ! is_wp_error( $project_cats ) ) ? $project_cats[0]->name : '';
                $project_location = get_post_meta( $project->ID, '_project_location', true );
                ?>
                <div class="project-card">
                    <?php if ( has_post_thumbnail( $project->ID ) ) : ?>
                        <?php echo get_the_post_thumbnail( $project->ID, 'tulasi-project', array( 'class' => 'project-card__image' ) ); ?>
                    <?php else : ?>
                        <div class="project-card__image" style="background: linear-gradient(135deg, var(--color-secondary) 0%, var(--color-dark) 100%); width: 100%; height: 100%;"></div>
                    <?php endif; ?>
                    
                    <div class="project-card__overlay">
                        <?php if ( $project_cat_name ) : ?>
                            <span class="project-card__category"><?php echo esc_html( $project_cat_name ); ?></span>
                        <?php endif; ?>
                        <h3 class="project-card__title"><?php echo esc_html( $project->post_title ); ?></h3>
                        <p class="project-card__description"><?php echo esc_html( $project_location ); ?></p>
                    </div>
                    
                    <a href="<?php echo esc_url( get_permalink( $project->ID ) ); ?>" style="position: absolute; inset: 0; z-index: 5;"></a>
                </div>
            <?php endforeach; wp_reset_postdata(); ?>
        </div>
        
        <div class="text-center mt-2xl">
            <a href="<?php echo esc_url( home_url( '/projects/' ) ); ?>" class="btn btn--secondary">
                <?php esc_html_e( 'View All Projects', 'tulasi-concretes' ); ?>
            </a>
        </div>
    </div>
</section>

<style>
    @media (max-width: 1024px) {
        #project-content > .container > div {
            grid-template-columns: 1fr !important;
        }
    }
</style>

<?php endwhile; ?>

<?php get_footer(); ?>
