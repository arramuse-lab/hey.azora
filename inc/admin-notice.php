<?php
/**
 * WordPress.org Section 6-Compliant Onboarding Notice & SEO Companion Status Bridge.
 *
 * Zero activation redirect, permanent user-meta dismissal with nonce, automatic
 * reset on after_switch_theme, and automatic hide when Hey Azora Companion or
 * any of the 5 major WordPress.org SEO plugins is active.
 *
 * @package Azora
 */

defined( 'ABSPATH' ) || exit;

/**
 * Return the 5 major WordPress.org SEO plugins supported by Auto-Yield.
 *
 * @return array<string, array<string, string>>
 */
function hey_azora_get_compatible_seo_plugins() {
	return array(
		'yoast'     => array(
			'name' => 'Yoast SEO',
			'slug' => 'wordpress-seo',
		),
		'rankmath'  => array(
			'name' => 'Rank Math SEO',
			'slug' => 'seo-by-rank-math',
		),
		'aioseo'    => array(
			'name' => 'All in One SEO',
			'slug' => 'all-in-one-seo-pack',
		),
		'seopress'  => array(
			'name' => 'SEOPress',
			'slug' => 'wp-seopress',
		),
		'tsf'       => array(
			'name' => 'The SEO Framework',
			'slug' => 'autodescription',
		),
	);
}

/**
 * Detect whether Hey Azora Companion or one of the 5 major SEO plugins is installed/active.
 *
 * @return array<string, mixed>
 */
function hey_azora_get_seo_companion_status() {
	$companion_file      = 'hey-azora-companion/hey-azora-companion.php';
	$companion_active    = defined( 'HEY_AZORA_COMPANION_VERSION' );
	$companion_installed = defined( 'WP_PLUGIN_DIR' ) && file_exists( WP_PLUGIN_DIR . '/' . $companion_file );

	$seo_plugin_name = '';
	if ( defined( 'WPSEO_VERSION' ) || class_exists( 'WPSEO_Frontend', false ) ) {
		$seo_plugin_name = 'Yoast SEO';
	} elseif ( defined( 'RANK_MATH_VERSION' ) || class_exists( 'RankMath', false ) ) {
		$seo_plugin_name = 'Rank Math SEO';
	} elseif ( defined( 'AIOSEO_VERSION' ) || function_exists( 'aioseo' ) ) {
		$seo_plugin_name = 'All in One SEO';
	} elseif ( defined( 'SEOPRESS_VERSION' ) || function_exists( 'seopress_init' ) ) {
		$seo_plugin_name = 'SEOPress';
	} elseif ( defined( 'THE_SEO_FRAMEWORK_VERSION' ) || function_exists( 'the_seo_framework' ) ) {
		$seo_plugin_name = 'The SEO Framework';
	}

	return array(
		'companion_active'    => $companion_active,
		'companion_installed' => $companion_installed,
		'companion_file'      => $companion_file,
		'seo_plugin_name'     => $seo_plugin_name,
	);
}

/**
 * Reset notice dismissal when Hey Azora is re-activated.
 */
function hey_azora_reset_onboarding_notice() {
	delete_user_meta( get_current_user_id(), 'hey_azora_dismissed_welcome' );
}
add_action( 'after_switch_theme', 'hey_azora_reset_onboarding_notice' );

/**
 * Handle permanent dismissal action with capability + nonce verification.
 */
function hey_azora_handle_dismiss_notice() {
	if ( ! isset( $_GET['hey_azora_dismiss_welcome'] ) || '1' !== sanitize_text_field( wp_unslash( $_GET['hey_azora_dismiss_welcome'] ) ) ) {
		return;
	}

	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}

	$nonce = isset( $_GET['_wpnonce'] ) ? sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ) : '';
	if ( ! wp_verify_nonce( $nonce, 'hey_azora_dismiss_welcome_action' ) ) {
		return;
	}

	update_user_meta( get_current_user_id(), 'hey_azora_dismissed_welcome', 1 );

	wp_safe_redirect( remove_query_arg( array( 'hey_azora_dismiss_welcome', '_wpnonce' ) ) );
	exit;
}
add_action( 'admin_init', 'hey_azora_handle_dismiss_notice' );

/**
 * Render dismissible onboarding banner on relevant WordPress admin screens.
 *
 * Auto-hides automatically whenever Hey Azora Companion or any of the 5 major SEO plugins is active.
 */
function hey_azora_render_onboarding_notice() {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}

	if ( get_user_meta( get_current_user_id(), 'hey_azora_dismissed_welcome', true ) ) {
		return;
	}

	$status = hey_azora_get_seo_companion_status();
	if ( $status['companion_active'] || '' !== $status['seo_plugin_name'] ) {
		return;
	}

	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $screen || ! in_array( $screen->id, array( 'dashboard', 'themes', 'plugins', 'appearance_page_hey-azora-settings' ), true ) ) {
		return;
	}

	$settings_url = admin_url( 'themes.php?page=hey-azora-settings' );
	$dismiss_url  = wp_nonce_url(
		add_query_arg( 'hey_azora_dismiss_welcome', '1' ),
		'hey_azora_dismiss_welcome_action'
	);
	$seo_search   = admin_url( 'plugin-install.php?s=seo&tab=search&type=term' );
	?>
	<div class="notice notice-info" style="padding:14px 18px;border-left-color:#bd4014;position:relative;">
		<p style="margin:0 0 8px;font-size:14px;">
			<strong><?php esc_html_e( 'Welcome to Hey Azora — Fresh Breath On The Go!', 'hey-azora' ); ?></strong>
			<?php esc_html_e( 'Customize Liquid Glass presets, hero slideshow, and official store links in Azora Settings. For Schema.org JSON-LD and meta descriptions, activate Hey Azora Companion or your preferred WordPress.org SEO plugin.', 'hey-azora' ); ?>
		</p>
		<p style="margin:0;display:flex;flex-wrap:wrap;gap:8px;align-items:center;">
			<a class="button button-primary" href="<?php echo esc_url( $settings_url ); ?>">
				<?php esc_html_e( 'Open Azora Settings', 'hey-azora' ); ?>
			</a>
			<?php if ( $status['companion_installed'] && current_user_can( 'activate_plugins' ) ) : ?>
				<?php
				$activate_url = wp_nonce_url(
					admin_url( 'plugins.php?action=activate&plugin=' . rawurlencode( $status['companion_file'] ) ),
					'activate-plugin_' . $status['companion_file']
				);
				?>
				<a class="button button-secondary" href="<?php echo esc_url( $activate_url ); ?>">
					<?php esc_html_e( 'Activate Hey Azora Companion', 'hey-azora' ); ?>
				</a>
			<?php else : ?>
				<a class="button button-secondary" href="<?php echo esc_url( $seo_search ); ?>">
					<?php esc_html_e( 'Browse SEO Plugins on WordPress.org', 'hey-azora' ); ?>
				</a>
			<?php endif; ?>
			<a class="button-link" href="<?php echo esc_url( $dismiss_url ); ?>" style="margin-left:8px;">
				<?php esc_html_e( 'Dismiss notice', 'hey-azora' ); ?>
			</a>
		</p>
	</div>
	<?php
}
add_action( 'admin_notices', 'hey_azora_render_onboarding_notice' );
