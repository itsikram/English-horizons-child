<?php
/**
 * Business Directory Search Widget for Elementor
 * 
 * @package Hello_Elementor_Child
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Class Elementor_BD_Search_Widget
 */
class Elementor_BD_Search_Widget extends \Elementor\Widget_Base {

    /**
     * Get widget name
     */
    public function get_name() {
        return 'eh_bd_search';
    }

    /**
     * Get widget title
     */
    public function get_title() {
        return __('Business Directory Search', 'hello-elementor-child');
    }

    /**
     * Get widget icon
     */
    public function get_icon() {
        return 'eicon-search';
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
        return ['search', 'directory', 'business', 'listings', 'filter'];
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
            'placeholder_text',
            [
                'label' => __('Search Placeholder', 'hello-elementor-child'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __('Search for websites, tools, courses...', 'hello-elementor-child'),
                'placeholder' => __('Enter placeholder text', 'hello-elementor-child'),
            ]
        );

        $this->add_control(
            'category_label',
            [
                'label' => __('Category Dropdown Label', 'hello-elementor-child'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __('All Categories', 'hello-elementor-child'),
                'placeholder' => __('Enter label text', 'hello-elementor-child'),
            ]
        );

        $this->add_control(
            'button_text',
            [
                'label' => __('Button Text', 'hello-elementor-child'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __('Search', 'hello-elementor-child'),
                'placeholder' => __('Enter button text', 'hello-elementor-child'),
            ]
        );

        $this->add_control(
            'show_icon',
            [
                'label' => __('Show Search Icon', 'hello-elementor-child'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => __('Show', 'hello-elementor-child'),
                'label_off' => __('Hide', 'hello-elementor-child'),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        $this->end_controls_section();

        // Style Section - Search Bar Container
        $this->start_controls_section(
            'container_style_section',
            [
                'label' => __('Search Bar Container', 'hello-elementor-child'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'container_max_width',
            [
                'label' => __('Max Width', 'hello-elementor-child'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px', '%'],
                'range' => [
                    'px' => [
                        'min' => 300,
                        'max' => 1200,
                        'step' => 10,
                    ],
                    '%' => [
                        'min' => 50,
                        'max' => 100,
                        'step' => 1,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 800,
                ],
                'tablet_default' => [
                    'size' => 700,
                ],
                'mobile_default' => [
                    'unit' => '%',
                    'size' => 95,
                ],
                'selectors' => [
                    '{{WRAPPER}} .eh-search-bar-wrapper' => 'max-width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'container_background',
            [
                'label' => __('Background Color', 'hello-elementor-child'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#ffffff',
                'selectors' => [
                    '{{WRAPPER}} .eh-search-bar-inner' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'container_border_color',
            [
                'label' => __('Border Color', 'hello-elementor-child'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#e5e7eb',
                'selectors' => [
                    '{{WRAPPER}} .eh-search-bar-inner' => 'border-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'container_border_width',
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
                    '{{WRAPPER}} .eh-search-bar-inner' => 'border-width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'container_border_radius',
            [
                'label' => __('Border Radius', 'hello-elementor-child'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 30,
                        'step' => 1,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 10,
                ],
                'selectors' => [
                    '{{WRAPPER}} .eh-search-bar-inner' => 'border-radius: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'container_shadow',
                'selector' => '{{WRAPPER}} .eh-search-bar-inner',
                'default' => [
                    'horizontal' => 0,
                    'vertical' => 4,
                    'blur' => 20,
                    'spread' => 0,
                    'color' => 'rgba(0,0,0,0.08)',
                ],
            ]
        );

        $this->end_controls_section();

        // Style Section - Input Field
        $this->start_controls_section(
            'input_style_section',
            [
                'label' => __('Input Field', 'hello-elementor-child'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'input_text_color',
            [
                'label' => __('Text Color', 'hello-elementor-child'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#374151',
                'selectors' => [
                    '{{WRAPPER}} .eh-search-input' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .eh-search-input::placeholder' => 'color: {{VALUE}}; opacity: 0.6;',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'input_typography',
                'label' => __('Typography', 'hello-elementor-child'),
                'selector' => '{{WRAPPER}} .eh-search-input',
                'default' => [
                    'font_size' => [
                        'unit' => 'px',
                        'size' => 14,
                    ],
                ],
            ]
        );

        $this->add_control(
            'input_icon_color',
            [
                'label' => __('Search Icon Color', 'hello-elementor-child'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#9ca3af',
                'selectors' => [
                    '{{WRAPPER}} .eh-search-icon-input' => 'stroke: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'input_width',
            [
                'label' => __('Input Width', 'hello-elementor-child'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px', '%'],
                'range' => [
                    'px' => [
                        'min' => 100,
                        'max' => 600,
                        'step' => 10,
                    ],
                    '%' => [
                        'min' => 20,
                        'max' => 100,
                        'step' => 1,
                    ],
                ],
                'default' => [
                    'unit' => '%',
                    'size' => 50,
                ],
                'tablet_default' => [
                    'size' => 45,
                ],
                'mobile_default' => [
                    'size' => 100,
                ],
                'selectors' => [
                    '{{WRAPPER}} .eh-search-input-wrap' => 'flex: 0 0 auto; width: {{SIZE}}{{UNIT}};',
                ],
                'separator' => 'before',
            ]
        );

        $this->add_responsive_control(
            'input_flex_grow',
            [
                'label' => __('Input Grow (Fill Space)', 'hello-elementor-child'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => __('Yes', 'hello-elementor-child'),
                'label_off' => __('No', 'hello-elementor-child'),
                'return_value' => 'yes',
                'default' => 'no',
                'tablet_default' => 'no',
                'mobile_default' => 'yes',
                'selectors' => [
                    '{{WRAPPER}} .eh-search-input-wrap' => 'flex: 1 1 auto;',
                ],
                'condition' => [
                    'input_width[size]!' => '',
                ],
            ]
        );

        $this->end_controls_section();

        // Style Section - Category Dropdown
        $this->start_controls_section(
            'category_style_section',
            [
                'label' => __('Category Dropdown', 'hello-elementor-child'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'category_text_color',
            [
                'label' => __('Text Color', 'hello-elementor-child'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#374151',
                'selectors' => [
                    '{{WRAPPER}} .eh-search-category' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'category_typography',
                'label' => __('Typography', 'hello-elementor-child'),
                'selector' => '{{WRAPPER}} .eh-search-category',
                'default' => [
                    'font_size' => [
                        'unit' => 'px',
                        'size' => 14,
                    ],
                ],
            ]
        );

        $this->add_control(
            'divider_color',
            [
                'label' => __('Divider Color', 'hello-elementor-child'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#e5e7eb',
                'selectors' => [
                    '{{WRAPPER}} .eh-search-divider' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'divider_width',
            [
                'label' => __('Divider Width', 'hello-elementor-child'),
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
                    '{{WRAPPER}} .eh-search-divider' => 'width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'show_divider',
            [
                'label' => __('Show Divider', 'hello-elementor-child'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => __('Show', 'hello-elementor-child'),
                'label_off' => __('Hide', 'hello-elementor-child'),
                'return_value' => 'yes',
                'default' => 'yes',
                'tablet_default' => 'yes',
                'mobile_default' => 'no',
                'selectors' => [
                    '{{WRAPPER}} .eh-search-divider' => 'display: none;',
                ],
                'reverse_selectors' => [
                    '{{WRAPPER}} .eh-search-divider' => 'display: block;',
                ],
            ]
        );

        $this->add_control(
            'divider_orientation',
            [
                'label' => __('Divider Orientation', 'hello-elementor-child'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'vertical',
                'options' => [
                    'vertical' => __('Vertical (Line)', 'hello-elementor-child'),
                    'horizontal' => __('Horizontal (Between Inputs)', 'hello-elementor-child'),
                ],
                'selectors' => [
                    '{{WRAPPER}} .eh-search-divider' => 'width: {{VALUE}} === "horizontal" ? 100% : 1px; height: {{VALUE}} === "horizontal" ? 1px : auto;',
                ],
                'separator' => 'before',
            ]
        );

        $this->add_responsive_control(
            'show_horizontal_separator',
            [
                'label' => __('Show Horizontal Separators', 'hello-elementor-child'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => __('Show', 'hello-elementor-child'),
                'label_off' => __('Hide', 'hello-elementor-child'),
                'return_value' => 'yes',
                'default' => 'no',
                'tablet_default' => 'no',
                'mobile_default' => 'yes',
                'description' => __('Show separator lines between stacked form elements on mobile', 'hello-elementor-child'),
            ]
        );

        $this->add_control(
            'horizontal_separator_color',
            [
                'label' => __('Horizontal Separator Color', 'hello-elementor-child'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#e5e7eb',
                'selectors' => [
                    '{{WRAPPER}} .eh-search-divider.eh-horizontal' => 'background-color: {{VALUE}};',
                    '{{WRAPPER}} .eh-search-bar-inner.eh-has-separators > .eh-search-input-wrap::after' => 'background-color: {{VALUE}};',
                    '{{WRAPPER}} .eh-search-bar-inner.eh-has-separators > .eh-search-category-wrap::before' => 'background-color: {{VALUE}};',
                ],
                'condition' => [
                    'show_horizontal_separator' => 'yes',
                ],
            ]
        );

        $this->add_responsive_control(
            'category_width',
            [
                'label' => __('Dropdown Width', 'hello-elementor-child'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px', '%'],
                'range' => [
                    'px' => [
                        'min' => 100,
                        'max' => 400,
                        'step' => 10,
                    ],
                    '%' => [
                        'min' => 20,
                        'max' => 100,
                        'step' => 1,
                    ],
                ],
                'default' => [
                    'unit' => '%',
                    'size' => 30,
                ],
                'tablet_default' => [
                    'size' => 35,
                ],
                'mobile_default' => [
                    'size' => 100,
                ],
                'selectors' => [
                    '{{WRAPPER}} .eh-search-category-wrap' => 'flex: 0 0 auto; width: {{SIZE}}{{UNIT}};',
                ],
                'separator' => 'before',
            ]
        );

        $this->add_responsive_control(
            'category_flex_grow',
            [
                'label' => __('Dropdown Grow (Fill Space)', 'hello-elementor-child'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => __('Yes', 'hello-elementor-child'),
                'label_off' => __('No', 'hello-elementor-child'),
                'return_value' => 'yes',
                'default' => 'no',
                'tablet_default' => 'no',
                'mobile_default' => 'yes',
                'selectors' => [
                    '{{WRAPPER}} .eh-search-category-wrap' => 'flex: 1 1 auto;',
                ],
                'condition' => [
                    'category_width[size]!' => '',
                ],
            ]
        );

        $this->end_controls_section();

        // Style Section - Search Button
        $this->start_controls_section(
            'button_style_section',
            [
                'label' => __('Search Button', 'hello-elementor-child'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'button_background',
            [
                'label' => __('Background Color', 'hello-elementor-child'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#2563eb',
                'selectors' => [
                    '{{WRAPPER}} .eh-search-submit' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'button_color',
            [
                'label' => __('Text Color', 'hello-elementor-child'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#ffffff',
                'selectors' => [
                    '{{WRAPPER}} .eh-search-submit' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .eh-search-submit svg' => 'stroke: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'button_hover_background',
            [
                'label' => __('Hover Background', 'hello-elementor-child'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#1d4ed8',
                'selectors' => [
                    '{{WRAPPER}} .eh-search-submit:hover' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'button_typography',
                'label' => __('Typography', 'hello-elementor-child'),
                'selector' => '{{WRAPPER}} .eh-search-submit',
                'default' => [
                    'font_size' => [
                        'unit' => 'px',
                        'size' => 14,
                    ],
                    'font_weight' => '500',
                ],
            ]
        );

        $this->add_responsive_control(
            'button_width',
            [
                'label' => __('Button Width', 'hello-elementor-child'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px', '%'],
                'range' => [
                    'px' => [
                        'min' => 80,
                        'max' => 300,
                        'step' => 10,
                    ],
                    '%' => [
                        'min' => 10,
                        'max' => 100,
                        'step' => 1,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 120,
                ],
                'tablet_default' => [
                    'size' => 100,
                ],
                'mobile_default' => [
                    'unit' => '%',
                    'size' => 100,
                ],
                'selectors' => [
                    '{{WRAPPER}} .eh-search-submit' => 'width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'button_flex_grow',
            [
                'label' => __('Button Grow (Fill Space)', 'hello-elementor-child'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => __('Yes', 'hello-elementor-child'),
                'label_off' => __('No', 'hello-elementor-child'),
                'return_value' => 'yes',
                'default' => 'no',
                'tablet_default' => 'no',
                'mobile_default' => 'yes',
                'selectors' => [
                    '{{WRAPPER}} .eh-search-submit' => 'flex: 1 1 auto;',
                ],
            ]
        );

        $this->add_responsive_control(
            'button_padding',
            [
                'label' => __('Button Padding', 'hello-elementor-child'),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px'],
                'default' => [
                    'top' => 12,
                    'right' => 20,
                    'bottom' => 12,
                    'left' => 20,
                    'unit' => 'px',
                ],
                'tablet_default' => [
                    'top' => 10,
                    'right' => 16,
                    'bottom' => 10,
                    'left' => 16,
                ],
                'mobile_default' => [
                    'top' => 8,
                    'right' => 14,
                    'bottom' => 8,
                    'left' => 14,
                ],
                'selectors' => [
                    '{{WRAPPER}} .eh-search-submit' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'button_border_radius',
            [
                'label' => __('Border Radius', 'hello-elementor-child'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 30,
                        'step' => 1,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 8,
                ],
                'selectors' => [
                    '{{WRAPPER}} .eh-search-submit' => 'border-radius: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style Section - Spacing
        $this->start_controls_section(
            'spacing_style_section',
            [
                'label' => __('Spacing', 'hello-elementor-child'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'input_gap',
            [
                'label' => __('Input Gap', 'hello-elementor-child'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 30,
                        'step' => 1,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 10,
                ],
                'tablet_default' => [
                    'size' => 8,
                ],
                'mobile_default' => [
                    'size' => 6,
                ],
                'selectors' => [
                    '{{WRAPPER}} .eh-search-bar-form' => 'gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'inner_gap',
            [
                'label' => __('Inner Input Gap', 'hello-elementor-child'),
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
                    'size' => 10,
                ],
                'tablet_default' => [
                    'size' => 8,
                ],
                'mobile_default' => [
                    'size' => 6,
                ],
                'selectors' => [
                    '{{WRAPPER}} .eh-search-bar-inner' => 'gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'form_layout',
            [
                'label' => __('Form Layout', 'hello-elementor-child'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'row',
                'tablet_default' => 'row',
                'mobile_default' => 'column',
                'options' => [
                    'row' => __('Horizontal', 'hello-elementor-child'),
                    'column' => __('Vertical (Stacked)', 'hello-elementor-child'),
                    'row-reverse' => __('Horizontal Reverse', 'hello-elementor-child'),
                ],
                'selectors' => [
                    '{{WRAPPER}} .eh-search-bar-form' => 'flex-direction: {{VALUE}};',
                ],
                'separator' => 'before',
            ]
        );

        $this->add_responsive_control(
            'form_wrap',
            [
                'label' => __('Allow Wrapping', 'hello-elementor-child'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'nowrap',
                'tablet_default' => 'wrap',
                'mobile_default' => 'wrap',
                'options' => [
                    'nowrap' => __('No Wrap', 'hello-elementor-child'),
                    'wrap' => __('Wrap', 'hello-elementor-child'),
                ],
                'selectors' => [
                    '{{WRAPPER}} .eh-search-bar-form' => 'flex-wrap: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'inner_layout',
            [
                'label' => __('Inner Layout', 'hello-elementor-child'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'row',
                'tablet_default' => 'row',
                'mobile_default' => 'column',
                'options' => [
                    'row' => __('Horizontal', 'hello-elementor-child'),
                    'column' => __('Vertical (Stacked)', 'hello-elementor-child'),
                ],
                'selectors' => [
                    '{{WRAPPER}} .eh-search-bar-inner' => 'flex-direction: {{VALUE}};',
                ],
                'separator' => 'before',
            ]
        );

        $this->end_controls_section();
    }

    /**
     * Render widget
     */
    protected function render() {
        $settings = $this->get_settings_for_display();
        
        if (!function_exists('wpbdp')) {
            echo '<p>' . esc_html__('Business Directory Plugin is required for this search bar.', 'hello-elementor-child') . '</p>';
            return;
        }

        $current_category = isset($_GET['eh_category']) ? sanitize_text_field(wp_unslash($_GET['eh_category'])) : '';
        $current_keyword  = isset($_GET['kw']) ? sanitize_text_field(wp_unslash($_GET['kw'])) : '';

        $search_url = wpbdp_url('search');
        
        $placeholder = !empty($settings['placeholder_text']) ? $settings['placeholder_text'] : __('Search for websites, tools, courses...', 'hello-elementor-child');
        $category_label = !empty($settings['category_label']) ? $settings['category_label'] : __('All Categories', 'hello-elementor-child');
        $button_text = !empty($settings['button_text']) ? $settings['button_text'] : __('Search', 'hello-elementor-child');
        $show_icon = $settings['show_icon'] === 'yes';
        $show_h_sep = $settings['show_horizontal_separator'] === 'yes';
        $h_sep_color = !empty($settings['horizontal_separator_color']) ? $settings['horizontal_separator_color'] : '#e5e7eb';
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

                <div class="eh-search-bar-inner <?php echo $show_h_sep ? 'eh-has-separators' : ''; ?>">
                    <div class="eh-search-input-wrap">
                        <?php if ($show_icon) : ?>
                        <svg class="eh-search-icon-input" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8"></circle>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                        </svg>
                        <?php endif; ?>
                        <input type="text" name="kw" class="eh-search-input" placeholder="<?php echo esc_attr($placeholder); ?>" value="<?php echo esc_attr($current_keyword); ?>" />
                    </div>

                    <div class="eh-search-divider<?php echo $show_h_sep ? ' eh-horizontal' : ''; ?>"></div>

                    <div class="eh-search-category-wrap">
                        <select name="eh_category" class="eh-search-category">
                            <?php eh_render_wpbdp_category_select_options($current_category, $category_label); ?>
                        </select>
                    </div>
                </div>

                <button type="submit" class="eh-search-submit">
                    <?php if ($show_icon) : ?>
                    <svg class="eh-search-icon-btn" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                    <?php endif; ?>
                    <span><?php echo esc_html($button_text); ?></span>
                </button>
            </form>
        </div>
        
        <?php if ($show_h_sep) : ?>
        <style>
            .eh-search-bar-inner.eh-has-separators {
                position: relative;
            }
            .eh-search-bar-inner.eh-has-separators .eh-search-divider.eh-horizontal {
                width: 100%;
                height: 1px;
                background-color: <?php echo esc_attr($h_sep_color); ?>;
                margin: 8px 0;
            }
            .eh-search-bar-inner.eh-has-separators .eh-search-input-wrap {
                position: relative;
            }
            .eh-search-bar-inner.eh-has-separators .eh-search-category-wrap {
                position: relative;
            }
        </style>
        <?php endif; ?>
        <?php
    }
}
