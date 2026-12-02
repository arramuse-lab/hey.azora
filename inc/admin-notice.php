<?php
/**
 * WordPress.org Section 6-Compliant Dismissible Onboarding Notice.
 *
 * Zero activation redirect, permanent user-meta dismissal with nonce, and automatic
 * reset on after_switch_theme.
 *
 * @package Azora
 */

defined( 'ABSPATH' ) || exit;

/**
 * Reset notice dismissal when Azora is re-activated.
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
 */
function hey_azora_render_onboarding_notice() {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}

	if ( get_user_meta( get_current_user_id(), 'hey_azora_dismissed_welcome', true ) ) {
		return;
	}

	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $screen || ! in_array( $screen->id, array( 'dashboard', 'themes', 'appearance_page_hey-azora-settings' ), true ) ) {
		return;
	}

	$settings_url   = admin_url( 'themes.php?page=hey-azora-settings' );
	$logo_url       = admin_url( 'customize.php?autofocus[control]=custom_logo' );
	$dismiss_url    = wp_nonce_url(
		add_query_arg( 'hey_azora_dismiss_welcome', '1' ),
		'hey_azora_dismiss_welcome_action'
	);
	$woo_search_url = admin_url( 'plugin-install.php?s=woocommerce&tab=search&type=term' );
	?>
	<div class="notice notice-info" style="padding:14px 18px;border-left-color:#bd4014;position:relative;">
		<p style="margin:0 0 8px;font-size:14px;">
			<strong><?php esc_html_e( 'Welcome to Azora — Fresh Breath On The Go!', 'hey-azora' ); ?></strong>
			<?php esc_html_e( 'Upload your official Azora brand logo via Site Identity and customize presets, product visuals, and marketplace links in Azora Settings.', 'hey-azora' ); ?>
		</p>
		<p style="margin:0;display:flex;flex-wrap:wrap;gap:8px;align-items:center;">
			<a class="button button-primary" href="<?php echo esc_url( $logo_url ); ?>">
				<?php esc_html_e( 'Upload Brand Logo', 'hey-azora' ); ?>
			</a>
			<a class="button button-secondary" href="<?php echo esc_url( $settings_url ); ?>">
				<?php esc_html_e( 'Open Azora Settings', 'hey-azora' ); ?>
			</a>
			<?php if ( ! class_exists( 'WooCommerce' ) ) : ?>
				<a class="button button-secondary" href="<?php echo esc_url( $woo_search_url ); ?>">
					<?php esc_html_e( 'Browse WooCommerce on WordPress.org', 'hey-azora' ); ?>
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
