<?php
/**
 * Prints the homepage as page content, for publishing through the WordPress editor or API instead of the plugin.
 *
 * Usage: php build-content.php <ar|en> <git tag or commit that holds the images>
 */

define( 'ABSPATH', __DIR__ );

[ , $lang, $ref ] = $argv;

$assets = "https://cdn.jsdelivr.net/gh/SalemAshraf/revivsoft-site@$ref/wordpress/reviv-home/";
$t      = require __DIR__ . "/reviv-home/lang/$lang.php";
$base   = 'https://revivsoft.com/' . ( 'ar' === $lang ? 'ar/' : '' );
$img    = $assets . 'img/';

ob_start();
require __DIR__ . '/reviv-home/template.php';

// No white space between tags, so WordPress has nothing to turn into paragraphs.
$css = preg_replace( [ '~/\*.*?\*/~s', '~\s*\n\s*~' ], '', file_get_contents( __DIR__ . '/reviv-home/home.css' ) );
echo "<style>$css</style>" . trim( preg_replace( '~>\s*\n\s*<~', '><', ob_get_clean() ) );
