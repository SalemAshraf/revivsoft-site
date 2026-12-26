<?php
/**
 * Appearance > Reviv 2027: creates the new pages, updates the existing ones, and undoes it.
 */

defined( 'ABSPATH' ) || exit;

const REVIV_BACKUP = 'reviv_backup';

function reviv_manifest(): array {
	return json_decode( (string) file_get_contents( get_stylesheet_directory() . '/content/manifest.json' ), true );
}

function reviv_find_page( array $entry ): ?WP_Post {
	if ( '' === $entry['slug'] && 'en' === $entry['lang'] ) {
		return get_post( (int) get_option( 'page_on_front' ) );
	}
	return get_page_by_path( trim( ( 'ar' === $entry['lang'] ? 'ar/' : '' ) . $entry['slug'], '/' ) );
}

function reviv_file_content( array $entry ): string {
	$html = strtr(
		(string) file_get_contents( get_stylesheet_directory() . '/content/' . $entry['file'] ),
		[
			'{{theme}}'  => get_stylesheet_directory_uri(),
			'{{parent}}' => get_template_directory_uri(),
			'{{u}}'      => home_url( 'ar' === $entry['lang'] ? '/ar/' : '/' ),
		]
	);
	return "<!-- wp:html -->\n" . $html . "<!-- /wp:html -->";
}

function reviv_set_meta( int $id, array $entry ): void {
	foreach ( [ 'title', 'description' ] as $key ) {
		if ( ! empty( $entry[ $key ] ) ) {
			update_post_meta( $id, 'rank_math_' . $key, wp_slash( $entry[ $key ] ) );
		}
	}
}

/** Keeps the original of a page, for reviv_restore(). */
function reviv_backup( WP_Post $page ): void {
	update_post_meta(
		$page->ID,
		'_' . REVIV_BACKUP,
		wp_slash(
			[
				'content'     => $page->post_content,
				'title'       => get_post_meta( $page->ID, 'rank_math_title', true ),
				'description' => get_post_meta( $page->ID, 'rank_math_description', true ),
			]
		)
	);
}

function reviv_create_drafts(): array {
	$log = [];
	foreach ( reviv_manifest()['new'] as $entry ) {
		$label = $entry['lang'] . '/' . $entry['slug'];
		if ( reviv_find_page( $entry ) ) {
			$log[] = "$label: موجودة بالفعل، ما اتغيرتش";
			continue;
		}
		$ar_home = get_page_by_path( 'ar' );
		if ( 'ar' === $entry['lang'] && ! $ar_home ) {
			$log[] = "$label: صفحة /ar/ مش موجودة";
			continue;
		}
		$id = wp_insert_post(
			wp_slash(
				[
					'post_type'    => 'page',
					'post_status'  => 'draft',
					'post_name'    => $entry['slug'],
					'post_title'   => $entry['page_title'],
					'post_parent'  => 'ar' === $entry['lang'] ? $ar_home->ID : 0,
					'post_content' => reviv_file_content( $entry ),
				]
			),
			true
		);
		if ( is_wp_error( $id ) ) {
			$log[] = "$label: " . $id->get_error_message();
			continue;
		}
		reviv_set_meta( $id, $entry );
		update_post_meta( $id, '_reviv_page', 1 );
		$log[] = "$label: اتعملت كمسودة";
	}
	return $log;
}

function reviv_publish(): array {
	$log = [];
	foreach ( reviv_manifest()['new'] as $entry ) {
		$page = reviv_find_page( $entry );
		if ( $page && 'draft' === $page->post_status && get_post_meta( $page->ID, '_reviv_page', true ) ) {
			wp_update_post( [ 'ID' => $page->ID, 'post_status' => 'publish' ] );
			$log[] = $entry['lang'] . '/' . $entry['slug'] . ': اتنشرت';
		}
	}
	delete_transient( 'reviv_live_paths' );
	return $log ?: [ 'مفيش مسودات تتنشر' ];
}

function reviv_update_existing(): array {
	delete_transient( 'reviv_live_paths' );
	$manifest = reviv_manifest();
	if ( count( reviv_live_paths() ) < count( $manifest['new'] ) ) {
		return [ 'انشر الصفحات الجديدة الأول، عشان الروابط ليها ما تبقاش مكسورة' ];
	}
	$log = [];
	foreach ( [ 'replace', 'edit' ] as $kind ) {
		foreach ( $manifest[ $kind ] as $entry ) {
			$label = $entry['lang'] . '/' . ( $entry['slug'] ?: 'home' );
			$page  = reviv_find_page( $entry );
			if ( ! $page ) {
				$log[] = "$label: الصفحة مش موجودة";
				continue;
			}
			if ( metadata_exists( 'post', $page->ID, '_' . REVIV_BACKUP ) ) {
				$log[] = "$label: متحدثة قبل كده، ما اتغيرتش";
				continue; // A second run must not overwrite edits made since.
			}
			reviv_backup( $page );
			$missing = [];
			if ( 'replace' === $kind ) {
				$content = reviv_file_content( $entry );
			} else {
				[ $content, $missing ] = reviv_apply_edit( $page->post_content, $entry );
			}
			if ( $content !== $page->post_content ) {
				wp_update_post( wp_slash( [ 'ID' => $page->ID, 'post_content' => $content ] ) );
			}
			reviv_set_meta( $page->ID, $entry );
			$log[] = "$label: اتحدثت" . ( $missing ? '، وده ما اتلقاش: ' . implode( ' | ', $missing ) : '' );
		}
	}
	return $log;
}

function reviv_restore(): array {
	$log = [];
	foreach ( get_posts( [ 'post_type' => 'page', 'post_status' => 'any', 'numberposts' => -1, 'meta_key' => '_' . REVIV_BACKUP ] ) as $page ) {
		$old = get_post_meta( $page->ID, '_' . REVIV_BACKUP, true );
		wp_update_post( wp_slash( [ 'ID' => $page->ID, 'post_content' => $old['content'] ] ) );
		foreach ( [ 'title', 'description' ] as $key ) {
			'' === $old[ $key ] ? delete_post_meta( $page->ID, 'rank_math_' . $key ) : update_post_meta( $page->ID, 'rank_math_' . $key, wp_slash( $old[ $key ] ) );
		}
		delete_post_meta( $page->ID, '_' . REVIV_BACKUP );
		$log[] = get_page_uri( $page ) . ': رجعت زي ما كانت';
	}
	return $log ?: [ 'مفيش حاجة ترجع' ];
}

/** One sitemap for the whole site, with the date each page last changed. */
function reviv_sitemap_xml(): string {
	$skip = [ 'portal', 'portal/set-password', 'signup', 'reset-password', 'order', 'branding' ];
	$rows = [];
	foreach ( get_pages( [ 'post_status' => 'publish' ] ) as $page ) {
		$uri = (int) get_option( 'page_on_front' ) === $page->ID ? '' : get_page_uri( $page );
		$ar  = 'ar' === $uri || str_starts_with( $uri, 'ar/' );
		$key = $ar ? ltrim( substr( $uri, 2 ), '/' ) : $uri;
		if ( ! in_array( $key, $skip, true ) ) {
			$rows[ $key ][ $ar ? 'ar' : 'en' ] = [ get_permalink( $page ), get_post_modified_time( 'c', true, $page ) ];
		}
	}
	$xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">' . "\n";
	foreach ( $rows as $langs ) {
		$alt = '';
		foreach ( count( $langs ) > 1 ? $langs : [] as $lang => [ $url ] ) {
			$alt .= '<xhtml:link rel="alternate" hreflang="' . $lang . '" href="' . esc_url( $url ) . '"/>';
		}
		foreach ( $langs as [ $url, $modified ] ) {
			$xml .= '<url><loc>' . esc_url( $url ) . '</loc><lastmod>' . $modified . '</lastmod>' . $alt . "</url>\n";
		}
	}
	return $xml . "</urlset>\n";
}

function reviv_write_sitemap(): array {
	$file = ABSPATH . 'sitemap.xml';
	if ( file_exists( $file ) && ! file_exists( $file . '.before-reviv' ) && ! copy( $file, $file . '.before-reviv' ) ) {
		return [ 'مش قادر أعمل نسخة من sitemap.xml القديم، فما غيرتوش' ];
	}
	return false === file_put_contents( $file, reviv_sitemap_xml() )
		? [ 'السيرفر مش سامح بالكتابة على sitemap.xml' ]
		: [ 'sitemap.xml اتحدث، والقديم محفوظ باسم sitemap.xml.before-reviv' ];
}

add_action(
	'admin_menu',
	function () {
		add_theme_page( 'Reviv 2027', 'Reviv 2027', 'manage_options', 'reviv-2027', 'reviv_admin_page' );
	}
);

function reviv_admin_page(): void {
	$steps = [
		'reviv_create_drafts'   => [ '1. اعمل الصفحات الجديدة كمسودات', 'شوبيفاي وووردبريس والمتاجر والتطبيقات ومقال المقارنة، عربي وإنجليزي. مفيش حاجة بتظهر للزوار.' ],
		'reviv_publish'         => [ '2. انشر المسودات', 'بعد ما تراجعها من قايمة الصفحات.' ],
		'reviv_update_existing' => [ '3. حدّث الصفحات الحالية', 'الرئيسية والسعودية بمحتوى جديد، وتعديلات على العناوين والكلام في باقي الصفحات. النسخة القديمة بتتحفظ.' ],
		'reviv_write_sitemap'   => [ '4. حدّث sitemap.xml', 'فيه كل الصفحات المنشورة وتاريخ آخر تعديل. كرّرها لما تضيف صفحة.' ],
		'reviv_restore'         => [ 'رجّع الصفحات الحالية زي ما كانت', 'بيلغي خطوة 3. أي تعديل عملته على الصفحات دي بعدها هيتلغى كمان، وهتلاقيه في المراجعات.' ],
	];
	$log   = [];
	$run   = sanitize_key( $_POST['reviv_step'] ?? '' );
	if ( isset( $steps[ $run ] ) ) {
		check_admin_referer( 'reviv-2027' );
		$log = $run();
	}
	echo '<div class="wrap" dir="rtl" style="max-width:760px;text-align:right"><h1>Reviv 2027</h1>';
	if ( $log ) {
		echo '<div class="notice notice-info"><ul><li>' . implode( '</li><li>', array_map( 'esc_html', $log ) ) . '</li></ul></div>';
	}
	echo '<form method="post">';
	wp_nonce_field( 'reviv-2027' );
	foreach ( $steps as $name => [ $title, $about ] ) {
		printf( '<div class="card" style="max-width:none"><h2>%s</h2><p>%s</p><p><button class="button button-primary" name="reviv_step" value="%s">نفّذ</button></p></div>', esc_html( $title ), esc_html( $about ), esc_attr( $name ) );
	}
	echo '</form></div>';
}
