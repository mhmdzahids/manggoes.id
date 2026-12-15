<?php
/**
 * Template Part: section-testimoni (Dynamic Reviews via WP Admin -> Manggoes)
 *
 * @package Manggoes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$mg_settings  = manggoes_get_settings();
$mg_testi_sec = $mg_settings['testimonials_section'];
$mg_reviews   = $mg_settings['testimonials'];
?>
<section id="testimoni" class="mg-section mg-frame--section mg-frame--even mg-testimonial-section" aria-labelledby="mg-testimoni-heading">
	<div class="mg-container">
		<div class="mg-section-header">
			<span class="mg-eyebrow">Testimoni</span>
			<h2 id="mg-testimoni-heading" class="mg-section-header__title">
				<?php echo esc_html( $mg_testi_sec['title'] ); ?>
			</h2>
			<p class="mg-section-header__desc">
				<?php echo esc_html( $mg_testi_sec['desc'] ); ?>
			</p>
		</div>

		<div class="mg-reviews-grid">
			<?php
			foreach ( $mg_reviews as $mg_rev ) :
				$mg_card_class = ! empty( $mg_rev['highlight'] ) ? 'mg-review-card mg-card--green' : 'mg-review-card';
				$mg_stars      = isset( $mg_rev['stars'] ) ? min( 5, max( 1, absint( $mg_rev['stars'] ) ) ) : 5;
				?>
				<article class="<?php echo esc_attr( $mg_card_class ); ?>">
					<svg class="mg-review-card__quote-icon" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/></svg>
					<div>
						<div class="mg-review-card__stars" aria-label="<?php echo esc_attr( sprintf( __( '%d dari 5 bintang', 'manggoes' ), $mg_stars ) ); ?>">
							<?php for ( $mg_i = 0; $mg_i < $mg_stars; $mg_i++ ) : ?>
								<svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
							<?php endfor; ?>
						</div>
						<p class="mg-review-card__text">
							&ldquo;<?php echo esc_html( $mg_rev['quote'] ); ?>&rdquo;
						</p>
					</div>
					<div class="mg-review-card__author">
						<div class="mg-review-card__avatar"><?php echo esc_html( $mg_rev['initials'] ); ?></div>
						<div>
							<div class="mg-review-card__name"><?php echo esc_html( $mg_rev['name'] ); ?></div>
							<div class="mg-review-card__meta"><?php echo esc_html( $mg_rev['city'] ); ?></div>
						</div>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
