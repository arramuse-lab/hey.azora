<?php
/**
 * Front Page Section 1: Azora Mouth Spray Hero with Accessible 3-Slide Product Slideshow
 * & Certified BPOM/HALAL Trust Strip.
 *
 * Owns the sole <h1> when the Product Showcase is active on the front page.
 *
 * @package Azora
 */

defined( 'ABSPATH' ) || exit;

$hey_azora_opts     = hey_azora_get_options();
$hey_azora_svg      = hey_azora_allowed_svg_tags();
$hey_azora_autoplay = ! empty( $hey_azora_opts['slideshow_autoplay'] ) ? '1' : '0';

$hey_azora_slides = array(
	array(
		'att_id'   => $hey_azora_opts['hero_image_id'],
		'fallback' => 'azora-peach-pop-bundle.webp',
		'alt'      => __( 'Azora Mouth Spray Peach Pop 10 mL & Bundling 2 PCS', 'hey-azora' ),
		'badge'    => __( '01 / 03 • Bundling 2 PCS', 'hey-azora' ),
		'title'    => __( 'Peach Pop 10 mL — One Spray, Zero Worries', 'hey-azora' ),
	),
	array(
		'att_id'   => $hey_azora_opts['howto_image_id'],
		'fallback' => 'azora-how-to-use.webp',
		'alt'      => __( 'Cara pakai Azora Mouth Spray — Shake, Spray 1-2x, Fresh Breath Unlocked', 'hey-azora' ),
		'badge'    => __( '02 / 03 • How To Use', 'hey-azora' ),
		'title'    => __( 'Shake, Spray 1–2x — Instant Fresh Vibes', 'hey-azora' ),
	),
	array(
		'att_id'   => $hey_azora_opts['care_image_id'],
		'fallback' => 'azora-unboxing-care.webp',
		'alt'      => __( 'Azora Official Store Care dan Garansi Unboxing', 'hey-azora' ),
		'badge'    => __( '03 / 03 • Official Store Care', 'hey-azora' ),
		'title'    => __( '100% Original BPOM & HALAL — Garansi Resmi', 'hey-azora' ),
	),
);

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
				<div
					class="hey-azora-stage-card hey-azora-glass hey-azora-slideshow"
					role="region"
					aria-roledescription="carousel"
					aria-label="<?php esc_attr_e( 'Azora Mouth Spray Slideshow', 'hey-azora' ); ?>"
					data-hey-azora-slideshow
					data-autoplay="<?php echo esc_attr( $hey_azora_autoplay ); ?>"
				>
					<div class="hey-azora-slideshow-viewport">
						<div class="hey-azora-slideshow-track" data-slideshow-track>
							<?php foreach ( $hey_azora_slides as $hey_azora_s_idx => $hey_azora_slide ) : ?>
								<div
									class="hey-azora-slide <?php echo ( 0 === $hey_azora_s_idx ) ? 'is-active' : ''; ?>"
									role="group"
									aria-roledescription="slide"
									aria-label="<?php echo esc_attr( sprintf( '%1$d / %2$d: %3$s', $hey_azora_s_idx + 1, count( $hey_azora_slides ), $hey_azora_slide['title'] ) ); ?>"
									aria-hidden="<?php echo ( 0 === $hey_azora_s_idx ) ? 'false' : 'true'; ?>"
									data-slide-item
								>
									<?php
									hey_azora_render_product_visual(
										$hey_azora_slide['att_id'],
										$hey_azora_slide['fallback'],
										$hey_azora_slide['alt'],
										( 0 === $hey_azora_s_idx ),
										'hey-azora-stage-img'
									);
									?>
									<div class="hey-azora-slide-overlay">
										<span class="hey-azora-slide-badge"><?php echo esc_html( $hey_azora_slide['badge'] ); ?></span>
										<strong class="hey-azora-slide-title"><?php echo esc_html( $hey_azora_slide['title'] ); ?></strong>
									</div>
								</div>
							<?php endforeach; ?>
						</div>

						<button
							type="button"
							class="hey-azora-slide-arrow hey-azora-slide-prev"
							aria-label="<?php esc_attr_e( 'Previous slide', 'hey-azora' ); ?>"
							data-slide-prev
						>
							<?php echo wp_kses( hey_azora_icon_svg( 'chevron-left', 18 ), $hey_azora_svg ); ?>
						</button>
						<button
							type="button"
							class="hey-azora-slide-arrow hey-azora-slide-next"
							aria-label="<?php esc_attr_e( 'Next slide', 'hey-azora' ); ?>"
							data-slide-next
						>
							<?php echo wp_kses( hey_azora_icon_svg( 'chevron-right', 18 ), $hey_azora_svg ); ?>
						</button>
					</div>

					<div class="hey-azora-slideshow-footer">
						<div class="hey-azora-slide-dots" role="tablist" aria-label="<?php esc_attr_e( 'Choose a slide', 'hey-azora' ); ?>">
							<?php foreach ( $hey_azora_slides as $hey_azora_d_idx => $hey_azora_dot ) : ?>
								<button
									type="button"
									class="hey-azora-slide-dot <?php echo ( 0 === $hey_azora_d_idx ) ? 'is-active' : ''; ?>"
									role="tab"
									aria-selected="<?php echo ( 0 === $hey_azora_d_idx ) ? 'true' : 'false'; ?>"
									aria-label="<?php echo esc_attr( sprintf( /* translators: %d: slide number. */ __( 'Show slide %d', 'hey-azora' ), $hey_azora_d_idx + 1 ) ); ?>"
									data-slide-to="<?php echo esc_attr( $hey_azora_d_idx ); ?>"
								></button>
							<?php endforeach; ?>
						</div>

						<button
							type="button"
							class="hey-azora-slide-pause"
							aria-pressed="false"
							aria-label="<?php esc_attr_e( 'Pause slideshow', 'hey-azora' ); ?>"
							data-slide-toggle
							data-label-pause="<?php esc_attr_e( 'Pause slideshow', 'hey-azora' ); ?>"
							data-label-play="<?php esc_attr_e( 'Play slideshow', 'hey-azora' ); ?>"
						>
							<span class="hey-azora-pause-text" data-slide-toggle-text><?php esc_html_e( 'Pause', 'hey-azora' ); ?></span>
						</button>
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
