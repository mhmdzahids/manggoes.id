<?php
/**
 * Main Template File
 *
 * Renders the full Manggoes landing page on the site home / front page,
 * and a clean editorial archive wrapper on blog/archive routes.
 *
 * @package Manggoes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

if ( is_front_page() ) {
	get_template_part( 'template-parts/landing-content' );
} else {
	get_template_part( 'template-parts/inner-nav' );
	?>
	<main id="mg-main" class="mg-wp-singular">
		<div class="mg-container">
			<?php if ( have_posts() ) : ?>
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<article id="post-<?php the_ID(); ?>" <?php post_class( 'mg-wp-article' ); ?>>
						<h1 class="mg-wp-article__title">
							<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
						</h1>
						<div class="mg-wp-article__content">
							<?php the_excerpt(); ?>
						</div>
					</article>
				<?php endwhile; ?>
			<?php else : ?>
				<div class="mg-wp-article">
					<h1 class="mg-wp-article__title"><?php esc_html_e( 'Belum ada konten', 'manggoes' ); ?></h1>
					<div class="mg-wp-article__content">
						<p><?php esc_html_e( 'Silakan kembali ke beranda Manggoes untuk melihat pilihan mangga segar Indramayu.', 'manggoes' ); ?></p>
						<p><a class="mg-btn mg-btn--primary" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Kembali ke Beranda', 'manggoes' ); ?></a></p>
					</div>
				</div>
			<?php endif; ?>
		</div>
	</main>
	<?php
	get_template_part( 'template-parts/section', 'kontak' );
}

get_footer();
