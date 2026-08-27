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
	<div class="container site-header__inner">
		<a class="site-brand site-brand--header" href="<?php echo esc_url( $front_page_url ); ?>" rel="home">
			<img class="site-brand__logo site-brand__logo--desktop" src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/ecotec-logo-all-white.png' ); ?>" alt="<?php esc_attr_e( 'Terex Ecotec', 'kerex-ecotec' ); ?>" width="300" height="57">
			<img class="site-brand__logo site-brand__logo--mobile" src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/ecotec-logo-full-colour.png' ); ?>" alt="" width="300" height="57">
			<span class="screen-reader-text"><?php esc_html_e( 'Ecotec 홈', 'kerex-ecotec' ); ?></span>
		</a>

		<nav id="site-navigation" class="main-navigation" aria-label="<?php esc_attr_e( '기본 메뉴', 'kerex-ecotec' ); ?>">
			<div class="mobile-bottom-navigation">
				<a href="<?php echo esc_url( $front_page_url ); ?>"><?php esc_html_e( '홈', 'kerex-ecotec' ); ?></a>
				<a href="<?php echo esc_url( get_post_type_archive_link( 'ke_product' ) ); ?>"><?php esc_html_e( '제품', 'kerex-ecotec' ); ?></a>
				<a href="https://www.terex.com/ecotec/en/find-a-dealer" target="_blank" rel="noopener noreferrer"><?php esc_html_e( '딜러', 'kerex-ecotec' ); ?></a>
				<button class="menu-toggle" type="button" aria-controls="primary-menu" aria-expanded="false">
					<span class="menu-toggle__icon" aria-hidden="true"></span>
					<span class="menu-toggle__label"><?php esc_html_e( '메뉴', 'kerex-ecotec' ); ?></span>
				</button>
			</div>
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
