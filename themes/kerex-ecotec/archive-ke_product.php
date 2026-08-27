<?php
/**
 * Equipment archive with an optional client-side family filter.
 *
 * @package Kerex_Ecotec
 */

get_header();

$filters = array(
	'all'        => __( '전체', 'kerex-ecotec' ),
	'shredding'  => __( '파쇄', 'kerex-ecotec' ),
	'screening'  => __( '선별', 'kerex-ecotec' ),
	'handling'   => __( '폐기물 핸들링', 'kerex-ecotec' ),
	'conveying'  => __( '이송', 'kerex-ecotec' ),
	'separating' => __( '분리', 'kerex-ecotec' ),
);
$products = kerex_product_list();
?>
<main id="main-content" class="site-main product-archive">
	<header class="product-archive__header">
		<div class="container stack">
			<p class="eyebrow"><?php esc_html_e( 'EQUIPMENT RANGE', 'kerex-ecotec' ); ?></p>
			<h1 class="section-heading"><?php esc_html_e( '제품 라인업', 'kerex-ecotec' ); ?></h1>
			<p><?php esc_html_e( '재활용 현장의 공정과 처리량에 맞는 Ecotec 장비를 살펴보세요.', 'kerex-ecotec' ); ?></p>
		</div>
	</header>

	<section class="product-archive__content section" aria-labelledby="product-filter-title">
		<div class="container">
			<h2 id="product-filter-title" class="screen-reader-text"><?php esc_html_e( '장비 분류 필터', 'kerex-ecotec' ); ?></h2>
			<div class="product-filter-list" role="group" aria-labelledby="product-filter-title">
				<?php foreach ( $filters as $slug => $label ) : ?>
					<button class="product-filter" type="button" data-filter="<?php echo esc_attr( $slug ); ?>" aria-pressed="<?php echo esc_attr( 'all' === $slug ? 'true' : 'false' ); ?>"><?php echo esc_html( $label ); ?></button>
				<?php endforeach; ?>
			</div>
			<p id="filter-status" class="filter-status" aria-live="polite"><?php echo esc_html( sprintf( _n( '장비 %d대가 표시되었습니다.', '장비 %d대가 표시되었습니다.', $products->post_count, 'kerex-ecotec' ), $products->post_count ) ); ?></p>

			<?php if ( $products->have_posts() ) : ?>
				<div class="equipment-grid">
					<?php while ( $products->have_posts() ) : ?>
						<?php
						$products->the_post();
						$product_terms = get_the_terms( get_the_ID(), 'ke_product_family' );
						$family_slug   = '';

						if ( is_array( $product_terms ) && ! empty( $product_terms ) ) {
							$family_slug = sanitize_html_class( $product_terms[0]->slug );
						}
						?>
						<article <?php post_class( 'equipment-card' ); ?> data-family="<?php echo esc_attr( $family_slug ); ?>">
							<a class="equipment-card__image" href="<?php echo esc_url( get_permalink() ); ?>">
								<?php echo kerex_equipment_image( get_the_ID(), 'medium_large' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Helper returns safe image markup. ?>
							</a>
							<div class="equipment-card__body stack">
								<?php if ( is_array( $product_terms ) && ! empty( $product_terms ) ) : ?>
									<p class="equipment-card__family"><?php echo esc_html( $product_terms[0]->name ); ?></p>
								<?php endif; ?>
								<h2><a href="<?php echo esc_url( get_permalink() ); ?>"><?php the_title(); ?></a></h2>
								<?php the_excerpt(); ?>
								<a class="text-link" href="<?php echo esc_url( get_permalink() ); ?>"><?php esc_html_e( '장비 상세 보기', 'kerex-ecotec' ); ?> <span aria-hidden="true">→</span></a>
							</div>
						</article>
					<?php endwhile; ?>
				</div>
				<?php wp_reset_postdata(); ?>
			<?php else : ?>
				<section class="empty-state">
					<h2><?php esc_html_e( '표시할 장비가 없습니다.', 'kerex-ecotec' ); ?></h2>
					<p><?php esc_html_e( '새 장비 정보가 곧 업데이트됩니다.', 'kerex-ecotec' ); ?></p>
				</section>
			<?php endif; ?>
		</div>
	</section>
</main>
<?php
get_footer();
