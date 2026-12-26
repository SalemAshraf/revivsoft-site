<?php
/**
 * Page-level changes the parent theme gives no hook for: menu links, structured data, social tags, logo and font.
 *
 * Works on finished HTML and calls no WordPress function, so tools/preview.php runs exactly the same code.
 */

const REVIV_SERVICES = [
	'web-design'  => [ 'تصميم المواقع', 'Web design' ],
	'wordpress'   => [ 'مواقع ووردبريس', 'WordPress websites' ],
	'shopify'     => [ 'متاجر شوبيفاي', 'Shopify stores' ],
	'ecommerce'   => [ 'المتاجر الإلكترونية', 'Online stores' ],
	'mobile-apps' => [ 'التطبيقات', 'App development' ],
];
const REVIV_ARTICLES = [ 'arabic-seo-basics', 'clinic-no-shows', 'excel-to-erp', 'real-estate-crm-checklist', 'shift-attendance', 'whatsapp-cod-confirmation', 'shopify-vs-woocommerce' ];

/**
 * Replaces the first match only, taking the replacement literally.
 */
function reviv_swap( string $html, string $from, string $to ): string {
	$at = strpos( $html, $from );
	return false === $at ? $html : substr_replace( $html, $to, $at, strlen( $from ) );
}

/**
 * Applies one "edit" entry of content/manifest.json to page HTML.
 *
 * @return array{0:string,1:string[]} New HTML and the replacements that were not found.
 */
function reviv_apply_edit( string $html, array $edit ): array {
	$missing = [];
	if ( ! empty( $edit['h1'] ) ) {
		$html = preg_replace_callback( '~(<h1\b[^>]*>).*?(</h1>)~s', fn( $m ) => $m[1] . $edit['h1'] . $m[2], $html, 1, $n );
		if ( ! $n ) {
			$missing[] = 'h1';
		}
	}
	if ( ! empty( $edit['lead'] ) ) {
		$html = preg_replace_callback( '~(<p class="lead[^"]*">).*?(</p>)~s', fn( $m ) => $m[1] . $edit['lead'] . $m[2], $html, 1, $n );
		if ( ! $n ) {
			$missing[] = 'lead';
		}
	}
	foreach ( $edit['replace'] ?? [] as [ $from, $to ] ) {
		if ( str_contains( $html, $to ) ) {
			continue; // Already applied.
		}
		if ( ! str_contains( $html, $from ) ) {
			$missing[] = mb_substr( strip_tags( $from ) ?: $from, 0, 60 );
			continue;
		}
		$html = reviv_swap( $html, $from, $to );
	}
	return [ $html, $missing ];
}

/**
 * @param array $c {
 *     home:   site root with trailing slash
 *     path:   request path, such as /ar/shopify/
 *     theme:  child theme URL
 *     parent: parent theme URL
 *     dir:    child theme directory
 *     live:   paths of published pages from this theme, such as /ar/shopify/
 *     dates:  [published, modified] as ISO 8601, optional
 * }
 */
function reviv_transform( string $html, array $c ): string {
	if ( ! str_contains( $html, 'id="siteTop"' ) || ! str_contains( $html, '</head>' ) ) {
		return $html; // Not a page of the site theme.
	}
	$ar     = (bool) preg_match( '~^/ar(/|$)~', $c['path'] );
	$slug   = trim( preg_replace( '~^/ar(?=/|$)~', '', $c['path'] ), '/' );
	$base   = $c['home'] . ( $ar ? 'ar/' : '' );
	$prefix = $ar ? '/ar/' : '/';
	$url    = $c['home'] . ltrim( $c['path'], '/' );
	$is_new = in_array( $c['path'], $c['live'], true );
	$t      = fn( string $a, string $e ) => $ar ? $a : $e;

	// The parent may build asset URLs from the active theme. Send files the child does not have back to the parent.
	$html = preg_replace_callback(
		'~' . preg_quote( $c['theme'], '~' ) . '/([^"\'?\s)<>]+)~',
		fn( $m ) => is_file( $c['dir'] . '/' . $m[1] ) ? $m[0] : $c['parent'] . '/' . $m[1],
		$html
	);

	// Menus.
	$links = '';
	$added = 0;
	foreach ( REVIV_SERVICES as $s => $name ) {
		if ( in_array( $prefix . $s . '/', $c['live'], true ) ) {
			$links .= '<a href="' . $base . $s . '/">' . $name[ $ar ? 0 : 1 ] . '</a>';
			++$added;
		}
	}
	if ( $added ) {
		$html  = preg_replace( '~(<a href="[^"]*/web-design/">[^<]*</a>)(?=<a href="[^"]*/systems-integration/">)~', '$1' . $links, $html );
		$total = 10 + $added;
		$html  = strtr( $html, $ar
			? [ 'عشر خدمات' => $total . ' خدمة', '10 خدمات' => $total . ' خدمة', '<span class="n">10</span>' => '<span class="n">' . $total . '</span>' ]
			: [ 'Ten services' => $total . ' services', '10 services' => $total . ' services', '<span class="n">10</span>' => '<span class="n">' . $total . '</span>' ] );
	}
	$all = '<a class="all" href="' . $base . 'insights/">' . $t( 'كل المقالات', 'All articles' ) . '</a>';
	if ( in_array( $prefix . 'shopify-vs-woocommerce/', $c['live'], true ) ) {
		$all  = '<a href="' . $base . 'shopify-vs-woocommerce/">' . $t( 'شوبيفاي ولا ووكومرس لمتجرك؟', 'Shopify or WooCommerce for your store?' ) . '</a>' . $all;
		$html = strtr( $html, [ '6 مقالات' => '7 مقالات', '6 articles' => '7 articles', '<span class="n">6</span>' => '<span class="n">7</span>' ] );
	}
	$html = preg_replace( '~(<div class="mm-arts">.*?)(</div>)~s', '$1' . $all . '$2', $html, 1 );
	$html = preg_replace( '~(data-screen="insights".*?<div class="mm-sublinks">.*?)(</div>)~s', '$1' . $all . '$2', $html, 1 );

	// Footer: a services column, and the articles page, which nothing linked to.
	$foot = strrpos( $html, '<footer' );
	if ( false !== $foot ) {
		$footer = substr( $html, $foot );
		$col    = '<div><h2>' . $t( 'الخدمات', 'Services' ) . '</h2><a href="' . $base . 'web-design/">' . $t( 'تصميم المواقع', 'Web design' ) . '</a>' . $links
			. '<a href="' . $base . 'seo-services/">' . $t( 'السيو', 'SEO' ) . '</a><a href="' . $base . 'custom-software/">' . $t( 'أنظمة مخصصة', 'Custom software' ) . '</a></div>';
		$footer = preg_replace( '~(<div class="fbrand">.*?</div>)~s', '$1' . $col, $footer, 1 );
		$footer = preg_replace( '~(<a href="[^"]*/process/">[^<]*</a>)~', '$1<a href="' . $base . 'insights/">' . $t( 'مقالات', 'Articles' ) . '</a>', $footer, 1 );
		$wa     = '<a class="rx-wa" href="https://wa.me/201098971853" target="_blank" rel="noopener"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12a9 9 0 0 1-13.4 7.9L3 21l1.1-4.6A9 9 0 1 1 21 12z"/></svg>' . $t( 'واتساب', 'WhatsApp' ) . '</a>';
		$footer = reviv_swap( $footer, '</footer>', '</footer>' . $wa . '<script src="' . $c['theme'] . '/assets/skin.js" defer></script>' );
		// The header is light now, so it needs the dark mark. The footer keeps the white one.
		$html = str_replace( $c['parent'] . '/assets/reviv-icon.svg', $c['theme'] . '/assets/img/reviv-icon-dark.svg', substr( $html, 0, $foot ) ) . $footer;
	}

	// Head.
	[ $head, $body ] = explode( '</head>', $html, 2 );

	$head = preg_replace( '~<link[^>]*(?:id=[\'"]reviv-fonts-css|fonts\.(?:googleapis|gstatic)\.com)[^>]*>\s*~', '', $head );
	$head = preg_replace( '~(<meta name="theme-color" content=")[^"]*~', '$1#ffffff', $head );
	if ( '' === $slug ) {
		// Rank Math describes the home page as an English article. The parent theme's own graph is correct, so keep that one.
		$head = preg_replace( '~<script type="application/ld\+json" class="rank-math-schema[^"]*">.*?</script>\s*~s', '', $head );
	}
	$article = in_array( $slug, REVIV_ARTICLES, true );
	$head    = preg_replace( '~(property="og:type" content=")[^"]*~', '$1' . ( $article ? 'article' : 'website' ), $head );
	$head    = preg_replace( '~(property="og:locale" content=")[^"]*~', '$1' . $t( 'ar_EG', 'en_US' ), $head );

	$og = '/assets/og/' . ( $slug ?: 'home' ) . '-' . $t( 'ar', 'en' ) . '.jpg';
	if ( is_file( $c['dir'] . $og ) ) {
		$head = preg_replace( '~((?:property="og:image"|name="twitter:image") content=")[^"]*~', '$1' . $c['theme'] . $og, $head );
	}
	$add = '';
	if ( $is_new && ! str_contains( $head, 'hreflang=' ) ) {
		$en  = $c['home'] . ( $slug ? $slug . '/' : '' );
		$add = '<link rel="alternate" hreflang="ar" href="' . $c['home'] . 'ar/' . ( $slug ? $slug . '/' : '' ) . '"><link rel="alternate" hreflang="en" href="' . $en . '"><link rel="alternate" hreflang="x-default" href="' . $en . '">';
	}

	// Structured data the parent theme does not print for these pages.
	$org   = [ '@id' => $c['home'] . '#organization' ];
	$graph = [];
	$text  = fn( string $h ) => trim( html_entity_decode( strip_tags( $h ), ENT_QUOTES | ENT_HTML5, 'UTF-8' ) );
	$h1    = preg_match( '~<h1\b[^>]*>(.*?)</h1>~s', $body, $m ) ? $text( $m[1] ) : '';
	$desc  = preg_match( '~<meta name="description" content="([^"]*)"~', $head, $m ) ? $text( $m[1] ) : '';

	// Keep the parent's graph, but take descriptions and questions from the page as it reads now.
	$head = preg_replace_callback(
		'~(<script type="application/ld\+json">)(.*?)(</script>)~s',
		function ( $m ) use ( $desc ) {
			$data = json_decode( $m[2], true );
			if ( empty( $data['@graph'] ) ) {
				return $m[0];
			}
			$nodes = [];
			foreach ( $data['@graph'] as $node ) {
				$type = $node['@type'] ?? '';
				if ( 'FAQPage' === $type ) {
					continue;
				}
				if ( $desc && in_array( $type, [ 'WebPage', 'Service' ], true ) ) {
					$node['description'] = $desc;
				}
				$nodes[] = $node;
			}
			$data['@graph'] = $nodes;
			return $m[1] . json_encode( $data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG ) . $m[3];
		},
		$head
	);
	$has = fn( string $type ) => (bool) preg_match( '~"@type":\s*"' . $type . '"~', $head . $body );

	if ( $is_new && ! $article && ! $has( 'Service' ) ) {
		$name    = REVIV_SERVICES[ $slug ][ $ar ? 0 : 1 ] ?? $h1;
		$graph[] = [ '@type' => 'Service', '@id' => $url . '#service', 'name' => $h1, 'serviceType' => $name, 'url' => $url, 'description' => $desc, 'provider' => $org, 'areaServed' => [ [ '@type' => 'Country', 'name' => 'Egypt' ], [ '@type' => 'Country', 'name' => 'Saudi Arabia' ] ] ];
	}
	if ( $is_new && ! $has( 'BreadcrumbList' ) ) {
		$graph[] = [ '@type' => 'BreadcrumbList', '@id' => $url . '#breadcrumb', 'itemListElement' => [ [ '@type' => 'ListItem', 'position' => 1, 'name' => $t( 'الرئيسية', 'Home' ), 'item' => $base ], [ '@type' => 'ListItem', 'position' => 2, 'name' => $h1, 'item' => $url ] ] ];
	}
	if ( ! $has( 'FAQPage' ) && preg_match_all( '~<details[^>]*>\s*<summary>(.*?)</summary>\s*<p>(.*?)</p>\s*</details>~s', $body, $qa, PREG_SET_ORDER ) ) {
		$graph[] = [ '@type' => 'FAQPage', '@id' => $url . '#faq', 'mainEntity' => array_map( fn( $q ) => [ '@type' => 'Question', 'name' => $text( $q[1] ), 'acceptedAnswer' => [ '@type' => 'Answer', 'text' => $text( $q[2] ) ] ], $qa ) ];
	}
	if ( $article && ! empty( $c['dates'] ) ) {
		[ $published, $modified ] = $c['dates'];
		if ( ! $has( 'Article' ) && ! $has( 'BlogPosting' ) ) {
			$graph[] = [ '@type' => 'Article', '@id' => $url . '#article', 'headline' => $h1, 'description' => $desc, 'inLanguage' => $t( 'ar', 'en' ), 'mainEntityOfPage' => $url, 'datePublished' => $published, 'dateModified' => $modified, 'author' => $org, 'publisher' => $org,
				'image' => preg_match( '~property="og:image" content="([^"]*)~', $head, $m ) ? $m[1] : null ];
		}
		$day    = substr( $published, 0, 10 );
		$months = [ 'يناير', 'فبراير', 'مارس', 'أبريل', 'مايو', 'يونيو', 'يوليو', 'أغسطس', 'سبتمبر', 'أكتوبر', 'نوفمبر', 'ديسمبر' ];
		$time   = strtotime( $day );
		$human  = $ar ? (int) substr( $day, 8 ) . ' ' . $months[ (int) substr( $day, 5, 2 ) - 1 ] . ' ' . substr( $day, 0, 4 ) : gmdate( 'j F Y', $time );
		if ( ! str_contains( $body, 'post-date' ) ) {
			$body = preg_replace( '~(<p class="lead2)~', '<p class="rx-byline">' . $t( 'فريق ريفيف سوليوشنز', 'Reviv Solutions team' ) . ' · <time datetime="' . $day . '">' . $human . '</time></p>$1', $body, 1 );
		}
	}
	if ( $graph ) {
		$add .= '<script type="application/ld+json">' . json_encode( [ '@context' => 'https://schema.org', '@graph' => $graph ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG ) . '</script>';
	}

	// Last in <head>, so it wins over the inline styles the parent prints there.
	$ver  = is_file( $c['dir'] . '/assets/skin.css' ) ? filemtime( $c['dir'] . '/assets/skin.css' ) : 1;
	$add .= '<link rel="preload" as="font" type="font/woff2" crossorigin href="' . $c['theme'] . '/assets/fonts/alexandria-' . $t( 'arabic', 'latin' ) . '-wght-normal.woff2">'
		. '<link rel="stylesheet" href="' . $c['theme'] . '/assets/skin.css?ver=' . $ver . '">';

	return $head . $add . '</head>' . $body;
}
