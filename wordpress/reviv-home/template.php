<?php
/**
 * Homepage sections. Text comes from lang/*.php and is trusted HTML from this plugin.
 *
 * @var array  $t    Text of the page language.
 * @var string $base Home URL of the page language, with trailing slash.
 * @var string $img  URL of the image folder, with trailing slash.
 */

defined( 'ABSPATH' ) || exit;

$arrow     = ' <span aria-hidden="true">' . $t['arrow'] . '</span>';
$whatsapp  = 'https://wa.me/201098971853';
$platforms = [ 'Shopify', 'WooCommerce', 'WordPress', 'Meta', 'WhatsApp', 'Instagram', 'Snapchat', 'TikTok', 'X', 'GitHub' ];
$icon      = fn( string $name ) => $img . $name . '-icon.' . ( in_array( $name, [ 'afrad', 'gamedesk' ], true ) ? 'webp' : 'svg' );
$big       = [
	'dishbay' => [ 'https://dishbay.com', 1500, 938 ],
	'sakn'    => [ 'https://sakndesk.com', 1440, 900 ],
];
$shots     = [
	'tibops'   => [ 1240, 861 ],
	'afrad'    => [ 1034, 770 ],
	'gamedesk' => [ 1012, 812 ],
];
$boards    = [ 'cartenta' => 'cartenta', 'gamedesk' => 'gamedesk', 'vysoya' => 'vysoya', 'confirmship' => 'confirm-ship' ];
$heading   = fn( array $s ) => '<div class="rvh-hd"><h2>' . $s['title'] . '</h2><p>' . $s['text'] . '</p></div>';
?>
<div class="rvh">
<section class="rvh-hero">
	<div class="rvh-w rvh-txt">
		<p class="rvh-chip"><i></i><?= $t['chip'] ?></p>
		<h1><?= $t['h1'] ?></h1>
		<p class="rvh-lead"><?= $t['lead'] ?></p>
		<div class="rvh-cta"><a class="rvh-btn rvh-p" href="<?= $base ?>contact/"><?= $t['book'] . $arrow ?></a><a class="rvh-btn" href="#products"><?= $t['work'] ?></a></div>
	</div>
	<div class="rvh-set">
		<img class="rvh-render" src="<?= $img ?>hero.webp" srcset="<?= $img ?>hero-m.webp 1200w, <?= $img ?>hero.webp 2000w" sizes="(max-width:700px) 980px, 1640px" width="2000" height="1125" alt="<?= $t['hero_alt'] ?>" fetchpriority="high">
		<?php foreach ( $t['kinds'] as $key => $kind ) : ?>
		<div class="rvh-tag rvh-tag-<?= $key ?>"><img src="<?= $icon( $key ) ?>" alt="" width="40" height="40"><div><b><?= $t['names'][ $key ] ?></b><span><?= $kind ?></span></div></div>
		<?php endforeach; ?>
	</div>
	<ul class="rvh-w rvh-names">
		<?php foreach ( $t['names'] as $key => $name ) : ?>
		<li><img src="<?= $icon( $key ) ?>" alt="" width="32" height="32"><?= $name ?></li>
		<?php endforeach; ?>
	</ul>
	<div class="rvh-strip">
		<?= file_get_contents( __DIR__ . '/img/platforms.svg' ) // phpcs:ignore -- local file. ?>
		<p><?= $t['platforms'] ?></p>
		<div class="rvh-track">
			<?php foreach ( [ '', ' aria-hidden="true"' ] as $copy ) : ?>
			<ul<?= $copy ?>>
				<?php foreach ( $platforms as $name ) : ?>
				<li><svg aria-hidden="true"><use href="#rvh-<?= strtolower( $name ) ?>"/></svg><b><?= $name ?></b></li>
				<?php endforeach; ?>
			</ul>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section id="services" class="rvh-sec"><div class="rvh-w">
	<?= $heading( $t['services'] ) ?>
	<div class="rvh-open reveal">
		<span class="rvh-n">01</span>
		<div><h3><?= $t['services']['main'][0] ?></h3><p><?= $t['services']['main'][1] ?></p><a class="rvh-btn" href="<?= $base ?>web-design/"><?= $t['services']['main'][2] . $arrow ?></a></div>
		<div class="rvh-ph rvh-ph1"><img src="<?= $img ?>phone-shop.webp" alt="" width="480" height="1057" loading="lazy"></div>
		<div class="rvh-ph rvh-ph2"><img src="<?= $img ?>phone-clinic.webp" alt="" width="480" height="1057" loading="lazy"></div>
	</div>
	<?php foreach ( $t['services']['list'] as $i => [ $path, $name, $text ] ) : ?>
	<a class="rvh-svc reveal" href="<?= $base . $path ?>"><span class="rvh-n">0<?= $i + 2 ?></span><h3><?= $name ?></h3><p><?= $text ?></p><span class="rvh-ar" aria-hidden="true"><?= $t['corner'] ?></span></a>
	<?php endforeach; ?>
</div></section>

<section id="products" class="rvh-sec rvh-alt"><div class="rvh-w">
	<?= $heading( $t['products'] ) ?>
	<?php foreach ( $big as $key => [ $url, $width, $height ] ) : $p = $t['products'][ $key ]; ?>
	<article class="rvh-big rvh-<?= $key ?> reveal">
		<div class="rvh-tx">
			<img class="rvh-ic" src="<?= $icon( $key ) ?>" alt="" width="56" height="56">
			<h3><?= $t['names'][ $key ] ?><small><?= $p['tag'] ?></small></h3>
			<p><?= $p['text'] ?></p>
			<dl><?php foreach ( $p['facts'] as $label => $fact ) : ?><div><dt><?= $label ?></dt><dd><?= $fact ?></dd></div><?php endforeach; ?></dl>
			<a class="rvh-btn" href="<?= $url ?>"><?= $p['link'] . $arrow ?></a>
		</div>
		<div class="rvh-scr"><img src="<?= $img . $key ?>.webp" alt="<?= $p['alt'] ?>" width="<?= $width ?>" height="<?= $height ?>" loading="lazy"></div>
		<?php if ( isset( $p['phone'] ) ) : ?>
		<div class="rvh-dph"><img src="<?= $img ?>dishbay-phone.webp" alt="<?= $p['phone'] ?>" width="400" height="773" loading="lazy"></div>
		<?php endif; ?>
	</article>
	<?php endforeach; ?>
	<div class="rvh-g2">
		<?php foreach ( $t['products']['cards'] as $key => [ $name, $text ] ) : ?>
		<a class="rvh-pc rvh-<?= $key ?> reveal" href="<?= $base . $key ?>/">
			<div class="rvh-h"><img class="rvh-ic" src="<?= $icon( $key ) ?>" alt="" width="56" height="56" loading="lazy"><div><h3><?= $name ?></h3><p><?= $text ?></p></div></div>
			<?php if ( isset( $shots[ $key ] ) ) : ?>
			<div class="rvh-scr"><img src="<?= $img . $key ?>.webp" alt="" width="<?= $shots[ $key ][0] ?>" height="<?= $shots[ $key ][1] ?>" loading="lazy"></div>
			<?php else : $chat = $t['products']['chat']; ?>
			<div class="rvh-wa" aria-hidden="true">
				<div class="rvh-wh"><i><img src="<?= $icon( $key ) ?>" alt="" width="24" height="24"></i><div><b><?= $chat['shop'] ?></b><span><?= $chat['account'] ?></span></div></div>
				<div class="rvh-wb">
					<div class="rvh-m"><?= $chat['message'] ?><div class="rvh-qk"><span><?= $chat['yes'] ?></span><span><?= $chat['no'] ?></span></div></div>
					<div class="rvh-m rvh-out"><?= $chat['yes'] ?> <em>✓✓</em></div>
				</div>
			</div>
			<?php endif; ?>
		</a>
		<?php endforeach; ?>
	</div>
</div></section>

<section id="hosting" class="rvh-sec"><div class="rvh-w">
	<?= $heading( $t['hosting'] ) ?>
	<div class="rvh-pls">
		<?php foreach ( $t['hosting']['plans'] as [ $name, $price, $old, $features ] ) : $popular = 'Business' === $name; ?>
		<article class="rvh-pl<?= $popular ? ' rvh-pop' : '' ?> reveal">
			<?php if ( $popular ) : ?><em><?= $t['hosting']['popular'] ?></em><?php endif; ?>
			<h3><?= $name ?></h3>
			<div class="rvh-pr"><b><?= $price ?></b><s><?= $old ?></s><span><?= $t['hosting']['unit'] ?></span></div>
			<ul><?php foreach ( $features as $feature ) : ?><li><?= $feature ?></li><?php endforeach; ?></ul>
			<a class="rvh-btn" href="<?= $whatsapp ?>?text=Hosting%20<?= $name ?>"><?= $t['hosting']['order'] ?></a>
		</article>
		<?php endforeach; ?>
	</div>
</div></section>

<section id="process" class="rvh-sec rvh-alt"><div class="rvh-w">
	<?= $heading( $t['process'] ) ?>
	<ol class="rvh-sts">
		<?php foreach ( $t['process']['steps'] as $i => [ $name, $text ] ) : ?>
		<li><b><?= $i + 1 ?></b><h3><?= $name ?></h3><p><?= $text ?></p></li>
		<?php endforeach; ?>
	</ol>
</div></section>

<section id="branding" class="rvh-sec"><div class="rvh-w">
	<?= $heading( $t['branding'] ) ?>
	<div class="rvh-ids">
		<?php foreach ( $t['branding']['items'] as $key => $name ) : ?>
		<a class="rvh-id reveal" href="<?= $base ?>branding/<?= $boards[ $key ] ?>/"><img src="<?= $img ?>board-<?= $key ?>.webp" alt="<?= sprintf( $t['branding']['alt'], $name ) ?>" width="1000" height="1250" loading="lazy"><div><h3><?= $name ?></h3><span><?= $t['branding']['view'] . $arrow ?></span></div></a>
		<?php endforeach; ?>
	</div>
</div></section>

<section id="faq" class="rvh-sec rvh-alt"><div class="rvh-w rvh-fq">
	<div><h2><?= $t['faq']['title'] ?></h2><p><?= $t['faq']['text'] ?></p></div>
	<div>
		<?php foreach ( $t['faq']['items'] as [ $question, $answer ] ) : ?>
		<div class="rvh-q"><h3><?= $question ?></h3><p><?= $answer ?></p></div>
		<?php endforeach; ?>
	</div>
</div></section>

<section id="contact" class="rvh-end">
	<h2><?= $t['end']['title'] ?></h2>
	<p><?= $t['end']['text'] ?></p>
	<div class="rvh-cta"><a class="rvh-btn rvh-p" href="<?= $whatsapp ?>"><?= $t['end']['whatsapp'] . $arrow ?></a><a class="rvh-btn" href="mailto:support@revivsoft.com"><?= $t['end']['email'] ?></a></div>
</section>
</div>
