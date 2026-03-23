<?php
/**
 * Interwoven Theme — child of Hello Elementor.
 *
 * @package InterwoveTheme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'IW_THEME_VERSION', '0.1.0' );
define( 'IW_THEME_DIR', get_stylesheet_directory() );
define( 'IW_THEME_URL', get_stylesheet_directory_uri() );

/**
 * Enqueue parent + child styles.
 */
add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style(
		'hello-elementor',
		get_template_directory_uri() . '/style.css',
		[],
		wp_get_theme( 'hello-elementor' )->get( 'Version' )
	);

	wp_enqueue_style(
		'interwoven-theme',
		IW_THEME_URL . '/style.css',
		[ 'hello-elementor' ],
		IW_THEME_VERSION
	);
} );
