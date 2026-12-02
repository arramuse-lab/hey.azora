<?php
/**
 * Journal Sidebar Template.
 *
 * @package Azora
 */

defined( 'ABSPATH' ) || exit;

$hey_azora_opts = hey_azora_get_options();
if ( 'none' === $hey_azora_opts['sidebar_position'] ) {
	return;
}

$hey_azora_svg = hey_azora_allowed_svg_tags();
?>
<aside id="hey-azora-secondary" class="hey-azora-sidebar" role="complementary" aria-label="<?php esc_attr_e( 'Sidebar', 'hey-azora' ); ?>">
	<?php if ( is_active_sidebar( 'hey-azora-sidebar' ) ) : ?>
		<?php dynamic_sidebar( 'hey-azora-sidebar' ); ?>
	<?php else : ?>
		<section class="hey-azora-widget hey-azora-glass hey-azora-sidebar-spotlight">
			<span class="hey-azora-pill-badge">
				<?php echo esc_html( $hey_azora_opts['product_variant'] . ' • ' . $hey_azora_opts['product_volume'] ); ?>
			</span>
			<h2 class="hey-azora-widget-title"><?php esc_html_e( 'Azora Mouth Spray', 'hey-azora' ); ?></h2>
			<div class="hey-azora-sidebar-product-media">
				<?php
				hey_azora_render_product_visual(
					$hey_azora_opts['hero_image_id'],
					'azora-peach-pop-bundle.webp',
					__( 'Azora Mouth Spray Peach Pop 10 mL', 'hey-azora' ),
					false,
					'hey-azora-sidebar-img'
				);
				?>
			</div>
			<p class="hey-azora-sidebar-desc">
				<?php echo esc_html( $hey_azora_opts['product_quote_lead'] ); ?>
			</p>
			<div class="hey-azora-sidebar-meta">
				<span><?php echo wp_kses( hey_azora_icon_svg( 'shield-check', 15 ), $hey_azora_svg ); ?> <?php echo esc_html( 'BPOM ' . $hey_azora_opts['product_bpom'] ); ?></span>
				<span><?php echo wp_kses( hey_azora_icon_svg( 'check-circle', 15 ), $hey_azora_svg ); ?> <?php esc_html_e( 'HALAL Certified', 'hey-azora' ); ?></span>
			</div>
			<a class="hey-azora-btn hey-azora-btn-primary hey-azora-btn-block" href="<?php echo esc_url( home_url( '/#order' ) ); ?>">
				<?php esc_html_e( 'Lihat Varian & Bundling', 'hey-azora' ); ?>
			</a>
		</section>

		<section class="hey-azora-widget hey-azora-glass">
			<h2 class="hey-azora-widget-title"><?php esc_html_e( 'Search Journal', 'hey-azora' ); ?></h2>
			<?php get_search_form(); ?>
		</section>
	<?php endif; ?>
</aside>
