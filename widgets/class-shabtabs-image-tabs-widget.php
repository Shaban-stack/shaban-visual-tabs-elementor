<?php
namespace Shaban_Visual_Tabs_Elementor\Widgets;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Repeater;
use Elementor\Icons_Manager;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Typography;

class SHABTABS_Image_Tabs_Widget extends Widget_Base {

	public function get_name() {
		return 'shabtabs_visual_tabs';
	}

	public function get_title() {
		return esc_html__( 'Image Hover Tabs', 'shaban-visual-tabs-elementor' );
	}

	public function get_icon() {
		return 'eicon-tabs';
	}

	public function get_categories() {
		return [ 'shaban-visual-tabs-elementor-widgets', 'general' ];
	}

	public function get_keywords() {
		return [ 'tabs', 'image tabs', 'hover', 'portfolio', 'video', 'ai lab', 'advanced tabs', 'advance tabs' ];
	}

	public function get_style_depends() {
		return [ 'shaban-visual-tabs-elementor' ];
	}

	public function get_script_depends() {
		return [ 'shaban-visual-tabs-elementor' ];
	}

	protected function register_controls() {

		$this->start_controls_section(
			'section_tabs',
			[
				'label' => esc_html__( 'Tabs', 'shaban-visual-tabs-elementor' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$repeater = new Repeater();

		$repeater->add_control(
			'tab_title',
			[
				'label'       => esc_html__( 'Tab Title', 'shaban-visual-tabs-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Tab Title', 'shaban-visual-tabs-elementor' ),
				'label_block' => true,
			]
		);

		$repeater->add_control(
			'tab_slug',
			[
				'label'       => esc_html__( 'Tab Trigger Slug', 'shaban-visual-tabs-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'placeholder' => esc_html__( 'project-one', 'shaban-visual-tabs-elementor' ),
				'description' => esc_html__( 'Use this slug in button links like #aet-tab-project-one to open this tab, including inside Elementor popups.', 'shaban-visual-tabs-elementor' ),
				'label_block' => true,
			]
		);

		$repeater->add_control(
			'header_type',
			[
				'label'   => esc_html__( 'Header Type', 'shaban-visual-tabs-elementor' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'image',
				'options' => [
					'image'      => esc_html__( 'Image', 'shaban-visual-tabs-elementor' ),
					'icon'       => esc_html__( 'Icon', 'shaban-visual-tabs-elementor' ),
					'text'       => esc_html__( 'Text', 'shaban-visual-tabs-elementor' ),
					'image_text' => esc_html__( 'Image + Text', 'shaban-visual-tabs-elementor' ),
					'icon_text'  => esc_html__( 'Icon + Text', 'shaban-visual-tabs-elementor' ),
				],
			]
		);

		$repeater->add_control(
			'tab_image',
			[
				'label'   => esc_html__( 'Header Image', 'shaban-visual-tabs-elementor' ),
				'type'    => Controls_Manager::MEDIA,
				'default' => [
					'url' => \Elementor\Utils::get_placeholder_image_src(),
				],
				'condition' => [
					'header_type' => [ 'image', 'image_text' ],
				],
			]
		);

		$repeater->add_control(
			'tab_icon',
			[
				'label'   => esc_html__( 'Header Icon', 'shaban-visual-tabs-elementor' ),
				'type'    => Controls_Manager::ICONS,
				'default' => [
					'value'   => 'fas fa-star',
					'library' => 'fa-solid',
				],
				'condition' => [
					'header_type' => [ 'icon', 'icon_text' ],
				],
			]
		);

		$repeater->add_control(
			'show_hover_icon',
			[
				'label'        => esc_html__( 'Show Hover Icon', 'shaban-visual-tabs-elementor' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'shaban-visual-tabs-elementor' ),
				'label_off'    => esc_html__( 'No', 'shaban-visual-tabs-elementor' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$repeater->add_control(
			'hover_icon',
			[
				'label'   => esc_html__( 'Hover Icon', 'shaban-visual-tabs-elementor' ),
				'type'    => Controls_Manager::ICONS,
				'default' => [
					'value'   => 'fas fa-play',
					'library' => 'fa-solid',
				],
				'condition' => [
					'show_hover_icon' => 'yes',
				],
			]
		);

		$repeater->add_control(
			'show_hover_title',
			[
				'label'        => esc_html__( 'Show Title On Hover', 'shaban-visual-tabs-elementor' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'shaban-visual-tabs-elementor' ),
				'label_off'    => esc_html__( 'No', 'shaban-visual-tabs-elementor' ),
				'return_value' => 'yes',
				'default'      => '',
			]
		);

		$repeater->add_control(
			'hover_title',
			[
				'label'       => esc_html__( 'Hover Title', 'shaban-visual-tabs-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '',
				'placeholder' => esc_html__( 'Leave blank to use Tab Title', 'shaban-visual-tabs-elementor' ),
				'label_block' => true,
				'condition'   => [
					'show_hover_title' => 'yes',
				],
			]
		);

		$repeater->add_control(
			'content_type',
			[
				'label'   => esc_html__( 'Content Type', 'shaban-visual-tabs-elementor' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'editor',
				'options' => [
					'editor'    => esc_html__( 'Editor Content', 'shaban-visual-tabs-elementor' ),
					'template'  => esc_html__( 'Elementor Template Shortcode', 'shaban-visual-tabs-elementor' ),
					'video_url' => esc_html__( 'Video Embed / Iframe URL', 'shaban-visual-tabs-elementor' ),
				],
			]
		);

		$repeater->add_control(
			'tab_content',
			[
				'label'      => esc_html__( 'Tab Content', 'shaban-visual-tabs-elementor' ),
				'type'       => Controls_Manager::WYSIWYG,
				'default'    => esc_html__( 'Add your tab content here.', 'shaban-visual-tabs-elementor' ),
				'show_label' => false,
				'condition'  => [
					'content_type' => 'editor',
				],
			]
		);

		$repeater->add_control(
			'template_shortcode',
			[
				'label'       => esc_html__( 'Template Shortcode', 'shaban-visual-tabs-elementor' ),
				'type'        => Controls_Manager::TEXTAREA,
				'placeholder' => '[elementor-template id="123"]',
				'description' => esc_html__( 'Paste an Elementor saved template shortcode.', 'shaban-visual-tabs-elementor' ),
				'condition'   => [
					'content_type' => 'template',
				],
			]
		);

		$repeater->add_control(
			'video_url',
			[
				'label'       => esc_html__( 'Video URL', 'shaban-visual-tabs-elementor' ),
				'type'        => Controls_Manager::URL,
				'placeholder' => 'https://www.youtube.com/embed/VIDEO_ID',
				'description' => esc_html__( 'Use YouTube/Vimeo embed URL or a direct MP4 URL.', 'shaban-visual-tabs-elementor' ),
				'condition'   => [
					'content_type' => 'video_url',
				],
			]
		);

		$this->add_control(
			'tabs',
			[
				'label'       => esc_html__( 'Tab Items', 'shaban-visual-tabs-elementor' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => [
					[
						'tab_title'   => esc_html__( 'AI Film', 'shaban-visual-tabs-elementor' ),
						'tab_content' => esc_html__( 'AI Film content goes here.', 'shaban-visual-tabs-elementor' ),
					],
					[
						'tab_title'   => esc_html__( 'Product Ad', 'shaban-visual-tabs-elementor' ),
						'tab_content' => esc_html__( 'Product Ad content goes here.', 'shaban-visual-tabs-elementor' ),
					],
					[
						'tab_title'   => esc_html__( 'Brand Film', 'shaban-visual-tabs-elementor' ),
						'tab_content' => esc_html__( 'Brand Film content goes here.', 'shaban-visual-tabs-elementor' ),
					],
				],
				'title_field' => '{{{ tab_title }}}',
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_layout',
			[
				'label' => esc_html__( 'Layout', 'shaban-visual-tabs-elementor' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_responsive_control(
			'layout_direction',
			[
				'label'   => esc_html__( 'Tabs Position', 'shaban-visual-tabs-elementor' ),
				'type'    => Controls_Manager::CHOOSE,
				'options' => [
					'top' => [
						'title' => esc_html__( 'Top', 'shaban-visual-tabs-elementor' ),
						'icon'  => 'eicon-v-align-top',
					],
					'right' => [
						'title' => esc_html__( 'Right', 'shaban-visual-tabs-elementor' ),
						'icon'  => 'eicon-h-align-right',
					],
					'bottom' => [
						'title' => esc_html__( 'Bottom', 'shaban-visual-tabs-elementor' ),
						'icon'  => 'eicon-v-align-bottom',
					],
					'left' => [
						'title' => esc_html__( 'Left', 'shaban-visual-tabs-elementor' ),
						'icon'  => 'eicon-h-align-left',
					],
				],
				'default' => 'top',
				'prefix_class' => 'eit-tabs-position-',
				'frontend_available' => true,
			]
		);

		$this->add_responsive_control(
			'tab_headers_columns',
			[
				'label' => esc_html__( 'Header Columns', 'shaban-visual-tabs-elementor' ),
				'type' => Controls_Manager::NUMBER,
				'min' => 1,
				'max' => 60,
				'step' => 1,
				'default' => 3,
				'tablet_default' => 3,
				'mobile_default' => 2,
				'description' => esc_html__( 'Controls grid columns when Header Display is Grid. You can enter up to 60.', 'shaban-visual-tabs-elementor' ),
				// No CSS selectors here — columns are applied via JS (applyResponsiveNav)
				// using the data-cols-* attributes on the widget wrapper.
			]
		);

		$this->add_responsive_control(
			'header_display',
			[
				'label' => esc_html__( 'Header Display', 'shaban-visual-tabs-elementor' ),
				'type' => Controls_Manager::SELECT,
				'default' => 'grid',
				'tablet_default' => 'grid',
				'mobile_default' => 'carousel',
				'options' => [
					'grid'     => esc_html__( 'Grid Tabs', 'shaban-visual-tabs-elementor' ),
					'carousel' => esc_html__( 'Horizontal Carousel Tabs', 'shaban-visual-tabs-elementor' ),
				],
				'description' => esc_html__( 'Use Carousel for mobile/tablet when many tabs do not fit.', 'shaban-visual-tabs-elementor' ),
				// No CSS selectors here — display mode is applied via JS (applyResponsiveNav)
				// using the data-display-* attributes on the widget wrapper.
			]
		);

		$this->add_responsive_control(
			'carousel_offside',
			[
				'label' => esc_html__( 'Carousel Offside Scroll', 'shaban-visual-tabs-elementor' ),
				'type' => Controls_Manager::SELECT,
				'default' => 'yes',
				'tablet_default' => 'yes',
				'mobile_default' => 'yes',
				'options' => [
					'yes' => esc_html__( 'Yes — Single Row Scroll', 'shaban-visual-tabs-elementor' ),
					'no'  => esc_html__( 'No — Wrap Inside Container', 'shaban-visual-tabs-elementor' ),
				],
				'description' => esc_html__( 'Yes keeps tabs in one horizontal row with scroll. No wraps tabs inside the container without offside overflow.', 'shaban-visual-tabs-elementor' ),
			]
		);

		$this->add_responsive_control(
			'carousel_item_width',
			[
				'label' => esc_html__( 'Carousel Item Width', 'shaban-visual-tabs-elementor' ),
				'type' => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'vw' ],
				'range' => [
					'px' => [ 'min' => 80, 'max' => 700 ],
					'%'  => [ 'min' => 20, 'max' => 100 ],
					'vw' => [ 'min' => 20, 'max' => 100 ],
				],
				'default' => [
					'size' => 72,
					'unit' => '%',
				],
				'tablet_default' => [
					'size' => 42,
					'unit' => '%',
				],
				'mobile_default' => [
					'size' => 72,
					'unit' => '%',
				],
				'selectors' => [
					'{{WRAPPER}} .eit-tab-trigger' => '--aet-carousel-item-width: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'hide_carousel_scrollbar',
			[
				'label'        => esc_html__( 'Hide Carousel Scrollbar', 'shaban-visual-tabs-elementor' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'shaban-visual-tabs-elementor' ),
				'label_off'    => esc_html__( 'No', 'shaban-visual-tabs-elementor' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'prefix_class' => 'aet-hide-scrollbar-',
			]
		);

		$this->add_responsive_control(
			'nav_width',
			[
				'label' => esc_html__( 'Nav Width for Left/Right', 'shaban-visual-tabs-elementor' ),
				'type' => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'vw' ],
				'range' => [
					'px' => [ 'min' => 120, 'max' => 900 ],
					'%'  => [ 'min' => 10, 'max' => 70 ],
					'vw' => [ 'min' => 10, 'max' => 70 ],
				],
				'default' => [
					'size' => 35,
					'unit' => '%',
				],
				'selectors' => [
					'{{WRAPPER}}.eit-tabs-position-left .eit-tabs-nav, {{WRAPPER}}.eit-tabs-position-right .eit-tabs-nav' => 'width: {{SIZE}}{{UNIT}}; flex: 0 0 {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'tabs_gap',
			[
				'label' => esc_html__( 'Gap', 'shaban-visual-tabs-elementor' ),
				'type' => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em', 'rem' ],
				'range' => [
					'px' => [ 'min' => 0, 'max' => 80 ],
				],
				'default' => [
					'size' => 16,
					'unit' => 'px',
				],
				'selectors' => [
					'{{WRAPPER}} .eit-tabs' => 'gap: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .eit-tabs-nav' => 'gap: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_header_style',
			[
				'label' => esc_html__( 'Tab Headers', 'shaban-visual-tabs-elementor' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'header_height_mode',
			[
				'label' => esc_html__( 'Header Height Mode', 'shaban-visual-tabs-elementor' ),
				'type' => Controls_Manager::SELECT,
				'default' => 'auto',
				'tablet_default' => 'auto',
				'mobile_default' => 'auto',
				'options' => [
					'auto'   => esc_html__( 'Auto - Image Natural Ratio', 'shaban-visual-tabs-elementor' ),
					'custom' => esc_html__( 'Custom Fixed Height', 'shaban-visual-tabs-elementor' ),
				],
				'description' => esc_html__( 'Auto lets image tabs use natural image ratio. Custom forces equal tab heights.', 'shaban-visual-tabs-elementor' ),
				'prefix_class' => 'aet-height-mode-',
			]
		);

		$this->add_responsive_control(
			'header_height',
			[
				'label' => esc_html__( 'Custom Header Height', 'shaban-visual-tabs-elementor' ),
				'type' => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'vh' ],
				'range' => [
					'px' => [ 'min' => 40, 'max' => 900 ],
					'vh' => [ 'min' => 5, 'max' => 90 ],
				],
				'default' => [
					'size' => 220,
					'unit' => 'px',
				],
				'condition' => [
					'header_height_mode' => 'custom',
				],
				'selectors' => [
					'{{WRAPPER}} .eit-tab-trigger' => 'height: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'header_padding',
			[
				'label' => esc_html__( 'Header Padding', 'shaban-visual-tabs-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', 'rem', '%' ],
				'selectors' => [
					'{{WRAPPER}} .eit-tab-inner' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'header_radius',
			[
				'label' => esc_html__( 'Border Radius', 'shaban-visual-tabs-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],
				'default' => [
					'top' => 18,
					'right' => 18,
					'bottom' => 18,
					'left' => 18,
					'unit' => 'px',
				],
				'selectors' => [
					'{{WRAPPER}} .eit-tab-trigger' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'image_fit',
			[
				'label' => esc_html__( 'Image Fit', 'shaban-visual-tabs-elementor' ),
				'type' => Controls_Manager::SELECT,
				'default' => 'cover',
				'tablet_default' => 'cover',
				'mobile_default' => 'cover',
				'options' => [
					'cover'   => esc_html__( 'Cover', 'shaban-visual-tabs-elementor' ),
					'contain' => esc_html__( 'Contain', 'shaban-visual-tabs-elementor' ),
					'auto'    => esc_html__( 'Auto / Natural', 'shaban-visual-tabs-elementor' ),
					'fill'    => esc_html__( 'Fill', 'shaban-visual-tabs-elementor' ),
				],
				'description' => esc_html__( 'Works mainly with Custom Fixed Height. Auto height naturally keeps the original image ratio.', 'shaban-visual-tabs-elementor' ),
				'prefix_class' => 'aet-image-fit-',
			]
		);

		$this->add_control(
			'object_position',
			[
				'label' => esc_html__( 'Image Position', 'shaban-visual-tabs-elementor' ),
				'type' => Controls_Manager::SELECT,
				'default' => 'center center',
				'options' => [
					'center center' => esc_html__( 'Center Center', 'shaban-visual-tabs-elementor' ),
					'center top'    => esc_html__( 'Center Top', 'shaban-visual-tabs-elementor' ),
					'center bottom' => esc_html__( 'Center Bottom', 'shaban-visual-tabs-elementor' ),
					'left center'   => esc_html__( 'Left Center', 'shaban-visual-tabs-elementor' ),
					'right center'  => esc_html__( 'Right Center', 'shaban-visual-tabs-elementor' ),
				],
				'selectors' => [
					'{{WRAPPER}} .eit-tab-bg-image' => 'object-position: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'header_bg_color',
			[
				'label' => esc_html__( 'Header Background', 'shaban-visual-tabs-elementor' ),
				'type' => Controls_Manager::COLOR,
				'default' => '#111111',
				'selectors' => [
					'{{WRAPPER}} .eit-tab-trigger' => 'background: {{VALUE}};',
				],
			]
		);

		$this->start_controls_tabs( 'header_state_tabs' );

		$this->start_controls_tab(
			'header_normal',
			[
				'label' => esc_html__( 'Normal', 'shaban-visual-tabs-elementor' ),
			]
		);

		$this->add_control(
			'normal_overlay',
			[
				'label' => esc_html__( 'Overlay Color', 'shaban-visual-tabs-elementor' ),
				'type' => Controls_Manager::COLOR,
				'default' => 'rgba(0,0,0,0)',
				'selectors' => [
					'{{WRAPPER}} .eit-tab-trigger::before' => 'background: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'header_text_color',
			[
				'label' => esc_html__( 'Text/Icon Color', 'shaban-visual-tabs-elementor' ),
				'type' => Controls_Manager::COLOR,
				'default' => '#ffffff',
				'selectors' => [
					'{{WRAPPER}} .eit-tab-title, {{WRAPPER}} .eit-header-icon' => 'color: {{VALUE}};',
					'{{WRAPPER}} .eit-header-icon svg' => 'fill: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'normal_border',
				'selector' => '{{WRAPPER}} .eit-tab-trigger',
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'header_hover',
			[
				'label' => esc_html__( 'Hover / Active', 'shaban-visual-tabs-elementor' ),
			]
		);

		$this->add_control(
			'hover_overlay',
			[
				'label' => esc_html__( 'Hover Overlay Color', 'shaban-visual-tabs-elementor' ),
				'type' => Controls_Manager::COLOR,
				'default' => 'rgba(0,0,0,0.55)',
				'selectors' => [
					'{{WRAPPER}} .eit-tab-trigger:hover::after, {{WRAPPER}} .eit-tab-trigger.is-active::after' => 'background: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'active_border_color',
			[
				'label' => esc_html__( 'Active Border Color', 'shaban-visual-tabs-elementor' ),
				'type' => Controls_Manager::COLOR,
				'default' => '#ffffff',
				'selectors' => [
					'{{WRAPPER}} .eit-tab-trigger.is-active' => 'border-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'image_hover_scale',
			[
				'label' => esc_html__( 'Hover Image Scale', 'shaban-visual-tabs-elementor' ),
				'type' => Controls_Manager::SLIDER,
				'range' => [
					'px' => [ 'min' => 1, 'max' => 1.25, 'step' => 0.01 ],
				],
				'default' => [
					'size' => 1.06,
				],
				'selectors' => [
					'{{WRAPPER}} .eit-tab-trigger:hover .eit-tab-bg-image, {{WRAPPER}} .eit-tab-trigger.is-active .eit-tab-bg-image' => 'transform: scale({{SIZE}});',
				],
			]
		);

		$this->add_control(
			'hover_text_color',
			[
				'label' => esc_html__( 'Hover Text/Icon Color', 'shaban-visual-tabs-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .eit-tab-trigger:hover .eit-tab-title, {{WRAPPER}} .eit-tab-trigger.is-active .eit-tab-title, {{WRAPPER}} .eit-tab-trigger:hover .eit-header-icon, {{WRAPPER}} .eit-tab-trigger.is-active .eit-header-icon' => 'color: {{VALUE}};',
					'{{WRAPPER}} .eit-tab-trigger:hover .eit-header-icon svg, {{WRAPPER}} .eit-tab-trigger.is-active .eit-header-icon svg' => 'fill: {{VALUE}};',
				],
			]
		);

		$this->end_controls_tab();
		$this->end_controls_tabs();

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'header_title_typography',
				'label' => esc_html__( 'Header Text Typography', 'shaban-visual-tabs-elementor' ),
				'selector' => '{{WRAPPER}} .eit-tab-title',
			]
		);

		$this->add_responsive_control(
			'header_icon_size',
			[
				'label' => esc_html__( 'Header Icon Size', 'shaban-visual-tabs-elementor' ),
				'type' => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em', 'rem' ],
				'range' => [
					'px' => [ 'min' => 10, 'max' => 180 ],
				],
				'default' => [
					'size' => 44,
					'unit' => 'px',
				],
				'selectors' => [
					'{{WRAPPER}} .eit-header-icon' => 'font-size: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .eit-header-icon svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'header_shadow',
				'selector' => '{{WRAPPER}} .eit-tab-trigger',
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_icon_style',
			[
				'label' => esc_html__( 'Hover Icon', 'shaban-visual-tabs-elementor' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'icon_size',
			[
				'label' => esc_html__( 'Icon Size', 'shaban-visual-tabs-elementor' ),
				'type' => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em', 'rem' ],
				'range' => [
					'px' => [ 'min' => 10, 'max' => 120 ],
				],
				'default' => [
					'size' => 34,
					'unit' => 'px',
				],
				'selectors' => [
					'{{WRAPPER}} .eit-hover-icon' => 'font-size: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .eit-hover-icon svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'icon_color',
			[
				'label' => esc_html__( 'Icon Color', 'shaban-visual-tabs-elementor' ),
				'type' => Controls_Manager::COLOR,
				'default' => '#ffffff',
				'selectors' => [
					'{{WRAPPER}} .eit-hover-icon' => 'color: {{VALUE}};',
					'{{WRAPPER}} .eit-hover-icon svg' => 'fill: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'icon_bg_color',
			[
				'label' => esc_html__( 'Icon Background', 'shaban-visual-tabs-elementor' ),
				'type' => Controls_Manager::COLOR,
				'default' => 'rgba(255,255,255,0.16)',
				'selectors' => [
					'{{WRAPPER}} .eit-hover-icon' => 'background: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'icon_box_size',
			[
				'label' => esc_html__( 'Icon Box Size', 'shaban-visual-tabs-elementor' ),
				'type' => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em' ],
				'range' => [
					'px' => [ 'min' => 30, 'max' => 180 ],
				],
				'default' => [
					'size' => 76,
					'unit' => 'px',
				],
				'selectors' => [
					'{{WRAPPER}} .eit-hover-icon' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'icon_radius',
			[
				'label' => esc_html__( 'Icon Border Radius', 'shaban-visual-tabs-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'default' => [
					'top' => 999,
					'right' => 999,
					'bottom' => 999,
					'left' => 999,
					'unit' => 'px',
				],
				'selectors' => [
					'{{WRAPPER}} .eit-hover-icon' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_hover_title_style',
			[
				'label' => esc_html__( 'Hover Title', 'shaban-visual-tabs-elementor' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'hover_title_color',
			[
				'label' => esc_html__( 'Color', 'shaban-visual-tabs-elementor' ),
				'type' => Controls_Manager::COLOR,
				'default' => '#ffffff',
				'selectors' => [
					'{{WRAPPER}} .eit-hover-title' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'hover_title_typography',
				'label' => esc_html__( 'Typography', 'shaban-visual-tabs-elementor' ),
				'selector' => '{{WRAPPER}} .eit-hover-title',
			]
		);

		$this->add_control(
			'show_hover_on_active',
			[
				'label'        => esc_html__( 'Show Hover Elements On Active Tab', 'shaban-visual-tabs-elementor' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'shaban-visual-tabs-elementor' ),
				'label_off'    => esc_html__( 'No', 'shaban-visual-tabs-elementor' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->add_responsive_control(
			'hover_title_position',
			[
				'label' => esc_html__( 'Title Bottom Spacing', 'shaban-visual-tabs-elementor' ),
				'type' => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'em' ],
				'range' => [
					'px' => [ 'min' => 0, 'max' => 150 ],
				],
				'default' => [
					'size' => 22,
					'unit' => 'px',
				],
				'selectors' => [
					'{{WRAPPER}} .eit-hover-title' => 'bottom: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_content_style',
			[
				'label' => esc_html__( 'Content Panel', 'shaban-visual-tabs-elementor' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'content_background',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .eit-tab-panel',
			]
		);

		$this->add_responsive_control(
			'content_padding',
			[
				'label' => esc_html__( 'Padding', 'shaban-visual-tabs-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', 'rem', '%' ],
				'default' => [
					'top' => 24,
					'right' => 24,
					'bottom' => 24,
					'left' => 24,
					'unit' => 'px',
				],
				'selectors' => [
					'{{WRAPPER}} .eit-tab-panel' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'content_radius',
			[
				'label' => esc_html__( 'Border Radius', 'shaban-visual-tabs-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'default' => [
					'top' => 18,
					'right' => 18,
					'bottom' => 18,
					'left' => 18,
					'unit' => 'px',
				],
				'selectors' => [
					'{{WRAPPER}} .eit-tab-panel' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'content_border',
				'label'    => esc_html__( 'Border', 'shaban-visual-tabs-elementor' ),
				'selector' => '{{WRAPPER}} .eit-tab-panel',
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'content_box_shadow',
				'label'    => esc_html__( 'Box Shadow', 'shaban-visual-tabs-elementor' ),
				'selector' => '{{WRAPPER}} .eit-tab-panel',
			]
		);

		$this->add_control(
			'content_text_color',
			[
				'label' => esc_html__( 'Text Color', 'shaban-visual-tabs-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .eit-tab-panel' => 'color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();
	}

	protected function render_video_embed( $url ) {
		if ( empty( $url ) ) {
			return;
		}

		$url = esc_url( $url );

		if ( preg_match( '/\.(mp4|webm|ogg)(\?.*)?$/i', $url ) ) {
			echo '<video class="eit-video" controls playsinline src="' . esc_url( $url ) . '"></video>';
			return;
		}

		echo '<div class="eit-video-wrap"><iframe src="' . esc_url( $url ) . '" allow="autoplay; encrypted-media; picture-in-picture" allowfullscreen loading="lazy"></iframe></div>';
	}

	protected function render_header_content( $item, $title ) {
		$header_type = ! empty( $item['header_type'] ) ? $item['header_type'] : 'image';
		$image       = ! empty( $item['tab_image']['url'] ) ? $item['tab_image']['url'] : \Elementor\Utils::get_placeholder_image_src();

		if ( in_array( $header_type, [ 'image', 'image_text' ], true ) ) {
			echo '<img class="eit-tab-bg-image" src="' . esc_url( $image ) . '" alt="' . esc_attr( $title ) . '">';
		}

		if ( in_array( $header_type, [ 'icon', 'text', 'image_text', 'icon_text' ], true ) ) {
			echo '<span class="eit-tab-inner">';
				if ( in_array( $header_type, [ 'icon', 'icon_text' ], true ) && ! empty( $item['tab_icon']['value'] ) ) {
					echo '<span class="eit-header-icon" aria-hidden="true">';
					Icons_Manager::render_icon( $item['tab_icon'], [ 'aria-hidden' => 'true' ] );
					echo '</span>';
				}
				if ( in_array( $header_type, [ 'text', 'image_text', 'icon_text' ], true ) ) {
					echo '<span class="eit-tab-title">' . esc_html( $title ) . '</span>';
				}
			echo '</span>';
		}
	}

	protected function render() {
		$settings = $this->get_settings_for_display();

		if ( empty( $settings['tabs'] ) || ! is_array( $settings['tabs'] ) ) {
			return;
		}

		$widget_id = 'eit-tabs-' . $this->get_id();
		?>
		<?php
		$cols_desktop = ! empty( $settings['tab_headers_columns'] ) ? absint( $settings['tab_headers_columns'] ) : 3;
		$cols_tablet  = ! empty( $settings['tab_headers_columns_tablet'] ) ? absint( $settings['tab_headers_columns_tablet'] ) : $cols_desktop;
		$cols_mobile  = ! empty( $settings['tab_headers_columns_mobile'] ) ? absint( $settings['tab_headers_columns_mobile'] ) : 2;

		$display_desktop = ! empty( $settings['header_display'] ) ? $settings['header_display'] : 'grid';
		$display_tablet  = ! empty( $settings['header_display_tablet'] ) ? $settings['header_display_tablet'] : $display_desktop;
		$display_mobile  = ! empty( $settings['header_display_mobile'] ) ? $settings['header_display_mobile'] : 'carousel';

		$offside_desktop = ! empty( $settings['carousel_offside'] ) ? $settings['carousel_offside'] : 'yes';
		$offside_tablet  = ! empty( $settings['carousel_offside_tablet'] ) ? $settings['carousel_offside_tablet'] : $offside_desktop;
		$offside_mobile  = ! empty( $settings['carousel_offside_mobile'] ) ? $settings['carousel_offside_mobile'] : 'yes';
		?>
		<div
			id="<?php echo esc_attr( $widget_id ); ?>"
			class="eit-tabs <?php echo ( ! empty( $settings['show_hover_on_active'] ) && 'yes' === $settings['show_hover_on_active'] ) ? 'aet-show-active-hover' : ''; ?>"
			data-eit-tabs
			data-cols-desktop="<?php echo esc_attr( max( 1, min( 60, $cols_desktop ) ) ); ?>"
			data-cols-tablet="<?php echo esc_attr( max( 1, min( 60, $cols_tablet ) ) ); ?>"
			data-cols-mobile="<?php echo esc_attr( max( 1, min( 60, $cols_mobile ) ) ); ?>"
			data-display-desktop="<?php echo esc_attr( $display_desktop ); ?>"
			data-display-tablet="<?php echo esc_attr( $display_tablet ); ?>"
			data-display-mobile="<?php echo esc_attr( $display_mobile ); ?>"
			data-offside-desktop="<?php echo esc_attr( $offside_desktop ); ?>"
			data-offside-tablet="<?php echo esc_attr( $offside_tablet ); ?>"
			data-offside-mobile="<?php echo esc_attr( $offside_mobile ); ?>"
		>
			<div class="eit-tabs-nav" role="tablist" style="grid-template-columns: repeat(<?php echo esc_attr( max( 1, min( 60, $cols_desktop ) ) ); ?>, minmax(0, 1fr));">
				<?php foreach ( $settings['tabs'] as $index => $item ) :
					$tab_id   = $widget_id . '-tab-' . $index;
					$panel_id = $widget_id . '-panel-' . $index;
					/* translators: %d is the tab number. */
					$title    = ! empty( $item['tab_title'] ) ? $item['tab_title'] : sprintf( esc_html__( 'Tab %d', 'shaban-visual-tabs-elementor' ), $index + 1 );
					$hover_title = ! empty( $item['hover_title'] ) ? $item['hover_title'] : $title;
					$show_hover_title = ! empty( $item['show_hover_title'] ) && 'yes' === $item['show_hover_title'];
					?>
					<button
						id="<?php echo esc_attr( $tab_id ); ?>"
						class="eit-tab-trigger eit-header-type-<?php echo esc_attr( ! empty( $item['header_type'] ) ? $item['header_type'] : 'image' ); ?> <?php echo 0 === $index ? 'is-active' : ''; ?>"
						type="button"
						role="tab"
						aria-selected="<?php echo 0 === $index ? 'true' : 'false'; ?>"
						aria-controls="<?php echo esc_attr( $panel_id ); ?>"
						data-tab-index="<?php echo esc_attr( $index ); ?>"
						data-tab-slug="<?php echo esc_attr( ! empty( $item['tab_slug'] ) ? sanitize_title( $item['tab_slug'] ) : sanitize_title( $title ) ); ?>"
					>
						<?php $this->render_header_content( $item, $title ); ?>

						<?php if ( ! empty( $item['show_hover_icon'] ) && 'yes' === $item['show_hover_icon'] && ! empty( $item['hover_icon']['value'] ) ) : ?>
							<span class="eit-hover-icon" aria-hidden="true">
								<?php Icons_Manager::render_icon( $item['hover_icon'], [ 'aria-hidden' => 'true' ] ); ?>
							</span>
						<?php endif; ?>

						<?php if ( $show_hover_title ) : ?>
							<span class="eit-hover-title"><?php echo esc_html( $hover_title ); ?></span>
						<?php endif; ?>

						<span class="screen-reader-text"><?php echo esc_html( $title ); ?></span>
					</button>
				<?php endforeach; ?>
			</div>

			<div class="eit-tabs-content">
				<?php foreach ( $settings['tabs'] as $index => $item ) :
					$tab_id   = $widget_id . '-tab-' . $index;
					$panel_id = $widget_id . '-panel-' . $index;
					$content_type = ! empty( $item['content_type'] ) ? $item['content_type'] : 'editor';
					?>
					<div
						id="<?php echo esc_attr( $panel_id ); ?>"
						class="eit-tab-panel <?php echo 0 === $index ? 'is-active' : ''; ?>"
						role="tabpanel"
						aria-labelledby="<?php echo esc_attr( $tab_id ); ?>"
						<?php echo 0 === $index ? '' : 'hidden'; ?>
					>
						<?php
						if ( 'template' === $content_type && ! empty( $item['template_shortcode'] ) ) {
							echo do_shortcode( $item['template_shortcode'] );
						} elseif ( 'video_url' === $content_type && ! empty( $item['video_url']['url'] ) ) {
							$this->render_video_embed( $item['video_url']['url'] );
						} else {
							echo wp_kses_post( $item['tab_content'] );
						}
						?>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
		<?php
	}
}
