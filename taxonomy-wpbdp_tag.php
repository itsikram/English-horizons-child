<?php
/**
 * Business Directory Tag Template
 * Renders BD tag page without using posts archive template
 *
 * @package HelloElementorChild
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Get current tag
$tag = get_queried_object();

// Set up the query for listings with this tag
$query = new WP_Query(
	array(
		'post_type'      => 'wpbdp_listing',
		'posts_per_page' => 20,
		'paged'          => max( 1, get_query_var( 'paged' ) ),
		'tax_query'      => array(
			array(
				'taxonomy' => 'wpbdp_tag',
				'field'    => 'term_id',
				'terms'    => $tag->term_id,
			),
		),
	)
);

get_header();

// Include the custom tag template directly (if exists) or use listings
$tag_template = get_stylesheet_directory() . '/business-directory/tag.tpl.php';
if ( file_exists( $tag_template ) ) {
	include $tag_template;
} else {
	// Fallback to listings template
	include get_stylesheet_directory() . '/business-directory/listings.tpl.php';
}

get_footer();
