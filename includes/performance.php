<?php
/**
 * Opt-In Performance & Core Head/CSS Trimming.
 *
 * Strictly opt-in via Settings -> Hey Azora Companion.
 *
 * @package HeyAzoraCompanion
 */

defined( 'ABSPATH' ) || exit;

/**
 * Optionally remove legacy emoji scripts and unneeded head discovery tags.
 */
function hey_azora_companion_trim_head() {
	$opts = hey_azora_companion_get_options();
	if ( empty( $opts['perf_disable_emojis'] ) ) {
		return;
	}

	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
	remove_action( 'admin_print_styles', 'print_emoji_styles' );
	remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
	remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
	remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
	remove_action( 'wp_head', 'wp_generator' );
	remove_action( 'wp_head', 'rsd_link' );
	remove_action( 'wp_head', 'wlwmanifest_link' );
	remove_action( 'wp_head', 'wp_shortlink_wp_head' );
}
add_action( 'init', 'hey_azora_companion_trim_head' );

/**
 * Optionally dequeue core block CSS on non-singular listing views.
 */
function hey_azora_companion_trim_block_css() {
	if ( is_admin() || is_singular() ) {
		return;
	}

	$opts = hey_azora_companion_get_options();
	if ( empty( $opts['perf_trim_block_css'] ) ) {
		return;
	}

	wp_dequeue_style( 'wp-block-library' );
	wp_dequeue_style( 'wp-block-library-theme' );
	wp_dequeue_style( 'wc-blocks-style' );
	wp_dequeue_style( 'classic-theme-styles' );
	wp_dequeue_style( 'global-styles' );
}
add_action( 'wp_enqueue_scripts', 'hey_azora_companion_trim_block_css', 100 );
