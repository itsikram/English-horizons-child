<?php
/**
 * Latest Articles Widget for Elementor
 * 
 * @package Hello_Elementor_Child
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Class Elementor_Latest_Articles_Widget
 */
class Elementor_Latest_Articles_Widget extends \Elementor\Widget_Base {

    /**
     * Get widget name
     */
    public function get_name() {
        return 'eh_latest_articles';
    }

    /**
     * Get widget title
     */
    public function get_title() {
        return __('Latest Articles & Guides', 'hello-elementor-child');
    }

    /**
     * Get widget icon
     */
    public function get_icon() {
        return 'eicon-posts-grid';
    }

    /**
     * Get widget categories
     */
    public function get_categories() {
        return ['general'];
    }

    /**
     * Get widget keywords
     */
    public function get_keywords() {
        return ['articles', 'posts', 'blog', 'latest', 'grid', 'news'];
    }

    /**
     * Register widget controls
     */
    protected function register_controls() {
        
        // Content Section
        $this->start_controls_section(
            'content_section',
            [
                'label' => __('Content', 'hello-elementor-child'),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'section_title',
            [
                'label' => __('Section Title', 'hello-elementor-child'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __('Latest Articles & Guides', 'hello-elementor-child'),
                'placeholder' => __('Enter section title', 'hello-elementor-child'),
            ]
        );

        $this->add_control(
            'posts_per_page',
            [
                'label' => __('Number of Posts', 'hello-elementor-child'),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'min' => 1,
                'max' => 12,
                'step' => 1,
                'default' => 3,
            ]
        );

        $this->add_responsive_control(
            'columns',
            [
                'label' => __('Columns', 'hello-elementor-child'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => '3',
                'tablet_default' => '2',
                'mobile_default' => '1',
                'options' => [
                    '1' => __('1 Column', 'hello-elementor-child'),
                    '2' => __('2 Columns', 'hello-elementor-child'),
                    '3' => __('3 Columns', 'hello-elementor-child'),
                    '4' => __('4 Columns', 'hello-elementor-child'),
                ],
                'selectors' => [
                    '{{WRAPPER}} .eh-articles-grid' => 'grid-template-columns: repeat({{VALUE}}, 1fr);',
                ],
            ]
        );

        $this->add_control(
            'category',
            [
                'label' => __('Filter by Category', 'hello-elementor-child'),
                'type' => \Elementor\Controls_Manager::SELECT2,
                'options' => $this->get_post_categories(),
                'multiple' => true,
                'label_block' => true,
            ]
        );

        $this->add_control(
            'show_date',
            [
                'label' => __('Show Date', 'hello-elementor-child'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => __('Show', 'hello-elementor-child'),
                'label_off' => __('Hide', 'hello-elementor-child'),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        $this->add_control(
            'show_read_time',
            [
                'label' => __('Show Read Time', 'hello-elementor-child'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => __('Show', 'hello-elementor-child'),
                'label_off' => __('Hide', 'hello-elementor-child'),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        $this->add_control(
            'show_excerpt',
            [
                'label' => __('Show Excerpt', 'hello-elementor-child'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => __('Show', 'hello-elementor-child'),
                'label_off' => __('Hide', 'hello-elementor-child'),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        $this->add_control(
            'excerpt_length',
            [
                'label' => __('Excerpt Length (words)', 'hello-elementor-child'),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'min' => 10,
                'max' => 100,
                'step' => 1,
                'default' => 100,
                'condition' => [
                    'show_excerpt' => 'yes',
                ],
            ]
        );

        $this->end_controls_section();

        // Style Section - Card
        $this->start_controls_section(
            'card_style_section',
            [
                'label' => __('Card Style', 'hello-elementor-child'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'card_background',
            [
                'label' => __('Card Background', 'hello-elementor-child'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#ffffff',
                'selectors' => [
                    '{{WRAPPER}} .eh-article-card' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            [
                'name' => 'card_border',
                'selector' => '{{WRAPPER}} .eh-article-card',
                'default' => [
                    'width' => '1px',
                    'color' => '#e5e7eb',
                ],
            ]
        );

        $this->add_responsive_control(
            'card_border_radius',
            [
                'label' => __('Border Radius', 'hello-elementor-child'),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'default' => [
                    'top' => 12,
                    'right' => 12,
                    'bottom' => 12,
                    'left' => 12,
                    'unit' => 'px',
                ],
                'selectors' => [
                    '{{WRAPPER}} .eh-article-card' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'card_shadow',
                'selector' => '{{WRAPPER}} .eh-article-card',
                'default' => [
                    'horizontal' => 0,
                    'vertical' => 2,
                    'blur' => 8,
                    'spread' => 0,
                    'color' => 'rgba(0,0,0,0.08)',
                ],
            ]
        );

        $this->add_responsive_control(
            'card_padding',
            [
                'label' => __('Card Padding', 'hello-elementor-child'),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px'],
                'default' => [
                    'top' => 0,
                    'right' => 0,
                    'bottom' => 20,
                    'left' => 0,
                    'unit' => 'px',
                ],
                'selectors' => [
                    '{{WRAPPER}} .eh-article-card' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style Section - Image
        $this->start_controls_section(
            'image_style_section',
            [
                'label' => __('Image Style', 'hello-elementor-child'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'image_height',
            [
                'label' => __('Image Height', 'hello-elementor-child'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 100,
                        'max' => 400,
                        'step' => 1,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 180,
                ],
                'tablet_default' => [
                    'size' => 160,
                ],
                'mobile_default' => [
                    'size' => 140,
                ],
                'selectors' => [
                    '{{WRAPPER}} .eh-article-image-wrap' => 'height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'image_border_radius',
            [
                'label' => __('Image Border Radius', 'hello-elementor-child'),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'default' => [
                    'top' => 12,
                    'right' => 12,
                    'bottom' => 0,
                    'left' => 0,
                    'unit' => 'px',
                ],
                'selectors' => [
                    '{{WRAPPER}} .eh-article-image-wrap' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    '{{WRAPPER}} .eh-article-image-wrap img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'image_object_fit',
            [
                'label' => __('Image Object Fit', 'hello-elementor-child'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'cover',
                'options' => [
                    'cover' => __('Cover', 'hello-elementor-child'),
                    'contain' => __('Contain', 'hello-elementor-child'),
                    'fill' => __('Fill', 'hello-elementor-child'),
                ],
                'selectors' => [
                    '{{WRAPPER}} .eh-article-image-wrap img' => 'object-fit: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style Section - Category Badge
        $this->start_controls_section(
            'badge_style_section',
            [
                'label' => __('Category Badge', 'hello-elementor-child'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'badge_background',
            [
                'label' => __('Badge Background', 'hello-elementor-child'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#2563eb',
                'selectors' => [
                    '{{WRAPPER}} .eh-article-badge' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'badge_color',
            [
                'label' => __('Badge Text Color', 'hello-elementor-child'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#ffffff',
                'selectors' => [
                    '{{WRAPPER}} .eh-article-badge' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'badge_padding',
            [
                'label' => __('Badge Padding', 'hello-elementor-child'),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px'],
                'default' => [
                    'top' => 4,
                    'right' => 10,
                    'bottom' => 4,
                    'left' => 10,
                    'unit' => 'px',
                ],
                'tablet_default' => [
                    'top' => 3,
                    'right' => 8,
                    'bottom' => 3,
                    'left' => 8,
                ],
                'mobile_default' => [
                    'top' => 2,
                    'right' => 6,
                    'bottom' => 2,
                    'left' => 6,
                ],
                'selectors' => [
                    '{{WRAPPER}} .eh-article-badge' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'badge_border_radius',
            [
                'label' => __('Badge Border Radius', 'hello-elementor-child'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 20,
                        'step' => 1,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 4,
                ],
                'selectors' => [
                    '{{WRAPPER}} .eh-article-badge' => 'border-radius: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'badge_typography',
                'label' => __('Badge Typography', 'hello-elementor-child'),
                'selector' => '{{WRAPPER}} .eh-article-badge',
                'default' => [
                    'font_size' => [
                        'unit' => 'px',
                        'size' => 10,
                    ],
                    'font_weight' => '600',
                ],
            ]
        );

        $this->end_controls_section();

        // Style Section - Title
        $this->start_controls_section(
            'title_style_section',
            [
                'label' => __('Title', 'hello-elementor-child'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'title_color',
            [
                'label' => __('Title Color', 'hello-elementor-child'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#111827',
                'selectors' => [
                    '{{WRAPPER}} .eh-article-title' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .eh-article-title a' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'title_hover_color',
            [
                'label' => __('Title Hover Color', 'hello-elementor-child'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#2563eb',
                'selectors' => [
                    '{{WRAPPER}} .eh-article-title a:hover' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'title_typography',
                'label' => __('Title Typography', 'hello-elementor-child'),
                'selector' => '{{WRAPPER}} .eh-article-title',
                'default' => [
                    'font_size' => [
                        'unit' => 'px',
                        'size' => 18,
                    ],
                    'font_weight' => '600',
                ],
            ]
        );

        $this->add_control(
            'title_margin',
            [
                'label' => __('Title Margin', 'hello-elementor-child'),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px'],
                'default' => [
                    'top' => 12,
                    'right' => 20,
                    'bottom' => 8,
                    'left' => 20,
                    'unit' => 'px',
                ],
                'selectors' => [
                    '{{WRAPPER}} .eh-article-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style Section - Excerpt
        $this->start_controls_section(
            'excerpt_style_section',
            [
                'label' => __('Excerpt', 'hello-elementor-child'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
                'condition' => [
                    'show_excerpt' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'excerpt_color',
            [
                'label' => __('Excerpt Color', 'hello-elementor-child'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#6b7280',
                'selectors' => [
                    '{{WRAPPER}} .eh-article-excerpt' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'excerpt_typography',
                'label' => __('Excerpt Typography', 'hello-elementor-child'),
                'selector' => '{{WRAPPER}} .eh-article-excerpt',
                'default' => [
                    'font_size' => [
                        'unit' => 'px',
                        'size' => 14,
                    ],
                ],
            ]
        );

        $this->add_control(
            'excerpt_margin',
            [
                'label' => __('Excerpt Margin', 'hello-elementor-child'),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px'],
                'default' => [
                    'top' => 0,
                    'right' => 20,
                    'bottom' => 12,
                    'left' => 20,
                    'unit' => 'px',
                ],
                'selectors' => [
                    '{{WRAPPER}} .eh-article-excerpt' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style Section - Meta
        $this->start_controls_section(
            'meta_style_section',
            [
                'label' => __('Meta (Date & Read Time)', 'hello-elementor-child'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'meta_color',
            [
                'label' => __('Meta Color', 'hello-elementor-child'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#9ca3af',
                'selectors' => [
                    '{{WRAPPER}} .eh-article-meta' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .eh-article-meta svg' => 'stroke: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'meta_typography',
                'label' => __('Meta Typography', 'hello-elementor-child'),
                'selector' => '{{WRAPPER}} .eh-article-meta',
                'default' => [
                    'font_size' => [
                        'unit' => 'px',
                        'size' => 12,
                    ],
                ],
            ]
        );

        $this->add_control(
            'meta_margin',
            [
                'label' => __('Meta Margin', 'hello-elementor-child'),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px'],
                'default' => [
                    'top' => 0,
                    'right' => 20,
                    'bottom' => 0,
                    'left' => 20,
                    'unit' => 'px',
                ],
                'selectors' => [
                    '{{WRAPPER}} .eh-article-meta' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style Section - Grid Gap
        $this->start_controls_section(
            'grid_style_section',
            [
                'label' => __('Grid Spacing', 'hello-elementor-child'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'grid_gap',
            [
                'label' => __('Grid Gap', 'hello-elementor-child'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 60,
                        'step' => 1,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 24,
                ],
                'tablet_default' => [
                    'size' => 20,
                ],
                'mobile_default' => [
                    'size' => 16,
                ],
                'selectors' => [
                    '{{WRAPPER}} .eh-articles-grid' => 'gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

    /**
     * Get post categories for select control
     */
    private function get_post_categories() {
        $categories = get_categories([
            'orderby' => 'name',
            'order' => 'ASC',
            'hide_empty' => false,
        ]);

        $options = [];
        foreach ($categories as $category) {
            $options[$category->term_id] = $category->name;
        }

        return $options;
    }

    /**
     * Calculate read time
     */
    private function calculate_read_time($content) {
        $word_count = str_word_count(strip_tags($content));
        $read_time = ceil($word_count / 200); // Average 200 words per minute
        return max(1, $read_time); // Minimum 1 minute
    }

    /**
     * Render widget
     */
    protected function render() {
        $settings = $this->get_settings_for_display();
        
        // Query posts
        $args = [
            'post_type' => 'post',
            'posts_per_page' => $settings['posts_per_page'],
            'orderby' => 'date',
            'order' => 'DESC',
        ];

        if (!empty($settings['category'])) {
            $args['cat'] = implode(',', $settings['category']);
        }

        $posts = get_posts($args);

        if (empty($posts)) {
            echo '<p>' . esc_html__('No articles found.', 'hello-elementor-child') . '</p>';
            return;
        }

        $widget_id = $this->get_id();
        $columns = !empty($settings['columns']) ? $settings['columns'] : '3';
        $show_date = $settings['show_date'] === 'yes';
        $show_read_time = $settings['show_read_time'] === 'yes';
        $show_excerpt = $settings['show_excerpt'] === 'yes';
        $excerpt_length = !empty($settings['excerpt_length']) ? $settings['excerpt_length'] : 20;
        ?>
        <div class="eh-latest-articles" id="eh-articles-<?php echo esc_attr($widget_id); ?>">
            <?php if (!empty($settings['section_title'])) : ?>
            <h2 class="eh-articles-section-title"><?php echo esc_html($settings['section_title']); ?></h2>
            <?php endif; ?>
            
            <div class="eh-articles-grid eh-columns-<?php echo esc_attr($columns); ?>">
                <?php foreach ($posts as $post) : 
                    setup_postdata($post);
                    $post_id = $post->ID;
                    $post_title = get_the_title($post_id);
                    $post_url = get_permalink($post_id);
                    $post_date = get_the_date('M j, Y', $post_id);
                    $post_content = get_post_field('post_content', $post_id);
                    $read_time = $this->calculate_read_time($post_content);
                    
                    // Get featured image
                    $thumbnail_url = get_the_post_thumbnail_url($post_id, 'medium');
                    if (!$thumbnail_url) {
                        $thumbnail_url = '';
                    }
                    
                    // Get primary category
                    $categories = get_the_category($post_id);
                    $primary_category = '';
                    if (!empty($categories)) {
                        $primary_category = $categories[0]->name;
                    }
                    
                    // Get excerpt
                    $excerpt = '';
                    if ($show_excerpt) {
                        if (has_excerpt($post_id)) {
                            $excerpt = wp_trim_words(get_the_excerpt($post_id), $excerpt_length);
                        } else {
                            $excerpt = wp_trim_words($post_content, $excerpt_length);
                        }
                    }
                ?>
                <article class="eh-article-card">
                    <?php if ($thumbnail_url) : ?>
                    <div class="eh-article-image-wrap">
                        <a href="<?php echo esc_url($post_url); ?>">
                            <img src="<?php echo esc_url($thumbnail_url); ?>" alt="<?php echo esc_attr($post_title); ?>" loading="lazy" />
                        </a>
                    </div>
                    <?php endif; ?>
                    
                    <div class="eh-article-content">
                        <?php if ($primary_category) : ?>
                        <span class="eh-article-badge"><?php echo esc_html($primary_category); ?></span>
                        <?php endif; ?>
                        
                        <h3 class="eh-article-title">
                            <a href="<?php echo esc_url($post_url); ?>"><?php echo esc_html($post_title); ?></a>
                        </h3>
                        
                        <?php if ($show_excerpt && $excerpt) : ?>
                        <p class="eh-article-excerpt"><?php echo esc_html($excerpt); ?></p>
                        <?php endif; ?>
                        
                        <?php if ($show_date || $show_read_time) : ?>
                        <div class="eh-article-meta">
                            <?php if ($show_date) : ?>
                            <span class="eh-article-date">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                                <?php echo esc_html($post_date); ?>
                            </span>
                            <?php endif; ?>
                            
                            <?php if ($show_read_time) : ?>
                            <span class="eh-article-read-time">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                                <?php printf(esc_html__('%d min read', 'hello-elementor-child'), $read_time); ?>
                            </span>
                            <?php endif; ?>
                        </div>
                        <?php endif; ?>
                    </div>
                </article>
                <?php endforeach; wp_reset_postdata(); ?>
            </div>
        </div>
        <?php
    }
}
