<?php
/**
 * The header for the Manggoes theme
 *
 * @package Manggoes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$mg_header_settings = manggoes_get_settings();
$mg_header_cta      = isset( $mg_header_settings['hero']['cta_primary'] ) ? $mg_header_settings['hero']['cta_primary'] : 'Pesan Sekarang';
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div class="mg">

	<!-- Accessibility Skip Link -->
	<a href="<?php echo esc_url( manggoes_anchor_url( 'atas' ) ); ?>" class="mg-skip-link">Lewati ke konten utama</a>

	<!-- Sticky Compact Bar (Slides in when Hero Leaves Viewport) -->
	<div class="mg-sticky-bar" id="mg-sticky-bar" aria-hidden="true">
      <div class="mg-sticky-bar__inner">
        <a href="<?php echo esc_url( manggoes_anchor_url( 'atas' ) ); ?>" class="mg-sticky-bar__logo-link" aria-label="Manggoes Beranda">
          <img src="<?php echo esc_url( manggoes_get_logo_url( 'dark' ) ); ?>" alt="Manggoes" height="32" class="mg-sticky-bar__logo">
        </a>
        <nav class="mg-sticky-bar__nav" aria-label="Navigasi Melayang">
          <a href="<?php echo esc_url( manggoes_anchor_url( 'atas' ) ); ?>" class="mg-sticky-bar__link">Beranda</a>
          <a href="<?php echo esc_url( manggoes_anchor_url( 'harga' ) ); ?>" class="mg-sticky-bar__link">Varietas</a>
          <a href="<?php echo esc_url( manggoes_anchor_url( 'cerita' ) ); ?>" class="mg-sticky-bar__link">Cerita</a>
          <a href="<?php echo esc_url( manggoes_anchor_url( 'faq' ) ); ?>" class="mg-sticky-bar__link">FAQ</a>
        </nav>
        <div class="mg-sticky-bar__actions">
          <a href="<?php echo esc_url( manggoes_get_contact( 'whatsapp_url' ) ); ?>" target="_blank" rel="noopener noreferrer" class="mg-btn-pill mg-btn-pill--primary mg-sticky-bar__cta">
            <span><?php echo esc_html( $mg_header_cta ); ?></span>
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
          </a>
          <button type="button" class="mg-sticky-bar__hamburger" id="mg-sticky-drawer-open" aria-label="Buka menu navigasi">
            <span class="mg-nav__hamburger-line"></span>
            <span class="mg-nav__hamburger-line"></span>
            <span class="mg-nav__hamburger-line"></span>
          </button>
        </div>
      </div>
    </div>

	<!-- Mobile Navigation Drawer -->
	<div id="mg-mobile-nav" class="mg-drawer" aria-hidden="true" role="dialog" aria-modal="true" aria-label="Menu Navigasi Mobile">
      <div class="mg-drawer__panel">
        <div>
          <div style="display: flex; justify-content: space-between; align-items: center;">
            <img src="<?php echo esc_url( manggoes_get_logo_url( 'dark' ) ); ?>" alt="Manggoes" height="36">
            <button type="button" class="mg-modal-close mg-drawer-close" id="mg-drawer-close" aria-label="Tutup menu navigasi">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <line x1="18" y1="6" x2="6" y2="18"></line>
                <line x1="6" y1="6" x2="18" y2="18"></line>
              </svg>
            </button>
          </div>

          <nav class="mg-drawer__nav" aria-label="Menu Mobile">
            <a href="<?php echo esc_url( manggoes_anchor_url( 'atas' ) ); ?>" class="mg-drawer__link">Beranda</a>
            <a href="<?php echo esc_url( manggoes_anchor_url( 'kenapa' ) ); ?>" class="mg-drawer__link">Kenapa Kami</a>
            <a href="<?php echo esc_url( manggoes_anchor_url( 'harga' ) ); ?>" class="mg-drawer__link">Varietas &amp; Harga</a>
            <a href="<?php echo esc_url( manggoes_anchor_url( 'cerita' ) ); ?>" class="mg-drawer__link">Cerita Kami</a>
            <a href="<?php echo esc_url( manggoes_anchor_url( 'garansi' ) ); ?>" class="mg-drawer__link">Garansi 100%</a>
            <a href="<?php echo esc_url( manggoes_anchor_url( 'testimoni' ) ); ?>" class="mg-drawer__link">Testimoni</a>
            <a href="<?php echo esc_url( manggoes_anchor_url( 'cara-pesan' ) ); ?>" class="mg-drawer__link">Cara Pesan</a>
            <a href="<?php echo esc_url( manggoes_anchor_url( 'faq' ) ); ?>" class="mg-drawer__link">FAQ</a>
            <a href="<?php echo esc_url( manggoes_anchor_url( 'kontak' ) ); ?>" class="mg-drawer__link">Kontak &amp; Alamat</a>
          </nav>
        </div>

        <div>
          <a href="<?php echo esc_url( manggoes_get_contact( 'whatsapp_url' ) ); ?>" target="_blank" rel="noopener noreferrer" class="mg-btn-pill mg-btn-pill--primary" style="width: 100%; height: 48px;">
            <span>Pesan via WhatsApp</span>
          </a>
        </div>
      </div>
    </div>
