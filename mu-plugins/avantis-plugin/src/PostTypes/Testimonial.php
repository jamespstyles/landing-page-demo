<?php
/**
 * Testimonial Post Type
 *
 * @package AvantisPlugin
 */

namespace AvantisPlugin\PostTypes;

use TenupFramework\PostTypes\AbstractPostType;

/**
 * Testimonial post type.
 */
class Testimonial extends AbstractPostType {

	/**
	 * Get the post type name.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'avantis-testimonial';
	}

	/**
	 * Get the singular post type label.
	 *
	 * @return string
	 */
	public function get_singular_label() {
		return esc_html__( 'Testimonial', 'avantis-plugin' );
	}

	/**
	 * Get the plural post type label.
	 *
	 * @return string
	 */
	public function get_plural_label() {
		return esc_html__( 'Testimonials', 'avantis-plugin' );
	}

	/**
	 * Get the menu icon for the post type.
	 *
	 * This can be a base64 encoded SVG, a dashicons class or 'none' to leave it empty so it can be filled with CSS.
	 *
	 * @see https://developer.wordpress.org/resource/dashicons/
	 *
	 * @return string
	 */
	public function get_menu_icon() {
		return 'dashicons-testimonial';
	}

	/**
	 * Can the class be registered?
	 *
	 * @return bool
	 */
	public function can_register() {
		return true;
	}

	/**
	 * Returns the default supported taxonomies. The subclass should declare the
	 * Taxonomies that it supports here if required.
	 *
	 * @return array<string>
	 */
	public function get_supported_taxonomies() {
		return [
			'avantis-testimonial-category',
		];
	}

	/**
	 * Default post type supported feature names.
	 *
	 * @return array<string>
	 */
	public function get_editor_supports() {
		$supports   = parent::get_editor_supports();
		$supports[] = 'custom-fields';

		return $supports;
	}

	/**
	 * Restrict the block template for this post type.
	 *
	 * This only affects the block editor content area (not fields like Title).
	 *
	 * @return array<string>
	 */
	public function get_options() {
		$options = parent::get_options();

		// Ensure the editor starts with exactly one paragraph block.
		$options['template'] = [
			[
				'core/paragraph',
				[
					'placeholder' => 'Insert quote here...',
					'align'        => 'center',
				],
			],
		];
		// Prevent editors from adding/removing/reordering blocks, while still
		// allowing them to edit the paragraph content.
		$options['template_lock'] = 'content';

		return $options;
	}

	/**
	 * Run any code after the post type has been registered.
	 *
	 * @return void
	 */
	public function after_register() {

		// Register the testimonial role meta field.
		register_post_meta(
			$this->get_name(),
			'testimonial_role',
			[
				'show_in_rest'      => true,
				'single'            => true,
				'type'              => 'string',
				'sanitize_callback' => 'sanitize_text_field',
			]
		);
	}
}
