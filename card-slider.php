<?php
/**
 * Plugin Name: Elementor Responsive Container Slider Addon
 * Description: Transforms Elementor containers, sections, or saved templates into a premium responsive slider, grid, or continuous marquee.
 * Version:     1.0.0
 * Author:      Sunill Sharma
 * Author URI:  https://dedicateddesiger.in
 * Text Domain: card-slider-addon
 * Domain Path: /languages
 */

if (!defined('ABSPATH')) {
	exit; // Exit if accessed directly.
}

/**
 * Main Card Slider Addon Class
 */
final class Card_Slider_Addon
{

	/**
	 * Minimum Elementor Version
	 */
	const MINIMUM_ELEMENTOR_VERSION = '3.10.0';

	/**
	 * Instance
	 *
	 * @var Card_Slider_Addon
	 */
	private static $_instance = null;

	/**
	 * Get Instance
	 */
	public static function get_instance()
	{
		if (is_null(self::$_instance)) {
			self::$_instance = new self();
		}
		return self::$_instance;
	}

	/**
	 * Constructor
	 */
	public function __construct()
	{
		add_action('plugins_loaded', [$this, 'init']);
	}

	/**
	 * Initialize the plugin
	 */
	public function init()
	{
		// Check if Elementor is installed and active
		if (!did_action('elementor/loaded')) {
			add_action('admin_notices', [$this, 'admin_notice_missing_elementor']);
			return;
		}

		// Check Elementor version
		if (!version_compare(ELEMENTOR_VERSION, self::MINIMUM_ELEMENTOR_VERSION, '>=')) {
			add_action('admin_notices', [$this, 'admin_notice_minimum_elementor_version']);
			return;
		}

		// Register hooks
		add_action('elementor/widgets/register', [$this, 'register_widgets']);
		add_action('elementor/frontend/after_register_scripts', [$this, 'register_frontend_scripts']);
		add_action('elementor/frontend/after_register_styles', [$this, 'register_frontend_styles']);
		add_action('elementor/editor/after_enqueue_scripts', [$this, 'enqueue_editor_scripts']);
	}

	/**
	 * Admin Notice: Missing Elementor
	 */
	public function admin_notice_missing_elementor()
	{
		if (isset($_GET['activate'])) {
			unset($_GET['activate']);
		}

		$message = sprintf(
			/* translators: 1: Plugin name 2: Elementor */
			esc_html__('"%1$s" requires "%2$s" to be installed and activated.', 'card-slider-addon'),
			'<strong>' . esc_html__('Elementor Responsive Container Slider Addon', 'card-slider-addon') . '</strong>',
			'<strong>' . esc_html__('Elementor', 'card-slider-addon') . '</strong>'
		);

		printf('<div class="notice notice-warning is-dismissible"><p>%s</p></div>', $message);
	}

	/**
	 * Admin Notice: Minimum Elementor Version
	 */
	public function admin_notice_minimum_elementor_version()
	{
		if (isset($_GET['activate'])) {
			unset($_GET['activate']);
		}

		$message = sprintf(
			/* translators: 1: Plugin name 2: Elementor 3: Required version */
			esc_html__('"%1$s" requires "%2$s" version %3$s or greater.', 'card-slider-addon'),
			'<strong>' . esc_html__('Elementor Responsive Container Slider Addon', 'card-slider-addon') . '</strong>',
			'<strong>' . esc_html__('Elementor', 'card-slider-addon') . '</strong>',
			self::MINIMUM_ELEMENTOR_VERSION
		);

		printf('<div class="notice notice-warning is-dismissible"><p>%s</p></div>', $message);
	}

	/**
	 * Register Widget Scripts
	 */
	public function register_frontend_scripts()
	{
		wp_register_script(
			'card-slider-frontend',
			plugins_url('assets/js/frontend.js', __FILE__),
			['jquery', 'swiper'],
			'1.0.0',
			true
		);
	}

	/**
	 * Register Widget Styles
	 */
	public function register_frontend_styles()
	{
		wp_register_style(
			'card-slider-frontend',
			plugins_url('assets/css/frontend.css', __FILE__),
			[],
			'1.0.0'
		);
	}

	/**
	 * Enqueue Editor Scripts for Nested Element support
	 */
	public function enqueue_editor_scripts()
	{
		wp_enqueue_script(
			'card-slider-editor',
			plugins_url('assets/js/editor.js', __FILE__),
			['elementor-editor'],
			'1.0.0',
			true
		);
	}

	/**
	 * Register Widgets
	 *
	 * @param \Elementor\Widgets_Manager $widgets_manager
	 */
	public function register_widgets($widgets_manager)
	{
		require_once __DIR__ . '/includes/widget-card-slider.php';
		$widgets_manager->register(new \Card_Slider_Widget());
	}
}

// Instantiate plugin class
Card_Slider_Addon::get_instance();
