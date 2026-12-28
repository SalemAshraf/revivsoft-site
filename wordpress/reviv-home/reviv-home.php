<?php
/**
 * Plugin Name: Reviv Home
 * Description: New Arabic and English homepage for revivsoft.com. The header menus and the footer stay the theme's own. Deactivate to get the previous homepage back.
 * Version: 1.0.0
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * Author: Reviv Solutions
 */

defined( 'ABSPATH' ) || exit;

const REVIV_HOME_VERSION = '1.0.0';

/**
 * Language of the homepage being requested, or an empty string on any other page.
 */
function reviv_home_lang(): string {
	if ( is_front_page() ) {
		return 'en';
	}
	return is_page() && 'ar' === get_page_uri( get_queried_object_id() ) ? 'ar' : '';
}

/**
 * Renders the new content of <main>.
 */
function reviv_home_render( string $lang ): string {
	$t    = require __DIR__ . "/lang/$lang.php";
	$base = home_url( 'ar' === $lang ? '/ar/' : '/' );
	$img  = plugins_url( 'img/', __FILE__ );
	ob_start();
	require __DIR__ . '/template.php';
	return ob_get_clean();
}

/**
 * Puts the new content inside the theme's <main> and leaves everything around it as it is.
 */
function reviv_home_swap( string $html, string $lang, string $content ): string {
	$open  = strpos( $html, '<main' );
	$start = false === $open ? false : strpos( $html, '>', $open );
	$end   = strrpos( $html, '</main>' );
	if ( false === $start || false === $end || $end < $start ) {
		return $html; // Unknown markup: keep the theme's own homepage.
	}

	// The call to action in the header says the same as the one on the page.
	$t    = [
		'ar' => [ 'احجز أوديت مجاني 15 دقيقة', 'احجز استشارة مجانية' ],
		'en' => [ 'Book a free 15-min audit', 'Book a free consultation' ],
	][ $lang ];
	$head = str_replace( $t[0], $t[1], substr( $html, 0, $start + 1 ) );

	return $head . "\n" . $content . substr( $html, $end );
}

add_action(
	'template_redirect',
	function () {
		$lang = reviv_home_lang();
		if ( ! $lang || is_feed() || is_embed() ) {
			return;
		}
		// Rendered here because output buffering is not allowed inside an output buffer callback.
		$content = reviv_home_render( $lang );
		ob_start( fn( $html ) => reviv_home_swap( $html, $lang, $content ) );
	},
	0
);

add_action(
	'wp_enqueue_scripts',
	function () {
		if ( reviv_home_lang() ) {
			wp_enqueue_style( 'reviv-home', plugins_url( 'home.css', __FILE__ ), [], REVIV_HOME_VERSION );
		}
	},
	100
);

add_action(
	'wp_head',
	function () {
		if ( reviv_home_lang() ) {
			$img = plugins_url( 'img/', __FILE__ );
			printf(
				'<link rel="preload" as="image" type="image/webp" href="%1$shero.webp" imagesrcset="%1$shero-m.webp 1200w, %1$shero.webp 2000w" imagesizes="(max-width:700px) 980px, 1640px" fetchpriority="high">' . "\n",
				esc_url( $img )
			);
		}
	},
	1
);

/**
 * Clears full-page caches, so visitors see the change as soon as the plugin is switched on or off.
 */
function reviv_home_purge(): void {
	do_action( 'litespeed_purge_all' );
	if ( function_exists( 'wp_cache_flush' ) ) {
		wp_cache_flush();
	}
}
register_activation_hook( __FILE__, 'reviv_home_purge' );
register_deactivation_hook( __FILE__, 'reviv_home_purge' );
