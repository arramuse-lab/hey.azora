<?php
/**
 * Front Page Section 4: 4-Step How To Use Ritual.
 *
 * @package Azora
 */

defined( 'ABSPATH' ) || exit;

$hey_azora_opts = hey_azora_get_options();

$hey_azora_steps = array(
	array(
		'step'  => __( 'STEP 01', 'hey-azora' ),
		'title' => __( 'Shake well before use', 'hey-azora' ),
		'desc'  => __( 'Shake shake shake botol Azora sebelum dipakai agar aroma Peach Pop dan bahan aktif tercampur merata.', 'hey-azora' ),
	),
	array(
		'step'  => __( 'STEP 02', 'hey-azora' ),
		'title' => __( 'Buka tutup & Spray 1–2x', 'hey-azora' ),
		'desc'  => __( 'Arahkan nozzle dan semprotkan secukupnya langsung ke dalam mulut secara praktis.', 'hey-azora' ),
	),
	array(
		'step'  => __( 'STEP 03', 'hey-azora' ),
		'title' => __( 'Fresh breath unlocked — Done!', 'hey-azora' ),
		'desc'  => __( 'One little spray. Instant fresh moment. Langsung terasa segar tanpa perlu kumur.', 'hey-azora' ),
	),
	array(
		'step'  => __( 'STEP 04', 'hey-azora' ),
		'title' => __( 'Pakai kapan saja on the go', 'hey-azora' ),
		'desc'  => __( 'Sebelum meeting, habis makan, ngopi, kuliah, date time, traveling, hangout, atau kapan pun kamu butuh refresh.', 'hey-azora' ),
	),
);
?>
<section id="how-to-use" class="hey-azora-section" aria-labelledby="hey-azora-howto-heading">
	<div class="hey-azora-container">
		<div class="hey-azora-howto-grid">
			<div class="hey-azora-howto-media-col">
				<div class="hey-azora-media-frame hey-azora-glass">
					<?php
					hey_azora_render_product_visual(
						$hey_azora_opts['howto_image_id'],
						'azora-how-to-use.webp',
						__( 'How to use Azora Mouth Spray in four simple steps', 'hey-azora' ),
						false,
						'hey-azora-howto-img'
					);
					?>
				</div>
			</div>

			<div class="hey-azora-howto-copy-col">
				<span class="hey-azora-eyebrow"><?php esc_html_e( 'How to Use?', 'hey-azora' ); ?></span>
				<h2 id="hey-azora-howto-heading" class="hey-azora-section-title">
					<?php esc_html_e( 'Shake, Spray, Fresh Breath Unlocked.', 'hey-azora' ); ?>
				</h2>
				<p class="hey-azora-section-lead">
					<?php esc_html_e( 'Ritual cepat dalam hitungan detik saat kamu merasa, "okay I need a refresh."', 'hey-azora' ); ?>
				</p>

				<ol class="hey-azora-steps-list">
					<?php foreach ( $hey_azora_steps as $hey_azora_step ) : ?>
						<li class="hey-azora-step-card hey-azora-glass">
							<span class="hey-azora-step-badge"><?php echo esc_html( $hey_azora_step['step'] ); ?></span>
							<div class="hey-azora-step-body">
								<h3 class="hey-azora-step-title"><?php echo esc_html( $hey_azora_step['title'] ); ?></h3>
								<p class="hey-azora-step-desc"><?php echo esc_html( $hey_azora_step['desc'] ); ?></p>
							</div>
						</li>
					<?php endforeach; ?>
				</ol>
			</div>
		</div>
	</div>
</section>
