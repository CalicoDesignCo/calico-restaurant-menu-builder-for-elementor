<?php
/**
 * Plugin Name:       Calico Restaurant Menu Builder For Elementor
 * Plugin URI:        https://calicodesign.co/plugins/calico-restaurant-menu-builder-for-elementor/
 * Description:       Build responsive restaurant menus in Elementor with section headings, descriptions, prices, and flexible styling controls.
 * Version:           2.1.1
 * Author:            Calico Design
 * Author URI:        https://calicodesign.co/
 * Text Domain:       calico-restaurant-menu-builder-for-elementor
 * Requires at least: 6.5
 * Requires PHP:      7.4
 * Requires Plugins:  elementor
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Elementor tested up to: 4.2.2
 *
 * @package Calico_Restaurant_Menu_Builder_For_Elementor
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'RMBFE_VERSION', '2.1.1' );
define( 'RMBFE_MINIMUM_ELEMENTOR_VERSION', '3.20.0' );
define( 'RMBFE_PATH', plugin_dir_path( __FILE__ ) );
define( 'RMBFE_URL', plugin_dir_url( __FILE__ ) );

/**
 * Main plugin bootstrap.
 */
final class RMBFE_Plugin {

	/**
	 * GitHub update checker instance.
	 *
	 * @var object|null
	 */
	private $update_checker = null;

	/**
	 * Register the plugin bootstrap hook.
	 */
	public function __construct() {
		$this->initialize_update_checker();
		add_action( 'plugins_loaded', array( $this, 'init' ) );
	}

	/**
	 * Register manual plugin updates from the public GitHub repository.
	 *
	 * @return void
	 */
	private function initialize_update_checker() {
		$library_file = RMBFE_PATH . 'vendor/plugin-update-checker/plugin-update-checker.php';

		if ( ! is_readable( $library_file ) ) {
			return;
		}

		require_once $library_file;

		$this->update_checker = \YahnisElsts\PluginUpdateChecker\v5\PucFactory::buildUpdateChecker(
			'https://github.com/CalicoDesignCo/calico-restaurant-menu-builder-for-elementor/',
			__FILE__,
			'calico-restaurant-menu-builder-for-elementor'
		);

		$this->update_checker->setBranch( 'main' );
		$this->update_checker->getVcsApi()->enableReleaseAssets(
			'/^calico-restaurant-menu-builder-for-elementor(?:-v?\d+(?:\.\d+)*)?\.zip$/i'
		);
	}

	/**
	 * Initialize public functionality and Elementor integration.
	 *
	 * @return void
	 */
	public function init() {
		add_action( 'wp_enqueue_scripts', array( $this, 'register_assets' ) );

		add_shortcode( 'rmbfe_restaurant_menu', array( $this, 'shortcode' ) );

		// Backward-compatible alias retained for existing pages.
		add_shortcode( 'restaurant_menu_builder', array( $this, 'shortcode' ) );

		if ( ! did_action( 'elementor/loaded' ) ) {
			return;
		}

		if (
			defined( 'ELEMENTOR_VERSION' ) &&
			version_compare( ELEMENTOR_VERSION, RMBFE_MINIMUM_ELEMENTOR_VERSION, '<' )
		) {
			add_action( 'admin_notices', array( $this, 'admin_notice_unsupported_elementor' ) );
			return;
		}

		add_action( 'elementor/widgets/register', array( $this, 'register_widget' ) );
	}

	/**
	 * Register the frontend stylesheet used by the widget and shortcode.
	 *
	 * @return void
	 */
	public function register_assets() {
		wp_register_style(
			'rmbfe-style',
			RMBFE_URL . 'assets/css/restaurant-menu-builder.css',
			array(),
			RMBFE_VERSION
		);
	}

	/**
	 * Register the Elementor widget.
	 *
	 * @param \Elementor\Widgets_Manager $widgets_manager Elementor widgets manager.
	 * @return void
	 */
	public function register_widget( $widgets_manager ) {
		require_once RMBFE_PATH . 'includes/widget.php';
		$widgets_manager->register( new RMBFE_Restaurant_Menu_Builder_Widget() );
	}

	/**
	 * Display a compatibility notice when Elementor is too old.
	 *
	 * @return void
	 */
	public function admin_notice_unsupported_elementor() {
		if ( ! current_user_can( 'activate_plugins' ) ) {
			return;
		}

		$message = sprintf(
			/* translators: 1: Plugin name. 2: Minimum Elementor version. */
			esc_html__( '%1$s requires Elementor version %2$s or newer. Update Elementor to use the restaurant menu widget.', 'calico-restaurant-menu-builder-for-elementor' ),
			'<strong>' . esc_html__( 'Calico Restaurant Menu Builder For Elementor', 'calico-restaurant-menu-builder-for-elementor' ) . '</strong>',
			esc_html( RMBFE_MINIMUM_ELEMENTOR_VERSION )
		);

		printf(
			'<div class="notice notice-warning"><p>%s</p></div>',
			wp_kses( $message, array( 'strong' => array() ) )
		);
	}

	/**
	 * Render the plain-text shortcode format.
	 *
	 * A line without a pipe is a section heading. Item lines use the format
	 * "Name | Price | Description". A line containing only "---" is a divider.
	 *
	 * @param array|string $atts    Shortcode attributes. Reserved for compatibility.
	 * @param string|null  $content Shortcode content.
	 * @return string
	 */
	public function shortcode( $atts, $content = null ) {
		unset( $atts );

		wp_enqueue_style( 'rmbfe-style' );

		$content = trim( (string) $content );
		if ( '' === $content ) {
			return '';
		}

		$lines = preg_split( '/\r\n|\r|\n/', $content );
		$out   = '<div class="rmbfe-menu rmbfe-shortcode">';

		foreach ( $lines as $line ) {
			$line = trim( $line );
			if ( '' === $line ) {
				continue;
			}

			if ( '---' === $line ) {
				$out .= '<div class="rmbfe-divider" role="separator"></div>';
				continue;
			}

			$parts = array_map( 'trim', explode( '|', $line, 3 ) );

			if ( 1 === count( $parts ) ) {
				$out .= '<h3 class="rmbfe-section-heading">' . esc_html( $parts[0] ) . '</h3>';
				continue;
			}

			$name        = isset( $parts[0] ) ? $parts[0] : '';
			$price       = isset( $parts[1] ) ? $parts[1] : '';
			$description = isset( $parts[2] ) ? $parts[2] : '';
			$line_class  = '' === $price ? ' rmbfe-line-no-price' : '';

			$out .= '<div class="rmbfe-menu-item">';
			$out .= '<div class="rmbfe-line' . esc_attr( $line_class ) . '">';
			$out .= '<span class="rmbfe-name">' . esc_html( $name ) . '</span>';
			$out .= '<span class="rmbfe-leader" aria-hidden="true"></span>';
			$out .= '<span class="rmbfe-price">' . esc_html( $price ) . '</span>';
			$out .= '</div>';

			if ( '' !== $description ) {
				$out .= '<div class="rmbfe-description">' . esc_html( $description ) . '</div>';
			}

			$out .= '</div>';
		}

		$out .= '</div>';

		return $out;
	}
}

new RMBFE_Plugin();
