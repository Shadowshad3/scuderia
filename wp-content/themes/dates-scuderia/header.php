<?php if (!defined('ABSPATH')) { exit; } ?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="site-header">
    <div class="container header-inner">
        <a class="site-brand" href="<?php echo esc_url(home_url('/')); ?>" aria-label="Scuderia Home">
            <?php if (has_custom_logo()) { the_custom_logo(); } else { ?>
                <img src="<?php echo ds_scuderia_asset('images/scuderia-logo.png'); ?>" alt="Scuderia" />
            <?php } ?>
        </a>
        <button class="menu-toggle" aria-expanded="false" aria-controls="primary-menu">Menu</button>
        <?php wp_nav_menu([
            'theme_location' => 'primary',
            'menu_id' => 'primary-menu',
            'container' => 'nav',
            'container_class' => 'primary-nav',
            'fallback_cb' => false,
        ]); ?>
    </div>
</header>
<main id="content" class="site-main">
