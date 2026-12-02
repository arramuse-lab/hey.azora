<?php
/**
 * Main Index / Blog Listing Template.
 *
 * @package Azora
 */

defined( 'ABSPATH' ) || exit;

get_header();

$hey_azora_opts        = hey_azora_get_options();
$hey_azora_has_sidebar = ( 'none' !== $hey_azora_opts['sidebar_position'] );
$hey_azora_blog_id     = (int) get_option( 'page_for_posts' );
$hey_azora_heading     = $hey_azora_blog_id ? hey_azora_get_post_title( $hey_azora_blog_id ) : $hey_azora_opts['journal_heading'];
$hey_azora_header_h1   = is_front_page() && is_home() && ! is_paged() && empty( $hey_azora_opts['show_front_showcase'] );
?>
<main id="hey-azora-main" class="hey-azora-main" role="main" tabindex="-1">
	<div class="hey-azora-container hey-azora-page-shell">
		<?php get_template_part( 'template-parts/breadcrumbs' ); ?>

		<header class="hey-azora-archive-header hey-azora-glass">
			<span class="hey-azora-eyebrow"><?php esc_html_e( 'Azora Journal', 'hey-azora' ); ?></span>
			<?php if ( $hey_azora_header_h1 ) : ?>
				<h2 class="hey-azora-archive-title"><?php echo esc_html( $hey_azora_heading ); ?></h2>
			<?php else : ?>
				<h1 class="hey-azora-archive-title"><?php echo esc_html( $hey_azora_heading ); ?></h1>
			<?php endif; ?>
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
						<h2><?php esc_html_e( 'Nothing Found', 'hey-azora' ); ?></h2>
						<p><?php esc_html_e( 'No posts match your request yet. Try searching below.', 'hey-azora' ); ?></p>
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
