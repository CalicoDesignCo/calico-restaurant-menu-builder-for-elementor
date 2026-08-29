<?php
/**
 * Elementor restaurant menu widget.
 *
 * @package Restaurant_Menu_Builder_For_Elementor
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Calico Restaurant Menu Builder widget.
 */
class RMBFE_Restaurant_Menu_Builder_Widget extends \Elementor\Widget_Base {

	/**
	 * Get the stable Elementor widget identifier.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'rmbfe_restaurant_menu_builder';
	}

	/**
	 * Get the widget title.
	 *
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'Calico Restaurant Menu Builder', 'calico-restaurant-menu-builder-for-elementor' );
	}

	/**
	 * Get the Elementor icon identifier.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-menu-card';
	}

	/**
	 * Get widget categories.
	 *
	 * @return array
	 */
	public function get_categories() {
		return array( 'general' );
	}

	/**
	 * Get frontend stylesheet dependencies.
	 *
	 * @return array
	 */
	public function get_style_depends() {
		return array( 'rmbfe-style' );
	}

	/**
	 * Register widget controls.
	 *
	 * Existing control IDs are retained for backward compatibility.
	 *
	 * @return void
	 */
	protected function register_controls() {
		$this->start_controls_section(
			'content_section',
			array(
				'label' => esc_html__( 'Menu Rows', 'calico-restaurant-menu-builder-for-elementor' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$repeater = new \Elementor\Repeater();

		$repeater->add_control(
			'row_type',
			array(
				'label'   => esc_html__( 'Row Type', 'calico-restaurant-menu-builder-for-elementor' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'item',
				'options' => array(
					'section'     => esc_html__( 'Section Heading', 'calico-restaurant-menu-builder-for-elementor' ),
					'item'        => esc_html__( 'Menu Item', 'calico-restaurant-menu-builder-for-elementor' ),
					'multi_price' => esc_html__( 'Menu Item: Multiple Prices', 'calico-restaurant-menu-builder-for-elementor' ),
					'note'        => esc_html__( 'Note', 'calico-restaurant-menu-builder-for-elementor' ),
					'divider'     => esc_html__( 'Divider', 'calico-restaurant-menu-builder-for-elementor' ),
					'spacer'      => esc_html__( 'Spacer', 'calico-restaurant-menu-builder-for-elementor' ),
				),
			)
		);

		$repeater->add_control(
			'section_title',
			array(
				'label'     => esc_html__( 'Section Heading', 'calico-restaurant-menu-builder-for-elementor' ),
				'type'      => \Elementor\Controls_Manager::TEXT,
				'default'   => esc_html__( 'Appetizers & Sides', 'calico-restaurant-menu-builder-for-elementor' ),
				'condition' => array(
					'row_type' => 'section',
				),
			)
		);

		$repeater->add_control(
			'section_heading_tag',
			array(
				'label'     => esc_html__( 'Heading HTML Tag', 'calico-restaurant-menu-builder-for-elementor' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'h3',
				'options'   => array(
					'h2'  => 'H2',
					'h3'  => 'H3',
					'h4'  => 'H4',
					'h5'  => 'H5',
					'h6'  => 'H6',
					'div' => 'DIV',
				),
				'condition' => array(
					'row_type' => 'section',
				),
			)
		);

		$repeater->add_control(
			'item_name',
			array(
				'label'     => esc_html__( 'Item Name', 'calico-restaurant-menu-builder-for-elementor' ),
				'type'      => \Elementor\Controls_Manager::TEXT,
				'default'   => esc_html__( 'Hand Cut French Fries', 'calico-restaurant-menu-builder-for-elementor' ),
				'condition' => array(
					'row_type' => array( 'item', 'multi_price' ),
				),
			)
		);

		$repeater->add_control(
			'item_price',
			array(
				'label'     => esc_html__( 'Price', 'calico-restaurant-menu-builder-for-elementor' ),
				'type'      => \Elementor\Controls_Manager::TEXT,
				'default'   => '$3.95',
				'condition' => array(
					'row_type' => 'item',
				),
			)
		);

		$repeater->add_control(
			'item_description',
			array(
				'label'     => esc_html__( 'Description', 'calico-restaurant-menu-builder-for-elementor' ),
				'type'      => \Elementor\Controls_Manager::TEXTAREA,
				'default'   => '',
				'condition' => array(
					'row_type' => array( 'item', 'multi_price' ),
				),
			)
		);

		$repeater->add_control(
			'price_lines',
			array(
				'label'       => esc_html__( 'Price Lines', 'calico-restaurant-menu-builder-for-elementor' ),
				'description' => esc_html__( 'One option per line. Format: Label | Price. Example: Six | $6.50', 'calico-restaurant-menu-builder-for-elementor' ),
				'type'        => \Elementor\Controls_Manager::TEXTAREA,
				'default'     => "Six | $6.50\nTwelve | $11.50",
				'condition'   => array(
					'row_type' => 'multi_price',
				),
			)
		);

		$repeater->add_control(
			'note_text',
			array(
				'label'     => esc_html__( 'Note Text', 'calico-restaurant-menu-builder-for-elementor' ),
				'type'      => \Elementor\Controls_Manager::TEXTAREA,
				'default'   => esc_html__( 'Add cheese on side $0.75', 'calico-restaurant-menu-builder-for-elementor' ),
				'condition' => array(
					'row_type' => 'note',
				),
			)
		);

		$repeater->add_control(
			'spacer_height',
			array(
				'label'     => esc_html__( 'Spacer Height', 'calico-restaurant-menu-builder-for-elementor' ),
				'type'      => \Elementor\Controls_Manager::SLIDER,
				'range'     => array(
					'px' => array(
						'min' => 0,
						'max' => 120,
					),
				),
				'default'   => array(
					'unit' => 'px',
					'size' => 24,
				),
				'condition' => array(
					'row_type' => 'spacer',
				),
			)
		);

		$title_multi_price = esc_html__( 'Multiple Prices', 'calico-restaurant-menu-builder-for-elementor' );
		$title_note        = esc_html__( 'Note', 'calico-restaurant-menu-builder-for-elementor' );
		$title_divider     = esc_html__( 'Divider', 'calico-restaurant-menu-builder-for-elementor' );
		$title_spacer      = esc_html__( 'Spacer', 'calico-restaurant-menu-builder-for-elementor' );

		$repeater_title = '<# if (row_type === "section") { #>{{{ section_title }}}<# } else if (row_type === "multi_price") { #>{{{ item_name }}} - ' . $title_multi_price . '<# } else if (row_type === "note") { #>' . $title_note . '<# } else if (row_type === "divider") { #>' . $title_divider . '<# } else if (row_type === "spacer") { #>' . $title_spacer . '<# } else { #>{{{ item_name }}}<# } #>';

		$this->add_control(
			'rows',
			array(
				'label'       => esc_html__( 'Rows', 'calico-restaurant-menu-builder-for-elementor' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => $repeater_title,
				'default'     => array(
					array(
						'row_type'     => 'section',
						'section_title' => esc_html__( 'Appetizers & Sides', 'calico-restaurant-menu-builder-for-elementor' ),
					),
					array(
						'row_type'   => 'multi_price',
						'item_name'  => esc_html__( 'Mozzarella Sticks with Marinara Sauce', 'calico-restaurant-menu-builder-for-elementor' ),
						'price_lines' => "Six | $6.50\nTwelve | $11.50",
					),
					array(
						'row_type'        => 'multi_price',
						'item_name'       => esc_html__( 'Chicken Tenders', 'calico-restaurant-menu-builder-for-elementor' ),
						'price_lines'     => "Three | $6.75\nSix | $9.75\nWith Fries - Three | $9.75\nWith Fries - Six | $12.75",
						'item_description' => esc_html__( 'BBQ - Ranch - Hot Sauce', 'calico-restaurant-menu-builder-for-elementor' ),
					),
					array(
						'row_type'  => 'item',
						'item_name' => esc_html__( 'Hand Cut French Fries', 'calico-restaurant-menu-builder-for-elementor' ),
						'item_price' => '$3.95',
					),
					array(
						'row_type' => 'note',
						'note_text' => esc_html__( 'Add cheese on side $0.75', 'calico-restaurant-menu-builder-for-elementor' ),
					),
				),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'layout_section',
			array(
				'label' => esc_html__( 'Layout', 'calico-restaurant-menu-builder-for-elementor' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_responsive_control(
			'row_gap',
			array(
				'label'      => esc_html__( 'Row Spacing', 'calico-restaurant-menu-builder-for-elementor' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'em', 'rem' ),
				'range'      => array(
					'px'  => array( 'min' => 0, 'max' => 80 ),
					'em'  => array( 'min' => 0, 'max' => 5 ),
					'rem' => array( 'min' => 0, 'max' => 5 ),
				),
				'default'    => array(
					'unit' => 'px',
					'size' => 12,
				),
				'selectors'  => array(
					'{{WRAPPER}} .rmbfe-menu' => '--rmbfe-row-gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'leader_gap',
			array(
				'label'      => esc_html__( 'Space Around Dots', 'calico-restaurant-menu-builder-for-elementor' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'em', 'rem' ),
				'range'      => array(
					'px'  => array( 'min' => 0, 'max' => 40 ),
					'em'  => array( 'min' => 0, 'max' => 3 ),
					'rem' => array( 'min' => 0, 'max' => 3 ),
				),
				'default'    => array(
					'unit' => 'px',
					'size' => 8,
				),
				'selectors'  => array(
					'{{WRAPPER}} .rmbfe-menu' => '--rmbfe-leader-gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'multi_price_indent',
			array(
				'label'          => esc_html__( 'Multi-Price Indent', 'calico-restaurant-menu-builder-for-elementor' ),
				'type'           => \Elementor\Controls_Manager::SLIDER,
				'size_units'     => array( 'px', 'em', 'rem' ),
				'range'          => array(
					'px'  => array( 'min' => 0, 'max' => 160 ),
					'em'  => array( 'min' => 0, 'max' => 10 ),
					'rem' => array( 'min' => 0, 'max' => 10 ),
				),
				'default'        => array(
					'unit' => 'px',
					'size' => 24,
				),
				'mobile_default' => array(
					'unit' => 'px',
					'size' => 0,
				),
				'selectors'      => array(
					'{{WRAPPER}} .rmbfe-menu' => '--rmbfe-multi-indent: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'mobile_behavior',
			array(
				'label'   => esc_html__( 'Mobile Behavior', 'calico-restaurant-menu-builder-for-elementor' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'keep',
				'options' => array(
					'keep'      => esc_html__( 'Keep leader dots', 'calico-restaurant-menu-builder-for-elementor' ),
					'stack'     => esc_html__( 'Stack price under item', 'calico-restaurant-menu-builder-for-elementor' ),
					'hide_dots' => esc_html__( 'Hide dots only', 'calico-restaurant-menu-builder-for-elementor' ),
				),
			)
		);

		$this->end_controls_section();

		$this->register_section_style_controls();
		$this->register_item_style_controls();
		$this->register_dot_style_controls();
		$this->register_note_style_controls();
	}

	/**
	 * Register section heading style controls.
	 *
	 * @return void
	 */
	private function register_section_style_controls() {
		$this->start_controls_section(
			'section_style',
			array(
				'label' => esc_html__( 'Section Headings', 'calico-restaurant-menu-builder-for-elementor' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'section_color',
			array(
				'label'     => esc_html__( 'Color', 'calico-restaurant-menu-builder-for-elementor' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#111111',
				'selectors' => array(
					'{{WRAPPER}} .rmbfe-section-heading' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'section_typography',
				'selector' => '{{WRAPPER}} .rmbfe-section-heading',
			)
		);

		$this->add_responsive_control(
			'section_spacing',
			array(
				'label'     => esc_html__( 'Section Bottom Spacing', 'calico-restaurant-menu-builder-for-elementor' ),
				'type'      => \Elementor\Controls_Manager::SLIDER,
				'range'     => array(
					'px' => array( 'min' => 0, 'max' => 80 ),
				),
				'default'   => array(
					'unit' => 'px',
					'size' => 16,
				),
				'selectors' => array(
					'{{WRAPPER}} .rmbfe-section-heading' => 'margin-block-end: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Register menu item and price style controls.
	 *
	 * @return void
	 */
	private function register_item_style_controls() {
		$this->start_controls_section(
			'item_style',
			array(
				'label' => esc_html__( 'Items & Prices', 'calico-restaurant-menu-builder-for-elementor' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'item_color',
			array(
				'label'     => esc_html__( 'Item Color', 'calico-restaurant-menu-builder-for-elementor' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#111111',
				'selectors' => array(
					'{{WRAPPER}} .rmbfe-name, {{WRAPPER}} .rmbfe-main-name' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'item_typography',
				'selector' => '{{WRAPPER}} .rmbfe-name, {{WRAPPER}} .rmbfe-main-name',
			)
		);

		$this->add_control(
			'multi_option_color',
			array(
				'label'     => esc_html__( 'Multi-Price Option Color', 'calico-restaurant-menu-builder-for-elementor' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#111111',
				'selectors' => array(
					'{{WRAPPER}} .rmbfe-option-name' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'multi_option_typography',
				'label'    => esc_html__( 'Multi-Price Option Typography', 'calico-restaurant-menu-builder-for-elementor' ),
				'selector' => '{{WRAPPER}} .rmbfe-option-name',
			)
		);

		$this->add_control(
			'price_color',
			array(
				'label'     => esc_html__( 'Price Color', 'calico-restaurant-menu-builder-for-elementor' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#111111',
				'selectors' => array(
					'{{WRAPPER}} .rmbfe-price, {{WRAPPER}} .rmbfe-option-price' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'price_typography',
				'selector' => '{{WRAPPER}} .rmbfe-price, {{WRAPPER}} .rmbfe-option-price',
			)
		);

		$this->add_control(
			'multi_option_price_color',
			array(
				'label'     => esc_html__( 'Multi-Price Price Color', 'calico-restaurant-menu-builder-for-elementor' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#111111',
				'selectors' => array(
					'{{WRAPPER}} .rmbfe-option-price' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'multi_option_price_typography',
				'label'    => esc_html__( 'Multi-Price Price Typography', 'calico-restaurant-menu-builder-for-elementor' ),
				'selector' => '{{WRAPPER}} .rmbfe-option-price',
			)
		);

		$this->add_control(
			'description_color',
			array(
				'label'     => esc_html__( 'Description Color', 'calico-restaurant-menu-builder-for-elementor' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#666666',
				'selectors' => array(
					'{{WRAPPER}} .rmbfe-description' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'description_typography',
				'selector' => '{{WRAPPER}} .rmbfe-description',
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Register leader dot style controls.
	 *
	 * @return void
	 */
	private function register_dot_style_controls() {
		$this->start_controls_section(
			'dots_style',
			array(
				'label' => esc_html__( 'Leader Dots', 'calico-restaurant-menu-builder-for-elementor' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'dots_enabled',
			array(
				'label'        => esc_html__( 'Show Leader Dots', 'calico-restaurant-menu-builder-for-elementor' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
			)
		);

		$this->add_control(
			'dot_color',
			array(
				'label'     => esc_html__( 'Dot Color', 'calico-restaurant-menu-builder-for-elementor' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#999999',
				'selectors' => array(
					'{{WRAPPER}} .rmbfe-menu' => '--rmbfe-dot-color: {{VALUE}};',
				),
				'condition' => array(
					'dots_enabled' => 'yes',
				),
			)
		);

		$this->add_control(
			'dot_size',
			array(
				'label'     => esc_html__( 'Dot Size', 'calico-restaurant-menu-builder-for-elementor' ),
				'type'      => \Elementor\Controls_Manager::SLIDER,
				'range'     => array(
					'px' => array( 'min' => 1, 'max' => 8 ),
				),
				'default'   => array(
					'unit' => 'px',
					'size' => 2,
				),
				'selectors' => array(
					'{{WRAPPER}} .rmbfe-menu' => '--rmbfe-dot-size: {{SIZE}}{{UNIT}};',
				),
				'condition' => array(
					'dots_enabled' => 'yes',
				),
			)
		);

		$this->add_control(
			'dot_spacing',
			array(
				'label'     => esc_html__( 'Dot Spacing', 'calico-restaurant-menu-builder-for-elementor' ),
				'type'      => \Elementor\Controls_Manager::SLIDER,
				'range'     => array(
					'px' => array( 'min' => 2, 'max' => 20 ),
				),
				'default'   => array(
					'unit' => 'px',
					'size' => 6,
				),
				'selectors' => array(
					'{{WRAPPER}} .rmbfe-menu' => '--rmbfe-dot-spacing: {{SIZE}}{{UNIT}};',
				),
				'condition' => array(
					'dots_enabled' => 'yes',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Register note, divider, and spacer style controls.
	 *
	 * @return void
	 */
	private function register_note_style_controls() {
		$this->start_controls_section(
			'notes_style',
			array(
				'label' => esc_html__( 'Notes, Dividers & Spacers', 'calico-restaurant-menu-builder-for-elementor' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'note_color',
			array(
				'label'     => esc_html__( 'Note Color', 'calico-restaurant-menu-builder-for-elementor' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#666666',
				'selectors' => array(
					'{{WRAPPER}} .rmbfe-note' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'note_typography',
				'selector' => '{{WRAPPER}} .rmbfe-note',
			)
		);

		$this->add_control(
			'divider_color',
			array(
				'label'     => esc_html__( 'Divider Color', 'calico-restaurant-menu-builder-for-elementor' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#cccccc',
				'selectors' => array(
					'{{WRAPPER}} .rmbfe-divider' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'divider_height',
			array(
				'label'     => esc_html__( 'Divider Height', 'calico-restaurant-menu-builder-for-elementor' ),
				'type'      => \Elementor\Controls_Manager::SLIDER,
				'range'     => array(
					'px' => array( 'min' => 1, 'max' => 12 ),
				),
				'default'   => array(
					'unit' => 'px',
					'size' => 1,
				),
				'selectors' => array(
					'{{WRAPPER}} .rmbfe-divider' => 'height: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Render one name-to-price line.
	 *
	 * @param string $left        Left-side text.
	 * @param string $right       Right-side text.
	 * @param string $left_class  Left-side class.
	 * @param string $right_class Right-side class.
	 * @param bool   $show_dots   Whether the leader may display dots.
	 * @return void
	 */
	private function render_leader_line( $left, $right, $left_class = 'rmbfe-name', $right_class = 'rmbfe-price', $show_dots = true ) {
		$line_classes = array( 'rmbfe-line' );

		if ( '' === trim( (string) $right ) ) {
			$line_classes[] = 'rmbfe-line-no-price';
		}

		echo '<div class="' . esc_attr( implode( ' ', $line_classes ) ) . '">';
		echo '<span class="' . esc_attr( $left_class ) . '">' . esc_html( $left ) . '</span>';

		if ( $show_dots ) {
			echo '<span class="rmbfe-leader" aria-hidden="true"></span>';
		} else {
			echo '<span class="rmbfe-leader rmbfe-leader-hidden" aria-hidden="true"></span>';
		}

		echo '<span class="' . esc_attr( $right_class ) . '">' . esc_html( $right ) . '</span>';
		echo '</div>';
	}

	/**
	 * Render the widget frontend.
	 *
	 * @return void
	 */
	protected function render() {
		$settings = $this->get_settings_for_display();
		$classes  = array( 'rmbfe-menu' );

		if ( empty( $settings['dots_enabled'] ) || 'yes' !== $settings['dots_enabled'] ) {
			$classes[] = 'rmbfe-no-dots';
		}

		$mobile = ! empty( $settings['mobile_behavior'] ) ? $settings['mobile_behavior'] : 'keep';
		if ( ! in_array( $mobile, array( 'keep', 'stack', 'hide_dots' ), true ) ) {
			$mobile = 'keep';
		}
		$classes[] = 'rmbfe-mobile-' . $mobile;

		echo '<div class="' . esc_attr( implode( ' ', $classes ) ) . '">';

		if ( empty( $settings['rows'] ) ) {
			if ( \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
				echo '<div class="rmbfe-empty-state">' . esc_html__( 'Add menu rows in the Content panel to build your restaurant menu.', 'calico-restaurant-menu-builder-for-elementor' ) . '</div>';
			}
			echo '</div>';
			return;
		}

		foreach ( $settings['rows'] as $row ) {
			$type = ! empty( $row['row_type'] ) ? $row['row_type'] : 'item';
			if ( ! in_array( $type, array( 'section', 'item', 'multi_price', 'note', 'divider', 'spacer' ), true ) ) {
				$type = 'item';
			}

			if ( 'section' === $type ) {
				$title = ! empty( $row['section_title'] ) ? $row['section_title'] : '';
				$tag   = ! empty( $row['section_heading_tag'] ) ? strtolower( $row['section_heading_tag'] ) : 'h3';
				if ( ! in_array( $tag, array( 'h2', 'h3', 'h4', 'h5', 'h6', 'div' ), true ) ) {
					$tag = 'h3';
				}

				printf(
					'<%1$s class="rmbfe-section-heading">%2$s</%1$s>',
					esc_attr( $tag ),
					esc_html( $title )
				);
				continue;
			}

			if ( 'divider' === $type ) {
				echo '<div class="rmbfe-divider" role="separator"></div>';
				continue;
			}

			if ( 'spacer' === $type ) {
				$height = isset( $row['spacer_height']['size'] ) ? (float) $row['spacer_height']['size'] : 24;
				$height = min( 120, max( 0, $height ) );
				echo '<div class="rmbfe-spacer" aria-hidden="true" style="height:' . esc_attr( $height ) . 'px"></div>';
				continue;
			}

			if ( 'note' === $type ) {
				$note = ! empty( $row['note_text'] ) ? $row['note_text'] : '';
				echo '<div class="rmbfe-note">' . esc_html( $note ) . '</div>';
				continue;
			}

			if ( 'multi_price' === $type ) {
				$name  = ! empty( $row['item_name'] ) ? $row['item_name'] : '';
				$desc  = ! empty( $row['item_description'] ) ? $row['item_description'] : '';
				$lines = ! empty( $row['price_lines'] ) ? preg_split( '/\r\n|\r|\n/', $row['price_lines'] ) : array();

				echo '<div class="rmbfe-menu-item rmbfe-multi-price">';
				echo '<div class="rmbfe-main-name">' . esc_html( $name ) . '</div>';

				if ( '' !== $desc ) {
					echo '<div class="rmbfe-description">' . esc_html( $desc ) . '</div>';
				}

				echo '<div class="rmbfe-price-options">';

				foreach ( $lines as $line ) {
					$line = trim( $line );
					if ( '' === $line ) {
						continue;
					}

					$parts = array_map( 'trim', explode( '|', $line, 2 ) );
					$label = isset( $parts[0] ) ? $parts[0] : '';
					$price = isset( $parts[1] ) ? $parts[1] : '';

					$this->render_leader_line( $label, $price, 'rmbfe-option-name', 'rmbfe-option-price' );
				}

				echo '</div>';
				echo '</div>';
				continue;
			}

			$name  = ! empty( $row['item_name'] ) ? $row['item_name'] : '';
			$price = ! empty( $row['item_price'] ) ? $row['item_price'] : '';
			$desc  = ! empty( $row['item_description'] ) ? $row['item_description'] : '';

			echo '<div class="rmbfe-menu-item">';
			$this->render_leader_line( $name, $price );

			if ( '' !== $desc ) {
				echo '<div class="rmbfe-description">' . esc_html( $desc ) . '</div>';
			}

			echo '</div>';
		}

		echo '</div>';
	}
}
