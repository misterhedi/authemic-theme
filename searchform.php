<?php
/**
 * Search form
 *
 * @package Authemic_Theme
 */
?>
<form role="search" method="get" class="search-form" action="<?php echo esc_url(home_url('/')); ?>">
    <label>
        <span class="sr-only"><?php esc_html_e('Cari:', 'authemic-theme'); ?></span>
        <input type="search" class="search-field" placeholder="<?php esc_attr_e('Cari&hellip;', 'authemic-theme'); ?>" value="<?php echo get_search_query(); ?>" name="s" />
    </label>
    <button type="submit" class="btn btn-primary"><?php esc_html_e('Cari', 'authemic-theme'); ?></button>
</form>
