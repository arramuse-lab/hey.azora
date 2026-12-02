<?php
/**
 * Presentational Resource Preload Hints (Local WOFF2 Fonts & Above-the-Fold LCP Image).
 *
 * Strictly presentational: never removes WordPress core hooks or dequeues core block styles.
 *
 * @package Azora
 */

defined( 'ABSPATH' ) || exit;

/**
 * Emit preload <link> tags at wp_head priority 1 for local fonts and the LCP image.
 */
function hey_azora_preload_critical_assets() {
	$fonts_url = get_template_directory_uri() . '/assets/fonts';

	printf(
		'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin="anonymous" />' . "\n",
		esc_url( $fonts_url . '/plus-jakarta-sans-variable-latin.woff2' )
	);
	printf(
		'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin="anonymous" />' . "\n",
		esc_url( $fonts_url . '/cormorant-garamond-variable-latin.woff2' )
	);

	if ( is_404() ) {
		return;
	}

	$opts = hey_azora_get_options();

	// Front-page product showcase LCP visual.
	if ( is_front_page() && ! is_paged() && ! empty( $opts['show_front_showcase'] ) ) {
		$hero_att_id = absint( $opts['hero_image_id'] );
		if ( $hero_att_id > 0 && wp_attachment_is_image( $hero_att_id ) ) {
			$src    = wp_get_attachment_image_url( $hero_att_id, 'large' );
			$srcset = wp_get_attachment_image_srcset( $hero_att_id, 'large' );
			$sizes  = wp_get_attachment_image_sizes( $hero_att_id, 'large' );
			if ( $src ) {
				printf(
					'<link rel="preload" as="image" href="%1$s" fetchpriority="high"%2$s%3$s />' . "\n",
					esc_url( $src ),
					$srcset ? ' imagesrcset="' . esc_attr( $srcset ) . '"' : '',
					$sizes ? ' imagesizes="' . esc_attr( $sizes ) . '"' : ''
				);
			}
		} else {
			$fallback = get_template_directory_uri() . '/assets/images/azora-peach-pop-bundle.webp';
			printf(
				'<link rel="preload" as="image" href="%s" type="image/webp" fetchpriority="high" />' . "\n",
				esc_url( $fallback )
			);
		}
		return;
	}

	$thumb_id = 0;
	$size     = 'hey-azora-card';

	if ( is_singular() ) {
		$thumb_id = get_post_thumbnail_id( get_queried_object_id() );
		$size     = 'large';
	} elseif ( is_home() || is_archive() || is_search() ) {
		global $wp_query;
		if ( isset( $wp_query->posts[0] ) && $wp_query->posts[0] instanceof WP_Post ) {
			$thumb_id = get_post_thumbnail_id( $wp_query->posts[0]->ID );
		}
	}

	if ( $thumb_id > 0 ) {
		$src    = wp_get_attachment_image_url( $thumb_id, $size );
		$srcset = wp_get_attachment_image_srcset( $thumb_id, $size );
		$sizes  = wp_get_attachment_image_sizes( $thumb_id, $size );

		if ( $src ) {
			printf(
				'<link rel="preload" as="image" href="%1$s" fetchpriority="high"%2$s%3$s />' . "\n",
				esc_url( $src ),
				$srcset ? ' imagesrcset="' . esc_attr( $srcset ) . '"' : '',
				$sizes ? ' imagesizes="' . esc_attr( $sizes ) . '"' : ''
			);
		}
	}
}
add_action( 'wp_head', 'hey_azora_preload_critical_assets', 1 );
