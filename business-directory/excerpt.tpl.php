<?php
/**
 * Custom Listing Excerpt Card
 * English Horizons - Pixel-perfect listing card
 */

global $post;
$listing_id = $post->ID;

// Get BD listing thumbnail (not WP featured image).
$thumb_url = '';
$listing_obj = WPBDP_Listing::get($listing_id);
if ($listing_obj) {
    $thumbnail_id = $listing_obj->get_thumbnail_id();
    if ($thumbnail_id) {
        $thumb_url = wp_get_attachment_image_url($thumbnail_id, 'thumbnail');
    }
}

// Fallback: Check field #23 for logo (stored as serialized array [attachment_id, caption])
if (empty($thumb_url)) {
    $logo_field = get_post_meta($listing_id, '_wpbdp[fields][23]', true);
    if ($logo_field) {
        $logo_data = maybe_unserialize($logo_field);
        if (is_array($logo_data) && !empty($logo_data[0])) {
            $thumb_url = wp_get_attachment_image_url($logo_data[0], 'thumbnail');
        } elseif (is_numeric($logo_field)) {
            // Handle case where it's just the attachment ID
            $thumb_url = wp_get_attachment_image_url($logo_field, 'thumbnail');
        }
    }
}

// Get tags.
$tags = get_the_terms($listing_id, 'wpbdp_tag');
$tag_names = array();
if ($tags && !is_wp_error($tags)) {
    foreach ($tags as $tag) {
        $tag_names[] = $tag->name;
    }
}

// Get custom meta.
$country = get_post_meta($listing_id, '_eh_listing_country', true);
$type    = get_post_meta($listing_id, '_eh_listing_type', true);

// Try to find a URL from BD form field values.
$website_url = '';
$all_fields  = wpbdp_get_form_fields();

// First, look for field with label "Url"
foreach ($all_fields as $field) {
    $field_label = strtolower($field->get_label());
    
    // Check if this is the URL field (by label)
    if ($field_label === 'url') {
        $val = $field->value($listing_id);
        if ($val) {
            // BD URL field returns array [url, title]
            if (is_array($val) && !empty($val[0])) {
                $website_url = esc_url(trim($val[0]));
                break;
            } elseif (is_string($val)) {
                $trimmed = trim($val);
                if (strpos($trimmed, 'http') === 0 || strpos($trimmed, 'www.') === 0) {
                    $website_url = esc_url($trimmed);
                    break;
                }
            }
        }
    }
}

// Fallback: look for any value that looks like a URL.
if (empty($website_url)) {
    foreach ($all_fields as $field) {
        $val = $field->value($listing_id);
        if (!$val) {
            continue;
        }

        // Handle array values (like BD URL field)
        if (is_array($val) && !empty($val[0]) && is_string($val[0])) {
            $trimmed = trim($val[0]);
            if (strpos($trimmed, 'http') === 0 || strpos($trimmed, 'www.') === 0) {
                $website_url = esc_url($trimmed);
                break;
            }
        }

        if (is_string($val)) {
            $trimmed = trim($val);
            if (strpos($trimmed, 'http') === 0 || strpos($trimmed, 'www.') === 0) {
                $website_url = esc_url($trimmed);
                break;
            }
        }
    }
}

// Description fallback: use BD excerpt helper if available, else WordPress excerpt.
$description = '';
if (function_exists('wpbdp_get_listing_excerpt')) {
    $description = wpbdp_get_listing_excerpt($listing_id);
}
if (empty($description)) {
    $description = get_the_excerpt($listing_id);
}

// Limit description length.
if ($description) {
    $description = wp_trim_words($description, 22);
}

// Verified badge - show if listing is published and has a plan.
$is_verified = get_post_status($listing_id) === 'publish';

// Listing URL.
$listing_url = get_permalink($listing_id);

// Get categories for institution type label.
$categories = get_the_terms($listing_id, 'wpbdp_category');
$cat_label = '';
if ($categories && !is_wp_error($categories) && !empty($categories)) {
    $cat_label = $categories[0]->name;
}

// Rating from admin meta fields.
$rating       = floatval(get_post_meta($listing_id, '_eh_listing_rating', true));
$review_count = intval(get_post_meta($listing_id, '_eh_listing_review_count', true));
// Ensure rating is 0-5 range.
$rating = min(5, max(0, $rating));

// Current user can edit?
$can_edit = false;
if (is_user_logged_in()) {
    $post_obj = get_post($listing_id);
    if ($post_obj) {
        $is_author = (int) $post_obj->post_author === get_current_user_id();
        $is_admin  = current_user_can('manage_options');

        if ($is_author || $is_admin) {
            $can_edit = true;
        }
    }
}

// Edit URL.
$edit_url = wpbdp_url('edit_listing', $listing_id);

$css_id = 'wpbdp-listing-' . $listing_id;
?>
<article id="<?php echo esc_attr($css_id); ?>" class="eh-listing-card wpbdp-listing wpbdp-listing-excerpt">
    <div class="eh-card-inner">

        <!-- Left: Logo -->
        <div class="eh-card-logo">
            <?php if ($thumb_url) : ?>
                <img src="<?php echo esc_url($thumb_url); ?>" alt="<?php echo esc_attr(get_the_title($listing_id)); ?>" loading="lazy" />
            <?php else : ?>
                <div class="eh-card-logo-placeholder">
                    <span><?php echo esc_html(substr(get_the_title($listing_id), 0, 1)); ?></span>
                </div>
            <?php endif; ?>
        </div>

        <!-- Center: Content -->
        <div class="eh-card-content">
            <?php if ($is_verified) : ?>
                <span class="eh-badge-verified"><?php esc_html_e('Verified', 'hello-elementor-child'); ?></span>
            <?php endif; ?>

            <h3 class="eh-card-title">
            <?php if ($website_url) : ?>
                <a href="<?php echo esc_url($website_url); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html(get_the_title($listing_id)); ?></a>
            <?php else : ?>
                <a href="<?php echo esc_url($listing_url); ?>"><?php echo esc_html(get_the_title($listing_id)); ?></a>
            <?php endif; ?>
        </h3>

            <?php if ($website_url) : ?>
                <a href="<?php echo esc_url($website_url); ?>" class="eh-card-url" target="_blank" rel="noopener noreferrer">
                    <?php echo esc_url($website_url); ?>
                    <svg class="eh-external-icon" xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path><polyline points="15 3 21 3 21 9"></polyline><line x1="10" y1="14" x2="21" y2="3"></line></svg>
                </a>
            <?php endif; ?>

            <?php if ($description) : ?>
                <p class="eh-card-description"><?php echo esc_html($description); ?></p>
            <?php endif; ?>

            <?php if (!empty($tag_names)) : ?>
                <div class="eh-card-tags">
                    <?php foreach (array_slice($tag_names, 0, 4) as $tag_name) :
                        $tag_slug = sanitize_title($tag_name);
                        // Determine tag color class based on tag name
                        $tag_class = 'eh-tag';
                        $tag_lower = strtolower($tag_name);
                        $tag_slug_clean = sanitize_title($tag_name);
                        if (strpos($tag_lower, 'ielts') !== false) {
                            $tag_class .= ' eh-tag-ielts';
                        } elseif (strpos($tag_lower, 'exam preparation') !== false || strpos($tag_lower, 'exam-prep') !== false || $tag_slug_clean === 'exam-preparation') {
                            $tag_class .= ' eh-tag-exam-preparation';
                        } elseif (strpos($tag_lower, 'exam') !== false) {
                            $tag_class .= ' eh-tag-exam';
                        } elseif (strpos($tag_lower, 'practice') !== false) {
                            $tag_class .= ' eh-tag-practice';
                        } elseif (strpos($tag_lower, 'course') !== false) {
                            $tag_class .= ' eh-tag-courses';
                        } elseif (strpos($tag_lower, 'official') !== false) {
                            $tag_class .= ' eh-tag-official';
                        } elseif (strpos($tag_lower, 'information') !== false) {
                            $tag_class .= ' eh-tag-information';
                        } elseif (strpos($tag_lower, 'toefl') !== false) {
                            $tag_class .= ' eh-tag-toefl';
                        } elseif (strpos($tag_lower, 'gre') !== false) {
                            $tag_class .= ' eh-tag-gre';
                        }
                    ?>
                        <span class="<?php echo esc_attr($tag_class); ?>" data-tag="<?php echo esc_attr($tag_slug); ?>"><?php echo esc_html($tag_name); ?></span>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Right: Meta & Actions -->
        <div class="eh-card-meta">
            <?php if (eh_show_listing_ratings() && $rating > 0) : ?>
                <div class="eh-card-rating">
                    <div class="eh-stars">
                        <?php
                        $full_stars = floor($rating);
                        $half_star = ($rating - $full_stars) >= 0.5;
                        $empty_stars = 5 - $full_stars - ($half_star ? 1 : 0);

                        // Full stars
                        for ($i = 1; $i <= $full_stars; $i++) :
                            ?>
                            <svg class="eh-star filled" xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                            <?php
                        endfor;

                        // Half star
                        if ($half_star) :
                            ?>
                            <svg class="eh-star half" xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="currentColor"><defs><linearGradient id="half<?php echo $listing_id; ?>"><stop offset="50%" stop-color="currentColor"/><stop offset="50%" stop-color="#e5e7eb"/></linearGradient></defs><path fill="url(#half<?php echo $listing_id; ?>)" d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                            <?php
                        endif;

                        // Empty stars
                        for ($i = 1; $i <= $empty_stars; $i++) :
                            ?>
                            <svg class="eh-star" xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                            <?php
                        endfor;
                        ?>
                    </div>
                    <span class="eh-rating-value"><?php echo esc_html($rating); ?></span>
                    <span class="eh-review-count">(<?php echo esc_html($review_count); ?>)</span>
                </div>
            <?php endif; ?>

            <?php if (eh_show_listing_country() && $country) : ?>
                <div class="eh-card-location">
                    <svg class="eh-meta-icon" xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                    <span><?php echo esc_html($country); ?></span>
                </div>
            <?php endif; ?>

            <?php if ($cat_label) : ?>
                <div class="eh-card-institution">
                    <svg class="eh-meta-icon" xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="4" width="16" height="16" rx="2" ry="2"></rect><rect x="9" y="9" width="6" height="6"></rect><line x1="9" y1="1" x2="9" y2="4"></line><line x1="15" y1="1" x2="15" y2="4"></line><line x1="9" y1="20" x2="9" y2="23"></line><line x1="15" y1="20" x2="15" y2="23"></line></svg>
                    <span><?php echo esc_html($cat_label); ?></span>
                </div>
            <?php endif; ?>

            <div class="eh-card-actions">
                <?php if ($can_edit) : ?>
                    <a href="<?php echo esc_url($edit_url); ?>" class="eh-btn eh-btn-edit">
                        <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
                        <?php esc_html_e('Edit', 'hello-elementor-child'); ?>
                    </a>
                <?php endif; ?>

                <?php if ($website_url) : ?>
                    <a href="<?php echo esc_url($website_url); ?>" class="eh-btn eh-btn-view" target="_blank" rel="noopener noreferrer">
                        <?php esc_html_e('View Website', 'hello-elementor-child'); ?>
                        <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path><polyline points="15 3 21 3 21 9"></polyline><line x1="10" y1="14" x2="21" y2="3"></line></svg>
                    </a>
                <?php else : ?>
                    <a href="<?php echo esc_url($listing_url); ?>" class="eh-btn eh-btn-view">
                        <?php esc_html_e('View Details', 'hello-elementor-child'); ?>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</article>
