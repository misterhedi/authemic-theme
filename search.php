<?php
/**
 * Search results template
 *
 * @package Authemic_Theme
 */

get_header();
?>

<div class="container">
    <div class="content-area">
        <header class="page-header">
            <h1 class="page-title"><?php printf(esc_html__('Hasil pencarian: %s', 'authemic-theme'), '<span>' . get_search_query() . '</span>'); ?></h1>
        </header>
        <?php if (have_posts()) : ?>
            <?php while (have_posts()) : the_post(); ?>
                <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                    <header class="entry-header">
                        <?php the_title('<h2 class="entry-title"><a href="' . esc_url(get_permalink()) . '">', '</a></h2>'); ?>
                    </header>
                    <div class="entry-content">
                        <?php the_excerpt(); ?>
                    </div>
                </article>
            <?php endwhile; ?>
            <?php the_posts_pagination(); ?>
        <?php else : ?>
            <p><?php esc_html_e('Tidak ada hasil yang cocok.', 'authemic-theme'); ?></p>
            <?php get_search_form(); ?>
        <?php endif; ?>
    </div>
</div>

<?php get_footer(); ?>
