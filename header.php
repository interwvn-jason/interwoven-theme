<?php
/**
 * Header template — Interwoven Theme.
 *
 * @package InterwoveTheme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>

<?php wp_body_open(); ?>

<header class="iw-header">
	<div class="iw-header__inner">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="iw-header__logo">
			<?php
			$logo_id = get_theme_mod( 'custom_logo' );
			if ( $logo_id ) {
				echo wp_get_attachment_image( $logo_id, 'medium', false, [ 'alt' => get_bloginfo( 'name' ) ] );
			} else {
				echo '<span class="iw-header__site-name">' . esc_html( get_bloginfo( 'name' ) ) . '</span>';
			}
			?>
		</a>
		<nav class="iw-header__nav">
			<?php
			wp_nav_menu( [
				'theme_location' => 'iw-header',
				'fallback_cb'    => 'iw_default_header_menu',
				'container'      => false,
				'menu_class'     => 'iw-header__menu',
				'depth'          => 1,
			] );
			?>
		</nav>
	</div>
</header>
