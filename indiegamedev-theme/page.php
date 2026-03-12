<?php get_header(); ?>

<main class="container mt-5">
    <div class="row">
        <div class="col-md-8">
            <?php
            if (have_posts()) :
                while (have_posts()) : the_post(); ?>
                    <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                        <h1 class="mb-3"><?php the_title(); ?></h1>
                        <div class="content">
                            <?php the_content(); ?>
                        </div>
                    </article>
                <?php endwhile;
            else : ?>
                <p><?php _e('Sorry, no content available.', 'indiegamedev-theme'); ?></p>
            <?php endif; ?>
        </div>
        <?php get_sidebar(); ?>
    </div>
</main>

<?php get_footer(); ?>
