<?php
/**
 * Template Part: section-hero (Dynamic via WP Admin -> Manggoes)
 *
 * @package Manggoes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$mg_settings = manggoes_get_settings();
$mg_hero     = $mg_settings['hero'];
$mg_slides   = isset( $mg_hero['slides'] ) && is_array( $mg_hero['slides'] ) ? $mg_hero['slides'] : array();
$mg_wa_url   = manggoes_get_contact( 'whatsapp_url' );
?>
<section class="mg-hero-wrap" id="atas">
	<div class="mg-frame">

		<!-- Navbar Inside Frame -->
		<header class="mg-nav">
			<div class="mg-nav__inner">
				<a href="<?php echo esc_url( manggoes_anchor_url( 'atas' ) ); ?>" class="mg-nav__logo-link" aria-label="Manggoes Beranda">
					<img src="<?php echo esc_url( manggoes_get_logo_url( 'dark' ) ); ?>" alt="Manggoes" class="mg-nav__logo" width="140" height="40">
				</a>

				<nav class="mg-nav__menu" aria-label="Navigasi Utama">
					<a href="<?php echo esc_url( manggoes_anchor_url( 'atas' ) ); ?>" class="mg-nav__link is-active">Beranda</a>
					<a href="<?php echo esc_url( manggoes_anchor_url( 'harga' ) ); ?>" class="mg-nav__link">Varietas</a>
					<a href="<?php echo esc_url( manggoes_anchor_url( 'cerita' ) ); ?>" class="mg-nav__link">Cerita</a>
					<a href="<?php echo esc_url( manggoes_anchor_url( 'faq' ) ); ?>" class="mg-nav__link">FAQ</a>
				</nav>

				<div class="mg-nav__actions">
					<a href="<?php echo esc_url( manggoes_anchor_url( 'harga' ) ); ?>" class="mg-nav__icon-btn" aria-label="Cari varietas mangga">
						<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
							<circle cx="11" cy="11" r="8"></circle>
							<line x1="21" y1="21" x2="16.65" y2="16.65"></line>
						</svg>
					</a>

					<a href="<?php echo esc_url( $mg_wa_url ); ?>" target="_blank" rel="noopener noreferrer" class="mg-nav__icon-btn mg-nav__bag-btn" aria-label="Pesan via WhatsApp">
						<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
							<path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
							<line x1="3" y1="6" x2="21" y2="6"></line>
							<path d="M16 10a4 4 0 0 1-8 0"></path>
						</svg>
						<span class="mg-nav__bag-badge" data-show-badge="false">0</span>
					</a>

					<a href="<?php echo esc_url( $mg_wa_url ); ?>" target="_blank" rel="noopener noreferrer" class="mg-btn-pill mg-btn-pill--primary mg-nav__cta">
						<span><?php echo esc_html( $mg_hero['cta_primary'] ); ?></span>
						<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
							<line x1="5" y1="12" x2="19" y2="12"></line>
							<polyline points="12 5 19 12 12 19"></polyline>
						</svg>
					</a>

					<!-- Mobile Hamburger Button -->
					<button type="button" class="mg-nav__hamburger" id="mg-drawer-open" aria-label="Buka menu navigasi" aria-expanded="false" aria-controls="mg-mobile-nav">
						<span class="mg-nav__hamburger-line"></span>
						<span class="mg-nav__hamburger-line"></span>
						<span class="mg-nav__hamburger-line"></span>
					</button>
				</div>
			</div>
		</header>

		<!-- Hero Content Inside Frame -->
		<div class="mg-hero">

			<!-- Left Editorial Copy Column -->
			<div class="mg-hero__copy">
				<h1 class="mg-hero__title">
					<span><?php echo esc_html( $mg_hero['title_line_1'] ); ?></span>
					<span><?php echo esc_html( $mg_hero['title_line_2'] ); ?></span>
				</h1>
				<p class="mg-hero__lead">
					<?php echo esc_html( $mg_hero['lead'] ); ?>
				</p>
				<div class="mg-hero__cta-row">
					<a href="<?php echo esc_url( $mg_wa_url ); ?>" target="_blank" rel="noopener noreferrer" class="mg-btn-pill mg-btn-pill--primary mg-hero__cta">
						<span><?php echo esc_html( $mg_hero['cta_primary'] ); ?></span>
						<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
							<line x1="5" y1="12" x2="19" y2="12"></line>
							<polyline points="12 5 19 12 12 19"></polyline>
						</svg>
					</a>
					<a href="<?php echo esc_url( manggoes_anchor_url( 'harga' ) ); ?>" class="mg-btn-pill mg-btn-pill--secondary mg-hero__cta-secondary">
						<span><?php echo esc_html( $mg_hero['cta_secondary'] ); ?></span>
					</a>
				</div>

				<div class="mg-hero-features">
					<div class="mg-hero-feature-row">
						<div class="mg-icon-chip" aria-hidden="true">
							<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
								<path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"></path>
								<path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"></path>
							</svg>
						</div>
						<span class="mg-hero-feature-label"><?php echo esc_html( $mg_hero['feature_1'] ); ?></span>
					</div>

					<div class="mg-hero-feature-row">
						<div class="mg-icon-chip" aria-hidden="true">
							<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
								<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
								<path d="m9 12 2 2 4-4"></path>
							</svg>
						</div>
						<span class="mg-hero-feature-label"><?php echo esc_html( $mg_hero['feature_2'] ); ?></span>
					</div>
				</div>
			</div>

			<!-- Right Visual Column: 4-Photo Swipeable Editorial Slider -->
			<div class="mg-hero__visual">
				<div class="mg-hero-carousel" id="mg-hero-carousel" aria-roledescription="carousel" aria-label="Galeri Foto Mangga Manggoes">
					<div class="mg-hero-carousel__viewport" id="mg-hero-carousel-viewport">
						<div class="mg-hero-carousel__track" id="mg-hero-carousel-track">
							<?php foreach ( $mg_slides as $s_idx => $mg_slide ) : ?>
								<div class="mg-hero-carousel__slide">
									<img
										src="<?php echo esc_url( manggoes_resolve_image_url( $mg_slide['image'] ) ); ?>"
										alt="<?php echo esc_attr( $mg_slide['alt'] ); ?>"
										class="mg-hero-carousel__img"
										width="1000"
										height="1000"
										<?php if ( 0 === $s_idx ) : ?>fetchpriority="high"<?php else : ?>loading="eager"<?php endif; ?>
										draggable="false"
									>
								</div>
							<?php endforeach; ?>
						</div>

						<!-- Prev / Next Controls -->
						<button type="button" class="mg-hero-carousel__arrow mg-hero-carousel__arrow--prev" id="mg-hero-slide-prev" aria-label="Foto sebelumnya">
							<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
								<polyline points="15 18 9 12 15 6"></polyline>
							</svg>
						</button>
						<button type="button" class="mg-hero-carousel__arrow mg-hero-carousel__arrow--next" id="mg-hero-slide-next" aria-label="Foto selanjutnya">
							<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
								<polyline points="9 18 15 12 9 6"></polyline>
							</svg>
						</button>

						<!-- Floating 4-Dash Pager -->
						<div class="mg-hero-carousel__pager">
							<div class="mg-pager" role="tablist" aria-label="Navigasi Foto Hero">
								<?php foreach ( $mg_slides as $s_idx => $mg_slide ) : ?>
									<button
										type="button"
										class="<?php echo esc_attr( 0 === $s_idx ? 'mg-pager__dash is-active' : 'mg-pager__dash' ); ?>"
										data-slide="<?php echo esc_attr( (string) $s_idx ); ?>"
										aria-label="<?php echo esc_attr( sprintf( __( 'Foto %d', 'manggoes' ), $s_idx + 1 ) ); ?>"
									></button>
								<?php endforeach; ?>
							</div>
						</div>
					</div>
				</div>
			</div>

		</div>
	</div>
</section>
