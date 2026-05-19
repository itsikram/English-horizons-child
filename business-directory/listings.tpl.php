<?php
/**
 * Custom Listings Template
 * English Horizons - BD Category Listings with Pagination
 */

// Ensure query is set
if ( empty( $query ) || ! ( $query instanceof WP_Query ) ) {
    global $wp_query;
    $query = $wp_query;
}

wpbdp_the_listing_sort_options();
?>

<div id="wpbdp-listings-list" class="listings wpbdp-listings-list list eh-view-list <?php echo esc_attr( apply_filters( 'wpbdp_listings_class', '' ) ); ?>">
	<?php
	if ( $query->have_posts() ) :
		while ( $query->have_posts() ) :
			$query->the_post();
			// Use BD's listing render function
			wpbdp_render_listing( null, 'excerpt', 'echo' );
		endwhile;
		wp_reset_postdata();
	else :
	?>
		<span class="no-listings"><?php esc_html_e( 'No Websites found.', 'business-directory-plugin' ); ?></span>
	<?php endif; ?>
</div>
<?php
// wpbdp pagination disabled - using custom eh-pagination instead
