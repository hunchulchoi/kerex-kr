<?php
/**
 * Default template.
 *
 * @package Kerex_Ecotec
 */

get_header();
?>
<main id="main-content" class="site-main">
	<header class="page-header">
		<h1><?php esc_html_e( '최신 소식', 'kerex-ecotec' ); ?></h1>
	</header>
	<?php if ( have_posts() ) : ?>
		<?php while ( have_posts() ) : ?>
			<?php the_post(); ?>
			<article <?php post_class(); ?>>
				<header>
					<h2><a href="<?php echo esc_url( get_permalink() ); ?>"><?php the_title(); ?></a></h2>
				</header>
				<div class="entry-content">
					<?php the_content(); ?>
				</div>
			</article>
		<?php endwhile; ?>
	<?php else : ?>
		<section class="empty-state">
			<h2><?php esc_html_e( '표시할 콘텐츠가 없습니다.', 'kerex-ecotec' ); ?></h2>
			<p><?php esc_html_e( '새로운 장비와 소식이 곧 업데이트됩니다.', 'kerex-ecotec' ); ?></p>
		</section>
	<?php endif; ?>
</main>
<?php
get_footer();
