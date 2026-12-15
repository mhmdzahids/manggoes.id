<?php
/**
 * Template Part: section-faq (Dynamic FAQs via WP Admin -> Manggoes)
 *
 * @package Manggoes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$mg_settings       = manggoes_get_settings();
$mg_faq_sec        = $mg_settings['faq_section'];
$mg_faqs           = $mg_settings['faqs'];
$mg_allowed_answer = array(
	'strong' => array(),
	'em'     => array(),
	'br'     => array(),
);
?>
<section id="faq" class="mg-section mg-frame--section mg-frame--even mg-faq-section" aria-labelledby="mg-faq-heading">
	<div class="mg-container">
		<div class="mg-faq-layout">
			<div class="mg-faq-header-sticky">
				<div class="mg-section-header mg-section-header--left">
					<span class="mg-eyebrow">Tanya Jawab</span>
					<h2 id="mg-faq-heading" class="mg-section-header__title">
						<?php echo esc_html( $mg_faq_sec['title'] ); ?>
					</h2>
					<p class="mg-section-header__desc">
						<?php echo esc_html( $mg_faq_sec['desc'] ); ?>
					</p>
				</div>
			</div><!-- /.mg-faq-header-sticky -->

			<div class="mg-accordion">
				<?php
				foreach ( $mg_faqs as $mg_idx => $mg_faq ) :
					$mg_is_first = ( 0 === $mg_idx );
					?>
					<div class="<?php echo esc_attr( $mg_is_first ? 'mg-accordion__item is-open' : 'mg-accordion__item' ); ?>">
						<button type="button" class="mg-accordion__trigger" aria-expanded="<?php echo esc_attr( $mg_is_first ? 'true' : 'false' ); ?>">
							<span><?php echo esc_html( $mg_faq['question'] ); ?></span>
							<span class="mg-accordion__icon" aria-hidden="true">
								<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
							</span>
						</button>
						<div class="mg-accordion__content">
							<div class="mg-accordion__body">
								<?php echo wp_kses( $mg_faq['answer'], $mg_allowed_answer ); ?>
							</div>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</div><!-- /.mg-faq-layout -->
	</div>
</section>
