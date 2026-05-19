<?php
/**
 * Hello Elementor Child Theme Functions
 * 
 * @package Hello_Elementor_Child
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Include Logo Fetcher for Business Directory
 */
require_once get_stylesheet_directory() . '/includes/logo-fetcher.php';

/**
 * Whether listing ratings should be displayed on the frontend.
 */
function eh_show_listing_ratings() {
    $settings = get_option('eh_logo_fetcher_settings', array());
    $settings = wp_parse_args($settings, array('show_listing_ratings' => 1));
    return !empty($settings['show_listing_ratings']);
}

/**
 * Whether listing country should be displayed and editable on the site.
 */
function eh_show_listing_country() {
    $settings = get_option('eh_logo_fetcher_settings', array());
    $settings = wp_parse_args($settings, array('show_listing_country' => 1));
    return !empty($settings['show_listing_country']);
}

/**
 * Enqueue parent and child theme stylesheets
 */
function hello_elementor_child_enqueue_styles() {
    // Enqueue parent theme style
    wp_enqueue_style('hello-elementor-parent-style', get_template_directory_uri() . '/style.css');
    
    // Enqueue child theme style
    wp_enqueue_style('hello-elementor-child-style', get_stylesheet_directory_uri() . '/style.css', array('hello-elementor-parent-style'));
}
add_action('wp_enqueue_scripts', 'hello_elementor_child_enqueue_styles');

/**
 * Set posts_per_page for wpbdp_category archives
 */
function eh_set_wpbdp_category_posts_per_page($query) {
    if (!is_admin() && $query->is_tax('wpbdp_category') && $query->is_main_query()) {
        $query->set('posts_per_page', 20);
    }
}
add_action('pre_get_posts', 'eh_set_wpbdp_category_posts_per_page');

/**
 * Custom Directory Search Bar Shortcode
 * Matches design: search input + category dropdown + search button
 * Shortcode: [eh_search_bar]
 */
add_shortcode('eh_search_bar', 'eh_render_search_bar');

/**
 * All Categories Shortcode
 * Displays all business directory categories in a grid
 * Shortcode: [eh_all_categories]
 */
add_shortcode('eh_all_categories', 'eh_render_all_categories');

function eh_render_all_categories($atts) {
    ob_start();
    include get_stylesheet_directory() . '/business-directory/all-categories.tpl.php';
    return ob_get_clean();
}

/**
 * Register Elementor Widgets
 */
add_action('elementor/widgets/register', 'eh_register_elementor_widgets');

function eh_register_elementor_widgets($widgets_manager) {
    // Include and register the Featured Websites Carousel widget
    require_once get_stylesheet_directory() . '/elementor-widgets/featured-websites-carousel.php';
    $widgets_manager->register(new \Elementor_Featured_Websites_Carousel_Widget());
    
    // Include and register the Latest Articles widget
    require_once get_stylesheet_directory() . '/elementor-widgets/latest-articles.php';
    $widgets_manager->register(new \Elementor_Latest_Articles_Widget());
    
    // Include and register the Business Directory Search widget
    require_once get_stylesheet_directory() . '/elementor-widgets/business-directory-search.php';
    $widgets_manager->register(new \Elementor_BD_Search_Widget());
    
    // Include and register the Newspapers Advanced Slider widget
    require_once get_stylesheet_directory() . '/elementor-widgets/newspapers-advanced-slider.php';
    $widgets_manager->register(new \Elementor_Newspapers_Advanced_Slider_Widget());
}

/**
 * Enqueue Swiper for the carousel widget
 */
add_action('wp_enqueue_scripts', 'eh_enqueue_swiper_assets');

function eh_enqueue_swiper_assets() {
    // Enqueue Swiper for all pages (frontend and Elementor editor)
    wp_enqueue_style(
        'swiper',
        'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css',
        array(),
        '11.0.0'
    );
    
    wp_enqueue_script(
        'swiper',
        'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js',
        array(),
        '11.0.0',
        true
    );
}

/**
 * Sort category terms: non-empty first, empty last, then by name.
 *
 * @param WP_Term[] $terms Category terms.
 * @return WP_Term[]
 */
function eh_sort_wpbdp_terms_empty_last($terms) {
    if (!is_array($terms) || empty($terms)) {
        return $terms;
    }

    usort(
        $terms,
        function ($a, $b) {
            $a_empty = (int) $a->count === 0;
            $b_empty = (int) $b->count === 0;

            if ($a_empty !== $b_empty) {
                return $a_empty ? 1 : -1;
            }

            return strcasecmp($a->name, $b->name);
        }
    );

    return $terms;
}

/**
 * Output flat <option> markup: main categories and indented subcategories (no optgroup titles).
 *
 * @param string $selected_slug Currently selected category slug.
 * @param string $empty_label   Label for the "all categories" option.
 */
function eh_render_wpbdp_category_select_options($selected_slug = '', $empty_label = '') {
    if ($empty_label === '') {
        $empty_label = __('All Categories', 'hello-elementor-child');
    }

    $parents = get_terms(
        array(
            'taxonomy'   => 'wpbdp_category',
            'parent'     => 0,
            'hide_empty' => false,
            'orderby'    => 'name',
            'order'      => 'ASC',
        )
    );

    if (is_wp_error($parents)) {
        $parents = array();
    }

    $parents          = eh_sort_wpbdp_terms_empty_last($parents);
    $listed_child_ids = array();
    ?>
    <option value=""><?php echo esc_html($empty_label); ?></option>
    <?php
    foreach ($parents as $parent) {
        $children = get_terms(
            array(
                'taxonomy'   => 'wpbdp_category',
                'parent'     => $parent->term_id,
                'hide_empty' => false,
                'orderby'    => 'name',
                'order'      => 'ASC',
            )
        );

        if (is_wp_error($children)) {
            $children = array();
        } else {
            $children = eh_sort_wpbdp_terms_empty_last($children);
            foreach ($children as $child) {
                $listed_child_ids[] = (int) $child->term_id;
            }
        }
        ?>
        <option class="eh-category-option--parent" value="<?php echo esc_attr($parent->slug); ?>" <?php selected($selected_slug, $parent->slug); ?>>
            <?php echo esc_html($parent->name); ?>
        </option>
        <?php foreach ($children as $child) : ?>
            <option class="eh-category-option--child" value="<?php echo esc_attr($child->slug); ?>" <?php selected($selected_slug, $child->slug); ?>>
                <?php echo esc_html(' -- ' . $child->name); ?>
            </option>
        <?php endforeach; ?>
        <?php
    }

    // Nested terms whose parent is not a top-level main category.
    $all_terms = get_terms(
        array(
            'taxonomy'   => 'wpbdp_category',
            'hide_empty' => false,
            'orderby'    => 'name',
            'order'      => 'ASC',
        )
    );

    if (!is_wp_error($all_terms) && !empty($all_terms)) {
        $orphans_by_parent = array();

        foreach ($all_terms as $term) {
            if ((int) $term->parent === 0) {
                continue;
            }
            if (in_array((int) $term->term_id, $listed_child_ids, true)) {
                continue;
            }
            $orphans_by_parent[(int) $term->parent][] = $term;
        }

        foreach ($orphans_by_parent as $parent_id => $orphan_children) {
            $parent_term = get_term((int) $parent_id, 'wpbdp_category');

            $orphan_children = eh_sort_wpbdp_terms_empty_last($orphan_children);

            if ($parent_term && !is_wp_error($parent_term)) :
                ?>
                <option class="eh-category-option--parent" value="<?php echo esc_attr($parent_term->slug); ?>" <?php selected($selected_slug, $parent_term->slug); ?>>
                    <?php echo esc_html($parent_term->name); ?>
                </option>
            <?php endif; ?>
            <?php foreach ($orphan_children as $child) : ?>
                <option class="eh-category-option--child" value="<?php echo esc_attr($child->slug); ?>" <?php selected($selected_slug, $child->slug); ?>>
                    <?php echo esc_html(' -- ' . $child->name); ?>
                </option>
            <?php endforeach; ?>
            <?php
        }
    }
}

function eh_render_search_bar($atts) {
    if (!function_exists('wpbdp')) {
        return '<p>' . esc_html__('Business Directory Plugin is required for this search bar.', 'hello-elementor-child') . '</p>';
    }

    $current_category = isset($_GET['eh_category']) ? sanitize_text_field(wp_unslash($_GET['eh_category'])) : '';
    $current_keyword  = isset($_GET['kw']) ? sanitize_text_field(wp_unslash($_GET['kw'])) : '';

    $search_url = wpbdp_url('search');

    ob_start();
    ?>
    <div class="eh-search-bar-wrapper">
        <form action="<?php echo esc_url($search_url); ?>" method="get" class="eh-search-bar-form">
            <?php if (!function_exists('wpbdp_rewrite_on') || !wpbdp_rewrite_on()) : ?>
                <?php $page_id = wpbdp_get_page_id(); ?>
                <?php if ($page_id) : ?>
                    <input type="hidden" name="page_id" value="<?php echo esc_attr($page_id); ?>" />
                <?php endif; ?>
            <?php endif; ?>
            <input type="hidden" name="wpbdp_view" value="search" />
            <input type="hidden" name="dosrch" value="1" />

            <div class="eh-search-bar-inner">
                <div class="eh-search-input-wrap">
                    <svg class="eh-search-icon-input" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                    <input type="text" name="kw" class="eh-search-input" placeholder="<?php esc_attr_e('Search for websites, tools, courses...', 'hello-elementor-child'); ?>" value="<?php echo esc_attr($current_keyword); ?>" />
                </div>

                <div class="eh-search-divider"></div>

                <div class="eh-search-category-wrap">
                    <select name="eh_category" class="eh-search-category">
                        <?php eh_render_wpbdp_category_select_options($current_category); ?>
                    </select>
                </div>
            </div>

            <button type="submit" class="eh-search-submit">
                <svg class="eh-search-icon-btn" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="8"></circle>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                </svg>
                <span><?php esc_html_e('Search', 'hello-elementor-child'); ?></span>
            </button>
        </form>
    </div>
    <?php
    return ob_get_clean();
}

/**
 * Filter BD search results by category when eh_category is present
 */
add_filter('wpbdp_search_query_posts_args', 'eh_filter_search_by_category', 20);

function eh_filter_search_by_category($args) {
    if (empty($_GET['eh_category'])) {
        return $args;
    }

    $category_slug = sanitize_text_field(wp_unslash($_GET['eh_category']));
    $term          = get_term_by('slug', $category_slug, 'wpbdp_category');

    if (!$term) {
        return $args;
    }

    $tax_query = array(
        'taxonomy' => 'wpbdp_category',
        'field'    => 'slug',
        'terms'    => $category_slug,
    );

    if (!empty($args['tax_query'])) {
        $args['tax_query']['relation'] = 'AND';
        $args['tax_query'][] = $tax_query;
    } else {
        $args['tax_query'] = array($tax_query);
    }

    return $args;
}

/**
 * Add custom Tags input field to BD listing submission form
 */
add_action('wpbdp_view_submit_listing-after_fields', 'eh_render_tags_field', 20, 1);

function eh_render_tags_field($listing) {
    $listing_id = $listing->get_id();

    // Get existing tags.
    $current_tags      = wp_get_post_terms($listing_id, 'wpbdp_tag', array('fields' => 'names'));
    $current_tags_str  = (!empty($current_tags) && !is_wp_error($current_tags)) ? implode(', ', $current_tags) : '';

    // Preserve value when form re-renders after validation errors.
    if (isset($_POST['eh_listing_tags'])) {
        $tags_value = sanitize_text_field(wp_unslash($_POST['eh_listing_tags']));
    } else {
        $tags_value = $current_tags_str;
    }
    ?>
    <div class="wpbdp-form-field wpbdp-form-field-type-textfield wpbdp-full eh-listing-tags-field">
        <div class="wpbdp-form-field-label">
            <label for="eh-listing-tags"><?php esc_html_e('Tags', 'hello-elementor-child'); ?></label>
        </div>
        <div class="wpbdp-form-field-inner">
            <input id="eh-listing-tags" type="text" name="eh_listing_tags" value="<?php echo esc_attr($tags_value); ?>" placeholder="<?php esc_attr_e('e.g. IELTS, Online, Intensive Course', 'hello-elementor-child'); ?>" />
            <span class="wpbdp-field-description"><?php esc_html_e('Separate tags with commas', 'hello-elementor-child'); ?></span>
        </div>
    </div>
    <?php
}

/**
 * Fetch all countries from REST Countries API (cached for 24 hours)
 */
function eh_fetch_all_countries() {
    $cached = get_transient('eh_all_countries');
    if ($cached !== false) {
        return $cached;
    }

    $response = wp_remote_get('https://restcountries.com/v3.1/all?fields=name', array(
        'timeout' => 15,
    ));

    if (is_wp_error($response) || wp_remote_retrieve_response_code($response) !== 200) {
        // Fallback hardcoded list if API fails.
        return array(
            ''              => __('Select a country', 'hello-elementor-child'),
            'United Kingdom' => __('United Kingdom', 'hello-elementor-child'),
            'United States'  => __('United States', 'hello-elementor-child'),
            'Australia'      => __('Australia', 'hello-elementor-child'),
            'Canada'         => __('Canada', 'hello-elementor-child'),
            'Ireland'        => __('Ireland', 'hello-elementor-child'),
            'New Zealand'    => __('New Zealand', 'hello-elementor-child'),
            'South Africa'   => __('South Africa', 'hello-elementor-child'),
            'Malta'          => __('Malta', 'hello-elementor-child'),
            'India'          => __('India', 'hello-elementor-child'),
            'Philippines'    => __('Philippines', 'hello-elementor-child'),
            'Singapore'      => __('Singapore', 'hello-elementor-child'),
            'Germany'        => __('Germany', 'hello-elementor-child'),
            'France'         => __('France', 'hello-elementor-child'),
            'Spain'          => __('Spain', 'hello-elementor-child'),
            'Italy'          => __('Italy', 'hello-elementor-child'),
            'Netherlands'    => __('Netherlands', 'hello-elementor-child'),
            'Dubai'          => __('Dubai (UAE)', 'hello-elementor-child'),
            'Online'         => __('Online', 'hello-elementor-child'),
        );
    }

    $body   = wp_remote_retrieve_body($response);
    $data   = json_decode($body, true);
    $countries = array();

    if (is_array($data)) {
        foreach ($data as $country) {
            $name = isset($country['name']['common']) ? $country['name']['common'] : '';
            if ($name) {
                $countries[$name] = $name;
            }
        }
    }

    asort($countries);

    $result = array_merge(
        array('' => __('Select a country', 'hello-elementor-child')),
        $countries
    );

    set_transient('eh_all_countries', $result, DAY_IN_SECONDS);

    return $result;
}

/**
 * Add custom Country selector to BD listing submission form
 */
add_action('wpbdp_view_submit_listing-after_fields', 'eh_render_country_field', 15, 1);

function eh_render_country_field($listing) {
    if (!eh_show_listing_country()) {
        return;
    }

    $listing_id = $listing->get_id();

    $current_country = get_post_meta($listing_id, '_eh_listing_country', true);

    if (isset($_POST['eh_listing_country'])) {
        $selected_country = sanitize_text_field(wp_unslash($_POST['eh_listing_country']));
    } else {
        $selected_country = $current_country;
    }

    $countries = eh_fetch_all_countries();
    ?>
    <div class="wpbdp-form-field wpbdp-form-field-type-select wpbdp-full eh-listing-country-field">
        <div class="wpbdp-form-field-label">
            <label for="eh-listing-country"><?php esc_html_e('Country', 'hello-elementor-child'); ?></label>
        </div>
        <div class="wpbdp-form-field-inner">
            <select id="eh-listing-country" name="eh_listing_country">
                <?php foreach ($countries as $value => $label) : ?>
                    <option value="<?php echo esc_attr($value); ?>" <?php selected($selected_country, $value); ?>><?php echo esc_html($label); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>
    <?php
}

/**
 * Add custom Type selector to BD listing submission form
 */
add_action('wpbdp_view_submit_listing-after_fields', 'eh_render_type_field', 18, 1);

function eh_render_type_field($listing) {
    $listing_id = $listing->get_id();

    $current_type = get_post_meta($listing_id, '_eh_listing_type', true);

    if (isset($_POST['eh_listing_type'])) {
        $selected_type = sanitize_text_field(wp_unslash($_POST['eh_listing_type']));
    } else {
        $selected_type = $current_type;
    }

    $types = array(
        ''            => __('Select website content', 'hello-elementor-child'),
        'Free'        => __('Free Services', 'hello-elementor-child'),
        'Paid'        => __('Paid Services', 'hello-elementor-child'),
        'Both' => __('Both', 'hello-elementor-child'),
    );
    ?>
    <div class="wpbdp-form-field wpbdp-form-field-type-select wpbdp-full eh-listing-type-field">
        <div class="wpbdp-form-field-label">
            <label for="eh-listing-type"><?php esc_html_e('Website Content', 'hello-elementor-child'); ?></label>
        </div>
        <div class="wpbdp-form-field-inner">
            <select id="eh-listing-type" name="eh_listing_type">
                <?php foreach ($types as $value => $label) : ?>
                    <option value="<?php echo esc_attr($value); ?>" <?php selected($selected_type, $value); ?>><?php echo esc_html($label); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>
    <?php
}

/**
 * Save custom Tags, Country and Type when BD listing is submitted or edited
 */
add_action('wpbdp_save_listing', 'eh_save_listing_custom_fields', 20, 2);

function eh_save_listing_custom_fields($listing_id, $is_new) {
    // Save tags.
    if (isset($_POST['eh_listing_tags'])) {
        $tags_input = sanitize_text_field(wp_unslash($_POST['eh_listing_tags']));

        if (empty($tags_input)) {
            wp_set_post_terms($listing_id, array(), 'wpbdp_tag', false);
        } else {
            $tags = array_map('trim', explode(',', $tags_input));
            $tags = array_filter($tags);
            $tags = array_unique($tags);
            wp_set_post_terms($listing_id, $tags, 'wpbdp_tag', false);
        }
    }

    // Save country.
    if (eh_show_listing_country() && isset($_POST['eh_listing_country'])) {
        $country = sanitize_text_field(wp_unslash($_POST['eh_listing_country']));
        if (!empty($country)) {
            update_post_meta($listing_id, '_eh_listing_country', $country);
        } else {
            delete_post_meta($listing_id, '_eh_listing_country');
        }
    }

    // Save type.
    if (isset($_POST['eh_listing_type'])) {
        $type = sanitize_text_field(wp_unslash($_POST['eh_listing_type']));
        if (!empty($type)) {
            update_post_meta($listing_id, '_eh_listing_type', $type);
        } else {
            delete_post_meta($listing_id, '_eh_listing_type');
        }
    }

}

/**
 * Render search filter sidebar form
 */
function eh_render_search_filters() {
    $search_url = wpbdp_url('search');

    $current_kw       = isset($_GET['kw']) ? sanitize_text_field(wp_unslash($_GET['kw'])) : '';
    $current_category = isset($_GET['eh_category']) ? sanitize_text_field(wp_unslash($_GET['eh_category'])) : '';
    $current_types    = isset($_GET['eh_type']) ? array_map('sanitize_text_field', wp_unslash((array) $_GET['eh_type'])) : array();

    // Get all countries from existing listing countries (for the dropdown).
    $countries_in_use = eh_get_listing_countries_in_use();
    $current_country    = isset($_GET['eh_country']) ? sanitize_text_field(wp_unslash($_GET['eh_country'])) : '';

    ob_start();
    ?>
    <form action="<?php echo esc_url($search_url); ?>" method="get" class="eh-filter-form">
        <?php if (!function_exists('wpbdp_rewrite_on') || !wpbdp_rewrite_on()) : ?>
            <?php $page_id = wpbdp_get_page_id(); ?>
            <?php if ($page_id) : ?>
                <input type="hidden" name="page_id" value="<?php echo esc_attr($page_id); ?>" />
            <?php endif; ?>
        <?php endif; ?>
        <input type="hidden" name="wpbdp_view" value="search" />
        <input type="hidden" name="dosrch" value="1" />

        <!-- Search -->
        <div class="eh-filter-group">
            <h4 class="eh-filter-title"><?php esc_html_e('Search Listings', 'hello-elementor-child'); ?></h4>
            <div class="eh-filter-search-wrap">
                <input type="text" name="kw" class="eh-filter-search-input" placeholder="<?php esc_attr_e('Search websites...', 'hello-elementor-child'); ?>" value="<?php echo esc_attr($current_kw); ?>" />
                <svg class="eh-filter-search-icon" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
            </div>
        </div>

        <!-- Category -->
        <div class="eh-filter-group">
            <h4 class="eh-filter-title"><?php esc_html_e('Category', 'hello-elementor-child'); ?></h4>
            <div class="eh-filter-select-wrap">
                <select name="eh_category" class="eh-filter-select">
                    <?php eh_render_wpbdp_category_select_options($current_category); ?>
                </select>
                <svg class="eh-filter-select-icon" xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg>
            </div>
        </div>

        <!-- Country -->
        <?php if (eh_show_listing_country() && !empty($countries_in_use)) : ?>
        <div class="eh-filter-group">
            <h4 class="eh-filter-title"><?php esc_html_e('Country', 'hello-elementor-child'); ?></h4>
            <div class="eh-filter-select-wrap">
                <select name="eh_country" class="eh-filter-select">
                    <option value=""><?php esc_html_e('All Countries', 'hello-elementor-child'); ?></option>
                    <?php foreach ($countries_in_use as $country_name) : ?>
                        <option value="<?php echo esc_attr($country_name); ?>" <?php selected($current_country, $country_name); ?>><?php echo esc_html($country_name); ?></option>
                    <?php endforeach; ?>
                </select>
                <svg class="eh-filter-select-icon" xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg>
            </div>
        </div>
        <?php endif; ?>

        <!-- Type -->
        <div class="eh-filter-group">
            <h4 class="eh-filter-title"><?php esc_html_e('Website Content', 'hello-elementor-child'); ?></h4>
            <div class="eh-filter-checkboxes">
                <?php
                $type_options = array('Free' => __('Free', 'hello-elementor-child'), 'Paid' => __('Paid', 'hello-elementor-child'), 'Both' => __('Both', 'hello-elementor-child'));
                foreach ($type_options as $val => $label) : ?>
                    <label class="eh-filter-checkbox-label">
                        <input type="checkbox" name="eh_type[]" value="<?php echo esc_attr($val); ?>" <?php checked(in_array($val, $current_types)); ?> />
                        <span class="eh-checkmark"></span>
                        <span class="eh-check-label"><?php echo esc_html($label); ?></span>
                    </label>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="eh-filter-actions">
            <button type="submit" class="eh-btn eh-btn-apply">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"></polygon></svg>
                <?php esc_html_e('Apply Filters', 'hello-elementor-child'); ?>
            </button>
            <a href="<?php echo esc_url($search_url); ?>" class="eh-btn eh-btn-reset">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="1 4 1 10 7 10"></polyline><path d="M3.51 15a9 9 0 1 0 2.13-9.36L1 10"></path></svg>
                <?php esc_html_e('Reset Filters', 'hello-elementor-child'); ?>
            </a>
        </div>
    </form>
    <?php
    return ob_get_clean();
}

/**
 * Handle custom sorting on search results page
 */
add_filter('wpbdp_search_query_posts_args', 'eh_handle_search_sorting', 10);

function eh_handle_search_sorting($args) {
    if (empty($_GET['eh_sort'])) {
        return $args;
    }

    $sort = sanitize_text_field(wp_unslash($_GET['eh_sort']));

    switch ($sort) {
        case 'newest':
            $args['orderby'] = 'date';
            $args['order'] = 'DESC';
            break;

        case 'rating':
            // Sort by rating meta field (highest first)
            $args['orderby'] = 'meta_value_num';
            $args['meta_key'] = '_eh_listing_rating';
            $args['order'] = 'DESC';
            break;

        case 'name':
            $args['orderby'] = 'title';
            $args['order'] = 'ASC';
            break;
    }

    return $args;
}

/**
 * Filter BD search query by custom filters (category, type, country)
 */
add_filter('wpbdp_search_query_posts_args', 'eh_filter_search_results', 15);

function eh_filter_search_results($args) {
    $tax_queries = array();

    // Category filter.
    if (!empty($_GET['eh_category'])) {
        $tax_queries[] = array(
            'taxonomy' => 'wpbdp_category',
            'field'    => 'slug',
            'terms'    => sanitize_text_field(wp_unslash($_GET['eh_category'])),
        );
    }

    // Type filter (meta query).
    if (!empty($_GET['eh_type'])) {
        $type_values = array_map('sanitize_text_field', wp_unslash((array) $_GET['eh_type']));
        if (!isset($args['meta_query'])) {
            $args['meta_query'] = array();
        }
        $args['meta_query'][] = array(
            'key'     => '_eh_listing_type',
            'value'   => $type_values,
            'compare' => 'IN',
        );
    }

    // Country filter (meta query).
    if (eh_show_listing_country() && !empty($_GET['eh_country'])) {
        $country_values = array_map('sanitize_text_field', wp_unslash((array) $_GET['eh_country']));
        if (!isset($args['meta_query'])) {
            $args['meta_query'] = array();
        }
        $args['meta_query'][] = array(
            'key'     => '_eh_listing_country',
            'value'   => $country_values,
            'compare' => 'IN',
        );
    }

    if (!empty($tax_queries)) {
        if (count($tax_queries) > 1) {
            $tax_queries['relation'] = 'AND';
        }
        if (!empty($args['tax_query'])) {
            if (!isset($args['tax_query']['relation'])) {
                $existing = $args['tax_query'];
                $args['tax_query'] = array('relation' => 'AND');
                $args['tax_query'][] = $existing;
            }
            $args['tax_query'][] = $tax_queries;
        } else {
            $args['tax_query'] = $tax_queries;
        }
    }

    return $args;
}

/**
 * Get all countries currently used by listings (for filter dropdown)
 */
function eh_get_listing_countries_in_use() {
    global $wpdb;
    $countries = $wpdb->get_col($wpdb->prepare(
        "SELECT DISTINCT meta_value FROM {$wpdb->postmeta} WHERE meta_key = %s AND meta_value != '' ORDER BY meta_value",
        '_eh_listing_country'
    ));
    return $countries;
}

/**
 * Register Newspapers Custom Post Type
 */
add_action('init', 'eh_register_newspapers_cpt');

function eh_register_newspapers_cpt() {
    $labels = array(
        'name'                  => _x('Newspapers', 'Post Type General Name', 'hello-elementor-child'),
        'singular_name'         => _x('Newspaper', 'Post Type Singular Name', 'hello-elementor-child'),
        'menu_name'             => __('Newspapers', 'hello-elementor-child'),
        'name_admin_bar'        => __('Newspaper', 'hello-elementor-child'),
        'archives'              => __('Newspaper Archives', 'hello-elementor-child'),
        'attributes'            => __('Newspaper Attributes', 'hello-elementor-child'),
        'parent_item_colon'     => __('Parent Newspaper:', 'hello-elementor-child'),
        'all_items'             => __('All Newspapers', 'hello-elementor-child'),
        'add_new_item'          => __('Add New Newspaper', 'hello-elementor-child'),
        'add_new'               => __('Add New', 'hello-elementor-child'),
        'new_item'              => __('New Newspaper', 'hello-elementor-child'),
        'edit_item'             => __('Edit Newspaper', 'hello-elementor-child'),
        'update_item'           => __('Update Newspaper', 'hello-elementor-child'),
        'view_item'             => __('View Newspaper', 'hello-elementor-child'),
        'view_items'            => __('View Newspapers', 'hello-elementor-child'),
        'search_items'          => __('Search Newspaper', 'hello-elementor-child'),
        'not_found'             => __('Not found', 'hello-elementor-child'),
        'not_found_in_trash'    => __('Not found in Trash', 'hello-elementor-child'),
        'featured_image'        => __('Featured Image', 'hello-elementor-child'),
        'set_featured_image'    => __('Set featured image', 'hello-elementor-child'),
        'remove_featured_image' => __('Remove featured image', 'hello-elementor-child'),
        'use_featured_image'    => __('Use as featured image', 'hello-elementor-child'),
        'insert_into_item'      => __('Insert into newspaper', 'hello-elementor-child'),
        'uploaded_to_this_item' => __('Uploaded to this newspaper', 'hello-elementor-child'),
        'items_list'            => __('Newspapers list', 'hello-elementor-child'),
        'items_list_navigation' => __('Newspapers list navigation', 'hello-elementor-child'),
        'filter_items_list'     => __('Filter newspapers list', 'hello-elementor-child'),
    );
    
    $args = array(
        'label'                 => __('Newspaper', 'hello-elementor-child'),
        'description'           => __('Newspapers for slider display', 'hello-elementor-child'),
        'labels'                => $labels,
        'supports'              => array('title', 'editor', 'excerpt', 'thumbnail', 'custom-fields'),
        'hierarchical'          => false,
        'public'                => true,
        'show_ui'               => true,
        'show_in_menu'          => true,
        'menu_position'         => 25,
        'menu_icon'             => 'dashicons-format-aside',
        'show_in_admin_bar'     => true,
        'show_in_nav_menus'     => true,
        'can_export'            => true,
        'has_archive'           => false,
        'exclude_from_search'   => true,
        'publicly_queryable'    => false,
        'capability_type'       => 'post',
        'show_in_rest'          => true,
    );
    
    register_post_type('newspapers', $args);
}

/**
 * Add meta box for Press Review Link
 */
add_action('add_meta_boxes', 'eh_add_newspaper_meta_box');

function eh_add_newspaper_meta_box() {
    add_meta_box(
        'eh_newspaper_details',
        __('Newspaper Details', 'hello-elementor-child'),
        'eh_render_newspaper_meta_box',
        'newspapers',
        'normal',
        'default'
    );
}

function eh_render_newspaper_meta_box($post) {
    wp_nonce_field('eh_save_newspaper_meta', 'eh_newspaper_nonce');
    
    $press_review_link = get_post_meta($post->ID, '_eh_press_review_link', true);
    
    ?>
    <div class="eh-newspaper-meta">
        <p>
            <label for="eh_press_review_link"><?php _e('Press Review Link:', 'hello-elementor-child'); ?></label><br>
            <input type="url" id="eh_press_review_link" name="eh_press_review_link" 
                   value="<?php echo esc_url($press_review_link); ?>" 
                   placeholder="https://example.com/press-review" 
                   style="width: 100%; max-width: 400px;">
            <span class="description"><?php _e('Enter the URL for the Press Review button', 'hello-elementor-child'); ?></span>
        </p>
    </div>
    <?php
}

/**
 * Save newspaper meta data
 */
add_action('save_post', 'eh_save_newspaper_meta', 10, 2);

function eh_save_newspaper_meta($post_id, $post) {
    if (!isset($_POST['eh_newspaper_nonce']) || !wp_verify_nonce($_POST['eh_newspaper_nonce'], 'eh_save_newspaper_meta')) {
        return $post_id;
    }
    
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return $post_id;
    }
    
    if ($post->post_type != 'newspapers') {
        return $post_id;
    }
    
    if (!current_user_can('edit_post', $post_id)) {
        return $post_id;
    }
    
    if (isset($_POST['eh_press_review_link'])) {
        $link = sanitize_url($_POST['eh_press_review_link']);
        update_post_meta($post_id, '_eh_press_review_link', $link);
    }
}

/**
 * Add admin menu page for Slider Management
 */
add_action('admin_menu', 'eh_add_slider_management_page');

function eh_add_slider_management_page() {
    add_menu_page(
        __('Slider Management', 'hello-elementor-child'),
        __('Slider Management', 'hello-elementor-child'),
        'manage_options',
        'eh-slider-management',
        'eh_render_slider_management_page',
        'dashicons-images-alt2',
        26
    );
}

function eh_render_slider_management_page() {
    // Enqueue admin styles
    wp_enqueue_style(
        'eh-slider-admin',
        get_stylesheet_directory_uri() . '/assets/css/slider-admin.css',
        array(),
        '1.0.0'
    );
    
    // Get stats
    $total_newspapers = wp_count_posts('newspapers');
    $published_count = $total_newspapers->publish;
    $draft_count = $total_newspapers->draft;
    
    ?>
    <div class="wrap eh-slider-management-wrap">
        <h1><?php _e('Slider Management', 'hello-elementor-child'); ?></h1>
        
        <div class="eh-slider-intro">
            <p><?php _e('Manage your newspaper slider content here. Create and edit newspapers to display in the Advanced Slider widget. Add press review links and featured images to showcase in the homepage slider.', 'hello-elementor-child'); ?></p>
        </div>
        
        <!-- Stats Cards -->
        <div class="eh-slider-stats">
            <div class="eh-stat-box">
                <span class="stat-number"><?php echo esc_html($published_count); ?></span>
                <span class="stat-label"><?php _e('Published', 'hello-elementor-child'); ?></span>
            </div>
            <div class="eh-stat-box">
                <span class="stat-number"><?php echo esc_html($draft_count); ?></span>
                <span class="stat-label"><?php _e('Drafts', 'hello-elementor-child'); ?></span>
            </div>
            <div class="eh-stat-box">
                <span class="stat-number"><?php echo esc_html($published_count + $draft_count); ?></span>
                <span class="stat-label"><?php _e('Total', 'hello-elementor-child'); ?></span>
            </div>
        </div>
        
        <div class="eh-slider-actions">
            <a href="<?php echo admin_url('post-new.php?post_type=newspapers'); ?>" class="button button-primary">
                <?php _e('Add New Newspaper', 'hello-elementor-child'); ?>
            </a>
            <a href="<?php echo admin_url('edit.php?post_type=newspapers'); ?>" class="button button-secondary">
                <?php _e('Manage All Newspapers', 'hello-elementor-child'); ?>
            </a>
        </div>
        
        <div class="eh-slider-info">
            <h3><?php _e('Recent Newspapers', 'hello-elementor-child'); ?></h3>
            <?php
            $newspapers = get_posts(array(
                'post_type' => 'newspapers',
                'post_status' => 'publish',
                'numberposts' => 5,
                'orderby' => 'date',
                'order' => 'DESC'
            ));
            
            if ($newspapers) {
                echo '<table class="wp-list-table widefat fixed striped">';
                echo '<thead><tr><th>' . __('Title', 'hello-elementor-child') . '</th><th>' . __('Press Review Link', 'hello-elementor-child') . '</th><th>' . __('Date', 'hello-elementor-child') . '</th><th>' . __('Actions', 'hello-elementor-child') . '</th></tr></thead>';
                echo '<tbody>';
                
                foreach ($newspapers as $newspaper) {
                    $press_link = get_post_meta($newspaper->ID, '_eh_press_review_link', true);
                    echo '<tr>';
                    echo '<td data-label="' . esc_attr__('Title', 'hello-elementor-child') . '"><strong>' . esc_html($newspaper->post_title) . '</strong></td>';
                    echo '<td data-label="' . esc_attr__('Press Review Link', 'hello-elementor-child') . '">' . ($press_link ? '<a href="' . esc_url($press_link) . '" target="_blank">' . esc_html($press_link) . '</a>' : '<em>' . __('No link set', 'hello-elementor-child') . '</em>') . '</td>';
                    echo '<td data-label="' . esc_attr__('Date', 'hello-elementor-child') . '">' . get_the_date('', $newspaper) . '</td>';
                    echo '<td data-label="' . esc_attr__('Actions', 'hello-elementor-child') . '">';
                    echo '<a href="' . get_edit_post_link($newspaper->ID) . '" class="button button-small">' . __('Edit', 'hello-elementor-child') . '</a> ';
                    echo '<a href="' . get_permalink($newspaper->ID) . '" class="button button-small" target="_blank">' . __('View', 'hello-elementor-child') . '</a>';
                    echo '</td>';
                    echo '</tr>';
                }
                
                echo '</tbody></table>';
            } else {
                echo '<div class="empty-state"><p>' . __('No newspapers found. Create your first newspaper to get started!', 'hello-elementor-child') . '</p></div>';
            }
            ?>
        </div>
        
        <!-- Quick Tips -->
        <div class="eh-slider-tips">
            <h4><?php _e('Quick Tips', 'hello-elementor-child'); ?></h4>
            <ul>
                <li><?php _e('Add a featured image to each newspaper - it will be used as the slider background.', 'hello-elementor-child'); ?></li>
                <li><?php _e('Set the "Press Review Link" field to link to external press coverage.', 'hello-elementor-child'); ?></li>
                <li><?php _e('Use the Advanced Slider widget in Elementor to display these newspapers.', 'hello-elementor-child'); ?></li>
                <li><?php _e('Newspapers are displayed in the slider in chronological order (newest first).', 'hello-elementor-child'); ?></li>
            </ul>
        </div>
    </div>
    <?php
}

/**
 * Add admin meta box for listing ratings/reviews
 */
add_action('add_meta_boxes', 'eh_add_listing_rating_meta_box');

function eh_add_listing_rating_meta_box() {
    add_meta_box(
        'eh_listing_rating',
        __('Listing Rating & Reviews', 'hello-elementor-child'),
        'eh_render_listing_rating_meta_box',
        'wpbdp_listing',
        'side',
        'default'
    );
}

function eh_render_listing_rating_meta_box($post) {
    $rating       = floatval(get_post_meta($post->ID, '_eh_listing_rating', true));
    $review_count = intval(get_post_meta($post->ID, '_eh_listing_review_count', true));
    wp_nonce_field('eh_save_listing_rating', 'eh_listing_rating_nonce');
    ?>
    <p>
        <label for="eh_rating"><?php esc_html_e('Rating (0-5):', 'hello-elementor-child'); ?></label><br>
        <input type="number" id="eh_rating" name="eh_rating" value="<?php echo esc_attr($rating); ?>" min="0" max="5" step="0.1" style="width:100%">
    </p>
    <p>
        <label for="eh_review_count"><?php esc_html_e('Review Count:', 'hello-elementor-child'); ?></label><br>
        <input type="number" id="eh_review_count" name="eh_review_count" value="<?php echo esc_attr($review_count); ?>" min="0" style="width:100%">
    </p>
    <?php
}

add_action('save_post_wpbdp_listing', 'eh_save_listing_rating_meta_box', 20);

function eh_save_listing_rating_meta_box($post_id) {
    if (!isset($_POST['eh_listing_rating_nonce'])) {
        return;
    }
    if (!wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['eh_listing_rating_nonce'])), 'eh_save_listing_rating')) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    if (isset($_POST['eh_rating'])) {
        $rating = floatval(wp_unslash($_POST['eh_rating']));
        $rating = min(5, max(0, $rating));
        update_post_meta($post_id, '_eh_listing_rating', $rating);
    }
    if (isset($_POST['eh_review_count'])) {
        $count = intval(wp_unslash($_POST['eh_review_count']));
        update_post_meta($post_id, '_eh_listing_review_count', $count);
    }
}

/**
 * Override BD template for single listing to use custom template with debug info
 */
add_filter('wpbdp_template', 'eh_override_listing_template', 10, 3);

function eh_override_listing_template($template, $template_name, $args) {
    // Only override the single listing template
    if ($template_name === 'businessdirectory-listing') {
        $custom_template = get_stylesheet_directory() . '/business-directory/businessdirectory-listing.tpl.php';
        if (file_exists($custom_template)) {
            return $custom_template;
        }
    }

    // Override the main page template
    if ($template_name === 'businessdirectory-main-page') {
        $custom_template = get_stylesheet_directory() . '/business-directory/main-page.tpl.php';
        if (file_exists($custom_template)) {
            return $custom_template;
        }
    }

    // Override the category page template
    if ($template_name === 'businessdirectory-category') {
        $custom_template = get_stylesheet_directory() . '/business-directory/category.tpl.php';
        if (file_exists($custom_template)) {
            return $custom_template;
        }
    }

    return $template;
}

/**
 * Alternative: Use wpbdp_template_file filter
 */
add_filter('wpbdp_template_file', 'eh_override_listing_template_file', 10, 2);

function eh_override_listing_template_file($file, $template) {
    if ($template === 'businessdirectory-listing') {
        $custom_file = get_stylesheet_directory() . '/business-directory/businessdirectory-listing.tpl.php';
        if (file_exists($custom_file)) {
            return $custom_file;
        }
    }

    if ($template === 'businessdirectory-main-page') {
        $custom_file = get_stylesheet_directory() . '/business-directory/main-page.tpl.php';
        if (file_exists($custom_file)) {
            return $custom_file;
        }
    }

    if ($template === 'businessdirectory-category') {
        $custom_file = get_stylesheet_directory() . '/business-directory/category.tpl.php';
        if (file_exists($custom_file)) {
            return $custom_file;
        }
    }

    return $file;
}

/**
 * Debug: Add action to check what template is being loaded
 */
add_action('wpbdp_before_render_listing', 'eh_debug_listing_template');

function eh_debug_listing_template() {
    if (current_user_can('administrator')) {
        $custom_template = get_stylesheet_directory() . '/business-directory/businessdirectory-listing.tpl.php';
        echo '<!-- BD Template Debug: Checking for custom template at: ' . esc_html($custom_template) . ' -->';
        echo '<!-- BD Template Debug: File exists: ' . (file_exists($custom_template) ? 'YES' : 'NO') . ' -->';
    }
}

/**
 * Direct template override for BD single listing page
 */
add_filter('template_include', 'eh_bd_single_template_override', 99);

function eh_bd_single_template_override($template) {
    // Check if this is a BD listing single page
    if (is_singular('wpbdp_listing')) {
        // Force BD to use our custom template part
        add_filter('wpbdp_template_paths', 'eh_add_custom_template_path', 999);
    }
    return $template;
}

function eh_add_custom_template_path($paths) {
    // Add our child theme directory as the first path to check
    $custom_path = get_stylesheet_directory() . '/business-directory/';
    if (file_exists($custom_path)) {
        // Add to beginning so it's checked first
        array_unshift($paths, $custom_path);
    }
    return $paths;
}

// Add Rating and Review Count metabox to BD listing admin edit page
add_action('add_meta_boxes', 'eh_add_listing_rating_metabox', 20);
function eh_add_listing_rating_metabox() {
    add_meta_box(
        'eh_listing_rating_metabox',
        __('Listing Rating & Reviews', 'hello-elementor-child'),
        'eh_render_listing_rating_metabox',
        'wpbdp_listing',
        'side',
        'high'
    );
}

function eh_render_listing_rating_metabox($post) {
    wp_nonce_field('eh_listing_rating_save', 'eh_listing_rating_nonce');

    $rating = get_post_meta($post->ID, '_eh_listing_rating', true);
    $review_count = get_post_meta($post->ID, '_eh_listing_review_count', true);
    ?>
    <p>
        <label for="eh_listing_rating"><strong><?php _e('Rating (0-5):', 'hello-elementor-child'); ?></strong></label><br>
        <input type="number" id="eh_listing_rating" name="eh_listing_rating" value="<?php echo esc_attr($rating); ?>" min="0" max="5" step="0.1" style="width:100%;">
    </p>
    <p>
        <label for="eh_listing_review_count"><strong><?php _e('Review Count:', 'hello-elementor-child'); ?></strong></label><br>
        <input type="number" id="eh_listing_review_count" name="eh_listing_review_count" value="<?php echo esc_attr($review_count); ?>" min="0" step="1" style="width:100%;">
    </p>
    <?php
}

add_action('save_post', 'eh_save_listing_rating_metabox');
function eh_save_listing_rating_metabox($post_id) {
    // Check if nonce is set and valid
    if (!isset($_POST['eh_listing_rating_nonce']) || !wp_verify_nonce($_POST['eh_listing_rating_nonce'], 'eh_listing_rating_save')) {
        return;
    }

    // Check if user has permission
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    // Check if this is a BD listing
    if (get_post_type($post_id) !== 'wpbdp_listing') {
        return;
    }

    // Save rating
    if (isset($_POST['eh_listing_rating'])) {
        $rating = floatval($_POST['eh_listing_rating']);
        $rating = min(5, max(0, $rating)); // Clamp between 0-5
        update_post_meta($post_id, '_eh_listing_rating', $rating);
    }

    // Save review count
    if (isset($_POST['eh_listing_review_count'])) {
        $review_count = intval($_POST['eh_listing_review_count']);
        update_post_meta($post_id, '_eh_listing_review_count', $review_count);
    }
}

/**
 * Sync Featured Listing status to BD database table
 * The BD featured listings query checks wpbdp_listings.is_sticky column
 */
add_action('save_post', 'eh_sync_featured_listing_status', 30);

function eh_sync_featured_listing_status($post_id) {
    // Only process BD listings
    if (get_post_type($post_id) !== 'wpbdp_listing') {
        return;
    }

    // Check if user has permission
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    // Avoid autosave
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    global $wpdb;

    // Check for ACF field 'listing_type' (common field name based on screenshot)
    // Or check for post meta that might be set by the custom field
    $is_featured = false;

    // Check ACF field if ACF is active
    if (function_exists('get_field')) {
        $listing_type = get_field('listing_type', $post_id);
        if ($listing_type === 'featured_listing' || $listing_type === 'featured' || $listing_type === 'Featured Listing') {
            $is_featured = true;
        }
    }

    // Also check for other possible meta keys that might store this value
    // This handles cases where the field might be named differently
    $possible_meta_keys = array(
        'listing_type',
        '_listing_type',
        'directory_listing_options',
        '_directory_listing_options',
        'listing_options',
    );

    foreach ($possible_meta_keys as $meta_key) {
        $meta_value = get_post_meta($post_id, $meta_key, true);
        if (!empty($meta_value)) {
            if (is_array($meta_value)) {
                // If it's an array, check if 'featured' or 'featured_listing' is in it
                if (in_array('featured_listing', $meta_value, true) ||
                    in_array('featured', $meta_value, true) ||
                    (isset($meta_value['listing_type']) && ($meta_value['listing_type'] === 'featured_listing' || $meta_value['listing_type'] === 'featured'))) {
                    $is_featured = true;
                    break;
                }
            } else {
                // If it's a string
                if ($meta_value === 'featured_listing' || $meta_value === 'featured' || $meta_value === 'Featured Listing') {
                    $is_featured = true;
                    break;
                }
            }
        }
    }

    // Update the BD listings table
    // Check if a row exists for this listing
    $existing = $wpdb->get_var($wpdb->prepare(
        "SELECT 1 FROM {$wpdb->prefix}wpbdp_listings WHERE listing_id = %d",
        $post_id
    ));

    if ($existing) {
        // Update existing row
        $wpdb->update(
            $wpdb->prefix . 'wpbdp_listings',
            array('is_sticky' => $is_featured ? 1 : 0),
            array('listing_id' => $post_id),
            array('%d'),
            array('%d')
        );
    } else {
        // Insert new row if listing doesn't exist in the table yet
        $wpdb->insert(
            $wpdb->prefix . 'wpbdp_listings',
            array(
                'listing_id' => $post_id,
                'is_sticky' => $is_featured ? 1 : 0,
                'fee_id' => 0,
                'fee_days' => 0,
                'fee_images' => 0,
                'fee_price' => 0,
                'is_recurring' => 0,
            ),
            array('%d', '%d', '%d', '%d', '%d', '%f', '%d')
        );
    }

    // Clear BD cache
    if (function_exists('WPBDP_Utils') && method_exists('WPBDP_Utils', 'cache_delete_group')) {
        WPBDP_Utils::cache_delete_group('wpbdp_listings');
    }
}

/**
 * Bulk sync all existing featured listings to BD database
 * Run this once by visiting: /?eh_sync_all_featured=1 (admin only)
 */
add_action('init', 'eh_bulk_sync_featured_listings');

function eh_bulk_sync_featured_listings() {
    if (!isset($_GET['eh_sync_all_featured']) || !is_user_logged_in() || !current_user_can('manage_options')) {
        return;
    }

    global $wpdb;

    // Get all BD listings
    $listings = get_posts(array(
        'post_type' => 'wpbdp_listing',
        'posts_per_page' => -1,
        'post_status' => 'publish',
    ));

    $synced = 0;
    $errors = array();

    foreach ($listings as $listing) {
        $is_featured = false;

        // Check ACF field if ACF is active
        if (function_exists('get_field')) {
            $listing_type = get_field('listing_type', $listing->ID);
            if ($listing_type === 'featured_listing' || $listing_type === 'featured' || $listing_type === 'Featured Listing') {
                $is_featured = true;
            }
        }

        // Check other possible meta keys
        $possible_meta_keys = array(
            'listing_type',
            '_listing_type',
            'directory_listing_options',
            '_directory_listing_options',
            'listing_options',
        );

        foreach ($possible_meta_keys as $meta_key) {
            $meta_value = get_post_meta($listing->ID, $meta_key, true);
            if (!empty($meta_value)) {
                if (is_array($meta_value)) {
                    if (in_array('featured_listing', $meta_value, true) ||
                        in_array('featured', $meta_value, true) ||
                        (isset($meta_value['listing_type']) && ($meta_value['listing_type'] === 'featured_listing' || $meta_value['listing_type'] === 'featured'))) {
                        $is_featured = true;
                        break;
                    }
                } else {
                    if ($meta_value === 'featured_listing' || $meta_value === 'featured' || $meta_value === 'Featured Listing') {
                        $is_featured = true;
                        break;
                    }
                }
            }
        }

        // Update database
        $existing = $wpdb->get_var($wpdb->prepare(
            "SELECT 1 FROM {$wpdb->prefix}wpbdp_listings WHERE listing_id = %d",
            $listing->ID
        ));

        if ($existing) {
            $result = $wpdb->update(
                $wpdb->prefix . 'wpbdp_listings',
                array('is_sticky' => $is_featured ? 1 : 0),
                array('listing_id' => $listing->ID),
                array('%d'),
                array('%d')
            );
        } else {
            $result = $wpdb->insert(
                $wpdb->prefix . 'wpbdp_listings',
                array(
                    'listing_id' => $listing->ID,
                    'is_sticky' => $is_featured ? 1 : 0,
                    'fee_id' => 0,
                    'fee_days' => 0,
                    'fee_images' => 0,
                    'fee_price' => 0,
                    'is_recurring' => 0,
                ),
                array('%d', '%d', '%d', '%d', '%d', '%f', '%d')
            );
        }

        if ($result !== false) {
            $synced++;
        } else {
            $errors[] = 'Error syncing listing ID: ' . $listing->ID;
        }
    }

    // Clear BD cache
    if (function_exists('WPBDP_Utils') && method_exists('WPBDP_Utils', 'cache_delete_group')) {
        WPBDP_Utils::cache_delete_group('wpbdp_listings');
    }

    // Output results and exit
    wp_die(sprintf(
        '<h2>Featured Listings Sync Complete</h2>' .
        '<p><strong>Listings synced:</strong> %d</p>' .
        '<p><strong>Total listings checked:</strong> %d</p>' .
        '%s' .
        '<p><a href="%s">Go back to site</a></p>',
        $synced,
        count($listings),
        !empty($errors) ? '<p><strong>Errors:</strong><br>' . implode('<br>', $errors) . '</p>' : '',
        esc_url(home_url())
    ));
}

/**
 * Set 20 posts per page for Business Directory listings
 */
add_filter('wpbdp_listings_query_args', 'eh_set_listings_posts_per_page', 20);
add_filter('wpbdp_search_query_posts_args', 'eh_set_listings_posts_per_page', 20);

function eh_set_listings_posts_per_page($args) {
    $args['posts_per_page'] = 20;
    return $args;
}

/**
 * Remove default BD pagination from search results (we use custom numbered pagination)
 */
add_filter('wpbdp_display_pagination_in_listings_wrapper', 'eh_disable_bd_search_pagination');

function eh_disable_bd_search_pagination($display) {
    // Check if we're on a search results page by checking URL parameters
    if (isset($_GET['wpbdp_view']) && $_GET['wpbdp_view'] === 'search') {
        return false;
    }
    return $display;
}

/**
 * Country Listings Shortcode
 * Displays listings filtered by country with sidebar filter
 * Shortcode: [eh_country_listings]
 */
add_shortcode('eh_country_listings', 'eh_render_country_listings');

function eh_render_country_listings($atts) {
    if (!eh_show_listing_country()) {
        return '';
    }

    ob_start();
    include get_stylesheet_directory() . '/business-directory/country-listings.tpl.php';
    return ob_get_clean();
}

/**
 * Add My Listings tab to User Registration account page
 */

/**
 * Register My Listings endpoint
 */
add_action('init', 'eh_register_my_listings_endpoint', 20);

function eh_register_my_listings_endpoint() {
    // Get the myaccount page ID
    $myaccount_page_id = get_option('user_registration_myaccount_page_id');
    if (!$myaccount_page_id) {
        return;
    }

    // Register the endpoint
    add_rewrite_endpoint('my-listings', EP_PAGES);

    // Flush rewrite rules once (remove this after first page load)
    $flushed = get_option('eh_my_listings_rewrite_flushed');
    if (!$flushed) {
        flush_rewrite_rules();
        update_option('eh_my_listings_rewrite_flushed', true);
    }
}

/**
 * Add My Listings menu item to account navigation
 */
add_filter('user_registration_account_menu_items', 'eh_add_my_listings_menu_item', 10, 1);

function eh_add_my_listings_menu_item($items) {
    // Insert My Listings after Dashboard
    $new_items = array();
    foreach ($items as $key => $value) {
        $new_items[$key] = $value;
        if ($key === 'dashboard') {
            $new_items['my-listings'] = __('My Listings', 'hello-elementor-child');
        }
    }
    return $new_items;
}

/**
 * Get My Listings endpoint URL
 */
add_filter('ur_get_account_endpoint_url', 'eh_get_my_listings_endpoint_url', 10, 2);

function eh_get_my_listings_endpoint_url($url, $endpoint) {
    if ('my-listings' !== $endpoint) {
        return $url;
    }

    $myaccount_page_id = get_option('user_registration_myaccount_page_id');
    if (!$myaccount_page_id) {
        return $url;
    }

    $myaccount_url = get_permalink($myaccount_page_id);
    return trailingslashit($myaccount_url) . 'my-listings/';
}

/**
 * Check if we're on the My Listings endpoint
 */
function eh_is_my_listings_endpoint() {
    global $wp;

    if (!isset($wp->query_vars['my-listings'])) {
        return false;
    }

    return true;
}

/**
 * Add My Listings menu item classes
 */
add_filter('user_registration_account_menu_item_classes', 'eh_add_my_listings_menu_classes', 10, 2);

function eh_add_my_listings_menu_classes($classes, $endpoint) {
    if ('my-listings' === $endpoint && eh_is_my_listings_endpoint()) {
        $classes[] = 'is-active';
    }
    return $classes;
}

/**
 * Display My Listings content when on the my-listings endpoint
 */
add_action('user_registration_account_content', 'eh_render_my_listings_content', 10, 1);

function eh_render_my_listings_content() {
    // Check if we're on the my-listings endpoint
    if (!eh_is_my_listings_endpoint()) {
        return;
    }

    // Check if Business Directory Plugin is active
    if (!function_exists('wpbdp')) {
        echo '<p>' . esc_html__('Business Directory Plugin is not active.', 'hello-elementor-child') . '</p>';
        return;
    }

    // Check if user is logged in
    if (!is_user_logged_in()) {
        echo '<p>' . esc_html__('Please log in to view your listings.', 'hello-elementor-child') . '</p>';
        return;
    }

    $current_user = wp_get_current_user();

    // Get current page from URL (User Registration uses different URL structure)
    $current_page = 1;
    if (isset($_GET['paged']) && !empty($_GET['paged'])) {
        $current_page = max(1, intval($_GET['paged']));
    }

    // Query the user's listings - 20 per page
    $args = array(
        'post_type'        => WPBDP_POST_TYPE,
        'post_status'      => array('publish', 'pending', 'draft'),
        'posts_per_page'   => 20,
        'paged'            => $current_page,
        'author'           => $current_user->ID,
        'wpbdp_main_query' => true,
    );

    $query = new WP_Query($args);

    echo '<div id="wpbdp-manage-listings-page" class="wpbdp-manage-listings-page businessdirectory-manage-listings businessdirectory wpbdp-page">';

    if ($query->have_posts()) {
        echo '<p>' . esc_html__('Your current listings are shown below. To edit a listing click the edit button. To delete a listing click the delete button.', 'hello-elementor-child') . '</p>';

        // Include the My Listings template directly with query variable available
        $template_path = get_stylesheet_directory() . '/business-directory/my-listings.tpl.php';
        if (file_exists($template_path)) {
            include $template_path;
        } else {
            // Fallback to generic listings template
            $fallback_path = get_stylesheet_directory() . '/business-directory/listings.tpl.php';
            if (file_exists($fallback_path)) {
                include $fallback_path;
            }
        }

        // Display pagination
        if ($query->max_num_pages > 1) {
            echo '<div class="wpbdp-pagination eh-my-listings-pagination">';
            echo paginate_links(array(
                'base'      => add_query_arg('paged', '%#%'),
                'format'    => '?paged=%#%',
                'mid_size'  => 2,
                'prev_text' => __('Â« Previous', 'hello-elementor-child'),
                'next_text' => __('Next Â»', 'hello-elementor-child'),
                'total'     => $query->max_num_pages,
                'current'   => $current_page,
            ));
            echo '</div>';
        }
    } else {
        echo '<p>' . esc_html__('You do not currently have any listings in the directory.', 'hello-elementor-child') . '</p>';
        printf(
            '<a href="%s">%s</a>.',
            esc_url(wpbdp_get_page_link('main')),
            esc_html__('Return to directory', 'hello-elementor-child')
        );
    }

    echo '</div>';

    wp_reset_postdata();
}

/**
 * Add Featured Listings menu item to account navigation
 * DISABLED - Featured Listings tab removed from My Account
 */
// add_filter('user_registration_account_menu_items', 'eh_add_featured_listings_menu_item', 11, 1);

// function eh_add_featured_listings_menu_item($items) {
//     // Insert Featured Listings after My Listings
//     $new_items = array();
//     foreach ($items as $key => $value) {
//         $new_items[$key] = $value;
//         if ($key === 'my-listings') {
//             $new_items['featured-listings'] = __('Featured Listings', 'hello-elementor-child');
//         }
//     }
//     return $new_items;
// }

/**
 * Register Featured Listings endpoint
 */
add_action('init', 'eh_register_featured_listings_endpoint', 21);

function eh_register_featured_listings_endpoint() {
    add_rewrite_endpoint('featured-listings', EP_PAGES);
}

/**
 * Get Featured Listings endpoint URL
 */
add_filter('ur_get_account_endpoint_url', 'eh_get_featured_listings_endpoint_url', 10, 2);

function eh_get_featured_listings_endpoint_url($url, $endpoint) {
    if ('featured-listings' !== $endpoint) {
        return $url;
    }

    $myaccount_page_id = get_option('user_registration_myaccount_page_id');
    if (!$myaccount_page_id) {
        return $url;
    }

    $myaccount_url = get_permalink($myaccount_page_id);
    return trailingslashit($myaccount_url) . 'featured-listings/';
}

/**
 * Check if we're on the Featured Listings endpoint
 */
function eh_is_featured_listings_endpoint() {
    global $wp;
    return isset($wp->query_vars['featured-listings']);
}

/**
 * Add Featured Listings menu item classes
 */
add_filter('user_registration_account_menu_item_classes', 'eh_add_featured_listings_menu_classes', 10, 2);

function eh_add_featured_listings_menu_classes($classes, $endpoint) {
    if ('featured-listings' === $endpoint && eh_is_featured_listings_endpoint()) {
        $classes[] = 'is-active';
    }
    return $classes;
}

/**
 * Display Featured Listings content
 */
add_action('user_registration_account_content', 'eh_render_featured_listings_content', 11, 1);

function eh_render_featured_listings_content() {
    if (!eh_is_featured_listings_endpoint()) {
        return;
    }

    if (!function_exists('wpbdp')) {
        echo '<p>' . esc_html__('Business Directory Plugin is not active.', 'hello-elementor-child') . '</p>';
        return;
    }

    global $wpdb;

    // Get featured listings
    $q = $wpdb->prepare(
        "SELECT DISTINCT {$wpdb->posts}.ID FROM {$wpdb->posts}
         JOIN {$wpdb->prefix}wpbdp_listings lp ON lp.listing_id = {$wpdb->posts}.ID
         WHERE {$wpdb->posts}.post_status = %s AND {$wpdb->posts}.post_type = %s AND lp.is_sticky = 1
         ORDER BY RAND() LIMIT 50",
        'publish',
        WPBDP_POST_TYPE
    );
    $featured = $wpdb->get_col($q);

    echo '<div id="wpbdp-featured-listings-page" class="wpbdp-featured-listings-page businessdirectory-featured-listings businessdirectory wpbdp-page">';
    echo '<h2>' . esc_html__('Featured Listings', 'hello-elementor-child') . '</h2>';

    if (!empty($featured)) {
        $args = array(
            'post_type'      => WPBDP_POST_TYPE,
            'post_status'    => 'publish',
            'post__in'       => $featured,
            'posts_per_page' => -1,
            'orderby'        => 'post__in',
        );

        $query = new WP_Query($args);

        if ($query->have_posts()) {
            // Include the new featured listings template
            $template_path = get_stylesheet_directory() . '/business-directory/featured-listings.tpl.php';
            if (file_exists($template_path)) {
                include $template_path;
            }
        } else {
            echo '<p>' . esc_html__('No featured listings found.', 'hello-elementor-child') . '</p>';
        }

        wp_reset_postdata();
    } else {
        echo '<p>' . esc_html__('No featured listings available at this time.', 'hello-elementor-child') . '</p>';
    }

    echo '</div>';
}

/**
 * Featured Listings Shortcode
 * Displays featured listings page on any page
 * Shortcode: [eh_featured_listings]
 */
add_shortcode('eh_featured_listings', 'eh_render_featured_listings_shortcode');

function eh_render_featured_listings_shortcode($atts) {
    if (!function_exists('wpbdp')) {
        return '<p>' . esc_html__('Business Directory Plugin is not active.', 'hello-elementor-child') . '</p>';
    }

    ob_start();
    include get_stylesheet_directory() . '/business-directory/featured-listings.tpl.php';
    return ob_get_clean();
}
