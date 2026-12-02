<?php
/**
 * Accessible Breadcrumb Navigation Template Part.
 *
 * @package Azora
 */

defined( 'ABSPATH' ) || exit;

$hey_azora_items = hey_azora_get_breadcrumb_items();
if ( empty( $hey_azora_items ) ) {
	return;
}

$hey_azora_svg   = hey_azora_allowed_svg_tags();
$hey_azora_total = count( $hey_azora_items );
?>
<nav class="hey-azora-breadcrumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'hey-azora' ); ?>">
	<ol class="hey-azora-breadcrumb-list">
		<?php foreach ( $hey_azora_items as $hey_azora_idx => $hey_azora_item ) : ?>
			<?php $hey_azora_is_last = ( $hey_azora_idx === $hey_azora_total - 1 ); ?>
			<li class="hey-azora-breadcrumb-item">
				<?php if ( ! $hey_azora_is_last && '' !== $hey_azora_item['url'] ) : ?>
					<a href="<?php echo esc_url( $hey_azora_item['url'] ); ?>">
						<?php echo esc_html( $hey_azora_item['label'] ); ?>
					</a>
					<span class="hey-azora-breadcrumb-sep" aria-hidden="true">
						<?php echo wp_kses( hey_azora_icon_svg( 'chevron-right', 14 ), $hey_azora_svg ); ?>
					</span>
				<?php else : ?>
					<span aria-current="page"><?php echo esc_html( $hey_azora_item['label'] ); ?></span>
				<?php endif; ?>
			</li>
		<?php endforeach; ?>
	</ol>
</nav>
