<?php
/**
 * Dedicated WP Admin Panel: Manggoes Control Center
 *
 * Gives non-technical store owners a safe, visual dashboard at WP Admin -> Manggoes
 * to update prices, stock visibility, variety photos, Hero slider & Story content,
 * testimonials, FAQs, WhatsApp/social links, footer copy, and GA4/Meta Pixel IDs
 * without touching code or breaking the layout.
 *
 * @package Manggoes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the top-level "Manggoes" menu in the WordPress Admin sidebar.
 */
function manggoes_register_admin_menu() {
	add_menu_page(
		__( 'Pengaturan Website Manggoes', 'manggoes' ),
		__( 'Manggoes', 'manggoes' ),
		'manage_options',
		'manggoes-settings',
		'manggoes_render_admin_page',
		'dashicons-store',
		3
	);
}
add_action( 'admin_menu', 'manggoes_register_admin_menu' );

/**
 * Enqueue Admin Panel CSS, JS, and WordPress Media Library ONLY on our screen.
 *
 * @param string $hook_suffix Current admin screen hook.
 */
function manggoes_enqueue_admin_assets( $hook_suffix ) {
	if ( 'toplevel_page_manggoes-settings' !== $hook_suffix ) {
		return;
	}

	wp_enqueue_media();

	$css_path = get_template_directory() . '/assets/css/admin-panel.css';
	$css_ver  = file_exists( $css_path ) ? (string) filemtime( $css_path ) : MANGGOES_THEME_VERSION;
	wp_enqueue_style(
		'manggoes-admin-panel',
		get_template_directory_uri() . '/assets/css/admin-panel.css',
		array(),
		$css_ver
	);

	$js_path = get_template_directory() . '/assets/js/admin-panel.js';
	$js_ver  = file_exists( $js_path ) ? (string) filemtime( $js_path ) : MANGGOES_THEME_VERSION;
	wp_enqueue_script(
		'manggoes-admin-panel',
		get_template_directory_uri() . '/assets/js/admin-panel.js',
		array( 'jquery', 'media-editor' ),
		$js_ver,
		true
	);

	wp_localize_script(
		'manggoes-admin-panel',
		'manggoesAdminConfig',
		array(
			'mediaTitle'  => __( 'Pilih Foto dari Media Library', 'manggoes' ),
			'mediaButton' => __( 'Gunakan Foto Ini', 'manggoes' ),
		)
	);
}
add_action( 'admin_enqueue_scripts', 'manggoes_enqueue_admin_assets' );

/**
 * Sanitize an image field (accepts safe relative theme path or full http/https URL).
 *
 * @param string $raw     Raw submitted image path or URL.
 * @param string $default Fallback asset path.
 * @return string
 */
function manggoes_sanitize_image_field( $raw, $default ) {
	$value = trim( sanitize_text_field( (string) $raw ) );
	if ( '' === $value ) {
		return $default;
	}
	if ( preg_match( '#^https?://#i', $value ) ) {
		$clean_url = esc_url_raw( $value, array( 'http', 'https' ) );
		return '' !== $clean_url ? $clean_url : $default;
	}
	// Allow only safe relative paths inside theme assets/ (no path traversal).
	if ( preg_match( '#^(images|hero|logo)/[a-zA-Z0-9._-]+$#', $value ) ) {
		return $value;
	}
	return $default;
}

/**
 * Strictly validate GA4 Measurement ID (e.g. G-XXXXXXXXXX) or return empty string.
 *
 * @param string $raw Submitted GA4 ID.
 * @return string
 */
function manggoes_sanitize_ga4_id( $raw ) {
	$val = strtoupper( trim( sanitize_text_field( (string) $raw ) ) );
	return preg_match( '/^G-[A-Z0-9]{4,20}$/', $val ) ? $val : '';
}

/**
 * Strictly validate Meta Pixel ID (10-20 digits only) or return empty string.
 *
 * @param string $raw Submitted Meta Pixel ID.
 * @return string
 */
function manggoes_sanitize_meta_pixel_id( $raw ) {
	$val = preg_replace( '/[^0-9]/', '', (string) $raw );
	return preg_match( '/^[0-9]{10,20}$/', $val ) ? $val : '';
}

/**
 * Handle saving Manggoes settings via admin-post.php (CSRF + capability protected).
 */
function manggoes_handle_save_settings() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Anda tidak memiliki izin untuk mengubah pengaturan ini.', 'manggoes' ), 403 );
	}

	check_admin_referer( 'manggoes_save_settings_action', 'manggoes_nonce' );

	$defaults = manggoes_get_default_settings();
	$posted   = wp_unslash( $_POST ); // phpcs:ignore WordPress.Security.NonceVerification.Missing -- verified above.

	$allowed_inline_html = array(
		'strong' => array(),
		'em'     => array(),
		'br'     => array(),
	);

	$clean = array();

	// 1. Contact & Socials
	$raw_contact      = isset( $posted['contact'] ) && is_array( $posted['contact'] ) ? $posted['contact'] : array();
	$clean['contact'] = array(
		'whatsapp_url'     => esc_url_raw( isset( $raw_contact['whatsapp_url'] ) ? $raw_contact['whatsapp_url'] : $defaults['contact']['whatsapp_url'] ),
		'whatsapp_display' => sanitize_text_field( isset( $raw_contact['whatsapp_display'] ) ? $raw_contact['whatsapp_display'] : $defaults['contact']['whatsapp_display'] ),
		'instagram_url'    => esc_url_raw( isset( $raw_contact['instagram_url'] ) ? $raw_contact['instagram_url'] : $defaults['contact']['instagram_url'] ),
		'instagram_handle' => sanitize_text_field( isset( $raw_contact['instagram_handle'] ) ? $raw_contact['instagram_handle'] : $defaults['contact']['instagram_handle'] ),
		'tiktok_url'       => esc_url_raw( isset( $raw_contact['tiktok_url'] ) ? $raw_contact['tiktok_url'] : $defaults['contact']['tiktok_url'] ),
		'email'            => sanitize_email( isset( $raw_contact['email'] ) ? $raw_contact['email'] : $defaults['contact']['email'] ),
		'address'          => sanitize_textarea_field( isset( $raw_contact['address'] ) ? $raw_contact['address'] : $defaults['contact']['address'] ),
	);

	// 1b. Closing Banner & Footer
	$raw_closing      = isset( $posted['closing'] ) && is_array( $posted['closing'] ) ? $posted['closing'] : array();
	$clean['closing'] = array(
		'title'          => sanitize_text_field( isset( $raw_closing['title'] ) ? $raw_closing['title'] : $defaults['closing']['title'] ),
		'desc'           => sanitize_textarea_field( isset( $raw_closing['desc'] ) ? $raw_closing['desc'] : $defaults['closing']['desc'] ),
		'cta_text'       => sanitize_text_field( isset( $raw_closing['cta_text'] ) ? $raw_closing['cta_text'] : $defaults['closing']['cta_text'] ),
		'footer_tagline' => sanitize_textarea_field( isset( $raw_closing['footer_tagline'] ) ? $raw_closing['footer_tagline'] : $defaults['closing']['footer_tagline'] ),
		'copyright'      => sanitize_text_field( isset( $raw_closing['copyright'] ) ? $raw_closing['copyright'] : $defaults['closing']['copyright'] ),
	);

	// 1c. Tracking IDs (strict regex-only IDs — zero raw script injection)
	$raw_tracking      = isset( $posted['tracking'] ) && is_array( $posted['tracking'] ) ? $posted['tracking'] : array();
	$clean['tracking'] = array(
		'ga4_id'        => manggoes_sanitize_ga4_id( isset( $raw_tracking['ga4_id'] ) ? $raw_tracking['ga4_id'] : '' ),
		'meta_pixel_id' => manggoes_sanitize_meta_pixel_id( isset( $raw_tracking['meta_pixel_id'] ) ? $raw_tracking['meta_pixel_id'] : '' ),
	);

	// 2. Hero, Strip & Cerita Kami
	$raw_hero      = isset( $posted['hero'] ) && is_array( $posted['hero'] ) ? $posted['hero'] : array();
	$clean['hero'] = array(
		'title_line_1'  => sanitize_text_field( isset( $raw_hero['title_line_1'] ) ? $raw_hero['title_line_1'] : $defaults['hero']['title_line_1'] ),
		'title_line_2'  => sanitize_text_field( isset( $raw_hero['title_line_2'] ) ? $raw_hero['title_line_2'] : $defaults['hero']['title_line_2'] ),
		'lead'          => sanitize_textarea_field( isset( $raw_hero['lead'] ) ? $raw_hero['lead'] : $defaults['hero']['lead'] ),
		'cta_primary'   => sanitize_text_field( isset( $raw_hero['cta_primary'] ) ? $raw_hero['cta_primary'] : $defaults['hero']['cta_primary'] ),
		'cta_secondary' => sanitize_text_field( isset( $raw_hero['cta_secondary'] ) ? $raw_hero['cta_secondary'] : $defaults['hero']['cta_secondary'] ),
		'feature_1'     => sanitize_text_field( isset( $raw_hero['feature_1'] ) ? $raw_hero['feature_1'] : $defaults['hero']['feature_1'] ),
		'feature_2'     => sanitize_text_field( isset( $raw_hero['feature_2'] ) ? $raw_hero['feature_2'] : $defaults['hero']['feature_2'] ),
		'strip_number'  => sanitize_text_field( isset( $raw_hero['strip_number'] ) ? $raw_hero['strip_number'] : $defaults['hero']['strip_number'] ),
		'strip_text'    => sanitize_text_field( isset( $raw_hero['strip_text'] ) ? $raw_hero['strip_text'] : $defaults['hero']['strip_text'] ),
		'story_image'   => manggoes_sanitize_image_field( isset( $raw_hero['story_image'] ) ? $raw_hero['story_image'] : '', $defaults['hero']['story_image'] ),
		'story_alt'     => sanitize_text_field( isset( $raw_hero['story_alt'] ) ? $raw_hero['story_alt'] : $defaults['hero']['story_alt'] ),
		'story_title'   => sanitize_text_field( isset( $raw_hero['story_title'] ) ? $raw_hero['story_title'] : $defaults['hero']['story_title'] ),
		'story_quote'   => sanitize_textarea_field( isset( $raw_hero['story_quote'] ) ? $raw_hero['story_quote'] : $defaults['hero']['story_quote'] ),
		'story_body'    => wp_kses( isset( $raw_hero['story_body'] ) ? (string) $raw_hero['story_body'] : $defaults['hero']['story_body'], $allowed_inline_html ),
		'story_closing' => sanitize_text_field( isset( $raw_hero['story_closing'] ) ? $raw_hero['story_closing'] : $defaults['hero']['story_closing'] ),
		'slides'        => array(),
	);

	$raw_slides = isset( $raw_hero['slides'] ) && is_array( $raw_hero['slides'] ) ? $raw_hero['slides'] : array();
	foreach ( $defaults['hero']['slides'] as $idx => $def_slide ) {
		$slide_item                = isset( $raw_slides[ $idx ] ) && is_array( $raw_slides[ $idx ] ) ? $raw_slides[ $idx ] : array();
		$clean['hero']['slides'][] = array(
			'image' => manggoes_sanitize_image_field( isset( $slide_item['image'] ) ? $slide_item['image'] : '', $def_slide['image'] ),
			'alt'   => sanitize_text_field( isset( $slide_item['alt'] ) ? $slide_item['alt'] : $def_slide['alt'] ),
		);
	}

	// 3. Pricing Section Header & Restock Banner
	$raw_pricing              = isset( $posted['pricing_section'] ) && is_array( $posted['pricing_section'] ) ? $posted['pricing_section'] : array();
	$clean['pricing_section'] = array(
		'title'        => sanitize_text_field( isset( $raw_pricing['title'] ) ? $raw_pricing['title'] : $defaults['pricing_section']['title'] ),
		'desc'         => sanitize_textarea_field( isset( $raw_pricing['desc'] ) ? $raw_pricing['desc'] : $defaults['pricing_section']['desc'] ),
		'restock_text' => sanitize_text_field( isset( $raw_pricing['restock_text'] ) ? $raw_pricing['restock_text'] : $defaults['pricing_section']['restock_text'] ),
		'restock_cta'  => sanitize_text_field( isset( $raw_pricing['restock_cta'] ) ? $raw_pricing['restock_cta'] : $defaults['pricing_section']['restock_cta'] ),
	);

	// 4. Varieties & Prices (Repeatable)
	$clean['varieties'] = array();
	$raw_varieties      = isset( $posted['varieties'] ) && is_array( $posted['varieties'] ) ? $posted['varieties'] : array();
	foreach ( $raw_varieties as $item ) {
		if ( ! is_array( $item ) ) {
			continue;
		}
		$name = sanitize_text_field( isset( $item['name'] ) ? $item['name'] : '' );
		if ( '' === $name ) {
			continue;
		}
		$cta_style            = ( isset( $item['cta_style'] ) && 'outlined-cream' === $item['cta_style'] ) ? 'outlined-cream' : 'primary';
		$cta_url_raw          = isset( $item['cta_url'] ) ? trim( (string) $item['cta_url'] ) : '';
		$clean['varieties'][] = array(
			'visible'     => ! empty( $item['visible'] ) ? 1 : 0,
			'name'        => $name,
			'flavor'      => sanitize_textarea_field( isset( $item['flavor'] ) ? $item['flavor'] : '' ),
			'image'       => manggoes_sanitize_image_field( isset( $item['image'] ) ? $item['image'] : '', 'images/packaging-mockup.webp' ),
			'image_alt'   => sanitize_text_field( isset( $item['image_alt'] ) && '' !== trim( (string) $item['image_alt'] ) ? $item['image_alt'] : 'Mangga ' . $name . ' Indramayu' ),
			'tier1_label' => sanitize_text_field( isset( $item['tier1_label'] ) ? $item['tier1_label'] : '1-5 kg' ),
			'tier1_price' => sanitize_text_field( isset( $item['tier1_price'] ) ? $item['tier1_price'] : '' ),
			'tier1_unit'  => sanitize_text_field( isset( $item['tier1_unit'] ) ? $item['tier1_unit'] : '' ),
			'tier2_label' => sanitize_text_field( isset( $item['tier2_label'] ) ? $item['tier2_label'] : '6-10 kg (Hemat)' ),
			'tier2_price' => sanitize_text_field( isset( $item['tier2_price'] ) ? $item['tier2_price'] : '' ),
			'tier2_unit'  => sanitize_text_field( isset( $item['tier2_unit'] ) ? $item['tier2_unit'] : '' ),
			'cta_text'    => sanitize_text_field( isset( $item['cta_text'] ) && '' !== trim( (string) $item['cta_text'] ) ? $item['cta_text'] : 'Pesan ' . $name ),
			'cta_url'     => '' !== $cta_url_raw ? esc_url_raw( $cta_url_raw ) : '',
			'cta_style'   => $cta_style,
		);
	}
	if ( empty( $clean['varieties'] ) ) {
		$clean['varieties'] = $defaults['varieties'];
	}

	// 5. Testimonials Section Header & Items (Repeatable)
	$raw_testi_sec                 = isset( $posted['testimonials_section'] ) && is_array( $posted['testimonials_section'] ) ? $posted['testimonials_section'] : array();
	$clean['testimonials_section'] = array(
		'title' => sanitize_text_field( isset( $raw_testi_sec['title'] ) ? $raw_testi_sec['title'] : $defaults['testimonials_section']['title'] ),
		'desc'  => sanitize_textarea_field( isset( $raw_testi_sec['desc'] ) ? $raw_testi_sec['desc'] : $defaults['testimonials_section']['desc'] ),
	);

	$clean['testimonials'] = array();
	$raw_testimonials      = isset( $posted['testimonials'] ) && is_array( $posted['testimonials'] ) ? $posted['testimonials'] : array();
	foreach ( $raw_testimonials as $rev ) {
		if ( ! is_array( $rev ) ) {
			continue;
		}
		$quote = sanitize_textarea_field( isset( $rev['quote'] ) ? $rev['quote'] : '' );
		$name  = sanitize_text_field( isset( $rev['name'] ) ? $rev['name'] : '' );
		if ( '' === $quote && '' === $name ) {
			continue;
		}
		$initials = sanitize_text_field( isset( $rev['initials'] ) ? $rev['initials'] : '' );
		if ( '' === $initials && '' !== $name ) {
			$parts    = preg_split( '/\s+/', $name );
			$initials = strtoupper( substr( $parts[0], 0, 1 ) . ( isset( $parts[1] ) ? substr( $parts[1], 0, 1 ) : '' ) );
		}
		$stars                   = isset( $rev['stars'] ) ? absint( $rev['stars'] ) : 5;
		$clean['testimonials'][] = array(
			'quote'     => $quote,
			'name'      => $name,
			'city'      => sanitize_text_field( isset( $rev['city'] ) ? $rev['city'] : '' ),
			'initials'  => substr( $initials, 0, 3 ),
			'stars'     => min( 5, max( 1, $stars ) ),
			'highlight' => ! empty( $rev['highlight'] ) ? 1 : 0,
		);
	}
	if ( empty( $clean['testimonials'] ) ) {
		$clean['testimonials'] = $defaults['testimonials'];
	}

	// 6. FAQ Section Header & Items (Repeatable)
	$raw_faq_sec          = isset( $posted['faq_section'] ) && is_array( $posted['faq_section'] ) ? $posted['faq_section'] : array();
	$clean['faq_section'] = array(
		'title' => sanitize_text_field( isset( $raw_faq_sec['title'] ) ? $raw_faq_sec['title'] : $defaults['faq_section']['title'] ),
		'desc'  => sanitize_textarea_field( isset( $raw_faq_sec['desc'] ) ? $raw_faq_sec['desc'] : $defaults['faq_section']['desc'] ),
	);

	$clean['faqs'] = array();
	$raw_faqs      = isset( $posted['faqs'] ) && is_array( $posted['faqs'] ) ? $posted['faqs'] : array();
	foreach ( $raw_faqs as $faq ) {
		if ( ! is_array( $faq ) ) {
			continue;
		}
		$q = sanitize_text_field( isset( $faq['question'] ) ? $faq['question'] : '' );
		$a = wp_kses( isset( $faq['answer'] ) ? (string) $faq['answer'] : '', $allowed_inline_html );
		if ( '' === $q && '' === $a ) {
			continue;
		}
		$clean['faqs'][] = array(
			'question' => $q,
			'answer'   => $a,
		);
	}
	if ( empty( $clean['faqs'] ) ) {
		$clean['faqs'] = $defaults['faqs'];
	}

	update_option( MANGGOES_OPTION_KEY, $clean );

	// Keep Customizer contact theme_mods synced too.
	foreach ( $clean['contact'] as $key => $val ) {
		set_theme_mod( 'manggoes_' . $key, $val );
	}
	set_theme_mod( 'manggoes_hero_lead', $clean['hero']['lead'] );

	$active_tab   = isset( $posted['active_tab'] ) ? sanitize_key( $posted['active_tab'] ) : 'harga';
	$redirect_url = add_query_arg(
		array(
			'page'      => 'manggoes-settings',
			'tab'       => $active_tab,
			'mg_status' => 'saved',
		),
		admin_url( 'admin.php' )
	);

	wp_safe_redirect( $redirect_url );
	exit;
}
add_action( 'admin_post_manggoes_save_settings', 'manggoes_handle_save_settings' );

/**
 * Handle resetting all Manggoes settings back to production defaults.
 */
function manggoes_handle_reset_settings() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Anda tidak memiliki izin untuk mereset pengaturan ini.', 'manggoes' ), 403 );
	}

	check_admin_referer( 'manggoes_reset_settings_action', 'manggoes_reset_nonce' );

	delete_option( MANGGOES_OPTION_KEY );
	$defaults = manggoes_get_default_settings();
	foreach ( $defaults['contact'] as $key => $val ) {
		remove_theme_mod( 'manggoes_' . $key );
	}
	remove_theme_mod( 'manggoes_hero_lead' );

	$redirect_url = add_query_arg(
		array(
			'page'      => 'manggoes-settings',
			'tab'       => 'kontak',
			'mg_status' => 'reset',
		),
		admin_url( 'admin.php' )
	);

	wp_safe_redirect( $redirect_url );
	exit;
}
add_action( 'admin_post_manggoes_reset_settings', 'manggoes_handle_reset_settings' );

/**
 * Render one Variety / Price card inside the admin repeater (used for real items & <template>).
 *
 * @param int|string $index   Index or '__INDEX__' placeholder.
 * @param array      $variety Variety data.
 */
function manggoes_render_variety_admin_card( $index, $variety ) {
	$is_visible   = ! isset( $variety['visible'] ) || ! empty( $variety['visible'] );
	$card_class   = $is_visible ? 'mg-item-card' : 'mg-item-card is-hidden-variety';
	$status_label = $is_visible ? __( 'Tampil di Web', 'manggoes' ) : __( 'Disembunyikan (Stok Kosong)', 'manggoes' );
	$img_value    = isset( $variety['image'] ) ? $variety['image'] : 'images/packaging-mockup.webp';
	$img_preview  = manggoes_resolve_image_url( $img_value );
	$cta_style    = isset( $variety['cta_style'] ) ? $variety['cta_style'] : 'primary';
	$name         = isset( $variety['name'] ) ? $variety['name'] : '';
	?>
	<div class="<?php echo esc_attr( $card_class ); ?>">
		<div class="mg-item-card__bar">
			<div class="mg-item-card__heading">
				<span class="mg-item-index">#<?php echo esc_html( is_numeric( $index ) ? (string) ( (int) $index + 1 ) : 'Baru' ); ?></span>
				<span class="mg-item-title-preview"><?php echo esc_html( '' !== $name ? $name : __( 'Varietas Baru', 'manggoes' ) ); ?></span>
				<span class="mg-badge-status"><?php echo esc_html( $status_label ); ?></span>
			</div>
			<div class="mg-item-card__controls">
				<label class="mg-toggle-label">
					<input type="checkbox" class="mg-variety-visible-toggle" name="varieties[<?php echo esc_attr( (string) $index ); ?>][visible]" value="1" <?php checked( $is_visible ); ?>>
					<span><?php esc_html_e( 'Tampilkan', 'manggoes' ); ?></span>
				</label>
				<button type="button" class="button button-small mg-move-up" title="<?php esc_attr_e( 'Geser ke atas', 'manggoes' ); ?>">&uarr;</button>
				<button type="button" class="button button-small mg-move-down" title="<?php esc_attr_e( 'Geser ke bawah', 'manggoes' ); ?>">&darr;</button>
				<button type="button" class="button button-small mg-btn-danger mg-remove-item"><?php esc_html_e( 'Hapus', 'manggoes' ); ?></button>
			</div>
		</div>

		<div class="mg-item-card__layout">
			<div class="mg-media-box">
				<img src="<?php echo esc_url( $img_preview ); ?>" alt="" class="mg-media-preview">
				<input type="hidden" class="mg-media-input" name="varieties[<?php echo esc_attr( (string) $index ); ?>][image]" value="<?php echo esc_attr( $img_value ); ?>">
				<input type="hidden" name="varieties[<?php echo esc_attr( (string) $index ); ?>][image_alt]" value="<?php echo esc_attr( isset( $variety['image_alt'] ) ? $variety['image_alt'] : '' ); ?>">
				<div class="mg-media-actions">
					<button type="button" class="button button-secondary mg-pick-media"><?php esc_html_e( 'Ganti Foto', 'manggoes' ); ?></button>
				</div>
			</div>

			<div class="mg-admin-grid">
				<div class="mg-admin-field">
					<label><?php esc_html_e( 'Nama Varietas / Paket', 'manggoes' ); ?></label>
					<input type="text" class="mg-live-card-title" name="varieties[<?php echo esc_attr( (string) $index ); ?>][name]" value="<?php echo esc_attr( $name ); ?>" required>
				</div>
				<div class="mg-admin-field">
					<label><?php esc_html_e( 'Teks Tombol Pesan', 'manggoes' ); ?></label>
					<input type="text" name="varieties[<?php echo esc_attr( (string) $index ); ?>][cta_text]" value="<?php echo esc_attr( isset( $variety['cta_text'] ) ? $variety['cta_text'] : '' ); ?>">
				</div>
				<div class="mg-admin-field mg-admin-field--full">
					<label><?php esc_html_e( 'Deskripsi Rasa / Keterangan Singkat', 'manggoes' ); ?></label>
					<textarea rows="2" name="varieties[<?php echo esc_attr( (string) $index ); ?>][flavor]"><?php echo esc_textarea( isset( $variety['flavor'] ) ? $variety['flavor'] : '' ); ?></textarea>
				</div>

				<div class="mg-price-tier-box">
					<div class="mg-price-tier-box__title"><?php esc_html_e( 'Daftar Harga (Otomatis Tampil di Kartu)', 'manggoes' ); ?></div>
					<div class="mg-admin-grid mg-admin-grid--3">
						<div class="mg-admin-field">
							<label><?php esc_html_e( 'Label Tier 1', 'manggoes' ); ?></label>
							<input type="text" name="varieties[<?php echo esc_attr( (string) $index ); ?>][tier1_label]" value="<?php echo esc_attr( isset( $variety['tier1_label'] ) ? $variety['tier1_label'] : '1-5 kg' ); ?>">
						</div>
						<div class="mg-admin-field">
							<label><?php esc_html_e( 'Harga Tier 1', 'manggoes' ); ?></label>
							<input type="text" name="varieties[<?php echo esc_attr( (string) $index ); ?>][tier1_price]" value="<?php echo esc_attr( isset( $variety['tier1_price'] ) ? $variety['tier1_price'] : '' ); ?>" placeholder="Rp33.999">
						</div>
						<div class="mg-admin-field">
							<label><?php esc_html_e( 'Satuan Tier 1', 'manggoes' ); ?></label>
							<input type="text" name="varieties[<?php echo esc_attr( (string) $index ); ?>][tier1_unit]" value="<?php echo esc_attr( isset( $variety['tier1_unit'] ) ? $variety['tier1_unit'] : '' ); ?>" placeholder="/kg">
						</div>

						<div class="mg-admin-field">
							<label><?php esc_html_e( 'Label Tier 2 (Hemat)', 'manggoes' ); ?></label>
							<input type="text" name="varieties[<?php echo esc_attr( (string) $index ); ?>][tier2_label]" value="<?php echo esc_attr( isset( $variety['tier2_label'] ) ? $variety['tier2_label'] : '6-10 kg (Hemat)' ); ?>">
						</div>
						<div class="mg-admin-field">
							<label><?php esc_html_e( 'Harga Tier 2 (Hemat)', 'manggoes' ); ?></label>
							<input type="text" name="varieties[<?php echo esc_attr( (string) $index ); ?>][tier2_price]" value="<?php echo esc_attr( isset( $variety['tier2_price'] ) ? $variety['tier2_price'] : '' ); ?>" placeholder="Rp30.000">
						</div>
						<div class="mg-admin-field">
							<label><?php esc_html_e( 'Satuan Tier 2', 'manggoes' ); ?></label>
							<input type="text" name="varieties[<?php echo esc_attr( (string) $index ); ?>][tier2_unit]" value="<?php echo esc_attr( isset( $variety['tier2_unit'] ) ? $variety['tier2_unit'] : '' ); ?>" placeholder="/kg">
						</div>
					</div>
				</div>

				<div class="mg-admin-field">
					<label><?php esc_html_e( 'Gaya Tombol Kartu', 'manggoes' ); ?></label>
					<select name="varieties[<?php echo esc_attr( (string) $index ); ?>][cta_style]">
						<option value="primary" <?php selected( $cta_style, 'primary' ); ?>><?php esc_html_e( 'Hijau Utama (Varietas Reguler)', 'manggoes' ); ?></option>
						<option value="outlined-cream" <?php selected( $cta_style, 'outlined-cream' ); ?>><?php esc_html_e( 'Outline Netral (Paket Borongan / B2B)', 'manggoes' ); ?></option>
					</select>
				</div>
				<div class="mg-admin-field">
					<label><?php esc_html_e( 'Link Tombol Khusus (Opsional)', 'manggoes' ); ?></label>
					<input type="url" name="varieties[<?php echo esc_attr( (string) $index ); ?>][cta_url]" value="<?php echo esc_attr( isset( $variety['cta_url'] ) ? $variety['cta_url'] : '' ); ?>" placeholder="<?php esc_attr_e( 'Kosongkan = pakai Link WA Utama', 'manggoes' ); ?>">
				</div>
			</div>
		</div>
	</div>
	<?php
}

/**
 * Render one Testimonial card inside the admin repeater.
 *
 * @param int|string $index Index or '__INDEX__'.
 * @param array      $rev   Testimonial data.
 */
function manggoes_render_testimonial_admin_card( $index, $rev ) {
	$name      = isset( $rev['name'] ) ? $rev['name'] : '';
	$highlight = ! empty( $rev['highlight'] );
	$stars     = isset( $rev['stars'] ) ? absint( $rev['stars'] ) : 5;
	?>
	<div class="mg-item-card">
		<div class="mg-item-card__bar">
			<div class="mg-item-card__heading">
				<span class="mg-item-index">#<?php echo esc_html( is_numeric( $index ) ? (string) ( (int) $index + 1 ) : 'Baru' ); ?></span>
				<span class="mg-item-title-preview"><?php echo esc_html( '' !== $name ? $name : __( 'Testimoni Baru', 'manggoes' ) ); ?></span>
			</div>
			<div class="mg-item-card__controls">
				<label class="mg-toggle-label">
					<input type="checkbox" name="testimonials[<?php echo esc_attr( (string) $index ); ?>][highlight]" value="1" <?php checked( $highlight ); ?>>
					<span><?php esc_html_e( 'Kartu Hijau Highlight', 'manggoes' ); ?></span>
				</label>
				<button type="button" class="button button-small mg-move-up">&uarr;</button>
				<button type="button" class="button button-small mg-move-down">&darr;</button>
				<button type="button" class="button button-small mg-btn-danger mg-remove-item"><?php esc_html_e( 'Hapus', 'manggoes' ); ?></button>
			</div>
		</div>

		<div class="mg-admin-grid mg-admin-grid--3">
			<div class="mg-admin-field">
				<label><?php esc_html_e( 'Nama Pelanggan', 'manggoes' ); ?></label>
				<input type="text" class="mg-live-card-title" name="testimonials[<?php echo esc_attr( (string) $index ); ?>][name]" value="<?php echo esc_attr( $name ); ?>">
			</div>
			<div class="mg-admin-field">
				<label><?php esc_html_e( 'Kota', 'manggoes' ); ?></label>
				<input type="text" name="testimonials[<?php echo esc_attr( (string) $index ); ?>][city]" value="<?php echo esc_attr( isset( $rev['city'] ) ? $rev['city'] : '' ); ?>">
			</div>
			<div class="mg-admin-field">
				<label><?php esc_html_e( 'Inisial Avatar (2 huruf) & Bintang', 'manggoes' ); ?></label>
				<div style="display: flex; gap: 8px;">
					<input type="text" maxlength="3" style="width: 72px;" name="testimonials[<?php echo esc_attr( (string) $index ); ?>][initials]" value="<?php echo esc_attr( isset( $rev['initials'] ) ? $rev['initials'] : '' ); ?>" placeholder="BS">
					<select name="testimonials[<?php echo esc_attr( (string) $index ); ?>][stars]">
						<option value="5" <?php selected( $stars, 5 ); ?>>5 Bintang</option>
						<option value="4" <?php selected( $stars, 4 ); ?>>4 Bintang</option>
						<option value="3" <?php selected( $stars, 3 ); ?>>3 Bintang</option>
					</select>
				</div>
			</div>
			<div class="mg-admin-field mg-admin-field--full">
				<label><?php esc_html_e( 'Isi Ulasan (tanpa tanda kutip di awal/akhir)', 'manggoes' ); ?></label>
				<textarea rows="3" name="testimonials[<?php echo esc_attr( (string) $index ); ?>][quote]"><?php echo esc_textarea( isset( $rev['quote'] ) ? $rev['quote'] : '' ); ?></textarea>
			</div>
		</div>
	</div>
	<?php
}

/**
 * Render one FAQ item inside the admin repeater.
 *
 * @param int|string $index Index or '__INDEX__'.
 * @param array      $faq   FAQ data.
 */
function manggoes_render_faq_admin_card( $index, $faq ) {
	$question = isset( $faq['question'] ) ? $faq['question'] : '';
	?>
	<div class="mg-item-card">
		<div class="mg-item-card__bar">
			<div class="mg-item-card__heading">
				<span class="mg-item-index">#<?php echo esc_html( is_numeric( $index ) ? (string) ( (int) $index + 1 ) : 'Baru' ); ?></span>
				<span class="mg-item-title-preview"><?php echo esc_html( '' !== $question ? $question : __( 'Pertanyaan Baru', 'manggoes' ) ); ?></span>
			</div>
			<div class="mg-item-card__controls">
				<button type="button" class="button button-small mg-move-up">&uarr;</button>
				<button type="button" class="button button-small mg-move-down">&darr;</button>
				<button type="button" class="button button-small mg-btn-danger mg-remove-item"><?php esc_html_e( 'Hapus', 'manggoes' ); ?></button>
			</div>
		</div>

		<div class="mg-admin-grid">
			<div class="mg-admin-field mg-admin-field--full">
				<label><?php esc_html_e( 'Pertanyaan', 'manggoes' ); ?></label>
				<input type="text" class="mg-live-card-title" name="faqs[<?php echo esc_attr( (string) $index ); ?>][question]" value="<?php echo esc_attr( $question ); ?>">
			</div>
			<div class="mg-admin-field mg-admin-field--full">
				<label><?php esc_html_e( 'Jawaban', 'manggoes' ); ?></label>
				<textarea rows="3" name="faqs[<?php echo esc_attr( (string) $index ); ?>][answer]"><?php echo esc_textarea( isset( $faq['answer'] ) ? $faq['answer'] : '' ); ?></textarea>
			</div>
		</div>
	</div>
	<?php
}

/**
 * Render the main "Manggoes" WP Admin Control Center page.
 */
function manggoes_render_admin_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$settings = manggoes_get_settings();
	$defaults = manggoes_get_default_settings();

	// Read active tab & status notice from query parameters safely.
	$allowed_tabs = array( 'harga', 'hero', 'testimoni', 'kontak' );
	$req_tab      = filter_input( INPUT_GET, 'tab', FILTER_SANITIZE_FULL_SPECIAL_CHARS );
	$active_tab   = in_array( $req_tab, $allowed_tabs, true ) ? $req_tab : 'harga';
	$status       = filter_input( INPUT_GET, 'mg_status', FILTER_SANITIZE_FULL_SPECIAL_CHARS );
	?>
	<div class="wrap mg-admin-wrap" id="mg-admin-app">

		<?php if ( 'saved' === $status ) : ?>
			<div class="notice notice-success is-dismissible">
				<p><strong><?php esc_html_e( 'Perubahan berhasil disimpan!', 'manggoes' ); ?></strong> <?php esc_html_e( 'Tampilan website Manggoes sudah langsung diperbarui.', 'manggoes' ); ?></p>
			</div>
		<?php elseif ( 'reset' === $status ) : ?>
			<div class="notice notice-info is-dismissible">
				<p><?php esc_html_e( 'Semua pengaturan telah dikembalikan ke data awal bawaan Manggoes.', 'manggoes' ); ?></p>
			</div>
		<?php endif; ?>

		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="manggoes_save_settings">
			<input type="hidden" name="active_tab" id="mg-active-tab-input" value="<?php echo esc_attr( $active_tab ); ?>">
			<?php wp_nonce_field( 'manggoes_save_settings_action', 'manggoes_nonce' ); ?>

			<!-- Branded Header Bar -->
			<div class="mg-admin-header">
				<div class="mg-admin-header__brand">
					<img src="<?php echo esc_url( manggoes_asset_url( 'logo/logo-manggoes-light.webp' ) ); ?>" alt="Manggoes" class="mg-admin-header__logo">
					<div>
						<h1 class="mg-admin-header__title"><?php esc_html_e( 'Pengaturan Konten & Harga Manggoes', 'manggoes' ); ?></h1>
						<p class="mg-admin-header__sub"><?php esc_html_e( 'Ubah harga mangga, stok, foto produk, cerita kebun, testimoni, FAQ, kontak WA, dan tracking tanpa menyentuh kode.', 'manggoes' ); ?></p>
					</div>
				</div>
				<div class="mg-admin-header__actions">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank" rel="noopener noreferrer" class="mg-admin-btn-view">
						<?php esc_html_e( 'Lihat Website', 'manggoes' ); ?> &nearr;
					</a>
					<button type="submit" class="button button-primary mg-admin-btn-save">
						<?php esc_html_e( 'Simpan Perubahan', 'manggoes' ); ?>
					</button>
				</div>
			</div>

			<!-- Navigation Tabs -->
			<div class="mg-admin-tabs" role="tablist">
				<button type="button" class="mg-admin-tab <?php echo esc_attr( 'harga' === $active_tab ? 'is-active' : '' ); ?>" data-tab="harga" role="tab">
					<?php esc_html_e( '1. Harga & Varietas', 'manggoes' ); ?>
				</button>
				<button type="button" class="mg-admin-tab <?php echo esc_attr( 'hero' === $active_tab ? 'is-active' : '' ); ?>" data-tab="hero" role="tab">
					<?php esc_html_e( '2. Hero, Cerita & Foto', 'manggoes' ); ?>
				</button>
				<button type="button" class="mg-admin-tab <?php echo esc_attr( 'testimoni' === $active_tab ? 'is-active' : '' ); ?>" data-tab="testimoni" role="tab">
					<?php esc_html_e( '3. Testimoni & FAQ', 'manggoes' ); ?>
				</button>
				<button type="button" class="mg-admin-tab <?php echo esc_attr( 'kontak' === $active_tab ? 'is-active' : '' ); ?>" data-tab="kontak" role="tab">
					<?php esc_html_e( '4. Kontak, Footer & Tracking', 'manggoes' ); ?>
				</button>
			</div>

			<!-- TAB 1: HARGA & VARIETAS -->
			<div class="mg-admin-panel <?php echo esc_attr( 'harga' === $active_tab ? 'is-active' : '' ); ?>" data-panel="harga">
				<div class="mg-admin-box">
					<div class="mg-admin-box__head">
						<div>
							<h2 class="mg-admin-box__title"><?php esc_html_e( 'Judul Bagian Harga & Banner Info Restock', 'manggoes' ); ?></h2>
							<p class="mg-admin-box__desc"><?php esc_html_e( 'Teks pengantar di atas kartu harga dan banner ajakan follow Instagram di bawahnya.', 'manggoes' ); ?></p>
						</div>
					</div>
					<div class="mg-admin-grid">
						<div class="mg-admin-field">
							<label><?php esc_html_e( 'Judul Bagian Harga', 'manggoes' ); ?></label>
							<input type="text" name="pricing_section[title]" value="<?php echo esc_attr( $settings['pricing_section']['title'] ); ?>">
						</div>
						<div class="mg-admin-field">
							<label><?php esc_html_e( 'Teks Tombol Restock IG', 'manggoes' ); ?></label>
							<input type="text" name="pricing_section[restock_cta]" value="<?php echo esc_attr( $settings['pricing_section']['restock_cta'] ); ?>">
						</div>
						<div class="mg-admin-field mg-admin-field--full">
							<label><?php esc_html_e( 'Subjudul Bagian Harga', 'manggoes' ); ?></label>
							<textarea rows="2" name="pricing_section[desc]"><?php echo esc_textarea( $settings['pricing_section']['desc'] ); ?></textarea>
						</div>
						<div class="mg-admin-field mg-admin-field--full">
							<label><?php esc_html_e( 'Teks Banner Info Restock', 'manggoes' ); ?></label>
							<input type="text" name="pricing_section[restock_text]" value="<?php echo esc_attr( $settings['pricing_section']['restock_text'] ); ?>">
						</div>
					</div>
				</div>

				<div class="mg-admin-box">
					<div class="mg-admin-box__head">
						<div>
							<h2 class="mg-admin-box__title"><?php esc_html_e( 'Daftar Kartu Varietas & Harga', 'manggoes' ); ?></h2>
							<p class="mg-admin-box__desc"><?php esc_html_e( 'Ubah harga per kg, sembunyikan sementara jika sedang tidak musim, ganti foto, atur urutan, atau tambah varietas baru.', 'manggoes' ); ?></p>
						</div>
						<button type="button" class="button button-secondary" id="mg-add-variety">
							+ <?php esc_html_e( 'Tambah Varietas Baru', 'manggoes' ); ?>
						</button>
					</div>

					<div class="mg-repeater-list" id="mg-varieties-list" data-prefix="varieties">
						<?php
						foreach ( $settings['varieties'] as $idx => $variety ) {
							manggoes_render_variety_admin_card( $idx, $variety );
						}
						?>
					</div>
				</div>
			</div>

			<!-- TAB 2: HERO, CERITA & FOTO -->
			<div class="mg-admin-panel <?php echo esc_attr( 'hero' === $active_tab ? 'is-active' : '' ); ?>" data-panel="hero">
				<div class="mg-admin-box">
					<div class="mg-admin-box__head">
						<div>
							<h2 class="mg-admin-box__title"><?php esc_html_e( 'Teks Utama Hero & Strip Kepercayaan', 'manggoes' ); ?></h2>
							<p class="mg-admin-box__desc"><?php esc_html_e( 'Bagian paling atas website yang pertama kali dilihat pengunjung.', 'manggoes' ); ?></p>
						</div>
					</div>
					<div class="mg-admin-grid">
						<div class="mg-admin-field">
							<label><?php esc_html_e( 'Judul Hero (Baris 1)', 'manggoes' ); ?></label>
							<input type="text" name="hero[title_line_1]" value="<?php echo esc_attr( $settings['hero']['title_line_1'] ); ?>">
						</div>
						<div class="mg-admin-field">
							<label><?php esc_html_e( 'Judul Hero (Baris 2)', 'manggoes' ); ?></label>
							<input type="text" name="hero[title_line_2]" value="<?php echo esc_attr( $settings['hero']['title_line_2'] ); ?>">
						</div>
						<div class="mg-admin-field mg-admin-field--full">
							<label><?php esc_html_e( 'Deskripsi Hero', 'manggoes' ); ?></label>
							<textarea rows="3" name="hero[lead]"><?php echo esc_textarea( $settings['hero']['lead'] ); ?></textarea>
						</div>
						<div class="mg-admin-field">
							<label><?php esc_html_e( 'Tombol CTA Utama', 'manggoes' ); ?></label>
							<input type="text" name="hero[cta_primary]" value="<?php echo esc_attr( $settings['hero']['cta_primary'] ); ?>">
						</div>
						<div class="mg-admin-field">
							<label><?php esc_html_e( 'Tombol CTA Sekunder', 'manggoes' ); ?></label>
							<input type="text" name="hero[cta_secondary]" value="<?php echo esc_attr( $settings['hero']['cta_secondary'] ); ?>">
						</div>
						<div class="mg-admin-field">
							<label><?php esc_html_e( 'Poin Keunggulan 1', 'manggoes' ); ?></label>
							<input type="text" name="hero[feature_1]" value="<?php echo esc_attr( $settings['hero']['feature_1'] ); ?>">
						</div>
						<div class="mg-admin-field">
							<label><?php esc_html_e( 'Poin Keunggulan 2', 'manggoes' ); ?></label>
							<input type="text" name="hero[feature_2]" value="<?php echo esc_attr( $settings['hero']['feature_2'] ); ?>">
						</div>
						<div class="mg-admin-field">
							<label><?php esc_html_e( 'Angka Strip Kepercayaan (Bold)', 'manggoes' ); ?></label>
							<input type="text" name="hero[strip_number]" value="<?php echo esc_attr( $settings['hero']['strip_number'] ); ?>">
						</div>
						<div class="mg-admin-field">
							<label><?php esc_html_e( 'Teks Lanjutan Strip Kepercayaan', 'manggoes' ); ?></label>
							<input type="text" name="hero[strip_text]" value="<?php echo esc_attr( $settings['hero']['strip_text'] ); ?>">
						</div>
					</div>
				</div>

				<div class="mg-admin-box">
					<div class="mg-admin-box__head">
						<div>
							<h2 class="mg-admin-box__title"><?php esc_html_e( '4 Foto Carousel Hero (Rasio 1:1 Persegi)', 'manggoes' ); ?></h2>
							<p class="mg-admin-box__desc"><?php esc_html_e( 'Klik Ganti untuk memilih foto baru dari WordPress Media Library. Foto pertama juga otomatis dipakai sebagai gambar preview saat link dibagikan di WhatsApp.', 'manggoes' ); ?></p>
						</div>
					</div>
					<div class="mg-admin-grid">
						<?php
						foreach ( $settings['hero']['slides'] as $s_idx => $slide ) :
							$def_slide_img = isset( $defaults['hero']['slides'][ $s_idx ]['image'] ) ? $defaults['hero']['slides'][ $s_idx ]['image'] : 'hero/hero-slide-1.webp';
							?>
							<div class="mg-item-card">
								<div class="mg-item-card__layout">
									<div class="mg-media-box">
										<img src="<?php echo esc_url( manggoes_resolve_image_url( $slide['image'] ) ); ?>" alt="" class="mg-media-preview mg-media-preview--square">
										<input type="hidden" class="mg-media-input" name="hero[slides][<?php echo esc_attr( (string) $s_idx ); ?>][image]" value="<?php echo esc_attr( $slide['image'] ); ?>">
										<div class="mg-media-actions">
											<button type="button" class="button button-secondary mg-pick-media"><?php esc_html_e( 'Ganti', 'manggoes' ); ?></button>
											<button type="button" class="button mg-reset-media" data-default-path="<?php echo esc_attr( $def_slide_img ); ?>" data-default-preview="<?php echo esc_url( manggoes_asset_url( $def_slide_img ) ); ?>"><?php esc_html_e( 'Default', 'manggoes' ); ?></button>
										</div>
									</div>
									<div class="mg-admin-field">
										<label>
											<?php
											/* translators: %d: slide number */
											echo esc_html( sprintf( __( 'Slide #%d — Teks Alternatif (SEO)', 'manggoes' ), $s_idx + 1 ) );
											?>
										</label>
										<textarea rows="3" name="hero[slides][<?php echo esc_attr( (string) $s_idx ); ?>][alt]"><?php echo esc_textarea( $slide['alt'] ); ?></textarea>
									</div>
								</div>
							</div>
						<?php endforeach; ?>
					</div>
				</div>

				<div class="mg-admin-box">
					<div class="mg-admin-box__head">
						<div>
							<h2 class="mg-admin-box__title"><?php esc_html_e( 'Bagian Cerita Kami (Foto Kebun & Teks)', 'manggoes' ); ?></h2>
							<p class="mg-admin-box__desc"><?php esc_html_e( 'Disarankan foto vertikal rasio 4:5. Untuk isi cerita, tulis 1 paragraf per baris.', 'manggoes' ); ?></p>
						</div>
					</div>
					<div class="mg-item-card__layout">
						<div class="mg-media-box">
							<img src="<?php echo esc_url( manggoes_resolve_image_url( $settings['hero']['story_image'] ) ); ?>" alt="" class="mg-media-preview mg-media-preview--portrait">
							<input type="hidden" class="mg-media-input" name="hero[story_image]" value="<?php echo esc_attr( $settings['hero']['story_image'] ); ?>">
							<div class="mg-media-actions">
								<button type="button" class="button button-secondary mg-pick-media"><?php esc_html_e( 'Ganti Foto', 'manggoes' ); ?></button>
								<button type="button" class="button mg-reset-media" data-default-path="<?php echo esc_attr( $defaults['hero']['story_image'] ); ?>" data-default-preview="<?php echo esc_url( manggoes_asset_url( $defaults['hero']['story_image'] ) ); ?>"><?php esc_html_e( 'Default', 'manggoes' ); ?></button>
							</div>
						</div>
						<div class="mg-admin-grid">
							<div class="mg-admin-field mg-admin-field--full">
								<label><?php esc_html_e( 'Judul Cerita Kami', 'manggoes' ); ?></label>
								<input type="text" name="hero[story_title]" value="<?php echo esc_attr( $settings['hero']['story_title'] ); ?>">
							</div>
							<div class="mg-admin-field mg-admin-field--full">
								<label><?php esc_html_e( 'Kutipan Utama (tanpa tanda kutip)', 'manggoes' ); ?></label>
								<textarea rows="2" name="hero[story_quote]"><?php echo esc_textarea( $settings['hero']['story_quote'] ); ?></textarea>
							</div>
							<div class="mg-admin-field mg-admin-field--full">
								<label><?php esc_html_e( 'Paragraf Cerita (1 paragraf per baris)', 'manggoes' ); ?></label>
								<textarea rows="6" name="hero[story_body]"><?php echo esc_textarea( $settings['hero']['story_body'] ); ?></textarea>
							</div>
							<div class="mg-admin-field">
								<label><?php esc_html_e( 'Kalimat Penutup Cerita (Hijau Tebal)', 'manggoes' ); ?></label>
								<input type="text" name="hero[story_closing]" value="<?php echo esc_attr( $settings['hero']['story_closing'] ); ?>">
							</div>
							<div class="mg-admin-field">
								<label><?php esc_html_e( 'Alt Text Foto Kebun (SEO)', 'manggoes' ); ?></label>
								<input type="text" name="hero[story_alt]" value="<?php echo esc_attr( $settings['hero']['story_alt'] ); ?>">
							</div>
						</div>
					</div>
				</div>
			</div>

			<!-- TAB 3: TESTIMONI & FAQ -->
			<div class="mg-admin-panel <?php echo esc_attr( 'testimoni' === $active_tab ? 'is-active' : '' ); ?>" data-panel="testimoni">
				<div class="mg-admin-box">
					<div class="mg-admin-box__head">
						<div>
							<h2 class="mg-admin-box__title"><?php esc_html_e( 'Testimoni Pelanggan', 'manggoes' ); ?></h2>
							<p class="mg-admin-box__desc"><?php esc_html_e( 'Edit judul, ulasan, tambah testimoni pembeli baru, atau pilih kartu mana yang disorot hijau.', 'manggoes' ); ?></p>
						</div>
						<button type="button" class="button button-secondary" id="mg-add-testimonial">
							+ <?php esc_html_e( 'Tambah Testimoni', 'manggoes' ); ?>
						</button>
					</div>
					<div class="mg-admin-grid" style="margin-bottom: 16px;">
						<div class="mg-admin-field">
							<label><?php esc_html_e( 'Judul Bagian Testimoni', 'manggoes' ); ?></label>
							<input type="text" name="testimonials_section[title]" value="<?php echo esc_attr( $settings['testimonials_section']['title'] ); ?>">
						</div>
						<div class="mg-admin-field">
							<label><?php esc_html_e( 'Subjudul Bagian Testimoni', 'manggoes' ); ?></label>
							<input type="text" name="testimonials_section[desc]" value="<?php echo esc_attr( $settings['testimonials_section']['desc'] ); ?>">
						</div>
					</div>
					<div class="mg-repeater-list" id="mg-testimonials-list" data-prefix="testimonials">
						<?php
						foreach ( $settings['testimonials'] as $r_idx => $rev ) {
							manggoes_render_testimonial_admin_card( $r_idx, $rev );
						}
						?>
					</div>
				</div>

				<div class="mg-admin-box">
					<div class="mg-admin-box__head">
						<div>
							<h2 class="mg-admin-box__title"><?php esc_html_e( 'Pertanyaan Umum (FAQ)', 'manggoes' ); ?></h2>
							<p class="mg-admin-box__desc"><?php esc_html_e( 'Update informasi pengiriman Paxel, jadwal restock, metode pembayaran, atau tambah pertanyaan baru.', 'manggoes' ); ?></p>
						</div>
						<button type="button" class="button button-secondary" id="mg-add-faq">
							+ <?php esc_html_e( 'Tambah FAQ', 'manggoes' ); ?>
						</button>
					</div>
					<div class="mg-admin-grid" style="margin-bottom: 16px;">
						<div class="mg-admin-field">
							<label><?php esc_html_e( 'Judul Bagian FAQ', 'manggoes' ); ?></label>
							<input type="text" name="faq_section[title]" value="<?php echo esc_attr( $settings['faq_section']['title'] ); ?>">
						</div>
						<div class="mg-admin-field">
							<label><?php esc_html_e( 'Subjudul Bagian FAQ', 'manggoes' ); ?></label>
							<input type="text" name="faq_section[desc]" value="<?php echo esc_attr( $settings['faq_section']['desc'] ); ?>">
						</div>
					</div>
					<div class="mg-repeater-list" id="mg-faqs-list" data-prefix="faqs">
						<?php
						foreach ( $settings['faqs'] as $f_idx => $faq ) {
							manggoes_render_faq_admin_card( $f_idx, $faq );
						}
						?>
					</div>
				</div>
			</div>

			<!-- TAB 4: KONTAK, FOOTER & TRACKING -->
			<div class="mg-admin-panel <?php echo esc_attr( 'kontak' === $active_tab ? 'is-active' : '' ); ?>" data-panel="kontak">
				<div class="mg-admin-box">
					<div class="mg-admin-box__head">
						<div>
							<h2 class="mg-admin-box__title"><?php esc_html_e( 'Link WhatsApp, Media Sosial & Alamat Kebun', 'manggoes' ); ?></h2>
							<p class="mg-admin-box__desc"><?php esc_html_e( 'Mengubah link WhatsApp di sini otomatis memperbarui seluruh tombol pesan di navbar, hero, kartu harga, footer, dan tombol WA melayang.', 'manggoes' ); ?></p>
						</div>
					</div>
					<div class="mg-admin-grid">
						<div class="mg-admin-field">
							<label><?php esc_html_e( 'Link WhatsApp Pemesanan', 'manggoes' ); ?></label>
							<input type="url" name="contact[whatsapp_url]" value="<?php echo esc_attr( $settings['contact']['whatsapp_url'] ); ?>" placeholder="https://wa.link/...">
						</div>
						<div class="mg-admin-field">
							<label><?php esc_html_e( 'Nomor WhatsApp (Teks di Footer)', 'manggoes' ); ?></label>
							<input type="text" name="contact[whatsapp_display]" value="<?php echo esc_attr( $settings['contact']['whatsapp_display'] ); ?>">
						</div>
						<div class="mg-admin-field">
							<label><?php esc_html_e( 'URL Instagram', 'manggoes' ); ?></label>
							<input type="url" name="contact[instagram_url]" value="<?php echo esc_attr( $settings['contact']['instagram_url'] ); ?>">
						</div>
						<div class="mg-admin-field">
							<label><?php esc_html_e( 'Username Instagram', 'manggoes' ); ?></label>
							<input type="text" name="contact[instagram_handle]" value="<?php echo esc_attr( $settings['contact']['instagram_handle'] ); ?>">
						</div>
						<div class="mg-admin-field">
							<label><?php esc_html_e( 'URL TikTok', 'manggoes' ); ?></label>
							<input type="url" name="contact[tiktok_url]" value="<?php echo esc_attr( $settings['contact']['tiktok_url'] ); ?>">
						</div>
						<div class="mg-admin-field">
							<label><?php esc_html_e( 'Email Resmi', 'manggoes' ); ?></label>
							<input type="email" name="contact[email]" value="<?php echo esc_attr( $settings['contact']['email'] ); ?>">
						</div>
						<div class="mg-admin-field mg-admin-field--full">
							<label><?php esc_html_e( 'Alamat Kebun Indramayu', 'manggoes' ); ?></label>
							<textarea rows="2" name="contact[address]"><?php echo esc_textarea( $settings['contact']['address'] ); ?></textarea>
						</div>
					</div>
				</div>

				<div class="mg-admin-box">
					<div class="mg-admin-box__head">
						<div>
							<h2 class="mg-admin-box__title"><?php esc_html_e( 'Banner Penutup & Teks Footer', 'manggoes' ); ?></h2>
							<p class="mg-admin-box__desc"><?php esc_html_e( 'Bagian ajakan pesan terakhir sebelum footer hijau gelap di bawah halaman.', 'manggoes' ); ?></p>
						</div>
					</div>
					<div class="mg-admin-grid">
						<div class="mg-admin-field">
							<label><?php esc_html_e( 'Judul Banner Penutup', 'manggoes' ); ?></label>
							<input type="text" name="closing[title]" value="<?php echo esc_attr( $settings['closing']['title'] ); ?>">
						</div>
						<div class="mg-admin-field">
							<label><?php esc_html_e( 'Teks Tombol Banner Penutup', 'manggoes' ); ?></label>
							<input type="text" name="closing[cta_text]" value="<?php echo esc_attr( $settings['closing']['cta_text'] ); ?>">
						</div>
						<div class="mg-admin-field mg-admin-field--full">
							<label><?php esc_html_e( 'Deskripsi Banner Penutup', 'manggoes' ); ?></label>
							<textarea rows="2" name="closing[desc]"><?php echo esc_textarea( $settings['closing']['desc'] ); ?></textarea>
						</div>
						<div class="mg-admin-field mg-admin-field--full">
							<label><?php esc_html_e( 'Tagline Brand di Footer', 'manggoes' ); ?></label>
							<textarea rows="2" name="closing[footer_tagline]"><?php echo esc_textarea( $settings['closing']['footer_tagline'] ); ?></textarea>
						</div>
						<div class="mg-admin-field mg-admin-field--full">
							<label><?php esc_html_e( 'Teks Hak Cipta (tanpa simbol ©)', 'manggoes' ); ?></label>
							<input type="text" name="closing[copyright]" value="<?php echo esc_attr( $settings['closing']['copyright'] ); ?>">
						</div>
					</div>
				</div>

				<div class="mg-admin-box">
					<div class="mg-admin-box__head">
						<div>
							<h2 class="mg-admin-box__title"><?php esc_html_e( 'Analytics & Ads Tracking (Opsional)', 'manggoes' ); ?></h2>
							<p class="mg-admin-box__desc"><?php esc_html_e( 'Masukkan ID saja jika ingin melacak pengunjung atau iklan Instagram/Facebook. Kosongkan jika belum dipakai atau jika sudah memakai plugin tracking lain.', 'manggoes' ); ?></p>
						</div>
					</div>
					<div class="mg-admin-grid">
						<div class="mg-admin-field">
							<label><?php esc_html_e( 'Google Analytics 4 (Measurement ID)', 'manggoes' ); ?></label>
							<input type="text" name="tracking[ga4_id]" value="<?php echo esc_attr( $settings['tracking']['ga4_id'] ); ?>" placeholder="Contoh: G-ABC123DEF4">
							<span class="mg-admin-hint"><?php esc_html_e( 'Format harus diawali G- diikuti huruf/angka.', 'manggoes' ); ?></span>
						</div>
						<div class="mg-admin-field">
							<label><?php esc_html_e( 'Meta Pixel ID (Facebook / Instagram Ads)', 'manggoes' ); ?></label>
							<input type="text" name="tracking[meta_pixel_id]" value="<?php echo esc_attr( $settings['tracking']['meta_pixel_id'] ); ?>" placeholder="Contoh: 123456789012345">
							<span class="mg-admin-hint"><?php esc_html_e( 'Hanya angka 10–20 digit.', 'manggoes' ); ?></span>
						</div>
					</div>
				</div>
			</div>

			<!-- Bottom Save Bar -->
			<div class="mg-admin-footer-bar">
				<span class="mg-admin-hint"><?php esc_html_e( 'Tip: Semua tab tersimpan bersamaan saat Anda klik Simpan Perubahan. Logo & Favicon juga bisa diubah di Appearance -> Customize -> Site Identity.', 'manggoes' ); ?></span>
				<button type="submit" class="button button-primary mg-admin-btn-save">
					<?php esc_html_e( 'Simpan Perubahan', 'manggoes' ); ?>
				</button>
			</div>
		</form>

		<!-- Reset Defaults Box (Separate Form + Nonce) -->
		<div class="mg-reset-zone">
			<div>
				<strong><?php esc_html_e( 'Kembalikan ke Pengaturan Awal?', 'manggoes' ); ?></strong>
				<p class="mg-admin-box__desc"><?php esc_html_e( 'Jika ingin mengembalikan semua harga, foto, cerita, testimoni, FAQ, dan kontak ke versi bawaan Manggoes.', 'manggoes' ); ?></p>
			</div>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" id="mg-reset-form">
				<input type="hidden" name="action" value="manggoes_reset_settings">
				<?php wp_nonce_field( 'manggoes_reset_settings_action', 'manggoes_reset_nonce' ); ?>
				<button type="submit" class="button mg-btn-danger">
					<?php esc_html_e( 'Reset ke Default Awal', 'manggoes' ); ?>
				</button>
			</form>
		</div>

		<!-- HTML Templates for "+ Tambah" Repeater Buttons -->
		<template id="mg-tpl-variety">
			<?php
			manggoes_render_variety_admin_card(
				'__INDEX__',
				array(
					'visible'     => 1,
					'name'        => '',
					'flavor'      => '',
					'image'       => 'images/packaging-mockup.webp',
					'image_alt'   => '',
					'tier1_label' => '1-5 kg',
					'tier1_price' => 'Rp30.000',
					'tier1_unit'  => '/kg',
					'tier2_label' => '6-10 kg (Hemat)',
					'tier2_price' => 'Rp27.999',
					'tier2_unit'  => '/kg',
					'cta_text'    => 'Pesan Sekarang',
					'cta_url'     => '',
					'cta_style'   => 'primary',
				)
			);
			?>
		</template>

		<template id="mg-tpl-testimonial">
			<?php
			manggoes_render_testimonial_admin_card(
				'__INDEX__',
				array(
					'quote'     => '',
					'name'      => '',
					'city'      => '',
					'initials'  => '',
					'stars'     => 5,
					'highlight' => 0,
				)
			);
			?>
		</template>

		<template id="mg-tpl-faq">
			<?php
			manggoes_render_faq_admin_card(
				'__INDEX__',
				array(
					'question' => '',
					'answer'   => '',
				)
			);
			?>
		</template>

	</div>
	<?php
}
