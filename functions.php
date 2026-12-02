<?php
/**
 * Azora Theme Bootstrap.
 *
 * Keeps functions.php strictly thin by loading modular theme components.
 *
 * @package Azora
 */

defined( 'ABSPATH' ) || exit;

if ( ! defined( 'HEY_AZORA_VERSION' ) ) {
	define( 'HEY_AZORA_VERSION', wp_get_theme( get_template() )->get( 'Version' ) );
}

require_once get_template_directory() . '/inc/settings.php';
require_once get_template_directory() . '/inc/setup.php';
require_once get_template_directory() . '/inc/breadcrumbs.php';
require_once get_template_directory() . '/inc/performance.php';
require_once get_template_directory() . '/inc/block-styles-patterns.php';
require_once get_template_directory() . '/inc/admin-notice.php';
