<?php
/**
 * Standard Page Template (also serves WooCommerce pages cleanly).
 *
 * @package Azora
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="hey-azora-main" class="hey-azora-main" role="main" tabindex="-1">
	<div class="hey-azora-container hey-azora-page-shell">
		<?php get_template_part( 'template-parts/breadcrumbs' ); ?>

		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'hey-azora-article hey-azora-page-article hey-azora-glass' ); ?>>
				<header class="hey-azora-entry-header">
					<h1 class="hey-azora-entry-title"><?php echo esc_html( hey_azora_get_post_title() ); ?></h1>
				</header>

				<?php if ( has_post_thumbnail() ) : ?>
					<figure class="hey-azora-entry-media">
						<?php
						the_post_thumbnail(
							'large',
							array(
								'class'         => 'hey-azora-hero-thumb',
								'loading'       => 'eager',
								'decoding'      => 'sync',
								'fetchpriority' => 'high',
							)
						);
						?>
					</figure>
				<?php endif; ?>

				<div class="entry-content hey-azora-entry-content">
					<?php
					the_content();

					wp_link_pages(
						array(
							'before' => '<nav class="hey-azora-page-links" aria-label="' . esc_attr__( 'Page navigation', 'hey-azora' ) . '"><span>' . esc_html__( 'Pages:', 'hey-azora' ) . '</span>',
							'after'  => '</nav>',
						)
					);
					?>
				</div>
			</article>

			<?php
			if ( comments_open() || get_comments_number() ) {
				comments_template();
			}
		endwhile;
		?>
	</div>
</main>
<?php
get_footer();
