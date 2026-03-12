<aside class="col-md-4">
    <?php if (is_active_sidebar('main-sidebar')) : ?>
        <?php dynamic_sidebar('main-sidebar'); ?>
    <?php else : ?>
        <p><?php _e('No widgets added yet.', 'indiegamedev-theme'); ?></p>
    <?php endif; ?>
</aside>
