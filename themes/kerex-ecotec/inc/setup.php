<?php
/**
 * Theme supports and public assets.
 *
 * @package Kerex_Ecotec
 */

/**
 * Returns a stable cache-busting version for theme assets.
 */
function kerex_asset_version( string $asset_path ): string {
	$asset = get_template_directory() . '/' . ltrim( $asset_path, '/' );

	return (string) ( file_exists( $asset ) ? filemtime( $asset ) : wp_get_theme()->get( 'Version' ) );
}

/**
 * Configures WordPress support provided by the theme.
 */
function kerex_theme_setup(): void {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'editor-styles' );
	add_theme_support(
		'html5',
		array( 'comment-form', 'comment-list', 'gallery', 'caption', 'script', 'style' )
	);
	add_image_size( 'ke-hero', 1600, 900, true );
	add_editor_style( 'assets/css/components.css' );
	register_nav_menus(
		array(
			'primary' => __( '기본 메뉴', 'kerex-ecotec' ),
			'footer'  => __( '푸터 메뉴', 'kerex-ecotec' ),
		)
	);
}
add_action( 'after_setup_theme', 'kerex_theme_setup' );

/**
 * Prints the official Ecotec logo as the browser icon.
 */
function kerex_site_icon(): void {
	$favicon_base = 'https://www.terex.com/Assets/Icons/ecotec/';
	?>
	<link rel="icon" type="image/png" sizes="32x32" href="<?php echo esc_url( $favicon_base . 'favicon-32x32.png' ); ?>">
	<link rel="icon" type="image/png" sizes="16x16" href="<?php echo esc_url( $favicon_base . 'favicon-16x16.png' ); ?>">
	<link rel="apple-touch-icon" sizes="180x180" href="<?php echo esc_url( $favicon_base . 'apple-touch-icon.png' ); ?>">
	<?php
}
add_action( 'wp_head', 'kerex_site_icon', 1 );

/**
 * Enqueues theme presentation assets.
 */
function kerex_enqueue_assets(): void {
	wp_enqueue_style( 'kerex-ecotec', get_stylesheet_uri(), array(), kerex_asset_version( 'style.css' ) );
	wp_enqueue_style( 'kerex-components', get_template_directory_uri() . '/assets/css/components.css', array( 'kerex-ecotec' ), kerex_asset_version( 'assets/css/components.css' ) );
	wp_enqueue_script( 'kerex-navigation', get_template_directory_uri() . '/assets/js/navigation.js', array(), kerex_asset_version( 'assets/js/navigation.js' ), true );
	wp_enqueue_script( 'kerex-product-filter', get_template_directory_uri() . '/assets/js/product-filter.js', array(), kerex_asset_version( 'assets/js/product-filter.js' ), true );
	wp_enqueue_script( 'kerex-video-modal', get_template_directory_uri() . '/assets/js/video-modal.js', array(), kerex_asset_version( 'assets/js/video-modal.js' ), true );
	if ( is_singular( 'ke_product' ) ) {
		wp_enqueue_script( 'kerex-product-detail', get_template_directory_uri() . '/assets/js/product-detail.js', array(), kerex_asset_version( 'assets/js/product-detail.js' ), true );
	}
}
add_action( 'wp_enqueue_scripts', 'kerex_enqueue_assets' );
