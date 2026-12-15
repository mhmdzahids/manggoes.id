<?php
/**
 * Template Part: section-cerita (Orchard Photo & Story Copy editable via WP Admin -> Manggoes)
 *
 * @package Manggoes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$mg_settings       = manggoes_get_settings();
$mg_hero           = $mg_settings['hero'];
$mg_allowed_inline = array(
	'strong' => array(),
	'em'     => array(),
	'br'     => array(),
);
$mg_story_lines    = preg_split( '/\r\n|\r|\n/', (string) $mg_hero['story_body'] );
$mg_story_lines    = array_values(
	array_filter(
		array_map( 'trim', is_array( $mg_story_lines ) ? $mg_story_lines : array() )
	)
);
?>
<section id="cerita" class="mg-section mg-frame--section mg-frame--even mg-story-section" aria-labelledby="mg-story-heading">
	<div class="mg-container">
		<div class="mg-story-wrap">

			<div class="mg-story__visual">
				<img
					src="<?php echo esc_url( manggoes_resolve_image_url( $mg_hero['story_image'] ) ); ?>"
					alt="<?php echo esc_attr( $mg_hero['story_alt'] ); ?>"
					class="mg-story__image"
					loading="lazy"
					width="800"
					height="1000"
				>
			</div>

			<div class="mg-story__content">
				<span class="mg-eyebrow">Cerita Kami</span>
				<h2 id="mg-story-heading" class="mg-section-header__title" style="text-align: left; margin-bottom: 20px;">
					<?php echo esc_html( $mg_hero['story_title'] ); ?>
				</h2>

				<blockquote class="mg-story__quote">
					&ldquo;<?php echo esc_html( $mg_hero['story_quote'] ); ?>&rdquo;
				</blockquote>

				<div class="mg-story__body">
					<?php foreach ( $mg_story_lines as $mg_paragraph ) : ?>
						<p><?php echo wp_kses( $mg_paragraph, $mg_allowed_inline ); ?></p>
					<?php endforeach; ?>
					<?php if ( ! empty( $mg_hero['story_closing'] ) ) : ?>
						<p style="font-weight: 600; color: var(--mg-green-700);">
							<?php echo esc_html( $mg_hero['story_closing'] ); ?>
						</p>
					<?php endif; ?>
				</div>
			</div>

		</div>
	</div>
</section>
