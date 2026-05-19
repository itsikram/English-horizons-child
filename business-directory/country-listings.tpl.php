<?php
/**
 * Country Listings Template
 * English Horizons - Display listings filtered by country
 */

// Get country from URL parameter
$selected_country = isset($_GET['country']) ? sanitize_text_field(wp_unslash($_GET['country'])) : '';

// Get all available countries for the filter
$countries = eh_get_listing_countries_in_use();

// Build query args
$args = array(
    'post_type'      => 'wpbdp_listing',
    'post_status'    => 'publish',
    'posts_per_page' => 20,
    'paged'          => isset($_GET['paged']) ? max(1, intval($_GET['paged'])) : 1,
);

// Filter by country if selected
if (!empty($selected_country)) {
    $args['meta_query'] = array(
        array(
            'key'     => '_eh_listing_country',
            'value'   => $selected_country,
            'compare' => '=',
        ),
    );
}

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

$query = new WP_Query($args);
$count = $query->found_posts;
$current_page = $args['paged'];
$per_page = $args['posts_per_page'];
$start = (($current_page - 1) * $per_page) + 1;
$end = min($start + $per_page - 1, $count);
?>

<div id="wpbdp-country-page" class="wpbdp-country-page businessdirectory-country wpbdp-page">

    <div class="eh-country-header">
        <h1 class="eh-country-title">
            <?php if ($selected_country) : ?>
                <?php printf(esc_html__('Websites in %s', 'hello-elementor-child'), esc_html($selected_country)); ?>
            <?php else : ?>
                <?php esc_html_e('Browse by Country', 'hello-elementor-child'); ?>
            <?php endif; ?>
        </h1>
        <p class="eh-country-subtitle">
            <?php if ($selected_country) : ?>
                <?php printf(esc_html__('Explore %d Websites in %s', 'hello-elementor-child'), $count, esc_html($selected_country)); ?>
            <?php else : ?>
                <?php esc_html_e('Select a country to explore Websites', 'hello-elementor-child'); ?>
            <?php endif; ?>
        </p>
    </div>

    <div class="eh-country-layout">

        <!-- Left Sidebar - Country Filter -->
        <aside class="eh-country-sidebar">
            <div class="eh-sidebar-header">
                <div class="eh-sidebar-title-wrap">
                    <svg class="eh-sidebar-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                        <circle cx="12" cy="10" r="3"></circle>
                    </svg>
                    <h3><?php esc_html_e('Filter by Country', 'hello-elementor-child'); ?></h3>
                </div>
            </div>

            <div class="eh-country-filter">
                <ul class="eh-country-list">
                    <li class="eh-country-item <?php echo empty($selected_country) ? 'active' : ''; ?>">
                        <a href="<?php echo esc_url(remove_query_arg('country')); ?>" class="eh-country-link">
                            <?php esc_html_e('All Countries', 'hello-elementor-child'); ?>
                        </a>
                    </li>
                    <?php foreach ($countries as $country) : ?>
                        <li class="eh-country-item <?php echo $selected_country === $country ? 'active' : ''; ?>">
                            <a href="<?php echo esc_url(add_query_arg('country', urlencode($country))); ?>" class="eh-country-link">
                                <?php echo esc_html($country); ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </aside>

        <!-- Main Listings Area -->
        <div class="eh-country-main">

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

                <div class="eh-country-results eh-view-list">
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
                    <?php if ($selected_country) : ?>
                        <p><?php printf(esc_html__('No Websites found in %s.', 'hello-elementor-child'), esc_html($selected_country)); ?></p>
                    <?php else : ?>
                        <p><?php esc_html_e('No Websites found.', 'hello-elementor-child'); ?></p>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>

    </div>

</div>
