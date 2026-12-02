<?php
/**
 * Theme Footer Template.
 *
 * Includes official Azora HD logo, Badan POM & Halal Indonesia official emblems,
 * BPOM/HALAL registration chips, Footer Menu, and native Social Links Menu.
 *
 * @package Azora
 */

defined( 'ABSPATH' ) || exit;

$hey_azora_opts          = hey_azora_get_options();
$hey_azora_svg           = hey_azora_allowed_svg_tags();
$hey_azora_site_name     = get_bloginfo( 'name' );
$hey_azora_brand_label   = '' !== trim( (string) $hey_azora_site_name ) ? $hey_azora_site_name : 'AZORA Official Store';
$hey_azora_cert_logo_id  = isset( $hey_azora_opts['footer_cert_logo_id'] ) ? absint( $hey_azora_opts['footer_cert_logo_id'] ) : 0;
$hey_azora_cert_logo_url = hey_azora_get_product_visual_url( $hey_azora_cert_logo_id, 'badan-pom-halal-emblems.png' );
$hey_azora_is_dark       = hey_azora_is_dark_scheme( $hey_azora_opts );
$hey_azora_logo_file     = $hey_azora_is_dark ? 'azora-logo-light.png' : 'azora-logo-dark.png';
$hey_azora_logo_url      = get_template_directory_uri() . '/assets/images/' . $hey_azora_logo_file;
?>
	<footer class="hey-azora-footer" role="contentinfo">
		<div class="hey-azora-container">
			<div class="hey-azora-footer-card hey-azora-glass">
				<div class="hey-azora-footer-brand">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="hey-azora-brand-logo-link" rel="home">
						<img
							src="<?php echo esc_url( $hey_azora_logo_url ); ?>"
							alt="<?php echo esc_attr( $hey_azora_brand_label ); ?>"
							width="240"
							height="35"
							class="hey-azora-brand-logo-img hey-azora-footer-logo-img"
							loading="lazy"
							decoding="async"
						/>
					</a>
					<?php if ( '' !== trim( (string) $hey_azora_opts['footer_tagline'] ) ) : ?>
						<p class="hey-azora-footer-tagline"><?php echo esc_html( $hey_azora_opts['footer_tagline'] ); ?></p>
					<?php endif; ?>
					<div class="hey-azora-footer-certs">
						<?php if ( '' !== trim( (string) $hey_azora_opts['product_bpom'] ) ) : ?>
							<span class="hey-azora-cert-chip">
								<?php echo wp_kses( hey_azora_icon_svg( 'shield-check', 15 ), $hey_azora_svg ); ?>
								<span><?php echo esc_html( 'BPOM: ' . $hey_azora_opts['product_bpom'] ); ?></span>
							</span>
						<?php endif; ?>
						<?php if ( '' !== trim( (string) $hey_azora_opts['product_halal'] ) ) : ?>
							<span class="hey-azora-cert-chip">
								<?php echo wp_kses( hey_azora_icon_svg( 'check-circle', 15 ), $hey_azora_svg ); ?>
								<span><?php echo esc_html( 'HALAL: ' . $hey_azora_opts['product_halal'] ); ?></span>
							</span>
						<?php endif; ?>
					</div>
				</div>

				<div class="hey-azora-footer-emblem-col">
					<div class="hey-azora-footer-emblem-box">
						<img
							src="<?php echo esc_url( $hey_azora_cert_logo_url ); ?>"
							alt="<?php esc_attr_e( 'Logo Badan POM dan Halal Indonesia', 'hey-azora' ); ?>"
							width="240"
							height="127"
							class="hey-azora-footer-emblem-img"
							loading="lazy"
							decoding="async"
						/>
					</div>
					<span class="hey-azora-footer-emblem-caption">
						<?php esc_html_e( 'Terdaftar Resmi BPOM & Bersertifikat HALAL Indonesia', 'hey-azora' ); ?>
					</span>
				</div>

				<div class="hey-azora-footer-nav-col">
					<?php
					if ( has_nav_menu( 'footer' ) ) {
						wp_nav_menu(
							array(
								'theme_location'       => 'footer',
								'menu_class'           => 'hey-azora-footer-menu',
								'container'            => 'nav',
								'container_aria_label' => __( 'Footer Navigation', 'hey-azora' ),
								'depth'                => 1,
							)
						);
					}
					hey_azora_render_social_menu( 'orb' );
					?>
				</div>
			</div>

			<div class="hey-azora-footer-bottom">
				<p class="hey-azora-copyright">
					<?php
					printf(
						/* translators: 1: current year, 2: site name. */
						esc_html__( '© %1$s %2$s. All rights reserved.', 'hey-azora' ),
						esc_html( wp_date( 'Y' ) ),
						esc_html( $hey_azora_brand_label )
					);
					?>
				</p>
				<?php if ( '' !== trim( (string) $hey_azora_opts['product_quote_body'] ) ) : ?>
					<p class="hey-azora-footer-credit">
						<?php echo esc_html( $hey_azora_opts['product_quote_body'] ); ?>
					</p>
				<?php endif; ?>
			</div>
		</div>
	</footer>
</div><!-- .hey-azora-site -->

<?php wp_footer(); ?>
</body>
</html>
