<?php
/**
 * Related / More Fresh Stories Strip Above Footer on Single Posts.
 *
 * @package Azora
 */

defined( 'ABSPATH' ) || exit;

$hey_azora_current_id = get_the_ID();
$hey_azora_more_query = new WP_Query(
	array(
		'post_type'           => 'post',
		'posts_per_page'      => 3,
		'post__not_in'        => $hey_azora_current_id ? array( $hey_azora_current_id ) : array(),
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	)
);

if ( ! $hey_azora_more_query->have_posts() ) {
	return;
}
?>
<section class="hey-azora-more-stories" aria-labelledby="hey-azora-more-heading">
	<div class="hey-azora-section-head">
		<span class="hey-azora-eyebrow"><?php esc_html_e( 'Keep Reading', 'hey-azora' ); ?></span>
		<h2 id="hey-azora-more-heading" class="hey-azora-section-title"><?php esc_html_e( 'More Fresh Stories', 'hey-azora' ); ?></h2>
	</div>

	<div class="hey-azora-stories-grid">
		<?php
		while ( $hey_azora_more_query->have_posts() ) :
			$hey_azora_more_query->the_post();
			$hey_azora_story_title = hey_azora_get_post_title();
			?>
			<article <?php post_class( 'hey-azora-story-card hey-azora-glass' ); ?>>
				<?php if ( has_post_thumbnail() ) : ?>
					<a class="hey-azora-story-media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
						<?php
						the_post_thumbnail(
							'hey-azora-card',
							array(
								'class'    => 'hey-azora-story-img',
								'loading'  => 'lazy',
								'decoding' => 'async',
							)
						);
						?>
					</a>
				<?php endif; ?>
				<div class="hey-azora-story-body">
					<a class="hey-azora-card-date" href="<?php the_permalink(); ?>">
						<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>">
							<?php echo esc_html( get_the_date( '' ) ); ?>
						</time>
					</a>
					<h3 class="hey-azora-story-title">
						<a href="<?php the_permalink(); ?>"><?php echo esc_html( $hey_azora_story_title ); ?></a>
					</h3>
				</div>
			</article>
		<?php endwhile; ?>
	</div>
</section>
<?php
wp_reset_postdata();
