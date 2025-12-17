<?php get_header(); ?>

<div class="single-wrapper">
    <div class="single-container">
        <?php if (have_posts()) : ?>
            <?php while (have_posts()) : the_post(); ?>
                
                <article id="post-<?php the_ID(); ?>" <?php post_class('single-post'); ?>>
                    
                    <header class="single-header">
                        <h1 class="single-title"><?php the_title(); ?></h1>
                        <div class="single-meta">
                            <span class="post-date">
                                <i class="icon-calendar"></i>
                                <?php echo get_the_date(); ?>
                            </span>
                            <span class="post-author">
                                <i class="icon-user"></i>
                                <?php the_author(); ?>
                            </span>
                            <?php if (has_category()) : ?>
                                <span class="post-categories">
                                    <i class="icon-folder"></i>
                                    <?php the_category(', '); ?>
                                </span>
                            <?php endif; ?>
                        </div>
                    </header>

                    <?php if (has_post_thumbnail()) : ?>
                        <div class="single-featured-image">
                            <?php the_post_thumbnail('large', ['class' => 'post-featured-img']); ?>
                        </div>
                    <?php endif; ?>

                    <div class="single-content">
                        <?php the_content(); ?>
                    </div>

                    <?php
                    // Post tags
                    if (has_tag()) : ?>
                        <div class="post-tags">
                            <span class="tags-label"><?php _e('Tags:', 'greenleaf'); ?></span>
                            <?php the_tags('<span class="tag">', '</span><span class="tag">', '</span>'); ?>
                        </div>
                    <?php endif; ?>

                    <?php
                    // Post navigation
                    the_post_navigation([
                        'prev_text' => '<span class="nav-subtitle">' . __('Previous:', 'greenleaf') . '</span> <span class="nav-title">%title</span>',
                        'next_text' => '<span class="nav-subtitle">' . __('Next:', 'greenleaf') . '</span> <span class="nav-title">%title</span>',
                    ]);
                    ?>

                    <?php
                    // Comments
                    if (comments_open() || get_comments_number()) :
                        comments_template();
                    endif;
                    ?>

                </article>

            <?php endwhile; ?>
        <?php else : ?>
            <div class="no-content">
                <h2><?php _e('Post Not Found', 'greenleaf'); ?></h2>
                <p><?php _e('Sorry, the post you are looking for does not exist.', 'greenleaf'); ?></p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php get_footer(); ?>


