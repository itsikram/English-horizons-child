<?php
/**
 * Custom Category Template
 * English Horizons - BD Category Page with Pagination
 */

// Ensure we have the category object
if ( empty( $category ) ) {
    $category = get_queried_object();
}

// Set up query if not provided
if ( empty( $query ) || ! ( $query instanceof WP_Query ) ) {
    $paged = max( 1, get_query_var( 'paged' ) ? get_query_var( 'paged' ) : get_query_var( 'page' ) );
    
    $query = new WP_Query(
        array(
            'post_type'      => 'wpbdp_listing',
            'posts_per_page' => 20,
            'paged'          => $paged,
            'post_status'    => 'publish',
            'tax_query'      => array(
                array(
                    'taxonomy' => 'wpbdp_category',
                    'field'    => 'term_id',
                    'terms'    => $category->term_id,
                ),
            ),
        )
    );
}

// Make query available globally for BD template parts
global $wp_query;
$original_wp_query = $wp_query;
$wp_query = $query;

do_action( 'wpbdp_before_category_page', $category );

// Get current page for pagination
$current_page = max( 1, get_query_var( 'paged' ) ? get_query_var( 'paged' ) : get_query_var( 'page' ) );
?>

<div id="wpbdp-category-page" class="wpbdp-category-page businessdirectory-category wpbdp-page">

    <header class="wpbdp-category-header">
        <h1 class="wpbdp-category-title"><?php echo esc_html( $category->name ); ?></h1>
        <?php if ( ! empty( $category->description ) ) : ?>
            <p class="wpbdp-category-description"><?php echo esc_html( $category->description ); ?></p>
        <?php endif; ?>
    </header>

    <?php
    // Output listings using the custom listings template directly
    include __DIR__ . '/listings.tpl.php';
    ?>

    <?php
    // Custom pagination for category page
    $total_pages = $query->max_num_pages;

    if ($total_pages > 1) :
    ?>
    <div class="eh-pagination">
        <?php
        $big = 999999999;
        $base = str_replace($big, '%#%', esc_url(get_pagenum_link($big)));

        echo paginate_links(array(
            'base'      => $base,
            'format'    => 'page/%#%/',
            'current'   => $current_page,
            'total'     => $total_pages,
            'prev_text' => '<span class="eh-prev-icon">←</span> ' . __('Previous', 'hello-elementor-child'),
            'next_text' => __('Next', 'hello-elementor-child') . ' <span class="eh-next-icon">→</span>',
            'mid_size'  => 2,
            'end_size'  => 1,
        ));
        ?>
    </div>
    <?php endif; ?>

</div>

<?php
// Restore original wp_query
$wp_query = $original_wp_query;

do_action( 'wpbdp_after_category_page', $category );
