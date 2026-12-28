<?php
/**
 * Plugin Name: Reviv Arabic First
 * Description: Makes Arabic the main language: the domain root shows the Arabic homepage and the English homepage moves to /en/. All other addresses stay the same. Deactivate to undo.
 * Version: 1.0.0
 * Author: Reviv Solutions
 * Requires PHP: 7.4
 */

defined( 'ABSPATH' ) || exit;

/** Query variables that make WordPress show something other than the homepage. */
const REVIV_AF_SKIP = [ 'p', 'page_id', 'preview', 's', 'rest_route', 'feed', 'author', 'cat', 'tag', 'attachment_id', 'post_type', 'sitemap' ];

function reviv_af_is_page_view() {
	return ! is_admin() && ! wp_doing_ajax() && ! wp_doing_cron() && PHP_SAPI !== 'cli'
		&& in_array( $_SERVER['REQUEST_METHOD'] ?? '', [ 'GET', 'HEAD' ], true );
}

/**
 * Runs before WordPress reads the address: "/" is served as the Arabic page (/ar/),
 * "/en/" as the English front page, and the old "/ar/" address redirects to "/".
 */
function reviv_af_route() {
	if ( ! reviv_af_is_page_view() || array_intersect( REVIV_AF_SKIP, array_keys( $_GET ) ) ) {
		return;
	}
	$parts = explode( '?', $_SERVER['REQUEST_URI'] ?? '', 2 );
	$query = isset( $parts[1] ) && $parts[1] !== '' ? '?' . $parts[1] : '';

	if ( $parts[0] === '/' ) {
		$_SERVER['REQUEST_URI'] = '/ar/' . $query;
	} elseif ( $parts[0] === '/en/' ) {
		$_SERVER['REQUEST_URI'] = '/' . $query;
		unset( $_SERVER['PATH_INFO'] ); // Some servers repeat the original address here.
	} elseif ( in_array( $parts[0], [ '/ar', '/ar/', '/en' ], true ) ) {
		$target = $parts[0] === '/en' ? '/en/' : '/';
		add_action( 'init', function () use ( $target, $query ) {
			nocache_headers(); // Lets the change be undone: browsers must not remember the redirect.
			wp_safe_redirect( home_url( $target ) . $query, 301 );
			exit;
		}, 0 );
	}
}
add_action( 'plugins_loaded', 'reviv_af_route', 0 );

add_action( 'init', function () {
	if ( reviv_af_is_page_view() ) {
		ob_start( 'reviv_af_rewrite' );
	}
}, 1 );

/** Points every reference to either homepage at its new address. */
function reviv_af_rewrite( $html ) {
	$home = untrailingslashit( home_url() );
	$q    = preg_quote( $home, '~' );
	$swap = function ( $m ) use ( $home ) {
		return $m[1] . $home . ( $m[2] === '/ar/' ? '/' : '/en/' ) . $m[3];
	};

	if ( strpos( substr( $html, 0, 300 ), '<?xml' ) !== false ) {
		return preg_replace_callback( '~(<loc>|href=")' . $q . '(/ar/|/)(<|")~', $swap, $html ) ?? $html;
	}
	if ( stripos( $html, '<html' ) === false ) {
		return $html;
	}

	// Links, canonical and hreflang, then og:url.
	$out = preg_replace_callback( '~(\shref=["\'])' . $q . '(/ar/|/)(["\'#?])~', $swap, $html );
	$out = preg_replace_callback( '~(<meta property="og:url" content=")' . $q . '(/ar/|/)(")~', $swap, (string) $out );

	// Structured data: the page entries move, the organisation stays at the root.
	$out = preg_replace_callback( '~("@id":")' . $q . '(/ar/|/)(#(?:webpage|richSnippet|breadcrumb)")~', $swap, (string) $out );
	$out = preg_replace_callback( '~(#webpage","url":")' . $q . '(/ar/|/)(")~', $swap, (string) $out );
	$out = preg_replace_callback( '~("item":")' . $q . '(/ar/|/)(")~', $swap, (string) $out );

	// Tell search engines that Arabic is the default version, where an Arabic page exists.
	if ( preg_match( '~<link rel="alternate" hreflang="ar" href="([^"]+)"~', (string) $out, $ar )
		&& ( $ar[1] === $home . '/' || get_page_by_path( trim( (string) wp_parse_url( $ar[1], PHP_URL_PATH ), '/' ) ) ) ) {
		$out = preg_replace_callback( '~(<link rel="alternate" hreflang="x-default" href=")[^"]+~', function ( $m ) use ( $ar ) {
			return $m[1] . $ar[1];
		}, $out );
	}
	return $out ?: $html;
}

/** sitemap.xml is a static file in the site root, so it is updated once and put back on deactivation. */
function reviv_af_sitemap( $on ) {
	$file = ABSPATH . 'sitemap.xml';
	$xml  = is_file( $file ) && is_writable( $file ) ? file_get_contents( $file ) : '';
	if ( ! $xml ) {
		return;
	}
	$home = untrailingslashit( home_url() );
	$q    = preg_quote( $home, '~' );
	$map  = $on ? [ '/ar/' => '/', '/' => '/en/' ] : [ '/' => '/ar/', '/en/' => '/' ];
	if ( $on === (bool) preg_match( '~<loc>' . $q . '/en/</loc>~', $xml ) ) {
		return; // Already in the wanted state.
	}
	$new = preg_replace_callback( '~(<loc>|href=")' . $q . '(/ar/|/en/|/)(<|")~', function ( $m ) use ( $home, $map ) {
		return $m[1] . $home . ( $map[ $m[2] ] ?? $m[2] ) . $m[3];
	}, $xml );
	if ( $new ) {
		file_put_contents( $file, $new, LOCK_EX );
	}
}

register_activation_hook( __FILE__, function () {
	reviv_af_sitemap( true );
	do_action( 'litespeed_purge_all' );
} );
register_deactivation_hook( __FILE__, function () {
	reviv_af_sitemap( false );
	do_action( 'litespeed_purge_all' );
} );
