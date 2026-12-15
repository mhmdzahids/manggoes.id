<?php
/**
 * Template Part: section-kontak (Dynamic Closing Banner & Footer via WP Admin -> Manggoes)
 *
 * @package Manggoes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$mg_settings = manggoes_get_settings();
$mg_closing  = $mg_settings['closing'];
$mg_contact  = $mg_settings['contact'];
?>
<section id="kontak" class="mg-section mg-frame--section mg-frame--dark" style="padding-bottom: 0;" aria-labelledby="mg-closing-heading">
	<div class="mg-container">

		<!-- Ajakan Penutup Sesuai Brief -->
		<div class="mg-closing-banner">
			<h2 id="mg-closing-heading" class="mg-closing-banner__title">
				<?php echo esc_html( $mg_closing['title'] ); ?>
			</h2>
			<p class="mg-closing-banner__desc">
				<?php echo esc_html( $mg_closing['desc'] ); ?>
			</p>
			<a href="<?php echo esc_url( $mg_contact['whatsapp_url'] ); ?>" target="_blank" rel="noopener noreferrer" class="mg-btn mg-btn--cream" style="font-size: 1.05rem; padding: 14px 36px;">
				<span><?php echo esc_html( $mg_closing['cta_text'] ); ?></span>
				<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
					<line x1="5" y1="12" x2="19" y2="12"></line>
					<polyline points="12 5 19 12 12 19"></polyline>
				</svg>
			</a>
		</div>

	</div>

	<div class="mg-footer-divider" aria-hidden="true"></div>

	<!-- Main Footer Directory -->
	<footer id="mg-footer" class="mg-footer" role="contentinfo">
		<div class="mg-container">
			<div class="mg-footer-grid">

				<!-- Brand Identity Column -->
				<div>
					<a href="<?php echo esc_url( manggoes_anchor_url( 'atas' ) ); ?>" class="mg-footer__brand-logo" aria-label="Manggoes Beranda">
						<img src="<?php echo esc_url( manggoes_get_logo_url( 'light' ) ); ?>" alt="Logo Manggoes" width="240" height="70">
					</a>
					<p class="mg-footer__tagline">
						<?php echo esc_html( $mg_closing['footer_tagline'] ); ?>
					</p>
					<div class="mg-footer__social-row">
						<!-- Instagram -->
						<a href="<?php echo esc_url( $mg_contact['instagram_url'] ); ?>" target="_blank" rel="noopener noreferrer" class="mg-footer__social-btn" aria-label="Instagram Manggoes">
							<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg>
						</a>
						<!-- TikTok -->
						<a href="<?php echo esc_url( $mg_contact['tiktok_url'] ); ?>" target="_blank" rel="noopener noreferrer" class="mg-footer__social-btn" aria-label="TikTok Manggoes">
							<svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64 2.93 2.93 0 0 1 .88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 3 15.67 6.34 6.34 0 0 0 9.37 22a6.33 6.33 0 0 0 6.33-6.33V9.17a8.28 8.28 0 0 0 5-1.74v-3.4a4.86 4.86 0 0 1-1.11.66z"/></svg>
						</a>
						<!-- WhatsApp Direct -->
						<a href="<?php echo esc_url( $mg_contact['whatsapp_url'] ); ?>" target="_blank" rel="noopener noreferrer" class="mg-footer__social-btn" aria-label="WhatsApp Manggoes">
							<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path></svg>
						</a>
					</div>
				</div>

				<!-- Quick Navigation Directory -->
				<div>
					<div class="mg-footer__col-title">Navigasi Halaman</div>
					<div class="mg-footer__links">
						<a href="<?php echo esc_url( manggoes_anchor_url( 'atas' ) ); ?>" class="mg-footer__link">Beranda</a>
						<a href="<?php echo esc_url( manggoes_anchor_url( 'kenapa' ) ); ?>" class="mg-footer__link">Kenapa Manggoes</a>
						<a href="<?php echo esc_url( manggoes_anchor_url( 'harga' ) ); ?>" class="mg-footer__link">Varietas &amp; Harga</a>
						<a href="<?php echo esc_url( manggoes_anchor_url( 'cerita' ) ); ?>" class="mg-footer__link">Cerita Kami</a>
						<a href="<?php echo esc_url( manggoes_anchor_url( 'garansi' ) ); ?>" class="mg-footer__link">Garansi Kualitas 100%</a>
						<a href="<?php echo esc_url( manggoes_anchor_url( 'testimoni' ) ); ?>" class="mg-footer__link">Testimoni Pelanggan</a>
						<a href="<?php echo esc_url( manggoes_anchor_url( 'cara-pesan' ) ); ?>" class="mg-footer__link">Cara Pesan</a>
						<a href="<?php echo esc_url( manggoes_anchor_url( 'faq' ) ); ?>" class="mg-footer__link">Pertanyaan (FAQ)</a>
					</div>
				</div>

				<!-- Official Client Contact Directory -->
				<div>
					<div class="mg-footer__col-title">Kontak &amp; Alamat Kebun</div>
					<div class="mg-footer__contacts">
						<div class="mg-footer__contact-item">
							<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
							<span><?php echo esc_html( $mg_contact['address'] ); ?></span>
						</div>
						<div class="mg-footer__contact-item">
							<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
							<a href="<?php echo esc_url( $mg_contact['whatsapp_url'] ); ?>" target="_blank" rel="noopener noreferrer" style="color: inherit;"><?php echo esc_html( $mg_contact['whatsapp_display'] ); ?></a>
						</div>
						<div class="mg-footer__contact-item">
							<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
							<a href="<?php echo esc_url( 'mailto:' . sanitize_email( $mg_contact['email'] ) ); ?>" style="color: inherit;"><?php echo esc_html( $mg_contact['email'] ); ?></a>
						</div>
						<div class="mg-footer__contact-item">
							<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path></svg>
							<a href="<?php echo esc_url( $mg_contact['instagram_url'] ); ?>" target="_blank" rel="noopener noreferrer" style="color: inherit;"><?php echo esc_html( $mg_contact['instagram_handle'] ); ?></a>
						</div>
					</div>
				</div>

			</div>

			<!-- Bottom Copyright & Back to Top -->
			<div class="mg-footer__bottom">
				<div>
					&copy; <?php echo esc_html( $mg_closing['copyright'] ); ?>
				</div>
				<div>
					<a href="<?php echo esc_url( manggoes_anchor_url( 'atas' ) ); ?>" style="color: var(--mg-mango-500); font-weight: 600;">Kembali ke Atas &uarr;</a>
				</div>
			</div>
		</div>
	</footer>

</section>
