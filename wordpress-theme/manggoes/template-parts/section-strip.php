<?php
/**
 * Template Part: section-strip (Dynamic via WP Admin -> Manggoes)
 *
 * @package Manggoes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$mg_settings = manggoes_get_settings();
$mg_hero     = $mg_settings['hero'];
?>
<section class="mg-strip" aria-label="Kepercayaan Pelanggan">
	<div class="mg-container">
		<div class="mg-strip__inner">
			<div class="mg-strip__avatars" aria-hidden="true">
				<span class="mg-strip__avatar">BS</span>
				<span class="mg-strip__avatar">RM</span>
				<span class="mg-strip__avatar">DP</span>
				<span class="mg-strip__avatar">AN</span>
			</div>

			<p class="mg-strip__text">
				<span class="mg-strip__highlight"><?php echo esc_html( $mg_hero['strip_number'] ); ?></span> <?php echo esc_html( $mg_hero['strip_text'] ); ?>
			</p>
		</div>
	</div>
</section>
