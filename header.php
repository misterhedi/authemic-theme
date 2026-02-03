<?php
/**
 * Header template
 *
 * Copyright (c) Mas Hedi. Authemic Theme by Mas Hedi. https://authemic.com
 *
 * @package Authemic_Theme
 */

if (!defined('ABSPATH')) {
    exit;
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <?php wp_head(); ?>
</head>
<body <?php body_class('has-sticky-header'); ?>>
<?php wp_body_open(); ?>

<div class="site-wrapper">

<header id="masthead" class="site-header site-header-fixed" role="banner">
    <div class="container">
        <div class="header-inner">
            <div class="site-branding">
                <?php if (has_custom_logo()) : ?>
                    <a href="<?php echo esc_url(home_url('/')); ?>" class="custom-logo-link" rel="home">
                        <?php the_custom_logo(); ?>
                    </a>
                <?php else : ?>
                    <a href="<?php echo esc_url(home_url('/')); ?>" rel="home">
                        <h1 class="site-title"><?php bloginfo('name'); ?></h1>
                    </a>
                    <?php if (get_bloginfo('description')) : ?>
                        <p class="site-description"><?php bloginfo('description'); ?></p>
                    <?php endif; ?>
                <?php endif; ?>
            </div>

            <nav id="site-navigation" class="main-navigation" role="navigation" aria-label="<?php esc_attr_e('Menu Utama', 'authemic-theme'); ?>">
                <button class="menu-toggle" aria-controls="primary-menu" aria-expanded="false" aria-label="<?php esc_attr_e('Toggle menu', 'authemic-theme'); ?>">
                    <span class="sr-only"><?php esc_html_e('Menu', 'authemic-theme'); ?></span>
                    <span aria-hidden="true">☰</span>
                </button>
                <?php
                wp_nav_menu(array(
                    'theme_location' => 'primary',
                    'menu_id'        => 'primary-menu',
                    'menu_class'     => 'nav-menu',
                    'container'      => false,
                    'fallback_cb'    => function () {
                        $kontak = get_page_by_path('kontak');
                        $tentang = get_page_by_path('tentang');
                        $archive = get_post_type_archive_link('authemic_product');
                        echo '<ul id="primary-menu" class="nav-menu">';
                        echo '<li><a href="' . esc_url(home_url('/')) . '">' . esc_html__('Beranda', 'authemic-theme') . '</a></li>';
                        echo '<li><a href="' . esc_url($archive ?: home_url('/#produk')) . '">' . esc_html__('Tema & Plugin', 'authemic-theme') . '</a></li>';
                        echo '<li><a href="' . esc_url($tentang ? get_permalink($tentang) : home_url('/tentang')) . '">' . esc_html__('Tentang', 'authemic-theme') . '</a></li>';
                        echo '<li><a href="' . esc_url($kontak ? get_permalink($kontak) : home_url('/kontak')) . '">' . esc_html__('Kontak', 'authemic-theme') . '</a></li>';
                        echo '</ul>';
                    },
                ));
                ?>
            </nav>
        </div>
    </div>
</header>

<main id="content" class="site-main" role="main">
