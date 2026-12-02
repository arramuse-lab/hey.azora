<?php
/**
 * Front Page Section 1: Azora Mouth Spray Hero & Certified Trust Strip.
 *
 * Owns the sole <h1> when the Product Showcase is active on the front page.
 *
 * @package Azora
 */

defined( 'ABSPATH' ) || exit;

$hey_azora_opts = hey_azora_get_options();
$hey_azora_svg  = hey_azora_allowed_svg_tags();

$hey_azora_moments = array(
	__( 'Daily Use', 'hey-azora' ),
	__( 'Before Meeting', 'hey-azora' ),
	__( 'Habis Makan & Ngopi', 'hey-azora' ),
	__( 'Kuliah & Kerja', 'hey-azora' ),
	__( 'Date Time', 'hey-azora' ),
	__( 'Traveling & Hangout', 'hey-azora' ),
	__( 'On-The-Go Essential', 'hey-azora' ),
);
?>
<section class="hey-azora-hero" aria-labelledby="hey-azora-hero-heading">
	<div class="hey-azora-container">
		<div class="hey-azora-hero-grid">
			<div class="hey-azora-hero-copy">
				<?php if ( '' !== trim( (string) $hey_azora_opts['hero_eyebrow'] ) ) : ?>
					<p class="hey-azora-pill-badge">
						<?php echo wp_kses( hey_azora_icon_svg( 'sparkles', 15 ), $hey_azora_svg ); ?>
						<span><?php echo esc_html( $hey_azora_opts['hero_eyebrow'] ); ?></span>
					</p>
				<?php endif; ?>

				<h1 id="hey-azora-hero-heading" class="hey-azora-hero-title">
					<span class="hey-azora-hero-brand-kicker"><?php esc_html_e( 'Azora Mouth Spray', 'hey-azora' ); ?></span>
					<span class="hey-azora-hero-display"><?php echo esc_html( $hey_azora_opts['hero_title'] ); ?></span>
				</h1>

				<p class="hey-azora-hero-intro">
					<?php echo esc_html( $hey_azora_opts['hero_intro'] ); ?>
				</p>

				<div class="hey-azora-hero-actions">
					<?php if ( '' !== trim( (string) $hey_azora_opts['hero_primary_label'] ) && '' !== trim( (string) $hey_azora_opts['hero_primary_url'] ) ) : ?>
						<a class="hey-azora-btn hey-azora-btn-primary hey-azora-btn-lg" href="<?php echo esc_url( $hey_azora_opts['hero_primary_url'] ); ?>">
							<span><?php echo esc_html( $hey_azora_opts['hero_primary_label'] ); ?></span>
							<?php echo wp_kses( hey_azora_icon_svg( 'arrow-right', 18 ), $hey_azora_svg ); ?>
						</a>
					<?php endif; ?>

					<?php if ( '' !== trim( (string) $hey_azora_opts['hero_secondary_label'] ) && '' !== trim( (string) $hey_azora_opts['hero_secondary_url'] ) ) : ?>
						<a class="hey-azora-btn hey-azora-btn-ghost hey-azora-btn-lg" href="<?php echo esc_url( $hey_azora_opts['hero_secondary_url'] ); ?>">
							<?php echo esc_html( $hey_azora_opts['hero_secondary_label'] ); ?>
						</a>
					<?php endif; ?>
				</div>

				<div class="hey-azora-trust-strip" aria-label="<?php esc_attr_e( 'Product Certifications', 'hey-azora' ); ?>">
					<?php if ( '' !== trim( (string) $hey_azora_opts['product_bpom'] ) ) : ?>
						<div class="hey-azora-trust-item hey-azora-glass">
							<span class="hey-azora-trust-icon" aria-hidden="true">
								<?php echo wp_kses( hey_azora_icon_svg( 'shield-check', 20 ), $hey_azora_svg ); ?>
							</span>
							<div>
								<span class="hey-azora-trust-label"><?php esc_html_e( 'Terdaftar BPOM', 'hey-azora' ); ?></span>
								<strong class="hey-azora-trust-code"><?php echo esc_html( $hey_azora_opts['product_bpom'] ); ?></strong>
							</div>
						</div>
					<?php endif; ?>

					<?php if ( '' !== trim( (string) $hey_azora_opts['product_halal'] ) ) : ?>
						<div class="hey-azora-trust-item hey-azora-glass">
							<span class="hey-azora-trust-icon" aria-hidden="true">
								<?php echo wp_kses( hey_azora_icon_svg( 'check-circle', 20 ), $hey_azora_svg ); ?>
							</span>
							<div>
								<span class="hey-azora-trust-label"><?php esc_html_e( 'Tersertifikasi HALAL', 'hey-azora' ); ?></span>
								<strong class="hey-azora-trust-code"><?php echo esc_html( $hey_azora_opts['product_halal'] ); ?></strong>
							</div>
						</div>
					<?php endif; ?>
				</div>
			</div>

			<div class="hey-azora-hero-stage">
				<div class="hey-azora-stage-card hey-azora-glass">
					<div class="hey-azora-stage-media">
						<?php
						hey_azora_render_product_visual(
							$hey_azora_opts['hero_image_id'],
							'azora-peach-pop-bundle.webp',
							__( 'Azora Mouth Spray Peach Pop 10 mL pocket spray bottles', 'hey-azora' ),
							true,
							'hey-azora-stage-img'
						);
						?>
					</div>
					<div class="hey-azora-stage-bar">
						<div class="hey-azora-stage-spec">
							<span><?php esc_html_e( 'Varian', 'hey-azora' ); ?></span>
							<strong><?php echo esc_html( $hey_azora_opts['product_variant'] ); ?></strong>
						</div>
						<div class="hey-azora-stage-spec">
							<span><?php esc_html_e( 'Isi Bersih', 'hey-azora' ); ?></span>
							<strong><?php echo esc_html( $hey_azora_opts['product_volume'] ); ?></strong>
						</div>
						<div class="hey-azora-stage-spec">
							<span><?php esc_html_e( 'Formula', 'hey-azora' ); ?></span>
							<strong><?php esc_html_e( '4 Active Extracts', 'hey-azora' ); ?></strong>
						</div>
					</div>
				</div>
			</div>
		</div>

		<div class="hey-azora-moments-bar hey-azora-glass" aria-label="<?php esc_attr_e( 'Ideal Occasions', 'hey-azora' ); ?>">
			<ul class="hey-azora-moments-list">
				<?php foreach ( $hey_azora_moments as $hey_azora_moment ) : ?>
					<li>
						<span class="hey-azora-moment-dot" aria-hidden="true"></span>
						<span><?php echo esc_html( $hey_azora_moment ); ?></span>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</div>
</section>
