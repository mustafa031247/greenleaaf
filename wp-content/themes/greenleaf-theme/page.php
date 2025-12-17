<?php get_header(); ?>

<div class="page-wrapper">
    <div class="page-container">
        <?php if (have_posts()) : ?>
            <?php while (have_posts()) : the_post(); ?>
                
                <article id="post-<?php the_ID(); ?>" <?php post_class('page-content'); ?>>
                    
                    <header class="page-header">
                        <h1 class="page-title"><?php the_title(); ?></h1>
                        <?php if (get_post_meta(get_the_ID(), '_show_date', true)) : ?>
                            <div class="page-meta">
                                <span class="page-date"><?php echo get_the_date(); ?></span>
                            </div>
                        <?php endif; ?>
                    </header>

                    <?php if (has_post_thumbnail()) : ?>
                        <div class="page-featured-image">
                            <?php the_post_thumbnail('large', ['class' => 'featured-img']); ?>
                        </div>
                    <?php endif; ?>

                    <div class="page-body">
                        <?php the_content(); ?>
                    </div>

                    <?php
                    // Page links for paginated content
                    wp_link_pages([
                        'before' => '<div class="page-links">' . __('Pages:', 'greenleaf'),
                        'after'  => '</div>',
                    ]);
                    ?>

                </article>

            <?php endwhile; ?>
        <?php else : ?>
            <div class="no-content">
                <h2><?php _e('Page Not Found', 'greenleaf'); ?></h2>
                <p><?php _e('Sorry, the page you are looking for does not exist.', 'greenleaf'); ?></p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php get_footer(); ?>


