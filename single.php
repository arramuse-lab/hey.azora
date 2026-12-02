<?php
/**
 * Single Post Template.
 *
 * @package Azora
 */

defined( 'ABSPATH' ) || exit;

get_header();

$hey_azora_opts        = hey_azora_get_options();
$hey_azora_has_sidebar = ( 'none' !== $hey_azora_opts['sidebar_position'] );
?>
<main id="hey-azora-main" class="hey-azora-main" role="main" tabindex="-1">
	<div class="hey-azora-container hey-azora-page-shell">
		<?php get_template_part( 'template-parts/breadcrumbs' ); ?>

		<div class="hey-azora-content-layout <?php echo $hey_azora_has_sidebar ? 'has-sidebar' : 'no-sidebar'; ?>">
			<div class="hey-azora-primary">
				<?php
				while ( have_posts() ) :
					the_post();
					$hey_azora_categories = get_the_category();
					?>
					<article id="post-<?php the_ID(); ?>" <?php post_class( 'hey-azora-article hey-azora-glass' ); ?>>
						<header class="hey-azora-entry-header">
							<div class="hey-azora-card-meta">
								<?php if ( ! empty( $hey_azora_categories ) ) : ?>
									<a class="hey-azora-cat-pill" href="<?php echo esc_url( get_category_link( $hey_azora_categories[0]->term_id ) ); ?>">
										<?php echo esc_html( $hey_azora_categories[0]->name ); ?>
									</a>
								<?php endif; ?>
								<time class="hey-azora-card-date" datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>">
									<?php echo esc_html( get_the_date( '' ) ); ?>
								</time>
							</div>

							<h1 class="hey-azora-entry-title"><?php echo esc_html( hey_azora_get_post_title() ); ?></h1>

							<div class="hey-azora-author-row">
								<span class="hey-azora-author-avatar">
									<?php
									$hey_azora_avatar = get_avatar(
										get_the_author_meta( 'ID' ),
										40,
										'',
										get_the_author(),
										array(
											'loading'  => 'lazy',
											'decoding' => 'async',
										)
									);
									if ( $hey_azora_avatar ) {
										echo wp_kses_post( $hey_azora_avatar );
									} else {
										printf(
											'<img src="%s" alt="" width="40" height="40" loading="lazy" decoding="async" />',
											esc_url( get_template_directory_uri() . '/assets/images/default-avatar.svg' )
										);
									}
									?>
								</span>
								<div class="hey-azora-author-meta">
									<strong><?php the_author_posts_link(); ?></strong>
									<span>
										<?php
										printf(
											/* translators: %s: post published date. */
											esc_html__( 'Published %s', 'hey-azora' ),
											esc_html( get_the_date( '' ) )
										);
										?>
									</span>
								</div>
							</div>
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

						<?php
						$hey_azora_tags = get_the_tags();
						if ( $hey_azora_tags && ! is_wp_error( $hey_azora_tags ) ) :
							?>
							<footer class="hey-azora-entry-footer">
								<span class="hey-azora-tags-label"><?php esc_html_e( 'Tags:', 'hey-azora' ); ?></span>
								<div class="hey-azora-tags-list">
									<?php foreach ( $hey_azora_tags as $hey_azora_tag ) : ?>
										<a class="hey-azora-tag-chip" href="<?php echo esc_url( get_tag_link( $hey_azora_tag->term_id ) ); ?>">
											#<?php echo esc_html( $hey_azora_tag->name ); ?>
										</a>
									<?php endforeach; ?>
								</div>
							</footer>
						<?php endif; ?>
					</article>

					<?php
					the_post_navigation(
						array(
							'prev_text' => '<span class="hey-azora-nav-dir">' . esc_html__( 'Previous Story', 'hey-azora' ) . '</span><span class="hey-azora-nav-title">%title</span>',
							'next_text' => '<span class="hey-azora-nav-dir">' . esc_html__( 'Next Story', 'hey-azora' ) . '</span><span class="hey-azora-nav-title">%title</span>',
						)
					);

					if ( comments_open() || get_comments_number() ) {
						comments_template();
					}
				endwhile;
				?>
			</div>

			<?php get_sidebar(); ?>
		</div>

		<?php get_template_part( 'template-parts/more-stories' ); ?>
	</div>
</main>
<?php
get_footer();
