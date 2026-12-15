/**
 * Standalone Classic WordPress Theme Builder for Manggoes
 *
 * Reads the live HTML/CSS/JS/assets source of truth in this repo and builds
 * an installable, zero-bloat, wp-guard compliant Classic WordPress Theme at:
 *   /wordpress-theme/manggoes/
 * and packages:
 *   /wordpress-theme/manggoes-theme.zip
 *
 * Usage:
 *   node scripts/build-wp-theme.mjs
 */

import { execFileSync } from 'node:child_process';
import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);
const rootDir = path.resolve(__dirname, '..');

const outBaseDir = path.join(rootDir, 'wordpress-theme');
const themeDir = path.join(outBaseDir, 'manggoes');
const themeIncDir = path.join(themeDir, 'inc');
const templatePartsDir = path.join(themeDir, 'template-parts');
const wpThemeSrcDir = path.join(rootDir, 'scripts', 'wp-theme-files');
const themeAssetsDir = path.join(themeDir, 'assets');
const themeCssDir = path.join(themeAssetsDir, 'css');
const themeJsDir = path.join(themeAssetsDir, 'js');
const zipOutputPath = path.join(outBaseDir, 'manggoes-wordpress-theme-ready.zip');
const legacyZipPath = path.join(outBaseDir, 'manggoes-theme.zip');

console.log('--- Manggoes Standalone WordPress Theme Builder ---');

// 1. Prepare clean output directory (preserve screenshot.png if already generated and source missing)
let preservedScreenshot = null;
const existingScreenshot = path.join(themeDir, 'screenshot.png');
if (fs.existsSync(existingScreenshot)) {
  preservedScreenshot = fs.readFileSync(existingScreenshot);
}

fs.mkdirSync(themeDir, { recursive: true });
for (const entry of fs.readdirSync(themeDir)) {
  if (entry === 'screenshot.png') continue;
  fs.rmSync(path.join(themeDir, entry), { recursive: true, force: true });
}
fs.mkdirSync(themeIncDir, { recursive: true });
fs.mkdirSync(templatePartsDir, { recursive: true });
fs.mkdirSync(themeCssDir, { recursive: true });
fs.mkdirSync(themeJsDir, { recursive: true });

if (preservedScreenshot) {
  fs.writeFileSync(existingScreenshot, preservedScreenshot);
}

// 2. Read source of truth
const indexHtml = fs.readFileSync(path.join(rootDir, 'index.html'), 'utf8');

function extractTagBlock(html, startPattern, endTag) {
  const match = html.match(startPattern);
  if (!match) return null;
  const startIndex = match.index;
  const endIndex = html.indexOf(endTag, startIndex);
  if (endIndex === -1) return null;
  return html.substring(startIndex, endIndex + endTag.length);
}

// Helper: transform static HTML block into escaped WP PHP template markup
const referencedAssets = new Set();

function convertStaticHtmlToWpPhp(html, options = {}) {
  const { isHeaderFragment = false } = options;
  let out = html;

  // Replace relative assets/... references with esc_url( manggoes_asset_url( '...' ) )
  out = out.replace(
    /(src|href)=["'](?:\.\.\/)?assets\/([^"']+)["']/g,
    (match, attr, relPath) => {
      referencedAssets.add(relPath);
      return `${attr}="<?php echo esc_url( manggoes_asset_url( '${relPath}' ) ); ?>"`;
    }
  );

  // Replace WhatsApp CTA link with Customizer-backed escaped URL
  out = out.replace(
    /href=["']https:\/\/wa\.link\/5esniw["']/g,
    `href="<?php echo esc_url( manggoes_get_contact( 'whatsapp_url' ) ); ?>"`
  );

  // Replace Instagram URL with Customizer-backed escaped URL
  out = out.replace(
    /href=["']https:\/\/instagram\.com\/manggoes\.co["']/g,
    `href="<?php echo esc_url( manggoes_get_contact( 'instagram_url' ) ); ?>"`
  );

  // Replace TikTok URL with Customizer-backed escaped URL
  out = out.replace(
    /href=["']https:\/\/tiktok\.com\/@manggoes\.co["']/g,
    `href="<?php echo esc_url( manggoes_get_contact( 'tiktok_url' ) ); ?>"`
  );

  // Replace mailto email & label
  out = out.replace(
    /href=["']mailto:mangoes\.co@gmail\.com["']([^>]*)>mangoes\.co@gmail\.com<\/a>/g,
    `href="<?php echo esc_url( 'mailto:' . sanitize_email( manggoes_get_contact( 'email' ) ) ); ?>"$1><?php echo esc_html( manggoes_get_contact( 'email' ) ); ?></a>`
  );

  // Replace footer contact display text (address, WhatsApp display, IG handle)
  out = out.replace(
    /<span>Jalan Kerukunan No\.32\/C, Lemakmekar, Indramayu, Jawa Barat - 45212<\/span>/g,
    `<span><?php echo esc_html( manggoes_get_contact( 'address' ) ); ?></span>`
  );
  out = out.replace(
    />\s*\+62 878 7482 3918 \(WhatsApp\)\s*<\/a>/g,
    `><?php echo esc_html( manggoes_get_contact( 'whatsapp_display' ) ); ?></a>`
  );
  out = out.replace(
    /style="color: inherit;">@manggoes\.co<\/a>/g,
    `style="color: inherit;"><?php echo esc_html( manggoes_get_contact( 'instagram_handle' ) ); ?></a>`
  );

  // Replace Hero lead copy with Customizer-backed escaped text
  out = out.replace(
    /(<p class="mg-hero__lead">\s*)Dipetik tangan langsung dari kebun petani Indramayu sesuai request kematanganmu\. Manis alami, seleksi ketat, siap dinikmati di rumah\.(\s*<\/p>)/g,
    `$1<?php echo esc_html( manggoes_get_contact( 'hero_lead' ) ); ?>$2`
  );

  // On header/nav fragments, anchor links should work from inner pages too
  if (isHeaderFragment) {
    out = out.replace(
      /href=["']#([a-z0-9-]+)["']/g,
      `href="<?php echo esc_url( manggoes_anchor_url( '$1' ) ); ?>"`
    );
  }

  return out;
}

// Ensure favicon, logos, & LCP preload image are included in copied assets
referencedAssets.add('logo/brandmark.webp');
referencedAssets.add('logo/logo-manggoes.webp');
referencedAssets.add('logo/logo-manggoes-light.webp');
referencedAssets.add('hero/hero-slide-1.webp');

// 3. Build concatenated CSS (exact load order + WP admin-bar & inner-page polish)
const cssFiles = ['tokens.css', 'base.css', 'components.css', 'sections.css'];
let concatenatedCss = `/* ==========================================================================
   Manggoes Standalone WordPress Theme Stylesheet
   Compiled from: tokens.css, base.css, components.css, sections.css
   ========================================================================== */\n\n`;

for (const name of cssFiles) {
  const fullPath = path.join(rootDir, 'css', name);
  const content = fs.readFileSync(fullPath, 'utf8');
  concatenatedCss += `/* --- Source: css/${name} --- */\n${content}\n\n`;
}

// Rewrite any relative CSS url(...) references if ever added in future
concatenatedCss = concatenatedCss.replace(
  /url\(\s*['"]?(?:\.\.\/)?assets\/([^'")]+)['"]?\s*\)/g,
  (match, relPath) => {
    referencedAssets.add(relPath);
    return `url('../${relPath}')`;
  }
);

concatenatedCss += `/* ==========================================================================
   WordPress Theme Integration (Admin Bar Offset & Inner WP Pages)
   Zero visual impact on logged-out front-page visitors.
   ========================================================================== */

body.admin-bar .mg-sticky-bar {
  top: 48px;
}

body.admin-bar .mg-drawer {
  top: 32px;
}

@media screen and (max-width: 782px) {
  body.admin-bar .mg-sticky-bar {
    top: 62px;
  }

  body.admin-bar .mg-drawer {
    top: 46px;
  }
}

.mg-wp-singular {
  padding-top: 40px;
  padding-bottom: 80px;
}

.mg-wp-article {
  max-width: 780px;
  margin: 0 auto;
  background: var(--mg-surface);
  border: 1px solid var(--mg-line);
  border-radius: var(--mg-r-card);
  padding: clamp(28px, 4vw, 52px);
}

.mg-wp-article__title {
  font-size: clamp(1.75rem, 3.2vw, 2.5rem);
  color: var(--mg-green-700);
  margin-bottom: 24px;
}

.mg-wp-article__content > * + * {
  margin-top: 16px;
}

.mg-wp-article__content a {
  color: var(--mg-green-700);
  text-decoration: underline;
  text-underline-offset: 3px;
}
`;

fs.writeFileSync(path.join(themeCssDir, 'manggoes.css'), concatenatedCss, 'utf8');
console.log(`✓ Compiled assets/css/manggoes.css (${Math.round(concatenatedCss.length / 1024)} KB)`);

// 4. Copy JS engine
const jsSrc = fs.readFileSync(path.join(rootDir, 'js', 'main.js'), 'utf8');
fs.writeFileSync(path.join(themeJsDir, 'manggoes.js'), jsSrc, 'utf8');
console.log(`✓ Copied assets/js/manggoes.js (${Math.round(jsSrc.length / 1024)} KB)`);

// 5. Extract all HTML blocks cleanly from index.html
const skipLinkBlock = extractTagBlock(indexHtml, /<a\s+href=["']#atas["']\s+class=["']mg-skip-link["']/i, '</a>');
const stickyBarBlock = extractTagBlock(indexHtml, /<div\s+class=["']mg-sticky-bar["']/i, '</div>\n    </div>');
const drawerBlock = extractTagBlock(indexHtml, /<div\s+id=["']mg-mobile-nav["']/i, '</div>\n    </div>');
const topNavBlock = extractTagBlock(indexHtml, /<header\s+class=["']mg-nav["']/i, '</header>');
const floatingWaBlock = extractTagBlock(
  indexHtml,
  /<a\s+href=["']https:\/\/wa\.link\/5esniw["'][^>]*class=["']mg-floating-wa["']/i,
  '</a>'
);

const sectionsSpec = [
  { slug: 'section-hero', start: /<section[^>]*id=["']atas["']/i, headerNav: true },
  { slug: 'section-strip', start: /<section[^>]*class=["'][^"']*mg-strip[^"']*["']/i },
  { slug: 'section-kenapa', start: /<section[^>]*id=["']kenapa["']/i },
  { slug: 'section-harga', start: /<section[^>]*id=["']harga["']/i },
  { slug: 'section-cerita', start: /<section[^>]*id=["']cerita["']/i },
  { slug: 'section-garansi', start: /<section[^>]*id=["']garansi["']/i },
  { slug: 'section-testimoni', start: /<section[^>]*id=["']testimoni["']/i },
  { slug: 'section-cara-pesan', start: /<section[^>]*id=["']cara-pesan["']/i },
  { slug: 'section-faq', start: /<section[^>]*id=["']faq["']/i },
  { slug: 'section-kontak', start: /<section[^>]*id=["']kontak["']/i, headerNav: true }
];

for (const sec of sectionsSpec) {
  const raw = extractTagBlock(indexHtml, sec.start, '</section>');
  if (!raw) {
    throw new Error(`Failed to extract section: ${sec.slug}`);
  }
  // Always run asset discovery across index.html even when section has a dynamic PHP override
  const phpBody = convertStaticHtmlToWpPhp(raw, { isHeaderFragment: Boolean(sec.headerNav) });
  const dynamicOverridePath = path.join(wpThemeSrcDir, 'template-parts', `${sec.slug}.php`);
  if (fs.existsSync(dynamicOverridePath)) {
    fs.copyFileSync(dynamicOverridePath, path.join(templatePartsDir, `${sec.slug}.php`));
    console.log(`✓ Installed dynamic template-parts/${sec.slug}.php`);
    continue;
  }
  const fileContent = `<?php
/**
 * Template Part: ${sec.slug}
 *
 * @package Manggoes
 */

if ( ! defined( 'ABSPATH' ) ) {
\texit;
}
?>
${phpBody}
`;
  fs.writeFileSync(path.join(templatePartsDir, `${sec.slug}.php`), fileContent, 'utf8');
  console.log(`✓ Generated template-parts/${sec.slug}.php`);
}

// Copy dedicated WP Admin Panel modules & admin assets
for (const incFile of ['defaults.php', 'admin-panel.php']) {
  fs.copyFileSync(
    path.join(wpThemeSrcDir, 'inc', incFile),
    path.join(themeIncDir, incFile)
  );
  console.log(`✓ Installed inc/${incFile}`);
}
fs.copyFileSync(
  path.join(wpThemeSrcDir, 'assets', 'css', 'admin-panel.css'),
  path.join(themeCssDir, 'admin-panel.css')
);
fs.copyFileSync(
  path.join(wpThemeSrcDir, 'assets', 'js', 'admin-panel.js'),
  path.join(themeJsDir, 'admin-panel.js')
);
console.log('✓ Installed admin-panel.css & admin-panel.js');

// Generate template-parts/landing-content.php
const convertedFloatingWa = convertStaticHtmlToWpPhp(floatingWaBlock || '');
const landingContentPhp = `<?php
/**
 * Full Manggoes Landing Page Composition
 *
 * @package Manggoes
 */

if ( ! defined( 'ABSPATH' ) ) {
\texit;
}
?>
<main id="mg-main">
\t<?php
\tget_template_part( 'template-parts/section', 'hero' );
\tget_template_part( 'template-parts/section', 'strip' );
\tget_template_part( 'template-parts/section', 'kenapa' );
\tget_template_part( 'template-parts/section', 'harga' );
\tget_template_part( 'template-parts/section', 'cerita' );
\tget_template_part( 'template-parts/section', 'garansi' );
\tget_template_part( 'template-parts/section', 'testimoni' );
\tget_template_part( 'template-parts/section', 'cara-pesan' );
\tget_template_part( 'template-parts/section', 'faq' );
\tget_template_part( 'template-parts/section', 'kontak' );
\t?>
</main>

<!-- Floating Action: WhatsApp Direct Button -->
${convertedFloatingWa}
`;
fs.writeFileSync(path.join(templatePartsDir, 'landing-content.php'), landingContentPhp, 'utf8');

// Generate template-parts/inner-nav.php for inner WP pages, posts & 404
let convertedTopNav = convertStaticHtmlToWpPhp(topNavBlock || '', { isHeaderFragment: true });
convertedTopNav = convertedTopNav.replace(
  /esc_url\(\s*manggoes_asset_url\(\s*'logo\/logo-manggoes\.webp'\s*\)\s*\)/g,
  `esc_url( manggoes_get_logo_url( 'dark' ) )`
);
const innerNavPhp = `<?php
/**
 * Top Navigation Bar for Inner WordPress Pages, Posts & 404
 *
 * @package Manggoes
 */

if ( ! defined( 'ABSPATH' ) ) {
\texit;
}
?>
<div class="mg-container" style="padding-top: 16px;">
\t${convertedTopNav}
</div>
`;
fs.writeFileSync(path.join(templatePartsDir, 'inner-nav.php'), innerNavPhp, 'utf8');

// 6. Write style.css (Official WordPress Theme Header)
const styleCss = `/*
Theme Name: Manggoes
Theme URI: https://manggoes.id
Author: Manggoes
Author URI: https://manggoes.id
Description: Custom Classic WordPress Theme untuk Manggoes — mangga premium segar langsung dari kebun petani Indramayu. Ringan, tanpa page-builder bloat, 100% pixel-identical, dilengkapi WordPress Customizer untuk link WhatsApp, media sosial, alamat kebun, dan teks hero.
Version: 1.2.0
Requires at least: 6.4
Tested up to: 6.7
Requires PHP: 8.0
License: GNU General Public License v2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html
Text Domain: manggoes
Tags: custom-logo, custom-menu, featured-images, one-column, food-and-drink
*/

/* Styles are enqueued cleanly via functions.php from assets/css/manggoes.css */
`;
fs.writeFileSync(path.join(themeDir, 'style.css'), styleCss, 'utf8');

// 7. Write functions.php (strict wp-guard compliant)
const functionsPhp = `<?php
/**
 * Manggoes Theme Functions and Definitions
 *
 * @package Manggoes
 */

if ( ! defined( 'ABSPATH' ) ) {
\texit;
}

define( 'MANGGOES_THEME_VERSION', '1.2.0' );

require_once get_template_directory() . '/inc/defaults.php';
require_once get_template_directory() . '/inc/admin-panel.php';

/**
 * Sets up theme defaults and registers support for WordPress features.
 */
function manggoes_setup() {
\tload_theme_textdomain( 'manggoes', get_template_directory() . '/languages' );

\tadd_theme_support( 'title-tag' );
\tadd_theme_support( 'post-thumbnails' );
\tadd_theme_support(
\t\t'custom-logo',
\t\tarray(
\t\t\t'height'      => 80,
\t\t\t'width'       => 280,
\t\t\t'flex-height' => true,
\t\t\t'flex-width'  => true,
\t\t)
\t);
\tadd_theme_support(
\t\t'html5',
\t\tarray(
\t\t\t'search-form',
\t\t\t'comment-form',
\t\t\t'comment-list',
\t\t\t'gallery',
\t\t\t'caption',
\t\t\t'style',
\t\t\t'script',
\t\t)
\t);

\tregister_nav_menus(
\t\tarray(
\t\t\t'primary' => esc_html__( 'Navigasi Utama', 'manggoes' ),
\t\t\t'footer'  => esc_html__( 'Navigasi Footer', 'manggoes' ),
\t\t)
\t);
}
add_action( 'after_setup_theme', 'manggoes_setup' );

/**
 * Resolve a theme asset URL safely.
 *
 * @param string $relative_path Path relative to theme assets/ directory.
 * @return string
 */
function manggoes_asset_url( $relative_path ) {
\treturn get_template_directory_uri() . '/assets/' . ltrim( (string) $relative_path, '/' );
}

/**
 * Resolve section anchor URLs cleanly on both front page and inner pages.
 *
 * @param string $fragment Anchor ID without leading hash.
 * @return string
 */
function manggoes_anchor_url( $fragment ) {
\t$clean = sanitize_key( $fragment );
\tif ( is_front_page() ) {
\t\treturn '#' . $clean;
\t}
\treturn home_url( '/#' . $clean );
}

/**
 * Return editable contact & brand copy (synced with WP Admin -> Manggoes & Customizer).
 *
 * @param string $key Setting key.
 * @return string
 */
function manggoes_get_contact( $key ) {
\t$settings = manggoes_get_settings();
\tif ( 'hero_lead' === $key && isset( $settings['hero']['lead'] ) ) {
\t\treturn (string) $settings['hero']['lead'];
\t}
\tif ( isset( $settings['contact'][ $key ] ) && '' !== trim( (string) $settings['contact'][ $key ] ) ) {
\t\treturn (string) $settings['contact'][ $key ];
\t}
\t$defaults = manggoes_get_default_settings();
\tif ( isset( $defaults['contact'][ $key ] ) ) {
\t\treturn (string) $defaults['contact'][ $key ];
\t}
\treturn '';
}

/**
 * Keep WP Admin -> Manggoes option synced when user saves via Customizer.
 */
function manggoes_sync_customizer_to_options() {
\t$settings = manggoes_get_settings();
\tforeach ( array_keys( $settings['contact'] ) as $key ) {
\t\t$mod = get_theme_mod( 'manggoes_' . $key, null );
\t\tif ( null !== $mod && '' !== trim( (string) $mod ) ) {
\t\t\t$settings['contact'][ $key ] = (string) $mod;
\t\t}
\t}
\t$hero_lead_mod = get_theme_mod( 'manggoes_hero_lead', null );
\tif ( null !== $hero_lead_mod && '' !== trim( (string) $hero_lead_mod ) ) {
\t\t$settings['hero']['lead'] = (string) $hero_lead_mod;
\t}
\tupdate_option( MANGGOES_OPTION_KEY, $settings );
}
add_action( 'customize_save_after', 'manggoes_sync_customizer_to_options' );

/**
 * Enqueue Google Fonts, scoped Manggoes stylesheet, and vanilla JS engine.
 */
function manggoes_enqueue_assets() {
\twp_enqueue_style(
\t\t'manggoes-fonts',
\t\t'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap',
\t\tarray(),
\t\tnull
\t);

\t$css_path = get_template_directory() . '/assets/css/manggoes.css';
\t$css_ver  = file_exists( $css_path ) ? (string) filemtime( $css_path ) : MANGGOES_THEME_VERSION;
\twp_enqueue_style(
\t\t'manggoes-style',
\t\tget_template_directory_uri() . '/assets/css/manggoes.css',
\t\tarray( 'manggoes-fonts' ),
\t\t$css_ver
\t);

\t$js_path = get_template_directory() . '/assets/js/manggoes.js';
\t$js_ver  = file_exists( $js_path ) ? (string) filemtime( $js_path ) : MANGGOES_THEME_VERSION;
\twp_enqueue_script(
\t\t'manggoes-script',
\t\tget_template_directory_uri() . '/assets/js/manggoes.js',
\t\tarray(),
\t\t$js_ver,
\t\ttrue
\t);

\t// Optional GA4 & Meta Pixel (strictly regex-validated IDs from WP Admin -> Manggoes).
\tif ( ! is_admin() ) {
\t\t$settings = manggoes_get_settings();
\t\t$ga4_id   = isset( $settings['tracking']['ga4_id'] ) ? manggoes_sanitize_ga4_id( $settings['tracking']['ga4_id'] ) : '';
\t\tif ( '' !== $ga4_id ) {
\t\t\twp_enqueue_script(
\t\t\t\t'manggoes-ga4',
\t\t\t\t'https://www.googletagmanager.com/gtag/js?id=' . rawurlencode( $ga4_id ),
\t\t\t\tarray(),
\t\t\t\tnull,
\t\t\t\tfalse
\t\t\t);
\t\t\t$ga4_inline = 'window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag("js",new Date());gtag("config",' . wp_json_encode( $ga4_id ) . ');';
\t\t\twp_add_inline_script( 'manggoes-ga4', $ga4_inline );
\t\t}

\t\t$pixel_id = isset( $settings['tracking']['meta_pixel_id'] ) ? manggoes_sanitize_meta_pixel_id( $settings['tracking']['meta_pixel_id'] ) : '';
\t\tif ( '' !== $pixel_id ) {
\t\t\twp_register_script( 'manggoes-meta-pixel', false, array(), MANGGOES_THEME_VERSION, false );
\t\t\twp_enqueue_script( 'manggoes-meta-pixel' );
\t\t\t$pixel_inline = '!function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version="2.0";n.queue=[];t=b.createElement(e);t.async=!0;t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,document,"script","https://connect.facebook.net/en_US/fbevents.js");fbq("init",' . wp_json_encode( $pixel_id ) . ');fbq("track","PageView");';
\t\t\twp_add_inline_script( 'manggoes-meta-pixel', $pixel_inline );
\t\t}
\t}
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
\tif ( 'preconnect' === $relation_type ) {
\t\t$urls[] = array(
\t\t\t'href' => 'https://fonts.googleapis.com',
\t\t);
\t\t$urls[] = array(
\t\t\t'href'        => 'https://fonts.gstatic.com',
\t\t\t'crossorigin' => 'anonymous',
\t\t);
\t}
\treturn $urls;
}
add_filter( 'wp_resource_hints', 'manggoes_resource_hints', 10, 2 );

/**
 * Output LCP hero preload, fallback favicon, OpenGraph/Twitter social share tags,
 * and LocalBusiness JSON-LD schema (auto-yields when Yoast / Rank Math / AIOSEO is active).
 */
function manggoes_head_tags() {
\t$settings = manggoes_get_settings();
\t$hero_img = ! empty( $settings['hero']['slides'][0]['image'] )
\t\t? manggoes_resolve_image_url( $settings['hero']['slides'][0]['image'] )
\t\t: manggoes_asset_url( 'hero/hero-slide-1.webp' );

\tif ( ! has_site_icon() ) {
\t\techo '<link rel="icon" type="image/webp" href="' . esc_url( manggoes_asset_url( 'logo/brandmark.webp' ) ) . '">' . "\\n";
\t}

\tif ( is_front_page() ) {
\t\techo '<link rel="preload" as="image" href="' . esc_url( $hero_img ) . '" type="image/webp">' . "\\n";
\t}

\t$has_seo_plugin = defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' );
\tif ( ! $has_seo_plugin && is_front_page() ) {
\t\t$og_title    = __( 'Manggoes: Premium Fresh Manggoes from Indramayu', 'manggoes' );
\t\t$description = __( 'Manggoes menghadirkan mangga premium segar langsung dari petani Indramayu. Pilihan matang atau setengah matang sesuai request, garansi rasa & kualitas.', 'manggoes' );
\t\t$site_url    = home_url( '/' );

\t\techo '<meta name="description" content="' . esc_attr( $description ) . '">' . "\\n";
\t\techo '<meta property="og:type" content="' . esc_attr( 'website' ) . '">' . "\\n";
\t\techo '<meta property="og:locale" content="' . esc_attr( 'id_ID' ) . '">' . "\\n";
\t\techo '<meta property="og:site_name" content="' . esc_attr( get_bloginfo( 'name' ) ? get_bloginfo( 'name' ) : 'Manggoes' ) . '">' . "\\n";
\t\techo '<meta property="og:title" content="' . esc_attr( $og_title ) . '">' . "\\n";
\t\techo '<meta property="og:description" content="' . esc_attr( $description ) . '">' . "\\n";
\t\techo '<meta property="og:url" content="' . esc_url( $site_url ) . '">' . "\\n";
\t\techo '<meta property="og:image" content="' . esc_url( $hero_img ) . '">' . "\\n";
\t\techo '<meta name="twitter:card" content="' . esc_attr( 'summary_large_image' ) . '">' . "\\n";
\t\techo '<meta name="twitter:title" content="' . esc_attr( $og_title ) . '">' . "\\n";
\t\techo '<meta name="twitter:description" content="' . esc_attr( $description ) . '">' . "\\n";
\t\techo '<meta name="twitter:image" content="' . esc_url( $hero_img ) . '">' . "\\n";

\t\tif ( function_exists( 'wp_print_inline_script_tag' ) ) {
\t\t\t$schema = array(
\t\t\t\t'@context'    => 'https://schema.org',
\t\t\t\t'@type'       => 'LocalBusiness',
\t\t\t\t'name'        => 'Manggoes',
\t\t\t\t'description' => $description,
\t\t\t\t'url'         => $site_url,
\t\t\t\t'image'       => $hero_img,
\t\t\t\t'email'       => sanitize_email( $settings['contact']['email'] ),
\t\t\t\t'address'     => array(
\t\t\t\t\t'@type'           => 'PostalAddress',
\t\t\t\t\t'streetAddress'   => $settings['contact']['address'],
\t\t\t\t\t'addressLocality' => 'Indramayu',
\t\t\t\t\t'addressRegion'   => 'Jawa Barat',
\t\t\t\t\t'postalCode'      => '45212',
\t\t\t\t\t'addressCountry'  => 'ID',
\t\t\t\t),
\t\t\t\t'sameAs'      => array_values(
\t\t\t\t\tarray_filter(
\t\t\t\t\t\tarray(
\t\t\t\t\t\t\t$settings['contact']['instagram_url'],
\t\t\t\t\t\t\t$settings['contact']['tiktok_url'],
\t\t\t\t\t\t)
\t\t\t\t\t)
\t\t\t\t),
\t\t\t);
\t\t\twp_print_inline_script_tag(
\t\t\t\twp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ),
\t\t\t\tarray( 'type' => 'application/ld+json' )
\t\t\t);
\t\t}
\t}
}
add_action( 'wp_head', 'manggoes_head_tags', 2 );

/**
 * Set clean default landing title when front page uses WordPress defaults.
 *
 * @param array $title_parts Document title parts.
 * @return array
 */
function manggoes_document_title_parts( $title_parts ) {
\tif ( is_front_page() ) {
\t\t$title_parts['title']   = 'Manggoes';
\t\t$title_parts['tagline'] = 'Premium Fresh Manggoes from Indramayu';
\t}
\treturn $title_parts;
}
add_filter( 'document_title_parts', 'manggoes_document_title_parts' );

/**
 * Register WordPress Customizer settings for Manggoes contact & brand links.
 *
 * @param WP_Customize_Manager $wp_customize Customizer manager instance.
 */
function manggoes_customize_register( $wp_customize ) {
\t$wp_customize->add_section(
\t\t'manggoes_brand_settings',
\t\tarray(
\t\t\t'title'       => __( 'Manggoes — Kontak & Brand', 'manggoes' ),
\t\t\t'description' => __( 'Ubah tautan WhatsApp, media sosial, alamat kebun, dan deskripsi utama tanpa menyentuh kode.', 'manggoes' ),
\t\t\t'priority'    => 30,
\t\t)
\t);

\t$fields = array(
\t\t'whatsapp_url'     => array(
\t\t\t'label'    => __( 'Link WhatsApp Pemesanan', 'manggoes' ),
\t\t\t'default'  => 'https://wa.link/5esniw',
\t\t\t'type'     => 'url',
\t\t\t'sanitize' => 'esc_url_raw',
\t\t),
\t\t'whatsapp_display' => array(
\t\t\t'label'    => __( 'Nomor WhatsApp (Tampilan Footer)', 'manggoes' ),
\t\t\t'default'  => '+62 878 7482 3918 (WhatsApp)',
\t\t\t'type'     => 'text',
\t\t\t'sanitize' => 'sanitize_text_field',
\t\t),
\t\t'instagram_url'    => array(
\t\t\t'label'    => __( 'URL Instagram', 'manggoes' ),
\t\t\t'default'  => 'https://instagram.com/manggoes.co',
\t\t\t'type'     => 'url',
\t\t\t'sanitize' => 'esc_url_raw',
\t\t),
\t\t'instagram_handle' => array(
\t\t\t'label'    => __( 'Handle Instagram', 'manggoes' ),
\t\t\t'default'  => '@manggoes.co',
\t\t\t'type'     => 'text',
\t\t\t'sanitize' => 'sanitize_text_field',
\t\t),
\t\t'tiktok_url'       => array(
\t\t\t'label'    => __( 'URL TikTok', 'manggoes' ),
\t\t\t'default'  => 'https://tiktok.com/@manggoes.co',
\t\t\t'type'     => 'url',
\t\t\t'sanitize' => 'esc_url_raw',
\t\t),
\t\t'email'            => array(
\t\t\t'label'    => __( 'Email Resmi', 'manggoes' ),
\t\t\t'default'  => 'mangoes.co@gmail.com',
\t\t\t'type'     => 'email',
\t\t\t'sanitize' => 'sanitize_email',
\t\t),
\t\t'address'          => array(
\t\t\t'label'    => __( 'Alamat Kebun', 'manggoes' ),
\t\t\t'default'  => 'Jalan Kerukunan No.32/C, Lemakmekar, Indramayu, Jawa Barat - 45212',
\t\t\t'type'     => 'textarea',
\t\t\t'sanitize' => 'sanitize_textarea_field',
\t\t),
\t\t'hero_lead'        => array(
\t\t\t'label'    => __( 'Subjudul Hero', 'manggoes' ),
\t\t\t'default'  => 'Dipetik tangan langsung dari kebun petani Indramayu sesuai request kematanganmu. Manis alami, seleksi ketat, siap dinikmati di rumah.',
\t\t\t'type'     => 'textarea',
\t\t\t'sanitize' => 'sanitize_textarea_field',
\t\t),
\t);

\tforeach ( $fields as $key => $config ) {
\t\t$setting_id = 'manggoes_' . $key;
\t\t$wp_customize->add_setting(
\t\t\t$setting_id,
\t\t\tarray(
\t\t\t\t'default'           => $config['default'],
\t\t\t\t'sanitize_callback' => $config['sanitize'],
\t\t\t\t'transport'         => 'refresh',
\t\t\t)
\t\t);

\t\t$wp_customize->add_control(
\t\t\t$setting_id,
\t\t\tarray(
\t\t\t\t'label'   => $config['label'],
\t\t\t\t'section' => 'manggoes_brand_settings',
\t\t\t\t'type'    => $config['type'],
\t\t\t)
\t\t);
\t}
}
add_action( 'customize_register', 'manggoes_customize_register' );
`;
fs.writeFileSync(path.join(themeDir, 'functions.php'), functionsPhp, 'utf8');

// 8. Write header.php (honors Custom Logo & Hero CTA label)
const convertedSkip = convertStaticHtmlToWpPhp(skipLinkBlock || '', { isHeaderFragment: true });
let convertedSticky = convertStaticHtmlToWpPhp(stickyBarBlock || '', { isHeaderFragment: true });
let convertedDrawer = convertStaticHtmlToWpPhp(drawerBlock || '', { isHeaderFragment: true });
convertedSticky = convertedSticky
  .replace(/esc_url\(\s*manggoes_asset_url\(\s*'logo\/logo-manggoes\.webp'\s*\)\s*\)/g, `esc_url( manggoes_get_logo_url( 'dark' ) )`)
  .replace(/<span>Pesan Sekarang<\/span>/g, `<span><?php echo esc_html( $mg_header_cta ); ?></span>`);
convertedDrawer = convertedDrawer
  .replace(/esc_url\(\s*manggoes_asset_url\(\s*'logo\/logo-manggoes\.webp'\s*\)\s*\)/g, `esc_url( manggoes_get_logo_url( 'dark' ) )`);

const headerPhp = `<?php
/**
 * The header for the Manggoes theme
 *
 * @package Manggoes
 */

if ( ! defined( 'ABSPATH' ) ) {
\texit;
}

$mg_header_settings = manggoes_get_settings();
$mg_header_cta      = isset( $mg_header_settings['hero']['cta_primary'] ) ? $mg_header_settings['hero']['cta_primary'] : 'Pesan Sekarang';
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
\t<meta charset="<?php bloginfo( 'charset' ); ?>">
\t<meta name="viewport" content="width=device-width, initial-scale=1.0">
\t<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div class="mg">

\t<!-- Accessibility Skip Link -->
\t${convertedSkip}

\t<!-- Sticky Compact Bar (Slides in when Hero Leaves Viewport) -->
\t${convertedSticky}

\t<!-- Mobile Navigation Drawer -->
\t${convertedDrawer}
`;
fs.writeFileSync(path.join(themeDir, 'header.php'), headerPhp, 'utf8');

// 9. Write footer.php
const footerPhp = `<?php
/**
 * The footer for the Manggoes theme
 *
 * @package Manggoes
 */

if ( ! defined( 'ABSPATH' ) ) {
\texit;
}
?>

</div><!-- /.mg -->

<?php wp_footer(); ?>
</body>
</html>
`;
fs.writeFileSync(path.join(themeDir, 'footer.php'), footerPhp, 'utf8');

// 10. Write front-page.php
const frontPagePhp = `<?php
/**
 * Front Page Template
 *
 * @package Manggoes
 */

if ( ! defined( 'ABSPATH' ) ) {
\texit;
}

get_header();
get_template_part( 'template-parts/landing-content' );
get_footer();
`;
fs.writeFileSync(path.join(themeDir, 'front-page.php'), frontPagePhp, 'utf8');

// 11. Write index.php (renders landing page immediately on fresh WP install, and graceful archive loop otherwise)
const indexPhp = `<?php
/**
 * Main Template File
 *
 * Renders the full Manggoes landing page on the site home / front page,
 * and a clean editorial archive wrapper on blog/archive routes.
 *
 * @package Manggoes
 */

if ( ! defined( 'ABSPATH' ) ) {
\texit;
}

get_header();

if ( is_front_page() ) {
\tget_template_part( 'template-parts/landing-content' );
} else {
\tget_template_part( 'template-parts/inner-nav' );
\t?>
\t<main id="mg-main" class="mg-wp-singular">
\t\t<div class="mg-container">
\t\t\t<?php if ( have_posts() ) : ?>
\t\t\t\t<?php
\t\t\t\twhile ( have_posts() ) :
\t\t\t\t\tthe_post();
\t\t\t\t\t?>
\t\t\t\t\t<article id="post-<?php the_ID(); ?>" <?php post_class( 'mg-wp-article' ); ?>>
\t\t\t\t\t\t<h1 class="mg-wp-article__title">
\t\t\t\t\t\t\t<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
\t\t\t\t\t\t</h1>
\t\t\t\t\t\t<div class="mg-wp-article__content">
\t\t\t\t\t\t\t<?php the_excerpt(); ?>
\t\t\t\t\t\t</div>
\t\t\t\t\t</article>
\t\t\t\t<?php endwhile; ?>
\t\t\t<?php else : ?>
\t\t\t\t<div class="mg-wp-article">
\t\t\t\t\t<h1 class="mg-wp-article__title"><?php esc_html_e( 'Belum ada konten', 'manggoes' ); ?></h1>
\t\t\t\t\t<div class="mg-wp-article__content">
\t\t\t\t\t\t<p><?php esc_html_e( 'Silakan kembali ke beranda Manggoes untuk melihat pilihan mangga segar Indramayu.', 'manggoes' ); ?></p>
\t\t\t\t\t\t<p><a class="mg-btn mg-btn--primary" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Kembali ke Beranda', 'manggoes' ); ?></a></p>
\t\t\t\t\t</div>
\t\t\t\t</div>
\t\t\t<?php endif; ?>
\t\t</div>
\t</main>
\t<?php
\tget_template_part( 'template-parts/section', 'kontak' );
}

get_footer();
`;
fs.writeFileSync(path.join(themeDir, 'index.php'), indexPhp, 'utf8');

// 12. Write page.php (for inner WordPress pages like Privacy Policy / Terms)
const pagePhp = `<?php
/**
 * Standard Page Template
 *
 * @package Manggoes
 */

if ( ! defined( 'ABSPATH' ) ) {
\texit;
}

get_header();
get_template_part( 'template-parts/inner-nav' );
?>
<main id="mg-main" class="mg-wp-singular">
\t<div class="mg-container">
\t\t<?php
\t\twhile ( have_posts() ) :
\t\t\tthe_post();
\t\t\t?>
\t\t\t<article id="post-<?php the_ID(); ?>" <?php post_class( 'mg-wp-article' ); ?>>
\t\t\t\t<h1 class="mg-wp-article__title"><?php the_title(); ?></h1>
\t\t\t\t<div class="mg-wp-article__content">
\t\t\t\t\t<?php the_content(); ?>
\t\t\t\t</div>
\t\t\t</article>
\t\t<?php endwhile; ?>
\t</div>
</main>
<?php
get_template_part( 'template-parts/section', 'kontak' );
get_footer();
`;
fs.writeFileSync(path.join(themeDir, 'page.php'), pagePhp, 'utf8');

// 12b. Write single.php (for blog posts / announcements)
const singlePhp = `<?php
/**
 * Single Post Template
 *
 * @package Manggoes
 */

if ( ! defined( 'ABSPATH' ) ) {
\texit;
}

get_header();
get_template_part( 'template-parts/inner-nav' );
?>
<main id="mg-main" class="mg-wp-singular">
\t<div class="mg-container">
\t\t<?php
\t\twhile ( have_posts() ) :
\t\t\tthe_post();
\t\t\t?>
\t\t\t<article id="post-<?php the_ID(); ?>" <?php post_class( 'mg-wp-article' ); ?>>
\t\t\t\t<p style="font-size: 0.875rem; color: var(--mg-muted); margin-bottom: 10px;">
\t\t\t\t\t<?php echo esc_html( get_the_date() ); ?>
\t\t\t\t</p>
\t\t\t\t<h1 class="mg-wp-article__title"><?php the_title(); ?></h1>
\t\t\t\t<?php if ( has_post_thumbnail() ) : ?>
\t\t\t\t\t<div style="margin-bottom: 24px; border-radius: 14px; overflow: hidden;">
\t\t\t\t\t\t<?php the_post_thumbnail( 'large' ); ?>
\t\t\t\t\t</div>
\t\t\t\t<?php endif; ?>
\t\t\t\t<div class="mg-wp-article__content">
\t\t\t\t\t<?php the_content(); ?>
\t\t\t\t</div>
\t\t\t\t<p style="margin-top: 32px;">
\t\t\t\t\t<a class="mg-btn-pill mg-btn-pill--secondary" href="<?php echo esc_url( home_url( '/' ) ); ?>">
\t\t\t\t\t\t<span>&larr; <?php esc_html_e( 'Kembali ke Beranda', 'manggoes' ); ?></span>
\t\t\t\t\t</a>
\t\t\t\t</p>
\t\t\t</article>
\t\t<?php endwhile; ?>
\t</div>
</main>
<?php
get_template_part( 'template-parts/section', 'kontak' );
get_footer();
`;
fs.writeFileSync(path.join(themeDir, 'single.php'), singlePhp, 'utf8');

// 13. Write 404.php
const notFoundPhp = `<?php
/**
 * 404 Not Found Template
 *
 * @package Manggoes
 */

if ( ! defined( 'ABSPATH' ) ) {
\texit;
}

get_header();
get_template_part( 'template-parts/inner-nav' );
?>
<main id="mg-main" class="mg-wp-singular">
\t<div class="mg-container">
\t\t<div class="mg-wp-article" style="text-align: center;">
\t\t\t<h1 class="mg-wp-article__title"><?php esc_html_e( 'Halaman tidak ditemukan', 'manggoes' ); ?></h1>
\t\t\t<div class="mg-wp-article__content">
\t\t\t\t<p><?php esc_html_e( 'Maaf, halaman yang kamu cari tidak tersedia atau sudah dipindahkan.', 'manggoes' ); ?></p>
\t\t\t\t<p style="margin-top: 24px;">
\t\t\t\t\t<a class="mg-btn-pill mg-btn-pill--primary" href="<?php echo esc_url( home_url( '/' ) ); ?>">
\t\t\t\t\t\t<span><?php esc_html_e( 'Kembali ke Beranda Manggoes', 'manggoes' ); ?></span>
\t\t\t\t\t</a>
\t\t\t\t</p>
\t\t\t</div>
\t\t</div>
\t</div>
</main>
<?php
get_template_part( 'template-parts/section', 'kontak' );
get_footer();
`;
fs.writeFileSync(path.join(themeDir, '404.php'), notFoundPhp, 'utf8');

// 14. Write README.txt inside theme
const readmeTxt = `=== Manggoes ===
Contributors: manggoes
Requires at least: 6.4
Tested up to: 6.7
Requires PHP: 8.0
Stable tag: 1.2.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Custom Classic WordPress Theme untuk landing page Manggoes (mangga segar Indramayu).

== Cara Instalasi ==
1. Masuk ke WordPress Admin -> Appearance -> Themes -> Add New Theme -> Upload Theme.
2. Pilih file manggoes-wordpress-theme-ready.zip lalu klik Install Now dan Activate.
3. Halaman utama langsung tampil penuh tanpa perlu memasang Elementor, ACF, atau plugin builder lain.
4. Untuk mengubah harga mangga, stok (tampil/sembunyikan), foto produk, foto slider Hero, cerita kebun, testimoni, FAQ, link WhatsApp/sosmed, maupun GA4/Meta Pixel ID, cukup buka menu khusus "Manggoes" di sidebar kiri WP Admin.
5. Untuk mengganti Logo & Favicon (Site Icon), buka Appearance -> Customize -> Site Identity.
`;
fs.writeFileSync(path.join(themeDir, 'README.txt'), readmeTxt, 'utf8');

// 15. Copy only actively referenced production assets (clean, zero bloat, zero .DS_Store)
let copiedAssetsCount = 0;
for (const relPath of Array.from(referencedAssets).sort()) {
  const srcFile = path.join(rootDir, 'assets', relPath);
  const destFile = path.join(themeAssetsDir, relPath);
  if (!fs.existsSync(srcFile)) {
    throw new Error(`Referenced asset not found: ${srcFile}`);
  }
  fs.mkdirSync(path.dirname(destFile), { recursive: true });
  fs.copyFileSync(srcFile, destFile);
  copiedAssetsCount++;
}
console.log(`✓ Copied ${copiedAssetsCount} active production assets into theme assets/`);

// 16. Package clean deployable ZIP (remove legacy zip name if present)
if (fs.existsSync(legacyZipPath)) {
  fs.rmSync(legacyZipPath, { force: true });
}
if (fs.existsSync(zipOutputPath)) {
  fs.rmSync(zipOutputPath, { force: true });
}
execFileSync('zip', ['-rq', zipOutputPath, 'manggoes', '-x', '*.DS_Store', '*__MACOSX*'], {
  cwd: outBaseDir
});
const zipStats = fs.statSync(zipOutputPath);
console.log(`✓ Packaged ${path.relative(rootDir, zipOutputPath)} (${(zipStats.size / (1024 * 1024)).toFixed(2)} MB)`);
console.log('--- WordPress Theme Build Complete! ---');
