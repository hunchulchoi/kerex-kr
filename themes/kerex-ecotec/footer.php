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
				<li><a href="https://www.facebook.com/TerexEcotec/" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><svg class="social-icon" aria-hidden="true" viewBox="0 0 24 24"><path d="M14 8h3V4.2c-.5-.1-2.1-.2-4-.2-3.9 0-6.5 2.4-6.5 6.8V14H3v4h3.5v10h4.3V18h3.6l.6-4h-4.2v-2.8C10.8 10 11.1 8 14 8Z" transform="scale(.75) translate(4 -2)"/></svg></a></li>
				<li><a href="https://www.instagram.com/terexecotec/" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><svg class="social-icon" aria-hidden="true" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="5" fill="none"/><circle cx="12" cy="12" r="4.2" fill="none"/><circle class="social-icon__dot" cx="17.5" cy="6.5" r="1"/></svg></a></li>
				<li><a href="https://www.youtube.com/user/TerexEnviroEquip" target="_blank" rel="noopener noreferrer" aria-label="YouTube"><svg class="social-icon" aria-hidden="true" viewBox="0 0 24 24"><path d="M21 7.2a2.8 2.8 0 0 0-2-2C17.2 4.7 12 4.7 12 4.7s-5.2 0-7 .5a2.8 2.8 0 0 0-2 2A29 29 0 0 0 2.5 12 29 29 0 0 0 3 16.8a2.8 2.8 0 0 0 2 2c1.8.5 7 .5 7 .5s5.2 0 7-.5a2.8 2.8 0 0 0 2-2 29 29 0 0 0 .5-4.8 29 29 0 0 0-.5-4.8ZM10 15.2V8.8l5.5 3.2-5.5 3.2Z"/></svg></a></li>
				<li><a href="https://www.linkedin.com/company/terex-ecotec-/" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn"><svg class="social-icon" aria-hidden="true" viewBox="0 0 24 24"><path d="M5.2 8.2H1.6V20h3.6V8.2ZM3.4 2.4a2.1 2.1 0 1 0 0 4.2 2.1 2.1 0 0 0 0-4.2ZM20 13.2c0-3.6-1.9-5.3-4.5-5.3-2.1 0-3 1.1-3.5 1.9V8.2H8.4V20H12v-5.8c0-1.5.3-3 2.2-3 1.9 0 1.9 1.8 1.9 3.1V20h3.6l.3-6.8Z"/></svg></a></li>
			</ul>
		</div>

		<nav class="footer-navigation" aria-label="<?php esc_attr_e( '푸터 메뉴', 'kerex-ecotec' ); ?>">
			<h2><?php esc_html_e( '제품', 'kerex-ecotec' ); ?></h2>
			<ul id="footer-menu" class="footer-menu"><li><a href="<?php echo esc_url( $products_url ); ?>"><?php esc_html_e( '제품 라인업', 'kerex-ecotec' ); ?></a></li><li><a href="<?php echo esc_url( $products_url ); ?>#family-screening"><?php esc_html_e( '선별 장비', 'kerex-ecotec' ); ?></a></li><li><a href="<?php echo esc_url( $products_url ); ?>#family-shredding"><?php esc_html_e( '파쇄기', 'kerex-ecotec' ); ?></a></li><li><a href="<?php echo esc_url( $products_url ); ?>#family-separating"><?php esc_html_e( '금속 선별기', 'kerex-ecotec' ); ?></a></li><li><a href="<?php echo esc_url( $products_url ); ?>#family-composting"><?php esc_html_e( '퇴비 교반기', 'kerex-ecotec' ); ?></a></li><li><a href="<?php echo esc_url( $products_url ); ?>#family-handling"><?php esc_html_e( '머티리얼 핸들러', 'kerex-ecotec' ); ?></a></li><li><a href="<?php echo esc_url( $products_url ); ?>#family-conveying"><?php esc_html_e( '이송 및 적치 컨베이어', 'kerex-ecotec' ); ?></a></li></ul>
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
