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
?>
<aside id="support" class="dealer-cta" aria-labelledby="dealer-cta-title">
	<div class="container dealer-cta__inner">
		<div>
			<p class="eyebrow"><?php esc_html_e( 'LOCAL EXPERTISE', 'kerex-ecotec' ); ?></p>
			<h2 id="dealer-cta-title"><?php esc_html_e( '가까운 Ecotec 딜러 찾기', 'kerex-ecotec' ); ?></h2>
			<p><?php esc_html_e( '장비 선택부터 현장 지원까지 가까운 Ecotec 딜러와 상담하세요.', 'kerex-ecotec' ); ?></p>
		</div>
		<div class="cluster dealer-cta__actions">
			<a class="button button--dark" href="<?php echo esc_url( $dealer_url ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( '딜러 찾기', 'kerex-ecotec' ); ?><span class="screen-reader-text"><?php esc_html_e( '(새 창)', 'kerex-ecotec' ); ?></span></a>
			<a class="dealer-cta__secondary" href="<?php echo esc_url( $products_url ? $products_url : home_url( '/products/' ) ); ?>"><?php esc_html_e( '제품 라인업 보기', 'kerex-ecotec' ); ?></a>
		</div>
	</div>
</aside>

<footer class="site-footer">
	<div class="container site-footer__grid">
		<div class="footer-brand">
			<a class="site-brand site-brand--footer" href="<?php echo esc_url( $front_page_url ); ?>" rel="home">
				<span class="site-brand__terex">TEREX</span>
				<span class="site-brand__ecotec">ECOTEC KOREA</span>
			</a>
			<p><?php esc_html_e( '폐기물을 가치 있는 자원으로 전환하는 재활용 장비 솔루션.', 'kerex-ecotec' ); ?></p>
		</div>

		<nav class="footer-navigation" aria-label="<?php esc_attr_e( '푸터 메뉴', 'kerex-ecotec' ); ?>">
			<h2><?php esc_html_e( '제품', 'kerex-ecotec' ); ?></h2>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'footer',
					'menu_id'        => 'footer-menu',
					'menu_class'     => 'footer-menu',
					'container'      => false,
					'depth'          => 1,
					'fallback_cb'    => false,
				)
			);
			?>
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
				<li><a href="<?php echo esc_url( $front_page_url . '#support' ); ?>"><?php esc_html_e( '딜러 안내', 'kerex-ecotec' ); ?></a></li>
				<li><a href="<?php echo esc_url( $front_page_url . '#support' ); ?>"><?php esc_html_e( '고객 지원', 'kerex-ecotec' ); ?></a></li>
			</ul>
		</div>

		<div class="footer-links">
			<h2><?php esc_html_e( '회사 소개', 'kerex-ecotec' ); ?></h2>
			<ul>
				<li><a href="<?php echo esc_url( $front_page_url . '#about' ); ?>"><?php esc_html_e( '회사 소개', 'kerex-ecotec' ); ?></a></li>
				<li><a href="<?php echo esc_url( $front_page_url ); ?>"><?php esc_html_e( 'TEREX ECOTEC KOREA', 'kerex-ecotec' ); ?></a></li>
			</ul>
		</div>
	</div>

	<div id="site-legal" class="container site-footer__legal">
		<p>&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> TEREX ECOTEC KOREA. <?php esc_html_e( '모든 권리 보유.', 'kerex-ecotec' ); ?></p>
		<ul>
			<li><a href="<?php echo esc_url( $privacy_url ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( '개인정보 처리방침', 'kerex-ecotec' ); ?><span class="screen-reader-text"><?php esc_html_e( '(새 창)', 'kerex-ecotec' ); ?></span></a></li>
			<li><a href="<?php echo esc_url( $terms_url ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( '이용약관', 'kerex-ecotec' ); ?><span class="screen-reader-text"><?php esc_html_e( '(새 창)', 'kerex-ecotec' ); ?></span></a></li>
		</ul>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
