<?php
/**
 * Builds a static copy of the site with this theme applied.
 *
 * php tools/preview.php <saved pages dir> <urls.txt> <pages.json from wp-json/wp/v2/pages> <output dir>
 */

require dirname( __DIR__ ) . '/inc/transform.php';

[ , $pages, $urls, $json, $out ] = $argv;
$dir      = dirname( __DIR__ );
$home     = 'https://revivsoft.com/';
$parent   = $home . 'wp-content/themes/reviv-theme';
$theme    = $home . 'wp-content/themes/reviv-child';
$manifest = json_decode( file_get_contents( "$dir/content/manifest.json" ), true );

$dates = [];
foreach ( json_decode( file_get_contents( $json ), true ) as $p ) {
	$dates[ parse_url( $p['link'], PHP_URL_PATH ) ] = [ $p['date'] . '+00:00', $p['modified'] . '+00:00' ];
}
$path_of = fn( $e ) => rtrim( ( 'ar' === $e['lang'] ? '/ar/' : '/' ) . $e['slug'], '/' ) . '/';
$live    = array_map( $path_of, $manifest['new'] );
$source  = [];
foreach ( file( $urls, FILE_IGNORE_NEW_LINES ) as $i => $url ) {
	$source[ parse_url( $url, PHP_URL_PATH ) ] = file_get_contents( $pages . '/' . ( $i + 1 ) . '.html' );
}

$fill = fn( $e ) => strtr( file_get_contents( "$dir/content/{$e['file']}" ), [ '{{theme}}' => $theme, '{{parent}}' => $parent, '{{u}}' => $home . ( 'ar' === $e['lang'] ? 'ar/' : '' ) ] );
$main = fn( $html, $new ) => preg_replace_callback( '~<main>.*?</main>~s', fn() => "<main>$new</main>", $html, 1 );
$meta = function ( $html, $e ) {
	foreach ( [ '~(<title>)[^<]*~' => 'title', '~(<meta name="description" content=")[^"]*~' => 'description', '~((?:og|twitter):title" content=")[^"]*~' => 'title', '~((?:og|twitter):description" content=")[^"]*~' => 'description' ] as $re => $key ) {
		$html = empty( $e[ $key ] ) ? $html : preg_replace_callback( $re, fn( $m ) => $m[1] . htmlspecialchars( $e[ $key ], ENT_COMPAT ), $html );
	}
	return $html;
};

foreach ( $manifest['new'] as $e ) {
	$path = $path_of( $e );
	$from = ( 'ar' === $e['lang'] ? '/ar/' : '/' ) . 'process/';
	$html = str_replace( [ $home . 'ar/process/"', $home . 'process/"' ], [ "{$home}ar/{$e['slug']}/\"", "$home{$e['slug']}/\"" ], strstr( $source[ $from ], '</head>', true ) );
	$html = preg_replace( '~<script type="application/ld\+json">.*?</script>~s', '', $html );
	$source[ $path ] = $meta( $main( $html . strstr( $source[ $from ], '</head>' ), $fill( $e ) ), $e );
	$dates[ $path ]  = [ gmdate( 'c' ), gmdate( 'c' ) ];
}
foreach ( $manifest['replace'] as $e ) {
	$path            = $path_of( $e );
	$html            = $source[ $path ];
	$source[ $path ] = $meta( $main( $html, $fill( $e ) ), $e );
}
foreach ( $manifest['edit'] as $e ) {
	[ $head, $body ]    = explode( '</head>', $source[ $path_of( $e ) ], 2 );
	[ $html, $missing ] = reviv_apply_edit( $body, $e );
	$html               = $head . '</head>' . $html;
	if ( $missing ) {
		fwrite( STDERR, $path_of( $e ) . ' not found: ' . implode( ' | ', $missing ) . "\n" );
	}
	$source[ $path_of( $e ) ] = $meta( $html, $e );
}
foreach ( $source as $path => $html ) {
	$html = reviv_transform( $html, compact( 'home', 'path', 'theme', 'parent', 'dir', 'live' ) + [ 'dates' => $dates[ $path ] ?? [] ] );
	@mkdir( $out . $path, 0755, true );
	file_put_contents( "$out{$path}index.html", $html );
}
echo count( $source ), " pages\n";
