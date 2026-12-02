<?php
/**
 * Front Page Section 2, 3 & 4: About Azora, Why Azora? Pillars & 4 Hero Botanical Ingredients.
 *
 * @package Azora
 */

defined( 'ABSPATH' ) || exit;

$hey_azora_opts = hey_azora_get_options();
$hey_azora_svg  = hey_azora_allowed_svg_tags();

$hey_azora_pillars = array(
	array(
		'icon'  => 'pocket',
		'tag'   => __( '10 mL Mini', 'hey-azora' ),
		'title' => __( 'Pocket Size 10 mL', 'hey-azora' ),
		'desc'  => __( 'Mini, ringan & travel-friendly. Praktis masuk saku tanpa bikin berat atau makan tempat.', 'hey-azora' ),
	),
	array(
		'icon'  => 'peach',
		'tag'   => __( 'Peach Pop', 'hey-azora' ),
		'title' => __( 'Fresh Fruity Flavors', 'hey-azora' ),
		'desc'  => __( 'Sensasi buah peach segar yang ringan dan bikin momen refresh terasa jauh lebih fun.', 'hey-azora' ),
	),
	array(
		'icon'  => 'leaf',
		'tag'   => __( 'Active Blend', 'hey-azora' ),
		'title' => __( '4 Key Natural Extracts', 'hey-azora' ),
		'desc'  => __( 'With Xylitol, Peppermint, Propolis & Piper Betle Leaf Extract untuk kesegaran napas optimal.', 'hey-azora' ),
	),
	array(
		'icon'  => 'bag',
		'tag'   => __( 'Anytime', 'hey-azora' ),
		'title' => __( 'On-The-Go Essential', 'hey-azora' ),
		'desc'  => __( 'Masuk pouch, pocket, atau tas kecil kamu. One little spray, instant fresh moment kapan saja.', 'hey-azora' ),
	),
);

$hey_azora_ingredients = array(
	array(
		'num'   => '01',
		'name'  => __( 'Xylitol', 'hey-azora' ),
		'role'  => __( 'Fresh Sweet Balance', 'hey-azora' ),
		'desc'  => __( 'Memberi rasa manis segar yang ringan dan membantu menjaga kebersihan serta kenyamanan mulut.', 'hey-azora' ),
	),
	array(
		'num'   => '02',
		'name'  => __( 'Peppermint', 'hey-azora' ),
		'role'  => __( 'Instant Cooling Burst', 'hey-azora' ),
		'desc'  => __( 'Menghadirkan sensasi dingin instan yang langsung menyegarkan napas setelah makan atau ngopi.', 'hey-azora' ),
	),
	array(
		'num'   => '03',
		'name'  => __( 'Propolis', 'hey-azora' ),
		'role'  => __( 'Natural Soothing Care', 'hey-azora' ),
		'desc'  => __( 'Ekstrak alami pelindung yang merawat rongga mulut tetap nyaman untuk pemakaian harian.', 'hey-azora' ),
	),
	array(
		'num'   => '04',
		'name'  => __( 'Piper Betle Leaf Extract', 'hey-azora' ),
		'role'  => __( 'Botanical Odor Control', 'hey-azora' ),
		'desc'  => __( 'Ekstrak daun sirih pilihan yang membantu menjaga napas terasa segar dan percaya diri lebih lama.', 'hey-azora' ),
	),
);
?>
<section id="about" class="hey-azora-section" aria-labelledby="hey-azora-about-heading">
	<div class="hey-azora-container">
		<div class="hey-azora-about-shell hey-azora-glass">
			<div class="hey-azora-about-copy">
				<span class="hey-azora-eyebrow"><?php esc_html_e( 'About Azora', 'hey-azora' ); ?></span>
				<h2 id="hey-azora-about-heading" class="hey-azora-section-title">
					<?php esc_html_e( 'Fresh Breath On The Go — Praktis, Segar, dan Tersertifikasi Resmi', 'hey-azora' ); ?>
				</h2>
				<p class="hey-azora-about-text">
					<?php echo esc_html( $hey_azora_opts['hero_intro'] ); ?>
				</p>
				<p class="hey-azora-about-text">
					<?php
					printf(
						/* translators: 1: product variant, 2: product volume, 3: occasions. */
						esc_html__( 'Hadir dalam varian %1$s berukuran %2$s, Azora Mouth Spray memadukan Xylitol, Peppermint, Propolis & Piper Betle Leaf Extract—cocok untuk %3$s.', 'hey-azora' ),
						esc_html( $hey_azora_opts['product_variant'] ),
						esc_html( $hey_azora_opts['product_volume'] ),
						esc_html( strtolower( (string) $hey_azora_opts['product_occasions'] ) )
					);
					?>
				</p>
			</div>

			<div class="hey-azora-about-stats">
				<div class="hey-azora-about-stat">
					<span class="hey-azora-about-stat-val"><?php echo esc_html( $hey_azora_opts['product_volume'] ); ?></span>
					<span class="hey-azora-about-stat-label"><?php esc_html_e( 'Pocket-Size Bottle', 'hey-azora' ); ?></span>
				</div>
				<div class="hey-azora-about-stat">
					<span class="hey-azora-about-stat-val"><?php echo esc_html( $hey_azora_opts['product_variant'] ); ?></span>
					<span class="hey-azora-about-stat-label"><?php esc_html_e( 'Signature Fruity Flavor', 'hey-azora' ); ?></span>
				</div>
				<div class="hey-azora-about-stat">
					<span class="hey-azora-about-stat-val"><?php esc_html_e( 'BPOM', 'hey-azora' ); ?></span>
					<span class="hey-azora-about-stat-label"><?php echo esc_html( $hey_azora_opts['product_bpom'] ); ?></span>
				</div>
				<div class="hey-azora-about-stat">
					<span class="hey-azora-about-stat-val"><?php esc_html_e( 'HALAL', 'hey-azora' ); ?></span>
					<span class="hey-azora-about-stat-label"><?php echo esc_html( $hey_azora_opts['product_halal'] ); ?></span>
				</div>
			</div>
		</div>
	</div>
</section>

<section id="why-azora" class="hey-azora-section" aria-labelledby="hey-azora-why-heading">
	<div class="hey-azora-container">
		<div class="hey-azora-section-head hey-azora-section-head-center">
			<span class="hey-azora-eyebrow"><?php esc_html_e( 'Why Azora?', 'hey-azora' ); ?></span>
			<h2 id="hey-azora-why-heading" class="hey-azora-section-title">
				<?php esc_html_e( 'One Little Spray. Instant Fresh Moment.', 'hey-azora' ); ?>
			</h2>
			<p class="hey-azora-section-lead">
				<?php esc_html_e( 'Dirancang khusus buat gaya hidup aktif—ringkas, wangi fruity yang fun, dan nyaman dipakai di setiap kesempatan.', 'hey-azora' ); ?>
			</p>
		</div>

		<div class="hey-azora-bento-grid">
			<?php foreach ( $hey_azora_pillars as $hey_azora_pillar ) : ?>
				<article class="hey-azora-feature-card hey-azora-glass">
					<div class="hey-azora-feature-top">
						<span class="hey-azora-feature-icon" aria-hidden="true">
							<?php echo wp_kses( hey_azora_icon_svg( $hey_azora_pillar['icon'], 22 ), $hey_azora_svg ); ?>
						</span>
						<span class="hey-azora-mini-tag"><?php echo esc_html( $hey_azora_pillar['tag'] ); ?></span>
					</div>
					<h3 class="hey-azora-feature-title"><?php echo esc_html( $hey_azora_pillar['title'] ); ?></h3>
					<p class="hey-azora-feature-desc"><?php echo esc_html( $hey_azora_pillar['desc'] ); ?></p>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section id="ingredients" class="hey-azora-section" aria-labelledby="hey-azora-ingredients-heading">
	<div class="hey-azora-container">
		<div class="hey-azora-ingredients-shell hey-azora-glass">
			<div class="hey-azora-section-head">
				<span class="hey-azora-eyebrow"><?php esc_html_e( 'Hero Formula', 'hey-azora' ); ?></span>
				<h2 id="hey-azora-ingredients-heading" class="hey-azora-section-title">
					<?php esc_html_e( 'With Xylitol, Peppermint, Propolis & Piper Betle Leaf Extract', 'hey-azora' ); ?>
				</h2>
				<p class="hey-azora-section-lead">
					<?php esc_html_e( 'Perpaduan empat bahan aktif pilihan dalam satu botol mini 10 mL untuk kesegaran instan tanpa rasa menyengat.', 'hey-azora' ); ?>
				</p>
			</div>

			<div class="hey-azora-ingredients-grid">
				<?php foreach ( $hey_azora_ingredients as $hey_azora_ing ) : ?>
					<div class="hey-azora-ingredient-card">
						<span class="hey-azora-ingredient-num" aria-hidden="true"><?php echo esc_html( $hey_azora_ing['num'] ); ?></span>
						<h3 class="hey-azora-ingredient-name"><?php echo esc_html( $hey_azora_ing['name'] ); ?></h3>
						<p class="hey-azora-ingredient-role"><?php echo esc_html( $hey_azora_ing['role'] ); ?></p>
						<p class="hey-azora-ingredient-desc"><?php echo esc_html( $hey_azora_ing['desc'] ); ?></p>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</section>
