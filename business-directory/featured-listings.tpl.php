<?php
/**
 * Featured Listings Template
 * English Horizons - Display all featured (sticky) listings
 */

// Query featured listings (is_sticky = 1)
$args = array(
    'post_type'      => 'wpbdp_listing',
    'post_status'    => 'publish',
    'posts_per_page' => 20,
    'paged'          => isset($_GET['paged']) ? max(1, intval($_GET['paged'])) : 1,
    'meta_query'     => array(
        array(
            'key'     => '_wpbdp[sticky]',
            'value'   => '1',
            'compare' => '=',
        ),
    ),
);

// Apply sorting
$current_sort = isset($_GET['eh_sort']) ? sanitize_text_field(wp_unslash($_GET['eh_sort'])) : 'newest';
switch ($current_sort) {
    case 'rating':
        $args['meta_key'] = '_eh_listing_rating';
        $args['orderby']  = 'meta_value_num';
        $args['order']    = 'DESC';
        break;
    case 'name':
        $args['orderby'] = 'title';
        $args['order']   = 'ASC';
        break;
    case 'newest':
    default:
        $args['orderby'] = 'date';
        $args['order']   = 'DESC';
        break;
}

// Alternative method: query from wpbdp_listings table
if (empty($args['meta_query'])) {
    global $wpdb;
    $featured_ids = $wpdb->get_col(
        "SELECT listing_id FROM {$wpdb->prefix}wpbdp_listings WHERE is_sticky = 1"
    );
    
    if (!empty($featured_ids)) {
        $args['post__in'] = $featured_ids;
        unset($args['meta_query']);
    }
}

$query = new WP_Query($args);
$count = $query->found_posts;
$current_page = $args['paged'];
$per_page = $args['posts_per_page'];
$start = (($current_page - 1) * $per_page) + 1;
$end = min($start + $per_page - 1, $count);
?>

<div id="wpbdp-featured-page" class="wpbdp-featured-page businessdirectory-featured wpbdp-page">

    <div class="eh-featured-header">
        <h1 class="eh-featured-title">
            <?php esc_html_e('Featured Websites', 'hello-elementor-child'); ?>
        </h1>
        <p class="eh-featured-subtitle">
            <?php printf(esc_html__('Explore %d premium featured Websites', 'hello-elementor-child'), $count); ?>
        </p>
    </div>

    <div class="eh-featured-layout">

        <!-- Main Listings Area -->
        <div class="eh-featured-main">

            <?php if ($query->have_posts()) : ?>

                <div class="eh-results-header">
                    <div class="eh-results-count">
                        <?php
                        if ($count > 1000) {
                            $count_display = floor($count / 100) / 10 . 'K+';
                        } else {
                            $count_display = $count;
                        }
                        printf(
                            esc_html__('Showing %1$d-%2$d of %3$s results', 'hello-elementor-child'),
                            $start,
                            $end,
                            $count_display
                        );
                        ?>
                    </div>
                    <div class="eh-results-controls">
                        <div class="eh-results-sort">
                            <span class="eh-sort-label"><?php esc_html_e('Sort by:', 'hello-elementor-child'); ?></span>
                            <select class="eh-sort-select" onchange="window.location.href=this.value">
                                <option value="<?php echo esc_url(add_query_arg('eh_sort', 'newest')); ?>" <?php selected($current_sort, 'newest'); ?>>
                                    <?php esc_html_e('Newest First', 'hello-elementor-child'); ?>
                                </option>
                                <?php if (eh_show_listing_ratings()) : ?>
                                <option value="<?php echo esc_url(add_query_arg('eh_sort', 'rating')); ?>" <?php selected($current_sort, 'rating'); ?>>
                                    <?php esc_html_e('Highest Rated', 'hello-elementor-child'); ?>
                                </option>
                                <?php endif; ?>
                                <option value="<?php echo esc_url(add_query_arg('eh_sort', 'name')); ?>" <?php selected($current_sort, 'name'); ?>>
                                    <?php esc_html_e('Name A-Z', 'hello-elementor-child'); ?>
                                </option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="eh-featured-results eh-view-list">
                    <?php
                    while ($query->have_posts()) :
                        $query->the_post();
                        // Use BD's render function for each listing
                        wpbdp_render_listing( null, 'excerpt', 'echo' );
                    endwhile;
                    wp_reset_postdata();
                    ?>
                </div>

                <?php
                // Pagination
                $total_pages = $query->max_num_pages;
                if ($total_pages > 1) :
                    $big = 999999999;
                    $base = remove_query_arg('paged');
                    $base = str_replace($big, '%#%', esc_url(get_pagenum_link($big)));
                ?>
                    <div class="eh-pagination">
                        <?php
                        echo paginate_links(array(
                            'base'      => $base,
                            'format'    => '&paged=%#%',
                            'current'   => max(1, $current_page),
                            'total'     => $total_pages,
                            'prev_text' => '<span class="eh-prev-icon">←</span> ' . __('Previous', 'hello-elementor-child'),
                            'next_text' => __('Next', 'hello-elementor-child') . ' <span class="eh-next-icon">→</span>',
                            'mid_size'  => 2,
                            'end_size'  => 1,
                        ));
                        ?>
                    </div>
                <?php endif; ?>

            <?php else : ?>
                <div class="eh-no-results">
                    <p><?php esc_html_e('No featured Websites found.', 'hello-elementor-child'); ?></p>
                </div>
            <?php endif; ?>
        </div>

    </div>

</div>
