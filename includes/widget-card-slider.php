<?php
if (!defined('ABSPATH')) {
	exit; // Exit if accessed directly.
}

use Elementor\Controls_Manager;
use Elementor\Repeater;
use Elementor\Modules\NestedElements\Base\Widget_Nested_Base;
use Elementor\Control_Nested_Repeater;

/**
 * Card Slider Widget class
 */
class Card_Slider_Widget extends Widget_Nested_Base
{

	/**
	 * Get widget name
	 */
	public function get_name()
	{
		return 'card-slider-widget';
	}

	/**
	 * Get widget title
	 */
	public function get_title()
	{
		return esc_html__('Responsive Container Slider', 'card-slider-addon');
	}

	/**
	 * Get widget icon
	 */
	public function get_icon()
	{
		return 'eicon-slides';
	}

	/**
	 * Get widget categories
	 */
	public function get_categories()
	{
		return ['general'];
	}

	/**
	 * Get script dependencies
	 */
	public function get_script_depends()
	{
		return ['card-slider-frontend'];
	}

	/**
	 * Get style dependencies
	 */
	public function get_style_depends()
	{
		return ['card-slider-frontend'];
	}

	/**
	 * Get default children elements
	 */
	protected function get_default_children_elements()
	{
		return [
			[
				'elType' => 'container',
				'settings' => ['_title' => esc_html__('Slide #1', 'card-slider-addon')],
			],
			[
				'elType' => 'container',
				'settings' => ['_title' => esc_html__('Slide #2', 'card-slider-addon')],
			],
			[
				'elType' => 'container',
				'settings' => ['_title' => esc_html__('Slide #3', 'card-slider-addon')],
			],
		];
	}

	/**
	 * Get default repeater title setting key
	 */
	protected function get_default_repeater_title_setting_key()
	{
		return 'slide_title';
	}

	/**
	 * Get saved Elementor templates
	 */
	private function get_elementor_templates()
	{
		$args = [
			'post_type' => 'elementor_library',
			'posts_per_page' => -1,
			'post_status' => 'publish',
		];

		$templates = get_posts($args);
		$options = ['' => esc_html__('Select a template', 'card-slider-addon')];

		if (!empty($templates) && !is_wp_error($templates)) {
			foreach ($templates as $template) {
				$options[$template->ID] = $template->post_title;
			}
		}

		return $options;
	}

	/**
	 * Register controls
	 */
	protected function register_controls()
	{
		// --- CONTENT TAB ---

		// 1. Slides Repeater Section
		$this->start_controls_section(
			'section_slides',
			[
				'label' => esc_html__('Slides Content', 'card-slider-addon'),
				'tab' => Controls_Manager::TAB_CONTENT,
			]
		);

		$repeater = new Repeater();

		$repeater->add_control(
			'slide_title',
			[
				'label' => esc_html__('Slide Title', 'card-slider-addon'),
				'type' => Controls_Manager::TEXT,
				'default' => esc_html__('Slide Item', 'card-slider-addon'),
				'label_block' => true,
			]
		);

		$repeater->add_control(
			'slide_type',
			[
				'label' => esc_html__('Content Source', 'card-slider-addon'),
				'type' => Controls_Manager::SELECT,
				'default' => 'nested',
				'options' => [
					'nested' => esc_html__('Custom Container (Nested)', 'card-slider-addon'),
					'template' => esc_html__('Saved Template', 'card-slider-addon'),
				],
			]
		);

		$repeater->add_control(
			'template_id',
			[
				'label' => esc_html__('Select Template', 'card-slider-addon'),
				'type' => Controls_Manager::SELECT,
				'options' => $this->get_elementor_templates(),
				'condition' => [
					'slide_type' => 'template',
				],
			]
		);

		$this->add_control(
			'slides_repeater',
			[
				'label' => esc_html__('Slides', 'card-slider-addon'),
				'type' => Control_Nested_Repeater::CONTROL_TYPE,
				'fields' => $repeater->get_controls(),
				'default' => [
					['slide_title' => esc_html__('Slide 1', 'card-slider-addon'), 'slide_type' => 'nested'],
					['slide_title' => esc_html__('Slide 2', 'card-slider-addon'), 'slide_type' => 'nested'],
					['slide_title' => esc_html__('Slide 3', 'card-slider-addon'), 'slide_type' => 'nested'],
				],
				'title_field' => '{{{ slide_title }}}',
			]
		);

		$this->end_controls_section();

		// 2. Responsive Slider Mode Section
		$this->start_controls_section(
			'section_responsive_mode',
			[
				'label' => esc_html__('Slider Responsiveness', 'card-slider-addon'),
				'tab' => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'slider_enable_desktop',
			[
				'label' => esc_html__('Enable Slider on Desktop', 'card-slider-addon'),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__('Yes', 'card-slider-addon'),
				'label_off' => esc_html__('No', 'card-slider-addon'),
				'return_value' => 'yes',
				'default' => 'yes',
			]
		);

		$this->add_control(
			'slider_enable_tablet',
			[
				'label' => esc_html__('Enable Slider on Tablet', 'card-slider-addon'),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__('Yes', 'card-slider-addon'),
				'label_off' => esc_html__('No', 'card-slider-addon'),
				'return_value' => 'yes',
				'default' => 'yes',
			]
		);

		$this->add_control(
			'slider_enable_mobile',
			[
				'label' => esc_html__('Enable Slider on Mobile', 'card-slider-addon'),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__('Yes', 'card-slider-addon'),
				'label_off' => esc_html__('No', 'card-slider-addon'),
				'return_value' => 'yes',
				'default' => 'yes',
			]
		);

		$this->add_control(
			'custom_breakpoint_tablet',
			[
				'label' => esc_html__('Tablet Breakpoint (px)', 'card-slider-addon'),
				'type' => Controls_Manager::NUMBER,
				'min' => 320,
				'max' => 1400,
				'step' => 1,
				'default' => 1024,
				'description' => esc_html__('Width below which tablet settings apply.', 'card-slider-addon'),
			]
		);

		$this->add_control(
			'custom_breakpoint_mobile',
			[
				'label' => esc_html__('Mobile Breakpoint (px)', 'card-slider-addon'),
				'type' => Controls_Manager::NUMBER,
				'min' => 320,
				'max' => 1023,
				'step' => 1,
				'default' => 768,
				'description' => esc_html__('Width below which mobile settings apply.', 'card-slider-addon'),
			]
		);

		$this->end_controls_section();

		// 3. Marquee Settings Section
		$this->start_controls_section(
			'section_marquee',
			[
				'label' => esc_html__('Continuous Marquee', 'card-slider-addon'),
				'tab' => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'marquee_enable',
			[
				'label' => esc_html__('Enable Continuous Marquee', 'card-slider-addon'),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__('Yes', 'card-slider-addon'),
				'label_off' => esc_html__('No', 'card-slider-addon'),
				'return_value' => 'yes',
				'default' => 'no',
			]
		);

		$this->add_control(
			'marquee_speed',
			[
				'label' => esc_html__('Marquee Speed (ms)', 'card-slider-addon'),
				'type' => Controls_Manager::NUMBER,
				'min' => 500,
				'max' => 30000,
				'step' => 100,
				'default' => 5000,
				'description' => esc_html__('Time for slides to slide a complete width (smaller is faster).', 'card-slider-addon'),
				'condition' => [
					'marquee_enable' => 'yes',
				],
			]
		);

		$this->add_control(
			'marquee_direction',
			[
				'label' => esc_html__('Direction', 'card-slider-addon'),
				'type' => Controls_Manager::SELECT,
				'default' => 'left',
				'options' => [
					'left' => esc_html__('Left', 'card-slider-addon'),
					'right' => esc_html__('Right', 'card-slider-addon'),
				],
				'condition' => [
					'marquee_enable' => 'yes',
				],
			]
		);

		$this->add_control(
			'marquee_pause_hover',
			[
				'label' => esc_html__('Pause on Hover', 'card-slider-addon'),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__('Yes', 'card-slider-addon'),
				'label_off' => esc_html__('No', 'card-slider-addon'),
				'return_value' => 'yes',
				'default' => 'yes',
				'condition' => [
					'marquee_enable' => 'yes',
				],
			]
		);

		$this->add_control(
			'marquee_pause_interaction',
			[
				'label' => esc_html__('Pause on Interaction', 'card-slider-addon'),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__('Yes', 'card-slider-addon'),
				'label_off' => esc_html__('No', 'card-slider-addon'),
				'return_value' => 'yes',
				'default' => 'yes',
				'condition' => [
					'marquee_enable' => 'yes',
				],
			]
		);

		$this->end_controls_section();

		// 4. Slider Behaviour Settings Section (Non-Marquee)
		$this->start_controls_section(
			'section_slider_behaviour',
			[
				'label' => esc_html__('Slider Behaviour', 'card-slider-addon'),
				'tab' => Controls_Manager::TAB_CONTENT,
				'condition' => [
					'marquee_enable' => 'no',
				],
			]
		);

		$this->add_control(
			'autoplay',
			[
				'label' => esc_html__('Autoplay', 'card-slider-addon'),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__('Yes', 'card-slider-addon'),
				'label_off' => esc_html__('No', 'card-slider-addon'),
				'return_value' => 'yes',
				'default' => 'no',
			]
		);

		$this->add_control(
			'autoplay_speed',
			[
				'label' => esc_html__('Autoplay Speed (ms)', 'card-slider-addon'),
				'type' => Controls_Manager::NUMBER,
				'min' => 500,
				'max' => 15000,
				'step' => 100,
				'default' => 3000,
				'condition' => [
					'autoplay' => 'yes',
				],
			]
		);

		$this->add_control(
			'loop',
			[
				'label' => esc_html__('Infinite Loop', 'card-slider-addon'),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__('Yes', 'card-slider-addon'),
				'label_off' => esc_html__('No', 'card-slider-addon'),
				'return_value' => 'yes',
				'default' => 'yes',
			]
		);

		$this->add_control(
			'center_slides',
			[
				'label' => esc_html__('Center Slides', 'card-slider-addon'),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__('Yes', 'card-slider-addon'),
				'label_off' => esc_html__('No', 'card-slider-addon'),
				'return_value' => 'yes',
				'default' => 'no',
			]
		);

		$this->add_control(
			'rewind',
			[
				'label' => esc_html__('Rewind', 'card-slider-addon'),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__('Yes', 'card-slider-addon'),
				'label_off' => esc_html__('No', 'card-slider-addon'),
				'return_value' => 'yes',
				'default' => 'no',
				'description' => esc_html__('Returns to first slide after completing loop (if Infinite Loop is disabled).', 'card-slider-addon'),
			]
		);

		$this->add_control(
			'free_scroll',
			[
				'label' => esc_html__('Free Scroll Mode', 'card-slider-addon'),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__('Yes', 'card-slider-addon'),
				'label_off' => esc_html__('No', 'card-slider-addon'),
				'return_value' => 'yes',
				'default' => 'no',
				'description' => esc_html__('Slides do not snap to grids.', 'card-slider-addon'),
			]
		);

		$this->end_controls_section();

		// 5. Navigation Controls (Non-Marquee)
		$this->start_controls_section(
			'section_navigation',
			[
				'label' => esc_html__('Navigation & Pagination', 'card-slider-addon'),
				'tab' => Controls_Manager::TAB_CONTENT,
				'condition' => [
					'marquee_enable' => 'no',
				],
			]
		);

		$this->add_control(
			'navigation_show',
			[
				'label' => esc_html__('Show Navigation Arrows', 'card-slider-addon'),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__('Yes', 'card-slider-addon'),
				'label_off' => esc_html__('No', 'card-slider-addon'),
				'return_value' => 'yes',
				'default' => 'yes',
			]
		);

		$this->add_control(
			'pagination_show',
			[
				'label' => esc_html__('Show Pagination Dots', 'card-slider-addon'),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__('Yes', 'card-slider-addon'),
				'label_off' => esc_html__('No', 'card-slider-addon'),
				'return_value' => 'yes',
				'default' => 'yes',
			]
		);

		$this->add_control(
			'scrollbar_show',
			[
				'label' => esc_html__('Show Scrollbar', 'card-slider-addon'),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__('Yes', 'card-slider-addon'),
				'label_off' => esc_html__('No', 'card-slider-addon'),
				'return_value' => 'yes',
				'default' => 'no',
			]
		);

		$this->end_controls_section();

		// 6. Responsive Slides Per View & Gap Settings
		$this->start_controls_section(
			'section_layout_settings',
			[
				'label' => esc_html__('Slides per View & Gap', 'card-slider-addon'),
				'tab' => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_responsive_control(
			'slides_per_view',
			[
				'label' => esc_html__('Slides Per View', 'card-slider-addon'),
				'type' => Controls_Manager::SELECT,
				'default' => '4',
				'tablet_default' => '2',
				'mobile_default' => '1',
				'options' => [
					'1' => '1',
					'2' => '2',
					'3' => '3',
					'4' => '4',
					'5' => '5',
					'auto' => esc_html__('Auto', 'card-slider-addon'),
				],
			]
		);

		$this->add_responsive_control(
			'slides_gap',
			[
				'label' => esc_html__('Gap between Slides (px)', 'card-slider-addon'),
				'type' => Controls_Manager::SLIDER,
				'size_units' => ['px'],
				'range' => [
					'px' => [
						'min' => 0,
						'max' => 100,
					],
				],
				'default' => [
					'unit' => 'px',
					'size' => 20,
				],
				'tablet_default' => [
					'unit' => 'px',
					'size' => 15,
				],
				'mobile_default' => [
					'unit' => 'px',
					'size' => 10,
				],
			]
		);

		$this->end_controls_section();

		// --- STYLE TAB ---

		// 1. Container Style Section
		$this->start_controls_section(
			'section_container_style',
			[
				'label' => esc_html__('Slider Container', 'card-slider-addon'),
				'tab' => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'container_padding',
			[
				'label' => esc_html__('Padding', 'card-slider-addon'),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => ['px', '%', 'em', 'rem'],
				'selectors' => [
					'{{WRAPPER}} .card-slider-widget-wrapper' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'container_margin',
			[
				'label' => esc_html__('Margin', 'card-slider-addon'),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => ['px', '%', 'em', 'rem'],
				'selectors' => [
					'{{WRAPPER}} .card-slider-widget-wrapper' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			[
				'name' => 'container_background',
				'label' => esc_html__('Background', 'card-slider-addon'),
				'types' => ['classic', 'gradient'],
				'selector' => '{{WRAPPER}} .card-slider-widget-wrapper',
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			[
				'name' => 'container_border',
				'label' => esc_html__('Border', 'card-slider-addon'),
				'selector' => '{{WRAPPER}} .card-slider-widget-wrapper',
			]
		);

		$this->add_responsive_control(
			'container_border_radius',
			[
				'label' => esc_html__('Border Radius', 'card-slider-addon'),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => ['px', '%', 'em', 'rem'],
				'selectors' => [
					'{{WRAPPER}} .card-slider-widget-wrapper' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Box_Shadow::get_type(),
			[
				'name' => 'container_box_shadow',
				'label' => esc_html__('Box Shadow', 'card-slider-addon'),
				'selector' => '{{WRAPPER}} .card-slider-widget-wrapper',
			]
		);

		$this->end_controls_section();

		// 2. Navigation Style Section
		$this->start_controls_section(
			'section_navigation_style',
			[
				'label' => esc_html__('Navigation Arrows', 'card-slider-addon'),
				'tab' => Controls_Manager::TAB_STYLE,
				'condition' => [
					'navigation_show' => 'yes',
					'marquee_enable' => 'no',
				],
			]
		);

		$this->add_control(
			'arrow_size',
			[
				'label' => esc_html__('Arrow Size', 'card-slider-addon'),
				'type' => Controls_Manager::SLIDER,
				'size_units' => ['px'],
				'range' => [
					'px' => [
						'min' => 15,
						'max' => 60,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .swiper-button-prev svg, {{WRAPPER}} .swiper-button-next svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->start_controls_tabs('tabs_arrow_style');

		$this->start_controls_tab(
			'tab_arrow_normal',
			[
				'label' => esc_html__('Normal', 'card-slider-addon'),
			]
		);

		$this->add_control(
			'arrow_color',
			[
				'label' => esc_html__('Arrow Color', 'card-slider-addon'),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .swiper-button-prev, {{WRAPPER}} .swiper-button-next' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'arrow_bg_color',
			[
				'label' => esc_html__('Background Color', 'card-slider-addon'),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .swiper-button-prev, {{WRAPPER}} .swiper-button-next' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'tab_arrow_hover',
			[
				'label' => esc_html__('Hover', 'card-slider-addon'),
			]
		);

		$this->add_control(
			'arrow_color_hover',
			[
				'label' => esc_html__('Arrow Color (Hover)', 'card-slider-addon'),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .swiper-button-prev:hover, {{WRAPPER}} .swiper-button-next:hover' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'arrow_bg_color_hover',
			[
				'label' => esc_html__('Background Color (Hover)', 'card-slider-addon'),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .swiper-button-prev:hover, {{WRAPPER}} .swiper-button-next:hover' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->add_responsive_control(
			'arrow_border_radius',
			[
				'label' => esc_html__('Border Radius', 'card-slider-addon'),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => ['px', '%', 'em', 'rem'],
				'selectors' => [
					'{{WRAPPER}} .swiper-button-prev, {{WRAPPER}} .swiper-button-next' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
				'separator' => 'before',
			]
		);

		$this->add_responsive_control(
			'arrow_padding',
			[
				'label' => esc_html__('Padding', 'card-slider-addon'),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => ['px', '%', 'em', 'rem'],
				'selectors' => [
					'{{WRAPPER}} .swiper-button-prev, {{WRAPPER}} .swiper-button-next' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();

		// 3. Pagination Style Section
		$this->start_controls_section(
			'section_pagination_style',
			[
				'label' => esc_html__('Pagination Dots', 'card-slider-addon'),
				'tab' => Controls_Manager::TAB_STYLE,
				'condition' => [
					'pagination_show' => 'yes',
					'marquee_enable' => 'no',
				],
			]
		);

		$this->add_control(
			'dot_size',
			[
				'label' => esc_html__('Dot Size', 'card-slider-addon'),
				'type' => Controls_Manager::SLIDER,
				'size_units' => ['px'],
				'range' => [
					'px' => [
						'min' => 4,
						'max' => 20,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .swiper-pagination-bullet' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'dot_color',
			[
				'label' => esc_html__('Dot Color', 'card-slider-addon'),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .swiper-pagination-bullet' => 'background-color: {{VALUE}}; opacity: 0.4;',
				],
			]
		);

		$this->add_control(
			'dot_color_active',
			[
				'label' => esc_html__('Active Dot Color', 'card-slider-addon'),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .swiper-pagination-bullet-active' => 'background-color: {{VALUE}}; opacity: 1;',
				],
			]
		);

		$this->end_controls_section();
	}

	/**
	 * Render widget output on the frontend
	 */
	protected function render()
	{
		$settings = $this->get_settings_for_display();
		$slides = $settings['slides_repeater'];

		if (empty($slides)) {
			return;
		}

		// Setup JS settings array
		$settings_for_js = [
			'slider_enable_desktop' => $settings['slider_enable_desktop'],
			'slider_enable_tablet' => $settings['slider_enable_tablet'],
			'slider_enable_mobile' => $settings['slider_enable_mobile'],
			'breakpoint_tablet' => $settings['custom_breakpoint_tablet'],
			'breakpoint_mobile' => $settings['custom_breakpoint_mobile'],
			'marquee_enable' => $settings['marquee_enable'],
			'marquee_speed' => $settings['marquee_speed'],
			'marquee_direction' => $settings['marquee_direction'],
			'marquee_pause_hover' => $settings['marquee_pause_hover'],
			'marquee_pause_interaction' => $settings['marquee_pause_interaction'],
			'autoplay' => $settings['autoplay'],
			'autoplay_speed' => $settings['autoplay_speed'],
			'loop' => $settings['loop'],
			'center_slides' => $settings['center_slides'],
			'rewind' => $settings['rewind'],
			'free_scroll' => $settings['free_scroll'],
			'navigation_show' => $settings['navigation_show'],
			'pagination_show' => $settings['pagination_show'],
			'scrollbar_show' => $settings['scrollbar_show'],
			// Responsive slides per view
			'slides_per_view_desktop' => $settings['slides_per_view'],
			'slides_per_view_tablet' => isset($settings['slides_per_view_tablet']) ? $settings['slides_per_view_tablet'] : $settings['slides_per_view'],
			'slides_per_view_mobile' => isset($settings['slides_per_view_mobile']) ? $settings['slides_per_view_mobile'] : $settings['slides_per_view'],
			// Responsive gaps
			'slides_gap_desktop' => isset($settings['slides_gap']['size']) ? $settings['slides_gap']['size'] : 20,
			'slides_gap_tablet' => isset($settings['slides_gap_tablet']['size']) ? $settings['slides_gap_tablet']['size'] : 15,
			'slides_gap_mobile' => isset($settings['slides_gap_mobile']['size']) ? $settings['slides_gap_mobile']['size'] : 10,
		];

		?>
		<div class="card-slider-widget-wrapper elementor-swiper">
			<div class="card-slider-container swiper"
				data-settings="<?php echo esc_attr(wp_json_encode($settings_for_js)); ?>">
				<div class="swiper-wrapper">
					<?php
					foreach ($slides as $index => $item) {
						$slide_type = isset($item['slide_type']) ? $item['slide_type'] : 'nested';
						$template_id = isset($item['template_id']) ? $item['template_id'] : '';

						?>
						<div class="swiper-slide card-slider-slide" data-slide-type="<?php echo esc_attr($slide_type); ?>">
							<?php
							// 1. Custom Content (Nested Container).
							// We ALWAYS print the child at the index so the Elementor editor keeps references active,
							// and we toggle its visibility via CSS if 'template' is chosen.
							?>
							<div class="nested-slide-content">
								<?php $this->print_child($index); ?>
							</div>

							<?php
							// 2. Saved Template content.
							// Renders when slide type is template.
							if ('template' === $slide_type && !empty($template_id)) {
								?>
								<div class="template-slide-content">
									<?php
									$content = \Elementor\Plugin::instance()->frontend->get_builder_content_for_display($template_id);
									if (!empty($content)) {
										echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
									} else {
										// Fallback if template is not built with Elementor
										$post = get_post($template_id);
										if ($post) {
											echo apply_filters('the_content', $post->post_content); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
										}
									}
									?>
								</div>
								<?php
							}
							?>
						</div>
						<?php
					}
					?>
				</div>

				<?php if ('yes' === $settings['navigation_show'] && 'yes' !== $settings['marquee_enable']): ?>
					<div class="swiper-button-prev" aria-label="<?php esc_attr_e('Previous Slide', 'card-slider-addon'); ?>">
						<svg viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none"
							stroke-linecap="round" stroke-linejoin="round">
							<line x1="19" y1="12" x2="5" y2="12"></line>
							<polyline points="12 19 5 12 12 5"></polyline>
						</svg>
					</div>
					<div class="swiper-button-next" aria-label="<?php esc_attr_e('Next Slide', 'card-slider-addon'); ?>">
						<svg viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none"
							stroke-linecap="round" stroke-linejoin="round">
							<line x1="5" y1="12" x2="19" y2="12"></line>
							<polyline points="12 5 19 12 12 19"></polyline>
						</svg>
					</div>
				<?php endif; ?>

				<?php if ('yes' === $settings['pagination_show'] && 'yes' !== $settings['marquee_enable']): ?>
					<div class="swiper-pagination"></div>
				<?php endif; ?>

				<?php if ('yes' === $settings['scrollbar_show'] && 'yes' !== $settings['marquee_enable']): ?>
					<div class="swiper-scrollbar"></div>
				<?php endif; ?>
			</div>
		</div>
		<?php
	}
}
