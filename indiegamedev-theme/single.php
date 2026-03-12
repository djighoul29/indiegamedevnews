<?php get_header(); ?>

<main class="container mt-5">
    <div class="row">
        <div class="col-md-8">
            <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
                <article class="mb-5">
                    <h1 class="mb-3"><?php the_title(); ?></h1>
                    <div class="mb-4 text-muted">
                        <small><?php _e('Published on', 'indiegamedev-theme'); ?> <?php the_date(); ?> <?php _e('by', 'indiegamedev-theme'); ?> <?php the_author(); ?></small>
                    </div>
                    <?php if (has_post_thumbnail()) : ?>
                        <img src="<?php the_post_thumbnail_url('large'); ?>" class="img-fluid mb-4" alt="<?php the_title(); ?>">
                    <?php endif; ?>
                    <div>
                        <?php the_content(); ?>
                    </div>
                </article>
            <?php endwhile; else : ?>
                <p><?php _e('No content available', 'indiegamedev-theme'); ?></p>
            <?php endif; ?>
        </div>
        <?php get_sidebar(); ?>
    </div>
</main>


<?php get_footer(); ?>
