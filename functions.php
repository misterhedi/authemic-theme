<?php
/**
 * Authemic Theme Functions and Definitions
 *
 * Tema WordPress untuk jualan tema & plugin. Kompatibel dengan plugin Authemic (Duitku, WhatsApp, SEO, Mobile).
 * Copyright (c) Mas Hedi. Authemic Theme by Mas Hedi. https://authemic.com
 *
 * @package Authemic_Theme
 * @author  Mas Hedi
 * @version 1.0.0
 */

if (!defined('ABSPATH')) {
    exit;
}

define('AUTHEMIC_VERSION', '1.0.0');
define('AUTHEMIC_DIR', get_template_directory());
define('AUTHEMIC_URI', get_template_directory_uri());

require_once AUTHEMIC_DIR . '/inc/theme-identity.php';
require_once AUTHEMIC_DIR . '/inc/template-tags.php';

/**
 * Theme Setup
 */
function authemic_setup() {
    load_theme_textdomain('authemic-theme', AUTHEMIC_DIR . '/languages');

    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script'));
    add_theme_support('customize-selective-refresh-widgets');
    add_theme_support('responsive-embeds');
    add_theme_support('align-wide');
    add_theme_support('wp-block-styles');

    add_theme_support('custom-logo', array(
        'height'      => 80,
        'width'       => 280,
        'flex-height' => true,
        'flex-width'  => true,
        'header-text' => array('site-title', 'site-description'),
    ));

    add_theme_support('custom-background', array(
        'default-color' => 'ffffff',
    ));

    register_nav_menus(array(
        'primary' => __('Menu Utama', 'authemic-theme'),
        'footer'  => __('Menu Footer', 'authemic-theme'),
    ));
}
add_action('after_setup_theme', 'authemic_setup');

/**
 * Content width
 */
function authemic_content_width() {
    $GLOBALS['content_width'] = apply_filters('authemic_content_width', 1200);
}
add_action('after_setup_theme', 'authemic_content_width', 0);

/**
 * Enqueue scripts and styles
 */
function authemic_scripts() {
    wp_enqueue_style(
        'authemic-google-fonts',
        'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap',
        array(),
        null
    );

    wp_enqueue_style(
        'authemic-style',
        get_stylesheet_uri(),
        array('authemic-google-fonts'),
        AUTHEMIC_VERSION
    );

    if (file_exists(AUTHEMIC_DIR . '/assets/css/theme.css')) {
        wp_enqueue_style(
            'authemic-theme',
            AUTHEMIC_URI . '/assets/css/theme.css',
            array('authemic-style'),
            AUTHEMIC_VERSION
        );
    }

    wp_enqueue_script(
        'authemic-main',
        AUTHEMIC_URI . '/assets/js/main.js',
        array('jquery'),
        AUTHEMIC_VERSION,
        true
    );
}
add_action('wp_enqueue_scripts', 'authemic_scripts');

/**
 * Widget areas
 */
function authemic_widgets_init() {
    register_sidebar(array(
        'name'          => __('Sidebar', 'authemic-theme'),
        'id'            => 'sidebar-1',
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ));

    foreach (array('footer-1', 'footer-2', 'footer-3') as $i => $id) {
        register_sidebar(array(
            'name'          => sprintf(__('Footer %d', 'authemic-theme'), $i + 1),
            'id'            => $id,
            'before_widget' => '<div id="%1$s" class="footer-widget %2$s">',
            'after_widget'  => '</div>',
            'before_title'  => '<h4>',
            'after_title'   => '</h4>',
        ));
    }
}
add_action('widgets_init', 'authemic_widgets_init');

/**
 * Customizer
 */
function authemic_customize_register($wp_customize) {
    // Hero
    $wp_customize->add_section('authemic_hero', array(
        'title'    => __('Hero / Beranda', 'authemic-theme'),
        'priority' => 30,
    ));

    $wp_customize->add_setting('hero_badge', array(
        'default'           => __('Tema & Plugin WordPress', 'authemic-theme'),
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('hero_badge', array(
        'label'   => __('Badge Teks', 'authemic-theme'),
        'section' => 'authemic_hero',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('hero_title', array(
        'default'           => __('Tema & Plugin WordPress Profesional untuk Situs Anda', 'authemic-theme'),
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('hero_title', array(
        'label'   => __('Judul Hero', 'authemic-theme'),
        'section' => 'authemic_hero',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('hero_desc', array(
        'default'           => __('Koleksi tema dan plugin berkualitas dari Authemic. Dukungan update, dokumentasi lengkap, dan lisensi jelas.', 'authemic-theme'),
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    $wp_customize->add_control('hero_desc', array(
        'label'   => __('Deskripsi Hero', 'authemic-theme'),
        'section' => 'authemic_hero',
        'type'    => 'textarea',
    ));

    $wp_customize->add_setting('hero_cta_text', array(
        'default'           => __('Lihat Produk', 'authemic-theme'),
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('hero_cta_text', array(
        'label'   => __('Teks Tombol CTA', 'authemic-theme'),
        'section' => 'authemic_hero',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('hero_cta_url', array(
        'default'           => '#produk',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control('hero_cta_url', array(
        'label'   => __('URL Tombol CTA', 'authemic-theme'),
        'section' => 'authemic_hero',
        'type'    => 'url',
    ));

    // CTA Section
    $wp_customize->add_section('authemic_cta', array(
        'title'    => __('CTA Section', 'authemic-theme'),
        'priority' => 35,
    ));

    $wp_customize->add_setting('cta_title', array(
        'default'           => __('Siap Tingkatkan Situs WordPress Anda?', 'authemic-theme'),
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('cta_title', array(
        'label'   => __('Judul CTA', 'authemic-theme'),
        'section' => 'authemic_cta',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('cta_desc', array(
        'default'           => __('Hubungi kami untuk konsultasi atau beli tema & plugin. Dukungan ramah dan dokumentasi lengkap.', 'authemic-theme'),
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    $wp_customize->add_control('cta_desc', array(
        'label'   => __('Deskripsi CTA', 'authemic-theme'),
        'section' => 'authemic_cta',
        'type'    => 'textarea',
    ));

    $wp_customize->add_setting('cta_button_text', array(
        'default'           => __('Hubungi Kami', 'authemic-theme'),
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('cta_button_text', array(
        'label'   => __('Teks Tombol CTA', 'authemic-theme'),
        'section' => 'authemic_cta',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('cta_button_url', array(
        'default'           => '/kontak',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control('cta_button_url', array(
        'label'   => __('URL Tombol CTA', 'authemic-theme'),
        'section' => 'authemic_cta',
        'type'    => 'url',
    ));

    // Footer
    $wp_customize->add_section('authemic_footer', array(
        'title'    => __('Footer', 'authemic-theme'),
        'priority' => 40,
    ));

    $wp_customize->add_setting('footer_copyright', array(
        'default'           => sprintf('© %s %s. All rights reserved.', date('Y'), get_bloginfo('name')),
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('footer_copyright', array(
        'label'   => __('Teks Copyright', 'authemic-theme'),
        'section' => 'authemic_footer',
        'type'    => 'text',
    ));

    // Kontak
    $wp_customize->add_section('authemic_contact', array(
        'title'    => __('Info Kontak', 'authemic-theme'),
        'priority' => 45,
    ));

    $wp_customize->add_setting('contact_phone', array(
        'default'           => '',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('contact_phone', array(
        'label'   => __('Telepon / WA', 'authemic-theme'),
        'section' => 'authemic_contact',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('contact_email', array(
        'default'           => '',
        'sanitize_callback' => 'sanitize_email',
    ));
    $wp_customize->add_control('contact_email', array(
        'label'   => __('Email', 'authemic-theme'),
        'section' => 'authemic_contact',
        'type'    => 'email',
    ));

    $wp_customize->add_setting('contact_address', array(
        'default'           => '',
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    $wp_customize->add_control('contact_address', array(
        'label'   => __('Alamat', 'authemic-theme'),
        'section' => 'authemic_contact',
        'type'    => 'textarea',
    ));

    // Lisensi & Kredit
    $wp_customize->add_section('authemic_license', array(
        'title'       => __('Lisensi & Kredit Tema', 'authemic-theme'),
        'description' => sprintf(
            __('Tema Authemic Theme by Mas Hedi. Lisensi: %s', 'authemic-theme'),
            '<a href="https://authemic.com/license" target="_blank" rel="noopener">authemic.com/license</a>'
        ),
        'priority'    => 50,
    ));

    $wp_customize->add_setting('authemic_license_key', array(
        'default'           => '',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('authemic_license_key', array(
        'label'       => __('Kode Lisensi', 'authemic-theme'),
        'section'     => 'authemic_license',
        'type'        => 'text',
        'description' => __('Dapatkan lisensi di authemic.com/license untuk menyembunyikan kredit di footer.', 'authemic-theme'),
    ));

    $wp_customize->add_setting('authemic_hide_credit', array(
        'default'           => '0',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('authemic_hide_credit', array(
        'label'       => __('Sembunyikan kredit tema di footer', 'authemic-theme'),
        'section'     => 'authemic_license',
        'type'        => 'checkbox',
    ));

    // Warna & Tampilan
    $wp_customize->add_section('authemic_colors', array(
        'title'       => __('Warna & Tampilan', 'authemic-theme'),
        'priority'    => 35,
    ));

    $wp_customize->add_setting('authemic_color_preset', array(
        'default'           => 'indigo_violet',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('authemic_color_preset', array(
        'label'   => __('Paket Warna', 'authemic-theme'),
        'section' => 'authemic_colors',
        'type'    => 'select',
        'choices' => array(
            'indigo_violet' => __('Indigo & Violet (Default)', 'authemic-theme'),
            'emerald'       => __('Emerald / Hijau Modern', 'authemic-theme'),
            'slate_blue'    => __('Slate & Biru', 'authemic-theme'),
            'rose'          => __('Rose / Pink Modern', 'authemic-theme'),
            'custom'        => __('Kustom', 'authemic-theme'),
        ),
    ));

    $wp_customize->add_setting('authemic_color_primary', array(
        'default'           => '#6366F1',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'authemic_color_primary', array(
        'label' => __('Warna Utama', 'authemic-theme'),
        'section' => 'authemic_colors',
    )));

    $wp_customize->add_setting('authemic_color_accent', array(
        'default'           => '#8B5CF6',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'authemic_color_accent', array(
        'label' => __('Warna Aksen', 'authemic-theme'),
        'section' => 'authemic_colors',
    )));

    $wp_customize->add_setting('authemic_footer_logo', array(
        'default'           => 0,
        'sanitize_callback' => 'absint',
    ));
    $wp_customize->add_control(new WP_Customize_Media_Control($wp_customize, 'authemic_footer_logo', array(
        'label'       => __('Logo Footer (opsional)', 'authemic-theme'),
        'section'     => 'authemic_colors',
        'mime_type'   => 'image',
    )));

    // Sidebar sticky (menu kiri - tombol CTA & search)
    $wp_customize->add_section('authemic_sidebar_menu', array(
        'title'       => __('Sidebar Menu (Sticky)', 'authemic-theme'),
        'description' => __('Tombol dan link di bawah menu sidebar kiri.', 'authemic-theme'),
        'priority'    => 36,
    ));
    $wp_customize->add_setting('sidebar_cta_1_text', array('default' => __('Lihat Produk', 'authemic-theme'), 'sanitize_callback' => 'sanitize_text_field'));
    $wp_customize->add_control('sidebar_cta_1_text', array('label' => __('Tombol 1 - Teks', 'authemic-theme'), 'section' => 'authemic_sidebar_menu', 'type' => 'text'));
    $wp_customize->add_setting('sidebar_cta_1_url', array('default' => '', 'sanitize_callback' => 'esc_url_raw'));
    $wp_customize->add_control('sidebar_cta_1_url', array('label' => __('Tombol 1 - URL', 'authemic-theme'), 'section' => 'authemic_sidebar_menu', 'type' => 'url'));
    $wp_customize->add_setting('sidebar_cta_2_text', array('default' => __('Hubungi Kami', 'authemic-theme'), 'sanitize_callback' => 'sanitize_text_field'));
    $wp_customize->add_control('sidebar_cta_2_text', array('label' => __('Tombol 2 - Teks', 'authemic-theme'), 'section' => 'authemic_sidebar_menu', 'type' => 'text'));
    $wp_customize->add_setting('sidebar_cta_2_url', array('default' => '', 'sanitize_callback' => 'esc_url_raw'));
    $wp_customize->add_control('sidebar_cta_2_url', array('label' => __('Tombol 2 - URL', 'authemic-theme'), 'section' => 'authemic_sidebar_menu', 'type' => 'url'));
    $wp_customize->add_setting('sidebar_lihat_semua_text', array('default' => __('Lihat Semua Tema', 'authemic-theme'), 'sanitize_callback' => 'sanitize_text_field'));
    $wp_customize->add_control('sidebar_lihat_semua_text', array('label' => __('Link "Lihat Semua" - Teks', 'authemic-theme'), 'section' => 'authemic_sidebar_menu', 'type' => 'text'));
    $wp_customize->add_setting('sidebar_lihat_semua_url', array('default' => '', 'sanitize_callback' => 'esc_url_raw'));
    $wp_customize->add_control('sidebar_lihat_semua_url', array('label' => __('Link "Lihat Semua" - URL', 'authemic-theme'), 'section' => 'authemic_sidebar_menu', 'type' => 'url'));
    $wp_customize->add_setting('sidebar_search_placeholder', array('default' => __('Cari Tema...', 'authemic-theme'), 'sanitize_callback' => 'sanitize_text_field'));
    $wp_customize->add_control('sidebar_search_placeholder', array('label' => __('Placeholder kotak pencarian', 'authemic-theme'), 'section' => 'authemic_sidebar_menu', 'type' => 'text'));

    // Slot Iklan di sidebar artikel (single post)
    $wp_customize->add_section('authemic_single_sidebar', array(
        'title'       => __('Sidebar Artikel (Single Post)', 'authemic-theme'),
        'description' => __('Tampil hanya di halaman artikel (single post). Gunakan untuk promosi tema & plugin atau iklan.', 'authemic-theme'),
        'priority'    => 37,
    ));

    $wp_customize->add_setting('single_sidebar_ad', array(
        'default'           => '',
        'sanitize_callback' => function ($value) {
            return wp_kses_post($value);
        },
    ));
    $wp_customize->add_control('single_sidebar_ad', array(
        'label'       => __('Slot Iklan / Promo (HTML)', 'authemic-theme'),
        'description' => __('HTML atau shortcode [authemic_promo]. Lihat README tema untuk cara pakai shortcode.', 'authemic-theme'),
        'section'     => 'authemic_single_sidebar',
        'type'        => 'textarea',
        'input_attrs' => array('rows' => 8),
    ));
}
add_action('customize_register', 'authemic_customize_register');

/**
 * Shortcode: Blok promo tema/plugin untuk sidebar artikel
 *
 * Contoh: [authemic_promo title="Authemic Theme" url="https://authemic.com" button="Beli Sekarang"]
 * Atribut: title, desc, url, button, image (URL gambar opsional)
 */
function authemic_shortcode_promo($atts) {
    $atts = shortcode_atts(array(
        'title'   => __('Tema & Plugin WordPress', 'authemic-theme'),
        'desc'    => __('Tema dan plugin berkualitas. Update gratis, dokumentasi lengkap.', 'authemic-theme'),
        'url'     => home_url('/'),
        'button'  => __('Lihat Produk', 'authemic-theme'),
        'image'   => '',
    ), $atts, 'authemic_promo');

    $title   = sanitize_text_field($atts['title']);
    $desc    = sanitize_text_field($atts['desc']);
    $url     = esc_url_raw($atts['url']);
    $button  = sanitize_text_field($atts['button']);
    $img_url = !empty($atts['image']) ? esc_url_raw($atts['image']) : '';

    ob_start();
    ?>
    <div class="authemic-promo-box">
        <?php if ($img_url) : ?>
            <a href="<?php echo esc_url($url); ?>" class="authemic-promo-image-link" target="_blank" rel="noopener noreferrer">
                <img src="<?php echo esc_url($img_url); ?>" alt="" loading="lazy" class="authemic-promo-image">
            </a>
        <?php endif; ?>
        <div class="authemic-promo-body">
            <h4 class="authemic-promo-title"><?php echo esc_html($title); ?></h4>
            <p class="authemic-promo-desc"><?php echo esc_html($desc); ?></p>
            <a href="<?php echo esc_url($url); ?>" class="btn btn-primary authemic-promo-btn" target="_blank" rel="noopener noreferrer"><?php echo esc_html($button); ?></a>
        </div>
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode('authemic_promo', 'authemic_shortcode_promo');

/**
 * Customizer CSS (preset warna)
 */
function authemic_customizer_css() {
    $preset  = get_theme_mod('authemic_color_preset', 'indigo_violet');
    $primary = get_theme_mod('authemic_color_primary', '#6366F1');
    $accent  = get_theme_mod('authemic_color_accent', '#8B5CF6');

    $presets = array(
        'indigo_violet' => array(
            'primary' => '#6366F1', 'primary_dark' => '#4F46E5', 'primary_light' => '#818CF8',
            'accent' => '#8B5CF6', 'accent_dark' => '#7C3AED',
            'dark' => '#1E1B4B', 'dark_soft' => '#312E81',
            'bg' => '#FFFFFF', 'bg_alt' => '#F8FAFC',
            'text' => '#1E293B', 'text_muted' => '#64748B', 'border' => '#E2E8F0',
        ),
        'emerald' => array(
            'primary' => '#10B981', 'primary_dark' => '#059669', 'primary_light' => '#34D399',
            'accent' => '#06B6D4', 'accent_dark' => '#0891B2',
            'dark' => '#064E3B', 'dark_soft' => '#065F46',
            'bg' => '#FFFFFF', 'bg_alt' => '#ECFDF5',
            'text' => '#1E293B', 'text_muted' => '#64748B', 'border' => '#E2E8F0',
        ),
        'slate_blue' => array(
            'primary' => '#3B82F6', 'primary_dark' => '#2563EB', 'primary_light' => '#60A5FA',
            'accent' => '#0EA5E9', 'accent_dark' => '#0284C7',
            'dark' => '#0F172A', 'dark_soft' => '#1E293B',
            'bg' => '#FFFFFF', 'bg_alt' => '#F8FAFC',
            'text' => '#1E293B', 'text_muted' => '#64748B', 'border' => '#E2E8F0',
        ),
        'rose' => array(
            'primary' => '#F43F5E', 'primary_dark' => '#E11D48', 'primary_light' => '#FB7185',
            'accent' => '#A855F7', 'accent_dark' => '#9333EA',
            'dark' => '#4C0519', 'dark_soft' => '#831843',
            'bg' => '#FFFFFF', 'bg_alt' => '#FFF1F2',
            'text' => '#1E293B', 'text_muted' => '#64748B', 'border' => '#E2E8F0',
        ),
        'custom' => array(
            'primary' => $primary, 'primary_dark' => $primary, 'primary_light' => $primary,
            'accent' => $accent, 'accent_dark' => $accent,
            'dark' => '#1E1B4B', 'dark_soft' => '#312E81',
            'bg' => '#FFFFFF', 'bg_alt' => '#F8FAFC',
            'text' => '#1E293B', 'text_muted' => '#64748B', 'border' => '#E2E8F0',
        ),
    );

    if (!isset($presets[$preset])) {
        $preset = 'indigo_violet';
    }
    $c = $presets[$preset];

    $css = ':root{';
    $css .= '--color-primary:' . esc_attr($c['primary']) . ';';
    $css .= '--color-primary-dark:' . esc_attr($c['primary_dark']) . ';';
    $css .= '--color-primary-light:' . esc_attr($c['primary_light']) . ';';
    $css .= '--color-accent:' . esc_attr($c['accent']) . ';';
    $css .= '--color-accent-dark:' . esc_attr($c['accent_dark']) . ';';
    $css .= '--color-dark:' . esc_attr($c['dark']) . ';';
    $css .= '--color-dark-soft:' . esc_attr($c['dark_soft']) . ';';
    $css .= '--color-bg:' . esc_attr($c['bg']) . ';';
    $css .= '--color-bg-alt:' . esc_attr($c['bg_alt']) . ';';
    $css .= '--color-text:' . esc_attr($c['text']) . ';';
    $css .= '--color-text-muted:' . esc_attr($c['text_muted']) . ';';
    $css .= '--color-border:' . esc_attr($c['border']) . ';';
    $css .= '}';
    wp_add_inline_style('authemic-style', $css);
}
add_action('wp_enqueue_scripts', 'authemic_customizer_css', 20);

/**
 * Lazy load images in content
 */
function authemic_content_lazy_load($content) {
    if (is_admin() || is_feed()) {
        return $content;
    }
    $content = preg_replace_callback('/<img([^>]+)>/i', function ($m) {
        $img = $m[0];
        if (strpos($img, 'loading=') !== false) {
            return $img;
        }
        return str_replace('<img', '<img loading="lazy"', $img);
    }, $content);
    return $content;
}
add_filter('the_content', 'authemic_content_lazy_load', 15);

/**
 * Footer logo (optional)
 */
function authemic_footer_logo() {
    $logo_id = get_theme_mod('authemic_footer_logo', 0);
    if ($logo_id) {
        echo '<a href="' . esc_url(home_url('/')) . '" rel="home">';
        echo wp_get_attachment_image($logo_id, 'medium', false, array('loading' => 'lazy'));
        echo '</a>';
        return true;
    }
    return false;
}

/**
 * Hero options helper
 */
function authemic_get_hero($key) {
    $defaults = array(
        'hero_badge'    => __('Tema & Plugin WordPress', 'authemic-theme'),
        'hero_title'    => __('Tema & Plugin WordPress Profesional untuk Situs Anda', 'authemic-theme'),
        'hero_desc'     => __('Koleksi tema dan plugin berkualitas dari Authemic. Dukungan update, dokumentasi lengkap, dan lisensi jelas.', 'authemic-theme'),
        'hero_cta_text' => __('Lihat Produk', 'authemic-theme'),
        'hero_cta_url'  => '#produk',
    );
    return get_theme_mod($key, $defaults[$key] ?? '');
}

/**
 * Admin footer credit
 */
function authemic_admin_footer_credit($text) {
    $credit = authemic_get_theme_credit();
    $url    = defined('AUTHEMIC_AUTHOR_URI') ? AUTHEMIC_AUTHOR_URI : 'https://authemic.com';
    return $text . ' &middot; <a href="' . esc_url($url) . '" rel="noopener" target="_blank">' . esc_html($credit) . '</a>';
}
add_filter('admin_footer_text', 'authemic_admin_footer_credit');

/**
 * Admin license notice
 */
function authemic_admin_license_notice() {
    if (!current_user_can('edit_theme_options')) {
        return;
    }
    $dismissed = get_user_meta(get_current_user_id(), 'authemic_credit_notice_dismissed', true);
    if ($dismissed || get_theme_mod('authemic_license_key', '')) {
        return;
    }
    $license_url = defined('AUTHEMIC_LICENSE_URI') ? AUTHEMIC_LICENSE_URI : 'https://authemic.com/license';
    ?>
    <div class="notice notice-info" style="position:relative;">
        <p>
            <strong><?php echo esc_html(authemic_get_theme_credit()); ?></strong>
            <?php esc_html_e('— Tema berlisensi. Dilarang menghapus atribusi tanpa izin.', 'authemic-theme'); ?>
            <a href="<?php echo esc_url($license_url); ?>" target="_blank" rel="noopener"><?php esc_html_e('Info lisensi', 'authemic-theme'); ?></a>
            <a href="<?php echo esc_url(admin_url('customize.php?autofocus[section]=authemic_license')); ?>" class="button button-small" style="margin-left:8px;"><?php esc_html_e('Pengaturan', 'authemic-theme'); ?></a>
            <a href="<?php echo esc_url(wp_nonce_url(admin_url('admin-ajax.php?action=authemic_dismiss_credit_notice'), 'authemic_dismiss_credit')); ?>" class="notice-dismiss"><span class="screen-reader-text"><?php esc_html_e('Tutup', 'authemic-theme'); ?></span></a>
        </p>
    </div>
    <?php
}
add_action('admin_notices', 'authemic_admin_license_notice');

/**
 * AJAX dismiss notice
 */
function authemic_ajax_dismiss_credit_notice() {
    if (!isset($_GET['_wpnonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_GET['_wpnonce'])), 'authemic_dismiss_credit')) {
        wp_safe_redirect(admin_url());
        exit;
    }
    if (!current_user_can('edit_theme_options')) {
        wp_safe_redirect(admin_url());
        exit;
    }
    update_user_meta(get_current_user_id(), 'authemic_credit_notice_dismissed', '1');
    wp_safe_redirect(wp_get_referer() ?: admin_url());
    exit;
}
add_action('wp_ajax_authemic_dismiss_credit_notice', 'authemic_ajax_dismiss_credit_notice');

/**
 * Custom Post Type: Produk (Tema & Plugin)
 */
function authemic_register_product_post_type() {
    $labels = array(
        'name'               => __('Produk', 'authemic-theme'),
        'singular_name'      => __('Produk', 'authemic-theme'),
        'menu_name'          => __('Tema & Plugin', 'authemic-theme'),
        'add_new'            => __('Tambah Produk', 'authemic-theme'),
        'add_new_item'       => __('Tambah Produk Baru', 'authemic-theme'),
        'edit_item'          => __('Edit Produk', 'authemic-theme'),
        'new_item'           => __('Produk Baru', 'authemic-theme'),
        'view_item'          => __('Lihat Produk', 'authemic-theme'),
        'search_items'       => __('Cari Produk', 'authemic-theme'),
        'not_found'          => __('Tidak ada produk.', 'authemic-theme'),
        'not_found_in_trash' => __('Tidak ada produk di trash.', 'authemic-theme'),
    );

    register_post_type('authemic_product', array(
        'labels'             => $labels,
        'public'             => true,
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'query_var'          => true,
        'rewrite'            => array('slug' => 'produk'),
        'capability_type'    => 'post',
        'has_archive'        => true,
        'hierarchical'       => false,
        'menu_position'      => 20,
        'menu_icon'          => 'dashicons-products',
        'supports'           => array('title', 'editor', 'thumbnail', 'excerpt'),
    ));
}
add_action('init', 'authemic_register_product_post_type');

/**
 * Meta box: tipe produk, harga, demo URL, beli URL
 */
function authemic_product_meta_boxes() {
    add_meta_box(
        'authemic_product_details',
        __('Detail Produk', 'authemic-theme'),
        'authemic_product_meta_box_callback',
        'authemic_product',
        'normal'
    );
}

function authemic_product_meta_box_callback($post) {
    wp_nonce_field('authemic_product_save', 'authemic_product_nonce');
    $type    = get_post_meta($post->ID, '_product_type', true) ?: 'theme';
    $price   = get_post_meta($post->ID, '_product_price', true);
    $demo    = get_post_meta($post->ID, '_product_demo_url', true);
    $buy     = get_post_meta($post->ID, '_product_buy_url', true);
    ?>
    <p>
        <label for="product_type"><strong><?php esc_html_e('Tipe', 'authemic-theme'); ?></strong></label><br>
        <select id="product_type" name="product_type">
            <option value="theme" <?php selected($type, 'theme'); ?>><?php esc_html_e('Tema', 'authemic-theme'); ?></option>
            <option value="plugin" <?php selected($type, 'plugin'); ?>><?php esc_html_e('Plugin', 'authemic-theme'); ?></option>
        </select>
    </p>
    <p>
        <label for="product_price"><strong><?php esc_html_e('Harga (Rp)', 'authemic-theme'); ?></strong></label><br>
        <input type="text" id="product_price" name="product_price" value="<?php echo esc_attr($price); ?>" placeholder="199000" style="width:100%;max-width:200px;">
    </p>
    <p>
        <label for="product_demo_url"><strong><?php esc_html_e('URL Demo', 'authemic-theme'); ?></strong></label><br>
        <input type="url" id="product_demo_url" name="product_demo_url" value="<?php echo esc_url($demo); ?>" style="width:100%;max-width:400px;">
    </p>
    <p>
        <label for="product_buy_url"><strong><?php esc_html_e('URL Beli / Kontak', 'authemic-theme'); ?></strong></label><br>
        <input type="url" id="product_buy_url" name="product_buy_url" value="<?php echo esc_url($buy); ?>" placeholder="<?php echo esc_attr(home_url('/kontak')); ?>" style="width:100%;max-width:400px;">
    </p>
    <?php
}

function authemic_product_save_meta($post_id) {
    if (!isset($_POST['authemic_product_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['authemic_product_nonce'])), 'authemic_product_save')) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE || !current_user_can('edit_post', $post_id)) {
        return;
    }
    foreach (array('product_type' => 'sanitize_text_field', 'product_price' => 'sanitize_text_field', 'product_demo_url' => 'esc_url_raw', 'product_buy_url' => 'esc_url_raw') as $key => $sanitize) {
        if (isset($_POST[$key])) {
            update_post_meta($post_id, '_' . $key, $sanitize(wp_unslash($_POST[$key])));
        }
    }
}
add_action('add_meta_boxes', 'authemic_product_meta_boxes');
add_action('save_post_authemic_product', 'authemic_product_save_meta');
