<?php get_header(); ?>

<main class="container mt-5">
    <header class="mb-4">
        <h1><?php printf(__('Search Results for: %s', 'indiegamedev-theme'), get_search_query()); ?></h1>
    </header>

    <div class="row">
        <div class="col-md-8">
            <?php if (have_posts()) : ?>
                <?php while (have_posts()) : the_post(); ?>
                    <div class="card mb-4">
                        <?php if (has_post_thumbnail()) : ?>
                            <img src="<?php the_post_thumbnail_url(); ?>" class="card-img-top mx-auto" alt="<?php the_title(); ?>">
                        <?php else : ?>
                            <img src="<?php echo get_template_directory_uri(); ?>/images/placeholder.jpeg" class="card-img-top mx-auto" alt="Placeholder image">
                        <?php endif; ?>
                        <div class="card-body">
                            <h5 class="card-title"><?php the_title(); ?></h5>
                            <p class="card-text"><?php echo wp_trim_words(get_the_excerpt(), 30); ?></p>
                            <a href="<?php the_permalink(); ?>" class="btn btn-primary"><?php _e('Read More', 'indiegamedev-theme'); ?></a>
                        </div>
                    </div>
                <?php endwhile; ?>

                <div class="pagination">
                    <?php
                    the_posts_pagination(array(
                        'mid_size'  => 2,
                        'prev_text' => __('« Previous', 'indiegamedev-theme'),
                        'next_text' => __('Next »', 'indiegamedev-theme'),
                    ));
                    ?>
                </div>
            <?php else : ?>
                <p><?php _e('No results found for your query. Please try again.', 'indiegamedev-theme'); ?></p>
                <?php get_search_form(); ?>
            <?php endif; ?>
        </div>
        <?php get_sidebar(); ?>
    </div>
</main>

<?php get_footer(); ?>