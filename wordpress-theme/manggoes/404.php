<?php
/**
 * 404 Not Found Template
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
		<div class="mg-wp-article" style="text-align: center;">
			<h1 class="mg-wp-article__title"><?php esc_html_e( 'Halaman tidak ditemukan', 'manggoes' ); ?></h1>
			<div class="mg-wp-article__content">
				<p><?php esc_html_e( 'Maaf, halaman yang kamu cari tidak tersedia atau sudah dipindahkan.', 'manggoes' ); ?></p>
				<p style="margin-top: 24px;">
					<a class="mg-btn-pill mg-btn-pill--primary" href="<?php echo esc_url( home_url( '/' ) ); ?>">
						<span><?php esc_html_e( 'Kembali ke Beranda Manggoes', 'manggoes' ); ?></span>
					</a>
				</p>
			</div>
		</div>
	</div>
</main>
<?php
get_template_part( 'template-parts/section', 'kontak' );
get_footer();
