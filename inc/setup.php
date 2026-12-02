<?php
/**
 * Azora Theme Setup, Asset Enqueues, Menus, SVG Icons, and Helpers.
 *
 * @package Azora
 */

defined( 'ABSPATH' ) || exit;

/**
 * Set content width early on after_setup_theme priority 0.
 */
function hey_azora_set_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'hey_azora_content_width', 820 );
}
add_action( 'after_setup_theme', 'hey_azora_set_content_width', 0 );

/**
 * Register core WordPress theme supports, image sizes, and nav menus.
 */
function hey_azora_setup() {
	load_theme_textdomain( 'hey-azora', get_template_directory() . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'wp-block-styles' );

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
			'navigation-widgets',
		)
	);

	add_theme_support(
		'custom-logo',
		array(
			'height'      => 80,
			'width'       => 240,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	add_theme_support(
		'custom-header',
		array(
			'width'       => 1440,
			'height'      => 340,
			'flex-width'  => true,
			'flex-height' => true,
			'header-text' => false,
		)
	);

	add_theme_support(
		'custom-background',
		array(
			'default-color' => 'fff1e8',
		)
	);

	add_theme_support( 'woocommerce' );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );

	add_editor_style( 'assets/css/editor-style.css' );

	set_post_thumbnail_size( 800, 600, true );
	add_image_size( 'hey-azora-card', 640, 480, true );
	add_image_size( 'hey-azora-story', 540, 640, true );
	add_image_size( 'hey-azora-thumb', 160, 160, true );

	register_nav_menus(
		array(
			'primary' => __( 'Primary Menu', 'hey-azora' ),
			'social'  => __( 'Social Links Menu', 'hey-azora' ),
			'footer'  => __( 'Footer Menu', 'hey-azora' ),
		)
	);
}
add_action( 'after_setup_theme', 'hey_azora_setup' );

/**
 * Register sidebar widget area.
 */
function hey_azora_widgets_init() {
	register_sidebar(
		array(
			'name'          => __( 'Journal Sidebar', 'hey-azora' ),
			'id'            => 'hey-azora-sidebar',
			'description'   => __( 'Displayed beside blog listings, archives, and single posts when sidebar is enabled.', 'hey-azora' ),
			'before_widget' => '<section id="%1$s" class="hey-azora-widget hey-azora-glass %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="hey-azora-widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'hey_azora_widgets_init' );

/**
 * Enqueue front-end stylesheet, dynamic CSS tokens, and deferred vanilla JS.
 */
function hey_azora_enqueue_assets() {
	wp_enqueue_style(
		'hey-azora-theme',
		get_template_directory_uri() . '/assets/css/theme.css',
		array(),
		HEY_AZORA_VERSION
	);

	wp_add_inline_style( 'hey-azora-theme', hey_azora_build_dynamic_css() );

	wp_enqueue_script(
		'hey-azora-main',
		get_template_directory_uri() . '/assets/js/main.js',
		array(),
		HEY_AZORA_VERSION,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'hey_azora_enqueue_assets' );

/**
 * Append theme layout and preset classes to <body>.
 *
 * @param string[] $classes Existing body classes.
 * @return string[]
 */
function hey_azora_body_classes( $classes ) {
	$opts = hey_azora_get_options();

	$classes[] = 'hey-azora-preset-' . sanitize_html_class( $opts['preset'] );
	$classes[] = 'hey-azora-sidebar-' . sanitize_html_class( $opts['sidebar_position'] );

	if ( ! empty( $opts['borderless'] ) ) {
		$classes[] = 'hey-azora-borderless';
	}
	if ( ! empty( $opts['ambient_glow'] ) ) {
		$classes[] = 'hey-azora-glow';
	}
	if ( hey_azora_is_dark_scheme( $opts ) ) {
		$classes[] = 'hey-azora-dark';
	}

	return $classes;
}
add_filter( 'body_class', 'hey_azora_body_classes' );

/**
 * Return post title with accessible (Untitled) fallback for untitled posts.
 *
 * @param int|WP_Post|null $post Optional post ID or object.
 * @return string
 */
function hey_azora_get_post_title( $post = null ) {
	$title = get_the_title( $post );
	$plain = trim( wp_strip_all_tags( (string) $title ) );

	if ( '' === $plain ) {
		return __( '(Untitled)', 'hey-azora' );
	}

	return $title;
}

/**
 * Strict wp_kses() allowlist for bundled inline SVG icons.
 *
 * @return array<string, array<string, bool>>
 */
function hey_azora_allowed_svg_tags() {
	return array(
		'svg'      => array(
			'xmlns'       => true,
			'viewbox'     => true,
			'width'       => true,
			'height'      => true,
			'fill'        => true,
			'stroke'      => true,
			'stroke-width'=> true,
			'stroke-linecap'  => true,
			'stroke-linejoin' => true,
			'class'       => true,
			'aria-hidden' => true,
			'focusable'   => true,
		),
		'path'     => array(
			'd'            => true,
			'fill'         => true,
			'stroke'       => true,
			'stroke-width' => true,
		),
		'circle'   => array(
			'cx'           => true,
			'cy'           => true,
			'r'            => true,
			'fill'         => true,
			'stroke'       => true,
			'stroke-width' => true,
		),
		'rect'     => array(
			'x'            => true,
			'y'            => true,
			'width'        => true,
			'height'       => true,
			'rx'           => true,
			'ry'           => true,
			'fill'         => true,
			'stroke'       => true,
			'stroke-width' => true,
		),
		'line'     => array(
			'x1'           => true,
			'y1'           => true,
			'x2'           => true,
			'y2'           => true,
			'stroke'       => true,
			'stroke-width' => true,
		),
		'polyline' => array(
			'points'       => true,
			'fill'         => true,
			'stroke'       => true,
			'stroke-width' => true,
		),
	);
}

/**
 * Return an original local inline SVG icon by name.
 *
 * @param string $name Icon identifier.
 * @param int    $size Pixel dimensions.
 * @return string
 */
function hey_azora_icon_svg( $name, $size = 20 ) {
	$s     = absint( $size );
	$attrs = sprintf(
		'xmlns="http://www.w3.org/2000/svg" width="%1$d" height="%1$d" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"',
		$s
	);

	$icons = array(
		'menu'          => '<line x1="3" y1="7" x2="21" y2="7"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="17" x2="21" y2="17"/>',
		'close'         => '<line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>',
		'search'        => '<circle cx="11" cy="11" r="7"/><line x1="20" y1="20" x2="16.2" y2="16.2"/>',
		'arrow-right'   => '<line x1="5" y1="12" x2="19" y2="12"/><polyline points="13 6 19 12 13 18"/>',
		'chevron-left'  => '<polyline points="15 18 9 12 15 6"/>',
		'chevron-right' => '<polyline points="9 6 15 12 9 18"/>',
		'sparkles'      => '<path d="M12 3l1.7 4.3L18 9l-4.3 1.7L12 15l-1.7-4.3L6 9l4.3-1.7L12 3z"/><path d="M19 14l.9 2.1L22 17l-2.1.9L19 20l-.9-2.1L16 17l2.1-.9L19 14z"/>',
		'pocket'        => '<rect x="5" y="3" width="14" height="18" rx="4"/><line x1="9" y1="8" x2="15" y2="8"/><circle cx="12" cy="15" r="2"/>',
		'peach'         => '<path d="M12 20c4.8 0 8-3.4 8-7.8 0-3.8-2.6-6.2-5.4-6.2-1.2 0-2.1.4-2.6 1.1-.5-.7-1.4-1.1-2.6-1.1C6.6 6 4 8.4 4 12.2 4 16.6 7.2 20 12 20z"/><path d="M12 6.8C12 4.4 13.8 3 16 3c0 2.1-1.4 3.8-4 3.8z"/>',
		'leaf'          => '<path d="M5 19c8 0 14-5.5 14-14-8.5 0-14 6-14 14z"/><path d="M5 19l7-7"/>',
		'bag'           => '<path d="M6 8h12l1 12H5L6 8z"/><path d="M9 8V6a3 3 0 0 1 6 0v2"/>',
		'droplet'       => '<path d="M12 3s6 6.4 6 11a6 6 0 1 1-12 0c0-4.6 6-11 6-11z"/>',
		'shield-check'  => '<path d="M12 3l7 3v5c0 4.8-3 8.4-7 10-4-1.6-7-5.2-7-10V6l7-3z"/><polyline points="9 12 11.2 14.2 15.5 9.8"/>',
		'check-circle'  => '<circle cx="12" cy="12" r="9"/><polyline points="8.5 12.2 10.8 14.5 15.5 9.5"/>',
		'video'         => '<rect x="3" y="6" width="13" height="12" rx="2"/><path d="M16 10l5-3v10l-5-3v-4z"/>',
		'camera'        => '<path d="M4 8h3l2-2h6l2 2h3v11H4V8z"/><circle cx="12" cy="13.5" r="3"/>',
		'receipt'       => '<path d="M6 3h12v18l-2.5-1.6L13 21l-2.5-1.6L8 21l-2-1.3V3z"/><line x1="9" y1="8" x2="15" y2="8"/><line x1="9" y1="12" x2="15" y2="12"/>',
		'instagram'     => '<rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.4" cy="6.6" r="1"/>',
		'tiktok'        => '<path d="M14 4v10.2a3.8 3.8 0 1 1-3-3.7V7.4a7 7 0 1 0 6 6.8V8.4a6.2 6.2 0 0 0 3.5 1.1V6.5A3.6 3.6 0 0 1 17 4h-3z"/>',
		'youtube'       => '<rect x="3" y="6" width="18" height="12" rx="3"/><path d="M10 9.5l5 2.5-5 2.5v-5z"/>',
		'facebook'      => '<path d="M15 4h-2.5A3.5 3.5 0 0 0 9 7.5V10H7v3h2v7h3v-7h2.6l.6-3H12V7.8c0-.5.4-.8.9-.8H15V4z"/>',
		'x'             => '<path d="M4 4l16 16M20 4L4 20"/>',
		'linkedin'      => '<rect x="3" y="3" width="18" height="18" rx="3"/><line x1="8" y1="11" x2="8" y2="16"/><circle cx="8" cy="8" r="1"/><path d="M12 16v-5m0 2c0-1.2 1-2 2.2-2S16 11.8 16 13v3"/>',
		'github'        => '<path d="M9 19c-4 1.2-4-2-5.5-2.5M15 21v-3.5a3 3 0 0 0-.9-2.3c3-.3 6.1-1.5 6.1-6.5a5 5 0 0 0-1.4-3.5 4.7 4.7 0 0 0-.1-3.5s-1.1-.4-3.6 1.3a12.5 12.5 0 0 0-6.6 0C6 2.6 4.9 3 4.9 3a4.7 4.7 0 0 0-.1 3.5A5 5 0 0 0 3.4 10c0 5 3.1 6.2 6.1 6.5a3 3 0 0 0-.9 2.3V21"/>',
		'link'          => '<path d="M10 14a4 4 0 0 0 5.7 0l2.8-2.8a4 4 0 0 0-5.7-5.7L11 7.3"/><path d="M14 10a4 4 0 0 0-5.7 0l-2.8 2.8a4 4 0 0 0 5.7 5.7L13 16.7"/>',
	);

	$body = isset( $icons[ $name ] ) ? $icons[ $name ] : $icons['sparkles'];

	return '<svg ' . $attrs . '>' . $body . '</svg>';
}

/**
 * Infer social icon key from a menu URL host.
 *
 * @param string $url Menu item URL.
 * @return string
 */
function hey_azora_detect_social_icon( $url ) {
	$host = (string) wp_parse_url( $url, PHP_URL_HOST );
	$host = strtolower( preg_replace( '/^www\./', '', $host ) );

	$map = array(
		'instagram.com' => 'instagram',
		'tiktok.com'    => 'tiktok',
		'youtube.com'   => 'youtube',
		'youtu.be'      => 'youtube',
		'facebook.com'  => 'facebook',
		'fb.com'        => 'facebook',
		'x.com'         => 'x',
		'twitter.com'   => 'x',
		'linkedin.com'  => 'linkedin',
		'github.com'    => 'github',
	);

	foreach ( $map as $domain => $icon_name ) {
		if ( $host === $domain || substr( $host, -strlen( '.' . $domain ) ) === '.' . $domain ) {
			return $icon_name;
		}
	}

	return 'link';
}

/**
 * Render the native WordPress Social Links Menu cleanly.
 *
 * @param string $variant Visual variant: 'orb' or 'pill'.
 */
function hey_azora_render_social_menu( $variant = 'orb' ) {
	$locations = get_nav_menu_locations();
	if ( empty( $locations['social'] ) ) {
		return;
	}

	$items = wp_get_nav_menu_items( (int) $locations['social'] );
	if ( empty( $items ) || is_wp_error( $items ) ) {
		return;
	}

	$svg_allowed = hey_azora_allowed_svg_tags();
	$list_class  = 'hey-azora-social-list hey-azora-social-' . sanitize_html_class( $variant );
	?>
	<ul class="<?php echo esc_attr( $list_class ); ?>" aria-label="<?php esc_attr_e( 'Social Links', 'hey-azora' ); ?>">
		<?php
		foreach ( $items as $item ) :
			$url   = isset( $item->url ) ? $item->url : '';
			$label = isset( $item->title ) ? $item->title : '';
			if ( '' === $url ) {
				continue;
			}
			$icon = hey_azora_detect_social_icon( $url );
			?>
			<li>
				<a href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( $label ); ?>">
					<?php echo wp_kses( hey_azora_icon_svg( $icon, 18 ), $svg_allowed ); ?>
					<?php if ( 'pill' === $variant ) : ?>
						<span><?php echo esc_html( $label ); ?></span>
					<?php endif; ?>
				</a>
			</li>
		<?php endforeach; ?>
	</ul>
	<?php
}

/**
 * Clean fallback menu when no Primary Menu has been assigned yet.
 */
function hey_azora_fallback_nav() {
	$opts         = hey_azora_get_options();
	$show_product = ! empty( $opts['show_front_showcase'] );
	$home_url     = home_url( '/' );
	?>
	<ul id="hey-azora-primary-menu" class="hey-azora-nav-list">
		<li><a href="<?php echo esc_url( $home_url ); ?>"><?php esc_html_e( 'Home', 'hey-azora' ); ?></a></li>
		<?php if ( $show_product && is_front_page() ) : ?>
			<li><a href="#about"><?php esc_html_e( 'About', 'hey-azora' ); ?></a></li>
			<li><a href="#why-azora"><?php esc_html_e( 'Why Azora', 'hey-azora' ); ?></a></li>
			<li><a href="#ingredients"><?php esc_html_e( 'Ingredients', 'hey-azora' ); ?></a></li>
			<li><a href="#how-to-use"><?php esc_html_e( 'How to Use', 'hey-azora' ); ?></a></li>
			<li><a href="#order"><?php esc_html_e( 'Produk', 'hey-azora' ); ?></a></li>
		<?php else : ?>
			<?php
			$pages = get_pages(
				array(
					'number'      => 5,
					'sort_column' => 'menu_order,post_title',
					'post_status' => 'publish',
				)
			);
			foreach ( $pages as $page_item ) :
				?>
				<li><a href="<?php echo esc_url( get_permalink( $page_item->ID ) ); ?>"><?php echo esc_html( hey_azora_get_post_title( $page_item ) ); ?></a></li>
			<?php endforeach; ?>
		<?php endif; ?>
	</ul>
	<?php
}

/**
 * Resolve URL for either a Media Library attachment or a bundled theme image.
 *
 * @param int    $attachment_id Saved attachment ID (0 for theme default).
 * @param string $fallback_file Filename inside assets/images/.
 * @return string
 */
function hey_azora_get_product_visual_url( $attachment_id, $fallback_file ) {
	$att_id = absint( $attachment_id );
	if ( $att_id > 0 && wp_attachment_is_image( $att_id ) ) {
		$url = wp_get_attachment_image_url( $att_id, 'large' );
		if ( $url ) {
			return $url;
		}
	}

	return get_template_directory_uri() . '/assets/images/' . ltrim( $fallback_file, '/' );
}

/**
 * Render either a user-selected Media Library attachment or a bundled Azora WebP visual.
 *
 * @param int    $attachment_id Saved attachment ID (0 for theme default).
 * @param string $fallback_file Filename inside assets/images/.
 * @param string $alt           Accessible alt text.
 * @param bool   $is_lcp        Whether this image is the above-the-fold LCP image.
 * @param string $class         Optional CSS class.
 */
function hey_azora_render_product_visual( $attachment_id, $fallback_file, $alt, $is_lcp = false, $class = 'hey-azora-product-img' ) {
	$att_id = absint( $attachment_id );
	$attrs  = array(
		'class'    => $class,
		'alt'      => $alt,
		'loading'  => $is_lcp ? 'eager' : 'lazy',
		'decoding' => $is_lcp ? 'sync' : 'async',
	);

	if ( $is_lcp ) {
		$attrs['fetchpriority'] = 'high';
	}

	if ( $att_id > 0 && wp_attachment_is_image( $att_id ) ) {
		echo wp_get_attachment_image( $att_id, 'large', false, $attrs );
		return;
	}

	$src = get_template_directory_uri() . '/assets/images/' . ltrim( $fallback_file, '/' );
	printf(
		'<img src="%1$s" alt="%2$s" width="1024" height="1024" class="%3$s" loading="%4$s" decoding="%5$s"%6$s />',
		esc_url( $src ),
		esc_attr( $alt ),
		esc_attr( $class ),
		esc_attr( $attrs['loading'] ),
		esc_attr( $attrs['decoding'] ),
		$is_lcp ? ' fetchpriority="high"' : ''
	);
}

/**
 * Collect active Official Store order channels configured in Azora Settings.
 *
 * @param array<string, mixed> $opts Theme options.
 * @return array<int, array<string, string>>
 */
function hey_azora_get_store_channels( $opts ) {
	$channels = array();

	$map = array(
		'shopee_url'      => __( 'Shopee Official', 'hey-azora' ),
		'tiktok_shop_url' => __( 'TikTok Shop', 'hey-azora' ),
		'tokopedia_url'   => __( 'Tokopedia Official', 'hey-azora' ),
		'whatsapp_url'    => __( 'Order via WhatsApp', 'hey-azora' ),
		'custom_shop_url' => __( 'Official Web Store', 'hey-azora' ),
	);

	foreach ( $map as $key => $label ) {
		if ( ! empty( $opts[ $key ] ) ) {
			$channels[] = array(
				'label' => $label,
				'url'   => $opts[ $key ],
				'key'   => $key,
			);
		}
	}

	if ( empty( $channels ) && function_exists( 'wc_get_page_permalink' ) ) {
		$shop_url = wc_get_page_permalink( 'shop' );
		if ( $shop_url ) {
			$channels[] = array(
				'label' => __( 'Visit Official Store', 'hey-azora' ),
				'url'   => $shop_url,
				'key'   => 'woocommerce',
			);
		}
	}

	return $channels;
}
