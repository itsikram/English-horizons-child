<?php
/**
 * Featured Websites Carousel Widget for Elementor
 * 
 * @package Hello_Elementor_Child
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Class Elementor_Featured_Websites_Carousel_Widget
 */
class Elementor_Featured_Websites_Carousel_Widget extends \Elementor\Widget_Base {

    /**
     * Get widget name
     */
    public function get_name() {
        return 'eh_featured_websites_carousel';
    }

    /**
     * Get widget title
     */
    public function get_title() {
        return __('Featured Websites Carousel', 'hello-elementor-child');
    }

    /**
     * Get widget icon
     */
    public function get_icon() {
        return 'eicon-slider-push';
    }

    /**
     * Get widget categories
     */
    public function get_categories() {
        return ['general'];
    }

    /**
     * Get script dependencies
     */
    public function get_script_depends() {
        return ['swiper'];
    }

    /**
     * Get style dependencies
     */
    public function get_style_depends() {
        return ['swiper'];
    }

    /**
     * Get widget keywords
     */
    public function get_keywords() {
        return ['carousel', 'slider', 'featured', 'listings', 'websites', 'directory'];
    }

    /**
     * Register widget controls
     */
    protected function register_controls() {
        
        // Content Section
        $this->start_controls_section(
            'section_header',
            [
                'label' => __('Header', 'hello-elementor-child'),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'show_header',
            [
                'label' => __('Show Header', 'hello-elementor-child'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => __('Yes', 'hello-elementor-child'),
                'label_off' => __('No', 'hello-elementor-child'),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        $this->add_control(
            'title',
            [
                'label' => __('Title', 'hello-elementor-child'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __('Featured Websites', 'hello-elementor-child'),
                'placeholder' => __('Enter title', 'hello-elementor-child'),
                'condition' => [
                    'show_header' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'subtitle',
            [
                'label' => __('Subtitle', 'hello-elementor-child'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __('Handpicked Top Resources', 'hello-elementor-child'),
                'placeholder' => __('Enter subtitle', 'hello-elementor-child'),
                'condition' => [
                    'show_header' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'show_view_all',
            [
                'label' => __('Show View All Link', 'hello-elementor-child'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => __('Yes', 'hello-elementor-child'),
                'label_off' => __('No', 'hello-elementor-child'),
                'return_value' => 'yes',
                'default' => 'yes',
                'condition' => [
                    'show_header' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'view_all_text',
            [
                'label' => __('View All Text', 'hello-elementor-child'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __('View All', 'hello-elementor-child'),
                'condition' => [
                    'show_header' => 'yes',
                    'show_view_all' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'view_all_url',
            [
                'label' => __('View All URL', 'hello-elementor-child'),
                'type' => \Elementor\Controls_Manager::URL,
                'placeholder' => __('https://example.com', 'hello-elementor-child'),
                'default' => [
                    'url' => '#',
                ],
                'condition' => [
                    'show_header' => 'yes',
                    'show_view_all' => 'yes',
                ],
            ]
        );

        $this->end_controls_section();

        // Listings Section
        $this->start_controls_section(
            'section_listings',
            [
                'label' => __('Listings', 'hello-elementor-child'),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'source',
            [
                'label' => __('Source', 'hello-elementor-child'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'featured',
                'options' => [
                    'featured' => __('Featured Listings', 'hello-elementor-child'),
                    'custom' => __('Custom Selection', 'hello-elementor-child'),
                    'recent' => __('Recent Listings', 'hello-elementor-child'),
                ],
            ]
        );

        $this->add_control(
            'listings',
            [
                'label' => __('Select Listings', 'hello-elementor-child'),
                'type' => \Elementor\Controls_Manager::SELECT2,
                'multiple' => true,
                'options' => $this->get_listings_options(),
                'condition' => [
                    'source' => 'custom',
                ],
            ]
        );

        $this->add_control(
            'number_of_listings',
            [
                'label' => __('Number of Listings', 'hello-elementor-child'),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'min' => 1,
                'max' => 20,
                'step' => 1,
                'default' => 8,
                'condition' => [
                    'source!' => 'custom',
                ],
            ]
        );

        $this->add_responsive_control(
            'slides_per_view',
            [
                'label' => __('Slides Per View', 'hello-elementor-child'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => '4',
                'tablet_default' => '2',
                'mobile_default' => '1',
                'options' => [
                    '1' => '1',
                    '2' => '2',
                    '3' => '3',
                    '4' => '4',
                    '5' => '5',
                ],
                'frontend_available' => true,
            ]
        );

        $this->add_control(
            'show_navigation',
            [
                'label' => __('Show Navigation Arrows', 'hello-elementor-child'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => __('Yes', 'hello-elementor-child'),
                'label_off' => __('No', 'hello-elementor-child'),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        $this->add_control(
            'show_pagination',
            [
                'label' => __('Show Pagination', 'hello-elementor-child'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => __('Yes', 'hello-elementor-child'),
                'label_off' => __('No', 'hello-elementor-child'),
                'return_value' => 'yes',
                'default' => 'no',
            ]
        );

        $this->add_control(
            'autoplay',
            [
                'label' => __('Autoplay', 'hello-elementor-child'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => __('Yes', 'hello-elementor-child'),
                'label_off' => __('No', 'hello-elementor-child'),
                'return_value' => 'yes',
                'default' => 'no',
            ]
        );

        $this->add_control(
            'arrow_position',
            [
                'label' => __('Arrow Position', 'hello-elementor-child'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'sides',
                'options' => [
                    'sides' => __('Left & Right Sides', 'hello-elementor-child'),
                    'top' => __('Top Right (Header)', 'hello-elementor-child'),
                    'top_absolute' => __('Top Absolute (Overlay)', 'hello-elementor-child'),
                    'bottom' => __('Bottom Center', 'hello-elementor-child'),
                ],
                'condition' => [
                    'show_navigation' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'arrow_icon_left',
            [
                'label' => __('Left Arrow Icon', 'hello-elementor-child'),
                'type' => \Elementor\Controls_Manager::ICONS,
                'default' => [
                    'value' => 'eicon-chevron-left',
                    'library' => 'eicons',
                ],
                'condition' => [
                    'show_navigation' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'arrow_icon_right',
            [
                'label' => __('Right Arrow Icon', 'hello-elementor-child'),
                'type' => \Elementor\Controls_Manager::ICONS,
                'default' => [
                    'value' => 'eicon-chevron-right',
                    'library' => 'eicons',
                ],
                'condition' => [
                    'show_navigation' => 'yes',
                ],
            ]
        );

        $this->add_responsive_control(
            'arrow_size',
            [
                'label' => __('Arrow Size', 'hello-elementor-child'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 20,
                        'max' => 60,
                        'step' => 1,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 40,
                ],
                'tablet_default' => [
                    'size' => 36,
                ],
                'mobile_default' => [
                    'size' => 32,
                ],
                'condition' => [
                    'show_navigation' => 'yes',
                ],
                'selectors' => [
                    '{{WRAPPER}} .eh-carousel-nav' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style Section - Card
        $this->start_controls_section(
            'section_style_card',
            [
                'label' => __('Card', 'hello-elementor-child'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'card_background',
            [
                'label' => __('Background Color', 'hello-elementor-child'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#ffffff',
                'selectors' => [
                    '{{WRAPPER}} .eh-carousel-card' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            [
                'name' => 'card_border',
                'selector' => '{{WRAPPER}} .eh-carousel-card',
                'default' => [
                    'border' => 'solid',
                    'width' => [
                        'top' => '1',
                        'right' => '1',
                        'bottom' => '1',
                        'left' => '1',
                    ],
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
                    'top' => '12',
                    'right' => '12',
                    'bottom' => '12',
                    'left' => '12',
                    'unit' => 'px',
                ],
                'selectors' => [
                    '{{WRAPPER}} .eh-carousel-card' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'card_box_shadow',
                'selector' => '{{WRAPPER}} .eh-carousel-card',
                'default' => [
                    'box_shadow' => [
                        'horizontal' => '0',
                        'vertical' => '2',
                        'blur' => '8',
                        'spread' => '0',
                        'color' => 'rgba(0,0,0,0.08)',
                    ],
                ],
            ]
        );

        $this->add_responsive_control(
            'card_padding',
            [
                'label' => __('Padding', 'hello-elementor-child'),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'default' => [
                    'top' => '0',
                    'right' => '0',
                    'bottom' => '20',
                    'left' => '0',
                    'unit' => 'px',
                ],
                'selectors' => [
                    '{{WRAPPER}} .eh-carousel-card' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'image_height',
            [
                'label' => __('Image Height', 'hello-elementor-child'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px', 'vh', '%'],
                'range' => [
                    'px' => [
                        'min' => 50,
                        'max' => 400,
                        'step' => 10,
                    ],
                    'vh' => [
                        'min' => 10,
                        'max' => 50,
                        'step' => 1,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 140,
                ],
                'tablet_default' => [
                    'size' => 120,
                ],
                'mobile_default' => [
                    'size' => 100,
                ],
                'selectors' => [
                    '{{WRAPPER}} .eh-carousel-image-wrap' => 'height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'equal_height',
            [
                'label' => __('Equal Height Cards', 'hello-elementor-child'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => __('Yes', 'hello-elementor-child'),
                'label_off' => __('No', 'hello-elementor-child'),
                'return_value' => 'yes',
                'default' => 'yes',
                'selectors' => [
                    '{{WRAPPER}} .swiper-wrapper' => 'align-items: stretch;',
                    '{{WRAPPER}} .swiper-slide' => 'height: auto;',
                ],
            ]
        );

        $this->end_controls_section();

        // Style Section - Featured Badge
        $this->start_controls_section(
            'section_style_badge',
            [
                'label' => __('Featured Badge', 'hello-elementor-child'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'badge_background',
            [
                'label' => __('Background Color', 'hello-elementor-child'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#fef3c7',
                'selectors' => [
                    '{{WRAPPER}} .eh-carousel-badge' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'badge_color',
            [
                'label' => __('Text Color', 'hello-elementor-child'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#d97706',
                'selectors' => [
                    '{{WRAPPER}} .eh-carousel-badge' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'badge_typography',
                'selector' => '{{WRAPPER}} .eh-carousel-badge',
                'default' => [
                    'font_size' => [
                        'unit' => 'px',
                        'size' => '10',
                    ],
                    'font_weight' => '600',
                ],
            ]
        );

        $this->end_controls_section();

        // Style Section - Title
        $this->start_controls_section(
            'section_style_title',
            [
                'label' => __('Title', 'hello-elementor-child'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'title_color',
            [
                'label' => __('Color', 'hello-elementor-child'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#111827',
                'selectors' => [
                    '{{WRAPPER}} .eh-carousel-title' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'title_typography',
                'selector' => '{{WRAPPER}} .eh-carousel-title',
                'default' => [
                    'font_size' => [
                        'unit' => 'px',
                        'size' => '16',
                    ],
                    'font_weight' => '600',
                ],
            ]
        );

        $this->end_controls_section();

        // Style Section - Category
        $this->start_controls_section(
            'section_style_category',
            [
                'label' => __('Category', 'hello-elementor-child'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'category_color',
            [
                'label' => __('Color', 'hello-elementor-child'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#6b7280',
                'selectors' => [
                    '{{WRAPPER}} .eh-carousel-category' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'category_typography',
                'selector' => '{{WRAPPER}} .eh-carousel-category',
                'default' => [
                    'font_size' => [
                        'unit' => 'px',
                        'size' => '12',
                    ],
                ],
            ]
        );

        $this->end_controls_section();

        // Style Section - Description
        $this->start_controls_section(
            'section_style_description',
            [
                'label' => __('Description', 'hello-elementor-child'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'description_color',
            [
                'label' => __('Color', 'hello-elementor-child'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#6b7280',
                'selectors' => [
                    '{{WRAPPER}} .eh-carousel-description' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'description_typography',
                'selector' => '{{WRAPPER}} .eh-carousel-description',
                'default' => [
                    'font_size' => [
                        'unit' => 'px',
                        'size' => '13',
                    ],
                    'line_height' => [
                        'unit' => 'em',
                        'size' => '1.5',
                    ],
                ],
            ]
        );

        $this->end_controls_section();

        // Style Section - Button
        $this->start_controls_section(
            'section_style_button',
            [
                'label' => __('Button', 'hello-elementor-child'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'button_background',
            [
                'label' => __('Background Color', 'hello-elementor-child'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#eff6ff',
                'selectors' => [
                    '{{WRAPPER}} .eh-carousel-btn' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'button_color',
            [
                'label' => __('Text Color', 'hello-elementor-child'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#2563eb',
                'selectors' => [
                    '{{WRAPPER}} .eh-carousel-btn' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'button_typography',
                'selector' => '{{WRAPPER}} .eh-carousel-btn',
                'default' => [
                    'font_size' => [
                        'unit' => 'px',
                        'size' => '14',
                    ],
                    'font_weight' => '500',
                ],
            ]
        );

        $this->add_responsive_control(
            'button_border_radius',
            [
                'label' => __('Border Radius', 'hello-elementor-child'),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'default' => [
                    'top' => '6',
                    'right' => '6',
                    'bottom' => '6',
                    'left' => '6',
                    'unit' => 'px',
                ],
                'selectors' => [
                    '{{WRAPPER}} .eh-carousel-btn' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style Section - Navigation
        $this->start_controls_section(
            'section_style_navigation',
            [
                'label' => __('Navigation', 'hello-elementor-child'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
                'condition' => [
                    'show_navigation' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'nav_background',
            [
                'label' => __('Background Color', 'hello-elementor-child'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#ffffff',
                'selectors' => [
                    '{{WRAPPER}} .eh-carousel-nav' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'nav_color',
            [
                'label' => __('Icon Color', 'hello-elementor-child'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#374151',
                'selectors' => [
                    '{{WRAPPER}} .eh-carousel-nav svg' => 'stroke: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'nav_border_color',
            [
                'label' => __('Border Color', 'hello-elementor-child'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#e5e7eb',
                'selectors' => [
                    '{{WRAPPER}} .eh-carousel-nav' => 'border-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'nav_border_radius',
            [
                'label' => __('Border Radius', 'hello-elementor-child'),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'default' => [
                    'top' => '50',
                    'right' => '50',
                    'bottom' => '50',
                    'left' => '50',
                    'unit' => '%',
                ],
                'selectors' => [
                    '{{WRAPPER}} .eh-carousel-nav' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'nav_hover_background',
            [
                'label' => __('Hover Background Color', 'hello-elementor-child'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#f9fafb',
                'selectors' => [
                    '{{WRAPPER}} .eh-carousel-nav:hover' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'nav_hover_color',
            [
                'label' => __('Hover Icon Color', 'hello-elementor-child'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#111827',
                'selectors' => [
                    '{{WRAPPER}} .eh-carousel-nav:hover svg' => 'stroke: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'nav_hover_border_color',
            [
                'label' => __('Hover Border Color', 'hello-elementor-child'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#d1d5db',
                'selectors' => [
                    '{{WRAPPER}} .eh-carousel-nav:hover' => 'border-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'nav_border_width',
            [
                'label' => __('Border Width', 'hello-elementor-child'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 5,
                        'step' => 1,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 1,
                ],
                'selectors' => [
                    '{{WRAPPER}} .eh-carousel-nav' => 'border-width: {{SIZE}}{{UNIT}}; border-style: solid;',
                ],
                'separator' => 'before',
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'nav_box_shadow',
                'label' => __('Box Shadow', 'hello-elementor-child'),
                'selector' => '{{WRAPPER}} .eh-carousel-nav',
                'default' => [
                    'horizontal' => 0,
                    'vertical' => 2,
                    'blur' => 4,
                    'spread' => 0,
                    'color' => 'rgba(0,0,0,0.1)',
                ],
            ]
        );

        $this->add_responsive_control(
            'nav_padding',
            [
                'label' => __('Button Padding', 'hello-elementor-child'),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px'],
                'default' => [
                    'top' => 0,
                    'right' => 0,
                    'bottom' => 0,
                    'left' => 0,
                    'unit' => 'px',
                ],
                'selectors' => [
                    '{{WRAPPER}} .eh-carousel-nav' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'nav_icon_size',
            [
                'label' => __('Icon Size', 'hello-elementor-child'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 12,
                        'max' => 40,
                        'step' => 1,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 20,
                ],
                'tablet_default' => [
                    'size' => 18,
                ],
                'mobile_default' => [
                    'size' => 16,
                ],
                'selectors' => [
                    '{{WRAPPER}} .eh-carousel-nav svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .eh-carousel-nav i' => 'font-size: {{SIZE}}{{UNIT}};',
                ],
                'separator' => 'before',
            ]
        );

        $this->add_responsive_control(
            'nav_position_offset',
            [
                'label' => __('Position Offset', 'hello-elementor-child'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px', '%'],
                'range' => [
                    'px' => [
                        'min' => -50,
                        'max' => 50,
                        'step' => 1,
                    ],
                    '%' => [
                        'min' => -10,
                        'max' => 10,
                        'step' => 1,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 0,
                ],
                'selectors' => [
                    '{{WRAPPER}} .eh-carousel-prev' => 'margin-left: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .eh-carousel-next' => 'margin-right: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}}.eh-arrow-sides .eh-carousel-nav-wrapper' => 'padding: 0 {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .eh-nav-top-absolute' => 'right: calc(12px + {{SIZE}}{{UNIT}});',
                ],
                'condition' => [
                    'arrow_position' => ['sides', 'top_absolute'],
                ],
            ]
        );

        $this->add_responsive_control(
            'nav_vertical_position',
            [
                'label' => __('Vertical Position', 'hello-elementor-child'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px', '%'],
                'range' => [
                    'px' => [
                        'min' => -100,
                        'max' => 100,
                        'step' => 1,
                    ],
                    '%' => [
                        'min' => -20,
                        'max' => 20,
                        'step' => 1,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 0,
                ],
                'selectors' => [
                    '{{WRAPPER}} .eh-carousel-nav-wrapper' => 'transform: translateY({{SIZE}}{{UNIT}});',
                    '{{WRAPPER}} .eh-nav-top-absolute' => 'top: calc(12px + {{SIZE}}{{UNIT}});',
                ],
                'condition' => [
                    'arrow_position' => ['sides', 'top_absolute'],
                ],
            ]
        );

        $this->end_controls_section();
    }

    /**
     * Get listings options for select control
     */
    private function get_listings_options() {
        $options = [];
        
        if (!function_exists('WPBDP_Listing')) {
            return $options;
        }
        
        $listings = get_posts([
            'post_type' => 'wpbdp_listing',
            'posts_per_page' => -1,
            'post_status' => 'publish',
        ]);
        
        foreach ($listings as $listing) {
            $options[$listing->ID] = $listing->post_title;
        }
        
        return $options;
    }

    /**
     * Get featured listings from database
     */
    private function get_featured_listings($limit = 8) {
        global $wpdb;
        
        $featured_ids = $wpdb->get_col($wpdb->prepare(
            "SELECT listing_id FROM {$wpdb->prefix}wpbdp_listings 
             WHERE is_sticky = 1 
             LIMIT %d",
            $limit
        ));
        
        if (empty($featured_ids)) {
            return [];
        }
        
        return get_posts([
            'post_type' => 'wpbdp_listing',
            'post__in' => $featured_ids,
            'posts_per_page' => $limit,
            'post_status' => 'publish',
            'orderby' => 'post__in',
        ]);
    }

    /**
     * Render widget output
     */
    protected function render() {
        $settings = $this->get_settings_for_display();
        
        // Get listings based on source
        if ($settings['source'] === 'custom' && !empty($settings['listings'])) {
            $listings = get_posts([
                'post_type' => 'wpbdp_listing',
                'post__in' => $settings['listings'],
                'posts_per_page' => -1,
                'post_status' => 'publish',
                'orderby' => 'post__in',
            ]);
        } elseif ($settings['source'] === 'featured') {
            $listings = $this->get_featured_listings($settings['number_of_listings']);
        } else {
            $listings = get_posts([
                'post_type' => 'wpbdp_listing',
                'posts_per_page' => $settings['number_of_listings'],
                'post_status' => 'publish',
                'orderby' => 'date',
                'order' => 'DESC',
            ]);
        }
        
        if (empty($listings)) {
            echo '<p>' . esc_html__('No listings found.', 'hello-elementor-child') . '</p>';
            return;
        }
        
        $widget_id = $this->get_id();
        $slides_per_view = $settings['slides_per_view'];
        $slides_tablet = $settings['slides_per_view_tablet'] ?? '2';
        $slides_mobile = $settings['slides_per_view_mobile'] ?? '1';
        $show_nav = $settings['show_navigation'] === 'yes';
        $show_pagination = $settings['show_pagination'] === 'yes';
        $autoplay = $settings['autoplay'] === 'yes';
        $arrow_position = $settings['arrow_position'] ?? 'sides';
        
        // Get custom icons
        $left_icon = $settings['arrow_icon_left'] ?? [];
        $right_icon = $settings['arrow_icon_right'] ?? [];
        $has_left_icon = !empty($left_icon['value']);
        $has_right_icon = !empty($right_icon['value']);
        
        // Inline styles for this instance
        $gap = 24;
        ?>
        <div class="eh-featured-carousel-wrapper eh-arrow-<?php echo esc_attr($arrow_position); ?>" id="eh-carousel-<?php echo esc_attr($widget_id); ?>">
            
            <?php if ($settings['show_header'] === 'yes') : ?>
            <div class="eh-carousel-header">
                <div class="eh-carousel-header-left">
                    <h2 class="eh-carousel-main-title"><?php echo esc_html($settings['title']); ?></h2>
                    <span class="eh-carousel-subtitle"><?php echo esc_html($settings['subtitle']); ?></span>
                </div>
                <?php if ($settings['show_view_all'] === 'yes') : ?>
                <a href="<?php echo esc_url($settings['view_all_url']['url']); ?>" class="eh-carousel-view-all">
                    <?php echo esc_html($settings['view_all_text']); ?>
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
                </a>
                <?php endif; ?>
                
                <?php if ($show_nav && $arrow_position === 'top') : ?>
                <div class="eh-carousel-nav-wrapper eh-nav-top">
                    <button type="button" class="eh-carousel-nav eh-carousel-prev" aria-label="Previous slide">
                        <?php if ($has_left_icon) : ?>
                            <i class="<?php echo esc_attr($left_icon['value']); ?>"></i>
                        <?php else : ?>
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>
                        <?php endif; ?>
                    </button>
                    <button type="button" class="eh-carousel-nav eh-carousel-next" aria-label="Next slide">
                        <?php if ($has_right_icon) : ?>
                            <i class="<?php echo esc_attr($right_icon['value']); ?>"></i>
                        <?php else : ?>
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
                        <?php endif; ?>
                    </button>
                </div>
                <?php endif; ?>
            </div>
            <?php endif; ?>
            
            <?php if ($show_nav && $arrow_position === 'top' && $settings['show_header'] !== 'yes') : ?>
            <div class="eh-carousel-nav-wrapper eh-nav-top eh-nav-no-header">
                <button type="button" class="eh-carousel-nav eh-carousel-prev" aria-label="Previous slide">
                    <?php if ($has_left_icon) : ?>
                        <i class="<?php echo esc_attr($left_icon['value']); ?>"></i>
                    <?php else : ?>
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>
                    <?php endif; ?>
                </button>
                <button type="button" class="eh-carousel-nav eh-carousel-next" aria-label="Next slide">
                    <?php if ($has_right_icon) : ?>
                        <i class="<?php echo esc_attr($right_icon['value']); ?>"></i>
                    <?php else : ?>
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
                    <?php endif; ?>
                </button>
            </div>
            <?php endif; ?>
            
            <div class="eh-carousel-container">
                <?php if ($show_nav && $arrow_position === 'sides') : ?>
                <button type="button" class="eh-carousel-nav eh-carousel-prev" aria-label="Previous slide">
                    <?php if ($has_left_icon) : ?>
                        <i class="<?php echo esc_attr($left_icon['value']); ?>"></i>
                    <?php else : ?>
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>
                    <?php endif; ?>
                </button>
                <?php endif; ?>
                
                <?php if ($show_nav && $arrow_position === 'top_absolute') : ?>
                <div class="eh-carousel-nav-wrapper eh-nav-top-absolute">
                    <button type="button" class="eh-carousel-nav eh-carousel-prev" aria-label="Previous slide">
                        <?php if ($has_left_icon) : ?>
                            <i class="<?php echo esc_attr($left_icon['value']); ?>"></i>
                        <?php else : ?>
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>
                        <?php endif; ?>
                    </button>
                    <button type="button" class="eh-carousel-nav eh-carousel-next" aria-label="Next slide">
                        <?php if ($has_right_icon) : ?>
                            <i class="<?php echo esc_attr($right_icon['value']); ?>"></i>
                        <?php else : ?>
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
                        <?php endif; ?>
                    </button>
                </div>
                <?php endif; ?>
                
                <div class="eh-carousel-swiper swiper">
                    <div class="swiper-wrapper">
                        <?php foreach ($listings as $listing) : 
                            $listing_id = $listing->ID;
                            $listing_obj = WPBDP_Listing::get($listing_id);
                            
                            // Get thumbnail
                            $thumb_url = '';
                            if ($listing_obj) {
                                $thumbnail_id = $listing_obj->get_thumbnail_id();
                                if ($thumbnail_id) {
                                    $thumb_url = wp_get_attachment_image_url($thumbnail_id, 'medium');
                                }
                            }
                            
                            // Fallback to field #23 (logo field)
                            if (empty($thumb_url)) {
                                $logo_field = get_post_meta($listing_id, '_wpbdp[fields][23]', true);
                                if ($logo_field) {
                                    $logo_data = maybe_unserialize($logo_field);
                                    if (is_array($logo_data) && !empty($logo_data[0])) {
                                        $thumb_url = wp_get_attachment_image_url($logo_data[0], 'medium');
                                    } elseif (is_numeric($logo_field)) {
                                        $thumb_url = wp_get_attachment_image_url($logo_field, 'medium');
                                    }
                                }
                            }
                            
                            // Get category
                            $categories = get_the_terms($listing_id, 'wpbdp_category');
                            $category_name = '';
                            if ($categories && !is_wp_error($categories) && !empty($categories)) {
                                $category_name = $categories[0]->name;
                            }
                            
                            // Get description
                            $description = '';
                            if (function_exists('wpbdp_get_listing_excerpt')) {
                                $description = wpbdp_get_listing_excerpt($listing_id);
                            }
                            if (empty($description)) {
                                $description = get_the_excerpt($listing_id);
                            }
                            $description = wp_trim_words($description, 15);
                            
                            // Get rating
                            $rating = floatval(get_post_meta($listing_id, '_eh_listing_rating', true));
                            $review_count = intval(get_post_meta($listing_id, '_eh_listing_review_count', true));
                            
                            // Get website URL from BD "Url" field
                            $website_url = '';
                            $all_fields = wpbdp_get_form_fields();
                            foreach ($all_fields as $field) {
                                $field_label = strtolower($field->get_label());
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
                            
                            // Fallback: search all fields for URL
                            if (empty($website_url)) {
                                foreach ($all_fields as $field) {
                                    $val = $field->value($listing_id);
                                    if (!$val) continue;
                                    
                                    // Handle array values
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
                            
                            $listing_url = get_permalink($listing_id);
                            $target_url = $website_url ?: $listing_url;
                        ?>
                        <div class="swiper-slide">
                            <div class="eh-carousel-card">
                                <div class="eh-carousel-image-wrap">
                                    <?php if ($thumb_url) : ?>
                                        <img src="<?php echo esc_url($thumb_url); ?>" alt="<?php echo esc_attr(get_the_title($listing_id)); ?>" class="eh-carousel-image" />
                                    <?php else : ?>
                                        <div class="eh-carousel-image-placeholder">
                                            <span><?php echo esc_html(substr(get_the_title($listing_id), 0, 1)); ?></span>
                                        </div>
                                    <?php endif; ?>
                                    <span class="eh-carousel-badge"><?php esc_html_e('Featured', 'hello-elementor-child'); ?></span>
                                </div>
                                <div class="eh-carousel-content">
                                    <?php if ($category_name) : ?>
                                        <span class="eh-carousel-category"><?php echo esc_html($category_name); ?></span>
                                    <?php endif; ?>
                                    
                                    <h3 class="eh-carousel-title"><?php echo esc_html(get_the_title($listing_id)); ?></h3>
                                    
                                    <?php if ($description) : ?>
                                        <p class="eh-carousel-description"><?php echo esc_html($description); ?></p>
                                    <?php endif; ?>
                                    
                                    <?php if (eh_show_listing_ratings() && $rating > 0) : ?>
                                    <div class="eh-carousel-rating">
                                        <div class="eh-carousel-stars">
                                            <?php
                                            $full_stars = floor($rating);
                                            $half_star = ($rating - $full_stars) >= 0.5;
                                            for ($i = 1; $i <= 5; $i++) :
                                                if ($i <= $full_stars) :
                                                    ?><svg class="eh-star filled" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg><?php
                                                elseif ($i == $full_stars + 1 && $half_star) :
                                                    ?><svg class="eh-star half" viewBox="0 0 24 24" fill="currentColor"><defs><linearGradient id="half<?php echo $listing_id . '-' . $i; ?>"><stop offset="50%" stop-color="#fbbf24"/><stop offset="50%" stop-color="#e5e7eb"/></linearGradient></defs><path fill="url(#half<?php echo $listing_id . '-' . $i; ?>)" d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg><?php
                                                else :
                                                    ?><svg class="eh-star empty" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg><?php
                                                endif;
                                            endfor;
                                            ?>
                                        </div>
                                        <span class="eh-carousel-rating-value"><?php echo esc_html($rating); ?></span>
                                        <span class="eh-carousel-review-count">(<?php echo esc_html($review_count); ?>)</span>
                                    </div>
                                    <?php endif; ?>
                                    
                                    <a href="<?php echo esc_url($target_url); ?>" class="eh-carousel-btn" <?php echo $website_url ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>>
                                        <?php esc_html_e('View Website', 'hello-elementor-child'); ?>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path><polyline points="15 3 21 3 21 9"></polyline><line x1="10" y1="14" x2="21" y2="3"></line></svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php if ($show_pagination) : ?>
                    <div class="swiper-pagination"></div>
                    <?php endif; ?>
                </div>
                
                <?php if ($show_nav && $arrow_position === 'sides') : ?>
                <button type="button" class="eh-carousel-nav eh-carousel-next" aria-label="Next slide">
                    <?php if ($has_right_icon) : ?>
                        <i class="<?php echo esc_attr($right_icon['value']); ?>"></i>
                    <?php else : ?>
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
                    <?php endif; ?>
                </button>
                <?php endif; ?>
            </div>
            
            <?php if ($show_nav && $arrow_position === 'bottom') : ?>
            <div class="eh-carousel-nav-wrapper eh-nav-bottom">
                <button type="button" class="eh-carousel-nav eh-carousel-prev" aria-label="Previous slide">
                    <?php if ($has_left_icon) : ?>
                        <i class="<?php echo esc_attr($left_icon['value']); ?>"></i>
                    <?php else : ?>
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>
                    <?php endif; ?>
                </button>
                <button type="button" class="eh-carousel-nav eh-carousel-next" aria-label="Next slide">
                    <?php if ($has_right_icon) : ?>
                        <i class="<?php echo esc_attr($right_icon['value']); ?>"></i>
                    <?php else : ?>
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
                    <?php endif; ?>
                </button>
            </div>
            <?php endif; ?>
        </div>
        
        <style>
        #eh-carousel-<?php echo esc_attr($widget_id); ?> {
            --slides-per-view: <?php echo esc_attr($slides_per_view); ?>;
            --slides-tablet: <?php echo esc_attr($slides_tablet); ?>;
            --slides-mobile: <?php echo esc_attr($slides_mobile); ?>;
            --gap: <?php echo esc_attr($gap); ?>px;
        }
        
        #eh-carousel-<?php echo esc_attr($widget_id); ?> .eh-carousel-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
        }
        
        #eh-carousel-<?php echo esc_attr($widget_id); ?> .eh-carousel-header-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        #eh-carousel-<?php echo esc_attr($widget_id); ?> .eh-carousel-main-title {
            font-size: 24px;
            font-weight: 700;
            color: #111827;
            margin: 0;
        }
        
        #eh-carousel-<?php echo esc_attr($widget_id); ?> .eh-carousel-subtitle {
            font-size: 14px;
            color: #6b7280;
            background: #f3f4f6;
            padding: 4px 10px;
            border-radius: 20px;
        }
        
        #eh-carousel-<?php echo esc_attr($widget_id); ?> .eh-carousel-view-all {
            display: flex;
            align-items: center;
            gap: 4px;
            color: #2563eb;
            font-size: 14px;
            font-weight: 500;
            text-decoration: none;
            transition: color 0.2s;
        }
        
        #eh-carousel-<?php echo esc_attr($widget_id); ?> .eh-carousel-view-all:hover {
            color: #1d4ed8;
        }
        
        #eh-carousel-<?php echo esc_attr($widget_id); ?> .eh-carousel-container {
            position: relative;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        #eh-carousel-<?php echo esc_attr($widget_id); ?> .eh-nav-top-absolute {
            position: absolute;
            top: 12px;
            right: 12px;
            z-index: 10;
            display: flex;
            gap: 8px;
        }
        
        #eh-carousel-<?php echo esc_attr($widget_id); ?> .eh-nav-top-absolute .eh-carousel-nav {
            position: relative;
            top: auto;
            left: auto;
            right: auto;
            transform: none;
            margin: 0;
            box-shadow: 0 2px 8px rgba(0,0,0,0.15);
        }
        
        #eh-carousel-<?php echo esc_attr($widget_id); ?> .eh-arrow-top_absolute .eh-carousel-swiper {
            width: 100%;
        }
        
        #eh-carousel-<?php echo esc_attr($widget_id); ?> .eh-carousel-swiper {
            flex: 1;
            overflow: hidden;
            border-radius: 12px;
            width: 100%;
        }
        
        #eh-carousel-<?php echo esc_attr($widget_id); ?> .swiper-wrapper {
            display: flex;
            align-items: stretch;
            width: 100%;
        }
        
        #eh-carousel-<?php echo esc_attr($widget_id); ?> .swiper-slide {
            flex-shrink: 0;
            height: auto;
            display: flex;
            box-sizing: border-box;
        }
        
        #eh-carousel-<?php echo esc_attr($widget_id); ?> .swiper-slide > .eh-carousel-card {
            width: 100%;
        }
        
        #eh-carousel-<?php echo esc_attr($widget_id); ?> .eh-carousel-nav-disabled {
            opacity: 0.4;
            cursor: not-allowed;
            pointer-events: none;
        }
        
        #eh-carousel-<?php echo esc_attr($widget_id); ?> .eh-carousel-card {
            height: 100%;
            display: flex;
            flex-direction: column;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        
        #eh-carousel-<?php echo esc_attr($widget_id); ?> .eh-carousel-card:hover {
            transform: translateY(-4px);
        }
        
        #eh-carousel-<?php echo esc_attr($widget_id); ?> .eh-carousel-image-wrap {
            position: relative;
            width: 100%;
            overflow: hidden;
            flex-shrink: 0;
        }
        
        #eh-carousel-<?php echo esc_attr($widget_id); ?> .eh-carousel-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        #eh-carousel-<?php echo esc_attr($widget_id); ?> .eh-carousel-image-placeholder {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            font-size: 48px;
            font-weight: 700;
        }
        
        #eh-carousel-<?php echo esc_attr($widget_id); ?> .eh-carousel-badge {
            position: absolute;
            top: 12px;
            right: 12px;
            padding: 4px 10px;
            border-radius: 4px;
            font-size: 10px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        #eh-carousel-<?php echo esc_attr($widget_id); ?> .eh-carousel-content {
            padding: 16px 16px 20px;
            display: flex;
            flex-direction: column;
            flex: 1;
        }
        
        #eh-carousel-<?php echo esc_attr($widget_id); ?> .eh-carousel-category {
            font-size: 12px;
            color: #6b7280;
            margin-bottom: 6px;
        }
        
        #eh-carousel-<?php echo esc_attr($widget_id); ?> .eh-carousel-title {
            font-size: 16px;
            font-weight: 600;
            color: #111827;
            margin: 0 0 8px 0;
            line-height: 1.3;
        }
        
        #eh-carousel-<?php echo esc_attr($widget_id); ?> .eh-carousel-description {
            font-size: 13px;
            color: #6b7280;
            line-height: 1.5;
            margin: 0 0 12px 0;
            flex: 1;
        }
        
        #eh-carousel-<?php echo esc_attr($widget_id); ?> .eh-carousel-rating {
            display: flex;
            align-items: center;
            gap: 6px;
            margin-bottom: 12px;
        }
        
        #eh-carousel-<?php echo esc_attr($widget_id); ?> .eh-carousel-stars {
            display: flex;
            gap: 2px;
        }
        
        #eh-carousel-<?php echo esc_attr($widget_id); ?> .eh-carousel-stars .eh-star {
            width: 14px;
            height: 14px;
        }
        
        #eh-carousel-<?php echo esc_attr($widget_id); ?> .eh-carousel-stars .eh-star.filled,
        #eh-carousel-<?php echo esc_attr($widget_id); ?> .eh-carousel-stars .eh-star.half {
            color: #fbbf24;
        }
        
        #eh-carousel-<?php echo esc_attr($widget_id); ?> .eh-carousel-stars .eh-star.empty {
            color: #e5e7eb;
        }
        
        #eh-carousel-<?php echo esc_attr($widget_id); ?> .eh-carousel-rating-value {
            font-size: 13px;
            font-weight: 600;
            color: #111827;
        }
        
        #eh-carousel-<?php echo esc_attr($widget_id); ?> .eh-carousel-review-count {
            font-size: 13px;
            color: #9ca3af;
        }
        
        #eh-carousel-<?php echo esc_attr($widget_id); ?> .eh-carousel-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 10px 16px;
            font-size: 14px;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.2s;
        }
        
        #eh-carousel-<?php echo esc_attr($widget_id); ?> .eh-carousel-btn:hover {
            opacity: 0.9;
        }
        
        #eh-carousel-<?php echo esc_attr($widget_id); ?> .eh-carousel-nav {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: 1px solid #e5e7eb;
            background: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s;
            flex-shrink: 0;
            z-index: 100;
            position: relative;
            pointer-events: auto;
        }
        
        #eh-carousel-<?php echo esc_attr($widget_id); ?> .eh-carousel-nav:hover {
            background: #f9fafb;
            border-color: #d1d5db;
        }
        
        #eh-carousel-<?php echo esc_attr($widget_id); ?> .eh-carousel-nav:disabled {
            opacity: 0.4;
            cursor: not-allowed;
        }
        
        #eh-carousel-<?php echo esc_attr($widget_id); ?> .eh-carousel-nav svg {
            stroke: #374151;
        }
        
        #eh-carousel-<?php echo esc_attr($widget_id); ?> .swiper-pagination {
            position: relative;
            margin-top: 20px;
        }
        
        #eh-carousel-<?php echo esc_attr($widget_id); ?> .swiper-pagination-bullet {
            width: 8px;
            height: 8px;
            background: #d1d5db;
            opacity: 1;
        }
        
        #eh-carousel-<?php echo esc_attr($widget_id); ?> .swiper-pagination-bullet-active {
            background: #2563eb;
        }
        
        /* Arrow Position: Top */
        #eh-carousel-<?php echo esc_attr($widget_id); ?> .eh-carousel-nav-wrapper.eh-nav-top {
            display: flex;
            gap: 8px;
            align-items: center;
        }
        
        #eh-carousel-<?php echo esc_attr($widget_id); ?> .eh-carousel-header .eh-nav-top {
            margin-left: auto;
        }
        
        #eh-carousel-<?php echo esc_attr($widget_id); ?> .eh-nav-no-header {
            display: flex;
            justify-content: flex-end;
            gap: 8px;
            margin-bottom: 16px;
        }
        
        /* Arrow Position: Bottom */
        #eh-carousel-<?php echo esc_attr($widget_id); ?> .eh-carousel-nav-wrapper.eh-nav-bottom {
            display: flex;
            justify-content: center;
            gap: 16px;
            margin-top: 20px;
        }
        
        #eh-carousel-<?php echo esc_attr($widget_id); ?> .eh-arrow-bottom .eh-carousel-container {
            flex-direction: column;
        }
        
        #eh-carousel-<?php echo esc_attr($widget_id); ?> .eh-arrow-bottom .eh-carousel-container .eh-carousel-nav {
            display: none;
        }
        
        #eh-carousel-<?php echo esc_attr($widget_id); ?> .eh-carousel-nav i {
            font-size: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        </style>
        
        <script>
        (function() {
            function initSwiper() {
                if (typeof Swiper === 'undefined') {
                    setTimeout(initSwiper, 100);
                    return;
                }
                
                var containerId = '#eh-carousel-<?php echo esc_attr($widget_id); ?>';
                var swiperContainer = document.querySelector(containerId + ' .eh-carousel-swiper');
                if (!swiperContainer) {
                    console.log('Swiper container not found:', containerId);
                    return;
                }
                
                var prevBtn = document.querySelector(containerId + ' .eh-carousel-prev');
                var nextBtn = document.querySelector(containerId + ' .eh-carousel-next');
                console.log('Prev button:', prevBtn);
                console.log('Next button:', nextBtn);
                console.log('Slides found:', swiperContainer.querySelectorAll('.swiper-slide').length);
                
                <?php if ($show_nav) : ?>
                if (!prevBtn || !nextBtn) {
                    console.error('Navigation buttons not found! Check selectors.');
                }
                <?php endif; ?>
                
                var swiper = new Swiper(swiperContainer, {
                    slidesPerView: <?php echo esc_js($slides_mobile); ?>,
                    spaceBetween: <?php echo esc_js($gap); ?>,
                    loop: false,
                    grabCursor: true,
                    watchOverflow: true,
                    <?php if ($autoplay) : ?>
                    autoplay: {
                        delay: 3000,
                        disableOnInteraction: false,
                    },
                    <?php endif; ?>
                    <?php if ($show_pagination) : ?>
                    pagination: {
                        el: '#eh-carousel-<?php echo esc_attr($widget_id); ?> .swiper-pagination',
                        clickable: true,
                    },
                    <?php endif; ?>
                    <?php if ($show_nav) : ?>
                    navigation: {
                        nextEl: '#eh-carousel-<?php echo esc_attr($widget_id); ?> .eh-carousel-next',
                        prevEl: '#eh-carousel-<?php echo esc_attr($widget_id); ?> .eh-carousel-prev',
                        disabledClass: 'eh-carousel-nav-disabled',
                        lockClass: 'eh-carousel-nav-lock',
                    },
                    <?php endif; ?>
                    breakpoints: {
                        768: {
                            slidesPerView: <?php echo esc_js($slides_tablet); ?>,
                            spaceBetween: <?php echo esc_js($gap); ?>,
                        },
                        1025: {
                            slidesPerView: <?php echo esc_js($slides_per_view); ?>,
                            spaceBetween: <?php echo esc_js($gap); ?>,
                        },
                    },
                    on: {
                        init: function() {
                            console.log('Swiper initialized successfully');
                            <?php if ($show_nav) : ?>
                            console.log('Navigation enabled');
                            <?php endif; ?>
                        }
                    }
                });
                console.log('Swiper instance created');
            }
            
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initSwiper);
            } else {
                initSwiper();
            }
        })();
        </script>
        <?php
    }
}
