<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;

class Elementor_Newspapers_Advanced_Slider_Widget extends Widget_Base {
		
	public function get_name() {
		return 'eh-newspapers-advanced-slider';
	}

	public function get_title() {
		return esc_html__( 'Newspapers Advanced Slider', 'hello-elementor-child' );
	}

	public function get_icon() {
		return 'eicon-media-carousel';
	}

	public function get_categories() {
		return [ 'basic' ];
	}

	public function get_keywords() {
		return [ 'newspaper', 'slider', 'carousel', 'press', 'review' ];
	}
	
	public function get_script_depends() {
		return [ 'swiper' ];
	}

	protected function register_controls() {
		// Content Section
		$this->start_controls_section(
			'section_content',
			[
				'label' => esc_html__( 'Content', 'hello-elementor-child' ),
			]
		);

		$this->add_control(
			'background_source',
			[
				'label' => esc_html__( 'Background Source', 'hello-elementor-child' ),
				'type' => Controls_Manager::SELECT,
				'default' => 'featured_image',
				'options' => [
					'featured_image' => esc_html__( 'Featured Image', 'hello-elementor-child' ),
					'random_upload' => esc_html__( 'Random Uploaded Image', 'hello-elementor-child' ),
				],
			]
		);

		$this->add_control(
			'random_images',
			[
				'label' => esc_html__( 'Random Background Images', 'hello-elementor-child' ),
				'type' => Controls_Manager::GALLERY,
				'dynamic' => [
					'active' => true,
				],
				'condition' => [
					'background_source' => 'random_upload',
				],
			]
		);

		$this->add_control(
			'posts_per_page',
			[
				'label' => esc_html__( 'Number of Slides', 'hello-elementor-child' ),
				'type' => Controls_Manager::NUMBER,
				'default' => 3,
				'min' => 1,
				'max' => 20,
			]
		);

		$this->add_control(
			'show_read_more',
			[
				'label' => esc_html__( 'Show Read More Button', 'hello-elementor-child' ),
				'type' => Controls_Manager::SWITCHER,
				'default' => 'yes',
			]
		);

		$this->end_controls_section();

		// Slider Settings
		$this->start_controls_section(
			'section_slider_settings',
			[
				'label' => esc_html__( 'Slider Settings', 'hello-elementor-child' ),
			]
		);

		$this->add_control(
			'autoplay',
			[
				'label' => esc_html__( 'Autoplay', 'hello-elementor-child' ),
				'type' => Controls_Manager::SWITCHER,
				'default' => 'yes',
			]
		);

		$this->add_control(
			'autoplay_speed',
			[
				'label' => esc_html__( 'Autoplay Speed (ms)', 'hello-elementor-child' ),
				'type' => Controls_Manager::NUMBER,
				'default' => 5000,
				'min' => 1000,
				'max' => 10000,
				'step' => 500,
				'condition' => [
					'autoplay' => 'yes',
				],
			]
		);

		$this->add_control(
			'show_navigation',
			[
				'label' => esc_html__( 'Show Navigation Arrows', 'hello-elementor-child' ),
				'type' => Controls_Manager::SWITCHER,
				'default' => 'yes',
			]
		);

		$this->add_control(
			'show_pagination',
			[
				'label' => esc_html__( 'Show Pagination Dots', 'hello-elementor-child' ),
				'type' => Controls_Manager::SWITCHER,
				'default' => 'yes',
			]
		);

		$this->add_control(
			'loop',
			[
				'label' => esc_html__( 'Loop', 'hello-elementor-child' ),
				'type' => Controls_Manager::SWITCHER,
				'default' => 'yes',
			]
		);

		$this->end_controls_section();

		// Layout Section
		$this->start_controls_section(
			'section_layout',
			[
				'label' => esc_html__( 'Layout', 'hello-elementor-child' ),
				'tab' => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'slider_height',
			[
				'label' => esc_html__( 'Slider Height', 'hello-elementor-child' ),
				'type' => Controls_Manager::SLIDER,
				'range' => [
					'px' => [
						'min' => 200,
						'max' => 800,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .eh-newspapers-slider .swiper-slide' => 'height: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'content_width',
			[
				'label' => esc_html__( 'Content Width', 'hello-elementor-child' ),
				'type' => Controls_Manager::SLIDER,
				'range' => [
					'px' => [
						'min' => 300,
						'max' => 1200,
					],
					'%' => [
						'min' => 30,
						'max' => 100,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .eh-newspaper-slide-content' => 'max-width: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'content_padding',
			[
				'label' => esc_html__( 'Content Padding', 'hello-elementor-child' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],
				'selectors' => [
					'{{WRAPPER}} .eh-newspaper-slide-content' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'content_position',
			[
				'label' => esc_html__( 'Content Position', 'hello-elementor-child' ),
				'type' => Controls_Manager::CHOOSE,
				'options' => [
					'flex-start' => [
						'title' => esc_html__( 'Left', 'hello-elementor-child' ),
						'icon' => 'eicon-text-align-left',
					],
					'center' => [
						'title' => esc_html__( 'Center', 'hello-elementor-child' ),
						'icon' => 'eicon-text-align-center',
					],
					'flex-end' => [
						'title' => esc_html__( 'Right', 'hello-elementor-child' ),
						'icon' => 'eicon-text-align-right',
					],
				],
				'default' => 'flex-start',
				'tablet_default' => 'center',
				'mobile_default' => 'center',
				'selectors' => [
					'{{WRAPPER}} .eh-newspapers-slider .swiper-slide' => 'justify-content: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'text_alignment',
			[
				'label' => esc_html__( 'Text Alignment', 'hello-elementor-child' ),
				'type' => Controls_Manager::CHOOSE,
				'options' => [
					'left' => [
						'title' => esc_html__( 'Left', 'hello-elementor-child' ),
						'icon' => 'eicon-text-align-left',
					],
					'center' => [
						'title' => esc_html__( 'Center', 'hello-elementor-child' ),
						'icon' => 'eicon-text-align-center',
					],
					'right' => [
						'title' => esc_html__( 'Right', 'hello-elementor-child' ),
						'icon' => 'eicon-text-align-right',
					],
				],
				'default' => 'left',
				'tablet_default' => 'center',
				'mobile_default' => 'center',
				'selectors' => [
					'{{WRAPPER}} .eh-newspaper-slide-content' => 'text-align: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'content_vertical_position',
			[
				'label' => esc_html__( 'Vertical Position', 'hello-elementor-child' ),
				'type' => Controls_Manager::CHOOSE,
				'options' => [
					'flex-start' => [
						'title' => esc_html__( 'Top', 'hello-elementor-child' ),
						'icon' => 'eicon-v-align-top',
					],
					'center' => [
						'title' => esc_html__( 'Middle', 'hello-elementor-child' ),
						'icon' => 'eicon-v-align-middle',
					],
					'flex-end' => [
						'title' => esc_html__( 'Bottom', 'hello-elementor-child' ),
						'icon' => 'eicon-v-align-bottom',
					],
				],
				'default' => 'center',
				'selectors' => [
					'{{WRAPPER}} .eh-newspapers-slider .swiper-slide' => 'align-items: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();

		// Background Overlay
		$this->start_controls_section(
			'section_background_overlay',
			[
				'label' => esc_html__( 'Background Overlay', 'hello-elementor-child' ),
				'tab' => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name' => 'overlay_background',
				'label' => esc_html__( 'Overlay', 'hello-elementor-child' ),
				'types' => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .eh-newspaper-slide-overlay',
			]
		);

		$this->add_control(
			'overlay_opacity',
			[
				'label' => esc_html__( 'Overlay Opacity', 'hello-elementor-child' ),
				'type' => Controls_Manager::SLIDER,
				'range' => [
					'px' => [
						'min' => 0,
						'max' => 1,
						'step' => 0.1,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .eh-newspaper-slide-overlay' => 'opacity: {{SIZE}};',
				],
			]
		);

		$this->end_controls_section();

		// Title Style
		$this->start_controls_section(
			'section_title_style',
			[
				'label' => esc_html__( 'Title', 'hello-elementor-child' ),
				'tab' => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'title_color',
			[
				'label' => esc_html__( 'Color', 'hello-elementor-child' ),
				'type' => Controls_Manager::COLOR,
				'default' => '#ffffff',
				'selectors' => [
					'{{WRAPPER}} .eh-newspaper-slide-title' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'title_typography',
				'selector' => '{{WRAPPER}} .eh-newspaper-slide-title',
			]
		);

		$this->add_responsive_control(
			'title_margin',
			[
				'label' => esc_html__( 'Margin', 'hello-elementor-child' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],
				'selectors' => [
					'{{WRAPPER}} .eh-newspaper-slide-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();

		// Press Review Button Style
		$this->start_controls_section(
			'section_press_review_style',
			[
				'label' => esc_html__( 'Press Review Button', 'hello-elementor-child' ),
				'tab' => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'press_review_text',
			[
				'label' => esc_html__( 'Button Text', 'hello-elementor-child' ),
				'type' => Controls_Manager::TEXT,
				'default' => esc_html__( 'Press Review', 'hello-elementor-child' ),
			]
		);

		$this->add_control(
			'press_review_color',
			[
				'label' => esc_html__( 'Text Color', 'hello-elementor-child' ),
				'type' => Controls_Manager::COLOR,
				'default' => '#ffffff',
				'selectors' => [
					'{{WRAPPER}} .eh-press-review-btn' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name' => 'press_review_background',
				'label' => esc_html__( 'Background', 'hello-elementor-child' ),
				'types' => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .eh-press-review-btn',
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'press_review_border',
				'selector' => '{{WRAPPER}} .eh-press-review-btn',
			]
		);

		$this->add_responsive_control(
			'press_review_border_radius',
			[
				'label' => esc_html__( 'Border Radius', 'hello-elementor-child' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors' => [
					'{{WRAPPER}} .eh-press-review-btn' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'press_review_typography',
				'selector' => '{{WRAPPER}} .eh-press-review-btn',
			]
		);

		$this->add_responsive_control(
			'press_review_padding',
			[
				'label' => esc_html__( 'Padding', 'hello-elementor-child' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],
				'selectors' => [
					'{{WRAPPER}} .eh-press-review-btn' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'press_review_margin',
			[
				'label' => esc_html__( 'Margin', 'hello-elementor-child' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],
				'selectors' => [
					'{{WRAPPER}} .eh-press-review-btn' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();

		// Read More Button Style
		$this->start_controls_section(
			'section_read_more_style',
			[
				'label' => esc_html__( 'Read More Button', 'hello-elementor-child' ),
				'tab' => Controls_Manager::TAB_STYLE,
				'condition' => [
					'show_read_more' => 'yes',
				],
			]
		);

		$this->add_control(
			'read_more_text',
			[
				'label' => esc_html__( 'Button Text', 'hello-elementor-child' ),
				'type' => Controls_Manager::TEXT,
				'default' => esc_html__( 'Read More', 'hello-elementor-child' ),
			]
		);

		$this->add_control(
			'read_more_color',
			[
				'label' => esc_html__( 'Text Color', 'hello-elementor-child' ),
				'type' => Controls_Manager::COLOR,
				'default' => '#ffffff',
				'selectors' => [
					'{{WRAPPER}} .eh-read-more-btn' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name' => 'read_more_background',
				'label' => esc_html__( 'Background', 'hello-elementor-child' ),
				'types' => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .eh-read-more-btn',
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'read_more_border',
				'selector' => '{{WRAPPER}} .eh-read-more-btn',
			]
		);

		$this->add_responsive_control(
			'read_more_border_radius',
			[
				'label' => esc_html__( 'Border Radius', 'hello-elementor-child' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors' => [
					'{{WRAPPER}} .eh-read-more-btn' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'read_more_typography',
				'selector' => '{{WRAPPER}} .eh-read-more-btn',
			]
		);

		$this->add_responsive_control(
			'read_more_padding',
			[
				'label' => esc_html__( 'Padding', 'hello-elementor-child' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],
				'selectors' => [
					'{{WRAPPER}} .eh-read-more-btn' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'read_more_margin',
			[
				'label' => esc_html__( 'Margin', 'hello-elementor-child' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],
				'selectors' => [
					'{{WRAPPER}} .eh-read-more-btn' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();

		// Navigation Arrows Style
		$this->start_controls_section(
			'section_navigation_style',
			[
				'label' => esc_html__( 'Navigation Arrows', 'hello-elementor-child' ),
				'tab' => Controls_Manager::TAB_STYLE,
				'condition' => [
					'show_navigation' => 'yes',
				],
			]
		);

		$this->add_control(
			'navigation_color',
			[
				'label' => esc_html__( 'Arrow Color', 'hello-elementor-child' ),
				'type' => Controls_Manager::COLOR,
				'default' => '#ffffff',
				'selectors' => [
					'{{WRAPPER}} .swiper-button-next, {{WRAPPER}} .swiper-button-prev' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'navigation_background',
			[
				'label' => esc_html__( 'Background Color', 'hello-elementor-child' ),
				'type' => Controls_Manager::COLOR,
				'default' => 'rgba(0,0,0,0.5)',
				'selectors' => [
					'{{WRAPPER}} .swiper-button-next, {{WRAPPER}} .swiper-button-prev' => 'background-color: {{VALUE}}',
				],
			]
		);

		$this->add_responsive_control(
			'navigation_size',
			[
				'label' => esc_html__( 'Size', 'hello-elementor-child' ),
				'type' => Controls_Manager::SLIDER,
				'range' => [
					'px' => [
						'min' => 20,
						'max' => 80,
					],
				],
				'default' => [
					'size' => 40,
				],
				'tablet_default' => [
					'size' => 36,
				],
				'mobile_default' => [
					'size' => 32,
				],
				'selectors' => [
					'{{WRAPPER}} .swiper-button-next, {{WRAPPER}} .swiper-button-prev' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'navigation_border_radius',
			[
				'label' => esc_html__( 'Border Radius', 'hello-elementor-child' ),
				'type' => Controls_Manager::SLIDER,
				'range' => [
					'px' => [
						'min' => 0,
						'max' => 50,
					],
				],
				'default' => [
					'size' => 4,
				],
				'selectors' => [
					'{{WRAPPER}} .swiper-button-next, {{WRAPPER}} .swiper-button-prev' => 'border-radius: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'navigation_border_color',
			[
				'label' => esc_html__( 'Border Color', 'hello-elementor-child' ),
				'type' => Controls_Manager::COLOR,
				'default' => 'rgba(255,255,255,0.3)',
				'selectors' => [
					'{{WRAPPER}} .swiper-button-next, {{WRAPPER}} .swiper-button-prev' => 'border: 1px solid {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'navigation_border_width',
			[
				'label' => esc_html__( 'Border Width', 'hello-elementor-child' ),
				'type' => Controls_Manager::SLIDER,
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
					'{{WRAPPER}} .swiper-button-next, {{WRAPPER}} .swiper-button-prev' => 'border-width: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name' => 'navigation_box_shadow',
				'label' => esc_html__( 'Box Shadow', 'hello-elementor-child' ),
				'selector' => '{{WRAPPER}} .swiper-button-next, {{WRAPPER}} .swiper-button-prev',
				'default' => [
					'horizontal' => 0,
					'vertical' => 2,
					'blur' => 8,
					'spread' => 0,
					'color' => 'rgba(0,0,0,0.3)',
				],
			]
		);

		$this->add_control(
			'navigation_hover_color',
			[
				'label' => esc_html__( 'Hover Arrow Color', 'hello-elementor-child' ),
				'type' => Controls_Manager::COLOR,
				'default' => '#ffffff',
				'selectors' => [
					'{{WRAPPER}} .swiper-button-next:hover, {{WRAPPER}} .swiper-button-prev:hover' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'navigation_hover_background',
			[
				'label' => esc_html__( 'Hover Background', 'hello-elementor-child' ),
				'type' => Controls_Manager::COLOR,
				'default' => 'rgba(0,0,0,0.7)',
				'selectors' => [
					'{{WRAPPER}} .swiper-button-next:hover, {{WRAPPER}} .swiper-button-prev:hover' => 'background-color: {{VALUE}}',
				],
			]
		);

		$this->add_responsive_control(
			'navigation_icon_size',
			[
				'label' => esc_html__( 'Icon Size', 'hello-elementor-child' ),
				'type' => Controls_Manager::SLIDER,
				'size_units' => ['px'],
				'range' => [
					'px' => [
						'min' => 10,
						'max' => 40,
						'step' => 1,
					],
				],
				'default' => [
					'unit' => 'px',
					'size' => 16,
				],
				'tablet_default' => [
					'size' => 14,
				],
				'mobile_default' => [
					'size' => 12,
				],
				'selectors' => [
					'{{WRAPPER}} .swiper-button-next:after, {{WRAPPER}} .swiper-button-prev:after' => 'font-size: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'navigation_position',
			[
				'label' => esc_html__( 'Arrow Position', 'hello-elementor-child' ),
				'type' => Controls_Manager::SELECT,
				'default' => 'sides',
				'options' => [
					'sides' => esc_html__( 'Left & Right Sides', 'hello-elementor-child' ),
					'top' => esc_html__( 'Top Right', 'hello-elementor-child' ),
					'top_absolute' => esc_html__( 'Top Absolute (Overlay)', 'hello-elementor-child' ),
					'bottom' => esc_html__( 'Bottom Center', 'hello-elementor-child' ),
				],
			]
		);

		$this->add_responsive_control(
			'navigation_offset',
			[
				'label' => esc_html__( 'Position Offset', 'hello-elementor-child' ),
				'type' => Controls_Manager::SLIDER,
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
					'{{WRAPPER}} .swiper-button-prev' => 'left: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .swiper-button-next' => 'right: {{SIZE}}{{UNIT}};',
				],
				'condition' => [
					'navigation_position' => ['sides', 'top_absolute'],
				],
			]
		);

		$this->add_responsive_control(
			'navigation_vertical_offset',
			[
				'label' => esc_html__( 'Vertical Position', 'hello-elementor-child' ),
				'type' => Controls_Manager::SLIDER,
				'size_units' => ['px', '%'],
				'range' => [
					'px' => [
						'min' => -100,
						'max' => 100,
						'step' => 1,
					],
					'%' => [
						'min' => -50,
						'max' => 50,
						'step' => 1,
					],
				],
				'default' => [
					'unit' => '%',
					'size' => 50,
				],
				'selectors' => [
					'{{WRAPPER}} .swiper-button-next, {{WRAPPER}} .swiper-button-prev' => 'top: {{SIZE}}{{UNIT}}; transform: translateY(-50%);',
				],
				'condition' => [
					'navigation_position' => ['sides', 'top_absolute'],
				],
			]
		);

		$this->end_controls_section();

		// Pagination Style
		$this->start_controls_section(
			'section_pagination_style',
			[
				'label' => esc_html__( 'Pagination Dots', 'hello-elementor-child' ),
				'tab' => Controls_Manager::TAB_STYLE,
				'condition' => [
					'show_pagination' => 'yes',
				],
			]
		);

		$this->add_control(
			'pagination_color',
			[
				'label' => esc_html__( 'Dot Color', 'hello-elementor-child' ),
				'type' => Controls_Manager::COLOR,
				'default' => '#ffffff',
				'selectors' => [
					'{{WRAPPER}} .swiper-pagination-bullet' => 'background-color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'pagination_active_color',
			[
				'label' => esc_html__( 'Active Dot Color', 'hello-elementor-child' ),
				'type' => Controls_Manager::COLOR,
				'default' => '#0073aa',
				'selectors' => [
					'{{WRAPPER}} .swiper-pagination-bullet-active' => 'background-color: {{VALUE}}',
				],
			]
		);

		$this->add_responsive_control(
			'pagination_size',
			[
				'label' => esc_html__( 'Dot Size', 'hello-elementor-child' ),
				'type' => Controls_Manager::SLIDER,
				'range' => [
					'px' => [
						'min' => 5,
						'max' => 20,
					],
				],
				'default' => [
					'size' => 10,
				],
				'tablet_default' => [
					'size' => 8,
				],
				'mobile_default' => [
					'size' => 6,
				],
				'selectors' => [
					'{{WRAPPER}} .swiper-pagination-bullet' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		
		$args = [
			'post_type' => 'newspapers',
			'post_status' => 'publish',
			'posts_per_page' => $settings['posts_per_page'],
			'orderby' => 'date',
			'order' => 'DESC',
		];

		$newspapers_query = new \WP_Query($args);
		
		if (!$newspapers_query->have_posts()) {
			echo '<p>' . esc_html__('No newspapers found.', 'hello-elementor-child') . '</p>';
			return;
		}

		$slider_id = 'eh-newspaper-slider-' . $this->get_id();
		$random_images = [];
		$nav_position = !empty($settings['navigation_position']) ? $settings['navigation_position'] : 'sides';
		
		if ($settings['background_source'] === 'random_upload' && !empty($settings['random_images'])) {
			foreach ($settings['random_images'] as $image) {
				$random_images[] = $image['url'];
			}
		}
		?>

		<div class="eh-newspapers-slider-wrapper eh-nav-<?php echo esc_attr($nav_position); ?>">
			<div class="swiper eh-newspapers-slider" id="<?php echo esc_attr($slider_id); ?>">
				<div class="swiper-wrapper">
					<?php 
					$slide_index = 0;
					while ($newspapers_query->have_posts()) : 
						$newspapers_query->the_post();
						$press_review_link = get_post_meta(get_the_ID(), '_eh_press_review_link', true);
						$background_image = '';
						
						if ($settings['background_source'] === 'featured_image' && has_post_thumbnail()) {
							$background_image = get_the_post_thumbnail_url(get_the_ID(), 'large');
						} elseif ($settings['background_source'] === 'random_upload' && !empty($random_images)) {
							$random_index = $slide_index % count($random_images);
							$background_image = $random_images[$random_index];
						}
					?>
					<div class="swiper-slide" style="<?php echo $background_image ? 'background-image: url(' . esc_url($background_image) . '); background-size: cover; background-position: center;' : ''; ?>">
						<div class="eh-newspaper-slide-overlay"></div>
						<div class="eh-newspaper-slide-content">
							<?php if ($press_review_link) : ?>
								<a href="<?php echo esc_url($press_review_link); ?>" class="eh-press-review-btn" target="_blank">
									<?php echo esc_html($settings['press_review_text']); ?>
								</a>
							<?php endif; ?>
							
							<h2 class="eh-newspaper-slide-title"><?php the_title(); ?></h2>
						</div>
					</div>
					<?php 
					$slide_index++;
					endwhile; 
					wp_reset_postdata(); 
					?>
				</div>
				
				<?php if ($settings['show_navigation'] === 'yes' && ($nav_position === 'top' || $nav_position === 'bottom')) : ?>
					<div class="eh-nav-wrapper eh-nav-<?php echo esc_attr($nav_position); ?>">
						<div class="swiper-button-prev"></div>
						<div class="swiper-button-next"></div>
					</div>
				<?php elseif ($settings['show_navigation'] === 'yes') : ?>
					<div class="swiper-button-next"></div>
					<div class="swiper-button-prev"></div>
				<?php endif; ?>
				
				<?php if ($settings['show_pagination'] === 'yes') : ?>
					<div class="swiper-pagination"></div>
				<?php endif; ?>
			</div>
		</div>

		<script>
		document.addEventListener('DOMContentLoaded', function() {
			if (typeof Swiper !== 'undefined') {
				new Swiper('#<?php echo esc_js($slider_id); ?>', {
					autoplay: <?php echo $settings['autoplay'] === 'yes' ? '{ delay: ' . intval($settings['autoplay_speed']) . ' }' : 'false'; ?>,
					navigation: <?php echo $settings['show_navigation'] === 'yes' ? '{ nextEl: ".swiper-button-next", prevEl: ".swiper-button-prev" }' : 'false'; ?>,
					pagination: <?php echo $settings['show_pagination'] === 'yes' ? '{ el: "#' . esc_js($slider_id) . ' .swiper-pagination", clickable: true }' : 'false'; ?>,
					loop: <?php echo $settings['loop'] === 'yes' ? 'true' : 'false'; ?>,
					effect: 'slide',
				});
			}
		});
		</script>

		<style>
		.eh-newspapers-slider-wrapper {
			position: relative;
			width: 100%;
		}
		
		/* Navigation Position Styles */
		.eh-newspapers-slider-wrapper.eh-nav-top_absolute .swiper-button-next,
		.eh-newspapers-slider-wrapper.eh-nav-top_absolute .swiper-button-prev {
			position: absolute;
			top: 20px;
			z-index: 10;
		}
		
		.eh-newspapers-slider-wrapper.eh-nav-top_absolute .swiper-button-prev {
			left: auto;
			right: 70px;
		}
		
		.eh-newspapers-slider-wrapper.eh-nav-top_absolute .swiper-button-next {
			right: 20px;
		}
		
		.eh-newspapers-slider-wrapper.eh-nav-top .swiper-button-next,
		.eh-newspapers-slider-wrapper.eh-nav-top .swiper-button-prev {
			position: relative;
			top: auto;
			left: auto;
			right: auto;
			transform: none;
			display: inline-flex;
			margin: 0 5px;
		}
		
		.eh-newspapers-slider-wrapper.eh-nav-bottom {
			display: flex;
			flex-direction: column;
		}
		
		.eh-newspapers-slider-wrapper.eh-nav-bottom .swiper-button-next,
		.eh-newspapers-slider-wrapper.eh-nav-bottom .swiper-button-prev {
			position: relative;
			top: auto;
			left: auto;
			right: auto;
			transform: none;
			display: inline-flex;
			margin: 10px 5px;
		}
		
		/* Navigation Wrapper Styles */
		.eh-nav-wrapper {
			display: flex;
			align-items: center;
			gap: 10px;
		}
		
		.eh-nav-wrapper.eh-nav-top {
			position: absolute;
			top: 20px;
			right: 20px;
			z-index: 10;
		}
		
		.eh-nav-wrapper.eh-nav-bottom {
			justify-content: center;
			margin-top: 15px;
		}
		
		.eh-newspapers-slider .swiper-slide {
			display: flex;
			position: relative;
			background-size: cover;
			background-position: center;
		}
		
		.eh-newspaper-slide-overlay {
			position: absolute;
			top: 0;
			left: 0;
			right: 0;
			bottom: 0;
			background: rgba(0, 0, 0, 0.5);
			z-index: 1;
		}
		
		.eh-newspaper-slide-content {
			position: relative;
			z-index: 2;
			display: flex;
			flex-direction: column;
			align-items: flex-start;
			justify-content: center;
			max-width: 600px;
		}
		
		.eh-newspaper-slide-title {
			margin: 0 0 20px 0;
			font-weight: bold;
			line-height: 1.2;
		}
		
		.eh-newspaper-buttons {
			display: flex;
			gap: 15px;
			flex-wrap: wrap;
		}
		
		.eh-press-review-btn,
		.eh-read-more-btn {
			display: inline-block;
			text-decoration: none;
			font-weight: 600;
			text-transform: uppercase;
			letter-spacing: 0.5px;
			transition: all 0.3s ease;
			border: none;
			cursor: pointer;
		}
		
		.eh-press-review-btn:hover,
		.eh-read-more-btn:hover {
			transform: translateY(-2px);
			box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
		}
		
		.swiper-button-next,
		.swiper-button-prev {
			display: flex;
			align-items: center;
			justify-content: center;
			cursor: pointer;
			transition: all 0.3s ease;
		}
		
		.swiper-button-next:hover,
		.swiper-button-prev:hover {
			transform: scale(1.1);
		}
		
		.swiper-pagination-bullet {
			opacity: 0.7;
			transition: all 0.3s ease;
		}
		
		.swiper-pagination-bullet:hover {
			opacity: 1;
		}
		</style>
		<?php
	}
}
