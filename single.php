<?php
/**
 * Single post template - Layout: sticky menu kiri + artikel + sidebar kanan (iklan + artikel terkait)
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
        <div class="single-article-wrap container">
            <div class="content-area single-article-content">
                <?php while (have_posts()) : the_post(); ?>
                    <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                        <header class="entry-header">
                            <h1 class="entry-title"><?php the_title(); ?></h1>
                            <div class="entry-meta">
                                <?php authemic_posted_on(); ?>
                                <?php authemic_posted_by(); ?>
                            </div>
                        </header>
                        <div class="entry-content">
                            <?php the_content(); ?>
                        </div>
                    </article>
                <?php endwhile; ?>
            </div>

            <aside class="sidebar-right single-sidebar-right" role="complementary" aria-label="<?php esc_attr_e('Sidebar artikel', 'authemic-theme'); ?>">
                <?php
                $ad_code = get_theme_mod('single_sidebar_ad', '');
                if ($ad_code !== '') :
                    ?>
                    <div class="ad-slot-sidebar widget">
                        <div class="ad-slot-inner">
                            <?php echo do_shortcode(wp_kses_post($ad_code)); ?>
                        </div>
                    </div>
                <?php endif; ?>

                <?php
                $related = authemic_get_related_posts(get_the_ID(), 5);
                if (!empty($related)) :
                    ?>
                    <div class="related-posts-sidebar widget">
                        <h3 class="widget-title related-posts-title"><?php esc_html_e('Artikel Terkait', 'authemic-theme'); ?></h3>
                        <ul class="related-posts-list">
                            <?php foreach ($related as $rel_post) : ?>
                                <li>
                                    <a href="<?php echo esc_url(get_permalink($rel_post)); ?>"><?php echo esc_html(get_the_title($rel_post)); ?></a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>
            </aside>
        </div>
    </div>
</div>
<?php get_footer(); ?>
