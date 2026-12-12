<?php
namespace Shaban_Visual_Tabs_Elementor\Widgets;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Icons_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Background;

class SHABTABS_Popup_Tab_Button_Widget extends Widget_Base {

	public function get_name() {
		return 'shabtabs_popup_tab_button';
	}

	public function get_title() {
		return esc_html__( 'Advance Tab Popup Button', 'shaban-visual-tabs-elementor' );
	}

	public function get_icon() {
		return 'eicon-button';
	}

	public function get_categories() {
		return [ 'shaban-visual-tabs-elementor-widgets', 'general' ];
	}

	public function get_keywords() {
		return [ 'popup', 'tab', 'button', 'image trigger', 'icon trigger', 'elementor popup', 'advance tabs' ];
	}

	protected function register_controls() {

		$this->start_controls_section(
			'section_button',
			[
				'label' => esc_html__( 'Trigger Content', 'shaban-visual-tabs-elementor' ),
			]
		);

		$this->add_control(
			'trigger_type',
			[
				'label' => esc_html__( 'Trigger Type', 'shaban-visual-tabs-elementor' ),
				'type' => Controls_Manager::SELECT,
				'default' => 'text',
				'options' => [
					'text'       => esc_html__( 'Text Button', 'shaban-visual-tabs-elementor' ),
					'icon'       => esc_html__( 'Icon Only', 'shaban-visual-tabs-elementor' ),
					'image'      => esc_html__( 'Image Only', 'shaban-visual-tabs-elementor' ),
					'icon_text'  => esc_html__( 'Icon + Text', 'shaban-visual-tabs-elementor' ),
					'image_text' => esc_html__( 'Image + Text', 'shaban-visual-tabs-elementor' ),
				],
			]
		);

		$this->add_control(
			'button_text',
			[
				'label' => esc_html__( 'Text', 'shaban-visual-tabs-elementor' ),
				'type' => Controls_Manager::TEXT,
				'default' => esc_html__( 'Open Tab', 'shaban-visual-tabs-elementor' ),
				'label_block' => true,
				'condition' => [
					'trigger_type' => [ 'text', 'icon_text', 'image_text' ],
				],
			]
		);

		$this->add_control(
			'trigger_image',
			[
				'label' => esc_html__( 'Trigger Image', 'shaban-visual-tabs-elementor' ),
				'type' => Controls_Manager::MEDIA,
				'default' => [
					'url' => \Elementor\Utils::get_placeholder_image_src(),
				],
				'condition' => [
					'trigger_type' => [ 'image', 'image_text' ],
				],
			]
		);

		$this->add_control(
			'selected_icon',
			[
				'label' => esc_html__( 'Trigger Icon', 'shaban-visual-tabs-elementor' ),
				'type' => Controls_Manager::ICONS,
				'default' => [
					'value' => 'fas fa-play',
					'library' => 'fa-solid',
				],
				'condition' => [
					'trigger_type' => [ 'icon', 'icon_text' ],
				],
			]
		);

		$this->add_control(
			'media_text_position',
			[
				'label' => esc_html__( 'Text Position', 'shaban-visual-tabs-elementor' ),
				'type' => Controls_Manager::SELECT,
				'default' => 'after',
				'options' => [
					'before' => esc_html__( 'Before Media', 'shaban-visual-tabs-elementor' ),
					'after'  => esc_html__( 'After Media', 'shaban-visual-tabs-elementor' ),
					'over'   => esc_html__( 'Overlay On Image', 'shaban-visual-tabs-elementor' ),
				],
				'condition' => [
					'trigger_type' => [ 'image_text' ],
				],
			]
		);

		$this->add_control(
			'icon_position',
			[
				'label' => esc_html__( 'Icon Position', 'shaban-visual-tabs-elementor' ),
				'type' => Controls_Manager::SELECT,
				'default' => 'before',
				'options' => [
					'before' => esc_html__( 'Before Text', 'shaban-visual-tabs-elementor' ),
					'after'  => esc_html__( 'After Text', 'shaban-visual-tabs-elementor' ),
				],
				'condition' => [
					'trigger_type' => [ 'icon_text' ],
				],
			]
		);

		$this->add_control(
			'popup_id',
			[
				'label' => esc_html__( 'Elementor Popup ID', 'shaban-visual-tabs-elementor' ),
				'type' => Controls_Manager::NUMBER,
				'description' => esc_html__( 'Enter the numeric Elementor popup template ID. You can find it in Templates > Popups URL or shortcode.', 'shaban-visual-tabs-elementor' ),
			]
		);

		$this->add_control(
			'tab_slug',
			[
				'label' => esc_html__( 'Tab Trigger Slug', 'shaban-visual-tabs-elementor' ),
				'type' => Controls_Manager::TEXT,
				'placeholder' => 'project-one',
				'description' => esc_html__( 'Must match the Tab Trigger Slug inside the Image Hover Tabs widget.', 'shaban-visual-tabs-elementor' ),
				'label_block' => true,
			]
		);

		$this->add_control(
			'html_tag',
			[
				'label' => esc_html__( 'HTML Tag', 'shaban-visual-tabs-elementor' ),
				'type' => Controls_Manager::SELECT,
				'default' => 'button',
				'options' => [
					'button' => 'button',
					'div'    => 'div',
					'a'      => 'a',
				],
			]
		);

		$this->add_responsive_control(
			'align',
			[
				'label' => esc_html__( 'Alignment', 'shaban-visual-tabs-elementor' ),
				'type' => Controls_Manager::CHOOSE,
				'options' => [
					'left' => [
						'title' => esc_html__( 'Left', 'shaban-visual-tabs-elementor' ),
						'icon' => 'eicon-text-align-left',
					],
					'center' => [
						'title' => esc_html__( 'Center', 'shaban-visual-tabs-elementor' ),
						'icon' => 'eicon-text-align-center',
					],
					'right' => [
						'title' => esc_html__( 'Right', 'shaban-visual-tabs-elementor' ),
						'icon' => 'eicon-text-align-right',
					],
					'stretch' => [
						'title' => esc_html__( 'Stretch', 'shaban-visual-tabs-elementor' ),
						'icon' => 'eicon-h-align-stretch',
					],
				],
				'default' => 'left',
				'selectors_dictionary' => [
					'left' => 'text-align: left;',
					'center' => 'text-align: center;',
					'right' => 'text-align: right;',
					'stretch' => 'text-align: initial;',
				],
				'selectors' => [
					'{{WRAPPER}} .aet-popup-tab-button-wrap' => '{{VALUE}}',
				],
			]
		);

		$this->add_responsive_control(
			'trigger_width',
			[
				'label' => esc_html__( 'Trigger Width', 'shaban-visual-tabs-elementor' ),
				'type' => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'vw' ],
				'range' => [
					'px' => [ 'min' => 20, 'max' => 1200 ],
					'%'  => [ 'min' => 1, 'max' => 100 ],
					'vw' => [ 'min' => 1, 'max' => 100 ],
				],
				'selectors' => [
					'{{WRAPPER}} .aet-popup-tab-button' => 'width: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_media_style',
			[
				'label' => esc_html__( 'Image / Icon', 'shaban-visual-tabs-elementor' ),
				'tab' => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'image_height',
			[
				'label' => esc_html__( 'Image Height', 'shaban-visual-tabs-elementor' ),
				'type' => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'vh' ],
				'range' => [
					'px' => [ 'min' => 40, 'max' => 900 ],
					'vh' => [ 'min' => 5, 'max' => 90 ],
				],
				'condition' => [
					'trigger_type' => [ 'image', 'image_text' ],
				],
				'selectors' => [
					'{{WRAPPER}} .aet-trigger-image-wrap' => 'height: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'image_fit',
			[
				'label' => esc_html__( 'Image Fit', 'shaban-visual-tabs-elementor' ),
				'type' => Controls_Manager::SELECT,
				'default' => 'cover',
				'options' => [
					'cover' => esc_html__( 'Cover', 'shaban-visual-tabs-elementor' ),
					'contain' => esc_html__( 'Contain', 'shaban-visual-tabs-elementor' ),
					'fill' => esc_html__( 'Fill', 'shaban-visual-tabs-elementor' ),
					'none' => esc_html__( 'Natural', 'shaban-visual-tabs-elementor' ),
				],
				'condition' => [
					'trigger_type' => [ 'image', 'image_text' ],
				],
				'selectors' => [
					'{{WRAPPER}} .aet-trigger-image' => 'object-fit: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'image_position',
			[
				'label' => esc_html__( 'Image Position', 'shaban-visual-tabs-elementor' ),
				'type' => Controls_Manager::SELECT,
				'default' => 'center center',
				'options' => [
					'center center' => esc_html__( 'Center Center', 'shaban-visual-tabs-elementor' ),
					'center top' => esc_html__( 'Center Top', 'shaban-visual-tabs-elementor' ),
					'center bottom' => esc_html__( 'Center Bottom', 'shaban-visual-tabs-elementor' ),
					'left center' => esc_html__( 'Left Center', 'shaban-visual-tabs-elementor' ),
					'right center' => esc_html__( 'Right Center', 'shaban-visual-tabs-elementor' ),
				],
				'condition' => [
					'trigger_type' => [ 'image', 'image_text' ],
				],
				'selectors' => [
					'{{WRAPPER}} .aet-trigger-image' => 'object-position: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'icon_size',
			[
				'label' => esc_html__( 'Icon Size', 'shaban-visual-tabs-elementor' ),
				'type' => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em', 'rem' ],
				'range' => [
					'px' => [ 'min' => 8, 'max' => 200 ],
				],
				'default' => [
					'size' => 18,
					'unit' => 'px',
				],
				'selectors' => [
					'{{WRAPPER}} .aet-button-icon' => 'font-size: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .aet-button-icon svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'icon_color',
			[
				'label' => esc_html__( 'Icon Color', 'shaban-visual-tabs-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .aet-button-icon' => 'color: {{VALUE}};',
					'{{WRAPPER}} .aet-button-icon svg' => 'fill: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'media_gap',
			[
				'label' => esc_html__( 'Media/Text Gap', 'shaban-visual-tabs-elementor' ),
				'type' => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em', 'rem' ],
				'range' => [
					'px' => [ 'min' => 0, 'max' => 80 ],
				],
				'default' => [
					'size' => 8,
					'unit' => 'px',
				],
				'selectors' => [
					'{{WRAPPER}} .aet-popup-tab-button' => 'gap: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_hover_overlay',
			[
				'label' => esc_html__( 'Hover Overlay', 'shaban-visual-tabs-elementor' ),
				'tab' => Controls_Manager::TAB_STYLE,
				'condition' => [
					'trigger_type' => [ 'image', 'image_text' ],
				],
			]
		);

		$this->add_control(
			'show_hover_overlay',
			[
				'label' => esc_html__( 'Show Overlay On Hover', 'shaban-visual-tabs-elementor' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Yes', 'shaban-visual-tabs-elementor' ),
				'label_off' => esc_html__( 'No', 'shaban-visual-tabs-elementor' ),
				'return_value' => 'yes',
				'default' => 'yes',
				'prefix_class' => 'aet-trigger-overlay-',
			]
		);

		$this->add_control(
			'overlay_color',
			[
				'label' => esc_html__( 'Overlay Color', 'shaban-visual-tabs-elementor' ),
				'type' => Controls_Manager::COLOR,
				'default' => 'rgba(0,0,0,0.45)',
				'selectors' => [
					'{{WRAPPER}} .aet-trigger-image-wrap::after' => 'background: {{VALUE}};',
				],
				'condition' => [
					'show_hover_overlay' => 'yes',
				],
			]
		);

		$this->add_control(
			'show_hover_icon',
			[
				'label' => esc_html__( 'Show Hover Icon', 'shaban-visual-tabs-elementor' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Yes', 'shaban-visual-tabs-elementor' ),
				'label_off' => esc_html__( 'No', 'shaban-visual-tabs-elementor' ),
				'return_value' => 'yes',
				'default' => '',
			]
		);

		$this->add_control(
			'hover_icon',
			[
				'label' => esc_html__( 'Hover Icon', 'shaban-visual-tabs-elementor' ),
				'type' => Controls_Manager::ICONS,
				'default' => [
					'value' => 'fas fa-play',
					'library' => 'fa-solid',
				],
				'condition' => [
					'show_hover_icon' => 'yes',
				],
			]
		);

		$this->add_responsive_control(
			'hover_icon_size',
			[
				'label' => esc_html__( 'Hover Icon Size', 'shaban-visual-tabs-elementor' ),
				'type' => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em', 'rem' ],
				'range' => [
					'px' => [ 'min' => 10, 'max' => 160 ],
				],
				'default' => [
					'size' => 34,
					'unit' => 'px',
				],
				'selectors' => [
					'{{WRAPPER}} .aet-hover-icon' => 'font-size: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .aet-hover-icon svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
				],
				'condition' => [
					'show_hover_icon' => 'yes',
				],
			]
		);

		$this->add_control(
			'hover_icon_color',
			[
				'label' => esc_html__( 'Hover Icon Color', 'shaban-visual-tabs-elementor' ),
				'type' => Controls_Manager::COLOR,
				'default' => '#ffffff',
				'selectors' => [
					'{{WRAPPER}} .aet-hover-icon' => 'color: {{VALUE}};',
					'{{WRAPPER}} .aet-hover-icon svg' => 'fill: {{VALUE}};',
				],
				'condition' => [
					'show_hover_icon' => 'yes',
				],
			]
		);

		$this->add_control(
			'hover_icon_bg',
			[
				'label' => esc_html__( 'Hover Icon Background', 'shaban-visual-tabs-elementor' ),
				'type' => Controls_Manager::COLOR,
				'default' => 'rgba(255,255,255,0.16)',
				'selectors' => [
					'{{WRAPPER}} .aet-hover-icon' => 'background: {{VALUE}};',
				],
				'condition' => [
					'show_hover_icon' => 'yes',
				],
			]
		);

		$this->add_responsive_control(
			'hover_icon_box_size',
			[
				'label' => esc_html__( 'Hover Icon Box Size', 'shaban-visual-tabs-elementor' ),
				'type' => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em' ],
				'range' => [
					'px' => [ 'min' => 20, 'max' => 220 ],
				],
				'default' => [
					'size' => 76,
					'unit' => 'px',
				],
				'selectors' => [
					'{{WRAPPER}} .aet-hover-icon' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
				],
				'condition' => [
					'show_hover_icon' => 'yes',
				],
			]
		);

		$this->add_responsive_control(
			'hover_icon_radius',
			[
				'label' => esc_html__( 'Hover Icon Radius', 'shaban-visual-tabs-elementor' ),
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
					'{{WRAPPER}} .aet-hover-icon' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
				'condition' => [
					'show_hover_icon' => 'yes',
				],
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_button_style',
			[
				'label' => esc_html__( 'Trigger Box / Button', 'shaban-visual-tabs-elementor' ),
				'tab' => Controls_Manager::TAB_STYLE,
			]
		);

		$this->start_controls_tabs( 'button_style_tabs' );

		$this->start_controls_tab(
			'button_normal',
			[
				'label' => esc_html__( 'Normal', 'shaban-visual-tabs-elementor' ),
			]
		);

		$this->add_control(
			'button_text_color',
			[
				'label' => esc_html__( 'Text Color', 'shaban-visual-tabs-elementor' ),
				'type' => Controls_Manager::COLOR,
				'default' => '#ffffff',
				'selectors' => [
					'{{WRAPPER}} .aet-popup-tab-button' => 'color: {{VALUE}};',
					'{{WRAPPER}} .aet-popup-tab-button svg' => 'fill: currentColor;',
				],
			]
		);

		$this->add_control(
			'button_bg_color',
			[
				'label' => esc_html__( 'Background Color', 'shaban-visual-tabs-elementor' ),
				'type' => Controls_Manager::COLOR,
				'default' => '#111111',
				'selectors' => [
					'{{WRAPPER}} .aet-popup-tab-button' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'button_hover',
			[
				'label' => esc_html__( 'Hover', 'shaban-visual-tabs-elementor' ),
			]
		);

		$this->add_control(
			'button_hover_text_color',
			[
				'label' => esc_html__( 'Text Color', 'shaban-visual-tabs-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .aet-popup-tab-button:hover' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'button_hover_bg_color',
			[
				'label' => esc_html__( 'Background Color', 'shaban-visual-tabs-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .aet-popup-tab-button:hover' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'image_hover_scale',
			[
				'label' => esc_html__( 'Image Hover Scale', 'shaban-visual-tabs-elementor' ),
				'type' => Controls_Manager::SLIDER,
				'range' => [
					'px' => [ 'min' => 1, 'max' => 1.3, 'step' => 0.01 ],
				],
				'default' => [
					'size' => 1.05,
				],
				'selectors' => [
					'{{WRAPPER}} .aet-popup-tab-button:hover .aet-trigger-image' => 'transform: scale({{SIZE}});',
				],
				'condition' => [
					'trigger_type' => [ 'image', 'image_text' ],
				],
			]
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->add_responsive_control(
			'button_padding',
			[
				'label' => esc_html__( 'Padding', 'shaban-visual-tabs-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', 'rem' ],
				'default' => [
					'top' => 14,
					'right' => 24,
					'bottom' => 14,
					'left' => 24,
					'unit' => 'px',
				],
				'selectors' => [
					'{{WRAPPER}} .aet-popup-tab-button' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'button_radius',
			[
				'label' => esc_html__( 'Border Radius', 'shaban-visual-tabs-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'default' => [
					'top' => 8,
					'right' => 8,
					'bottom' => 8,
					'left' => 8,
					'unit' => 'px',
				],
				'selectors' => [
					'{{WRAPPER}} .aet-popup-tab-button' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					'{{WRAPPER}} .aet-trigger-image-wrap' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'content_direction',
			[
				'label' => esc_html__( 'Content Direction', 'shaban-visual-tabs-elementor' ),
				'type' => Controls_Manager::CHOOSE,
				'options' => [
					'row' => [
						'title' => esc_html__( 'Row', 'shaban-visual-tabs-elementor' ),
						'icon' => 'eicon-arrow-right',
					],
					'column' => [
						'title' => esc_html__( 'Column', 'shaban-visual-tabs-elementor' ),
						'icon' => 'eicon-arrow-down',
					],
				],
				'default' => 'row',
				'selectors' => [
					'{{WRAPPER}} .aet-popup-tab-button' => 'flex-direction: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'justify_content',
			[
				'label' => esc_html__( 'Justify Content', 'shaban-visual-tabs-elementor' ),
				'type' => Controls_Manager::SELECT,
				'default' => 'center',
				'options' => [
					'flex-start' => esc_html__( 'Start', 'shaban-visual-tabs-elementor' ),
					'center' => esc_html__( 'Center', 'shaban-visual-tabs-elementor' ),
					'flex-end' => esc_html__( 'End', 'shaban-visual-tabs-elementor' ),
					'space-between' => esc_html__( 'Space Between', 'shaban-visual-tabs-elementor' ),
				],
				'selectors' => [
					'{{WRAPPER}} .aet-popup-tab-button' => 'justify-content: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'align_items',
			[
				'label' => esc_html__( 'Align Items', 'shaban-visual-tabs-elementor' ),
				'type' => Controls_Manager::SELECT,
				'default' => 'center',
				'options' => [
					'flex-start' => esc_html__( 'Start', 'shaban-visual-tabs-elementor' ),
					'center' => esc_html__( 'Center', 'shaban-visual-tabs-elementor' ),
					'flex-end' => esc_html__( 'End', 'shaban-visual-tabs-elementor' ),
					'stretch' => esc_html__( 'Stretch', 'shaban-visual-tabs-elementor' ),
				],
				'selectors' => [
					'{{WRAPPER}} .aet-popup-tab-button' => 'align-items: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'button_typography',
				'selector' => '{{WRAPPER}} .aet-popup-tab-button',
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'button_border',
				'selector' => '{{WRAPPER}} .aet-popup-tab-button',
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name' => 'button_shadow',
				'selector' => '{{WRAPPER}} .aet-popup-tab-button',
			]
		);

		$this->end_controls_section();
	}

	private function render_icon_html( $icon_settings, $class = 'aet-button-icon' ) {
		if ( empty( $icon_settings['value'] ) ) {
			return '';
		}

		ob_start();
		echo '<span class="' . esc_attr( $class ) . '" aria-hidden="true">';
		Icons_Manager::render_icon( $icon_settings, [ 'aria-hidden' => 'true' ] );
		echo '</span>';
		return ob_get_clean();
	}

	private function render_image_html( $settings ) {
		if ( empty( $settings['trigger_image']['url'] ) ) {
			return '';
		}

		$hover_icon_html = '';
		if ( ! empty( $settings['show_hover_icon'] ) && 'yes' === $settings['show_hover_icon'] && ! empty( $settings['hover_icon']['value'] ) ) {
			$hover_icon_html = $this->render_icon_html( $settings['hover_icon'], 'aet-hover-icon' );
		}

		return '<span class="aet-trigger-image-wrap"><img class="aet-trigger-image" src="' . esc_url( $settings['trigger_image']['url'] ) . '" alt="' . esc_attr( ! empty( $settings['button_text'] ) ? $settings['button_text'] : '' ) . '">' . $hover_icon_html . '</span>';
	}

	protected function render() {
		$settings = $this->get_settings_for_display();

		$text = ! empty( $settings['button_text'] ) ? $settings['button_text'] : esc_html__( 'Open Tab', 'shaban-visual-tabs-elementor' );
		$popup_id = ! empty( $settings['popup_id'] ) ? absint( $settings['popup_id'] ) : 0;
		$tab_slug = ! empty( $settings['tab_slug'] ) ? sanitize_title( $settings['tab_slug'] ) : '';
		$trigger_type = ! empty( $settings['trigger_type'] ) ? $settings['trigger_type'] : 'text';
		$allowed_tags = [ 'button', 'div', 'a' ];
		$html_tag     = ( ! empty( $settings['html_tag'] ) && in_array( $settings['html_tag'], $allowed_tags, true ) )
			? $settings['html_tag']
			: 'a';
		// Elementor's popup-open hash action only fires reliably from a real
		// <a href> click, so force an anchor whenever this trigger opens a popup.
		if ( $popup_id > 0 ) {
			$html_tag = 'a';
		}

		$popup_href = '#';
		if ( $popup_id > 0 ) {
			$settings_json = wp_json_encode( [
				'id'     => (string) $popup_id,
				'toggle' => false,
			] );
			$popup_href = '#elementor-action:action=popup:open&settings=' . base64_encode( $settings_json );
		} elseif ( $tab_slug ) {
			$popup_href = '#aet-tab-' . $tab_slug;
		}

		$attrs = [
			'class' => 'aet-popup-tab-button elementor-button elementor-clickable aet-trigger-type-' . $trigger_type,
			'data-aet-tab' => $tab_slug,
			'data-aet-popup-id' => $popup_id,
			'href' => $popup_href,
			'role' => 'button',
			'aria-label' => $text,
		];

		$attr_html = '';
		foreach ( $attrs as $key => $value ) {
			$attr_html .= ' ' . esc_attr( $key ) . '="' . esc_attr( $value ) . '"';
		}

		$icon_html = $this->render_icon_html( $settings['selected_icon'], 'aet-button-icon' );
		$image_html = $this->render_image_html( $settings );
		$text_html = '<span class="aet-button-text">' . esc_html( $text ) . '</span>';

		$content = '';

		if ( 'text' === $trigger_type ) {
			$content = $text_html;
		} elseif ( 'icon' === $trigger_type ) {
			$content = $icon_html;
		} elseif ( 'image' === $trigger_type ) {
			$content = $image_html;
		} elseif ( 'icon_text' === $trigger_type ) {
			$content = ( 'after' === $settings['icon_position'] ) ? $text_html . $icon_html : $icon_html . $text_html;
		} elseif ( 'image_text' === $trigger_type ) {
			if ( 'before' === $settings['media_text_position'] ) {
				$content = $text_html . $image_html;
			} elseif ( 'over' === $settings['media_text_position'] ) {
				$content = '<span class="aet-image-text-overlay-wrap">' . $image_html . '<span class="aet-image-overlay-text">' . esc_html( $text ) . '</span></span>';
			} else {
				$content = $image_html . $text_html;
			}
		}

		?>
		<div class="aet-popup-tab-button-wrap">
			<<?php echo esc_attr( $html_tag ); ?><?php echo $attr_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</<?php echo esc_attr( $html_tag ); ?>>
		</div>
		<?php
	}
}
