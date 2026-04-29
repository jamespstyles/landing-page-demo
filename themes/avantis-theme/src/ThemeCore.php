<?php
/**
 * ThemeCore module.
 *
 * @package AvantisTheme
 */

namespace AvantisTheme;

use TenupFramework\ModuleInitialization;

/**
 * ThemeCore module.
 *
 * @package AvantisTheme
 */
class ThemeCore {

	/**
	 * Default setup routine
	 *
	 * @return void
	 */
	public function setup() {
		add_action( 'init', [ $this, 'init' ], apply_filters( 'avantis_theme_init_priority', 8 ) );
		add_action( 'init', [ $this, 'register_block_pattern_categories' ] );
		add_action( 'init', [ $this, 'register_theme_patterns' ], 11 );
		add_action( 'after_setup_theme', [ $this, 'i18n' ] );
		add_action( 'after_setup_theme', [ $this, 'theme_setup' ] );

		add_action( 'wp_head', [ $this, 'js_detection' ], 0 );
		add_action( 'wp_head', [ $this, 'scrollbar_detection' ], 0 );

		do_action( 'avantis_theme_loaded' );
	}

	/**
	 * Registers the default textdomain.
	 *
	 * @return void
	 */
	public function i18n() {
		load_theme_textdomain( 'avantis-theme', AVANTIS_THEME_PATH . '/languages' );
	}

	/**
	 * Sets up theme defaults and registers support for various WordPress features.
	 *
	 * @return void
	 */
	public function theme_setup() {
		add_theme_support( 'editor-styles' );
		add_editor_style( '/dist/css/frontend.css' );
		remove_theme_support( 'core-block-patterns' );
	}

	/**
	 * Initializes the plugin and fires an action other plugins can hook into.
	 *
	 * @return void
	 */
	public function init() {
		do_action( 'avantis_theme_before_init' );

		if ( ! class_exists( '\TenupFramework\ModuleInitialization' ) ) {
			add_action(
				'admin_notices',
				function () {
					$class = 'notice notice-error';

					printf(
						'<div class="%1$s"><p>%2$s</p></div>',
						esc_attr( $class ),
						wp_kses_post(
							__(
								'Please ensure the <a href="https://github.com/10up/wp-framework"><code>10up/wp-framework</code></a> composer package is installed.',
								'avantis-plugin'
							)
						)
					);
				}
			);

			return;
		}

		ModuleInitialization::instance()->init_classes( AVANTIS_THEME_INC );
		do_action( 'avantis_theme_init' );
	}

	/**
	 * Registers custom block pattern categories.
	 *
	 * @return void
	 */
	public function register_block_pattern_categories() {
		if ( ! function_exists( 'register_block_pattern_category' ) ) {
			return;
		}

		register_block_pattern_category(
			'landing-page',
			[
				'label' => __( 'Landing Page', 'avantis-theme' ),
			]
		);
	}

	/**
	 * Registers all theme patterns found in the patterns directory.
	 *
	 * @return void
	 */
	public function register_theme_patterns() {
		if ( ! function_exists( 'register_block_pattern' ) ) {
			return;
		}

		$registry      = \WP_Block_Patterns_Registry::get_instance();
		$pattern_files = glob( AVANTIS_THEME_PATH . 'patterns/*.php' );

		if ( empty( $pattern_files ) ) {
			return;
		}

		foreach ( $pattern_files as $file ) {
			$pattern_data = get_file_data(
				$file,
				[
					'title'      => 'Title',
					'slug'       => 'Slug',
					'categories' => 'Categories',
				]
			);
			$slug         = ! empty( $pattern_data['slug'] )
				? $pattern_data['slug']
				: 'avantis-theme/' . sanitize_title( wp_basename( $file, '.php' ) );
			$title        = ! empty( $pattern_data['title'] )
				? $pattern_data['title']
				: ucwords( str_replace( '-', ' ', wp_basename( $file, '.php' ) ) );
			$categories   = ! empty( $pattern_data['categories'] )
				? array_filter( array_map( 'trim', explode( ',', $pattern_data['categories'] ) ) )
				: [ 'landing-page' ];

			if ( $registry->is_registered( $slug ) ) {
				continue;
			}

			ob_start();
			include $file;
			$content = trim( ob_get_clean() );

			if ( empty( $content ) ) {
				continue;
			}

			register_block_pattern(
				$slug,
				[
					'title'      => $title,
					'categories' => $categories,
					'content'    => $content,
				]
			);
		}
	}

	/**
	 * Handles JavaScript detection.
	 *
	 * Adds a `js` class to the root `<html>` element when JavaScript is detected.
	 *
	 * @return void
	 */
	public function js_detection() {

		echo "<script>(function(html){html.className = html.className.replace(/\bno-js\b/,'js')})(document.documentElement);</script>\n";
	}

	/**
	 * Handles scrollbar width detection.
	 *
	 * Adds a JavaScript event listener to the DOMContentLoaded event. When the DOM is fully loaded,
	 * it calculates the width of the scrollbar and sets a CSS variable `--wp--custom--scrollbar-width` with the width.
	 * It also adds an event listener to the window resize event to update the scrollbar width when the window is
	 * resized.
	 *
	 * @return void
	 */
	public function scrollbar_detection() {
		echo '<script>window.addEventListener("DOMContentLoaded",()=>{const t=()=>window.innerWidth-document.body.clientWidth;const e=()=>{document.documentElement.style.setProperty("--wp--custom--scrollbar-width",`${t()}px`)};e();});</script>' . "\n";
	}

	/**
	 * Get an initialized class by its full class name, including namespace.
	 *
	 * @param string $class_name The class name including the namespace.
	 *
	 * @return false|\TenupFramework\ModuleInterface
	 */
	public static function get_module( $class_name ) {
		return \TenupFramework\ModuleInitialization::get_module( $class_name );
	}
}
