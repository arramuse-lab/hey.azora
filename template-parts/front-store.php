<?php
/**
 * Front Page Section 5, 6 & 7: Interactive Azora Product Showcase, Official Store Packs,
 * Unboxing Care Guarantee & Vibe Quote.
 *
 * @package Azora
 */

defined( 'ABSPATH' ) || exit;

$hey_azora_opts     = hey_azora_get_options();
$hey_azora_svg      = hey_azora_allowed_svg_tags();
$hey_azora_channels = hey_azora_get_store_channels( $hey_azora_opts );

$hey_azora_gallery = array(
	array(
		'url'     => hey_azora_get_product_visual_url( $hey_azora_opts['hero_image_id'], 'azora-peach-pop-bundle.webp' ),
		'alt'     => __( 'Azora Mouth Spray Peach Pop 10 mL — Bundling 2 PCS', 'hey-azora' ),
		'caption' => __( 'Azora Mouth Spray — Peach Pop (10 mL & Bundling 2 PCS)', 'hey-azora' ),
		'label'   => __( 'Produk', 'hey-azora' ),
	),
	array(
		'url'     => hey_azora_get_product_visual_url( $hey_azora_opts['howto_image_id'], 'azora-how-to-use.webp' ),
		'alt'     => __( 'Cara pakai Azora Mouth Spray dalam 4 langkah mudah', 'hey-azora' ),
		'caption' => __( 'How To Use — Shake, Spray 1–2x, Fresh Breath Unlocked', 'hey-azora' ),
		'label'   => __( 'Cara Pakai', 'hey-azora' ),
	),
	array(
		'url'     => hey_azora_get_product_visual_url( $hey_azora_opts['care_image_id'], 'azora-unboxing-care.webp' ),
		'alt'     => __( 'Garansi layanan Azora Official Store dan panduan unboxing', 'hey-azora' ),
		'caption' => __( 'Official Store Care — Garansi Pengiriman & Unboxing', 'hey-azora' ),
		'label'   => __( 'Garansi', 'hey-azora' ),
	),
);

$hey_azora_single_price = trim( (string) $hey_azora_opts['single_pack_price'] );
$hey_azora_bundle_price = trim( (string) $hey_azora_opts['bundle_pack_price'] );

$hey_azora_care_steps = array(
	array(
		'icon'  => 'video',
		'title' => __( 'Video Unboxing Paket', 'hey-azora' ),
		'desc'  => __( 'Rekam proses pembukaan paket dari kondisi tersegel secara utuh tanpa terpotong.', 'hey-azora' ),
	),
	array(
		'icon'  => 'camera',
		'title' => __( 'Foto Produk Secara Lengkap & Jelas', 'hey-azora' ),
		'desc'  => __( 'Abadikan kondisi seluruh produk yang kamu terima dengan pencahayaan jelas.', 'hey-azora' ),
	),
	array(
		'icon'  => 'receipt',
		'title' => __( 'Foto Resi Yang Menempel Pada Kemasan', 'hey-azora' ),
		'desc'  => __( 'Pastikan nomor resi pengiriman pada paket terlihat jelas untuk verifikasi cepat.', 'hey-azora' ),
	),
);
?>
<section id="order" class="hey-azora-section hey-azora-product-section" aria-labelledby="hey-azora-order-heading">
	<div class="hey-azora-container">
		<div class="hey-azora-section-head hey-azora-section-head-center">
			<span class="hey-azora-eyebrow"><?php esc_html_e( 'Produk Azora Official Store', 'hey-azora' ); ?></span>
			<h2 id="hey-azora-order-heading" class="hey-azora-section-title">
				<?php
				printf(
					/* translators: 1: variant name, 2: volume. */
					esc_html__( 'Azora Mouth Spray — %1$s (%2$s)', 'hey-azora' ),
					esc_html( $hey_azora_opts['product_variant'] ),
					esc_html( $hey_azora_opts['product_volume'] )
				);
				?>
			</h2>
			<p class="hey-azora-section-lead">
				<?php echo esc_html( $hey_azora_opts['product_occasions'] ); ?>
			</p>
		</div>

		<!-- Interactive Product Gallery + Pack Selector Card -->
		<div class="hey-azora-product-showcase hey-azora-glass" data-hey-azora-product>
			<div class="hey-azora-product-gallery">
				<figure class="hey-azora-gallery-stage">
					<img
						src="<?php echo esc_url( $hey_azora_gallery[0]['url'] ); ?>"
						alt="<?php echo esc_attr( $hey_azora_gallery[0]['alt'] ); ?>"
						width="1024"
						height="1024"
						class="hey-azora-gallery-main-img"
						data-gallery-main
						loading="lazy"
						decoding="async"
					/>
					<figcaption class="hey-azora-gallery-caption" data-gallery-caption>
						<?php echo esc_html( $hey_azora_gallery[0]['caption'] ); ?>
					</figcaption>
				</figure>

				<div class="hey-azora-gallery-thumbs" role="group" aria-label="<?php esc_attr_e( 'Galeri Foto Produk Azora', 'hey-azora' ); ?>">
					<?php foreach ( $hey_azora_gallery as $hey_azora_g_idx => $hey_azora_g_item ) : ?>
						<button
							type="button"
							class="hey-azora-gallery-thumb <?php echo ( 0 === $hey_azora_g_idx ) ? 'is-active' : ''; ?>"
							aria-pressed="<?php echo ( 0 === $hey_azora_g_idx ) ? 'true' : 'false'; ?>"
							data-gallery-thumb
							data-src="<?php echo esc_url( $hey_azora_g_item['url'] ); ?>"
							data-alt="<?php echo esc_attr( $hey_azora_g_item['alt'] ); ?>"
							data-caption="<?php echo esc_attr( $hey_azora_g_item['caption'] ); ?>"
						>
							<img
								src="<?php echo esc_url( $hey_azora_g_item['url'] ); ?>"
								alt=""
								width="160"
								height="160"
								loading="lazy"
								decoding="async"
							/>
							<span><?php echo esc_html( $hey_azora_g_item['label'] ); ?></span>
						</button>
					<?php endforeach; ?>
				</div>
			</div>

			<div class="hey-azora-product-details">
				<div class="hey-azora-product-badges">
					<span class="hey-azora-pill-badge">
						<?php echo wp_kses( hey_azora_icon_svg( 'sparkles', 14 ), $hey_azora_svg ); ?>
						<span><?php echo esc_html( $hey_azora_opts['product_variant'] . ' • ' . $hey_azora_opts['product_volume'] ); ?></span>
					</span>
					<span class="hey-azora-mini-tag"><?php esc_html_e( 'BPOM & HALAL', 'hey-azora' ); ?></span>
				</div>

				<h3 class="hey-azora-product-name">
					<?php esc_html_e( 'Azora Mouth Spray — Fresh Breath, Anytime, Anywhere', 'hey-azora' ); ?>
				</h3>
				<p class="hey-azora-product-tagline">
					<?php echo esc_html( $hey_azora_opts['product_quote_lead'] ); ?>
				</p>

				<div class="hey-azora-variant-picker" role="group" aria-label="<?php esc_attr_e( 'Pilih Paket Pembelian', 'hey-azora' ); ?>">
					<button
						type="button"
						class="hey-azora-variant-option is-selected"
						aria-pressed="true"
						data-pack-option
						data-pack-volume="<?php echo esc_attr( $hey_azora_opts['product_volume'] ); ?>"
						data-pack-note="<?php echo esc_attr( $hey_azora_opts['single_pack_note'] ); ?>"
						data-pack-price="<?php echo esc_attr( '' !== $hey_azora_single_price ? $hey_azora_single_price : __( 'Single Pack • 10 mL', 'hey-azora' ) ); ?>"
					>
						<span class="hey-azora-variant-label"><?php echo esc_html( $hey_azora_opts['single_pack_label'] ); ?></span>
						<span class="hey-azora-variant-sub">
							<?php echo esc_html( '' !== $hey_azora_single_price ? $hey_azora_single_price : __( '1 Botol • 10 mL', 'hey-azora' ) ); ?>
						</span>
					</button>

					<button
						type="button"
						class="hey-azora-variant-option"
						aria-pressed="false"
						data-pack-option
						data-pack-volume="<?php esc_attr_e( '2 × 10 mL (Bundling 2 PCS)', 'hey-azora' ); ?>"
						data-pack-note="<?php echo esc_attr( $hey_azora_opts['bundle_pack_note'] ); ?>"
						data-pack-price="<?php echo esc_attr( '' !== $hey_azora_bundle_price ? $hey_azora_bundle_price : __( 'Bundling 2 PCS • Best Value', 'hey-azora' ) ); ?>"
					>
						<span class="hey-azora-variant-pill"><?php esc_html_e( 'Best Value', 'hey-azora' ); ?></span>
						<span class="hey-azora-variant-label"><?php echo esc_html( $hey_azora_opts['bundle_pack_label'] ); ?></span>
						<span class="hey-azora-variant-sub">
							<?php echo esc_html( '' !== $hey_azora_bundle_price ? $hey_azora_bundle_price : __( '2 Botol • 20 mL Total', 'hey-azora' ) ); ?>
						</span>
					</button>
				</div>

				<p class="hey-azora-pack-live-note" data-pack-live-note>
					<?php echo esc_html( $hey_azora_opts['single_pack_note'] ); ?>
				</p>

				<ul class="hey-azora-pack-specs hey-azora-product-spec-list">
					<li>
						<span><?php esc_html_e( 'Isi', 'hey-azora' ); ?></span>
						<strong data-pack-live-volume><?php echo esc_html( $hey_azora_opts['product_volume'] ); ?></strong>
					</li>
					<li>
						<span><?php esc_html_e( 'Varian', 'hey-azora' ); ?></span>
						<strong><?php echo esc_html( $hey_azora_opts['product_variant'] ); ?></strong>
					</li>
					<li>
						<span><?php esc_html_e( 'Active Extracts', 'hey-azora' ); ?></span>
						<strong><?php esc_html_e( 'Xylitol, Peppermint, Propolis & Piper Betle Leaf Extract', 'hey-azora' ); ?></strong>
					</li>
					<li>
						<span><?php esc_html_e( 'BPOM', 'hey-azora' ); ?></span>
						<strong><?php echo esc_html( $hey_azora_opts['product_bpom'] ); ?></strong>
					</li>
					<li>
						<span><?php esc_html_e( 'HALAL', 'hey-azora' ); ?></span>
						<strong><?php echo esc_html( $hey_azora_opts['product_halal'] ); ?></strong>
					</li>
				</ul>

				<div class="hey-azora-product-cta-row">
					<?php if ( ! empty( $hey_azora_channels ) ) : ?>
						<?php foreach ( $hey_azora_channels as $hey_azora_ch_idx => $hey_azora_channel ) : ?>
							<?php $hey_azora_btn_class = ( 0 === $hey_azora_ch_idx ) ? 'hey-azora-btn hey-azora-btn-primary hey-azora-btn-lg' : 'hey-azora-btn hey-azora-btn-ghost'; ?>
							<a
								class="<?php echo esc_attr( $hey_azora_btn_class ); ?>"
								href="<?php echo esc_url( $hey_azora_channel['url'] ); ?>"
								<?php echo ( 'woocommerce' !== $hey_azora_channel['key'] ) ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>
							>
								<span><?php echo esc_html( $hey_azora_channel['label'] ); ?></span>
								<?php echo wp_kses( hey_azora_icon_svg( 'arrow-right', 16 ), $hey_azora_svg ); ?>
							</a>
						<?php endforeach; ?>
					<?php else : ?>
						<a class="hey-azora-btn hey-azora-btn-primary hey-azora-btn-lg" href="#official-care">
							<span><?php esc_html_e( 'Cek Garansi Official Store', 'hey-azora' ); ?></span>
							<?php echo wp_kses( hey_azora_icon_svg( 'arrow-right', 16 ), $hey_azora_svg ); ?>
						</a>
						<?php if ( current_user_can( 'edit_theme_options' ) ) : ?>
							<a class="hey-azora-btn hey-azora-btn-ghost" href="<?php echo esc_url( admin_url( 'themes.php?page=hey-azora-settings' ) ); ?>">
								<?php esc_html_e( 'Atur Link Shopee / WA / Harga', 'hey-azora' ); ?>
							</a>
						<?php endif; ?>
					<?php endif; ?>
				</div>
			</div>
		</div>

		<!-- Visual Product Editions Comparison Cards -->
		<div class="hey-azora-packs-grid">
			<article class="hey-azora-pack-card hey-azora-glass">
				<div class="hey-azora-pack-media">
					<?php
					hey_azora_render_product_visual(
						$hey_azora_opts['howto_image_id'],
						'azora-how-to-use.webp',
						__( 'Azora Mouth Spray Single Pack 10 mL Peach Pop', 'hey-azora' ),
						false,
						'hey-azora-pack-img'
					);
					?>
				</div>
				<div class="hey-azora-pack-content">
					<div class="hey-azora-pack-head">
						<span class="hey-azora-mini-tag"><?php esc_html_e( 'Daily Essential', 'hey-azora' ); ?></span>
						<span class="hey-azora-pack-vol">
							<?php echo esc_html( '' !== $hey_azora_single_price ? $hey_azora_single_price : $hey_azora_opts['product_volume'] ); ?>
						</span>
					</div>
					<h3 class="hey-azora-pack-title"><?php echo esc_html( $hey_azora_opts['single_pack_label'] ); ?></h3>
					<p class="hey-azora-pack-desc"><?php echo esc_html( $hey_azora_opts['single_pack_note'] ); ?></p>
					<ul class="hey-azora-pack-specs">
						<li>
							<span><?php esc_html_e( 'Varian', 'hey-azora' ); ?></span>
							<strong><?php echo esc_html( $hey_azora_opts['product_variant'] ); ?></strong>
						</li>
						<li>
							<span><?php esc_html_e( 'Isi Bersih', 'hey-azora' ); ?></span>
							<strong><?php echo esc_html( $hey_azora_opts['product_volume'] ); ?></strong>
						</li>
						<li>
							<span><?php esc_html_e( 'BPOM', 'hey-azora' ); ?></span>
							<strong><?php echo esc_html( $hey_azora_opts['product_bpom'] ); ?></strong>
						</li>
					</ul>
				</div>
			</article>

			<article class="hey-azora-pack-card hey-azora-pack-featured hey-azora-glass">
				<div class="hey-azora-pack-media">
					<?php
					hey_azora_render_product_visual(
						$hey_azora_opts['hero_image_id'],
						'azora-peach-pop-bundle.webp',
						__( 'Azora Mouth Spray Bundling 2 PCS Peach Pop', 'hey-azora' ),
						false,
						'hey-azora-pack-img'
					);
					?>
				</div>
				<div class="hey-azora-pack-content">
					<div class="hey-azora-pack-head">
						<span class="hey-azora-pill-badge"><?php esc_html_e( 'Best Value • Bundling', 'hey-azora' ); ?></span>
						<span class="hey-azora-pack-vol">
							<?php echo esc_html( '' !== $hey_azora_bundle_price ? $hey_azora_bundle_price : __( '2 × 10 mL', 'hey-azora' ) ); ?>
						</span>
					</div>
					<h3 class="hey-azora-pack-title"><?php echo esc_html( $hey_azora_opts['bundle_pack_label'] ); ?></h3>
					<p class="hey-azora-pack-desc"><?php echo esc_html( $hey_azora_opts['bundle_pack_note'] ); ?></p>
					<ul class="hey-azora-pack-specs">
						<li>
							<span><?php esc_html_e( 'Isi Paket', 'hey-azora' ); ?></span>
							<strong><?php esc_html_e( '2 PCS Peach Pop (20 mL Total)', 'hey-azora' ); ?></strong>
						</li>
						<li>
							<span><?php esc_html_e( 'Cocok Untuk', 'hey-azora' ); ?></span>
							<strong><?php esc_html_e( 'Kerja, Kuliah, Traveling & Hangout', 'hey-azora' ); ?></strong>
						</li>
						<li>
							<span><?php esc_html_e( 'HALAL', 'hey-azora' ); ?></span>
							<strong><?php echo esc_html( $hey_azora_opts['product_halal'] ); ?></strong>
						</li>
					</ul>
				</div>
			</article>
		</div>
	</div>
</section>

<section id="official-care" class="hey-azora-section" aria-labelledby="hey-azora-care-heading">
	<div class="hey-azora-container">
		<div class="hey-azora-care-shell hey-azora-glass">
			<div class="hey-azora-care-media">
				<?php
				hey_azora_render_product_visual(
					$hey_azora_opts['care_image_id'],
					'azora-unboxing-care.webp',
					__( 'Azora Official Store customer care and unboxing checklist', 'hey-azora' ),
					false,
					'hey-azora-care-img'
				);
				?>
			</div>
			<div class="hey-azora-care-copy">
				<span class="hey-azora-eyebrow"><?php esc_html_e( 'Azora Official Store Care', 'hey-azora' ); ?></span>
				<h2 id="hey-azora-care-heading" class="hey-azora-section-title">
					<?php esc_html_e( 'Kalau Produk Yang Kamu Terima Rusak, Kurang Lengkap, atau Tidak Sesuai', 'hey-azora' ); ?>
				</h2>
				<p class="hey-azora-section-lead">
					<?php esc_html_e( 'Yuk, siapin beberapa data ini biar tim Azora Official Store bisa bantu kamu lebih cepat!', 'hey-azora' ); ?>
				</p>

				<ul class="hey-azora-care-list">
					<?php foreach ( $hey_azora_care_steps as $hey_azora_care ) : ?>
						<li class="hey-azora-care-item">
							<span class="hey-azora-feature-icon" aria-hidden="true">
								<?php echo wp_kses( hey_azora_icon_svg( $hey_azora_care['icon'], 20 ), $hey_azora_svg ); ?>
							</span>
							<div>
								<h3><?php echo esc_html( $hey_azora_care['title'] ); ?></h3>
								<p><?php echo esc_html( $hey_azora_care['desc'] ); ?></p>
							</div>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		</div>
	</div>
</section>

<section class="hey-azora-section hey-azora-vibe-section" aria-label="<?php esc_attr_e( 'Azora Signature Statement', 'hey-azora' ); ?>">
	<div class="hey-azora-container">
		<div class="hey-azora-vibe-banner hey-azora-glass">
			<span class="hey-azora-eyebrow"><?php echo esc_html( $hey_azora_opts['footer_tagline'] ); ?></span>
			<p class="hey-azora-vibe-lead"><?php echo esc_html( $hey_azora_opts['product_quote_lead'] ); ?></p>
			<blockquote class="hey-azora-vibe-quote">
				<?php echo esc_html( $hey_azora_opts['product_quote_body'] ); ?>
			</blockquote>
		</div>
	</div>
</section>
