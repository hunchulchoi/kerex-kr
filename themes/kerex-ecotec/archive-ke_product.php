<?php
/** Official-style Ecotec product range. @package Kerex_Ecotec */
get_header();
$official = 'https://www.terex.com';
$families = array(
	array( 'slug' => 'screening', 'kicker' => 'TROMMEL, RECYCLING AND STARSCREEN', 'title' => '선별 장비 (Screening Equipment)', 'items' => array(
		array( 'TXS 350', '스타 스크린', '/ecotec/products/screening/starscreen/starscreen/txs-350-starscreen', '/images/librariesprovider6/default-album/txs-350-listing-image.png?sfvrsn=95d27048_4' ),
		array( 'TRS 550', '리사이클링 스크린', '/ecotec/products/screening/recycling-screen/recycling-screen/trs-550', '/images/librariesprovider6/default-album/ecotec-trs-550-recycling-screen-main.png?sfvrsn=5cabaeec_4' ),
		array( 'TTS 620T', '트롬멜 스크린', '/ecotec/products/screening/trommel-screens/trommel-screens/tts-620t-tracked-trommel-screen', '/images/librariesprovider6/default-album/tts-620t-listing-image.png?sfvrsn=90987564_4' ),
	) ),
	array( 'slug' => 'shredding', 'kicker' => 'LOW, MEDIUM AND HIGH SPEED', 'title' => '파쇄기 (Shredders)', 'items' => array(
		array( 'TBG 530T', '고속 파쇄기', '/ecotec/products/shredding/high-speed-shredders/high-speed-shredders/tbg-530t', '/images/librariesprovider6/default-album/tbg-530t-listing-image.png?sfvrsn=b6e1ea19_3' ),
		array( 'TBG 630', '고속 파쇄기', get_permalink( get_page_by_path( 'tbg-630', OBJECT, 'ke_product' ) ), '/images/librariesprovider6/default-album/tbg-630-listing-image.png?sfvrsn=f43438b9_3', true ),
		array( 'TDS V20', '중속 파쇄기', '/ecotec/products/shredding/medium-speed-shredder/medium-speed-shredder/tds-v20-twin-shaft-shredder', '/images/librariesprovider6/default-album/tds-v20-listing-image.png?sfvrsn=460a2354_5' ),
	) ),
	array( 'slug' => 'separating', 'kicker' => 'METAL SEPARATOR', 'title' => '금속 선별기 (Metal Separator)', 'items' => array(
		array( 'TMS 320', '금속 선별기', get_permalink( get_page_by_path( 'tms-320', OBJECT, 'ke_product' ) ), '/images/librariesprovider6/default-album/ecotec-tms-320-metal-separatorf10f3c12-db92-4966-b52b-aca8e5a69260.png?sfvrsn=c88c4aa4_2', true ),
	) ),
	array( 'slug' => 'composting', 'kicker' => 'WINDROW TURNERS', 'title' => '퇴비 교반기 (Windrow Turners)', 'items' => array(
		array( 'TCT 630', '퇴비 교반기', '/ecotec/products/composting/windrow-turner/tct-630', '/images/librariesprovider6/product-images/tct630_01-(1).png?sfvrsn=3b960ce8_4' ),
		array( 'TCT 580', '퇴비 교반기', '/ecotec/products/composting/windrow-turner/tct-580', '/images/librariesprovider6/product-images/tct-630/terex-ecotec-tct-580-windrow-turner-thumbail.png?sfvrsn=e97da482_4' ),
	) ),
	array( 'slug' => 'handling', 'kicker' => 'WASTE HANDLERS', 'title' => '머티리얼 핸들러 (Waste Handlers)', 'items' => array(
		array( 'TWH 251', '머티리얼 핸들러', '/ecotec/products/handling/waste-handlers/twh-251', '/images/librariesprovider6/default-album/ecotec-twh-251-waste-handler.jpg?sfvrsn=633b3e00_9' ),
		array( 'TWH 236', '머티리얼 핸들러', '/ecotec/products/handling/waste-handlers/twh-236', '/images/librariesprovider6/placeholder-images/twh-236171e6421ceee4a089b9ac274d1392ffa.jpg?sfvrsn=c10c1058_2' ),
		array( 'TWH 228', '머티리얼 핸들러', '/ecotec/products/handling/waste-handlers/twh-228', '/images/librariesprovider6/product-images/ecotec-twh-228-waste-handler.jpg?sfvrsn=e2384156_22' ),
	) ),
	array( 'slug' => 'conveying', 'kicker' => 'HIGH LEVEL AND LOW LEVEL', 'title' => '이송 및 적치 컨베이어 (Conveyors)', 'items' => array(
		array( 'TFC 75 Organics Orbital', '컨베이어', '/ecotec/products/conveying/tracked-conveyors/tfc-75-organics-orbital-high-level-feeder', '/images/librariesprovider6/product-images/ecotec-tfc-75-organics-orbital-high-level-feeder.jpg?sfvrsn=d9ec9fb8_16' ),
		array( 'TFC 75 Organics', '컨베이어', '/ecotec/products/conveying/tracked-conveyors/tfc-75-organics-high-level-feeder', '/images/librariesprovider6/product-images/ecotec-tfc-75-organics-high-level-feeder.jpg?sfvrsn=f03b427b_10' ),
		array( 'TSC 80T', '트랙 장착형 컨베이어', get_permalink( get_page_by_path( 'tsc-80t', OBJECT, 'ke_product' ) ), get_template_directory_uri() . '/assets/images/product-conveying.webp', true, true ),
	) ),
);
?>
<main id="main-content" class="site-main product-archive">
	<nav class="container product-breadcrumbs" aria-label="<?php esc_attr_e( '현재 페이지 경로', 'kerex-ecotec' ); ?>"><ol><li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( '홈', 'kerex-ecotec' ); ?></a></li><li><?php esc_html_e( '제품', 'kerex-ecotec' ); ?></li><li aria-current="page"><?php esc_html_e( '제품 라인업', 'kerex-ecotec' ); ?></li></ol></nav>
	<section class="container product-overview-banner" aria-labelledby="product-overview-title"><img src="<?php echo esc_url( $official . '/images/librariesprovider6/default-album/banners/ecotec_website-heros-2026_overview.tmb-1920x.jpg?sfvrsn=6b334189_7' ); ?>" alt=""><div><h1 id="product-overview-title"><?php esc_html_e( '제품 개요', 'kerex-ecotec' ); ?></h1></div></section>
	<div class="container official-product-families">
	<?php foreach ( $families as $family ) : ?>
		<section class="product-family-section" aria-labelledby="family-<?php echo esc_attr( $family['slug'] ); ?>"><header><p><?php echo esc_html( $family['kicker'] ); ?></p><h2 id="family-<?php echo esc_attr( $family['slug'] ); ?>"><?php echo esc_html( $family['title'] ); ?></h2><span aria-hidden="true">← &nbsp; →</span></header><div class="product-family-rail">
		<?php foreach ( $family['items'] as $item ) : $local_link = ! empty( $item[4] ); $local_image = ! empty( $item[5] ); $href = $local_link ? $item[2] : $official . $item[2]; $image = $local_image ? $item[3] : $official . $item[3]; ?>
			<article class="official-product-card"><a href="<?php echo esc_url( $href ); ?>"<?php echo $local_link ? '' : ' target="_blank" rel="noopener noreferrer"'; ?>><img src="<?php echo esc_url( $image ); ?>" alt="<?php echo esc_attr( $item[0] ); ?>" loading="eager"><strong><?php echo esc_html( $item[0] ); ?></strong><span><?php echo esc_html( $item[1] ); ?></span><small><?php esc_html_e( '자세히 보기', 'kerex-ecotec' ); ?> <b aria-hidden="true">→</b></small></a></article>
		<?php endforeach; ?>
		</div></section>
	<?php endforeach; ?>
	</div>
</main>
<?php get_footer();
