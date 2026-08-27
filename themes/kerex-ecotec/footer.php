<?php
/**
 * Dealer callout and site footer.
 *
 * @package Kerex_Ecotec
 */

$front_page_id  = (int) get_option( 'page_on_front' );
$front_page_url = $front_page_id ? get_permalink( $front_page_id ) : home_url( '/' );
$products_url   = get_post_type_archive_link( 'ke_product' );
$dealer_url     = 'https://www.terex.com/ecotec/en/find-a-dealer';
$privacy_url    = 'https://www.terex.com/en/terms-and-privacy/privacy-policy';
$terms_url      = 'https://www.terex.com/en/terms-and-privacy/terms-of-use';
$parts_url      = 'https://www.terex.com/ecotec/en/support/parts';
$warranty_url   = 'https://www.terex.com/ecotec/en/support/warranty';
$tlink_url      = 'https://www.terex.com/ecotec/en/sitemap-links/support/t-link-telematics';
$preferences_url = 'https://www.terex.com/ecotec/en/terms-privacy/preferences';
$sitemap_url    = 'https://www.terex.com/ecotec/en/terms-privacy/sitemap';
$cookie_url     = 'https://www.terex.com/ecotec/en/terms-privacy/cookie-notice';
?>
<footer class="site-footer">
	<div class="container site-footer__grid">
		<div class="footer-brand">
			<a class="site-brand site-brand--footer" href="<?php echo esc_url( $front_page_url ); ?>" rel="home">
				<img class="site-brand__logo" src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/ecotec-logo-full-colour.png' ); ?>" alt="<?php esc_attr_e( 'Terex Ecotec', 'kerex-ecotec' ); ?>" width="300" height="57">
			</a>
			<ul class="social-links" aria-label="<?php esc_attr_e( 'Terex Ecotec 공식 소셜 미디어', 'kerex-ecotec' ); ?>">
				<li><a href="https://www.facebook.com/TerexEcotec/" target="_blank" rel="noopener noreferrer">Facebook</a></li>
				<li><a href="https://www.instagram.com/terexecotec/" target="_blank" rel="noopener noreferrer">Instagram</a></li>
				<li><a href="https://www.youtube.com/user/TerexEnviroEquip" target="_blank" rel="noopener noreferrer">YouTube</a></li>
				<li><a href="https://www.linkedin.com/company/terex-ecotec-/" target="_blank" rel="noopener noreferrer">LinkedIn</a></li>
			</ul>
		</div>

		<nav class="footer-navigation" aria-label="<?php esc_attr_e( '푸터 메뉴', 'kerex-ecotec' ); ?>">
			<h2><?php esc_html_e( '제품', 'kerex-ecotec' ); ?></h2>
			<ul id="footer-menu" class="footer-menu"><li><a href="<?php echo esc_url( $products_url ); ?>"><?php esc_html_e( '제품 라인업', 'kerex-ecotec' ); ?></a></li><li><a href="<?php echo esc_url( $products_url ); ?>#family-머티리얼-핸들러"><?php esc_html_e( '머티리얼 핸들러', 'kerex-ecotec' ); ?></a></li><li><a href="<?php echo esc_url( $products_url ); ?>#family-컨베이어"><?php esc_html_e( '컨베이어', 'kerex-ecotec' ); ?></a></li><li><a href="<?php echo esc_url( $products_url ); ?>#family-금속-선별"><?php esc_html_e( '금속 선별', 'kerex-ecotec' ); ?></a></li><li><a href="<?php echo esc_url( $products_url ); ?>#family-퇴비-교반기"><?php esc_html_e( '퇴비 교반기', 'kerex-ecotec' ); ?></a></li></ul>
		</nav>

		<div class="footer-links">
			<h2><?php esc_html_e( '적용 분야', 'kerex-ecotec' ); ?></h2>
			<ul>
				<li><a href="<?php echo esc_url( $products_url ? $products_url : home_url( '/products/' ) ); ?>"><?php esc_html_e( '폐기물 재활용', 'kerex-ecotec' ); ?></a></li>
				<li><a href="<?php echo esc_url( $products_url ? $products_url : home_url( '/products/' ) ); ?>"><?php esc_html_e( '바이오매스 처리', 'kerex-ecotec' ); ?></a></li>
				<li><a href="<?php echo esc_url( $products_url ? $products_url : home_url( '/products/' ) ); ?>"><?php esc_html_e( '골재 및 토양 선별', 'kerex-ecotec' ); ?></a></li>
			</ul>
		</div>

		<div class="footer-links">
			<h2><?php esc_html_e( '고객 지원', 'kerex-ecotec' ); ?></h2>
			<ul>
				<li><a href="<?php echo esc_url( $parts_url ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( '부품', 'kerex-ecotec' ); ?></a></li>
				<li><a href="<?php echo esc_url( $warranty_url ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( '보증', 'kerex-ecotec' ); ?></a></li>
				<li><a href="https://www.terex.com/ecotec/en/support/service" target="_blank" rel="noopener noreferrer"><?php esc_html_e( '서비스', 'kerex-ecotec' ); ?></a></li>
				<li><a href="https://www.terex.com/ecotec/en/support/training" target="_blank" rel="noopener noreferrer"><?php esc_html_e( '교육', 'kerex-ecotec' ); ?></a></li>
				<li><a href="<?php echo esc_url( $tlink_url ); ?>" target="_blank" rel="noopener noreferrer">T-Link Telematics</a></li>
			</ul>
		</div>

		<div class="footer-links">
			<h2><?php esc_html_e( '회사 소개', 'kerex-ecotec' ); ?></h2>
			<ul>
				<li><a href="<?php echo esc_url( $front_page_url . '#about' ); ?>"><?php esc_html_e( '회사 소개', 'kerex-ecotec' ); ?></a></li>
				<li><a href="https://www.terex.com/ecotec/en/about" target="_blank" rel="noopener noreferrer">Terex Ecotec</a></li>
				<li><a href="https://www.terex.com/ecotec/en/about/news" target="_blank" rel="noopener noreferrer"><?php esc_html_e( '뉴스', 'kerex-ecotec' ); ?></a></li>
				<li><a href="https://www.terex.com/ecotec/en/about/newsletter" target="_blank" rel="noopener noreferrer"><?php esc_html_e( '뉴스레터', 'kerex-ecotec' ); ?></a></li>
				<li><a href="https://www.terex.com/ecotec/en/about/careers" target="_blank" rel="noopener noreferrer"><?php esc_html_e( '채용', 'kerex-ecotec' ); ?></a></li>
			</ul>
		</div>

		<div class="footer-links footer-contact">
			<h2><?php esc_html_e( '문의', 'kerex-ecotec' ); ?></h2>
			<ul>
				<li><a href="<?php echo esc_url( $front_page_url . '#support' ); ?>"><?php esc_html_e( '고객 지원', 'kerex-ecotec' ); ?></a></li>
				<li><a href="<?php echo esc_url( $dealer_url ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( '가까운 딜러 찾기', 'kerex-ecotec' ); ?></a></li>
			</ul>
		</div>

		<div id="support" class="footer-links footer-dealer">
			<h2><?php esc_html_e( '가까운 딜러를 찾으시나요?', 'kerex-ecotec' ); ?></h2>
			<a class="button" href="<?php echo esc_url( $dealer_url ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( '딜러 찾기', 'kerex-ecotec' ); ?><span class="screen-reader-text"><?php esc_html_e( '(새 창)', 'kerex-ecotec' ); ?></span></a>
		</div>
	</div>

	<div id="site-legal" class="container site-footer__legal">
		<p>&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> Terex Corporation. <?php esc_html_e( '모든 권리 보유.', 'kerex-ecotec' ); ?></p>
		<ul>
			<li><a href="<?php echo esc_url( $preferences_url ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( '설정', 'kerex-ecotec' ); ?></a></li>
			<li><a href="<?php echo esc_url( $sitemap_url ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( '사이트맵', 'kerex-ecotec' ); ?></a></li>
			<li><a href="<?php echo esc_url( $privacy_url ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( '개인정보 처리방침', 'kerex-ecotec' ); ?><span class="screen-reader-text"><?php esc_html_e( '(새 창)', 'kerex-ecotec' ); ?></span></a></li>
			<li><a href="<?php echo esc_url( $terms_url ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( '이용약관', 'kerex-ecotec' ); ?><span class="screen-reader-text"><?php esc_html_e( '(새 창)', 'kerex-ecotec' ); ?></span></a></li>
			<li><a href="<?php echo esc_url( $cookie_url ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( '쿠키 정책', 'kerex-ecotec' ); ?></a></li>
		</ul>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
