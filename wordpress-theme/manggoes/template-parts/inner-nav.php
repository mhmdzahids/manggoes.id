<?php
/**
 * Top Navigation Bar for Inner WordPress Pages, Posts & 404
 *
 * @package Manggoes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="mg-container" style="padding-top: 16px;">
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

                <a href="<?php echo esc_url( manggoes_get_contact( 'whatsapp_url' ) ); ?>" target="_blank" rel="noopener noreferrer" class="mg-nav__icon-btn mg-nav__bag-btn" aria-label="Pesan via WhatsApp">
                  <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
                    <line x1="3" y1="6" x2="21" y2="6"></line>
                    <path d="M16 10a4 4 0 0 1-8 0"></path>
                  </svg>
                  <span class="mg-nav__bag-badge" data-show-badge="false">0</span>
                </a>

                <a href="<?php echo esc_url( manggoes_get_contact( 'whatsapp_url' ) ); ?>" target="_blank" rel="noopener noreferrer" class="mg-btn-pill mg-btn-pill--primary mg-nav__cta">
                  <span>Pesan Sekarang</span>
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
</div>
