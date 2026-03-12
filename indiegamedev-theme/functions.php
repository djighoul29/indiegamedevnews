<?php
function indiegamedev_enqueue_scripts() {
    wp_enqueue_style('bootstrap-css', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css');
    
    wp_enqueue_style('indiegamedev-style', get_stylesheet_uri());
    
    wp_enqueue_script('bootstrap-js', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js', array(), null, true);
}
add_action('wp_enqueue_scripts', 'indiegamedev_enqueue_scripts');

function indiegamedev_setup() {
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'indiegamedev-theme'),
    ));
}
add_action('after_setup_theme', 'indiegamedev_setup');

function indiegamedev_widgets_init() {
    register_sidebar(array(
        'name' => __('Main Sidebar', 'indiegamedev-theme'),
        'id' => 'main-sidebar',
        'before_widget' => '<div class="mb-4">',
        'after_widget' => '</div>',
        'before_title' => '<div><h5 class="mb-0">',
        'after_title' => '</h5></div>',
    ));
}
add_action('widgets_init', 'indiegamedev_widgets_init');

class IndieGameDev_Search_Widget extends WP_Widget {
    public function __construct() {
        parent::__construct(
            'indiegamedev_search_widget',
            __('Search Widget', 'indiegamedev-theme'),
            array('description' => __('Search widget for Indie Game Dev News Theme', 'indiegamedev-theme'))
        );
    }

    public function widget($args, $instance) {
        echo $args['before_widget'];
        ?>
        <form role="search" method="get" class="search-form d-flex" action="<?php echo home_url('/'); ?>">
            <input type="search" class="form-control me-2" placeholder="<?php _e('Type here...', 'indiegamedev-theme'); ?>" value="<?php echo get_search_query(); ?>" name="s" />
            <button type="submit" class="btn btn-outline-primary"><?php _e('Search', 'indiegamedev-theme'); ?></button>
        </form>
        <?php
        echo $args['after_widget'];
    }

    public function form($instance) {
    }

    public function update($new_instance, $old_instance) {
        return $instance = array();
    }
}

function register_indiegamedev_search_widget() {
    register_widget('IndieGameDev_Search_Widget');
}
add_action('widgets_init', 'register_indiegamedev_search_widget');

