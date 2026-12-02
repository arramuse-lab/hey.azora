<?php
/**
 * Dynamic /llms.txt Markdown Endpoint for Agentic Browsing & AI Search Discovery.
 *
 * Yields automatically if a physical llms.txt file exists in ABSPATH.
 *
 * @package HeyAzoraCompanion
 */

defined( 'ABSPATH' ) || exit;

/**
 * Serve /llms.txt cleanly on parse_request priority 1.
 */
function hey_azora_companion_serve_llms_txt() {
	$opts = hey_azora_companion_get_options();
	if ( empty( $opts['llms_enabled'] ) ) {
		return;
	}

	if ( file_exists( ABSPATH . 'llms.txt' ) ) {
		return;
	}

	$req_uri  = isset( $_SERVER['REQUEST_URI'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '';
	$req_path = (string) wp_parse_url( $req_uri, PHP_URL_PATH );
	$base     = trailingslashit( (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH ) );

	if ( $req_path !== $base . 'llms.txt' ) {
		return;
	}

	status_header( 200 );
	header( 'Content-Type: text/plain; charset=utf-8' );
	header( 'X-Robots-Tag: noindex' );
	header( 'Cache-Control: public, max-age=3600' );

	$site_name = get_bloginfo( 'name' );
	$site_desc = get_bloginfo( 'description' );

	$lines   = array();
	$lines[] = '# ' . $site_name;
	$lines[] = '';
	$lines[] = '> ' . ( '' !== trim( (string) $site_desc ) ? $site_desc : 'Azora Mouth Spray — Fresh Breath, Anytime, Anywhere. Varian Peach Pop 10 mL dengan Xylitol, Peppermint, Propolis & Piper Betle Leaf Extract. BPOM NA18261400145 & HALAL MUI-LPPOM00150008750926.' );
	$lines[] = '';
	$lines[] = '## Featured Product';
	$lines[] = '- [Azora Mouth Spray — Peach Pop 10 mL](' . home_url( '/#order' ) . '): Pocket-size 10 mL mouth spray with Xylitol, Peppermint, Propolis & Piper Betle Leaf Extract (BPOM NA18261400145, HALAL MUI-LPPOM00150008750926).';
	$lines[] = '';

	$pages = get_pages(
		array(
			'number'      => 10,
			'post_status' => 'publish',
		)
	);
	if ( ! empty( $pages ) ) {
		$lines[] = '## Core Pages';
		foreach ( $pages as $page_obj ) {
			$lines[] = sprintf( '- [%s](%s)', get_the_title( $page_obj ), get_permalink( $page_obj ) );
		}
		$lines[] = '';
	}

	$categories = get_categories( array( 'hide_empty' => true, 'number' => 10 ) );
	if ( ! empty( $categories ) ) {
		$lines[] = '## Categories';
		foreach ( $categories as $cat ) {
			$lines[] = sprintf( '- [%s](%s)', $cat->name, get_category_link( $cat->term_id ) );
		}
		$lines[] = '';
	}

	$posts = get_posts(
		array(
			'numberposts' => 15,
			'post_status' => 'publish',
		)
	);
	if ( ! empty( $posts ) ) {
		$lines[] = '## Recent Articles';
		foreach ( $posts as $post_obj ) {
			$summary = hey_azora_companion_trim_description( $post_obj->post_excerpt ? $post_obj->post_excerpt : $post_obj->post_content, 120 );
			$lines[] = sprintf( '- [%s](%s): %s', get_the_title( $post_obj ), get_permalink( $post_obj ), $summary );
		}
		$lines[] = '';
	}

	echo implode( "\n", $lines ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Plain text Markdown response.
	exit;
}
add_action( 'parse_request', 'hey_azora_companion_serve_llms_txt', 1 );
