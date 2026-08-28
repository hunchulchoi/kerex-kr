<?php
/**
 * Korean Ecotec home experience.
 *
 * @package Kerex_Ecotec
 */

get_header();

$products_url  = get_post_type_archive_link( 'ke_product' );
$products_url  = $products_url ? $products_url : home_url( '/products/' );
$assets_url    = get_template_directory_uri() . '/assets/images';
$family_config = array(
	'shredding'  => array(
		'label' => 'SHREDDING',
		'image' => 'product-shredding.webp',
		'height' => 390,
	),
	'screening'  => array(
		'label' => 'SCREENING',
		'image' => 'product-screening.webp',
		'height' => 390,
	),
	'handling'   => array(
		'label' => 'HANDLING',
		'image' => 'product-handling.webp',
		'height' => 260,
	),
	'conveying'  => array(
		'label' => 'CONVEYING',
		'image' => 'product-conveying.webp',
		'height' => 390,
	),
	'separating' => array(
		'label' => 'SEPARATING',
		'image' => 'product-separating.webp',
		'height' => 390,
	),
	'composting' => array(
		'label' => 'WINDROW TURNERS',
		'image' => 'https://www.terex.com/images/librariesprovider6/product-images/tct630_01-(1).png?sfvrsn=3b960ce8_4',
		'height' => 390,
		'url' => $products_url . '#family-composting',
	),
);

$family_products = array();
$products_query  = kerex_product_list();

foreach ( $products_query->posts as $product ) {
	$product_terms = get_the_terms( $product, 'ke_product_family' );

	if ( ! $product_terms || is_wp_error( $product_terms ) ) {
		continue;
	}

	foreach ( $product_terms as $product_term ) {
		if ( ! isset( $family_products[ $product_term->slug ] ) ) {
			$family_products[ $product_term->slug ] = $product;
		}
	}
}
?>
<main id="main-content" class="site-main home-page">
	<section id="home" class="home-hero" aria-label="<?php esc_attr_e( 'Ecotec TXS 350', 'kerex-ecotec' ); ?>">
		<picture>
			<source media="(max-width: 899px)" srcset="<?php echo esc_url( $assets_url . '/hero-ecotec-mobile-425.jpg' ); ?> 425w, <?php echo esc_url( $assets_url . '/hero-ecotec-mobile-768.jpg' ); ?> 768w, <?php echo esc_url( $assets_url . '/hero-ecotec-mobile.jpg' ); ?> 1024w" sizes="100vw">
			<img class="home-hero__image" src="<?php echo esc_url( $assets_url . '/hero-ecotec.webp' ); ?>" alt="<?php esc_attr_e( '재활용 현장에서 작업 중인 Ecotec TXS 350 장비', 'kerex-ecotec' ); ?>" width="1920" height="1080" fetchpriority="high">
		</picture>
	</section>

	<section id="about" class="section home-intro" aria-labelledby="home-intro-title">
		<div class="container home-intro__grid">
			<div class="stack home-intro__copy">
				<p class="eyebrow"><?php esc_html_e( 'SHREDDING · SCREENING · HANDLING · SEPARATING · CONVEYING', 'kerex-ecotec' ); ?></p>
				<h2 id="home-intro-title" class="section-heading"><?php esc_html_e( 'Ecotec에 오신 것을 환영합니다', 'kerex-ecotec' ); ?></h2>
				<div class="home-intro__body">
					<p><?php esc_html_e( 'Ecotec은 목재 가공·바이오매스·재활용 장비의 설계 및 제조 분야를 선도합니다. 현장의 요구를 바탕으로 개발한 제품군은 저속·중속·고속 파쇄기부터 트롬멜 및 재활용 스크린, 머티리얼 핸들러, 금속 선별기 및 모바일 컨베이어까지 폭넓게 구성됩니다.', 'kerex-ecotec' ); ?></p>
					<p><?php esc_html_e( '혁신적인 장비는 높은 처리량과 효율, 낮은 운영비, 뛰어난 정비성을 제공하여 현장 작업 조건에 최적화된 장비를 선택할 수 있습니다.', 'kerex-ecotec' ); ?></p>
				</div>
			</div>
			<div class="home-intro__media">
				<img src="<?php echo esc_url( $assets_url . '/ecotec-tbg-530t.png' ); ?>" alt="<?php esc_attr_e( 'Ecotec TBG 530T 고속 파쇄기', 'kerex-ecotec' ); ?>" width="1920" height="1080" loading="lazy">
			</div>
		</div>
	</section>

	<section id="products" class="section product-families" aria-labelledby="product-families-title">
		<span id="applications" class="anchor-target" aria-hidden="true"></span>
		<div class="container">
			<div class="product-family-grid">
				<a class="product-range-title-card" href="<?php echo esc_url( $products_url ); ?>">
					<h2 id="product-families-title"><?php esc_html_e( '제품 라인업', 'kerex-ecotec' ); ?></h2>
				</a>
				<?php foreach ( $family_config as $family_slug => $family ) : ?>
					<?php
					$term = get_term_by( 'slug', $family_slug, 'ke_product_family' );

					if ( ! $term ) {
						continue;
					}

					$card_url = $family['url'] ?? add_query_arg( 'family', sanitize_key( $family_slug ), $products_url );
					$image_url = str_starts_with( $family['image'], 'https://' ) ? $family['image'] : $assets_url . '/' . $family['image'];
					$product  = $family_products[ $family_slug ] ?? null;
					?>
					<a class="product-family-card" href="<?php echo esc_url( $card_url ); ?>">
						<span class="family-card__media">
							<img src="<?php echo esc_url( $image_url ); ?>" alt="<?php echo esc_attr( $term->name ); ?>" width="462" height="<?php echo esc_attr( (string) $family['height'] ); ?>" loading="lazy">
						</span>
						<span class="family-card__body">
							<strong><?php echo esc_html( $term->name ); ?></strong>
							<span class="family-card__action"><?php esc_html_e( '제품군 살펴보기', 'kerex-ecotec' ); ?> <span class="circle-arrow" aria-hidden="true">→</span></span>
						</span>
					</a>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<section id="video" class="section home-video" aria-labelledby="home-video-title">
		<div class="container home-video__grid">
			<h2 id="home-video-title"><?php esc_html_e( 'Phoenix 2100T 현장 작업 영상', 'kerex-ecotec' ); ?></h2>
			<div class="home-video__media">
				<img src="<?php echo esc_url( $assets_url . '/phoenix-video.webp' ); ?>" alt="<?php esc_attr_e( '작업 현장의 Phoenix 2100T 트롬멜 스크린', 'kerex-ecotec' ); ?>" width="1920" height="1060">
				<button class="home-video__play" type="button" data-video-modal-open data-video-src="https://www.youtube-nocookie.com/embed/9e2AUw0VRN0?autoplay=1">
					<span aria-hidden="true">▶</span>
					<span class="screen-reader-text"><?php esc_html_e( 'Phoenix 2100T 영상 재생', 'kerex-ecotec' ); ?></span>
				</button>
			</div>
			<div class="youtube-subscribe">
				<img src="<?php echo esc_url( $assets_url . '/youtube-logo.png' ); ?>" width="150" height="43" alt="YouTube">
				<p><?php esc_html_e( '전 세계 다양한 산업과 작업 현장에서 가동 중인 Ecotec 장비 영상을 보려면 YouTube 채널을 구독하세요.', 'kerex-ecotec' ); ?></p>
				<a class="button" href="https://www.youtube.com/user/TerexEnviroEquip" target="_blank" rel="noopener noreferrer"><?php esc_html_e( '지금 구독하기', 'kerex-ecotec' ); ?><span class="screen-reader-text"><?php esc_html_e( '(새 창)', 'kerex-ecotec' ); ?></span></a>
			</div>
		</div>
	</section>

	<div class="video-modal" hidden aria-hidden="true">
		<div class="video-modal__backdrop" data-video-modal-close></div>
		<div class="video-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="video-modal-title">
			<div class="video-modal__header"><h2 id="video-modal-title"><?php esc_html_e( 'Phoenix 2100T 현장 작업 영상', 'kerex-ecotec' ); ?></h2><button type="button" class="video-modal__close" data-video-modal-close aria-label="<?php esc_attr_e( '영상 닫기', 'kerex-ecotec' ); ?>">×</button></div>
			<div class="video-modal__frame"><iframe title="<?php esc_attr_e( 'Phoenix 2100T 현장 작업 영상', 'kerex-ecotec' ); ?>" allow="autoplay; encrypted-media; picture-in-picture" allowfullscreen></iframe></div>
		</div>
	</div>
</main>
<?php
get_footer();
