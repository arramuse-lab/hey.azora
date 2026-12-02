<?php
/**
 * Plugin Name: Hey Azora Companion
 * Plugin URI: https://github.com/arramuse-lab/hey.azora/tree/companion-plugin
 * Description: Optional Technical SEO, connected Schema.org @graph JSON-LD (including Azora Mouth Spray Product schema & WooCommerce MerchantReturnPolicy), dynamic /llms.txt Agentic Browsing, 5-plugin Auto-Yield, and opt-in Core Web Vitals trimming for WordPress.
 * Version: 1.0.0
 * Requires at least: 6.4
 * Requires PHP: 7.4
 * Author: Arramuse Lab
 * Author URI: https://github.com/arramuse-lab
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: hey-azora-companion
 * Domain Path: /languages
 *
 * @package HeyAzoraCompanion
 */

defined( 'ABSPATH' ) || exit;

define( 'HEY_AZORA_COMPANION_VERSION', '1.0.0' );
define( 'HEY_AZORA_COMPANION_DIR', plugin_dir_path( __FILE__ ) );
define( 'HEY_AZORA_COMPANION_FILE', __FILE__ );

/**
 * Load plugin text domain.
 */
function hey_azora_companion_load_textdomain() {
	load_plugin_textdomain(
		'hey-azora-companion',
		false,
		dirname( plugin_basename( __FILE__ ) ) . '/languages'
	);
}
add_action( 'init', 'hey_azora_companion_load_textdomain' );

require_once HEY_AZORA_COMPANION_DIR . 'includes/settings.php';
require_once HEY_AZORA_COMPANION_DIR . 'includes/seo.php';
require_once HEY_AZORA_COMPANION_DIR . 'includes/agentic.php';
require_once HEY_AZORA_COMPANION_DIR . 'includes/performance.php';

/**
 * Add quick Settings link on the WordPress Plugins screen.
 *
 * @param string[] $links Existing action links.
 * @return string[]
 */
function hey_azora_companion_plugin_action_links( $links ) {
	$settings_link = sprintf(
		'<a href="%1$s">%2$s</a>',
		esc_url( admin_url( 'options-general.php?page=hey-azora-companion' ) ),
		esc_html__( 'Settings', 'hey-azora-companion' )
	);
	array_unshift( $links, $settings_link );
	return $links;
}
add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), 'hey_azora_companion_plugin_action_links' );
