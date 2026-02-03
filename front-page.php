<?php
/**
 * Front Page - Beranda untuk jualan Tema & Plugin WordPress
 *
 * Copyright (c) Mas Hedi. Authemic Theme by Mas Hedi. https://authemic.com
 *
 * @package Authemic_Theme
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>
<div class="site-layout-with-sidebar">
    <?php authemic_sidebar_menu(); ?>
    <div class="main-content-wrap">
<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <div class="hero-inner">
            <span class="hero-badge authemic-reveal"><?php echo esc_html(authemic_get_hero('hero_badge')); ?></span>
            <h1 class="hero-title authemic-reveal"><?php echo esc_html(authemic_get_hero('hero_title')); ?></h1>
            <p class="hero-desc authemic-reveal"><?php echo esc_html(authemic_get_hero('hero_desc')); ?></p>
            <div class="hero-actions authemic-reveal">
                <a href="<?php echo esc_url(authemic_get_hero('hero_cta_url')); ?>" class="btn btn-primary"><?php echo esc_html(authemic_get_hero('hero_cta_text')); ?></a>
                <a href="<?php echo esc_url(get_post_type_archive_link('authemic_product') ?: home_url('/#produk')); ?>" class="btn btn-outline"><?php esc_html_e('Lihat Semua Produk', 'authemic-theme'); ?></a>
            </div>
            <div class="hero-stats authemic-reveal">
                <div class="hero-stat">
                    <span class="hero-stat-value"><?php esc_html_e('Update', 'authemic-theme'); ?></span>
                    <span class="hero-stat-label"><?php esc_html_e('Gratis', 'authemic-theme'); ?></span>
                </div>
                <div class="hero-stat">
                    <span class="hero-stat-value"><?php esc_html_e('Dokumentasi', 'authemic-theme'); ?></span>
                    <span class="hero-stat-label"><?php esc_html_e('Lengkap', 'authemic-theme'); ?></span>
                </div>
                <div class="hero-stat">
                    <span class="hero-stat-value"><?php esc_html_e('Dukungan', 'authemic-theme'); ?></span>
                    <span class="hero-stat-label"><?php esc_html_e('Ramah', 'authemic-theme'); ?></span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Produk: Tema & Plugin -->
<section id="produk" class="section section-alt">
    <div class="container">
        <header class="section-header">
            <span class="section-label"><?php esc_html_e('Tema & Plugin', 'authemic-theme'); ?></span>
            <h2 class="section-title"><?php esc_html_e('Pilih Produk Sesuai Kebutuhan Situs Anda', 'authemic-theme'); ?></h2>
        </header>
        <div class="products-grid">
            <?php
            $product_query = new WP_Query(array(
                'post_type'      => 'authemic_product',
                'posts_per_page' => 6,
                'orderby'        => 'menu_order title',
                'order'          => 'ASC',
                'post_status'    => 'publish',
            ));

            if ($product_query->have_posts()) :
                while ($product_query->have_posts()) : $product_query->the_post();
                    $pid    = get_the_ID();
                    $type   = get_post_meta($pid, '_product_type', true) ?: 'theme';
                    $price  = get_post_meta($pid, '_product_price', true);
                    $demo   = get_post_meta($pid, '_product_demo_url', true);
                    $buy    = get_post_meta($pid, '_product_buy_url', true) ?: get_permalink();
                    $label  = $type === 'plugin' ? __('Plugin', 'authemic-theme') : __('Tema', 'authemic-theme');
                    ?>
                    <article class="product-card product-card-compact authemic-reveal">
                        <?php if (has_post_thumbnail()) : ?>
                            <a href="<?php echo esc_url(get_permalink()); ?>" class="product-thumb-link">
                                <?php the_post_thumbnail('medium', array('loading' => 'lazy', 'class' => 'product-card-image')); ?>
                            </a>
                        <?php else : ?>
                            <div class="product-icon" aria-hidden="true"><?php echo $type === 'plugin' ? '🔌' : '🎨'; ?></div>
                        <?php endif; ?>
                        <span class="product-type-badge"><?php echo esc_html($label); ?></span>
                        <h3 class="product-title"><a href="<?php echo esc_url(get_permalink()); ?>"><?php the_title(); ?></a></h3>
                        <div class="product-actions-inline">
                            <a href="<?php echo esc_url($buy); ?>" class="btn btn-primary"><?php esc_html_e('Detail / Beli', 'authemic-theme'); ?></a>
                            <?php if ($demo) : ?>
                                <a href="<?php echo esc_url($demo); ?>" target="_blank" rel="noopener" class="btn btn-outline"><?php esc_html_e('Demo', 'authemic-theme'); ?></a>
                            <?php endif; ?>
                        </div>
                    </article>
                <?php
                endwhile;
                wp_reset_postdata();
            else :
                // Placeholder jika belum ada produk
                $placeholders = array(
                    array('title' => __('Tema Bisnis', 'authemic-theme'), 'desc' => __('Tema modern untuk company profile dan landing page.', 'authemic-theme'), 'icon' => '🎨', 'type' => __('Tema', 'authemic-theme')),
                    array('title' => __('Plugin Pembayaran', 'authemic-theme'), 'desc' => __('Integrasi gateway pembayaran untuk WordPress.', 'authemic-theme'), 'icon' => '🔌', 'type' => __('Plugin', 'authemic-theme')),
                    array('title' => __('Tema Toko', 'authemic-theme'), 'desc' => __('Tema khusus untuk toko online dan WooCommerce.', 'authemic-theme'), 'icon' => '🛒', 'type' => __('Tema', 'authemic-theme')),
                );
                foreach ($placeholders as $p) :
                    ?>
                    <div class="product-card product-card-compact authemic-reveal">
                        <div class="product-icon" aria-hidden="true"><?php echo esc_html($p['icon']); ?></div>
                        <span class="product-type-badge"><?php echo esc_html($p['type']); ?></span>
                        <h3 class="product-title"><?php echo esc_html($p['title']); ?></h3>
                        <div class="product-actions-inline">
                            <a href="<?php echo esc_url(home_url('/kontak')); ?>" class="btn btn-primary"><?php esc_html_e('Hubungi Kami', 'authemic-theme'); ?></a>
                        </div>
                    </div>
                <?php endforeach;
            endif;
            ?>
        </div>
    </div>
</section>

<!-- Artikel Terbaru -->
<section id="artikel" class="section">
    <div class="container">
        <header class="section-header">
            <span class="section-label"><?php esc_html_e('Artikel', 'authemic-theme'); ?></span>
            <h2 class="section-title"><?php esc_html_e('Artikel Terbaru', 'authemic-theme'); ?></h2>
            <p class="section-desc"><?php esc_html_e('Tulisan terbaru dari kami seputar WordPress, tema, dan plugin.', 'authemic-theme'); ?></p>
        </header>
        <div class="blog-grid">
            <?php
            $blog_query = new WP_Query(array(
                'post_type'      => 'post',
                'posts_per_page' => 6,
                'orderby'        => 'date',
                'order'          => 'DESC',
                'post_status'    => 'publish',
            ));
            if ($blog_query->have_posts()) :
                while ($blog_query->have_posts()) : $blog_query->the_post();
                    ?>
                    <article class="blog-card authemic-reveal">
                        <?php if (has_post_thumbnail()) : ?>
                            <a href="<?php the_permalink(); ?>" class="blog-card-image-link">
                                <?php the_post_thumbnail('medium', array('loading' => 'lazy', 'class' => 'blog-card-image')); ?>
                            </a>
                        <?php endif; ?>
                        <div class="blog-card-body">
                            <time class="blog-card-date" datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo esc_html(get_the_date()); ?></time>
                            <h3 class="blog-card-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                            <p class="blog-card-excerpt"><?php echo wp_kses_post(has_excerpt() ? get_the_excerpt() : wp_trim_words(get_the_content(), 18)); ?></p>
                            <a href="<?php the_permalink(); ?>" class="blog-card-link"><?php esc_html_e('Baca selengkapnya', 'authemic-theme'); ?></a>
                        </div>
                    </article>
                <?php
                endwhile;
                wp_reset_postdata();
            else :
                ?>
                <p class="section-empty"><?php esc_html_e('Belum ada artikel.', 'authemic-theme'); ?></p>
            <?php endif; ?>
        </div>
        <?php
        $posts_page_id = get_option('page_for_posts');
        $blog_url = $posts_page_id ? get_permalink($posts_page_id) : home_url('/');
        if ($blog_query->found_posts > 0 && $blog_url) :
            ?>
            <p class="section-more"><a href="<?php echo esc_url($blog_url); ?>" class="btn btn-outline"><?php esc_html_e('Semua Artikel', 'authemic-theme'); ?></a></p>
        <?php endif; ?>
    </div>
</section>

<!-- Keunggulan -->
<section id="keunggulan" class="section">
    <div class="container">
        <header class="section-header">
            <span class="section-label"><?php esc_html_e('Keunggulan', 'authemic-theme'); ?></span>
            <h2 class="section-title"><?php esc_html_e('Mengapa Beli dari Authemic?', 'authemic-theme'); ?></h2>
            <p class="section-desc"><?php esc_html_e('Dedikasi untuk kualitas tema & plugin dan pengalaman pembeli yang baik.', 'authemic-theme'); ?></p>
        </header>
        <div class="features-grid">
            <div class="feature-item authemic-reveal">
                <span class="feature-icon" aria-hidden="true">🔄</span>
                <div>
                    <h3 class="feature-title"><?php esc_html_e('Update Berkala', 'authemic-theme'); ?></h3>
                    <p class="feature-desc"><?php esc_html_e('Update gratis untuk kompatibilitas WordPress dan keamanan.', 'authemic-theme'); ?></p>
                </div>
            </div>
            <div class="feature-item authemic-reveal">
                <span class="feature-icon" aria-hidden="true">📄</span>
                <div>
                    <h3 class="feature-title"><?php esc_html_e('Dokumentasi Lengkap', 'authemic-theme'); ?></h3>
                    <p class="feature-desc"><?php esc_html_e('Panduan instalasi dan penggunaan yang jelas.', 'authemic-theme'); ?></p>
                </div>
            </div>
            <div class="feature-item authemic-reveal">
                <span class="feature-icon" aria-hidden="true">💬</span>
                <div>
                    <h3 class="feature-title"><?php esc_html_e('Dukungan Ramah', 'authemic-theme'); ?></h3>
                    <p class="feature-desc"><?php esc_html_e('Tim siap membantu via chat atau email.', 'authemic-theme'); ?></p>
                </div>
            </div>
            <div class="feature-item authemic-reveal">
                <span class="feature-icon" aria-hidden="true">📜</span>
                <div>
                    <h3 class="feature-title"><?php esc_html_e('Lisensi Jelas', 'authemic-theme'); ?></h3>
                    <p class="feature-desc"><?php esc_html_e('Hak penggunaan jelas, GPL-friendly sesuai kebijakan.', 'authemic-theme'); ?></p>
                </div>
            </div>
        </div>
    </div>
</section>

    </div><!-- .main-content-wrap -->
</div><!-- .site-layout-with-sidebar -->
<?php get_footer(); ?>
