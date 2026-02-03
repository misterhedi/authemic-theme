<?php
/**
 * Footer template
 *
 * Copyright (c) Mas Hedi. Authemic Theme by Mas Hedi. https://authemic.com
 *
 * @package Authemic_Theme
 */

if (!defined('ABSPATH')) {
    exit;
}
?>

</main><!-- #content -->

<?php if (is_front_page()) : ?>
<section id="cta" class="cta-section">
    <div class="container">
        <div class="cta-inner">
            <h2 class="cta-title"><?php echo esc_html(get_theme_mod('cta_title', __('Siap Tingkatkan Situs WordPress Anda?', 'authemic-theme'))); ?></h2>
            <p class="cta-desc"><?php echo esc_html(get_theme_mod('cta_desc', __('Hubungi kami untuk konsultasi atau beli tema & plugin. Dukungan ramah dan dokumentasi lengkap.', 'authemic-theme'))); ?></p>
            <a href="<?php echo esc_url(get_theme_mod('cta_button_url', '/kontak')); ?>" class="btn btn-accent"><?php echo esc_html(get_theme_mod('cta_button_text', __('Hubungi Kami', 'authemic-theme'))); ?></a>
        </div>
    </div>
</section>
<?php endif; ?>

<footer id="colophon" class="site-footer" role="contentinfo">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-brand">
                <?php if (function_exists('authemic_footer_logo') && authemic_footer_logo()) : ?>
                <?php elseif (has_custom_logo()) : ?>
                    <a href="<?php echo esc_url(home_url('/')); ?>" rel="home"><?php the_custom_logo(); ?></a>
                <?php else : ?>
                    <h3 class="site-title"><a href="<?php echo esc_url(home_url('/')); ?>" rel="home"><?php bloginfo('name'); ?></a></h3>
                <?php endif; ?>
                <p class="site-description"><?php bloginfo('description'); ?></p>
            </div>
            <?php if (is_active_sidebar('footer-1')) : ?>
                <?php dynamic_sidebar('footer-1'); ?>
            <?php else : ?>
                <div class="footer-widget">
                    <h4><?php esc_html_e('Produk', 'authemic-theme'); ?></h4>
                    <ul>
                        <li><a href="<?php echo esc_url(get_post_type_archive_link('authemic_product')) ?: home_url('/#produk'); ?>"><?php esc_html_e('Tema & Plugin', 'authemic-theme'); ?></a></li>
                        <li><a href="<?php echo esc_url(home_url('/#keunggulan')); ?>"><?php esc_html_e('Keunggulan', 'authemic-theme'); ?></a></li>
                        <li><a href="<?php echo esc_url(home_url('/#cta')); ?>"><?php esc_html_e('Kontak', 'authemic-theme'); ?></a></li>
                    </ul>
                </div>
            <?php endif; ?>
            <?php if (is_active_sidebar('footer-2')) : ?>
                <?php dynamic_sidebar('footer-2'); ?>
            <?php else : ?>
                <div class="footer-widget">
                    <h4><?php esc_html_e('Perusahaan', 'authemic-theme'); ?></h4>
                    <ul>
                        <li><a href="<?php echo esc_url(home_url('/tentang')); ?>"><?php esc_html_e('Tentang Kami', 'authemic-theme'); ?></a></li>
                        <li><a href="<?php echo esc_url(home_url('/kontak')); ?>"><?php esc_html_e('Kontak', 'authemic-theme'); ?></a></li>
                        <li><a href="<?php echo esc_url('https://authemic.com/license'); ?>" target="_blank" rel="noopener"><?php esc_html_e('Lisensi', 'authemic-theme'); ?></a></li>
                    </ul>
                </div>
            <?php endif; ?>
            <?php if (is_active_sidebar('footer-3')) : ?>
                <?php dynamic_sidebar('footer-3'); ?>
            <?php endif; ?>
        </div>
        <div class="footer-bottom">
            <?php echo esc_html(get_theme_mod('footer_copyright', sprintf('© %s %s. All rights reserved.', date('Y'), get_bloginfo('name')))); ?>
            <?php if (function_exists('authemic_the_footer_credit')) {
                authemic_the_footer_credit();
            } ?>
        </div>
    </div>
</footer>

</div><!-- .site-wrapper -->

<?php wp_footer(); ?>
</body>
</html>
