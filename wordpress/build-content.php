<?php
/**
 * Prints the homepage as page content, for publishing through the WordPress editor or API instead of the plugin.
 *
 * Usage: php build-content.php <ar|en> <git tag or commit that holds the images and CSS>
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
echo '<link rel="stylesheet" href="' . $assets . 'home.css">' . trim( preg_replace( '~>\s*\n\s*<~', '><', ob_get_clean() ) );
