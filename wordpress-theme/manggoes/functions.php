<?php
/**
 * Manggoes Theme Functions and Definitions
 *
 * @package Manggoes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'MANGGOES_THEME_VERSION', '1.2.0' );

require_once get_template_directory() . '/inc/defaults.php';
require_once get_template_directory() . '/inc/admin-panel.php';

/**
 * Sets up theme defaults and registers support for WordPress features.
 */
function manggoes_setup() {
	load_theme_textdomain( 'manggoes', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 80,
			'width'       => 280,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	register_nav_menus(
		array(
			'primary' => esc_html__( 'Navigasi Utama', 'manggoes' ),
			'footer'  => esc_html__( 'Navigasi Footer', 'manggoes' ),
		)
	);
}
add_action( 'after_setup_theme', 'manggoes_setup' );

/**
 * Resolve a theme asset URL safely.
 *
 * @param string $relative_path Path relative to theme assets/ directory.
 * @return string
 */
function manggoes_asset_url( $relative_path ) {
	return get_template_directory_uri() . '/assets/' . ltrim( (string) $relative_path, '/' );
}

/**
 * Resolve section anchor URLs cleanly on both front page and inner pages.
 *
 * @param string $fragment Anchor ID without leading hash.
 * @return string
 */
function manggoes_anchor_url( $fragment ) {
	$clean = sanitize_key( $fragment );
	if ( is_front_page() ) {
		return '#' . $clean;
	}
	return home_url( '/#' . $clean );
}

/**
 * Return editable contact & brand copy (synced with WP Admin -> Manggoes & Customizer).
 *
 * @param string $key Setting key.
 * @return string
 */
function manggoes_get_contact( $key ) {
	$settings = manggoes_get_settings();
	if ( 'hero_lead' === $key && isset( $settings['hero']['lead'] ) ) {
		return (string) $settings['hero']['lead'];
	}
	if ( isset( $settings['contact'][ $key ] ) && '' !== trim( (string) $settings['contact'][ $key ] ) ) {
		return (string) $settings['contact'][ $key ];
	}
	$defaults = manggoes_get_default_settings();
	if ( isset( $defaults['contact'][ $key ] ) ) {
		return (string) $defaults['contact'][ $key ];
	}
	return '';
}

/**
 * Keep WP Admin -> Manggoes option synced when user saves via Customizer.
 */
function manggoes_sync_customizer_to_options() {
	$settings = manggoes_get_settings();
	foreach ( array_keys( $settings['contact'] ) as $key ) {
		$mod = get_theme_mod( 'manggoes_' . $key, null );
		if ( null !== $mod && '' !== trim( (string) $mod ) ) {
			$settings['contact'][ $key ] = (string) $mod;
		}
	}
	$hero_lead_mod = get_theme_mod( 'manggoes_hero_lead', null );
	if ( null !== $hero_lead_mod && '' !== trim( (string) $hero_lead_mod ) ) {
		$settings['hero']['lead'] = (string) $hero_lead_mod;
	}
	update_option( MANGGOES_OPTION_KEY, $settings );
}
add_action( 'customize_save_after', 'manggoes_sync_customizer_to_options' );

/**
 * Enqueue Google Fonts, scoped Manggoes stylesheet, and vanilla JS engine.
 */
function manggoes_enqueue_assets() {
	wp_enqueue_style(
		'manggoes-fonts',
		'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap',
		array(),
		null
	);

	$css_path = get_template_directory() . '/assets/css/manggoes.css';
	$css_ver  = file_exists( $css_path ) ? (string) filemtime( $css_path ) : MANGGOES_THEME_VERSION;
	wp_enqueue_style(
		'manggoes-style',
		get_template_directory_uri() . '/assets/css/manggoes.css',
		array( 'manggoes-fonts' ),
		$css_ver
	);

	$js_path = get_template_directory() . '/assets/js/manggoes.js';
	$js_ver  = file_exists( $js_path ) ? (string) filemtime( $js_path ) : MANGGOES_THEME_VERSION;
	wp_enqueue_script(
		'manggoes-script',
		get_template_directory_uri() . '/assets/js/manggoes.js',
		array(),
		$js_ver,
		true
	);

	// Optional GA4 & Meta Pixel (strictly regex-validated IDs from WP Admin -> Manggoes).
	if ( ! is_admin() ) {
		$settings = manggoes_get_settings();
		$ga4_id   = isset( $settings['tracking']['ga4_id'] ) ? manggoes_sanitize_ga4_id( $settings['tracking']['ga4_id'] ) : '';
		if ( '' !== $ga4_id ) {
			wp_enqueue_script(
				'manggoes-ga4',
				'https://www.googletagmanager.com/gtag/js?id=' . rawurlencode( $ga4_id ),
				array(),
				null,
				false
			);
			$ga4_inline = 'window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag("js",new Date());gtag("config",' . wp_json_encode( $ga4_id ) . ');';
			wp_add_inline_script( 'manggoes-ga4', $ga4_inline );
		}

		$pixel_id = isset( $settings['tracking']['meta_pixel_id'] ) ? manggoes_sanitize_meta_pixel_id( $settings['tracking']['meta_pixel_id'] ) : '';
		if ( '' !== $pixel_id ) {
			wp_register_script( 'manggoes-meta-pixel', false, array(), MANGGOES_THEME_VERSION, false );
			wp_enqueue_script( 'manggoes-meta-pixel' );
			$pixel_inline = '!function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version="2.0";n.queue=[];t=b.createElement(e);t.async=!0;t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,document,"script","https://connect.facebook.net/en_US/fbevents.js");fbq("init",' . wp_json_encode( $pixel_id ) . ');fbq("track","PageView");';
			wp_add_inline_script( 'manggoes-meta-pixel', $pixel_inline );
		}
	}
}
add_action( 'wp_enqueue_scripts', 'manggoes_enqueue_assets' );

/**
 * Register Google Fonts preconnect resource hints via native WordPress filter.
 *
 * @param array  $urls          URLs to print for resource hints.
 * @param string $relation_type The relation type the URLs are printed for.
 * @return array
 */
function manggoes_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type ) {
		$urls[] = array(
			'href' => 'https://fonts.googleapis.com',
		);
		$urls[] = array(
			'href'        => 'https://fonts.gstatic.com',
			'crossorigin' => 'anonymous',
		);
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'manggoes_resource_hints', 10, 2 );

/**
 * Output LCP hero preload, fallback favicon, OpenGraph/Twitter social share tags,
 * and LocalBusiness JSON-LD schema (auto-yields when Yoast / Rank Math / AIOSEO is active).
 */
function manggoes_head_tags() {
	$settings = manggoes_get_settings();
	$hero_img = ! empty( $settings['hero']['slides'][0]['image'] )
		? manggoes_resolve_image_url( $settings['hero']['slides'][0]['image'] )
		: manggoes_asset_url( 'hero/hero-slide-1.webp' );

	if ( ! has_site_icon() ) {
		echo '<link rel="icon" type="image/webp" href="' . esc_url( manggoes_asset_url( 'logo/brandmark.webp' ) ) . '">' . "\n";
	}

	if ( is_front_page() ) {
		echo '<link rel="preload" as="image" href="' . esc_url( $hero_img ) . '" type="image/webp">' . "\n";
	}

	$has_seo_plugin = defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' );
	if ( ! $has_seo_plugin && is_front_page() ) {
		$og_title    = __( 'Manggoes: Premium Fresh Manggoes from Indramayu', 'manggoes' );
		$description = __( 'Manggoes menghadirkan mangga premium segar langsung dari petani Indramayu. Pilihan matang atau setengah matang sesuai request, garansi rasa & kualitas.', 'manggoes' );
		$site_url    = home_url( '/' );

		echo '<meta name="description" content="' . esc_attr( $description ) . '">' . "\n";
		echo '<meta property="og:type" content="' . esc_attr( 'website' ) . '">' . "\n";
		echo '<meta property="og:locale" content="' . esc_attr( 'id_ID' ) . '">' . "\n";
		echo '<meta property="og:site_name" content="' . esc_attr( get_bloginfo( 'name' ) ? get_bloginfo( 'name' ) : 'Manggoes' ) . '">' . "\n";
		echo '<meta property="og:title" content="' . esc_attr( $og_title ) . '">' . "\n";
		echo '<meta property="og:description" content="' . esc_attr( $description ) . '">' . "\n";
		echo '<meta property="og:url" content="' . esc_url( $site_url ) . '">' . "\n";
		echo '<meta property="og:image" content="' . esc_url( $hero_img ) . '">' . "\n";
		echo '<meta name="twitter:card" content="' . esc_attr( 'summary_large_image' ) . '">' . "\n";
		echo '<meta name="twitter:title" content="' . esc_attr( $og_title ) . '">' . "\n";
		echo '<meta name="twitter:description" content="' . esc_attr( $description ) . '">' . "\n";
		echo '<meta name="twitter:image" content="' . esc_url( $hero_img ) . '">' . "\n";

		if ( function_exists( 'wp_print_inline_script_tag' ) ) {
			$schema = array(
				'@context'    => 'https://schema.org',
				'@type'       => 'LocalBusiness',
				'name'        => 'Manggoes',
				'description' => $description,
				'url'         => $site_url,
				'image'       => $hero_img,
				'email'       => sanitize_email( $settings['contact']['email'] ),
				'address'     => array(
					'@type'           => 'PostalAddress',
					'streetAddress'   => $settings['contact']['address'],
					'addressLocality' => 'Indramayu',
					'addressRegion'   => 'Jawa Barat',
					'postalCode'      => '45212',
					'addressCountry'  => 'ID',
				),
				'sameAs'      => array_values(
					array_filter(
						array(
							$settings['contact']['instagram_url'],
							$settings['contact']['tiktok_url'],
						)
					)
				),
			);
			wp_print_inline_script_tag(
				wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ),
				array( 'type' => 'application/ld+json' )
			);
		}
	}
}
add_action( 'wp_head', 'manggoes_head_tags', 2 );

/**
 * Set clean default landing title when front page uses WordPress defaults.
 *
 * @param array $title_parts Document title parts.
 * @return array
 */
function manggoes_document_title_parts( $title_parts ) {
	if ( is_front_page() ) {
		$title_parts['title']   = 'Manggoes';
		$title_parts['tagline'] = 'Premium Fresh Manggoes from Indramayu';
	}
	return $title_parts;
}
add_filter( 'document_title_parts', 'manggoes_document_title_parts' );

/**
 * Register WordPress Customizer settings for Manggoes contact & brand links.
 *
 * @param WP_Customize_Manager $wp_customize Customizer manager instance.
 */
function manggoes_customize_register( $wp_customize ) {
	$wp_customize->add_section(
		'manggoes_brand_settings',
		array(
			'title'       => __( 'Manggoes — Kontak & Brand', 'manggoes' ),
			'description' => __( 'Ubah tautan WhatsApp, media sosial, alamat kebun, dan deskripsi utama tanpa menyentuh kode.', 'manggoes' ),
			'priority'    => 30,
		)
	);

	$fields = array(
		'whatsapp_url'     => array(
			'label'    => __( 'Link WhatsApp Pemesanan', 'manggoes' ),
			'default'  => 'https://wa.link/5esniw',
			'type'     => 'url',
			'sanitize' => 'esc_url_raw',
		),
		'whatsapp_display' => array(
			'label'    => __( 'Nomor WhatsApp (Tampilan Footer)', 'manggoes' ),
			'default'  => '+62 878 7482 3918 (WhatsApp)',
			'type'     => 'text',
			'sanitize' => 'sanitize_text_field',
		),
		'instagram_url'    => array(
			'label'    => __( 'URL Instagram', 'manggoes' ),
			'default'  => 'https://instagram.com/manggoes.co',
			'type'     => 'url',
			'sanitize' => 'esc_url_raw',
		),
		'instagram_handle' => array(
			'label'    => __( 'Handle Instagram', 'manggoes' ),
			'default'  => '@manggoes.co',
			'type'     => 'text',
			'sanitize' => 'sanitize_text_field',
		),
		'tiktok_url'       => array(
			'label'    => __( 'URL TikTok', 'manggoes' ),
			'default'  => 'https://tiktok.com/@manggoes.co',
			'type'     => 'url',
			'sanitize' => 'esc_url_raw',
		),
		'email'            => array(
			'label'    => __( 'Email Resmi', 'manggoes' ),
			'default'  => 'mangoes.co@gmail.com',
			'type'     => 'email',
			'sanitize' => 'sanitize_email',
		),
		'address'          => array(
			'label'    => __( 'Alamat Kebun', 'manggoes' ),
			'default'  => 'Jalan Kerukunan No.32/C, Lemakmekar, Indramayu, Jawa Barat - 45212',
			'type'     => 'textarea',
			'sanitize' => 'sanitize_textarea_field',
		),
		'hero_lead'        => array(
			'label'    => __( 'Subjudul Hero', 'manggoes' ),
			'default'  => 'Dipetik tangan langsung dari kebun petani Indramayu sesuai request kematanganmu. Manis alami, seleksi ketat, siap dinikmati di rumah.',
			'type'     => 'textarea',
			'sanitize' => 'sanitize_textarea_field',
		),
	);

	foreach ( $fields as $key => $config ) {
		$setting_id = 'manggoes_' . $key;
		$wp_customize->add_setting(
			$setting_id,
			array(
				'default'           => $config['default'],
				'sanitize_callback' => $config['sanitize'],
				'transport'         => 'refresh',
			)
		);

		$wp_customize->add_control(
			$setting_id,
			array(
				'label'   => $config['label'],
				'section' => 'manggoes_brand_settings',
				'type'    => $config['type'],
			)
		);
	}
}
add_action( 'customize_register', 'manggoes_customize_register' );
