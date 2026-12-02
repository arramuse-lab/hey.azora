<?php
/**
 * Archive Template (Categories, Tags, Author, Date, Post Types).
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

		<header class="hey-azora-archive-header hey-azora-glass">
			<span class="hey-azora-eyebrow"><?php esc_html_e( 'Archive', 'hey-azora' ); ?></span>
			<?php
			the_archive_title( '<h1 class="hey-azora-archive-title">', '</h1>' );
			the_archive_description( '<div class="hey-azora-archive-desc">', '</div>' );
			?>
		</header>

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
								array( 'is_lcp' => ( 0 === $hey_azora_idx ) )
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
						<h2><?php esc_html_e( 'No Posts in This Archive', 'hey-azora' ); ?></h2>
						<p><?php esc_html_e( 'Try searching for another topic or browse our Peach Pop product page.', 'hey-azora' ); ?></p>
						<?php get_search_form(); ?>
					</div>
				<?php endif; ?>
			</div>

			<?php get_sidebar(); ?>
		</div>
	</div>
</main>
<?php
get_footer();
