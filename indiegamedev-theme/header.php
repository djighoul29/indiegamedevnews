<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php bloginfo('name'); ?></title>
    <?php wp_head(); ?>
</head>
<body>
    <header class="bg-dark text-white">
        <nav class="navbar navbar-expand-lg navbar-dark container">
            <div class="container-fluid">
                <a class="navbar-brand" href="<?php echo home_url(); ?>"><?php bloginfo('name'); ?></a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link <?php if (is_home()) echo 'active'; ?>" href="<?php echo home_url(); ?>">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php if (is_category('news')) echo 'active'; ?>" href="<?php echo get_category_link(get_cat_ID('news')); ?>">News</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php if (is_category('articles')) echo 'active'; ?>" href="<?php echo get_category_link(get_cat_ID('articles')); ?>">Articles</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php if (is_category('blogs')) echo 'active'; ?>" href="<?php echo get_category_link(get_cat_ID('blogs')); ?>">Blogs</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php if (is_page('contact-us')) echo 'active'; ?>" href="<?php echo home_url('/contact-us'); ?>">Contact</a>
                    </li>
                </ul>
                </div>
            </div>
        </nav>
    </header>