<?php
/**
 * Single Produk (Tema & Plugin) template
 *
 * @package Authemic_Theme
 */

get_header();
?>

<div class="container">
    <div class="content-area">
        <?php while (have_posts()) : the_post();
            $pid   = get_the_ID();
            $type  = get_post_meta($pid, '_product_type', true) ?: 'theme';
            $price = get_post_meta($pid, '_product_price', true);
            $demo  = get_post_meta($pid, '_product_demo_url', true);
            $buy   = get_post_meta($pid, '_product_buy_url', true) ?: home_url('/kontak');
            $label = $type === 'plugin' ? __('Plugin', 'authemic-theme') : __('Tema', 'authemic-theme');
            ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                <header class="entry-header">
                    <span class="section-label"><?php echo esc_html($label); ?></span>
                    <h1 class="entry-title"><?php the_title(); ?></h1>
                    <?php if (has_post_thumbnail()) : ?>
                        <div class="post-thumbnail authemic-reveal">
                            <?php the_post_thumbnail('large', array('loading' => 'lazy')); ?>
                        </div>
                    <?php endif; ?>
                    <div class="product-meta-row">
                        <?php if ($price) : ?>
                            <span class="product-price"><?php echo esc_html(authemic_format_price($price)); ?></span>
                        <?php endif; ?>
                        <?php if ($demo) : ?>
                            <a href="<?php echo esc_url($demo); ?>" target="_blank" rel="noopener" class="btn btn-outline"><?php esc_html_e('Lihat Demo', 'authemic-theme'); ?></a>
                        <?php endif; ?>
                    </div>
                </header>
                <div class="entry-content">
                    <?php the_content(); ?>
                </div>
                <p class="product-actions">
                    <a href="<?php echo esc_url($buy); ?>" class="btn btn-primary"><?php esc_html_e('Beli Sekarang', 'authemic-theme'); ?></a>
                    <a href="<?php echo esc_url(get_post_type_archive_link('authemic_product')); ?>" class="btn btn-outline"><?php esc_html_e('Lihat Semua Produk', 'authemic-theme'); ?></a>
                </p>
            </article>
        <?php endwhile; ?>
    </div>
</div>

<?php get_footer(); ?>
