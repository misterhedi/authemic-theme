<?php
/**
 * Archive Produk (Tema & Plugin)
 *
 * @package Authemic_Theme
 */

get_header();
?>

<div class="section">
    <div class="container">
        <header class="section-header">
            <span class="section-label"><?php esc_html_e('Tema & Plugin', 'authemic-theme'); ?></span>
            <h1 class="section-title"><?php post_type_archive_title(); ?></h1>
            <p class="section-desc"><?php esc_html_e('Pilih tema atau plugin WordPress yang sesuai kebutuhan Anda.', 'authemic-theme'); ?></p>
        </header>
        <div class="products-grid">
            <?php
            if (have_posts()) :
                while (have_posts()) : the_post();
                    $pid   = get_the_ID();
                    $type  = get_post_meta($pid, '_product_type', true) ?: 'theme';
                    $price = get_post_meta($pid, '_product_price', true);
                    $demo  = get_post_meta($pid, '_product_demo_url', true);
                    $buy   = get_permalink();
                    $label = $type === 'plugin' ? __('Plugin', 'authemic-theme') : __('Tema', 'authemic-theme');
                    ?>
                    <article class="product-card authemic-reveal">
                        <?php if (has_post_thumbnail()) : ?>
                            <a href="<?php echo esc_url(get_permalink()); ?>" class="product-thumb-link">
                                <?php the_post_thumbnail('medium', array('loading' => 'lazy', 'class' => 'product-card-image')); ?>
                            </a>
                        <?php else : ?>
                            <div class="product-icon" aria-hidden="true"><?php echo $type === 'plugin' ? '🔌' : '🎨'; ?></div>
                        <?php endif; ?>
                        <span class="product-type-badge"><?php echo esc_html($label); ?></span>
                        <h3 class="product-title"><a href="<?php echo esc_url(get_permalink()); ?>"><?php the_title(); ?></a></h3>
                        <p class="product-desc"><?php echo wp_kses_post(get_the_excerpt()); ?></p>
                        <?php if ($price) : ?>
                            <p class="product-meta"><?php echo esc_html(authemic_format_price($price)); ?></p>
                        <?php endif; ?>
                        <p style="margin-top:16px;margin-bottom:0;">
                            <a href="<?php echo esc_url($buy); ?>" class="btn btn-primary" style="width:100%;"><?php esc_html_e('Detail', 'authemic-theme'); ?></a>
                            <?php if ($demo) : ?>
                                <a href="<?php echo esc_url($demo); ?>" target="_blank" rel="noopener" class="btn btn-outline" style="width:100%;margin-top:8px;"><?php esc_html_e('Demo', 'authemic-theme'); ?></a>
                            <?php endif; ?>
                        </p>
                    </article>
                <?php
                endwhile;
                the_posts_pagination();
            else :
                ?>
                <p><?php esc_html_e('Belum ada produk.', 'authemic-theme'); ?></p>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php get_footer(); ?>
