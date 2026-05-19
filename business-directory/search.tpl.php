<?php
/**
 * Custom Search Results Template
 * English Horizons - BD Search with Left Sidebar Filters
 */

if ($fallback) :
    ?>
    <div id="wpbdp-search-page" class="wpbdp-search-page businessdirectory-search businessdirectory wpbdp-page <?php echo esc_attr($_class); ?>">
        <?php if (!$form_only) : ?>
            <div class="wpbdp-bar cf"><?php wpbdp_the_main_links(); ?></div>
        <?php endif; ?>
        <h2 class="title"><?php esc_html_e('Search', 'business-directory-plugin'); ?></h2>
        <?php echo $search_form; ?>
    </div>
    <?php
    return;
endif;

if (wp_doing_ajax()) :
    ?>
    <div class="wpbdp-search-page businessdirectory-search wpbdp-page wpbdp-modal <?php echo esc_attr($_class); ?>">
        <div class="wpbdp-modal-overlay"></div>
        <div class="wpbdp-modal-content">
            <div class="wpbdp-modal-scrollbar">
                <span class="wpbdp-modal-close"></span>
                <h2 class="title"><?php esc_html_e('Advanced Search', 'business-directory-plugin'); ?></h2>
                <?php echo $search_form; ?>
            </div>
        </div>
    </div>
    <?php
endif;

if ($searching) :
    ?>
    <div id="wpbdp-search-page" class="wpbdp-search-page eh-search-results-page businessdirectory-search businessdirectory wpbdp-page <?php echo esc_attr($_class); ?>">

        <div class="eh-search-layout">

            <!-- Left Sidebar Filters -->
            <aside class="eh-search-sidebar" id="eh-search-sidebar">
                <div class="eh-sidebar-header">
                    <div class="eh-sidebar-title-wrap">
                        <svg class="eh-sidebar-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"></polygon>
                        </svg>
                        <h4><?php esc_html_e('Filter Websites', 'hello-elementor-child'); ?></h4>
                    </div>
                    <button type="button" class="eh-sidebar-toggle" id="eh-sidebar-toggle" aria-expanded="false" aria-controls="eh-sidebar-content" aria-label="<?php esc_attr_e('Toggle filters', 'hello-elementor-child'); ?>">
                        <svg class="eh-toggle-arrow" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="18 15 12 9 6 15"></polyline>
                        </svg>
                    </button>
                </div>

                <div id="eh-sidebar-content" class="eh-sidebar-content">
                    <?php echo eh_render_search_filters(); ?>
                </div>
            </aside>

            <!-- Main Results -->
            <div class="eh-search-main">
                <div class="eh-results-header">
                    <div class="eh-results-count">
                        <?php
                        // Get current page and per page for range calculation
                        $current_page = isset($_GET['paged']) ? intval($_GET['paged']) : 1;
                        $per_page = 20; // Adjust as needed
                        $start = (($current_page - 1) * $per_page) + 1;
                        $end = min($start + $per_page - 1, $count);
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
                            <select class="eh-sort-select">
                                <option value="newest"><?php esc_html_e('Newest First', 'hello-elementor-child'); ?></option>
                                <?php if (eh_show_listing_ratings()) : ?>
                                <option value="rating"><?php esc_html_e('Highest Rated', 'hello-elementor-child'); ?></option>
                                <?php endif; ?>
                                <option value="name"><?php esc_html_e('Name A-Z', 'hello-elementor-child'); ?></option>
                            </select>
                        </div>
                    </div>
                </div>

                <?php if ($results) : ?>
                    <div class="eh-search-results eh-view-list">
                        <?php echo $results; ?>
                    </div>
                    <?php
                    // Pagination for search results
                    $current_page = isset($_GET['paged']) ? intval($_GET['paged']) : 1;
                    $per_page = 20;
                    $total_pages = ceil($count / $per_page);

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
                        <p><?php esc_html_e('No Websites found matching your criteria.', 'business-directory-plugin'); ?></p>
                    </div>
                <?php endif; ?>
            </div>

        </div>

        <?php
        $searched = array_filter((array) wpbdp_get_var(array('param' => 'listingfields')));
        ?>
        <span id="wpdbp-searched-terms" data-search-terms="<?php echo esc_attr(wp_json_encode($searched)); ?>"></span>
    </div>
<?php endif; ?>

<script>
(function() {
    // Sort dropdown functionality
    var sortSelect = document.querySelector('.eh-sort-select');
    if (sortSelect) {
        // Set current value from URL parameter
        var urlParams = new URLSearchParams(window.location.search);
        var currentSort = urlParams.get('eh_sort');
        if (currentSort) {
            sortSelect.value = currentSort;
        }

        sortSelect.addEventListener('change', function() {
            var sortValue = this.value;
            var url = new URL(window.location.href);

            if (sortValue) {
                url.searchParams.set('eh_sort', sortValue);
            } else {
                url.searchParams.delete('eh_sort');
            }

            // Reset to page 1 when sorting changes
            url.searchParams.delete('paged');

            window.location.href = url.toString();
        });
    }

    // Sidebar toggle functionality
    var sidebarToggle = document.getElementById('eh-sidebar-toggle');
    var sidebarContent = document.getElementById('eh-sidebar-content');

    if (sidebarToggle && sidebarContent) {
        console.log('Sidebar elements found');

        // Set initial state based on viewport
        function updateSidebarState() {
            var isMobile = window.innerWidth < 992;
            if (isMobile) {
                // Mobile: collapsed by default
                sidebarToggle.setAttribute('aria-expanded', 'false');
                sidebarContent.classList.remove('eh-sidebar-open');
            } else {
                // Desktop: expanded by default (CSS handles visibility)
                sidebarToggle.setAttribute('aria-expanded', 'true');
                sidebarContent.classList.remove('eh-sidebar-open');
            }
        }

        // Set initial state
        updateSidebarState();

        // Toggle click handler
        sidebarToggle.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            console.log('Toggle clicked');

            var isExpanded = this.getAttribute('aria-expanded') === 'true';
            var newState = !isExpanded;
            this.setAttribute('aria-expanded', newState);

            if (newState) {
                sidebarContent.classList.add('eh-sidebar-open');
                console.log('Sidebar opened');
            } else {
                sidebarContent.classList.remove('eh-sidebar-open');
                console.log('Sidebar closed');
            }
        });

        // Update on resize
        window.addEventListener('resize', function() {
            updateSidebarState();
        });
    } else {
        console.log('Sidebar elements not found:', sidebarToggle, sidebarContent);
    }

})();
</script>
