<?php
/**
 * Interwoven Theme — child of Hello Elementor.
 *
 * @package InterwoveTheme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'IW_THEME_VERSION', '0.2.0' );
define( 'IW_THEME_DIR', get_stylesheet_directory() );
define( 'IW_THEME_URL', get_stylesheet_directory_uri() );

/**
 * Enqueue parent + child styles.
 */
/**
 * Custom admin color: Interwoven blue instead of default black.
 */
add_action( 'admin_head', function () {
	?>
	<style>
		#wpadminbar,
		#adminmenuback,
		#adminmenuwrap,
		#adminmenu,
		#adminmenu .wp-submenu {
			background: #003293;
		}
		#adminmenu a {
			color: #fff;
		}
		#adminmenu .wp-submenu a {
			color: rgba(255,255,255,.7);
		}
		#adminmenu .wp-submenu a:hover,
		#adminmenu .wp-submenu a:focus {
			color: #fff;
		}
		#adminmenu li.current a.current,
		#adminmenu li.wp-has-current-submenu a.wp-has-current-submenu {
			background: rgba(255,255,255,.15);
			color: #fff;
		}
		#wpadminbar .ab-top-menu > li:hover > .ab-item,
		#wpadminbar .ab-top-menu > li > .ab-item:focus {
			background: rgba(255,255,255,.15);
			color: #fff;
		}
	</style>
	<?php
} );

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
