<?php
/**
 * 404 template
 *
 * @package Authemic_Theme
 */

get_header();
?>

<div class="container">
    <div class="content-area" style="text-align:center;padding:80px 24px;">
        <h1 class="entry-title" style="font-size:4rem;margin-bottom:16px;">404</h1>
        <p style="font-size:1.2rem;color:var(--color-text-muted);margin-bottom:24px;"><?php esc_html_e('Halaman tidak ditemukan.', 'authemic-theme'); ?></p>
        <a href="<?php echo esc_url(home_url('/')); ?>" class="btn btn-primary"><?php esc_html_e('Kembali ke Beranda', 'authemic-theme'); ?></a>
    </div>
</div>

<?php get_footer(); ?>
