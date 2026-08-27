<?php
/**
 * Default template.
 *
 * @package Kerex_Ecotec
 */

get_header();
?>
<main id="main-content" class="site-main">
	<?php if ( have_posts() ) : ?>
		<?php while ( have_posts() ) : ?>
			<?php the_post(); ?>
			<article <?php post_class(); ?>>
				<header>
					<h1><a href="<?php echo esc_url( get_permalink() ); ?>"><?php the_title(); ?></a></h1>
				</header>
				<div class="entry-content">
					<?php the_content(); ?>
				</div>
			</article>
		<?php endwhile; ?>
	<?php else : ?>
		<section class="empty-state">
			<h1><?php esc_html_e( '표시할 콘텐츠가 없습니다.', 'kerex-ecotec' ); ?></h1>
			<p><?php esc_html_e( '새로운 장비와 소식이 곧 업데이트됩니다.', 'kerex-ecotec' ); ?></p>
		</section>
	<?php endif; ?>
</main>
<?php
get_footer();
