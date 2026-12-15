<?php
/**
 * Single Post Template
 *
 * @package Manggoes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
get_template_part( 'template-parts/inner-nav' );
?>
<main id="mg-main" class="mg-wp-singular">
	<div class="mg-container">
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'mg-wp-article' ); ?>>
				<p style="font-size: 0.875rem; color: var(--mg-muted); margin-bottom: 10px;">
					<?php echo esc_html( get_the_date() ); ?>
				</p>
				<h1 class="mg-wp-article__title"><?php the_title(); ?></h1>
				<?php if ( has_post_thumbnail() ) : ?>
					<div style="margin-bottom: 24px; border-radius: 14px; overflow: hidden;">
						<?php the_post_thumbnail( 'large' ); ?>
					</div>
				<?php endif; ?>
				<div class="mg-wp-article__content">
					<?php the_content(); ?>
				</div>
				<p style="margin-top: 32px;">
					<a class="mg-btn-pill mg-btn-pill--secondary" href="<?php echo esc_url( home_url( '/' ) ); ?>">
						<span>&larr; <?php esc_html_e( 'Kembali ke Beranda', 'manggoes' ); ?></span>
					</a>
				</p>
			</article>
		<?php endwhile; ?>
	</div>
</main>
<?php
get_template_part( 'template-parts/section', 'kontak' );
get_footer();
