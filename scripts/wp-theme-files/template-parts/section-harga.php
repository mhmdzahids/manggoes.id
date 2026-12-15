<?php
/**
 * Template Part: section-harga (Dynamic Varieties & Pricing via WP Admin -> Manggoes)
 *
 * @package Manggoes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$mg_settings = manggoes_get_settings();
$mg_pricing  = $mg_settings['pricing_section'];
$mg_items    = $mg_settings['varieties'];
$mg_wa_url   = manggoes_get_contact( 'whatsapp_url' );
$mg_ig_url   = manggoes_get_contact( 'instagram_url' );
?>
<section id="harga" class="mg-section mg-frame--section mg-frame--odd mg-pricing-section" aria-labelledby="mg-pricing-heading">
	<div class="mg-container">
		<div class="mg-section-header">
			<h2 id="mg-pricing-heading" class="mg-section-header__title">
				<?php echo esc_html( $mg_pricing['title'] ); ?>
			</h2>
			<p class="mg-section-header__desc">
				<?php echo esc_html( $mg_pricing['desc'] ); ?>
			</p>
		</div>

		<div class="mg-pricing-grid">
			<?php
			foreach ( $mg_items as $mg_item ) :
				if ( isset( $mg_item['visible'] ) && empty( $mg_item['visible'] ) ) {
					continue;
				}
				$mg_btn_class = ( isset( $mg_item['cta_style'] ) && 'outlined-cream' === $mg_item['cta_style'] )
					? 'mg-btn mg-btn--outlined-cream'
					: 'mg-btn mg-btn--primary';
				$mg_item_url  = ! empty( $mg_item['cta_url'] ) ? $mg_item['cta_url'] : $mg_wa_url;
				?>
				<article class="mg-price-card">
					<div class="mg-price-card__image-wrap">
						<img
							src="<?php echo esc_url( manggoes_resolve_image_url( $mg_item['image'] ) ); ?>"
							alt="<?php echo esc_attr( isset( $mg_item['image_alt'] ) && '' !== $mg_item['image_alt'] ? $mg_item['image_alt'] : $mg_item['name'] ); ?>"
							class="mg-price-card__image"
							loading="lazy"
							width="600"
							height="450"
						>
					</div>
					<div class="mg-price-card__body">
						<h3 class="mg-price-card__title"><?php echo esc_html( $mg_item['name'] ); ?></h3>
						<p class="mg-price-card__flavor"><?php echo esc_html( $mg_item['flavor'] ); ?></p>

						<div class="mg-price-table">
							<div class="mg-price-row">
								<span class="mg-price-tier"><?php echo esc_html( $mg_item['tier1_label'] ); ?></span>
								<span class="mg-price-val">
									<?php echo esc_html( $mg_item['tier1_price'] ); ?>
									<?php if ( ! empty( $mg_item['tier1_unit'] ) ) : ?>
										<small style="font-size: 0.75rem; font-weight: normal;"><?php echo esc_html( $mg_item['tier1_unit'] ); ?></small>
									<?php endif; ?>
								</span>
							</div>
							<div class="mg-price-row mg-price-row--discount">
								<span class="mg-price-tier"><?php echo esc_html( $mg_item['tier2_label'] ); ?></span>
								<span class="mg-price-val mg-price-val--discount">
									<?php echo esc_html( $mg_item['tier2_price'] ); ?>
									<?php if ( ! empty( $mg_item['tier2_unit'] ) ) : ?>
										<small style="font-size: 0.75rem; font-weight: normal;"><?php echo esc_html( $mg_item['tier2_unit'] ); ?></small>
									<?php endif; ?>
								</span>
							</div>
						</div>

						<a href="<?php echo esc_url( $mg_item_url ); ?>" target="_blank" rel="noopener noreferrer" class="<?php echo esc_attr( $mg_btn_class ); ?>" style="margin-top: auto; width: 100%;">
							<span><?php echo esc_html( $mg_item['cta_text'] ); ?></span>
						</a>
					</div>
				</article>
			<?php endforeach; ?>
		</div>

		<!-- Penutup Bagian Harga: Info Restock Instagram -->
		<div class="mg-restock-banner">
			<div style="display: flex; align-items: center; gap: 12px;">
				<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: var(--mg-dark-olive); flex-shrink: 0;">
					<rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
					<path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
					<line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
				</svg>
				<span class="mg-restock-banner__text">
					<?php echo esc_html( $mg_pricing['restock_text'] ); ?>
				</span>
			</div>
			<a href="<?php echo esc_url( $mg_ig_url ); ?>" target="_blank" rel="noopener noreferrer" class="mg-btn mg-btn--dark" style="min-height: 38px; padding: 6px 18px; font-size: 0.8rem;">
				<span><?php echo esc_html( $mg_pricing['restock_cta'] ); ?></span>
			</a>
		</div>

	</div>
</section>
