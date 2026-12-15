# Manggoes WordPress Theme — Deployment Guide & Agentic AI Handoff

> **Status:** Production-Ready Standalone Classic WordPress Theme (`v1.2.0`)
> **Branch:** `wordpress-theme-ready` *(terpisah dari branch `main` yang tetap digunakan untuk deploy static Vercel)*
> **File Siap Upload ke WordPress:** `wordpress-theme/manggoes-wordpress-theme-ready.zip` (`~2.4 MB`)
> **Folder Tema Siap SFTP/SSH:** `wordpress-theme/manggoes/`

---

## 1. Ringkasan Singkat (TL;DR untuk Deployer & Agentic AI)

Branch **`wordpress-theme-ready`** berisi konversi lengkap landing page **Manggoes** (mangga segar premium Indramayu) menjadi **Standalone Custom Classic WordPress Theme** yang 100% *pixel-identical* dengan versi HTML/Vercel, ringan, aman, tanpa plugin builder berbayar, dan dilengkapi **Menu Khusus `Manggoes` di WP Admin** agar klien non-teknis dapat mengubah harga, stok, foto, cerita, testimoni, FAQ, kontak WhatsApp, dan tracking ID sendiri tanpa risiko merusak desain.

### Peta Folder Penting di Repo Ini
| Path | Fungsi | Dipakai Saat Deploy WP? |
| :--- | :--- | :--- |
| **`wordpress-theme/manggoes-wordpress-theme-ready.zip`** | **Paket tema WordPress final siap upload via WP Admin** (berisi folder root `manggoes/`). | **YA — Upload file ini!** |
| **`wordpress-theme/manggoes/`** | Folder tema yang sudah diekstrak (identik dengan isi ZIP). | **YA** — Jika deploy via SFTP/SSH/cPanel ke `wp-content/themes/manggoes/` |
| `scripts/build-wp-theme.mjs` | Script generator deterministik untuk membangun ulang tema & file ZIP. | Hanya saat development |
| `scripts/wp-theme-files/` | Sumber file PHP dinamis, WP Admin Panel (`inc/`), CSS/JS admin, & `template-parts/` dinamis. | Hanya saat development |
| `index.html`, `css/`, `js/`, `assets/` | Sumber asli landing page statis (tetap sama seperti branch `main`). | Tidak di-upload langsung |
| `wordpress/` | **LEGACY** — Ekspor potongan HTML lama untuk Astra + Elementor (`sections/*.html`). | **TIDAK — Jangan di-upload sebagai tema!** |

---

## 2. Apa Tipe WordPress-nya & Fitur Apa Saja di Dalamnya?

- **Tipe:** **Standalone Custom Classic Theme** (`Text Domain: manggoes`, `Prefix: manggoes_`, `CSS Scope: .mg`).
- **Tanpa Page Builder:** Tidak membutuhkan Elementor, Divi, WPBakery, ACF Pro, atau WooCommerce.

### Daftar Fitur Utama Tema (`v1.2.0`)
1. **Menu Khusus Klien di Sidebar WP Admin (`WP Admin → Manggoes` / `admin.php?page=manggoes-settings`)**
   Terbagi menjadi **4 tab visual** yang aman dan anti-rusak layout:
   - **Tab 1 — Harga & Varietas:**
     - Edit judul/subjudul bagian harga & banner info restock Instagram.
     - Edit 6 kartu default (`Gedong Gincu`, `Golek Madu`, `Harum Manis`, `Kiojay`, `Cengkir`, `Paket Borongan`): nama, deskripsi rasa, **Tier 1 (`1-5 kg`)**, **Tier 2 (`6-10 kg Hemat`)**, satuan (`/kg`), teks tombol, gaya tombol (`Hijau Utama` / `Outline`), **Link Tombol Khusus (opsional)**, dan **ganti foto produk via WordPress Media Library**.
     - **Toggle `Tampilkan`**: sembunyikan sementara varietas yang sedang tidak musim tanpa menghapus datanya.
     - **Naik/Turun urutan (`↑`/`↓`)**, hapus item, dan tombol **`+ Tambah Varietas Baru`**.
   - **Tab 2 — Hero, Cerita & Foto:**
     - Edit judul Hero (2 baris), deskripsi Hero, tombol CTA utama & sekunder, 2 poin keunggulan, strip kepercayaan (`100+ pelanggan...`).
     - Ganti **4 foto carousel Hero (rasio 1:1)** via WP Media Library (+ tombol `Default`).
     - Edit **Cerita Kami**: ganti foto kebun (rasio 4:5), judul cerita, kutipan utama, paragraf cerita (1 paragraf per baris), dan kalimat penutup.
   - **Tab 3 — Testimoni & FAQ:**
     - Edit judul/subjudul section, tambah/edit/hapus/urutkan kartu testimoni (nama, kota, inisial, bintang 1–5, opsi kartu hijau highlight).
     - Edit judul/subjudul section, tambah/edit/hapus/urutkan item FAQ akordeon.
   - **Tab 4 — Kontak, Footer & Tracking:**
     - Edit **Link WhatsApp Pemesanan Utama** (otomatis mengubah semua tombol CTA di navbar, sticky bar, drawer mobile, hero, semua kartu harga, closing banner, footer, & tombol WA melayang).
     - Edit nomor WA footer, Instagram URL & handle, TikTok URL, email, alamat kebun, banner penutup, tagline footer, dan teks hak cipta.
     - **Google Analytics 4 (`G-...`) & Meta Pixel ID (opsional):** divalidasi ketat dengan regex (tanpa injeksi raw `<script>`).
     - Tombol **Reset ke Default Awal** (dengan konfirmasi & CSRF nonce) untuk mengembalikan semua data ke versi bawaan.
2. **Integrasi Native WordPress Core**
   - **Custom Logo (`Appearance → Customize → Site Identity → Logo`)**: otomatis mengganti logo navbar/sticky bar/drawer bila diisi (fallback ke `assets/logo/logo-manggoes.webp`).
   - **Site Icon / Favicon (`Site Identity → Site Icon`)**: otomatis dipakai bila diisi (fallback ke `assets/logo/brandmark.webp`).
   - **WordPress Customizer Sync (`Appearance → Customize → Manggoes — Kontak & Brand`)**: sinkron dua arah dengan `WP Admin → Manggoes`.
   - **WP Admin Bar Offset**: sticky navbar & drawer mobile otomatis turun `32px` (desktop) / `46px` (mobile) saat admin login, sehingga tidak tertutup toolbar hitam WP Admin.
   - **Template Lengkap:** `front-page.php`, `index.php` (memakai `is_front_page()` — aman jika nanti membuat halaman `/blog/` terpisah), `page.php`, `single.php`, `404.php`, `header.php`, `footer.php`.
3. **SEO, Social Share & Performa Bawaan**
   - Otomatis mencetak `<meta name="description">`, **OpenGraph (`og:title`, `og:description`, `og:image`, `og:url`, `og:locale=id_ID`)**, **Twitter Card (`summary_large_image`)**, dan **JSON-LD `LocalBusiness` Schema** (menggunakan `wp_print_inline_script_tag`) agar link yang dibagikan di WhatsApp/Instagram muncul preview gambar & judul rapi.
   - **Auto-Yield ke Plugin SEO:** jika **Yoast SEO**, **Rank Math**, atau **All in One SEO** dipasang, tema otomatis menonaktifkan meta/OG/schema bawaan agar tidak terjadi duplikasi tag SEO.
   - LCP image preload untuk slide Hero pertama, `wp_resource_hints` preconnect untuk Google Fonts (`Plus Jakarta Sans`), cache-busting otomatis berbasis `filemtime()`.

---

## 3. Kebutuhan Server & WordPress (Prerequisites)

### Wajib (Minimum Requirements)
- **WordPress:** versi `6.4` atau lebih baru *(diuji pada WordPress terbaru / `6.7+`)*
- **PHP:** versi `8.0` atau lebih baru *(diuji pada PHP `8.3` dan `8.4` dengan `0` warning/notice)*
- **Database:** MySQL `5.7+` / MariaDB `10.4+` / SQLite *(tidak membuat tabel kustom; semua pengaturan disimpan rapi di 1 baris `wp_options` dengan key `manggoes_settings`)*
- **PHP Upload Limit:** `upload_max_filesize >= 8M` dan `post_max_size >= 8M` *(ukuran ZIP hanya `~2.4 MB`)*
- **SSL / HTTPS:** sangat disarankan aktif (Cloudflare / Let's Encrypt)
- **Plugin Wajib:** **TIDAK ADA (0 plugin wajib)**

### Pengaturan WordPress yang Disarankan Setelah Install
- `Settings → General`:
  - **Site Title:** `Manggoes`
  - **Tagline:** `Premium Fresh Manggoes from Indramayu`
  - **Site Language:** `Bahasa Indonesia`
  - **Timezone:** `Jakarta` (`UTC+7`)
- `Settings → Permalinks`: pilih **Post name** (`/%postname%/`)
- `Settings → Reading`: berfungsi langsung baik dengan default *"Your latest posts"* maupun *"A static page"*. *(Jika ingin membuat halaman blog terpisah nanti, buat page "Beranda" sebagai Homepage dan "Blog" sebagai Posts Page — keduanya sudah didukung penuh).*

### Plugin Opsional yang Direkomendasikan untuk Produksi
| Kategori | Rekomendasi | Catatan Kompatibilitas |
| :--- | :--- | :--- |
| **Caching / Speed** | LiteSpeed Cache *(jika hosting LiteSpeed)* atau WP Super Cache | `manggoes.css` & `manggoes.js` sudah memiliki `?ver=<filemtime>`. Jangan aktifkan "Remove Unused CSS" yang terlalu agresif tanpa mengecualikan `.mg*`. |
| **SEO (Opsional)** | Yoast SEO atau Rank Math | Tema otomatis mendeteksi `WPSEO_VERSION` / `RANK_MATH_VERSION` / `AIOSEO_VERSION` dan menonaktifkan OG/meta/JSON-LD bawaannya. |
| **Keamanan** | Wordfence Security atau Cloudflare WAF | Tema lolos standar `wp-guard` (nonce, capability `manage_options`, full escaping). |
| **Backup** | UpdraftPlus | Pastikan mem-backup database (`wp_options` berisi `manggoes_settings`) dan `wp-content/uploads/`. |
| **Image Format** | WebP support (bawaan WP `5.8+`) | Semua aset tema sudah berformat WebP terkompresi. |

---

## 4. Cara Deploy ke WordPress (Pilih Salah Satu)

### Opsi A — Upload via Dashboard WP Admin *(Termudah, < 1 Menit)*
1. Login ke WordPress Admin (`https://domain-anda.com/wp-admin/`).
2. Buka **Appearance → Themes → Add New Theme → Upload Theme**.
3. Pilih file **`wordpress-theme/manggoes-wordpress-theme-ready.zip`**.
4. Klik **Install Now**, lalu klik **Activate**.
5. Buka halaman utama website — landing page Manggoes langsung aktif 100% lengkap.
6. Buka menu **Manggoes** di sidebar kiri WP Admin untuk verifikasi atau menyesuaikan harga/link WA.

### Opsi B — Deploy via cPanel / SFTP / SSH
1. Upload seluruh folder **`wordpress-theme/manggoes/`** ke direktori server:
   `wp-content/themes/manggoes/`
2. Pastikan struktur file di server adalah `wp-content/themes/manggoes/style.css` *(bukan double folder `manggoes/manggoes/style.css`)*.
3. Login ke WP Admin → **Appearance → Themes** → klik **Activate** pada tema **Manggoes**.

### Opsi C — Deploy via WP-CLI
```bash
wp theme install wordpress-theme/manggoes-wordpress-theme-ready.zip --activate
```

### Cara Preview Lokal Tanpa MAMP / Docker (WordPress Playground CLI)
```bash
npx --yes @wp-playground/cli server \
  --port=9400 \
  --mount="$(pwd)/wordpress-theme/manggoes:/wordpress/wp-content/themes/manggoes" \
  --login
```
Lalu buka `http://127.0.0.1:9400/wp-admin/themes.php`, aktifkan **Manggoes**, dan buka menu **Manggoes** di sidebar kiri.

---

## 5. Checklist Verifikasi Pasca-Deploy (QA)

- [ ] Website terbuka di `https://domain-anda.com/` dengan status `HTTP 200` tanpa error PHP atau broken image.
- [ ] Slider 4 foto di Hero bisa digeser (desktop drag/klik panah + mobile touch swipe).
- [ ] Scroll ke bawah memunculkan Sticky Navbar & tombol WhatsApp melayang tanpa menumpuk konten.
- [ ] Menu mobile drawer (hamburger) terbuka & tertutup mulus di layar HP (`390px`).
- [ ] Akordeon FAQ bisa dibuka/tutup dengan benar.
- [ ] Masuk **WP Admin → Manggoes**, coba ubah 1 harga lalu klik **Simpan Perubahan** → pastikan harga di front-end langsung berubah (lalu kembalikan harga aslinya).
- [ ] Cek tombol **Ganti Foto** membuka WordPress Media Library tanpa error console.
- [ ] Klik salah satu tombol **Pesan Sekarang** / **Pesan Gedong Gincu** → memastikan mengarah ke link WhatsApp yang benar.
- [ ] Tes bagikan URL website ke WhatsApp atau Facebook Sharing Debugger untuk memastikan preview gambar & deskripsi (`og:image`, `og:title`) muncul rapi.
- [ ] Pastikan SSL (`https://`) aktif dan tidak ada *mixed content*.

---

## 6. Panduan Khusus untuk Agentic AI (AI Handoff & Operating Manual)

Jika kamu adalah **Agentic AI** yang diminta oleh user untuk melakukan deploy, modifikasi, audit, atau sinkronisasi tema WordPress ini, ikuti arsitektur dan aturan berikut dengan ketat:

### A. Single Source of Truth & Cara Rebuild
**JANGAN mengedit langsung file hasil generate di dalam `wordpress-theme/manggoes/`** kecuali kamu juga memperbarui sumbernya, karena `scripts/build-wp-theme.mjs` akan menimpa ulang folder tersebut saat build.

- **Untuk ubah CSS / JS / Section Statis (`Kenapa`, `Garansi`, `Cara Pesan`):**
  Edit di `css/{tokens,base,components,sections}.css`, `js/main.js`, atau `index.html`.
- **Untuk ubah Template Dinamis, Default Data, atau WP Admin Panel:**
  Edit di `scripts/wp-theme-files/`:
  - `scripts/wp-theme-files/inc/defaults.php` *(semua nilai default & helper `manggoes_get_settings()`, `manggoes_resolve_image_url()`, `manggoes_get_logo_url()`)*
  - `scripts/wp-theme-files/inc/admin-panel.php` *(UI & handler POST `admin_post_manggoes_save_settings` dan `admin_post_manggoes_reset_settings`)*
  - `scripts/wp-theme-files/assets/css/admin-panel.css` & `admin-panel.js`
  - `scripts/wp-theme-files/template-parts/section-{hero,strip,harga,cerita,testimoni,faq,kontak}.php`
- **Untuk ubah `functions.php`, `header.php`, `footer.php`, `index.php`, `page.php`, `single.php`, `404.php`, `style.css`:**
  Edit template generator di `scripts/build-wp-theme.mjs`.
- **Perintah Rebuild Deterministik (Wajib dijalankan setelah setiap edit):**
  ```bash
  node scripts/build-wp-theme.mjs
  ```
  Script ini otomatis:
  1. Menggabungkan `css/{tokens,base,components,sections}.css` + aturan kompatibilitas WP Admin Bar ke `wordpress-theme/manggoes/assets/css/manggoes.css`.
  2. Menyalin `js/main.js`, modul `inc/`, template dinamis, dan hanya 14 aset produksi aktif (tanpa file arsip/sampah `.DS_Store`).
  3. Mempertahankan `wordpress-theme/manggoes/screenshot.png` (`1200x900`).
  4. Membungkus ulang `wordpress-theme/manggoes-wordpress-theme-ready.zip`.

### B. Skema Data di Database (`wp_options`)
Tema hanya memakai satu option key: **`manggoes_settings`** (PHP serialized array):
```text
manggoes_settings
├── contact: { whatsapp_url, whatsapp_display, instagram_url, instagram_handle, tiktok_url, email, address }
├── closing: { title, desc, cta_text, footer_tagline, copyright }
├── tracking: { ga4_id, meta_pixel_id }
├── hero: { title_line_1, title_line_2, lead, cta_primary, cta_secondary, feature_1, feature_2, strip_number, strip_text, story_image, story_alt, story_title, story_quote, story_body, story_closing, slides[4]: { image, alt } }
├── pricing_section: { title, desc, restock_text, restock_cta }
├── varieties[]: { visible, name, flavor, image, image_alt, tier1_label, tier1_price, tier1_unit, tier2_label, tier2_price, tier2_unit, cta_text, cta_url, cta_style }
├── testimonials_section: { title, desc }
├── testimonials[]: { quote, name, city, initials, stars, highlight }
├── faq_section: { title, desc }
└── faqs[]: { question, answer }
```

### C. Invarian Keamanan & Kualitas (`wp-guard`) yang Wajib Dijaga
1. Setiap file `.php` wajib diawali `if ( ! defined( 'ABSPATH' ) ) { exit; }`.
2. Semua fungsi, handle enqueue, option key, dan Customizer setting wajib berawalan `manggoes_`.
3. Text domain i18n wajib literal `'manggoes'`.
4. Setiap handler POST wajib memeriksa `current_user_can( 'manage_options' )` dan `check_admin_referer(...)`, melakukan `wp_unslash()` + sanitasi ketat (`sanitize_text_field`, `esc_url_raw`, `sanitize_email`, `wp_kses`), dan redirect via `wp_safe_redirect()`.
5. Semua output wajib di-escape di titik render (`esc_html`, `esc_attr`, `esc_url`, `esc_textarea`, `wp_kses`). Jangan pernah mencetak raw `<script>` atau `<style>` di PHP (gunakan `wp_enqueue_script`, `wp_add_inline_script`, atau `wp_print_inline_script_tag`).
6. Jangan merusak namespace CSS `.mg` / prefix kelas `.mg-*` agar tampilan tetap terisolasi dari plugin WordPress mana pun.
7. Verifikasi cepat setelah perubahan:
   ```bash
   node scripts/build-wp-theme.mjs
   find wordpress-theme/manggoes -name '*.php' -print0 | xargs -0 -n1 php -l
   node scripts/check-copy-guard.mjs
   ```
