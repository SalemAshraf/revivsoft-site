<?php
/**
 * Reviv 2027 child theme.
 */

defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/inc/transform.php';
if ( is_admin() ) {
	require_once __DIR__ . '/inc/installer.php';
}

/**
 * Manifest entries whose page exists and is published, as request paths.
 *
 * @return string[]
 */
function reviv_live_paths(): array {
	$paths = get_transient( 'reviv_live_paths' );
	if ( is_array( $paths ) ) {
		return $paths;
	}
	$paths    = [];
	$manifest = json_decode( (string) file_get_contents( __DIR__ . '/content/manifest.json' ), true );
	foreach ( $manifest['new'] as $entry ) {
		$path = ( 'ar' === $entry['lang'] ? 'ar/' : '' ) . $entry['slug'];
		$page = get_page_by_path( $path );
		if ( $page && 'publish' === $page->post_status ) {
			$paths[] = '/' . $path . '/';
		}
	}
	set_transient( 'reviv_live_paths', $paths, DAY_IN_SECONDS );
	return $paths;
}
add_action( 'save_post_page', fn() => delete_transient( 'reviv_live_paths' ) );
add_action( 'trashed_post', fn() => delete_transient( 'reviv_live_paths' ) );

// If the parent enqueues its stylesheet through get_stylesheet_uri(), it would now load this theme's empty one.
add_action(
	'wp_enqueue_scripts',
	function () {
		$styles = wp_styles();
		if ( isset( $styles->registered['reviv'] ) ) {
			$styles->registered['reviv']->src = get_template_directory_uri() . '/style.css';
		}
	},
	99
);

add_action(
	'template_redirect',
	function () {
		if ( is_feed() || is_robots() ) {
			return;
		}
		$path = '/' . ltrim( (string) wp_parse_url( $_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH ), '/' );
		// Drafts are previewed at ?page_id=, so ask WordPress which page this is.
		if ( is_page() ) {
			$path = is_front_page() ? '/' : '/' . get_page_uri() . '/';
		}
		$live = reviv_live_paths();
		if ( is_preview() ) {
			$live[] = $path;
		}
		$context = [
			'home'   => home_url( '/' ),
			'path'   => $path,
			'theme'  => get_stylesheet_directory_uri(),
			'parent' => get_template_directory_uri(),
			'dir'    => get_stylesheet_directory(),
			'live'   => $live,
			'dates'  => is_page() ? [ get_post_time( 'c' ), get_post_modified_time( 'c' ) ] : [],
		];
		ob_start(
			function ( $html ) use ( $context ) {
				$out = reviv_transform( $html, $context );
				return '' === $out ? $html : $out;
			}
		);
	},
	1
);

// Theme settings are stored per theme. Start from the parent's.
add_action(
	'after_switch_theme',
	function () {
		$parent = get_option( 'theme_mods_' . get_template() );
		if ( is_array( $parent ) && ! get_option( 'reviv_mods_copied' ) ) {
			foreach ( $parent as $key => $value ) {
				if ( is_string( $key ) && false === get_theme_mod( $key, false ) ) {
					set_theme_mod( $key, $value );
				}
			}
			update_option( 'reviv_mods_copied', 1, false );
		}
	}
);

// Account pages do not belong in search results.
add_filter(
	'rank_math/frontend/robots',
	function ( $robots ) {
		if ( is_page( [ 'portal', 'set-password', 'signup', 'reset-password', 'order' ] ) ) {
			$robots['index'] = 'noindex';
		}
		return $robots;
	}
);
