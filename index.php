<?php
/**
 * Main template
 *
 * @package Authemic_Theme
 */

get_header();
?>

<div class="container">
    <div class="content-area">
        <?php if (have_posts()) : ?>
            <?php while (have_posts()) : the_post(); ?>
                <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                    <header class="entry-header">
                        <?php the_title('<h1 class="entry-title"><a href="' . esc_url(get_permalink()) . '">', '</a></h1>'); ?>
                        <div class="entry-meta">
                            <?php authemic_posted_on(); ?>
                            <?php authemic_posted_by(); ?>
                        </div>
                    </header>
                    <div class="entry-content">
                        <?php the_excerpt(); ?>
                    </div>
                </article>
            <?php endwhile; ?>
            <?php the_posts_pagination(); ?>
        <?php else : ?>
            <p><?php esc_html_e('Tidak ada konten.', 'authemic-theme'); ?></p>
        <?php endif; ?>
    </div>
</div>

<?php get_footer(); ?>
