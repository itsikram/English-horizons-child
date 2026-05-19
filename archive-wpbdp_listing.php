<?php
/**
 * Business Directory Listings Archive Template
 * Renders BD listings without using posts archive template
 *
 * @package HelloElementorChild
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Set up the query for all listings
if ( empty( $query ) || ! ( $query instanceof WP_Query ) ) {
	$paged = max( 1, get_query_var( 'paged' ) ? get_query_var( 'paged' ) : get_query_var( 'page' ) );
	
	$query = new WP_Query(
		array(
			'post_type'      => 'wpbdp_listing',
			'posts_per_page' => 20,
			'paged'          => $paged,
			'post_status'    => 'publish',
		)
	);
}

get_header();

// Include the listings template directly
include get_stylesheet_directory() . '/business-directory/listings.tpl.php';

get_footer();
