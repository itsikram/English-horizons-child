<?php
/**
 * Logo Fetcher for Business Directory Listings
 * Automatically fetches website logos and sets them as listing images
 * 
 * @package Hello_Elementor_Child
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Class EH_Logo_Fetcher
 */
class EH_Logo_Fetcher {

    /**
     * Singleton instance
     */
    private static $instance = null;

    /**
     * Option name for settings
     */
    private $option_name = 'eh_logo_fetcher_settings';

    /**
     * Batch size for processing
     */
    private $batch_size = 5;

    /**
     * Get singleton instance
     */
    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Constructor
     */
    private function __construct() {
        add_action('admin_menu', array($this, 'add_admin_menu'));
        add_action('admin_enqueue_scripts', array($this, 'enqueue_admin_assets'));
        add_action('wp_ajax_eh_fetch_logo_single', array($this, 'ajax_fetch_single_logo'));
        add_action('wp_ajax_eh_fetch_logos_batch', array($this, 'ajax_fetch_batch_logos'));
        add_action('wp_ajax_eh_get_listings_without_logos', array($this, 'ajax_get_listings_without_logos'));
        add_action('wp_ajax_eh_get_all_missing_logos', array($this, 'ajax_get_all_missing_logos'));
        add_action('wp_ajax_eh_clear_fetched_logos', array($this, 'ajax_clear_fetched_logos'));
        add_action('wp_ajax_eh_preview_scrape_logo', array($this, 'ajax_preview_scrape_logo'));
        add_action('wp_ajax_eh_bulk_edit_listings', array($this, 'ajax_bulk_edit_listings'));
    }

    /**
     * Add admin menu page
     */
    public function add_admin_menu() {
        // Add as standalone top-level menu
        add_menu_page(
            __('Bulk Actions', 'hello-elementor-child'),
            __('Bulk Actions', 'hello-elementor-child'),
            'manage_options',
            'eh-logo-fetcher',
            array($this, 'render_admin_page'),
            'dashicons-admin-tools',
            25
        );
    }

    /**
     * Enqueue admin assets
     */
    public function enqueue_admin_assets($hook) {
        if ($hook !== 'toplevel_page_eh-logo-fetcher') {
            return;
        }

        wp_enqueue_style(
            'eh-logo-fetcher-admin',
            get_stylesheet_directory_uri() . '/assets/css/logo-fetcher-admin.css',
            array(),
            '1.0.0'
        );

        wp_enqueue_script(
            'eh-logo-fetcher-admin',
            get_stylesheet_directory_uri() . '/assets/js/logo-fetcher-admin.js',
            array('jquery'),
            '1.0.0',
            true
        );

        wp_localize_script('eh-logo-fetcher-admin', 'ehLogoFetcher', array(
            'ajaxUrl' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('eh_logo_fetcher_nonce'),
            'strings' => array(
                'fetching' => __('Fetching...', 'hello-elementor-child'),
                'success' => __('Success', 'hello-elementor-child'),
                'error' => __('Error', 'hello-elementor-child'),
                'noUrl' => __('No URL found', 'hello-elementor-child'),
                'noLogo' => __('No logo found', 'hello-elementor-child'),
                'complete' => __('Complete', 'hello-elementor-child'),
                'confirmClear' => __('Are you sure you want to clear all fetched logos? This will remove the logo associations but not delete the image files.', 'hello-elementor-child'),
            ),
            'pluginName' => __('Bulk Actions', 'hello-elementor-child')
        ));
    }

    /**
     * Render admin page
     */
    public function render_admin_page() {
        // Only administrators can access this page
        if (!current_user_can('manage_options')) {
            wp_die(__('You do not have sufficient permissions to access this page.', 'hello-elementor-child'));
        }

        $settings = $this->get_settings();
        $total_listings = $this->get_total_listings_count();
        $listings_with_logos = $this->get_listings_with_logos_count();
        $listings_without_logos = $total_listings - $listings_with_logos;
        ?>
        <div class="wrap eh-logo-fetcher-wrap">
            <h1><?php echo esc_html(get_admin_page_title()); ?></h1>
            
            <div class="eh-logo-fetcher-intro">
                <p><?php _e('Bulk management tools for Business Directory listings. Fetch logos from websites, and bulk edit listing data including tags, ratings, and reviews.', 'hello-elementor-child'); ?></p>
            </div>

            <!-- Statistics -->
            <div class="eh-stats-cards">
                <div class="eh-stat-card">
                    <span class="eh-stat-number"><?php echo esc_html($total_listings); ?></span>
                    <span class="eh-stat-label"><?php _e('Total Listings', 'hello-elementor-child'); ?></span>
                </div>
                <div class="eh-stat-card eh-stat-card-success">
                    <span class="eh-stat-number"><?php echo esc_html($listings_with_logos); ?></span>
                    <span class="eh-stat-label"><?php _e('With Logos', 'hello-elementor-child'); ?></span>
                </div>
                <div class="eh-stat-card eh-stat-card-warning">
                    <span class="eh-stat-number"><?php echo esc_html($listings_without_logos); ?></span>
                    <span class="eh-stat-label"><?php _e('Without Logos', 'hello-elementor-child'); ?></span>
                </div>
            </div>

            <!-- Settings -->
            <div class="eh-settings-section">
                <h2><?php _e('Settings', 'hello-elementor-child'); ?></h2>
                <form id="eh-logo-fetcher-settings" method="post">
                    <?php wp_nonce_field('eh_logo_fetcher_settings', 'eh_logo_fetcher_settings_nonce'); ?>
                    <table class="form-table">
                        <tr>
                            <th scope="row"><?php _e('Logo Source', 'hello-elementor-child'); ?></th>
                            <td>
                                <select name="logo_source" id="logo_source">
                                    <option value="scrape" <?php selected($settings['logo_source'], 'scrape'); ?>><?php _e('Scrape Main Website Logo (PNG/SVG)', 'hello-elementor-child'); ?></option>
                                    <option value="google" <?php selected($settings['logo_source'], 'google'); ?>><?php _e('Google Favicon Service', 'hello-elementor-child'); ?></option>
                                    <option value="duckduckgo" <?php selected($settings['logo_source'], 'duckduckgo'); ?>><?php _e('DuckDuckGo Favicon Service', 'hello-elementor-child'); ?></option>
                                    <option value="faviconkit" <?php selected($settings['logo_source'], 'faviconkit'); ?>><?php _e('Favicon Kit', 'hello-elementor-child'); ?></option>
                                    <option value="direct" <?php selected($settings['logo_source'], 'direct'); ?>><?php _e('Direct /favicon.ico', 'hello-elementor-child'); ?></option>
                                </select>
                                <p class="description">
                                    <?php _e('Select the method to use for fetching website logos. "Scrape Main Website Logo" will visit the website and extract the main logo image (PNG, JPG, SVG). Favicon services will fetch the browser favicon.', 'hello-elementor-child'); ?>
                                </p>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row"><?php _e('Image Size', 'hello-elementor-child'); ?></th>
                            <td>
                                <select name="image_size" id="image_size">
                                    <option value="16" <?php selected($settings['image_size'], 16); ?>>16x16</option>
                                    <option value="32" <?php selected($settings['image_size'], 32); ?>>32x32</option>
                                    <option value="64" <?php selected($settings['image_size'], 64); ?>>64x64</option>
                                    <option value="128" <?php selected($settings['image_size'], 128); ?>>128x128</option>
                                    <option value="256" <?php selected($settings['image_size'], 256); ?>>256x256</option>
                                </select>
                                <p class="description">
                                    <?php _e('Preferred logo size to fetch.', 'hello-elementor-child'); ?>
                                </p>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row"><?php _e('Skip Listings with Images', 'hello-elementor-child'); ?></th>
                            <td>
                                <label>
                                    <input type="checkbox" name="skip_existing" id="skip_existing" value="1" <?php checked($settings['skip_existing'], 1); ?> />
                                    <?php _e('Do not process listings that already have a logo/image', 'hello-elementor-child'); ?>
                                </label>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row"><?php _e('Auto-fetch on Save', 'hello-elementor-child'); ?></th>
                            <td>
                                <label>
                                    <input type="checkbox" name="auto_fetch" id="auto_fetch" value="1" <?php checked($settings['auto_fetch'], 1); ?> />
                                    <?php _e('Automatically fetch logo when a listing is saved with a new URL', 'hello-elementor-child'); ?>
                                </label>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row"><?php _e('Listing Ratings', 'hello-elementor-child'); ?></th>
                            <td>
                                <label>
                                    <input type="checkbox" name="show_listing_ratings" id="show_listing_ratings" value="1" <?php checked($settings['show_listing_ratings'], 1); ?> />
                                    <?php _e('Show star ratings and review counts on all listing cards', 'hello-elementor-child'); ?>
                                </label>
                                <p class="description">
                                    <?php _e('Uncheck to hide ratings across directory listings, search results, and the featured websites carousel.', 'hello-elementor-child'); ?>
                                </p>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row"><?php _e('Listing Country', 'hello-elementor-child'); ?></th>
                            <td>
                                <label>
                                    <input type="checkbox" name="show_listing_country" id="show_listing_country" value="1" <?php checked($settings['show_listing_country'], 1); ?> />
                                    <?php _e('Show country on listing cards, filters, forms, and country listings', 'hello-elementor-child'); ?>
                                </label>
                                <p class="description">
                                    <?php _e('Uncheck to hide country everywhere on the site, including the listing submission form and bulk edit tools.', 'hello-elementor-child'); ?>
                                </p>
                            </td>
                        </tr>
                    </table>
                    <p class="submit">
                        <button type="submit" class="button button-primary"><?php _e('Save Settings', 'hello-elementor-child'); ?></button>
                    </p>
                </form>
            </div>

            
            <!-- Listings Table -->
            <div class="eh-listings-section">
                <h2><?php _e('Select Listings for Bulk Operations', 'hello-elementor-child'); ?></h2>
                
                <div class="eh-listings-filter">
                    <input type="text" id="eh-listing-search" placeholder="<?php esc_attr_e('Search listings...', 'hello-elementor-child'); ?>" />
                    
                    <select id="eh-filter-category" class="eh-filter-select">
                        <option value=""><?php _e('All Categories', 'hello-elementor-child'); ?></option>
                        <?php 
                        $categories = get_terms(array('taxonomy' => 'wpbdp_category', 'hide_empty' => false));
                        if ($categories && !is_wp_error($categories)) : 
                            foreach ($categories as $cat) : ?>
                            <option value="<?php echo esc_attr($cat->term_id); ?>"><?php echo esc_html($cat->name); ?></option>
                        <?php endforeach; endif; ?>
                    </select>
                    
                    <select id="eh-filter-featured" class="eh-filter-select">
                        <option value=""><?php _e('All Listings', 'hello-elementor-child'); ?></option>
                        <option value="1"><?php _e('Featured Only', 'hello-elementor-child'); ?></option>
                        <option value="0"><?php _e('Not Featured', 'hello-elementor-child'); ?></option>
                    </select>
                    
                    <select id="eh-filter-logo" class="eh-filter-select">
                        <option value=""><?php _e('All Logo Status', 'hello-elementor-child'); ?></option>
                        <option value="missing"><?php _e('No Logo', 'hello-elementor-child'); ?></option>
                        <option value="has"><?php _e('Has Logo', 'hello-elementor-child'); ?></option>
                    </select>
                    
                    <button type="button" id="eh-refresh-listings" class="button">
                        <?php _e('Refresh', 'hello-elementor-child'); ?>
                    </button>
                </div>

                <div id="eh-listings-table-container" class="eh-listings-table-container">
                    <table id="eh-listings-table" class="wp-list-table widefat fixed striped">
                        <thead>
                            <tr>
                                <th class="check-column">
                                    <input type="checkbox" id="eh-select-all-listings" />
                                </th>
                                <th><?php _e('Listing', 'hello-elementor-child'); ?></th>
                                <th><?php _e('Website URL', 'hello-elementor-child'); ?></th>
                                <th><?php _e('Logo Status', 'hello-elementor-child'); ?></th>
                                <th><?php _e('Actions', 'hello-elementor-child'); ?></th>
                            </tr>
                        </thead>
                        <tbody id="eh-listings-tbody">
                            <tr>
                                <td colspan="5" class="eh-loading">
                                    <?php _e('Loading...', 'hello-elementor-child'); ?>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>


            <!-- Logo Fetch Actions -->
            <div class="eh-actions-section eh-logo-fetch-section">
                <h2><?php _e('Bulk Logo Fetch', 'hello-elementor-child'); ?></h2>
                <p><?php _e('Fetch website logos in bulk. Select listings from the table below or use filters to fetch logos for specific listings.', 'hello-elementor-child'); ?></p>
                
                <div class="eh-logo-fetch-filters">
                    <label class="eh-filter-label">
                        <input type="radio" name="logo_fetch_filter" value="selected" checked />
                        <?php _e('Selected Listings Only', 'hello-elementor-child'); ?>
                    </label>
                    <label class="eh-filter-label">
                        <input type="radio" name="logo_fetch_filter" value="no_logo" />
                        <?php _e('All Listings Without Logos', 'hello-elementor-child'); ?>
                    </label>
                    <label class="eh-filter-label">
                        <input type="radio" name="logo_fetch_filter" value="all" />
                        <?php _e('All Listings (overwrite existing)', 'hello-elementor-child'); ?>
                    </label>
                </div>
                
                <div class="eh-action-buttons">
                    <button type="button" id="eh-start-bulk-logo-fetch" class="button button-primary button-hero">
                        <?php _e('Start Bulk Logo Fetch', 'hello-elementor-child'); ?>
                    </button>
                    
                    <button type="button" id="eh-fetch-all-missing-logos" class="button button-primary" style="background-color: #d63638; border-color: #d63638;">
                        <?php _e('Fetch All Missing Logos', 'hello-elementor-child'); ?>
                    </button>
                    
                    <button type="button" id="eh-fetch-selected-listings" class="button" disabled>
                        <?php _e('Fetch Selected Only', 'hello-elementor-child'); ?>
                    </button>
                    
                    <button type="button" id="eh-clear-all-logos" class="button button-secondary">
                        <?php _e('Clear All Logos', 'hello-elementor-child'); ?>
                    </button>
                </div>

                <div id="eh-progress-container" class="eh-progress-container" style="display: none;">
                    <div class="eh-progress-header">
                        <span class="eh-progress-title"><?php _e('Fetching Logos...', 'hello-elementor-child'); ?></span>
                        <span class="eh-progress-percentage" id="eh-progress-percentage">0%</span>
                    </div>
                    <div class="eh-progress-bar">
                        <div id="eh-progress-fill" class="eh-progress-fill"></div>
                    </div>
                    <div id="eh-progress-details" class="eh-progress-details"></div>
                    
                    <div class="eh-progress-stats-row">
                        <div class="eh-progress-stat-item">
                            <span class="eh-stat-label"><?php _e('Processed', 'hello-elementor-child'); ?></span>
                            <span class="eh-stat-value" id="eh-stat-processed">0 / 0</span>
                        </div>
                        <div class="eh-progress-stat-item success">
                            <span class="eh-stat-label"><?php _e('Success', 'hello-elementor-child'); ?></span>
                            <span class="eh-stat-value" id="eh-stat-success">0</span>
                        </div>
                        <div class="eh-progress-stat-item error">
                            <span class="eh-stat-label"><?php _e('Failed', 'hello-elementor-child'); ?></span>
                            <span class="eh-stat-value" id="eh-stat-failed">0</span>
                        </div>
                        <div class="eh-progress-stat-item">
                            <span class="eh-stat-label"><?php _e('Time', 'hello-elementor-child'); ?></span>
                            <span class="eh-stat-value" id="eh-stat-time">00:00</span>
                        </div>
                    </div>
                </div>

                <div id="eh-results-container" class="eh-results-container" style="display: none;">
                    <h3><?php _e('Fetch Results', 'hello-elementor-child'); ?></h3>
                    <div id="eh-results-list" class="eh-results-list"></div>
                </div>
            </div>

            <!-- Bulk Edit Section -->
            <div class="eh-bulk-edit-section">
                <h2><?php _e('Bulk Edit Listings', 'hello-elementor-child'); ?></h2>
                <p><?php _e('Select listings from the table below, then choose fields to update and apply changes to all selected listings.', 'hello-elementor-child'); ?></p>
                
                <div class="eh-bulk-edit-form">
                    <div class="eh-bulk-edit-fields">
                        <?php if (eh_show_listing_country()) : ?>
                        <!-- Country -->
                        <div class="eh-bulk-field">
                            <label class="eh-bulk-checkbox-label">
                                <input type="checkbox" class="eh-bulk-enable" data-field="country" />
                                <span><?php _e('Set Country', 'hello-elementor-child'); ?></span>
                            </label>
                            <select name="bulk_country" id="bulk_country" disabled>
                                <option value=""><?php _e('Select a country', 'hello-elementor-child'); ?></option>
                                <?php 
                                $countries = eh_fetch_all_countries();
                                foreach ($countries as $value => $label) : 
                                    if ($value !== '') : ?>
                                    <option value="<?php echo esc_attr($value); ?>"><?php echo esc_html($label); ?></option>
                                <?php endif; endforeach; ?>
                            </select>
                        </div>
                        <?php endif; ?>

                        <!-- Featured -->
                        <div class="eh-bulk-field">
                            <label class="eh-bulk-checkbox-label">
                                <input type="checkbox" class="eh-bulk-enable" data-field="featured" />
                                <span><?php _e('Set Featured', 'hello-elementor-child'); ?></span>
                            </label>
                            <select name="bulk_featured" id="bulk_featured" disabled>
                                <option value=""><?php _e('Select featured status', 'hello-elementor-child'); ?></option>
                                <option value="1"><?php _e('Featured (Sticky)', 'hello-elementor-child'); ?></option>
                                <option value="0"><?php _e('Not Featured', 'hello-elementor-child'); ?></option>
                            </select>
                        </div>
                        
                        <!-- Tags -->
                        <div class="eh-bulk-field">
                            <label class="eh-bulk-checkbox-label">
                                <input type="checkbox" class="eh-bulk-enable" data-field="tags" />
                                <span><?php _e('Set Tags', 'hello-elementor-child'); ?></span>
                            </label>
                            <input type="text" name="bulk_tags" id="bulk_tags" placeholder="<?php esc_attr_e('e.g. IELTS, Online, Course', 'hello-elementor-child'); ?>" disabled />
                            <span class="eh-field-description"><?php _e('Separate tags with commas', 'hello-elementor-child'); ?></span>
                        </div>
                        
                        <!-- Rating -->
                        <div class="eh-bulk-field">
                            <label class="eh-bulk-checkbox-label">
                                <input type="checkbox" class="eh-bulk-enable" data-field="rating" />
                                <span><?php _e('Set Rating', 'hello-elementor-child'); ?></span>
                            </label>
                            <input type="number" name="bulk_rating" id="bulk_rating" min="0" max="5" step="0.1" placeholder="0-5" disabled />
                        </div>
                        
                        <!-- Review Count -->
                        <div class="eh-bulk-field">
                            <label class="eh-bulk-checkbox-label">
                                <input type="checkbox" class="eh-bulk-enable" data-field="review_count" />
                                <span><?php _e('Set Review Count', 'hello-elementor-child'); ?></span>
                            </label>
                            <input type="number" name="bulk_review_count" id="bulk_review_count" min="0" step="1" placeholder="0" disabled />
                        </div>
                        
                    </div>

                    <div class="eh-bulk-edit-actions">
                        <button type="button" id="eh-apply-bulk-edit" class="button button-primary" disabled>
                            <?php _e('Apply to Selected Listings', 'hello-elementor-child'); ?>
                        </button>
                        <span id="eh-bulk-selection-count" class="eh-selection-count">0 listings selected</span>
                    </div>
                </div>
                
                <div id="eh-bulk-progress-container" class="eh-progress-container" style="display: none; margin-top: 20px;">
                    <div class="eh-progress-bar">
                        <div id="eh-bulk-progress-fill" class="eh-progress-fill"></div>
                    </div>
                    <div id="eh-bulk-progress-text" class="eh-progress-text">0%</div>
                    <div id="eh-bulk-progress-details" class="eh-progress-details"></div>
                </div>
                
                <div id="eh-bulk-results-container" class="eh-results-container" style="display: none; margin-top: 20px;">
                    <h3><?php _e('Bulk Edit Results', 'hello-elementor-child'); ?></h3>
                    <div id="eh-bulk-results-list" class="eh-results-list"></div>
                </div>
            </div>

            <!-- Preview Section -->
            <div class="eh-preview-section">
                <h2><?php _e('Logo Preview', 'hello-elementor-child'); ?></h2>
                <p><?php _e('Test logo fetching for a specific URL:', 'hello-elementor-child'); ?></p>
                <div class="eh-preview-form">
                    <input type="url" id="eh-preview-url" placeholder="https://example.com" />
                    <button type="button" id="eh-preview-fetch" class="button">
                        <?php _e('Preview Logo', 'hello-elementor-child'); ?>
                    </button>
                </div>
                <div id="eh-preview-result" class="eh-preview-result"></div>
            </div>
        </div>
        <?php
    }

    /**
     * Get plugin settings
     */
    public function get_settings() {
        $defaults = array(
            'logo_source' => 'scrape',
            'image_size' => 128,
            'skip_existing' => 1,
            'auto_fetch' => 0,
            'show_listing_ratings' => 1,
            'show_listing_country' => 1,
        );
        
        $settings = get_option($this->option_name, array());
        return wp_parse_args($settings, $defaults);
    }

    /**
     * Save settings
     */
    public function save_settings($data) {
        $settings = array(
            'logo_source' => sanitize_text_field($data['logo_source'] ?? 'google'),
            'image_size' => intval($data['image_size'] ?? 128),
            'skip_existing' => !empty($data['skip_existing']) ? 1 : 0,
            'auto_fetch' => !empty($data['auto_fetch']) ? 1 : 0,
            'show_listing_ratings' => !empty($data['show_listing_ratings']) ? 1 : 0,
            'show_listing_country' => !empty($data['show_listing_country']) ? 1 : 0,
        );
        
        update_option($this->option_name, $settings);
        return $settings;
    }

    /**
     * Get total listings count
     */
    private function get_total_listings_count() {
        $count = wp_count_posts('wpbdp_listing');
        return intval($count->publish);
    }

    /**
     * Get listings with logos count
     */
    private function get_listings_with_logos_count() {
        $args = array(
            'post_type' => 'wpbdp_listing',
            'posts_per_page' => -1,
            'post_status' => 'publish',
            'fields' => 'ids',
            'meta_query' => array(
                'relation' => 'OR',
                array(
                    'key' => '_wpbdp[fields][23]',
                    'compare' => 'EXISTS',
                ),
                array(
                    'key' => '_thumbnail_id',
                    'compare' => 'EXISTS',
                ),
            ),
        );
        
        $query = new WP_Query($args);
        return $query->found_posts;
    }

    /**
     * Get all listings with pagination and filters for bulk operations
     */
    public function get_all_listings($search = '', $page = 1, $per_page = 50, $filters = array()) {
        $args = array(
            'post_type' => 'wpbdp_listing',
            'posts_per_page' => $per_page,
            'paged' => $page,
            'post_status' => 'publish',
            'orderby' => 'title',
            'order' => 'ASC',
        );
        
        if (!empty($search)) {
            $args['s'] = sanitize_text_field($search);
        }
        
        // Category filter
        if (!empty($filters['category'])) {
            $args['tax_query'] = array(
                array(
                    'taxonomy' => 'wpbdp_category',
                    'field' => 'term_id',
                    'terms' => intval($filters['category']),
                ),
            );
        }
        
        $query = new WP_Query($args);
        $listings = array();
        
        foreach ($query->posts as $post) {
            $website_url = $this->get_listing_website_url($post->ID);
            $has_logo = $this->listing_has_logo($post->ID);
            $is_featured = $this->listing_is_featured($post->ID);
            
            // Apply featured filter
            if (!empty($filters['featured'])) {
                if ($filters['featured'] === '1' && !$is_featured) {
                    continue;
                }
                if ($filters['featured'] === '0' && $is_featured) {
                    continue;
                }
            }
            
            // Apply logo status filter
            if (!empty($filters['logo_status'])) {
                if ($filters['logo_status'] === 'missing' && $has_logo) {
                    continue;
                }
                if ($filters['logo_status'] === 'has' && !$has_logo) {
                    continue;
                }
            }
            
            $listings[] = array(
                'id' => $post->ID,
                'title' => $post->post_title,
                'url' => $website_url ? $website_url : '',
                'has_logo' => $has_logo,
                'is_featured' => $is_featured,
                'edit_link' => get_edit_post_link($post->ID, 'raw'),
                'view_link' => get_permalink($post->ID),
            );
        }
        
        return array(
            'listings' => $listings,
            'total' => $query->found_posts,
            'pages' => $query->max_num_pages,
            'current_page' => $page,
        );
    }

    /**
     * Check if listing is featured (sticky)
     */
    private function listing_is_featured($listing_id) {
        $listing = WPBDP_Listing::get($listing_id);
        if ($listing) {
            $status = $listing->get_sticky_status();
            return ($status === 'sticky' || $status === 'featured');
        }
        return false;
    }

    /**
     * Check if listing already has a logo
     */
    private function listing_has_logo($listing_id) {
        $thumbnail_id = get_post_meta($listing_id, '_thumbnail_id', true);
        $logo_field = get_post_meta($listing_id, '_wpbdp[fields][23]', true);
        
        if (!empty($thumbnail_id)) {
            return true;
        }
        
        if (!empty($logo_field)) {
            $logo_data = maybe_unserialize($logo_field);
            if (is_array($logo_data) && !empty($logo_data[0])) {
                return true;
            }
            if (is_numeric($logo_field) && $logo_field > 0) {
                return true;
            }
        }
        
        return false;
    }

    /**
     * Get website URL from listing
     */
    public function get_listing_website_url($listing_id) {
        $all_fields = wpbdp_get_form_fields();
        
        // First, look for field with label "Url"
        foreach ($all_fields as $field) {
            $field_label = strtolower($field->get_label());
            
            if ($field_label === 'url') {
                $val = $field->value($listing_id);
                if ($val) {
                    if (is_array($val) && !empty($val[0])) {
                        return esc_url_raw(trim($val[0]));
                    } elseif (is_string($val)) {
                        $trimmed = trim($val);
                        if (strpos($trimmed, 'http') === 0 || strpos($trimmed, 'www.') === 0) {
                            return esc_url_raw($trimmed);
                        }
                    }
                }
            }
        }
        
        // Fallback: look for any value that looks like a URL
        foreach ($all_fields as $field) {
            $val = $field->value($listing_id);
            if (!$val) {
                continue;
            }
            
            if (is_array($val) && !empty($val[0]) && is_string($val[0])) {
                $trimmed = trim($val[0]);
                if (strpos($trimmed, 'http') === 0 || strpos($trimmed, 'www.') === 0) {
                    return esc_url_raw($trimmed);
                }
            }
            
            if (is_string($val)) {
                $trimmed = trim($val);
                if (strpos($trimmed, 'http') === 0 || strpos($trimmed, 'www.') === 0) {
                    return esc_url_raw($trimmed);
                }
            }
        }
        
        return '';
    }

    /**
     * Build logo URL from service
     */
    public function get_logo_url($website_url, $source = 'google', $size = 128) {
        $domain = $this->extract_domain($website_url);
        
        if (!$domain) {
            return false;
        }
        
        switch ($source) {
            case 'scrape':
                return $this->scrape_website_logo($website_url);
                
            case 'google':
                return "https://www.google.com/s2/favicons?domain={$domain}&sz={$size}";
                
            case 'duckduckgo':
                return "https://icons.duckduckgo.com/ip3/{$domain}.ico";
                
            case 'faviconkit':
                return "https://api.faviconkit.com/{$domain}/{$size}";
                
            case 'direct':
                return "https://{$domain}/favicon.ico";
                
            default:
                return "https://www.google.com/s2/favicons?domain={$domain}&sz={$size}";
        }
    }

    /**
     * Scrape main PNG logo from website HTML
     */
    public function scrape_website_logo($website_url) {
        // Fetch the website HTML
        $response = wp_remote_get($website_url, array(
            'timeout' => 30,
            'sslverify' => false,
            'user-agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
            'headers' => array(
                'Accept' => 'text/html,application/xhtml+xml,application/xml;q=0.9,image/webp,*/*;q=0.8',
                'Accept-Language' => 'en-US,en;q=0.5',
            ),
        ));
        
        if (is_wp_error($response)) {
            return array(
                'success' => false,
                'message' => $response->get_error_message(),
            );
        }
        
        $response_code = wp_remote_retrieve_response_code($response);
        if ($response_code !== 200) {
            return array(
                'success' => false,
                'message' => sprintf(__('HTTP error: %d', 'hello-elementor-child'), $response_code),
            );
        }
        
        $html = wp_remote_retrieve_body($response);
        if (empty($html)) {
            return array(
                'success' => false,
                'message' => __('Empty HTML response.', 'hello-elementor-child'),
            );
        }
        
        // Try to find logo using various patterns
        $logo_url = $this->extract_logo_from_html($html, $website_url);
        
        if (!$logo_url) {
            return array(
                'success' => false,
                'message' => __('No logo found on website.', 'hello-elementor-child'),
            );
        }
        
        return array(
            'success' => true,
            'logo_url' => $logo_url,
        );
    }

    /**
     * Extract logo URL from HTML content
     */
    private function extract_logo_from_html($html, $base_url) {
        $logo_url = null;
        
        // Common logo patterns to search for (in order of priority)
        $patterns = array(
            // Schema.org logo
            '/<[^>]+itemprop=["\']logo["\'][^>]+src=["\']([^"\']+)["\']/i',
            '/<[^>]+itemprop=["\']image["\'][^>]+content=["\']([^"\']+)["\']/i',
            
            // Common logo class names
            '/<img[^>]+class=["\'][^"\']*(?:site-logo|brand-logo|logo|header-logo|main-logo)[^"\']*["\'][^>]+src=["\']([^"\']+)["\']/i',
            '/<img[^>]+src=["\']([^"\']+)["\'][^>]+class=["\'][^"\']*(?:site-logo|brand-logo|logo|header-logo|main-logo)[^"\']*["\']/i',
            
            // Logo in header/nav
            '/<header[^>]*>.*?<img[^>]+src=["\']([^"\']+logo[^"\']*)["\'][^>]*>.*?<\/header>/is',
            '/<nav[^>]*>.*?<img[^>]+src=["\']([^"\']+logo[^"\']*)["\'][^>]*>.*?<\/nav>/is',
            
            // Alt text containing logo
            '/<img[^>]+alt=["\'][^"\']*(?:logo|brand)[^"\']*["\'][^>]+src=["\']([^"\']+)["\']/i',
            '/<img[^>]+src=["\']([^"\']+)["\'][^>]+alt=["\'][^"\']*(?:logo|brand)[^"\']*["\']/i',
            
            // ARIA label
            '/<img[^>]+aria-label=["\'][^"\']*(?:logo|brand|home)[^"\']*["\'][^>]+src=["\']([^"\']+)["\']/i',
            
            // Link wrapping image (common pattern for homepage logo)
            '/<a[^>]+href=["\']\/?["\'][^>]*>\s*<img[^>]+src=["\']([^"\']+)["\']/i',
            
            // SVG logo (look for svg in header/nav)
            '/<header[^>]*>.*?<svg[^>]+class=["\'][^"\']*(?:logo|brand)[^"\']*["\'].*?<\/svg>.*?<\/header>/is',
        );
        
        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $html, $matches)) {
                $logo_url = $matches[1];
                break;
            }
        }
        
        // If no match found, try to find any PNG/JPG in header/nav with logo-like names
        if (!$logo_url) {
            if (preg_match('/<header[^>]*>.*?<img[^>]+src=["\']([^"\']+\.(?:png|jpg|jpeg|svg))["\'][^>]*>.*?<\/header>/is', $html, $matches)) {
                $logo_url = $matches[1];
            } elseif (preg_match('/<nav[^>]*>.*?<img[^>]+src=["\']([^"\']+\.(?:png|jpg|jpeg|svg))["\'][^>]*>.*?<\/nav>/is', $html, $matches)) {
                $logo_url = $matches[1];
            }
        }
        
        // If still no match, look for structured data (JSON-LD)
        if (!$logo_url) {
            if (preg_match('/"logo":\s*"([^"]+)"/i', $html, $matches) || 
                preg_match('/"image":\s*"([^"]+)"/i', $html, $matches)) {
                $logo_url = $matches[1];
            }
        }
        
        if (!$logo_url) {
            return null;
        }
        
        // Convert relative URL to absolute
        $logo_url = $this->make_absolute_url($logo_url, $base_url);
        
        return $logo_url;
    }

    /**
     * Convert relative URL to absolute
     */
    private function make_absolute_url($url, $base_url) {
        // Already absolute
        if (preg_match('#^https?://#i', $url)) {
            return $url;
        }
        
        // Protocol-relative URL
        if (strpos($url, '//') === 0) {
            return 'https:' . $url;
        }
        
        // Parse base URL
        $parsed_base = parse_url($base_url);
        $base_scheme = $parsed_base['scheme'] ?? 'https';
        $base_host = $parsed_base['host'] ?? '';
        $base_path = $parsed_base['path'] ?? '/';
        
        // Root-relative URL (starts with /)
        if (strpos($url, '/') === 0) {
            return $base_scheme . '://' . $base_host . $url;
        }
        
        // Path-relative URL
        $base_dir = dirname($base_path);
        if ($base_dir === '/') {
            $base_dir = '';
        }
        
        return $base_scheme . '://' . $base_host . $base_dir . '/' . $url;
    }

    /**
     * Extract domain from URL
     */
    private function extract_domain($url) {
        $url = preg_replace('#^https?://#', '', $url);
        $url = preg_replace('#^www\.#', '', $url);
        $parts = explode('/', $url);
        return $parts[0];
    }

    /**
     * Download and attach logo to listing
     */
    public function fetch_and_attach_logo($listing_id, $website_url = null, $settings = null) {
        if (!$website_url) {
            $website_url = $this->get_listing_website_url($listing_id);
        }
        
        if (!$website_url) {
            return array(
                'success' => false,
                'message' => __('No website URL found for this listing.', 'hello-elementor-child'),
            );
        }
        
        if (!$settings) {
            $settings = $this->get_settings();
        }
        
        // Check if already has logo and skip_existing is enabled
        if ($settings['skip_existing']) {
            $existing = get_post_meta($listing_id, '_wpbdp[fields][23]', true);
            $existing_thumb = get_post_meta($listing_id, '_thumbnail_id', true);
            if (!empty($existing) || !empty($existing_thumb)) {
                return array(
                    'success' => false,
                    'message' => __('Listing already has a logo.', 'hello-elementor-child'),
                );
            }
        }
        
        $logo_result = $this->get_logo_url($website_url, $settings['logo_source'], $settings['image_size']);
        
        // Handle scrape source which returns array
        if ($settings['logo_source'] === 'scrape') {
            if (is_array($logo_result)) {
                if (!$logo_result['success']) {
                    // Fallback to Google favicon service when scraping fails
                    $domain = $this->extract_domain($website_url);
                    if ($domain) {
                        $logo_url = "https://www.google.com/s2/favicons?domain={$domain}&sz={$settings['image_size']}";
                    } else {
                        return array(
                            'success' => false,
                            'message' => $logo_result['message'] . ' ' . __('Fallback failed: Could not extract domain.', 'hello-elementor-child'),
                        );
                    }
                } else {
                    $logo_url = $logo_result['logo_url'];
                }
            } else {
                $logo_url = $logo_result;
            }
        } else {
            $logo_url = $logo_result;
        }
        
        if (!$logo_url) {
            return array(
                'success' => false,
                'message' => __('Could not generate logo URL.', 'hello-elementor-child'),
            );
        }
        
        // Download the image
        $response = wp_remote_get($logo_url, array(
            'timeout' => 30,
            'sslverify' => false,
            'user-agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
        ));
        
        if (is_wp_error($response) || wp_remote_retrieve_response_code($response) !== 200) {
            // Try alternative favicon services if the first one fails
            $domain = $this->extract_domain($website_url);
            $fallback_urls = array(
                "https://icons.duckduckgo.com/ip3/{$domain}.ico",
                "https://api.faviconkit.com/{$domain}/128",
                "https://{$domain}/favicon.ico",
            );
            
            foreach ($fallback_urls as $fallback_url) {
                $response = wp_remote_get($fallback_url, array(
                    'timeout' => 15,
                    'sslverify' => false,
                    'user-agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
                ));
                
                if (!is_wp_error($response) && wp_remote_retrieve_response_code($response) === 200) {
                    $logo_url = $fallback_url;
                    break;
                }
            }
            
            if (is_wp_error($response)) {
                return array(
                    'success' => false,
                    'message' => $response->get_error_message(),
                );
            }
            
            $response_code = wp_remote_retrieve_response_code($response);
            if ($response_code !== 200) {
                return array(
                    'success' => false,
                    'message' => sprintf(__('HTTP error: %d - All logo sources failed', 'hello-elementor-child'), $response_code),
                );
            }
        }
        
        $image_data = wp_remote_retrieve_body($response);
        if (empty($image_data)) {
            return array(
                'success' => false,
                'message' => __('Empty image data received.', 'hello-elementor-child'),
            );
        }
        
        // Check if it's a valid image
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime_type = finfo_buffer($finfo, $image_data);
        finfo_close($finfo);
        
        $allowed_mimes = array('image/png', 'image/jpeg', 'image/gif', 'image/x-icon', 'image/vnd.microsoft.icon', 'image/webp');
        if (!in_array($mime_type, $allowed_mimes)) {
            return array(
                'success' => false,
                'message' => sprintf(__('Invalid image type: %s', 'hello-elementor-child'), $mime_type),
            );
        }
        
        // Determine file extension
        $ext = 'png';
        switch ($mime_type) {
            case 'image/jpeg':
                $ext = 'jpg';
                break;
            case 'image/gif':
                $ext = 'gif';
                break;
            case 'image/x-icon':
            case 'image/vnd.microsoft.icon':
                $ext = 'ico';
                break;
            case 'image/webp':
                $ext = 'webp';
                break;
        }
        
        // Generate filename
        $domain = $this->extract_domain($website_url);
        $filename = sanitize_file_name("{$domain}-logo-{$listing_id}.{$ext}");
        
        // Upload the file
        $upload = wp_upload_bits($filename, null, $image_data);
        
        if (!empty($upload['error'])) {
            return array(
                'success' => false,
                'message' => $upload['error'],
            );
        }
        
        // Create attachment
        $attachment = array(
            'post_mime_type' => $mime_type,
            'post_title' => sprintf(__('%s Logo', 'hello-elementor-child'), get_the_title($listing_id)),
            'post_content' => '',
            'post_status' => 'inherit',
        );
        
        $attach_id = wp_insert_attachment($attachment, $upload['file'], $listing_id);
        
        if (is_wp_error($attach_id)) {
            return array(
                'success' => false,
                'message' => $attach_id->get_error_message(),
            );
        }
        
        // Generate attachment metadata
        require_once(ABSPATH . 'wp-admin/includes/image.php');
        $attach_data = wp_generate_attachment_metadata($attach_id, $upload['file']);
        wp_update_attachment_metadata($attach_id, $attach_data);
        
        // Save to BD logo field (#23)
        $logo_data = array($attach_id, '');
        update_post_meta($listing_id, '_wpbdp[fields][23]', $logo_data);
        
        // Also set as thumbnail
        update_post_meta($listing_id, '_thumbnail_id', $attach_id);
        
        // Set listing thumbnail in BD
        $listing = WPBDP_Listing::get($listing_id);
        if ($listing) {
            $listing->set_thumbnail_id($attach_id);
        }
        
        return array(
            'success' => true,
            'message' => __('Logo fetched and attached successfully.', 'hello-elementor-child'),
            'attachment_id' => $attach_id,
            'logo_url' => $upload['url'],
            'domain' => $domain,
        );
    }

    /**
     * Clear fetched logos from listings
     */
    public function clear_fetched_logos() {
        global $wpdb;
        
        // Delete all logo field data
        $wpdb->query("DELETE FROM {$wpdb->postmeta} WHERE meta_key = '_wpbdp[fields][23]'");
        
        // Note: We don't delete the actual attachment files to avoid breaking other usages
        
        return array(
            'success' => true,
            'message' => __('All fetched logos have been cleared.', 'hello-elementor-child'),
        );
    }

    /**
     * Get all listing IDs without logos (for bulk fetch all missing)
     */
    private function get_all_listing_ids_without_logos() {
        // Get all published listings
        $args = array(
            'post_type' => 'wpbdp_listing',
            'posts_per_page' => -1,
            'post_status' => 'publish',
            'fields' => 'ids',
        );
        
        $query = new WP_Query($args);
        $all_listing_ids = $query->posts;
        
        // Filter out listings that already have logos or don't have URLs
        $valid_listing_ids = array();
        foreach ($all_listing_ids as $listing_id) {
            // Check if listing has a URL
            $url = $this->get_listing_website_url($listing_id);
            if (!$url) {
                continue;
            }
            
            // Check if listing already has a logo
            if ($this->listing_has_logo($listing_id)) {
                continue;
            }
            
            $valid_listing_ids[] = $listing_id;
        }
        
        return $valid_listing_ids;
    }

    /**
     * AJAX: Get all listings with pagination
     */
    public function ajax_get_listings_without_logos() {
        check_ajax_referer('eh_logo_fetcher_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_send_json_error(array('message' => __('Permission denied.', 'hello-elementor-child')));
        }
        
        $search = isset($_POST['search']) ? sanitize_text_field($_POST['search']) : '';
        $page = isset($_POST['page']) ? intval($_POST['page']) : 1;
        $per_page = 50;
        
        // Get filter parameters
        $filters = array();
        if (!empty($_POST['category'])) {
            $filters['category'] = sanitize_text_field($_POST['category']);
        }
        if (isset($_POST['featured']) && $_POST['featured'] !== '') {
            $filters['featured'] = sanitize_text_field($_POST['featured']);
        }
        if (!empty($_POST['logo_status'])) {
            $filters['logo_status'] = sanitize_text_field($_POST['logo_status']);
        }
        
        $result = $this->get_all_listings($search, $page, $per_page, $filters);
        
        wp_send_json_success(array(
            'listings' => $result['listings'],
            'total' => $result['total'],
            'pages' => $result['pages'],
            'current_page' => $result['current_page'],
            'count' => count($result['listings']),
        ));
    }

    /**
     * AJAX: Get all listing IDs without logos
     */
    public function ajax_get_all_missing_logos() {
        check_ajax_referer('eh_logo_fetcher_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_send_json_error(array('message' => __('Permission denied.', 'hello-elementor-child')));
        }
        
        $listing_ids = $this->get_all_listing_ids_without_logos();
        
        wp_send_json_success(array(
            'listing_ids' => $listing_ids,
            'count' => count($listing_ids),
        ));
    }

    /**
     * AJAX: Fetch single logo
     */
    public function ajax_fetch_single_logo() {
        check_ajax_referer('eh_logo_fetcher_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_send_json_error(array('message' => __('Permission denied.', 'hello-elementor-child')));
        }
        
        $listing_id = intval($_POST['listing_id'] ?? 0);
        if (!$listing_id) {
            wp_send_json_error(array('message' => __('Invalid listing ID.', 'hello-elementor-child')));
        }
        
        $result = $this->fetch_and_attach_logo($listing_id);
        
        if ($result['success']) {
            wp_send_json_success($result);
        } else {
            wp_send_json_error($result);
        }
    }

    /**
     * AJAX: Fetch batch logos
     */
    public function ajax_fetch_batch_logos() {
        check_ajax_referer('eh_logo_fetcher_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_send_json_error(array('message' => __('Permission denied.', 'hello-elementor-child')));
        }
        
        $listing_ids = isset($_POST['listing_ids']) ? array_map('intval', $_POST['listing_ids']) : array();
        $offset = intval($_POST['offset'] ?? 0);
        $batch_size = isset($_POST['batch_size']) ? intval($_POST['batch_size']) : $this->batch_size;
        
        $batch = array_slice($listing_ids, $offset, $batch_size);
        $results = array();
        
        $settings = $this->get_settings();
        
        foreach ($batch as $listing_id) {
            $result = $this->fetch_and_attach_logo($listing_id, null, $settings);
            $results[] = array(
                'id' => $listing_id,
                'title' => get_the_title($listing_id),
                'result' => $result,
            );
            
            // Small delay to prevent rate limiting
            usleep(300000); // 0.3 seconds for faster processing
        }
        
        $next_offset = $offset + $batch_size;
        $has_more = $next_offset < count($listing_ids);
        
        wp_send_json_success(array(
            'results' => $results,
            'offset' => $next_offset,
            'has_more' => $has_more,
            'total' => count($listing_ids),
            'processed' => min($next_offset, count($listing_ids)),
        ));
    }

    /**
     * AJAX: Clear all fetched logos
     */
    public function ajax_clear_fetched_logos() {
        check_ajax_referer('eh_logo_fetcher_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_send_json_error(array('message' => __('Permission denied.', 'hello-elementor-child')));
        }
        
        $result = $this->clear_fetched_logos();
        
        if ($result['success']) {
            wp_send_json_success($result);
        } else {
            wp_send_json_error($result);
        }
    }

    /**
     * AJAX: Preview scraped logo from website
     */
    public function ajax_preview_scrape_logo() {
        check_ajax_referer('eh_logo_fetcher_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_send_json_error(array('message' => __('Permission denied.', 'hello-elementor-child')));
        }
        
        $website_url = isset($_POST['website_url']) ? esc_url_raw($_POST['website_url']) : '';
        
        if (!$website_url) {
            wp_send_json_error(array('message' => __('Please provide a website URL.', 'hello-elementor-child')));
        }
        
        $result = $this->scrape_website_logo($website_url);
        
        if ($result['success']) {
            wp_send_json_success($result);
        } else {
            wp_send_json_error($result);
        }
    }

    /**
     * AJAX: Bulk edit listings
     */
    public function ajax_bulk_edit_listings() {
        check_ajax_referer('eh_logo_fetcher_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_send_json_error(array('message' => __('Permission denied.', 'hello-elementor-child')));
        }
        
        $listing_ids = isset($_POST['listing_ids']) ? array_map('intval', $_POST['listing_ids']) : array();
        $bulk_data = isset($_POST['bulk_data']) ? $_POST['bulk_data'] : array();
        
        if (empty($listing_ids)) {
            wp_send_json_error(array('message' => __('No listings selected.', 'hello-elementor-child')));
        }
        
        if (empty($bulk_data)) {
            wp_send_json_error(array('message' => __('No fields to update.', 'hello-elementor-child')));
        }
        
        $results = array();
        
        foreach ($listing_ids as $listing_id) {
            $result = $this->apply_bulk_edit_to_listing($listing_id, $bulk_data);
            $results[] = $result;
        }
        
        wp_send_json_success(array(
            'results' => $results,
            'total' => count($listing_ids),
        ));
    }

    /**
     * Apply bulk edit fields to a single listing
     */
    private function apply_bulk_edit_to_listing($listing_id, $bulk_data) {
        $updated_fields = array();
        $errors = array();
        
        // Update Country
        if (eh_show_listing_country() && !empty($bulk_data['country'])) {
            $country = sanitize_text_field($bulk_data['country']);
            update_post_meta($listing_id, '_eh_listing_country', $country);
            $updated_fields[] = 'Country';
        }
        
        // Update Featured (Sticky)
        if (isset($bulk_data['featured']) && $bulk_data['featured'] !== '') {
            $featured = intval($bulk_data['featured']);
            $listing = WPBDP_Listing::get($listing_id);
            if ($listing) {
                if ($featured == 1) {
                    $listing->set_sticky(true);
                } else {
                    $listing->set_sticky(false);
                }
            }
            $updated_fields[] = 'Featured';
        }
        
        // Update Tags
        if (isset($bulk_data['tags'])) {
            $tags_input = sanitize_text_field($bulk_data['tags']);
            if (empty($tags_input)) {
                wp_set_post_terms($listing_id, array(), 'wpbdp_tag', false);
            } else {
                $tags = array_map('trim', explode(',', $tags_input));
                $tags = array_filter($tags);
                $tags = array_unique($tags);
                wp_set_post_terms($listing_id, $tags, 'wpbdp_tag', false);
            }
            $updated_fields[] = 'Tags';
        }
        
        // Update Rating
        if (isset($bulk_data['rating']) && $bulk_data['rating'] !== '') {
            $rating = floatval($bulk_data['rating']);
            $rating = min(5, max(0, $rating));
            update_post_meta($listing_id, '_eh_listing_rating', $rating);
            $updated_fields[] = 'Rating';
        }
        
        // Update Review Count
        if (isset($bulk_data['review_count']) && $bulk_data['review_count'] !== '') {
            $review_count = intval($bulk_data['review_count']);
            $review_count = max(0, $review_count);
            update_post_meta($listing_id, '_eh_listing_review_count', $review_count);
            $updated_fields[] = 'Review Count';
        }
        
        if (empty($updated_fields)) {
            return array(
                'success' => false,
                'title' => get_the_title($listing_id),
                'message' => __('No fields were updated.', 'hello-elementor-child'),
            );
        }
        
        return array(
            'success' => true,
            'title' => get_the_title($listing_id),
            'message' => sprintf(__('Updated: %s', 'hello-elementor-child'), implode(', ', $updated_fields)),
            'fields' => $updated_fields,
        );
    }
}

// Initialize
EH_Logo_Fetcher::get_instance();

// Handle form submission for settings
add_action('admin_init', function() {
    if (isset($_POST['eh_logo_fetcher_settings_nonce']) && wp_verify_nonce($_POST['eh_logo_fetcher_settings_nonce'], 'eh_logo_fetcher_settings')) {
        if (!current_user_can('manage_options')) {
            wp_die(__('You do not have sufficient permissions.', 'hello-elementor-child'));
        }
        
        $fetcher = EH_Logo_Fetcher::get_instance();
        $fetcher->save_settings($_POST);
        
        add_settings_error(
            'eh_logo_fetcher',
            'eh_logo_fetcher_success',
            __('Settings saved successfully.', 'hello-elementor-child'),
            'success'
        );
    }
});

/**
 * Auto-fetch logo on listing save (if enabled)
 */
add_action('wpbdp_save_listing', function($listing_id, $is_new) {
    $fetcher = EH_Logo_Fetcher::get_instance();
    $settings = $fetcher->get_settings();
    
    if (!$settings['auto_fetch']) {
        return;
    }
    
    // Only fetch if no existing logo
    $existing = get_post_meta($listing_id, '_wpbdp[fields][23]', true);
    if (!empty($existing)) {
        return;
    }
    
    // Fetch the logo
    $fetcher->fetch_and_attach_logo($listing_id);
}, 30, 2);
