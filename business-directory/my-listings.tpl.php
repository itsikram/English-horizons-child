<?php
/**
 * My Listings Template
 * English Horizons - User's own listings in My Account
 * Uses BD's standard listing cards
 */

// Ensure query is set
if (empty($query) || !($query instanceof WP_Query)) {
    global $wp_query;
    $query = $wp_query;
}
?>

<div id="wpbdp-listings-list" class="listings wpbdp-listings-list list eh-view-list my-listings-view">
    <?php
    if ($query->have_posts()) :
        while ($query->have_posts()) :
            $query->the_post();
            // Use BD's standard render function - same as featured listings
            wpbdp_render_listing( null, 'excerpt', 'echo' );
        endwhile;
        wp_reset_postdata();
    else : ?>
        <span class="no-listings"><?php esc_html_e('No Websites found.', 'business-directory-plugin'); ?></span>
    <?php endif; ?>
</div>
