<?php
/**
 * Hey Azora Companion — Settings Screen & Option Helpers.
 *
 * @package HeyAzoraCompanion
 */

defined( 'ABSPATH' ) || exit;

/**
 * Return default companion plugin options.
 *
 * @return array<string, mixed>
 */
function hey_azora_companion_default_options() {
	return array(
		'seo_enabled'           => 1,
		'llms_enabled'          => 1,
		'product_schema_front'  => 1,
		'return_policy_enabled' => 1,
		'return_country'        => 'ID',
		'return_days'           => 7,
		'return_fees'           => 'https://schema.org/FreeReturn',
		'perf_disable_emojis'   => 0,
		'perf_trim_block_css'   => 0,
	);
}

/**
 * Get merged companion options.
 *
 * @return array<string, mixed>
 */
function hey_azora_companion_get_options() {
	$defaults = hey_azora_companion_default_options();
	$saved    = get_option( 'hey_azora_companion_options', array() );
	if ( ! is_array( $saved ) ) {
		$saved = array();
	}
	return wp_parse_args( $saved, $defaults );
}

/**
 * Sanitize companion options.
 *
 * @param mixed $input Raw option input.
 * @return array<string, mixed>
 */
function hey_azora_companion_sanitize_options( $input ) {
	$defaults = hey_azora_companion_default_options();
	if ( ! is_array( $input ) ) {
		return $defaults;
	}

	$clean = array();
	$flags = array(
		'seo_enabled',
		'llms_enabled',
		'product_schema_front',
		'return_policy_enabled',
		'perf_disable_emojis',
		'perf_trim_block_css',
	);
	foreach ( $flags as $flag ) {
		$clean[ $flag ] = ! empty( $input[ $flag ] ) ? 1 : 0;
	}

	$country                 = isset( $input['return_country'] ) ? strtoupper( preg_replace( '/[^a-zA-Z]/', '', (string) wp_unslash( $input['return_country'] ) ) ) : $defaults['return_country'];
	$clean['return_country'] = ( 2 === strlen( $country ) ) ? $country : $defaults['return_country'];

	$clean['return_days'] = isset( $input['return_days'] ) ? max( 1, min( 365, (int) $input['return_days'] ) ) : $defaults['return_days'];

	$allowed_fees         = array(
		'https://schema.org/FreeReturn',
		'https://schema.org/ReturnShippingFees',
		'https://schema.org/RestockingFees',
	);
	$fee                  = isset( $input['return_fees'] ) ? esc_url_raw( wp_unslash( $input['return_fees'] ) ) : $defaults['return_fees'];
	$clean['return_fees'] = in_array( $fee, $allowed_fees, true ) ? $fee : $defaults['return_fees'];

	return $clean;
}

/**
 * Register settings via WordPress Settings API.
 */
function hey_azora_companion_register_settings() {
	register_setting(
		'hey_azora_companion_group',
		'hey_azora_companion_options',
		array(
			'type'              => 'array',
			'sanitize_callback' => 'hey_azora_companion_sanitize_options',
			'default'           => hey_azora_companion_default_options(),
		)
	);
}
add_action( 'admin_init', 'hey_azora_companion_register_settings' );

/**
 * Add Settings -> Hey Azora Companion page.
 */
function hey_azora_companion_add_menu() {
	add_options_page(
		__( 'Hey Azora Companion', 'hey-azora-companion' ),
		__( 'Hey Azora Companion', 'hey-azora-companion' ),
		'manage_options',
		'hey-azora-companion',
		'hey_azora_companion_render_settings_page'
	);
}
add_action( 'admin_menu', 'hey_azora_companion_add_menu' );

/**
 * Render Settings -> Hey Azora Companion page.
 */
function hey_azora_companion_render_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$opts         = hey_azora_companion_get_options();
	$active_seo   = hey_azora_companion_detect_seo_plugin_name();
	$llms_preview = home_url( '/llms.txt' );
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Hey Azora Companion — Technical SEO & Performance', 'hey-azora-companion' ); ?></h1>

		<?php if ( '' !== $active_seo ) : ?>
			<div class="notice notice-info inline">
				<p>
					<?php
					printf(
						/* translators: %s: active SEO plugin name. */
						esc_html__( '5-Plugin Auto-Yield Active: %s is detected, so Hey Azora Companion automatically yields meta tags, canonicals, Open Graph, and Schema.org JSON-LD to avoid duplicate output.', 'hey-azora-companion' ),
						'<strong>' . esc_html( $active_seo ) . '</strong>'
					);
					?>
				</p>
			</div>
		<?php endif; ?>

		<?php settings_errors(); ?>

		<form method="post" action="options.php">
			<?php settings_fields( 'hey_azora_companion_group' ); ?>

			<table class="form-table" role="presentation">
				<tbody>
					<tr>
						<th scope="row"><?php esc_html_e( 'Technical SEO & Schema @graph', 'hey-azora-companion' ); ?></th>
						<td>
							<label>
								<input type="checkbox" name="hey_azora_companion_options[seo_enabled]" value="1" <?php checked( $opts['seo_enabled'], 1 ); ?> />
								<?php esc_html_e( 'Enable meta descriptions, non-singular canonicals, robots rules, Open Graph, Twitter Cards, and connected Schema.org @graph JSON-LD (auto-yields to Yoast, Rank Math, AIOSEO, SEOPress, and TSF).', 'hey-azora-companion' ); ?>
							</label>
						</td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'Front Page Product Schema', 'hey-azora-companion' ); ?></th>
						<td>
							<label>
								<input type="checkbox" name="hey_azora_companion_options[product_schema_front]" value="1" <?php checked( $opts['product_schema_front'], 1 ); ?> />
								<?php esc_html_e( 'Include Azora Mouth Spray (Peach Pop 10 mL, BPOM & HALAL) Product & HowTo nodes inside the Front Page Schema.org @graph.', 'hey-azora-companion' ); ?>
							</label>
						</td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'Agentic Browsing (/llms.txt)', 'hey-azora-companion' ); ?></th>
						<td>
							<label>
								<input type="checkbox" name="hey_azora_companion_options[llms_enabled]" value="1" <?php checked( $opts['llms_enabled'], 1 ); ?> />
								<?php esc_html_e( 'Serve a dynamic Markdown /llms.txt index (yields automatically if a physical llms.txt file exists).', 'hey-azora-companion' ); ?>
							</label>
							<p class="description">
								<a href="<?php echo esc_url( $llms_preview ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $llms_preview ); ?></a>
							</p>
						</td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'WooCommerce MerchantReturnPolicy', 'hey-azora-companion' ); ?></th>
						<td>
							<label>
								<input type="checkbox" name="hey_azora_companion_options[return_policy_enabled]" value="1" <?php checked( $opts['return_policy_enabled'], 1 ); ?> />
								<?php esc_html_e( 'Enrich WooCommerce Product Offer JSON-LD with MerchantReturnPolicy.', 'hey-azora-companion' ); ?>
							</label>
							<p style="margin-top:8px;">
								<label for="hey-azora-ret-country"><?php esc_html_e( 'Country (ISO-2):', 'hey-azora-companion' ); ?></label>
								<input type="text" id="hey-azora-ret-country" name="hey_azora_companion_options[return_country]" value="<?php echo esc_attr( $opts['return_country'] ); ?>" maxlength="2" style="width:60px;" />
								<label for="hey-azora-ret-days" style="margin-left:12px;"><?php esc_html_e( 'Return Window (days):', 'hey-azora-companion' ); ?></label>
								<input type="number" id="hey-azora-ret-days" name="hey_azora_companion_options[return_days]" value="<?php echo esc_attr( (int) $opts['return_days'] ); ?>" min="1" max="365" style="width:80px;" />
								<label for="hey-azora-ret-fees" style="margin-left:12px;"><?php esc_html_e( 'Return Fees:', 'hey-azora-companion' ); ?></label>
								<select id="hey-azora-ret-fees" name="hey_azora_companion_options[return_fees]">
									<option value="https://schema.org/FreeReturn" <?php selected( $opts['return_fees'], 'https://schema.org/FreeReturn' ); ?>><?php esc_html_e( 'Free Return', 'hey-azora-companion' ); ?></option>
									<option value="https://schema.org/ReturnShippingFees" <?php selected( $opts['return_fees'], 'https://schema.org/ReturnShippingFees' ); ?>><?php esc_html_e( 'Return Shipping Fees', 'hey-azora-companion' ); ?></option>
									<option value="https://schema.org/RestockingFees" <?php selected( $opts['return_fees'], 'https://schema.org/RestockingFees' ); ?>><?php esc_html_e( 'Restocking Fees', 'hey-azora-companion' ); ?></option>
								</select>
							</p>
						</td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'Opt-In Performance Trimming', 'hey-azora-companion' ); ?></th>
						<td>
							<p>
								<label>
									<input type="checkbox" name="hey_azora_companion_options[perf_disable_emojis]" value="1" <?php checked( $opts['perf_disable_emojis'], 1 ); ?> />
									<?php esc_html_e( 'Remove legacy WordPress emoji scripts and extra head links (generator, RSD, WLW, shortlink).', 'hey-azora-companion' ); ?>
								</label>
							</p>
							<p>
								<label>
									<input type="checkbox" name="hey_azora_companion_options[perf_trim_block_css]" value="1" <?php checked( $opts['perf_trim_block_css'], 1 ); ?> />
									<?php esc_html_e( 'Dequeue unused core block CSS on non-singular listing/front views.', 'hey-azora-companion' ); ?>
								</label>
							</p>
						</td>
					</tr>
				</tbody>
			</table>

			<?php submit_button( __( 'Save Companion Settings', 'hey-azora-companion' ) ); ?>
		</form>
	</div>
	<?php
}
