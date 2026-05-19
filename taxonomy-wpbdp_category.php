<?php
/**
 * Business Directory Category Template
 * Renders BD category page without using posts archive template
 *
 * @package HelloElementorChild
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Get current category
$category = get_queried_object();

// Set up the query for listings in this category
$query = new WP_Query(
	array(
		'post_type'      => 'wpbdp_listing',
		'posts_per_page' => 20,
		'paged'          => max( 1, get_query_var( 'paged' ) ),
		'tax_query'      => array(
			array(
				'taxonomy' => 'wpbdp_category',
				'field'    => 'term_id',
				'terms'    => $category->term_id,
			),
		),
	)
);

get_header();

// Include the custom category template directly
include get_stylesheet_directory() . '/business-directory/category.tpl.php';

get_footer();
