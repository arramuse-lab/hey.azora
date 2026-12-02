<?php
/**
 * Azora Theme Settings & Dynamic CSS Custom Properties Engine.
 *
 * Registers Appearance -> Azora Settings using the WordPress Settings API
 * and emits local @font-face rules plus :root CSS tokens via wp_add_inline_style().
 *
 * @package Azora
 */

defined( 'ABSPATH' ) || exit;

/**
 * Return built-in 1-click visual presets (all defaults verified WCAG AA).
 *
 * @return array<string, array<string, mixed>>
 */
function hey_azora_get_presets() {
	return array(
		'liquid-glass'    => array(
			'label'           => __( 'Liquid Glass', 'hey-azora' ),
			'description'     => __( 'Crystalline translucent peach glass with specular highlights and luminous ambient glow.', 'hey-azora' ),
			'is_dark'         => false,
			'borderless'      => 0,
			'ambient_glow'    => 1,
			'box_radius'      => 22,
			'surface_opacity' => 44,
			'glass_blur'      => 24,
			'bg_color'        => '#ffefe6',
			'surface_color'   => '#ffffff',
			'accent_color'    => '#bd4014',
			'accent_hover'    => '#9d320d',
			'heading_color'   => '#2f1210',
			'body_color'      => '#4b231f',
			'muted_color'     => '#6f423b',
			'glow_a'          => 'rgba(255, 154, 108, 0.50)',
			'glow_b'          => 'rgba(248, 168, 190, 0.42)',
			'glow_c'          => 'rgba(182, 228, 255, 0.34)',
		),
		'peach-glass'     => array(
			'label'           => __( 'Peach Glass', 'hey-azora' ),
			'description'     => __( 'Signature warm peach frosted glass inspired by Azora Peach Pop.', 'hey-azora' ),
			'is_dark'         => false,
			'borderless'      => 0,
			'ambient_glow'    => 1,
			'box_radius'      => 20,
			'surface_opacity' => 74,
			'glass_blur'      => 18,
			'bg_color'        => '#fff1e8',
			'surface_color'   => '#fff9f5',
			'accent_color'    => '#bd4014',
			'accent_hover'    => '#9d320d',
			'heading_color'   => '#3a1412',
			'body_color'      => '#4e2521',
			'muted_color'     => '#774740',
			'glow_a'          => 'rgba(255, 166, 118, 0.42)',
			'glow_b'          => 'rgba(248, 178, 189, 0.34)',
			'glow_c'          => 'rgba(255, 214, 179, 0.45)',
		),
		'cream-editorial' => array(
			'label'           => __( 'Cream Editorial', 'hey-azora' ),
			'description'     => __( 'Clean ivory cosmetic lookbook with crisp surfaces and hairline frames.', 'hey-azora' ),
			'is_dark'         => false,
			'borderless'      => 0,
			'ambient_glow'    => 0,
			'box_radius'      => 14,
			'surface_opacity' => 100,
			'glass_blur'      => 0,
			'bg_color'        => '#fffbf8',
			'surface_color'   => '#ffffff',
			'accent_color'    => '#bd4014',
			'accent_hover'    => '#9d320d',
			'heading_color'   => '#3a1412',
			'body_color'      => '#4b2824',
			'muted_color'     => '#744b45',
			'glow_a'          => 'rgba(255, 196, 163, 0.22)',
			'glow_b'          => 'rgba(248, 194, 202, 0.16)',
			'glow_c'          => 'rgba(255, 224, 200, 0.20)',
		),
		'mint-fresh'      => array(
			'label'           => __( 'Mint Fresh', 'hey-azora' ),
			'description'     => __( 'Cool botanical glass inspired by Peppermint & Piper Betle Leaf Extract.', 'hey-azora' ),
			'is_dark'         => false,
			'borderless'      => 0,
			'ambient_glow'    => 1,
			'box_radius'      => 18,
			'surface_opacity' => 78,
			'glass_blur'      => 16,
			'bg_color'        => '#effaf4',
			'surface_color'   => '#ffffff',
			'accent_color'    => '#137552',
			'accent_hover'    => '#0e5c40',
			'heading_color'   => '#0e3427',
			'body_color'      => '#1f4b3c',
			'muted_color'     => '#3e6b5b',
			'glow_a'          => 'rgba(130, 224, 184, 0.34)',
			'glow_b'          => 'rgba(255, 194, 158, 0.24)',
			'glow_c'          => 'rgba(176, 240, 214, 0.36)',
		),
		'velvet-night'    => array(
			'label'           => __( 'Velvet Night', 'hey-azora' ),
			'description'     => __( 'Smoked obsidian-berry dark glass with luminous peach accents.', 'hey-azora' ),
			'is_dark'         => true,
			'borderless'      => 0,
			'ambient_glow'    => 1,
			'box_radius'      => 20,
			'surface_opacity' => 56,
			'glass_blur'      => 20,
			'bg_color'        => '#190e11',
			'surface_color'   => '#29171c',
			'accent_color'    => '#ff8a5b',
			'accent_hover'    => '#ffa37c',
			'heading_color'   => '#fff5ef',
			'body_color'      => '#f0d8ce',
			'muted_color'     => '#cca89c',
			'glow_a'          => 'rgba(243, 125, 67, 0.24)',
			'glow_b'          => 'rgba(232, 118, 148, 0.20)',
			'glow_c'          => 'rgba(128, 48, 56, 0.26)',
		),
	);
}

/**
 * Return default theme option values.
 *
 * @return array<string, mixed>
 */
function hey_azora_default_options() {
	$presets = hey_azora_get_presets();
	$base    = $presets['liquid-glass'];

	return array(
		'preset'               => 'liquid-glass',
		'sidebar_position'     => 'right',
		'borderless'           => $base['borderless'],
		'ambient_glow'         => $base['ambient_glow'],
		'box_radius'           => $base['box_radius'],
		'surface_opacity'      => $base['surface_opacity'],
		'glass_blur'           => $base['glass_blur'],
		'bg_color'             => $base['bg_color'],
		'surface_color'        => $base['surface_color'],
		'accent_color'         => $base['accent_color'],
		'accent_hover'         => $base['accent_hover'],
		'heading_color'        => $base['heading_color'],
		'body_color'           => $base['body_color'],
		'muted_color'          => $base['muted_color'],
		'brand_subtitle'       => __( 'Official Store', 'hey-azora' ),
		'header_cta_label'     => __( 'Shop Peach Pop', 'hey-azora' ),
		'header_cta_url'       => '#order',
		'show_front_showcase'  => 1,
		'slideshow_autoplay'   => 1,
		'show_front_journal'   => 1,
		'journal_heading'      => __( 'Fresh Vibes Journal', 'hey-azora' ),
		'hero_eyebrow'         => __( 'Official Store • Varian Peach Pop • 10 mL', 'hey-azora' ),
		'hero_title'           => __( 'Fresh Breath, Anytime, Anywhere.', 'hey-azora' ),
		'hero_intro'           => __( 'Kenalan sama Azora Mouth Spray, mouth spray 10 mL yang praktis dibawa ke mana-mana. Tinggal spray saat kamu butuh napas lebih fresh sebelum meeting, habis makan, ngopi, date, hangout, atau literally kapan aja kamu merasa, "okay I need a refresh."', 'hey-azora' ),
		'hero_primary_label'   => __( 'Order Peach Pop — 10 mL', 'hey-azora' ),
		'hero_primary_url'     => '#order',
		'hero_secondary_label' => __( 'Cara Pakai', 'hey-azora' ),
		'hero_secondary_url'   => '#how-to-use',
		'product_variant'      => __( 'Peach Pop', 'hey-azora' ),
		'product_volume'       => __( '10 mL', 'hey-azora' ),
		'product_occasions'    => __( 'Daily use, kerja, kuliah, traveling, hangout & aktivitas on-the-go', 'hey-azora' ),
		'product_bpom'         => 'NA18261400145',
		'product_halal'        => 'MUI-LPPOM00150008750926',
		'product_quote_lead'   => __( 'One little spray. Instant fresh moment.', 'hey-azora' ),
		'product_quote_body'   => __( "Because smelling fresh is cute, but feeling fresh? That's The Vibe.", 'hey-azora' ),
		'footer_tagline'       => __( 'Azora — Fresh Breath On The Go.', 'hey-azora' ),
		'hero_image_id'        => 0,
		'howto_image_id'       => 0,
		'care_image_id'        => 0,
		'footer_cert_logo_id'  => 0,
		'single_pack_label'    => __( 'Single Pack — 10 mL', 'hey-azora' ),
		'single_pack_price'    => '',
		'single_pack_note'     => __( 'Pocket-size essential untuk daily refresh di tas atau saku.', 'hey-azora' ),
		'bundle_pack_label'    => __( 'Bundling 2 PCS Peach Pop', 'hey-azora' ),
		'bundle_pack_price'    => '',
		'bundle_pack_note'     => __( 'Lebih hemat untuk stok di meja kerja, tas kuliah, dan travel pouch.', 'hey-azora' ),
		'whatsapp_url'         => '',
		'shopee_url'           => '',
		'tokopedia_url'        => '',
		'tiktok_shop_url'      => '',
		'custom_shop_url'      => '',
	);
}

/**
 * Retrieve merged theme options.
 *
 * @return array<string, mixed>
 */
function hey_azora_get_options() {
	static $cached = null;

	if ( null !== $cached && ! is_admin() ) {
		return $cached;
	}

	$defaults = hey_azora_default_options();
	$saved    = get_option( 'hey_azora_options', array() );

	if ( ! is_array( $saved ) ) {
		$saved = array();
	}

	$merged = wp_parse_args( $saved, $defaults );

	if ( ! is_admin() ) {
		$cached = $merged;
	}

	return $merged;
}

/**
 * Sanitize an internal anchor (#id) or URL field.
 *
 * @param string $value Raw value.
 * @return string
 */
function hey_azora_sanitize_link_or_anchor( $value ) {
	$value = trim( (string) $value );
	if ( '' === $value ) {
		return '';
	}
	if ( '#' === $value[0] ) {
		$anchor = preg_replace( '/[^a-zA-Z0-9_-]/', '', substr( $value, 1 ) );
		return '' !== $anchor ? '#' . $anchor : '';
	}
	return esc_url_raw( $value );
}

/**
 * Sanitize all theme settings on save.
 *
 * @param mixed $input Raw input array.
 * @return array<string, mixed>
 */
function hey_azora_sanitize_options( $input ) {
	$defaults = hey_azora_default_options();
	$presets  = hey_azora_get_presets();

	if ( ! is_array( $input ) ) {
		return $defaults;
	}

	$clean = array();

	$preset          = isset( $input['preset'] ) ? sanitize_key( $input['preset'] ) : $defaults['preset'];
	$clean['preset'] = array_key_exists( $preset, $presets ) ? $preset : $defaults['preset'];

	$sidebar                   = isset( $input['sidebar_position'] ) ? sanitize_key( $input['sidebar_position'] ) : $defaults['sidebar_position'];
	$clean['sidebar_position'] = in_array( $sidebar, array( 'right', 'left', 'none' ), true ) ? $sidebar : $defaults['sidebar_position'];

	$checkboxes = array( 'borderless', 'ambient_glow', 'show_front_showcase', 'slideshow_autoplay', 'show_front_journal' );
	foreach ( $checkboxes as $checkbox_key ) {
		$clean[ $checkbox_key ] = ! empty( $input[ $checkbox_key ] ) ? 1 : 0;
	}

	$clean['box_radius']      = isset( $input['box_radius'] ) ? max( 0, min( 32, (int) $input['box_radius'] ) ) : $defaults['box_radius'];
	$clean['surface_opacity'] = isset( $input['surface_opacity'] ) ? max( 10, min( 100, (int) $input['surface_opacity'] ) ) : $defaults['surface_opacity'];
	$clean['glass_blur']      = isset( $input['glass_blur'] ) ? max( 0, min( 32, (int) $input['glass_blur'] ) ) : $defaults['glass_blur'];

	$color_keys = array( 'bg_color', 'surface_color', 'accent_color', 'accent_hover', 'heading_color', 'body_color', 'muted_color' );
	foreach ( $color_keys as $color_key ) {
		$raw_color           = isset( $input[ $color_key ] ) ? sanitize_hex_color( $input[ $color_key ] ) : '';
		$clean[ $color_key ] = $raw_color ? $raw_color : $defaults[ $color_key ];
	}

	$text_keys = array(
		'brand_subtitle',
		'header_cta_label',
		'journal_heading',
		'hero_eyebrow',
		'hero_title',
		'hero_primary_label',
		'hero_secondary_label',
		'product_variant',
		'product_volume',
		'product_occasions',
		'product_bpom',
		'product_halal',
		'product_quote_lead',
		'product_quote_body',
		'footer_tagline',
		'single_pack_label',
		'single_pack_price',
		'single_pack_note',
		'bundle_pack_label',
		'bundle_pack_price',
		'bundle_pack_note',
	);
	foreach ( $text_keys as $text_key ) {
		$clean[ $text_key ] = isset( $input[ $text_key ] ) ? sanitize_text_field( wp_unslash( $input[ $text_key ] ) ) : $defaults[ $text_key ];
	}

	$clean['hero_intro'] = isset( $input['hero_intro'] ) ? sanitize_textarea_field( wp_unslash( $input['hero_intro'] ) ) : $defaults['hero_intro'];

	$anchor_or_url_keys = array( 'header_cta_url', 'hero_primary_url', 'hero_secondary_url' );
	foreach ( $anchor_or_url_keys as $link_key ) {
		$clean[ $link_key ] = isset( $input[ $link_key ] ) ? hey_azora_sanitize_link_or_anchor( wp_unslash( $input[ $link_key ] ) ) : $defaults[ $link_key ];
	}

	$url_keys = array( 'whatsapp_url', 'shopee_url', 'tokopedia_url', 'tiktok_shop_url', 'custom_shop_url' );
	foreach ( $url_keys as $url_key ) {
		$clean[ $url_key ] = isset( $input[ $url_key ] ) ? esc_url_raw( trim( wp_unslash( $input[ $url_key ] ) ) ) : '';
	}

	$media_keys = array( 'hero_image_id', 'howto_image_id', 'care_image_id', 'footer_cert_logo_id' );
	foreach ( $media_keys as $media_key ) {
		$clean[ $media_key ] = isset( $input[ $media_key ] ) ? absint( $input[ $media_key ] ) : 0;
	}

	return $clean;
}

/**
 * Register theme settings via WordPress Settings API.
 */
function hey_azora_register_settings() {
	register_setting(
		'hey_azora_settings_group',
		'hey_azora_options',
		array(
			'type'              => 'array',
			'sanitize_callback' => 'hey_azora_sanitize_options',
			'default'           => hey_azora_default_options(),
		)
	);
}
add_action( 'admin_init', 'hey_azora_register_settings' );

/**
 * Register Appearance -> Azora Settings page.
 */
function hey_azora_add_settings_page() {
	add_theme_page(
		__( 'Azora Settings', 'hey-azora' ),
		__( 'Azora Settings', 'hey-azora' ),
		'edit_theme_options',
		'hey-azora-settings',
		'hey_azora_render_settings_page'
	);
}
add_action( 'admin_menu', 'hey_azora_add_settings_page' );

/**
 * Enqueue color picker, media uploader, and scoped admin scripts on Azora Settings only.
 *
 * @param string $hook_suffix Current admin page hook suffix.
 */
function hey_azora_enqueue_admin_assets( $hook_suffix ) {
	if ( 'appearance_page_hey-azora-settings' !== $hook_suffix ) {
		return;
	}

	wp_enqueue_style( 'wp-color-picker' );
	wp_enqueue_media();

	wp_enqueue_style(
		'hey-azora-admin',
		get_template_directory_uri() . '/assets/css/admin.css',
		array( 'wp-color-picker' ),
		HEY_AZORA_VERSION
	);

	wp_enqueue_script(
		'hey-azora-admin',
		get_template_directory_uri() . '/assets/js/admin.js',
		array( 'jquery', 'wp-color-picker' ),
		HEY_AZORA_VERSION,
		true
	);

	wp_localize_script(
		'hey-azora-admin',
		'heyAzoraAdmin',
		array(
			'presets'       => hey_azora_get_presets(),
			'mediaTitle'    => __( 'Select Product Visual', 'hey-azora' ),
			'mediaButton'   => __( 'Use This Visual', 'hey-azora' ),
			'defaultNotice' => __( 'Using bundled Azora default visual', 'hey-azora' ),
		)
	);
}
add_action( 'admin_enqueue_scripts', 'hey_azora_enqueue_admin_assets' );

/**
 * Convert a 6-digit hex color into "R, G, B" string.
 *
 * @param string $hex Hex color string.
 * @return string
 */
function hey_azora_hex_to_rgb_string( $hex ) {
	$hex = ltrim( (string) $hex, '#' );
	if ( 3 === strlen( $hex ) ) {
		$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
	}
	if ( 6 !== strlen( $hex ) || ! ctype_xdigit( $hex ) ) {
		return '255, 249, 245';
	}
	$r = hexdec( substr( $hex, 0, 2 ) );
	$g = hexdec( substr( $hex, 2, 2 ) );
	$b = hexdec( substr( $hex, 4, 2 ) );

	return sprintf( '%d, %d, %d', $r, $g, $b );
}

/**
 * Compute relative luminance of a hex color to choose high-contrast button foreground text.
 *
 * @param string $hex Hex color string.
 * @return float
 */
function hey_azora_hex_luminance( $hex ) {
	$hex = ltrim( (string) $hex, '#' );
	if ( 6 !== strlen( $hex ) || ! ctype_xdigit( $hex ) ) {
		return 0.2;
	}
	$channels = array(
		hexdec( substr( $hex, 0, 2 ) ) / 255,
		hexdec( substr( $hex, 2, 2 ) ) / 255,
		hexdec( substr( $hex, 4, 2 ) ) / 255,
	);
	foreach ( $channels as &$ch ) {
		$ch = ( $ch <= 0.03928 ) ? ( $ch / 12.92 ) : pow( ( $ch + 0.055 ) / 1.055, 2.4 );
	}
	return 0.2126 * $channels[0] + 0.7152 * $channels[1] + 0.0722 * $channels[2];
}

/**
 * Check whether the active preset/background is dark.
 *
 * @param array<string, mixed>|null $opts Optional preloaded options.
 * @return bool
 */
function hey_azora_is_dark_scheme( $opts = null ) {
	if ( null === $opts ) {
		$opts = hey_azora_get_options();
	}
	return hey_azora_hex_luminance( $opts['bg_color'] ) < 0.22;
}

/**
 * Build dynamic inline CSS containing local @font-face declarations and :root tokens.
 *
 * @return string
 */
function hey_azora_build_dynamic_css() {
	$opts    = hey_azora_get_options();
	$presets = hey_azora_get_presets();
	$preset  = isset( $presets[ $opts['preset'] ] ) ? $presets[ $opts['preset'] ] : $presets['peach-glass'];

	$fonts_url = esc_url_raw( get_template_directory_uri() . '/assets/fonts' );
	$is_dark   = hey_azora_is_dark_scheme( $opts );

	$surface_rgb = hey_azora_hex_to_rgb_string( $opts['surface_color'] );
	$accent_rgb  = hey_azora_hex_to_rgb_string( $opts['accent_color'] );
	$heading_rgb = hey_azora_hex_to_rgb_string( $opts['heading_color'] );
	$alpha       = number_format( max( 0.1, min( 1.0, ( (int) $opts['surface_opacity'] ) / 100 ) ), 2, '.', '' );
	$alpha_hi    = number_format( min( 1.0, ( ( (int) $opts['surface_opacity'] ) / 100 ) + 0.14 ), 2, '.', '' );
	$accent_fg   = hey_azora_hex_luminance( $opts['accent_color'] ) > 0.36 ? '#190e11' : '#ffffff';

	$border_color = $is_dark
		? 'rgba(255, 226, 212, 0.14)'
		: sprintf( 'rgba(%s, 0.12)', $heading_rgb );

	$border_strong = $is_dark
		? 'rgba(255, 226, 212, 0.24)'
		: sprintf( 'rgba(%s, 0.22)', $heading_rgb );

	$shadow_soft = $is_dark
		? '0 18px 46px rgba(0, 0, 0, 0.42)'
		: '0 18px 46px rgba(96, 36, 18, 0.08)';

	$shadow_lift = $is_dark
		? '0 24px 56px rgba(0, 0, 0, 0.56)'
		: '0 24px 56px rgba(96, 36, 18, 0.13)';

	$input_bg = $is_dark
		? 'rgba(255, 245, 239, 0.07)'
		: 'rgba(255, 255, 255, 0.78)';

	$css  = "@font-face{font-family:'Plus Jakarta Sans';font-style:normal;font-weight:200 800;font-display:swap;src:url('{$fonts_url}/plus-jakarta-sans-variable-latin.woff2') format('woff2');}\n";
	$css .= "@font-face{font-family:'Cormorant Garamond';font-style:normal;font-weight:300 700;font-display:swap;src:url('{$fonts_url}/cormorant-garamond-variable-latin.woff2') format('woff2');}\n";
	$css .= "@font-face{font-family:'Cormorant Garamond';font-style:italic;font-weight:300 700;font-display:swap;src:url('{$fonts_url}/cormorant-garamond-variable-latin-italic.woff2') format('woff2');}\n";
	$css .= ":root{\n";
	$css .= "  --az-font-sans:'Plus Jakarta Sans',-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,sans-serif;\n";
	$css .= "  --az-font-serif:'Cormorant Garamond',Georgia,'Times New Roman',serif;\n";
	$css .= "  --az-bg:{$opts['bg_color']};\n";
	$css .= "  --az-surface:{$opts['surface_color']};\n";
	$css .= "  --az-surface-rgb:{$surface_rgb};\n";
	$css .= "  --az-surface-alpha:{$alpha};\n";
	$css .= "  --az-surface-alpha-strong:{$alpha_hi};\n";
	$css .= "  --az-glass-bg:rgba({$surface_rgb}, {$alpha});\n";
	$css .= "  --az-glass-bg-strong:rgba({$surface_rgb}, {$alpha_hi});\n";
	$css .= '  --az-blur:' . (int) $opts['glass_blur'] . "px;\n";
	$css .= '  --az-radius:' . (int) $opts['box_radius'] . "px;\n";
	$css .= '  --az-radius-sm:' . max( 0, min( 16, (int) round( (int) $opts['box_radius'] * 0.65 ) ) ) . "px;\n";
	$css .= "  --az-accent:{$opts['accent_color']};\n";
	$css .= "  --az-accent-rgb:{$accent_rgb};\n";
	$css .= "  --az-accent-hover:{$opts['accent_hover']};\n";
	$css .= "  --az-accent-fg:{$accent_fg};\n";
	$css .= "  --az-accent-soft:rgba({$accent_rgb}, " . ( $is_dark ? '0.18' : '0.10' ) . ");\n";
	$css .= "  --az-heading:{$opts['heading_color']};\n";
	$css .= "  --az-body:{$opts['body_color']};\n";
	$css .= "  --az-muted:{$opts['muted_color']};\n";
	$css .= "  --az-border:{$border_color};\n";
	$css .= "  --az-border-strong:{$border_strong};\n";
	$css .= "  --az-shadow-soft:{$shadow_soft};\n";
	$css .= "  --az-shadow-lift:{$shadow_lift};\n";
	$css .= "  --az-input-bg:{$input_bg};\n";
	$css .= "  --az-glow-a:{$preset['glow_a']};\n";
	$css .= "  --az-glow-b:{$preset['glow_b']};\n";
	$css .= "  --az-glow-c:{$preset['glow_c']};\n";
	$css .= "}\n";

	return $css;
}

/**
 * Render the Appearance -> Azora Settings screen.
 */
function hey_azora_render_settings_page() {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}

	$opts             = hey_azora_get_options();
	$presets          = hey_azora_get_presets();
	$has_logo         = has_custom_logo();
	$logo_custom_link = admin_url( 'customize.php?autofocus[control]=custom_logo' );
	$media_fields     = array(
		'hero_image_id'  => array(
			'label'   => __( 'Hero & Bundle Product Visual', 'hey-azora' ),
			'default' => get_template_directory_uri() . '/assets/images/azora-peach-pop-bundle.webp',
		),
		'howto_image_id' => array(
			'label'   => __( 'How To Use Visual', 'hey-azora' ),
			'default' => get_template_directory_uri() . '/assets/images/azora-how-to-use.webp',
		),
		'care_image_id'       => array(
			'label'   => __( 'Customer Care / Unboxing Visual', 'hey-azora' ),
			'default' => get_template_directory_uri() . '/assets/images/azora-unboxing-care.webp',
		),
		'footer_cert_logo_id' => array(
			'label'   => __( 'Footer Certification Logo (BPOM & HALAL)', 'hey-azora' ),
			'default' => get_template_directory_uri() . '/assets/images/badan-pom-halal-emblems.png',
		),
	);
	?>
	<div class="wrap hey-azora-admin-wrap">
		<div class="hey-azora-admin-header">
			<div>
				<h1><?php esc_html_e( 'Azora Theme Settings', 'hey-azora' ); ?></h1>
				<p class="hey-azora-admin-subtitle">
					<?php esc_html_e( 'Customize Azora Peach Glass presets, product details, BPOM/HALAL badges, media visuals, and store checkout links.', 'hey-azora' ); ?>
				</p>
			</div>
			<div class="hey-azora-admin-logo-status is-ready">
				<span class="hey-azora-admin-logo-badge">
					<?php
					if ( $has_logo ) {
						esc_html_e( 'Custom Site Logo Active', 'hey-azora' );
					} else {
						esc_html_e( 'Official Azora HD Logo Active', 'hey-azora' );
					}
					?>
				</span>
				<p>
					<?php
					if ( $has_logo ) {
						esc_html_e( 'Your custom uploaded logo is active in the site header.', 'hey-azora' );
					} else {
						esc_html_e( 'The bundled transparent Azora Official Store HD logo is active and auto-adapts for light & dark presets.', 'hey-azora' );
					}
					?>
				</p>
				<a class="button button-secondary" href="<?php echo esc_url( $logo_custom_link ); ?>">
					<?php esc_html_e( 'Override Logo in Site Identity', 'hey-azora' ); ?>
				</a>
			</div>
		</div>

		<?php settings_errors(); ?>

		<form method="post" action="options.php" class="hey-azora-admin-form">
			<?php settings_fields( 'hey_azora_settings_group' ); ?>

			<div class="hey-azora-admin-card">
				<h2><?php esc_html_e( '1. Design Presets & Glass Surface', 'hey-azora' ); ?></h2>
				<p class="description">
					<?php esc_html_e( 'Pick a 1-click preset to populate colors, glass blur, opacity, and radius, then fine-tune any token below.', 'hey-azora' ); ?>
				</p>

				<div class="hey-azora-preset-grid" role="radiogroup" aria-label="<?php esc_attr_e( 'Visual Presets', 'hey-azora' ); ?>">
					<?php foreach ( $presets as $preset_key => $preset_data ) : ?>
						<label class="hey-azora-preset-tile <?php echo ( $opts['preset'] === $preset_key ) ? 'is-active' : ''; ?>">
							<input
								type="radio"
								name="hey_azora_options[preset]"
								value="<?php echo esc_attr( $preset_key ); ?>"
								class="hey-azora-preset-radio"
								<?php checked( $opts['preset'], $preset_key ); ?>
							/>
							<span class="hey-azora-preset-swatches" aria-hidden="true">
								<span style="background:<?php echo esc_attr( $preset_data['bg_color'] ); ?>"></span>
								<span style="background:<?php echo esc_attr( $preset_data['surface_color'] ); ?>"></span>
								<span style="background:<?php echo esc_attr( $preset_data['accent_color'] ); ?>"></span>
								<span style="background:<?php echo esc_attr( $preset_data['heading_color'] ); ?>"></span>
							</span>
							<strong class="hey-azora-preset-name"><?php echo esc_html( $preset_data['label'] ); ?></strong>
							<span class="hey-azora-preset-desc"><?php echo esc_html( $preset_data['description'] ); ?></span>
						</label>
					<?php endforeach; ?>
				</div>

				<div class="hey-azora-field-grid">
					<div class="hey-azora-field">
						<label for="hey-azora-sidebar-position"><?php esc_html_e( 'Blog & Archive Sidebar', 'hey-azora' ); ?></label>
						<select id="hey-azora-sidebar-position" name="hey_azora_options[sidebar_position]">
							<option value="right" <?php selected( $opts['sidebar_position'], 'right' ); ?>><?php esc_html_e( 'Right Sidebar', 'hey-azora' ); ?></option>
							<option value="left" <?php selected( $opts['sidebar_position'], 'left' ); ?>><?php esc_html_e( 'Left Sidebar', 'hey-azora' ); ?></option>
							<option value="none" <?php selected( $opts['sidebar_position'], 'none' ); ?>><?php esc_html_e( 'No Sidebar (Single Column)', 'hey-azora' ); ?></option>
						</select>
					</div>

					<div class="hey-azora-field hey-azora-field-checkboxes">
						<label>
							<input type="checkbox" id="hey-azora-borderless" name="hey_azora_options[borderless]" value="1" <?php checked( $opts['borderless'], 1 ); ?> />
							<span><?php esc_html_e( 'Non-Border Glass Cards', 'hey-azora' ); ?></span>
						</label>
						<label>
							<input type="checkbox" id="hey-azora-ambient-glow" name="hey_azora_options[ambient_glow]" value="1" <?php checked( $opts['ambient_glow'], 1 ); ?> />
							<span><?php esc_html_e( 'Smooth Radial Peach Ambient Glow', 'hey-azora' ); ?></span>
						</label>
					</div>

					<div class="hey-azora-field">
						<label for="hey-azora-box-radius">
							<?php esc_html_e( 'Corner Radius', 'hey-azora' ); ?>
							<output id="hey-azora-box-radius-out" for="hey-azora-box-radius"><?php echo esc_html( (int) $opts['box_radius'] ); ?>px</output>
						</label>
						<input type="range" id="hey-azora-box-radius" name="hey_azora_options[box_radius]" min="0" max="32" step="1" value="<?php echo esc_attr( (int) $opts['box_radius'] ); ?>" data-unit="px" />
					</div>

					<div class="hey-azora-field">
						<label for="hey-azora-surface-opacity">
							<?php esc_html_e( 'Surface Opacity', 'hey-azora' ); ?>
							<output id="hey-azora-surface-opacity-out" for="hey-azora-surface-opacity"><?php echo esc_html( (int) $opts['surface_opacity'] ); ?>%</output>
						</label>
						<input type="range" id="hey-azora-surface-opacity" name="hey_azora_options[surface_opacity]" min="10" max="100" step="1" value="<?php echo esc_attr( (int) $opts['surface_opacity'] ); ?>" data-unit="%" />
					</div>

					<div class="hey-azora-field">
						<label for="hey-azora-glass-blur">
							<?php esc_html_e( 'Backdrop Glass Blur', 'hey-azora' ); ?>
							<output id="hey-azora-glass-blur-out" for="hey-azora-glass-blur"><?php echo esc_html( (int) $opts['glass_blur'] ); ?>px</output>
						</label>
						<input type="range" id="hey-azora-glass-blur" name="hey_azora_options[glass_blur]" min="0" max="32" step="1" value="<?php echo esc_attr( (int) $opts['glass_blur'] ); ?>" data-unit="px" />
					</div>
				</div>

				<h3><?php esc_html_e( 'Palette Tokens (WCAG AA Defaults)', 'hey-azora' ); ?></h3>
				<div class="hey-azora-color-grid">
					<?php
					$color_labels = array(
						'bg_color'      => __( 'Canvas Background', 'hey-azora' ),
						'surface_color' => __( 'Glass Surface Tint', 'hey-azora' ),
						'accent_color'  => __( 'Primary Accent', 'hey-azora' ),
						'accent_hover'  => __( 'Accent Hover', 'hey-azora' ),
						'heading_color' => __( 'Heading Ink', 'hey-azora' ),
						'body_color'    => __( 'Body Text', 'hey-azora' ),
						'muted_color'   => __( 'Muted Metadata', 'hey-azora' ),
					);
					foreach ( $color_labels as $color_key => $color_label ) :
						?>
						<div class="hey-azora-color-item">
							<label for="hey-azora-<?php echo esc_attr( $color_key ); ?>"><?php echo esc_html( $color_label ); ?></label>
							<input
								type="text"
								id="hey-azora-<?php echo esc_attr( $color_key ); ?>"
								name="hey_azora_options[<?php echo esc_attr( $color_key ); ?>]"
								value="<?php echo esc_attr( $opts[ $color_key ] ); ?>"
								class="hey-azora-color-picker"
								data-color-key="<?php echo esc_attr( $color_key ); ?>"
							/>
						</div>
					<?php endforeach; ?>
				</div>
			</div>

			<div class="hey-azora-admin-card">
				<h2><?php esc_html_e( '2. Azora Product Showcase & Certifications', 'hey-azora' ); ?></h2>

				<div class="hey-azora-field-grid">
					<div class="hey-azora-field hey-azora-field-checkboxes">
						<label>
							<input type="checkbox" name="hey_azora_options[show_front_showcase]" value="1" <?php checked( $opts['show_front_showcase'], 1 ); ?> />
							<span><?php esc_html_e( 'Enable Azora Mouth Spray Showcase on Front Page', 'hey-azora' ); ?></span>
						</label>
						<label>
							<input type="checkbox" name="hey_azora_options[slideshow_autoplay]" value="1" <?php checked( $opts['slideshow_autoplay'], 1 ); ?> />
							<span><?php esc_html_e( 'Auto-play Front Page Hero Slideshow', 'hey-azora' ); ?></span>
						</label>
						<label>
							<input type="checkbox" name="hey_azora_options[show_front_journal]" value="1" <?php checked( $opts['show_front_journal'], 1 ); ?> />
							<span><?php esc_html_e( 'Show Latest Journal Posts Section on Front Page', 'hey-azora' ); ?></span>
						</label>
					</div>

					<div class="hey-azora-field">
						<label for="hey-azora-brand-subtitle"><?php esc_html_e( 'Header Wordmark Subtitle', 'hey-azora' ); ?></label>
						<input type="text" id="hey-azora-brand-subtitle" name="hey_azora_options[brand_subtitle]" value="<?php echo esc_attr( $opts['brand_subtitle'] ); ?>" class="regular-text" />
					</div>

					<div class="hey-azora-field">
						<label for="hey-azora-header-cta-label"><?php esc_html_e( 'Header CTA Button Label', 'hey-azora' ); ?></label>
						<input type="text" id="hey-azora-header-cta-label" name="hey_azora_options[header_cta_label]" value="<?php echo esc_attr( $opts['header_cta_label'] ); ?>" class="regular-text" />
					</div>

					<div class="hey-azora-field">
						<label for="hey-azora-header-cta-url"><?php esc_html_e( 'Header CTA URL or #Anchor', 'hey-azora' ); ?></label>
						<input type="text" id="hey-azora-header-cta-url" name="hey_azora_options[header_cta_url]" value="<?php echo esc_attr( $opts['header_cta_url'] ); ?>" class="regular-text" />
					</div>

					<div class="hey-azora-field">
						<label for="hey-azora-hero-eyebrow"><?php esc_html_e( 'Hero Eyebrow Pill', 'hey-azora' ); ?></label>
						<input type="text" id="hey-azora-hero-eyebrow" name="hey_azora_options[hero_eyebrow]" value="<?php echo esc_attr( $opts['hero_eyebrow'] ); ?>" class="regular-text" />
					</div>

					<div class="hey-azora-field">
						<label for="hey-azora-hero-title"><?php esc_html_e( 'Hero Headline (H1)', 'hey-azora' ); ?></label>
						<input type="text" id="hey-azora-hero-title" name="hey_azora_options[hero_title]" value="<?php echo esc_attr( $opts['hero_title'] ); ?>" class="regular-text" />
					</div>

					<div class="hey-azora-field hey-azora-field-full">
						<label for="hey-azora-hero-intro"><?php esc_html_e( 'Hero Product Story', 'hey-azora' ); ?></label>
						<textarea id="hey-azora-hero-intro" name="hey_azora_options[hero_intro]" rows="3" class="large-text"><?php echo esc_textarea( $opts['hero_intro'] ); ?></textarea>
					</div>

					<div class="hey-azora-field">
						<label for="hey-azora-hero-primary-label"><?php esc_html_e( 'Hero Primary CTA Label', 'hey-azora' ); ?></label>
						<input type="text" id="hey-azora-hero-primary-label" name="hey_azora_options[hero_primary_label]" value="<?php echo esc_attr( $opts['hero_primary_label'] ); ?>" class="regular-text" />
					</div>

					<div class="hey-azora-field">
						<label for="hey-azora-hero-primary-url"><?php esc_html_e( 'Hero Primary CTA URL / #Anchor', 'hey-azora' ); ?></label>
						<input type="text" id="hey-azora-hero-primary-url" name="hey_azora_options[hero_primary_url]" value="<?php echo esc_attr( $opts['hero_primary_url'] ); ?>" class="regular-text" />
					</div>

					<div class="hey-azora-field">
						<label for="hey-azora-hero-secondary-label"><?php esc_html_e( 'Hero Secondary CTA Label', 'hey-azora' ); ?></label>
						<input type="text" id="hey-azora-hero-secondary-label" name="hey_azora_options[hero_secondary_label]" value="<?php echo esc_attr( $opts['hero_secondary_label'] ); ?>" class="regular-text" />
					</div>

					<div class="hey-azora-field">
						<label for="hey-azora-hero-secondary-url"><?php esc_html_e( 'Hero Secondary CTA URL / #Anchor', 'hey-azora' ); ?></label>
						<input type="text" id="hey-azora-hero-secondary-url" name="hey_azora_options[hero_secondary_url]" value="<?php echo esc_attr( $opts['hero_secondary_url'] ); ?>" class="regular-text" />
					</div>

					<div class="hey-azora-field">
						<label for="hey-azora-product-variant"><?php esc_html_e( 'Product Variant', 'hey-azora' ); ?></label>
						<input type="text" id="hey-azora-product-variant" name="hey_azora_options[product_variant]" value="<?php echo esc_attr( $opts['product_variant'] ); ?>" class="regular-text" />
					</div>

					<div class="hey-azora-field">
						<label for="hey-azora-product-volume"><?php esc_html_e( 'Net Volume (Isi)', 'hey-azora' ); ?></label>
						<input type="text" id="hey-azora-product-volume" name="hey_azora_options[product_volume]" value="<?php echo esc_attr( $opts['product_volume'] ); ?>" class="regular-text" />
					</div>

					<div class="hey-azora-field">
						<label for="hey-azora-product-bpom"><?php esc_html_e( 'BPOM Registration Number', 'hey-azora' ); ?></label>
						<input type="text" id="hey-azora-product-bpom" name="hey_azora_options[product_bpom]" value="<?php echo esc_attr( $opts['product_bpom'] ); ?>" class="regular-text" />
					</div>

					<div class="hey-azora-field">
						<label for="hey-azora-product-halal"><?php esc_html_e( 'HALAL Certificate Number', 'hey-azora' ); ?></label>
						<input type="text" id="hey-azora-product-halal" name="hey_azora_options[product_halal]" value="<?php echo esc_attr( $opts['product_halal'] ); ?>" class="regular-text" />
					</div>

					<div class="hey-azora-field hey-azora-field-full">
						<label for="hey-azora-product-occasions"><?php esc_html_e( 'Recommended Occasions (Cocok Untuk)', 'hey-azora' ); ?></label>
						<input type="text" id="hey-azora-product-occasions" name="hey_azora_options[product_occasions]" value="<?php echo esc_attr( $opts['product_occasions'] ); ?>" class="large-text" />
					</div>

					<div class="hey-azora-field">
						<label for="hey-azora-quote-lead"><?php esc_html_e( 'Vibe Banner Lead Line', 'hey-azora' ); ?></label>
						<input type="text" id="hey-azora-quote-lead" name="hey_azora_options[product_quote_lead]" value="<?php echo esc_attr( $opts['product_quote_lead'] ); ?>" class="regular-text" />
					</div>

					<div class="hey-azora-field">
						<label for="hey-azora-quote-body"><?php esc_html_e( 'Vibe Banner Quote', 'hey-azora' ); ?></label>
						<input type="text" id="hey-azora-quote-body" name="hey_azora_options[product_quote_body]" value="<?php echo esc_attr( $opts['product_quote_body'] ); ?>" class="regular-text" />
					</div>

					<div class="hey-azora-field">
						<label for="hey-azora-journal-heading"><?php esc_html_e( 'Journal Section Heading', 'hey-azora' ); ?></label>
						<input type="text" id="hey-azora-journal-heading" name="hey_azora_options[journal_heading]" value="<?php echo esc_attr( $opts['journal_heading'] ); ?>" class="regular-text" />
					</div>

					<div class="hey-azora-field">
						<label for="hey-azora-footer-tagline"><?php esc_html_e( 'Footer Brand Tagline', 'hey-azora' ); ?></label>
						<input type="text" id="hey-azora-footer-tagline" name="hey_azora_options[footer_tagline]" value="<?php echo esc_attr( $opts['footer_tagline'] ); ?>" class="regular-text" />
					</div>
				</div>
			</div>

			<div class="hey-azora-admin-card">
				<h2><?php esc_html_e( '3. Product Visuals (WordPress Media Library)', 'hey-azora' ); ?></h2>
				<p class="description">
					<?php esc_html_e( 'Leave empty to use the bundled Azora Mouth Spray product visuals, or choose replacement images from your Media Library.', 'hey-azora' ); ?>
				</p>

				<div class="hey-azora-media-grid">
					<?php
					foreach ( $media_fields as $media_key => $media_meta ) :
						$att_id      = absint( $opts[ $media_key ] );
						$preview_url = $att_id ? wp_get_attachment_image_url( $att_id, 'medium' ) : $media_meta['default'];
						if ( ! $preview_url ) {
							$preview_url = $media_meta['default'];
						}
						?>
						<div class="hey-azora-media-card" data-default-src="<?php echo esc_url( $media_meta['default'] ); ?>">
							<strong><?php echo esc_html( $media_meta['label'] ); ?></strong>
							<div class="hey-azora-media-preview">
								<img src="<?php echo esc_url( $preview_url ); ?>" alt="" width="240" height="240" />
							</div>
							<input type="hidden" class="hey-azora-media-id" name="hey_azora_options[<?php echo esc_attr( $media_key ); ?>]" value="<?php echo esc_attr( $att_id ); ?>" />
							<div class="hey-azora-media-actions">
								<button type="button" class="button hey-azora-media-select"><?php esc_html_e( 'Choose Image', 'hey-azora' ); ?></button>
								<button type="button" class="button-link hey-azora-media-reset"><?php esc_html_e( 'Reset Default', 'hey-azora' ); ?></button>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
			</div>

			<div class="hey-azora-admin-card">
				<h2><?php esc_html_e( '4. Official Store Packages & Order Links', 'hey-azora' ); ?></h2>
				<p class="description">
					<?php esc_html_e( 'Add your Shopee, Tokopedia, TikTok Shop, WhatsApp, or WooCommerce links to activate direct buy buttons on the product cards.', 'hey-azora' ); ?>
				</p>

				<div class="hey-azora-field-grid">
					<div class="hey-azora-field">
						<label for="hey-azora-single-label"><?php esc_html_e( 'Single Pack Title', 'hey-azora' ); ?></label>
						<input type="text" id="hey-azora-single-label" name="hey_azora_options[single_pack_label]" value="<?php echo esc_attr( $opts['single_pack_label'] ); ?>" class="regular-text" />
					</div>
					<div class="hey-azora-field">
						<label for="hey-azora-single-price"><?php esc_html_e( 'Single Pack Price (Optional)', 'hey-azora' ); ?></label>
						<input type="text" id="hey-azora-single-price" name="hey_azora_options[single_pack_price]" value="<?php echo esc_attr( $opts['single_pack_price'] ); ?>" placeholder="Rp 39.000" class="regular-text" />
					</div>
					<div class="hey-azora-field hey-azora-field-full">
						<label for="hey-azora-single-note"><?php esc_html_e( 'Single Pack Description', 'hey-azora' ); ?></label>
						<input type="text" id="hey-azora-single-note" name="hey_azora_options[single_pack_note]" value="<?php echo esc_attr( $opts['single_pack_note'] ); ?>" class="large-text" />
					</div>
					<div class="hey-azora-field">
						<label for="hey-azora-bundle-label"><?php esc_html_e( 'Bundling Pack Title', 'hey-azora' ); ?></label>
						<input type="text" id="hey-azora-bundle-label" name="hey_azora_options[bundle_pack_label]" value="<?php echo esc_attr( $opts['bundle_pack_label'] ); ?>" class="regular-text" />
					</div>
					<div class="hey-azora-field">
						<label for="hey-azora-bundle-price"><?php esc_html_e( 'Bundling Pack Price (Optional)', 'hey-azora' ); ?></label>
						<input type="text" id="hey-azora-bundle-price" name="hey_azora_options[bundle_pack_price]" value="<?php echo esc_attr( $opts['bundle_pack_price'] ); ?>" placeholder="Rp 69.000" class="regular-text" />
					</div>
					<div class="hey-azora-field hey-azora-field-full">
						<label for="hey-azora-bundle-note"><?php esc_html_e( 'Bundling Pack Description', 'hey-azora' ); ?></label>
						<input type="text" id="hey-azora-bundle-note" name="hey_azora_options[bundle_pack_note]" value="<?php echo esc_attr( $opts['bundle_pack_note'] ); ?>" class="large-text" />
					</div>
					<div class="hey-azora-field">
						<label for="hey-azora-shopee-url"><?php esc_html_e( 'Shopee Official Store URL', 'hey-azora' ); ?></label>
						<input type="url" id="hey-azora-shopee-url" name="hey_azora_options[shopee_url]" value="<?php echo esc_attr( $opts['shopee_url'] ); ?>" placeholder="https://shopee.co.id/..." class="regular-text" />
					</div>
					<div class="hey-azora-field">
						<label for="hey-azora-tiktok-url"><?php esc_html_e( 'TikTok Shop URL', 'hey-azora' ); ?></label>
						<input type="url" id="hey-azora-tiktok-url" name="hey_azora_options[tiktok_shop_url]" value="<?php echo esc_attr( $opts['tiktok_shop_url'] ); ?>" placeholder="https://shop.tiktok.com/..." class="regular-text" />
					</div>
					<div class="hey-azora-field">
						<label for="hey-azora-tokopedia-url"><?php esc_html_e( 'Tokopedia Official Store URL', 'hey-azora' ); ?></label>
						<input type="url" id="hey-azora-tokopedia-url" name="hey_azora_options[tokopedia_url]" value="<?php echo esc_attr( $opts['tokopedia_url'] ); ?>" placeholder="https://www.tokopedia.com/..." class="regular-text" />
					</div>
					<div class="hey-azora-field">
						<label for="hey-azora-whatsapp-url"><?php esc_html_e( 'WhatsApp Order URL', 'hey-azora' ); ?></label>
						<input type="url" id="hey-azora-whatsapp-url" name="hey_azora_options[whatsapp_url]" value="<?php echo esc_attr( $opts['whatsapp_url'] ); ?>" placeholder="https://wa.me/62..." class="regular-text" />
					</div>
					<div class="hey-azora-field hey-azora-field-full">
						<label for="hey-azora-custom-shop-url"><?php esc_html_e( 'Custom Checkout / WooCommerce Shop URL', 'hey-azora' ); ?></label>
						<input type="url" id="hey-azora-custom-shop-url" name="hey_azora_options[custom_shop_url]" value="<?php echo esc_attr( $opts['custom_shop_url'] ); ?>" placeholder="https://..." class="large-text" />
					</div>
				</div>
			</div>

			<?php submit_button( __( 'Save Azora Settings', 'hey-azora' ) ); ?>
		</form>
	</div>
	<?php
}
