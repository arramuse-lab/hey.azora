<?php
/**
 * Technical SEO, 5-Plugin Auto-Yield, Open Graph, Twitter Cards,
 * Connected Schema.org @graph JSON-LD, and WooCommerce MerchantReturnPolicy.
 *
 * @package HeyAzoraCompanion
 */

defined( 'ABSPATH' ) || exit;

/**
 * Return the active major SEO plugin name if one is running.
 *
 * @return string
 */
function hey_azora_companion_detect_seo_plugin_name() {
	if ( defined( 'WPSEO_VERSION' ) || class_exists( 'WPSEO_Frontend', false ) ) {
		return 'Yoast SEO';
	}
	if ( defined( 'RANK_MATH_VERSION' ) || class_exists( 'RankMath', false ) ) {
		return 'Rank Math SEO';
	}
	if ( defined( 'AIOSEO_VERSION' ) || function_exists( 'aioseo' ) ) {
		return 'All in One SEO';
	}
	if ( defined( 'SEOPRESS_VERSION' ) || function_exists( 'seopress_init' ) ) {
		return 'SEOPress';
	}
	if ( defined( 'THE_SEO_FRAMEWORK_VERSION' ) || function_exists( 'the_seo_framework' ) ) {
		return 'The SEO Framework';
	}
	return '';
}

/**
 * Detect whether any of the 5 major WordPress.org SEO plugins is active.
 *
 * @return bool
 */
function hey_azora_companion_has_seo_plugin() {
	$detected = '' !== hey_azora_companion_detect_seo_plugin_name();
	return (bool) apply_filters( 'hey_azora_companion_has_seo_plugin', $detected );
}

/**
 * Check whether companion Technical SEO output should run.
 *
 * @return bool
 */
function hey_azora_companion_seo_is_enabled() {
	$opts    = hey_azora_companion_get_options();
	$enabled = ! empty( $opts['seo_enabled'] ) && ! hey_azora_companion_has_seo_plugin();
	return (bool) apply_filters( 'hey_azora_companion_enable_seo', $enabled );
}

/**
 * Clean and trim text on word boundaries to ~160 characters for meta descriptions.
 *
 * @param string $text   Raw text or HTML.
 * @param int    $length Max character length.
 * @return string
 */
function hey_azora_companion_trim_description( $text, $length = 160 ) {
	$text = strip_shortcodes( (string) $text );
	if ( function_exists( 'excerpt_remove_blocks' ) ) {
		$text = excerpt_remove_blocks( $text );
	}
	$text = wp_strip_all_tags( $text, true );
	$text = html_entity_decode( $text, ENT_QUOTES, 'UTF-8' );
	$text = trim( preg_replace( '/\s+/u', ' ', $text ) );

	$str_len = function_exists( 'mb_strlen' ) ? mb_strlen( $text, 'UTF-8' ) : strlen( $text );
	if ( $str_len <= $length ) {
		return $text;
	}

	$cut       = function_exists( 'mb_substr' ) ? mb_substr( $text, 0, $length, 'UTF-8' ) : substr( $text, 0, $length );
	$last_sp   = function_exists( 'mb_strrpos' ) ? mb_strrpos( $cut, ' ', 0, 'UTF-8' ) : strrpos( $cut, ' ' );
	if ( false !== $last_sp && $last_sp > (int) ( $length * 0.6 ) ) {
		$cut = function_exists( 'mb_substr' ) ? mb_substr( $cut, 0, $last_sp, 'UTF-8' ) : substr( $cut, 0, $last_sp );
	}

	return rtrim( $cut, ".,;:- \t\n\r" ) . '…';
}

/**
 * Resolve current page meta description.
 *
 * @return string
 */
function hey_azora_companion_get_description() {
	if ( is_singular() ) {
		$post = get_queried_object();
		if ( $post instanceof WP_Post ) {
			if ( '' !== trim( (string) $post->post_excerpt ) ) {
				return hey_azora_companion_trim_description( $post->post_excerpt );
			}
			if ( '' !== trim( (string) $post->post_content ) ) {
				return hey_azora_companion_trim_description( $post->post_content );
			}
		}
	} elseif ( is_category() || is_tag() || is_tax() ) {
		$term_desc = term_description();
		if ( '' !== trim( (string) $term_desc ) ) {
			return hey_azora_companion_trim_description( $term_desc );
		}
	}

	$site_desc = trim( (string) get_bloginfo( 'description' ) );
	if ( '' !== $site_desc && 'Just another WordPress site' !== $site_desc ) {
		return hey_azora_companion_trim_description( $site_desc );
	}

	return hey_azora_companion_trim_description(
		__( 'Azora Mouth Spray Peach Pop 10 mL dengan Xylitol, Peppermint, Propolis & Piper Betle Leaf Extract. Fresh Breath, Anytime, Anywhere. Terdaftar BPOM & HALAL Indonesia.', 'hey-azora-companion' )
	);
}

/**
 * Resolve canonical URL for current view (empty on search & 404).
 *
 * @return string
 */
function hey_azora_companion_get_current_url() {
	if ( is_search() || is_404() ) {
		return '';
	}
	if ( is_front_page() ) {
		return home_url( '/' );
	}
	if ( is_singular() ) {
		return (string) get_permalink( get_queried_object_id() );
	}
	if ( is_home() ) {
		$posts_page = (int) get_option( 'page_for_posts' );
		return $posts_page ? (string) get_permalink( $posts_page ) : home_url( '/' );
	}
	if ( is_category() || is_tag() || is_tax() ) {
		$link = get_term_link( get_queried_object() );
		return is_wp_error( $link ) ? '' : (string) $link;
	}
	if ( is_author() ) {
		return (string) get_author_posts_url( (int) get_queried_object_id() );
	}
	if ( is_post_type_archive() ) {
		$pt = get_query_var( 'post_type' );
		if ( is_array( $pt ) ) {
			$pt = reset( $pt );
		}
		return $pt ? (string) get_post_type_archive_link( $pt ) : '';
	}

	global $wp;
	return isset( $wp->request ) ? home_url( user_trailingslashit( $wp->request ) ) : home_url( '/' );
}

/**
 * Resolve primary image array (url, width, height, alt) for Open Graph & Schema.
 *
 * @return array<string, mixed>
 */
function hey_azora_companion_get_primary_image() {
	$thumb_id = 0;
	if ( is_singular() ) {
		$thumb_id = get_post_thumbnail_id( get_queried_object_id() );
	}

	if ( $thumb_id > 0 ) {
		$meta = wp_get_attachment_image_src( $thumb_id, 'large' );
		if ( is_array( $meta ) && ! empty( $meta[0] ) ) {
			return array(
				'url'    => $meta[0],
				'width'  => isset( $meta[1] ) ? (int) $meta[1] : 0,
				'height' => isset( $meta[2] ) ? (int) $meta[2] : 0,
				'alt'    => (string) get_post_meta( $thumb_id, '_wp_attachment_image_alt', true ),
			);
		}
	}

	// Graceful fallback to Hey Azora theme bundled hero image if present.
	$theme_hero = get_template_directory() . '/assets/images/azora-peach-pop-bundle.webp';
	if ( file_exists( $theme_hero ) ) {
		return array(
			'url'    => get_template_directory_uri() . '/assets/images/azora-peach-pop-bundle.webp',
			'width'  => 1024,
			'height' => 1024,
			'alt'    => __( 'Azora Mouth Spray Peach Pop 10 mL', 'hey-azora-companion' ),
		);
	}

	return array();
}

/**
 * Set noindex, follow on Search and 404 pages.
 *
 * @param array<string, mixed> $robots Robots directives.
 * @return array<string, mixed>
 */
function hey_azora_companion_filter_robots( $robots ) {
	if ( ! hey_azora_companion_seo_is_enabled() ) {
		return $robots;
	}

	if ( is_search() || is_404() ) {
		$robots['noindex'] = true;
		$robots['follow']  = true;
	}

	return $robots;
}
add_filter( 'wp_robots', 'hey_azora_companion_filter_robots' );

/**
 * Emit meta description, non-singular canonical, Open Graph, Twitter Cards, and Schema.org @graph JSON-LD.
 */
function hey_azora_companion_output_head_seo() {
	if ( ! hey_azora_companion_seo_is_enabled() ) {
		return;
	}

	$opts        = hey_azora_companion_get_options();
	$site_name   = get_bloginfo( 'name' );
	$title       = wp_get_document_title();
	$description = hey_azora_companion_get_description();
	$url         = hey_azora_companion_get_current_url();
	$image       = hey_azora_companion_get_primary_image();

	if ( '' !== $description ) {
		printf( '<meta name="description" content="%s" />' . "\n", esc_attr( $description ) );
	}

	// Non-singular canonical only (WordPress core handles singular rel_canonical).
	if ( ! is_singular() && '' !== $url ) {
		printf( '<link rel="canonical" href="%s" />' . "\n", esc_url( $url ) );
	}

	// Open Graph & Twitter Cards.
	$og_type = is_singular( 'post' ) ? 'article' : 'website';
	printf( '<meta property="og:locale" content="%s" />' . "\n", esc_attr( get_locale() ) );
	printf( '<meta property="og:type" content="%s" />' . "\n", esc_attr( $og_type ) );
	printf( '<meta property="og:site_name" content="%s" />' . "\n", esc_attr( $site_name ) );
	printf( '<meta property="og:title" content="%s" />' . "\n", esc_attr( $title ) );
	if ( '' !== $description ) {
		printf( '<meta property="og:description" content="%s" />' . "\n", esc_attr( $description ) );
	}
	if ( '' !== $url ) {
		printf( '<meta property="og:url" content="%s" />' . "\n", esc_url( $url ) );
	}
	if ( ! empty( $image['url'] ) ) {
		printf( '<meta property="og:image" content="%s" />' . "\n", esc_url( $image['url'] ) );
		if ( ! empty( $image['width'] ) ) {
			printf( '<meta property="og:image:width" content="%d" />' . "\n", absint( $image['width'] ) );
		}
		if ( ! empty( $image['height'] ) ) {
			printf( '<meta property="og:image:height" content="%d" />' . "\n", absint( $image['height'] ) );
		}
		if ( ! empty( $image['alt'] ) ) {
			printf( '<meta property="og:image:alt" content="%s" />' . "\n", esc_attr( $image['alt'] ) );
		}
	}

	if ( is_singular( 'post' ) ) {
		printf( '<meta property="article:published_time" content="%s" />' . "\n", esc_attr( get_the_date( DATE_W3C ) ) );
		printf( '<meta property="article:modified_time" content="%s" />' . "\n", esc_attr( get_the_modified_date( DATE_W3C ) ) );
	}

	printf( '<meta name="twitter:card" content="%s" />' . "\n", ! empty( $image['url'] ) ? 'summary_large_image' : 'summary' );
	printf( '<meta name="twitter:title" content="%s" />' . "\n", esc_attr( $title ) );
	if ( '' !== $description ) {
		printf( '<meta name="twitter:description" content="%s" />' . "\n", esc_attr( $description ) );
	}
	if ( ! empty( $image['url'] ) ) {
		printf( '<meta name="twitter:image" content="%s" />' . "\n", esc_url( $image['url'] ) );
	}

	// Connected Schema.org @graph JSON-LD.
	$home_url = home_url( '/' );
	$org_id   = $home_url . '#organization';
	$site_id  = $home_url . '#website';
	$page_url = '' !== $url ? $url : $home_url;
	$page_id  = $page_url . '#webpage';

	$org_node = array(
		'@type' => 'Organization',
		'@id'   => $org_id,
		'name'  => $site_name,
		'url'   => $home_url,
	);

	$logo_id = (int) get_theme_mod( 'custom_logo' );
	if ( $logo_id > 0 ) {
		$logo_src = wp_get_attachment_image_src( $logo_id, 'full' );
		if ( is_array( $logo_src ) && ! empty( $logo_src[0] ) ) {
			$org_node['logo'] = array(
				'@type'  => 'ImageObject',
				'url'    => $logo_src[0],
				'width'  => (int) $logo_src[1],
				'height' => (int) $logo_src[2],
			);
		}
	}

	$website_node = array(
		'@type'           => 'WebSite',
		'@id'             => $site_id,
		'url'             => $home_url,
		'name'            => $site_name,
		'publisher'       => array( '@id' => $org_id ),
		'potentialAction' => array(
			'@type'       => 'SearchAction',
			'target'      => $home_url . '?s={search_term_string}',
			'query-input' => 'required name=search_term_string',
		),
	);

	$webpage_type = 'WebPage';
	if ( is_archive() || is_home() ) {
		$webpage_type = 'CollectionPage';
	} elseif ( is_search() ) {
		$webpage_type = 'SearchResultsPage';
	} elseif ( is_author() ) {
		$webpage_type = 'ProfilePage';
	}

	$webpage_node = array(
		'@type'       => $webpage_type,
		'@id'         => $page_id,
		'url'         => $page_url,
		'name'        => $title,
		'description' => $description,
		'isPartOf'    => array( '@id' => $site_id ),
		'inLanguage'  => get_bloginfo( 'language' ),
	);

	$graph = array( $org_node, $website_node );

	if ( ! empty( $image['url'] ) ) {
		$img_id                            = $page_url . '#primaryimage';
		$webpage_node['primaryImageOfPage'] = array( '@id' => $img_id );
		$graph[]                           = array(
			'@type'  => 'ImageObject',
			'@id'    => $img_id,
			'url'    => $image['url'],
			'width'  => ! empty( $image['width'] ) ? (int) $image['width'] : 1024,
			'height' => ! empty( $image['height'] ) ? (int) $image['height'] : 1024,
		);
	}

	if ( function_exists( 'hey_azora_get_breadcrumb_items' ) ) {
		$crumbs = hey_azora_get_breadcrumb_items();
		if ( ! empty( $crumbs ) ) {
			$bc_id                      = $page_url . '#breadcrumb';
			$webpage_node['breadcrumb'] = array( '@id' => $bc_id );
			$list_items                 = array();
			foreach ( $crumbs as $pos => $crumb ) {
				$entry = array(
					'@type'    => 'ListItem',
					'position' => $pos + 1,
					'name'     => $crumb['label'],
				);
				if ( ! empty( $crumb['url'] ) ) {
					$entry['item'] = $crumb['url'];
				}
				$list_items[] = $entry;
			}
			$graph[] = array(
				'@type'           => 'BreadcrumbList',
				'@id'             => $bc_id,
				'itemListElement' => $list_items,
			);
		}
	}

	$graph[] = $webpage_node;

	// Front-page Azora Mouth Spray Product & HowTo nodes.
	if ( is_front_page() && ! empty( $opts['product_schema_front'] ) ) {
		$theme_opts = function_exists( 'hey_azora_get_options' ) ? hey_azora_get_options() : array();
		$variant    = ! empty( $theme_opts['product_variant'] ) ? $theme_opts['product_variant'] : 'Peach Pop';
		$volume     = ! empty( $theme_opts['product_volume'] ) ? $theme_opts['product_volume'] : '10 mL';
		$bpom       = ! empty( $theme_opts['product_bpom'] ) ? $theme_opts['product_bpom'] : 'NA18261400145';
		$halal      = ! empty( $theme_opts['product_halal'] ) ? $theme_opts['product_halal'] : 'MUI-LPPOM00150008750926';

		$product_node = array(
			'@type'              => 'Product',
			'@id'                => $home_url . '#product-azora-mouth-spray',
			'name'               => sprintf( 'Azora Mouth Spray %s (%s)', $variant, $volume ),
			'description'        => $description,
			'brand'              => array(
				'@type' => 'Brand',
				'name'  => 'Azora',
			),
			'sku'                => $bpom,
			'category'           => 'Oral Care / Mouth Spray',
			'additionalProperty' => array(
				array(
					'@type' => 'PropertyValue',
					'name'  => 'BPOM',
					'value' => $bpom,
				),
				array(
					'@type' => 'PropertyValue',
					'name'  => 'HALAL',
					'value' => $halal,
				),
				array(
					'@type' => 'PropertyValue',
					'name'  => 'Isi Bersih',
					'value' => $volume,
				),
				array(
					'@type' => 'PropertyValue',
					'name'  => 'Key Ingredients',
					'value' => 'Xylitol, Peppermint, Propolis, Piper Betle Leaf Extract',
				),
			),
		);
		if ( ! empty( $image['url'] ) ) {
			$product_node['image'] = $image['url'];
		}
		$graph[] = $product_node;
	}

	// Single post BlogPosting + Person author nodes.
	if ( is_singular( 'post' ) ) {
		$post_obj = get_queried_object();
		if ( $post_obj instanceof WP_Post ) {
			$author_id  = (int) $post_obj->post_author;
			$author_url = get_author_posts_url( $author_id );
			$person_id  = $author_url . '#person';

			$graph[] = array(
				'@type' => 'Person',
				'@id'   => $person_id,
				'name'  => get_the_author_meta( 'display_name', $author_id ),
				'url'   => $author_url,
			);

			$cats      = get_the_category( $post_obj->ID );
			$cat_names = ! empty( $cats ) ? wp_list_pluck( $cats, 'name' ) : array();
			$tags      = get_the_tags( $post_obj->ID );
			$tag_names = ( $tags && ! is_wp_error( $tags ) ) ? wp_list_pluck( $tags, 'name' ) : array();

			$article = array(
				'@type'            => 'BlogPosting',
				'@id'              => $page_url . '#article',
				'headline'         => get_the_title( $post_obj ),
				'datePublished'    => get_the_date( DATE_W3C, $post_obj ),
				'dateModified'     => get_the_modified_date( DATE_W3C, $post_obj ),
				'wordCount'        => str_word_count( wp_strip_all_tags( $post_obj->post_content ) ),
				'author'           => array( '@id' => $person_id ),
				'publisher'        => array( '@id' => $org_id ),
				'mainEntityOfPage' => array( '@id' => $page_id ),
			);
			if ( ! empty( $cat_names ) ) {
				$article['articleSection'] = $cat_names;
			}
			if ( ! empty( $tag_names ) ) {
				$article['keywords'] = implode( ', ', $tag_names );
			}
			if ( ! empty( $image['url'] ) ) {
				$article['image'] = array( '@id' => $page_url . '#primaryimage' );
			}
			$graph[] = $article;
		}
	}

	$payload = array(
		'@context' => 'https://schema.org',
		'@graph'   => $graph,
	);

	echo '<script type="application/ld+json">' . wp_json_encode( $payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n";
}
add_action( 'wp_head', 'hey_azora_companion_output_head_seo', 2 );

/**
 * Enrich WooCommerce Product Offer structured data with MerchantReturnPolicy.
 *
 * @param array<string, mixed> $markup Offer JSON-LD array.
 * @return array<string, mixed>
 */
function hey_azora_companion_wc_return_policy( $markup ) {
	if ( ! hey_azora_companion_seo_is_enabled() ) {
		return $markup;
	}
	$opts = hey_azora_companion_get_options();
	if ( empty( $opts['return_policy_enabled'] ) ) {
		return $markup;
	}

	$markup['hasMerchantReturnPolicy'] = array(
		'@type'                => 'MerchantReturnPolicy',
		'applicableCountry'    => $opts['return_country'],
		'returnPolicyCategory' => 'https://schema.org/MerchantReturnFiniteReturnWindow',
		'merchantReturnDays'   => (int) $opts['return_days'],
		'returnMethod'         => 'https://schema.org/ReturnByMail',
		'returnFees'           => $opts['return_fees'],
	);

	return $markup;
}
add_filter( 'woocommerce_structured_data_product_offer', 'hey_azora_companion_wc_return_policy' );
