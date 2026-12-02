<?php
/**
 * 404 Not Found Template.
 *
 * @package Azora
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="hey-azora-main" class="hey-azora-main" role="main" tabindex="-1">
	<div class="hey-azora-container hey-azora-page-shell">
		<section class="hey-azora-404-card hey-azora-glass" aria-labelledby="hey-azora-404-title">
			<span class="hey-azora-eyebrow"><?php esc_html_e( 'Error 404', 'hey-azora' ); ?></span>
			<h1 id="hey-azora-404-title" class="hey-azora-404-title">
				<?php esc_html_e( 'Oops—This Page Needs a Fresh Refresh.', 'hey-azora' ); ?>
			</h1>
			<p class="hey-azora-section-lead">
				<?php esc_html_e( 'Halaman yang kamu cari tidak ditemukan atau sudah dipindahkan. Coba cari di bawah atau kembali ke beranda Azora.', 'hey-azora' ); ?>
			</p>
			<div class="hey-azora-404-search">
				<?php get_search_form(); ?>
			</div>
			<div class="hey-azora-404-actions">
				<a class="hey-azora-btn hey-azora-btn-primary" href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<?php esc_html_e( 'Back to Azora Home', 'hey-azora' ); ?>
				</a>
			</div>
		</section>
	</div>
</main>
<?php
get_footer();
