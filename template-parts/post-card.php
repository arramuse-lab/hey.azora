<?php
/**
 * LCP-Aware Post Card Template Part.
 *
 * Supports sticky posts, untitled post fallbacks, clickable localized dates, and explicit aspect ratios.
 *
 * @package Azora
 */

defined( 'ABSPATH' ) || exit;

$hey_azora_is_lcp     = ! empty( $args['is_lcp'] );
$hey_azora_categories = get_the_category();
$hey_azora_title      = hey_azora_get_post_title();
$hey_azora_img_attrs  = array(
	'class'    => 'hey-azora-card-img',
	'loading'  => $hey_azora_is_lcp ? 'eager' : 'lazy',
	'decoding' => $hey_azora_is_lcp ? 'sync' : 'async',
);
if ( $hey_azora_is_lcp ) {
	$hey_azora_img_attrs['fetchpriority'] = 'high';
}
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'hey-azora-post-card hey-azora-glass' ); ?>>
	<?php if ( has_post_thumbnail() ) : ?>
		<a class="hey-azora-card-media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
			<?php the_post_thumbnail( 'hey-azora-card', $hey_azora_img_attrs ); ?>
		</a>
	<?php endif; ?>

	<div class="hey-azora-card-body">
		<div class="hey-azora-card-meta">
			<?php if ( is_sticky() && is_home() && ! is_paged() ) : ?>
				<span class="hey-azora-sticky-badge"><?php esc_html_e( 'Featured', 'hey-azora' ); ?></span>
			<?php endif; ?>

			<?php if ( ! empty( $hey_azora_categories ) ) : ?>
				<a class="hey-azora-cat-pill" href="<?php echo esc_url( get_category_link( $hey_azora_categories[0]->term_id ) ); ?>">
					<?php echo esc_html( $hey_azora_categories[0]->name ); ?>
				</a>
			<?php endif; ?>

			<a class="hey-azora-card-date" href="<?php the_permalink(); ?>">
				<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>">
					<?php echo esc_html( get_the_date( '' ) ); ?>
				</time>
			</a>
		</div>

		<h2 class="hey-azora-card-title">
			<a href="<?php the_permalink(); ?>"><?php echo esc_html( $hey_azora_title ); ?></a>
		</h2>

		<div class="hey-azora-card-excerpt">
			<?php the_excerpt(); ?>
		</div>

		<div class="hey-azora-card-footer">
			<span class="hey-azora-card-author">
				<?php
				printf(
					/* translators: %s: author display name. */
					esc_html__( 'By %s', 'hey-azora' ),
					esc_html( get_the_author() )
				);
				?>
			</span>
			<a class="hey-azora-read-more" href="<?php the_permalink(); ?>">
				<?php esc_html_e( 'Read more', 'hey-azora' ); ?>
				<span class="screen-reader-text"><?php echo esc_html( $hey_azora_title ); ?></span>
			</a>
		</div>
	</div>
</article>
