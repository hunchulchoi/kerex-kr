<?php
/**
 * Single equipment presentation.
 *
 * @package Kerex_Ecotec
 */

get_header();

while ( have_posts() ) :
	the_post();

	$product_id         = get_the_ID();
	$raw_specifications = get_post_meta( $product_id, '_ke_specs', true );
	$raw_features       = get_post_meta( $product_id, '_ke_features', true );
	$raw_applications   = get_post_meta( $product_id, '_ke_applications', true );
	$raw_brochure_url   = get_post_meta( $product_id, '_ke_brochure_url', true );
	$specifications     = array();
	$features           = array();
	$applications       = array();
	$brochure_url       = is_string( $raw_brochure_url ) ? esc_url_raw( $raw_brochure_url ) : '';

	if ( is_array( $raw_specifications ) ) {
		foreach ( $raw_specifications as $specification ) {
			if ( ! is_array( $specification ) || ! isset( $specification['label'], $specification['value'] ) || ! is_scalar( $specification['label'] ) || ! is_scalar( $specification['value'] ) ) {
				continue;
			}

			$label = sanitize_text_field( (string) $specification['label'] );
			$value = sanitize_text_field( (string) $specification['value'] );

			if ( '' !== $label && '' !== $value ) {
				$specifications[] = array(
					'label' => $label,
					'value' => $value,
				);
			}
		}
	}

	foreach ( array( 'features' => $raw_features, 'applications' => $raw_applications ) as $list_name => $raw_list ) {
		if ( ! is_array( $raw_list ) ) {
			continue;
		}

		foreach ( $raw_list as $raw_item ) {
			if ( ! is_scalar( $raw_item ) ) {
				continue;
			}

			$item = sanitize_text_field( (string) $raw_item );

			if ( '' !== $item ) {
				${$list_name}[] = $item;
			}
		}
	}

	$product_terms = get_the_terms( $product_id, 'ke_product_family' );
	$product_terms = is_array( $product_terms ) ? $product_terms : array();
	?>
	<main id="main-content" class="site-main product-detail">
		<article <?php post_class(); ?>>
			<header class="product-hero">
				<div class="container product-hero__grid">
					<div class="product-hero__copy stack">
						<?php if ( ! empty( $product_terms ) ) : ?>
							<p class="eyebrow"><?php echo esc_html( $product_terms[0]->name ); ?></p>
						<?php endif; ?>
						<h1><?php echo esc_html( get_the_title() ); ?></h1>
						<?php if ( has_excerpt() ) : ?>
							<p class="product-hero__summary"><?php echo esc_html( get_the_excerpt() ); ?></p>
						<?php endif; ?>
						<div class="cluster product-hero__actions">
							<a class="button" href="#support"><?php esc_html_e( '제품 문의하기', 'kerex-ecotec' ); ?></a>
							<?php if ( '' !== $brochure_url ) : ?>
								<a class="button button--outline-light" href="<?php echo esc_url( $brochure_url ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( '브로셔 보기', 'kerex-ecotec' ); ?><span class="screen-reader-text"><?php esc_html_e( '(새 창)', 'kerex-ecotec' ); ?></span></a>
							<?php endif; ?>
						</div>
					</div>
					<div class="product-hero__media">
						<?php echo wp_kses_post( kerex_equipment_image( $product_id, 'ke-hero' ) ); ?>
					</div>
				</div>
			</header>

			<?php if ( '' !== trim( get_the_content() ) ) : ?>
				<section class="section product-intro" aria-labelledby="product-intro-title">
					<div class="container product-copy stack">
						<h2 id="product-intro-title" class="section-heading"><?php esc_html_e( '장비 소개', 'kerex-ecotec' ); ?></h2>
						<?php echo wp_kses_post( apply_filters( 'the_content', get_the_content() ) ); ?>
					</div>
				</section>
			<?php endif; ?>

			<?php if ( ! empty( $features ) ) : ?>
				<section class="section product-features" aria-labelledby="product-features-title">
					<div class="container">
						<p class="eyebrow"><?php esc_html_e( 'FEATURES', 'kerex-ecotec' ); ?></p>
						<h2 id="product-features-title" class="section-heading"><?php esc_html_e( '주요 특징', 'kerex-ecotec' ); ?></h2>
						<ul class="feature-list">
							<?php foreach ( $features as $feature ) : ?>
								<li><?php echo esc_html( $feature ); ?></li>
							<?php endforeach; ?>
						</ul>
					</div>
				</section>
			<?php endif; ?>

			<?php if ( ! empty( $specifications ) ) : ?>
				<section class="section product-specifications" aria-labelledby="product-specifications-title">
					<div class="container">
						<p class="eyebrow"><?php esc_html_e( 'SPECIFICATIONS', 'kerex-ecotec' ); ?></p>
						<h2 id="product-specifications-title" class="section-heading"><?php esc_html_e( '주요 사양', 'kerex-ecotec' ); ?></h2>
						<div class="spec-table-wrap">
							<table class="spec-table">
								<tbody>
									<?php foreach ( $specifications as $specification ) : ?>
										<tr>
											<th scope="row"><?php echo esc_html( $specification['label'] ); ?></th>
											<td><?php echo esc_html( $specification['value'] ); ?></td>
										</tr>
									<?php endforeach; ?>
								</tbody>
							</table>
						</div>
					</div>
				</section>
			<?php endif; ?>

			<?php if ( ! empty( $applications ) ) : ?>
				<section class="section product-applications" aria-labelledby="product-applications-title">
					<div class="container">
						<p class="eyebrow"><?php esc_html_e( 'APPLICATIONS', 'kerex-ecotec' ); ?></p>
						<h2 id="product-applications-title" class="section-heading"><?php esc_html_e( '적용 분야', 'kerex-ecotec' ); ?></h2>
						<ul class="application-list">
							<?php foreach ( $applications as $application ) : ?>
								<li><?php echo esc_html( $application ); ?></li>
							<?php endforeach; ?>
						</ul>
					</div>
				</section>
			<?php endif; ?>

			<?php
			$related_products = new WP_Query(
				array(
					'post_type'      => 'ke_product',
					'post_status'    => 'publish',
					'posts_per_page' => 3,
					'post__not_in'   => array( $product_id ),
					'orderby'        => array( 'menu_order' => 'ASC', 'title' => 'ASC' ),
				)
			);
			?>
			<?php if ( $related_products->have_posts() ) : ?>
					<section class="section related-products" aria-labelledby="related-products-title">
						<div class="container">
							<h2 id="related-products-title" class="section-heading"><?php esc_html_e( '관련 제품', 'kerex-ecotec' ); ?></h2>
							<div class="equipment-grid">
								<?php while ( $related_products->have_posts() ) : ?>
									<?php $related_products->the_post(); ?>
									<article <?php post_class( 'equipment-card' ); ?>>
										<a class="equipment-card__image" href="<?php echo esc_url( get_permalink() ); ?>">
											<?php echo wp_kses_post( kerex_equipment_image( get_the_ID(), 'medium_large' ) ); ?>
										</a>
										<div class="equipment-card__body stack">
											<h3><a href="<?php echo esc_url( get_permalink() ); ?>"><?php echo esc_html( get_the_title() ); ?></a></h3>
											<p><?php echo esc_html( get_the_excerpt() ); ?></p>
											<a class="text-link" href="<?php echo esc_url( get_permalink() ); ?>"><?php esc_html_e( '장비 상세 보기', 'kerex-ecotec' ); ?> <span aria-hidden="true">→</span></a>
										</div>
									</article>
								<?php endwhile; ?>
							</div>
						</div>
					</section>
			<?php endif; ?>
			<?php wp_reset_postdata(); ?>
		</article>
	</main>
	<?php
endwhile;

get_footer();
