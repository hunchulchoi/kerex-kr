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
	'separating' => array(
		'label' => 'SEPARATING',
		'image' => 'product-separating.webp',
		'height' => 390,
	),
	'conveying'  => array(
		'label' => 'CONVEYING',
		'image' => 'product-conveying.webp',
		'height' => 390,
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
	<section id="home" class="home-hero" aria-labelledby="home-hero-title">
		<img class="home-hero__image" src="<?php echo esc_url( $assets_url . '/hero-ecotec.webp' ); ?>" alt="<?php esc_attr_e( '재활용 현장에서 작업 중인 Ecotec TXS 350 장비', 'kerex-ecotec' ); ?>" width="1920" height="1080" fetchpriority="high">
		<div class="home-hero__overlay" aria-hidden="true"></div>
		<div class="container home-hero__content stack">
			<p class="eyebrow"><?php esc_html_e( 'SHREDDING · SCREENING · HANDLING · SEPARATING · CONVEYING', 'kerex-ecotec' ); ?></p>
			<h1 id="home-hero-title"><?php esc_html_e( '폐기물을 가치 있는 자원으로', 'kerex-ecotec' ); ?></h1>
			<p><?php esc_html_e( '목재, 바이오매스, 폐기물 재활용 현장을 위한 검증된 이동식 장비 솔루션을 만나보세요.', 'kerex-ecotec' ); ?></p>
			<div class="cluster home-hero__actions">
				<a class="button" href="#products"><?php esc_html_e( '제품 라인업', 'kerex-ecotec' ); ?></a>
				<a class="button button--outline-light" href="#support"><?php esc_html_e( '전문가와 상담하기', 'kerex-ecotec' ); ?></a>
			</div>
		</div>
	</section>

	<section id="about" class="section home-intro" aria-labelledby="home-intro-title">
		<div class="container home-intro__grid">
			<div class="home-intro__media">
				<img src="<?php echo esc_url( $assets_url . '/product-shredding.webp' ); ?>" alt="<?php esc_attr_e( 'Ecotec 파쇄 장비', 'kerex-ecotec' ); ?>" width="462" height="390" loading="lazy">
			</div>
			<div class="stack home-intro__copy">
				<p class="eyebrow"><?php esc_html_e( 'SHREDDING · SCREENING · HANDLING · SEPARATING · CONVEYING', 'kerex-ecotec' ); ?></p>
				<h2 id="home-intro-title" class="section-heading"><?php esc_html_e( 'Ecotec에 오신 것을 환영합니다', 'kerex-ecotec' ); ?></h2>
				<p><?php esc_html_e( 'Ecotec은 목재 가공·바이오매스·재활용 장비의 설계 및 제조 분야를 선도합니다. 현장의 요구를 바탕으로 개발한 제품군은 저속·중속·고속 파쇄기부터 트롬멜 및 재활용 스크린, 폐기물 핸들러, 금속 분리기와 컨베이어까지 폭넓게 구성됩니다.', 'kerex-ecotec' ); ?></p>
				<p><?php esc_html_e( '혁신적인 장비는 높은 처리량과 효율, 낮은 운영비, 우수한 정비성을 제공해 각 작업 환경에 알맞은 솔루션을 선택하도록 돕습니다.', 'kerex-ecotec' ); ?></p>
			</div>
		</div>
	</section>

	<section id="products" class="section product-families" aria-labelledby="product-families-title">
		<div class="container">
			<div class="product-families__heading">
				<div>
					<p class="eyebrow"><?php esc_html_e( 'PRODUCT RANGE', 'kerex-ecotec' ); ?></p>
					<h2 id="product-families-title" class="section-heading"><?php esc_html_e( '제품 라인업', 'kerex-ecotec' ); ?></h2>
				</div>
				<a class="text-link" href="<?php echo esc_url( $products_url ); ?>"><?php esc_html_e( '모든 장비 보기', 'kerex-ecotec' ); ?> <span aria-hidden="true">→</span></a>
			</div>

			<div class="product-family-grid">
				<?php foreach ( $family_config as $family_slug => $family ) : ?>
					<?php
					$term = get_term_by( 'slug', $family_slug, 'ke_product_family' );

					if ( ! $term ) {
						continue;
					}

					$term_url = get_term_link( $term );
					$card_url = is_wp_error( $term_url ) ? $products_url : $term_url;
					$product  = $family_products[ $family_slug ] ?? null;
					?>
					<a class="product-family-card" href="<?php echo esc_url( $card_url ); ?>">
						<span class="family-card__media">
							<img src="<?php echo esc_url( $assets_url . '/' . $family['image'] ); ?>" alt="<?php echo esc_attr( $term->name ); ?>" width="462" height="<?php echo esc_attr( (string) $family['height'] ); ?>" loading="lazy">
						</span>
						<span class="family-card__body">
							<span class="family-card__label"><?php echo esc_html( $family['label'] ); ?></span>
							<strong><?php echo esc_html( $term->name ); ?></strong>
							<?php if ( $product ) : ?>
								<span class="family-card__example"><?php echo esc_html( get_the_title( $product ) ); ?></span>
							<?php endif; ?>
							<span class="family-card__action"><?php esc_html_e( '제품군 살펴보기', 'kerex-ecotec' ); ?> <span aria-hidden="true">→</span></span>
						</span>
					</a>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<section id="video" class="section home-video" aria-labelledby="home-video-title">
		<div class="container home-video__grid">
			<div class="home-video__media">
				<img src="<?php echo esc_url( $assets_url . '/phoenix-video.webp' ); ?>" alt="<?php esc_attr_e( '작업 현장의 Phoenix 2100T 트롬멜 스크린', 'kerex-ecotec' ); ?>" width="1920" height="1060" loading="lazy">
				<a class="home-video__play" href="https://www.youtube.com/watch?v=9e2AUw0VRN0" target="_blank" rel="noopener noreferrer">
					<span aria-hidden="true">▶</span>
					<span class="screen-reader-text"><?php esc_html_e( 'Phoenix 2100T 영상 보기 (새 창)', 'kerex-ecotec' ); ?></span>
				</a>
			</div>
			<div class="stack home-video__copy">
				<p class="eyebrow"><?php esc_html_e( 'WATCH IN ACTION', 'kerex-ecotec' ); ?></p>
				<h2 id="home-video-title"><?php esc_html_e( 'Phoenix 2100T의 현장 성능', 'kerex-ecotec' ); ?></h2>
				<p><?php esc_html_e( '퇴비, 바이오매스, 토양, 임목·조경 폐기물, 건설·철거 폐기물 및 골재를 정밀하게 선별하는 트랙 장착형 트롬멜 스크린을 영상으로 확인하세요.', 'kerex-ecotec' ); ?></p>
				<a class="text-link text-link--light" href="https://www.youtube.com/watch?v=9e2AUw0VRN0" target="_blank" rel="noopener noreferrer"><?php esc_html_e( '영상 보기', 'kerex-ecotec' ); ?> <span aria-hidden="true">→</span><span class="screen-reader-text"><?php esc_html_e( '(새 창)', 'kerex-ecotec' ); ?></span></a>
			</div>
		</div>
	</section>
</main>
<?php
get_footer();
