<?php
/**
 * Interwoven Theme — child of Hello Elementor.
 *
 * @package InterwoveTheme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'IW_THEME_VERSION', '0.3.0' );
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
			background: #122a48;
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

/**
 * Register nav menus.
 */
add_action( 'after_setup_theme', function () {
	register_nav_menus( [
		'iw-header' => 'Header Navigation',
	] );
} );

/**
 * Fallback header menu when no menu is assigned.
 */
function iw_default_header_menu() {
	?>
	<ul class="iw-header__menu">
		<li><a href="https://maps.org/about-maps/">About MAPS</a></li>
		<li><a href="https://maps.org/about-maps/our-mission/">Our Work</a></li>
		<li><a href="https://maps.org/news/">News</a></li>
		<li><a href="https://maps.org/take-action/">Take Action</a></li>
		<li><a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>">Store</a></li>
	</ul>
	<?php
}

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
