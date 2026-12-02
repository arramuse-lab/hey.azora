<?php
/**
 * Front Page Template.
 *
 * Displays the signature Azora Mouth Spray showcase sections (when enabled and not paged)
 * followed by either static page content or the Fresh Vibes Journal post loop.
 *
 * @package Azora
 */

defined( 'ABSPATH' ) || exit;

get_header();

$hey_azora_opts          = hey_azora_get_options();
$hey_azora_show_showcase = ! empty( $hey_azora_opts['show_front_showcase'] ) && ! is_paged();
$hey_azora_show_journal  = ! empty( $hey_azora_opts['show_front_journal'] ) || ! $hey_azora_show_showcase;
$hey_azora_has_sidebar   = ( 'none' !== $hey_azora_opts['sidebar_position'] );
?>
<main id="hey-azora-main" class="hey-azora-main" role="main" tabindex="-1">
	<?php if ( $hey_azora_show_showcase ) : ?>
		<?php get_template_part( 'template-parts/front-hero' ); ?>
		<?php get_template_part( 'template-parts/front-features' ); ?>
		<?php get_template_part( 'template-parts/front-how-to-use' ); ?>
		<?php get_template_part( 'template-parts/front-store' ); ?>
	<?php endif; ?>

	<?php if ( is_home() ) : ?>
		<?php if ( $hey_azora_show_journal ) : ?>
			<section class="hey-azora-section hey-azora-journal-section" aria-labelledby="hey-azora-journal-heading">
				<div class="hey-azora-container">
					<div class="hey-azora-section-head">
						<span class="hey-azora-eyebrow"><?php esc_html_e( 'Stories & Fresh Tips', 'hey-azora' ); ?></span>
						<?php if ( is_paged() ) : ?>
							<h1 id="hey-azora-journal-heading" class="hey-azora-section-title">
								<?php echo esc_html( $hey_azora_opts['journal_heading'] ); ?>
							</h1>
						<?php else : ?>
							<h2 id="hey-azora-journal-heading" class="hey-azora-section-title">
								<?php echo esc_html( $hey_azora_opts['journal_heading'] ); ?>
							</h2>
						<?php endif; ?>
					</div>

					<div class="hey-azora-content-layout <?php echo $hey_azora_has_sidebar ? 'has-sidebar' : 'no-sidebar'; ?>">
						<div class="hey-azora-primary">
							<?php if ( have_posts() ) : ?>
								<div class="hey-azora-posts-grid">
									<?php
									$hey_azora_idx = 0;
									while ( have_posts() ) :
										the_post();
										get_template_part(
											'template-parts/post-card',
											null,
											array( 'is_lcp' => ( ! $hey_azora_show_showcase && 0 === $hey_azora_idx ) )
										);
										++$hey_azora_idx;
									endwhile;
									?>
								</div>

								<?php
								the_posts_pagination(
									array(
										'mid_size'  => 2,
										'prev_text' => __( 'Previous', 'hey-azora' ),
										'next_text' => __( 'Next', 'hey-azora' ),
									)
								);
								?>
							<?php else : ?>
								<div class="hey-azora-empty-state hey-azora-glass">
									<h3><?php esc_html_e( 'No stories published yet.', 'hey-azora' ); ?></h3>
									<p><?php esc_html_e( 'Publish your first post in WordPress to populate the Azora Fresh Vibes Journal.', 'hey-azora' ); ?></p>
								</div>
							<?php endif; ?>
						</div>

						<?php get_sidebar(); ?>
					</div>
				</div>
			</section>
		<?php endif; ?>
	<?php else : ?>
		<?php
		while ( have_posts() ) :
			the_post();
			$hey_azora_raw_content = trim( (string) get_the_content() );
			if ( '' !== $hey_azora_raw_content || ! $hey_azora_show_showcase ) :
				?>
				<section class="hey-azora-section hey-azora-front-page-content">
					<div class="hey-azora-container">
						<article id="post-<?php the_ID(); ?>" <?php post_class( 'hey-azora-article hey-azora-glass' ); ?>>
							<?php if ( ! $hey_azora_show_showcase ) : ?>
								<header class="hey-azora-entry-header">
									<h1 class="hey-azora-entry-title"><?php echo esc_html( hey_azora_get_post_title() ); ?></h1>
								</header>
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
					</div>
				</section>
				<?php
			endif;
		endwhile;
		?>
	<?php endif; ?>
</main>
<?php
get_footer();
