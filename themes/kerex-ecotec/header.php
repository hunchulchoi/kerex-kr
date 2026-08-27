<?php
/**
 * Site header and global navigation.
 *
 * @package Kerex_Ecotec
 */

$front_page_id  = (int) get_option( 'page_on_front' );
$front_page_url = $front_page_id ? get_permalink( $front_page_id ) : home_url( '/' );
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#main-content"><?php esc_html_e( '본문으로 바로가기', 'kerex-ecotec' ); ?></a>

<header class="site-header">
	<div class="utility-bar">
		<div class="container utility-bar__inner">
			<p><?php esc_html_e( '대한민국 공식 Ecotec 장비 안내', 'kerex-ecotec' ); ?></p>
			<a href="<?php echo esc_url( $front_page_url . '#support' ); ?>"><?php esc_html_e( '고객 지원', 'kerex-ecotec' ); ?></a>
		</div>
	</div>

	<div class="container site-header__inner">
		<a class="site-brand" href="<?php echo esc_url( $front_page_url ); ?>" rel="home">
			<span class="site-brand__terex">TEREX</span>
			<span class="site-brand__ecotec">ECOTEC KOREA</span>
		</a>

		<nav id="site-navigation" class="main-navigation" aria-label="<?php esc_attr_e( '기본 메뉴', 'kerex-ecotec' ); ?>">
			<button class="menu-toggle" type="button" aria-controls="primary-menu" aria-expanded="false">
				<span class="menu-toggle__icon" aria-hidden="true"></span>
				<span class="menu-toggle__label"><?php esc_html_e( '메뉴', 'kerex-ecotec' ); ?></span>
			</button>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'menu_id'        => 'primary-menu',
					'menu_class'     => 'primary-menu',
					'container'      => false,
					'depth'          => 1,
					'fallback_cb'    => false,
				)
			);
			?>
		</nav>

		<a class="button button--compact header-cta" href="<?php echo esc_url( $front_page_url . '#support' ); ?>">
			<?php esc_html_e( '문의하기', 'kerex-ecotec' ); ?>
		</a>
	</div>
</header>
