<?php
/**
 * Custom Main Page Template
 * English Horizons - BD Main Directory Page with Pagination
 */

do_action( 'wpbdp_before_main_page' );
?>

<div id="wpbdp-main-page" class="wpbdp-main-page businessdirectory-main wpbdp-page">

    <?php
    // Output listings using the custom listings template
    echo wpbdp_x_render( 'listings', array( 'query' => $query ) );
    ?>

    <?php
    // Custom pagination for main page
    $current_page = max(1, get_query_var('paged') ? get_query_var('paged') : get_query_var('page'));
    $per_page = 20; // Adjust as needed
    $total_pages = $query->max_num_pages;

    if ($total_pages > 1) :
    ?>
    <div class="eh-pagination">
        <?php
        $big = 999999999;
        $base = remove_query_arg('paged');
        $base = str_replace($big, '%#%', esc_url(get_pagenum_link($big)));

        echo paginate_links(array(
            'base'      => $base,
            'format'    => '&paged=%#%',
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
do_action( 'wpbdp_after_main_page' );
