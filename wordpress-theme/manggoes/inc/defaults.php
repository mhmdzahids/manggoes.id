<?php
/**
 * Manggoes Theme Default Data & Settings Helpers
 *
 * Central source of defaults matching the production Manggoes editorial landing page.
 * All values can be customized by site administrators via WP Admin -> Manggoes.
 *
 * @package Manggoes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Option key storing all Manggoes editable settings.
 */
define( 'MANGGOES_OPTION_KEY', 'manggoes_settings' );

/**
 * Return the full default settings array.
 *
 * @return array
 */
function manggoes_get_default_settings() {
	return array(
		'contact'         => array(
			'whatsapp_url'     => 'https://wa.link/5esniw',
			'whatsapp_display' => '+62 878 7482 3918 (WhatsApp)',
			'instagram_url'    => 'https://instagram.com/manggoes.co',
			'instagram_handle' => '@manggoes.co',
			'tiktok_url'       => 'https://tiktok.com/@manggoes.co',
			'email'            => 'mangoes.co@gmail.com',
			'address'          => 'Jalan Kerukunan No.32/C, Lemakmekar, Indramayu, Jawa Barat - 45212',
		),
		'closing'         => array(
			'title'          => 'Siap merasakan mangga yang berbeda?',
			'desc'           => 'Mau pesan? DM atau klik link di bio. Kami tunggu ya! Dapatkan garansi 100% manis dan segar langsung dari kebun Indramayu.',
			'cta_text'       => 'Pesan via WhatsApp',
			'footer_tagline' => 'Premium Fresh Manggoes. From Indramayu, Fresh to your home. Menghadirkan manis alami pilihan nusantara dengan standar kurasi mutu tinggi langsung ke tanganmu.',
			'copyright'      => '2026 Manggoes. Seluruh hak cipta dilindungi undang-undang.',
		),
		'tracking'        => array(
			'ga4_id'        => '',
			'meta_pixel_id' => '',
		),
		'hero'            => array(
			'title_line_1'  => 'Premium Fresh',
			'title_line_2'  => 'Manggoes',
			'lead'          => 'Dipetik tangan langsung dari kebun petani Indramayu sesuai request kematanganmu. Manis alami, seleksi ketat, siap dinikmati di rumah.',
			'cta_primary'   => 'Pesan Sekarang',
			'cta_secondary' => 'Lihat Varietas',
			'feature_1'     => 'Request Kematangan',
			'feature_2'     => 'Garansi 100%',
			'strip_number'  => '100+ pelanggan',
			'strip_text'    => 'sudah mempercayakan mangganya ke Manggoes.',
			'story_image'   => 'images/approach-sorting.webp',
			'story_alt'     => 'Petani Mangga di Perkebunan Indramayu',
			'story_title'   => 'Dari kebun Indramayu, untuk mangga Indonesia.',
			'story_quote'   => 'Mimpi kami sederhana tapi besar: membuat mangga Indonesia dikenal, dibanggakan, dan dicari.',
			'story_body'    => "Manggoes dimulai dari satu pertanyaan sederhana: <em>kenapa mangga sebagus ini belum dikenal sebagaimana mestinya?</em>\nIndramayu sudah lama dikenal sebagai daerah mangga. Di sana, para petani merawat pohonnya bertahun-tahun, dengan tangan dan kesabaran. Waktu kami berbincang dengan petani di tahun 2026, kami melihat sendiri betapa besar potensinya. Para petani berkata bahwa mereka memiliki mimpi bisa menjual mangga yang mereka tanam untuk seluruh Indonesia.\nDari situ aku sadar, masalahnya bukan di mangganya. Mangganya sudah luar biasa. Yang masih kurang adalah jalan supaya mangga-mangga terbaik ini sampai ke tangan orang yang menghargainya, dengan cara yang adil untuk petani.\nMaka lahirlah Manggoes. Kami bekerja bersama petani mangga Indramayu, memilih buah satu per satu di waktu yang tepat, lalu mengantarkannya langsung ke pintu rumahmu. Kami tidak mengejar jumlah. Kami mengejar rasa, kepercayaan, dan hasil yang pantas untuk mereka yang menanamnya.",
			'story_closing' => 'Terima kasih sudah ikut menjadi bagian dari perjalanan ini.',
			'slides'        => array(
				array(
					'image' => 'hero/hero-slide-1.webp',
					'alt'   => 'Peti kayu mangga segar pilihan Manggoes dari Indramayu',
				),
				array(
					'image' => 'hero/hero-slide-2.webp',
					'alt'   => 'Aneka varietas mangga Indramayu dalam peti panen kayu',
				),
				array(
					'image' => 'hero/hero-slide-3.webp',
					'alt'   => 'Potongan mangga matang manis segar dari kebun Indramayu',
				),
				array(
					'image' => 'hero/hero-slide-4.webp',
					'alt'   => 'Sajian mangga Gedong Gincu dan Harum Manis segar Manggoes',
				),
			),
		),
		'pricing_section' => array(
			'title'        => 'Harga spesial, stok terbatas.',
			'desc'         => 'Stok dan harga bisa berubah sewaktu-waktu. Makin cepat pesan, makin pasti kebagian!',
			'restock_text' => 'Info restock kami umumkan lewat Instagram Story. Pantengin terus ya!',
			'restock_cta'  => 'Follow @manggoes.co',
		),
		'varieties'       => array(
			array(
				'visible'     => 1,
				'name'        => 'Gedong Gincu',
				'flavor'      => 'Daging oranye kemerahan, aroma harum semerbak, perpaduan manis kaya dengan kesegaran alami.',
				'image'       => 'images/variety-gedong-gincu.webp',
				'image_alt'   => 'Mangga Gedong Gincu Indramayu',
				'tier1_label' => '1-5 kg',
				'tier1_price' => 'Rp33.999',
				'tier1_unit'  => '/kg',
				'tier2_label' => '6-10 kg (Hemat)',
				'tier2_price' => 'Rp30.000',
				'tier2_unit'  => '/kg',
				'cta_text'    => 'Pesan Gedong Gincu',
				'cta_url'     => '',
				'cta_style'   => 'primary',
			),
			array(
				'visible'     => 1,
				'name'        => 'Golek Madu',
				'flavor'      => 'Bentuk lonjong anggun, manis semanis madu dengan sari buah melimpah di setiap gigitan.',
				'image'       => 'images/variety-golek-madu.webp',
				'image_alt'   => 'Mangga Golek Madu Indramayu',
				'tier1_label' => '1-5 kg',
				'tier1_price' => 'Rp30.000',
				'tier1_unit'  => '/kg',
				'tier2_label' => '6-10 kg (Hemat)',
				'tier2_price' => 'Rp27.999',
				'tier2_unit'  => '/kg',
				'cta_text'    => 'Pesan Golek Madu',
				'cta_url'     => '',
				'cta_style'   => 'primary',
			),
			array(
				'visible'     => 1,
				'name'        => 'Harum Manis',
				'flavor'      => 'Daging tebal butter-soft nyaris tanpa serat. Manis legit, bersih tanpa jejak rasa asam.',
				'image'       => 'images/variety-harum-manis.webp',
				'image_alt'   => 'Mangga Harum Manis Indramayu',
				'tier1_label' => '1-5 kg',
				'tier1_price' => 'Rp25.000',
				'tier1_unit'  => '/kg',
				'tier2_label' => '6-10 kg (Hemat)',
				'tier2_price' => 'Rp22.999',
				'tier2_unit'  => '/kg',
				'cta_text'    => 'Pesan Harum Manis',
				'cta_url'     => '',
				'cta_style'   => 'primary',
			),
			array(
				'visible'     => 1,
				'name'        => 'Kiojay',
				'flavor'      => 'Ukuran jumbo memuaskan. Daging buah super tebal, renyah manis dan sangat memanjakan lidah.',
				'image'       => 'images/variety-kiojay.webp',
				'image_alt'   => 'Mangga Kiojay Jumbo Indramayu',
				'tier1_label' => '1-5 kg',
				'tier1_price' => 'Rp30.000',
				'tier1_unit'  => '/kg',
				'tier2_label' => '6-10 kg (Hemat)',
				'tier2_price' => 'Rp27.999',
				'tier2_unit'  => '/kg',
				'cta_text'    => 'Pesan Kiojay',
				'cta_url'     => '',
				'cta_style'   => 'primary',
			),
			array(
				'visible'     => 1,
				'name'        => 'Cengkir',
				'flavor'      => 'Ikon khas tanah Indramayu. Tekstur serat padat dan renyah, rasa manis gurih yang unik dan khas.',
				'image'       => 'images/variety-cengkir.webp',
				'image_alt'   => 'Mangga Cengkir Khas Indramayu',
				'tier1_label' => '1-5 kg',
				'tier1_price' => 'Rp25.000',
				'tier1_unit'  => '/kg',
				'tier2_label' => '6-10 kg (Hemat)',
				'tier2_price' => 'Rp22.999',
				'tier2_unit'  => '/kg',
				'cta_text'    => 'Pesan Cengkir',
				'cta_url'     => '',
				'cta_style'   => 'primary',
			),
			array(
				'visible'     => 1,
				'name'        => 'Paket Borongan',
				'flavor'      => 'Kebutuhan keluarga besar, hampers kantor, hotel, katering, atau reseller toko buah.',
				'image'       => 'images/packaging-mockup.webp',
				'image_alt'   => 'Paket Borongan Mangga Manggoes Indramayu',
				'tier1_label' => '10-50 kg',
				'tier1_price' => 'Harga Grosir',
				'tier1_unit'  => '',
				'tier2_label' => '> 50 kg',
				'tier2_price' => 'Direct Kebun',
				'tier2_unit'  => '',
				'cta_text'    => 'Tanya Harga Borongan',
				'cta_url'     => '',
				'cta_style'   => 'outlined-cream',
			),
		),
		'testimonials_section' => array(
			'title' => 'Dipercaya 100+ pelanggan.',
			'desc'  => 'Ini kata mereka yang sudah mencicipi manisnya mangga segar pohon dari Manggoes.',
		),
		'testimonials'    => array(
			array(
				'quote'     => 'Wangi Gedong Gincu-nya langsung terasa begitu dibuka, bahkan semerbak sampai satu ruangan. Daging buahnya lembut, rasanya manis pas dan nggak bikin enek. Anak-anak di rumah juga langsung suka sampai rebutan!',
				'name'      => 'Budi Santoso',
				'city'      => 'Jakarta Selatan',
				'initials'  => 'BS',
				'stars'     => 5,
				'highlight' => 0,
			),
			array(
				'quote'     => 'Awalnya sempat khawatir beli mangga online karena takut rusak selama pengiriman. Tapi ternyata packing-nya rapi dan aman, sampai rumah juga dalam kondisi bagus lewat Paxel. Harum Manisnya pun manis, legit, dan rasanya enak banget!',
				'name'      => 'Rina Marlina',
				'city'      => 'Bandung',
				'initials'  => 'RM',
				'stars'     => 5,
				'highlight' => 1,
			),
			array(
				'quote'     => 'Saya pesan mangga varietas Kiojay dan Cengkir untuk oleh-oleh teman-teman kantor. Ternyata semuanya suka, bahkan banyak yang tanya beli di mana. Kualitas buahnya bagus dan sesuai harapan. Puas banget dengan pesanannya!',
				'name'      => 'Dimas Pratama',
				'city'      => 'Surabaya',
				'initials'  => 'DP',
				'stars'     => 5,
				'highlight' => 0,
			),
		),
		'faq_section'     => array(
			'title' => 'Pertanyaan yang sering ditanyakan',
			'desc'  => 'Semua hal yang perlu kamu ketahui tentang kualitas mangga, pengiriman, dan layanan kami.',
		),
		'faqs'            => array(
			array(
				'question' => 'Kirim ke mana saja?',
				'answer'   => 'Bekerjasama dengan Paxel, Manggoes telah mengirim mangga segar mulai dari area Jabodetabek hingga kota-kota di Indonesia bagian Timur dengan pengemasan aman.',
			),
			array(
				'question' => 'Kapan restock?',
				'answer'   => 'Info restock dan jadwal petik kebun selalu kami umumkan secara real-time lewat Instagram Story di <strong>@manggoes.co</strong>, jadi pastikan kamu pantengin terus ya!',
			),
			array(
				'question' => 'Bisa pesan lebih dari 10 kg?',
				'answer'   => 'Bisa sekali! Kami melayani pesanan partai besar (B2B), hampers kantor, katering, maupun reseller. Hubungi tim kami via WhatsApp untuk membicarakan harga spesial terbaiknya.',
			),
			array(
				'question' => 'Bingung pilih varietas atau request kematangan?',
				'answer'   => 'Langsung chat WhatsApp kami saja. Ceritakan selera kesukaanmu (apakah suka yang manis legit lembut, manis beraroma harum semerbak, atau yang manis segar), nanti kami bantu pilihkan yang paling cocok. Kamu juga bebas request tingkat kematangan buah, mau yang matang siap santap ataupun setengah matang sesuai keinginanmu.',
			),
			array(
				'question' => 'Bagaimana cara bayarnya?',
				'answer'   => 'Pembayaran sangat praktis dan fleksibel, bisa melalui transfer antarbank (BCA, Mandiri, BNI, BRI), berbagai e-wallet (GoPay, OVO, Dana), atau instan scan QRIS resmi.',
			),
		),
	);
}

/**
 * Retrieve merged settings (saved DB values layered safely over defaults).
 *
 * @return array
 */
function manggoes_get_settings() {
	$defaults = manggoes_get_default_settings();
	$saved    = get_option( MANGGOES_OPTION_KEY, array() );

	if ( ! is_array( $saved ) || empty( $saved ) ) {
		return $defaults;
	}

	$merged                         = $defaults;
	$merged['contact']              = wp_parse_args( isset( $saved['contact'] ) && is_array( $saved['contact'] ) ? $saved['contact'] : array(), $defaults['contact'] );
	$merged['closing']              = wp_parse_args( isset( $saved['closing'] ) && is_array( $saved['closing'] ) ? $saved['closing'] : array(), $defaults['closing'] );
	$merged['tracking']             = wp_parse_args( isset( $saved['tracking'] ) && is_array( $saved['tracking'] ) ? $saved['tracking'] : array(), $defaults['tracking'] );
	$merged['hero']                 = wp_parse_args( isset( $saved['hero'] ) && is_array( $saved['hero'] ) ? $saved['hero'] : array(), $defaults['hero'] );
	$merged['pricing_section']      = wp_parse_args( isset( $saved['pricing_section'] ) && is_array( $saved['pricing_section'] ) ? $saved['pricing_section'] : array(), $defaults['pricing_section'] );
	$merged['testimonials_section'] = wp_parse_args( isset( $saved['testimonials_section'] ) && is_array( $saved['testimonials_section'] ) ? $saved['testimonials_section'] : array(), $defaults['testimonials_section'] );
	$merged['faq_section']          = wp_parse_args( isset( $saved['faq_section'] ) && is_array( $saved['faq_section'] ) ? $saved['faq_section'] : array(), $defaults['faq_section'] );

	if ( isset( $saved['hero']['slides'] ) && is_array( $saved['hero']['slides'] ) && ! empty( $saved['hero']['slides'] ) ) {
		$merged['hero']['slides'] = array_values( $saved['hero']['slides'] );
	}

	if ( isset( $saved['varieties'] ) && is_array( $saved['varieties'] ) && ! empty( $saved['varieties'] ) ) {
		$merged['varieties'] = array_values( $saved['varieties'] );
	}

	if ( isset( $saved['testimonials'] ) && is_array( $saved['testimonials'] ) && ! empty( $saved['testimonials'] ) ) {
		$merged['testimonials'] = array_values( $saved['testimonials'] );
	}

	if ( isset( $saved['faqs'] ) && is_array( $saved['faqs'] ) && ! empty( $saved['faqs'] ) ) {
		$merged['faqs'] = array_values( $saved['faqs'] );
	}

	return $merged;
}

/**
 * Resolve either a full WordPress Media URL or a relative theme asset path.
 *
 * @param string $value Relative asset path (e.g. 'images/foo.webp') or absolute http(s) URL.
 * @return string
 */
function manggoes_resolve_image_url( $value ) {
	$value = trim( (string) $value );
	if ( '' === $value ) {
		return manggoes_asset_url( 'images/packaging-mockup.webp' );
	}
	if ( preg_match( '#^https?://#i', $value ) ) {
		return $value;
	}
	return manggoes_asset_url( $value );
}

/**
 * Resolve the navbar/header logo URL, honoring WordPress Site Identity Custom Logo if set.
 *
 * @param string $variant 'dark' for light backgrounds, 'light' for dark footer background.
 * @return string
 */
function manggoes_get_logo_url( $variant = 'dark' ) {
	if ( 'dark' === $variant && function_exists( 'has_custom_logo' ) && has_custom_logo() ) {
		$custom_logo_id = get_theme_mod( 'custom_logo' );
		$logo_src       = wp_get_attachment_image_url( $custom_logo_id, 'full' );
		if ( $logo_src ) {
			return $logo_src;
		}
	}
	return 'light' === $variant
		? manggoes_asset_url( 'logo/logo-manggoes-light.webp' )
		: manggoes_asset_url( 'logo/logo-manggoes.webp' );
}
