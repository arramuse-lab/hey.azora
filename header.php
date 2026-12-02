<?php
/**
 * Theme Header Template.
 *
 * Includes skip-to-content link, native Custom Logo with editorial AZORA fallback,
 * accessible desktop/mobile navigation, header search popover, and conditional custom header image.
 *
 * @package Azora
 */

defined( 'ABSPATH' ) || exit;

$hey_azora_opts        = hey_azora_get_options();
$hey_azora_svg         = hey_azora_allowed_svg_tags();
$hey_azora_use_h1      = is_front_page() && is_home() && ! is_paged() && empty( $hey_azora_opts['show_front_showcase'] );
$hey_azora_brand_tag   = $hey_azora_use_h1 ? 'h1' : 'p';
$hey_azora_cta_label   = trim( (string) $hey_azora_opts['header_cta_label'] );
$hey_azora_cta_url     = trim( (string) $hey_azora_opts['header_cta_url'] );
$hey_azora_subtitle    = trim( (string) $hey_azora_opts['brand_subtitle'] );
$hey_azora_site_name   = get_bloginfo( 'name' );
$hey_azora_brand_label = '' !== trim( (string) $hey_azora_site_name ) ? $hey_azora_site_name : 'AZORA';
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="hey-azora-skip-link screen-reader-text" href="#hey-azora-main">
	<?php esc_html_e( 'Skip to content', 'hey-azora' ); ?>
</a>

<div class="hey-azora-ambient-layer" aria-hidden="true"></div>

<div class="hey-azora-site">
	<header class="hey-azora-header" role="banner">
		<div class="hey-azora-container hey-azora-header-inner">
			<div class="hey-azora-brand">
				<?php if ( has_custom_logo() ) : ?>
					<div class="hey-azora-logo-wrap">
						<?php the_custom_logo(); ?>
					</div>
					<?php if ( $hey_azora_use_h1 ) : ?>
						<h1 class="screen-reader-text"><?php echo esc_html( $hey_azora_brand_label ); ?></h1>
					<?php endif; ?>
				<?php else : ?>
					<<?php echo tag_escape( $hey_azora_brand_tag ); ?> class="hey-azora-site-title">
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home" class="hey-azora-wordmark-link">
							<span class="hey-azora-wordmark"><?php echo esc_html( $hey_azora_brand_label ); ?></span>
							<?php if ( '' !== $hey_azora_subtitle ) : ?>
								<span class="hey-azora-wordmark-divider" aria-hidden="true"></span>
								<span class="hey-azora-wordmark-sub"><?php echo esc_html( $hey_azora_subtitle ); ?></span>
							<?php endif; ?>
						</a>
					</<?php echo tag_escape( $hey_azora_brand_tag ); ?>>
				<?php endif; ?>
			</div>

			<nav id="hey-azora-site-nav" class="hey-azora-nav" aria-label="<?php esc_attr_e( 'Primary Navigation', 'hey-azora' ); ?>">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'menu_id'        => 'hey-azora-primary-menu',
						'menu_class'     => 'hey-azora-nav-list',
						'container'      => false,
						'depth'          => 3,
						'fallback_cb'    => 'hey_azora_fallback_nav',
					)
				);
				?>
			</nav>

			<div class="hey-azora-header-actions">
				<button
					type="button"
					class="hey-azora-icon-btn hey-azora-search-toggle"
					aria-expanded="false"
					aria-controls="hey-azora-search-popover"
					aria-label="<?php esc_attr_e( 'Toggle search', 'hey-azora' ); ?>"
				>
					<?php echo wp_kses( hey_azora_icon_svg( 'search', 18 ), $hey_azora_svg ); ?>
				</button>

				<?php if ( '' !== $hey_azora_cta_label && '' !== $hey_azora_cta_url ) : ?>
					<?php
					$hey_azora_cta_href = ( '#' === $hey_azora_cta_url[0] && ! is_front_page() )
						? home_url( '/' ) . $hey_azora_cta_url
						: $hey_azora_cta_url;
					?>
					<a class="hey-azora-btn hey-azora-btn-primary hey-azora-header-cta" href="<?php echo esc_url( $hey_azora_cta_href ); ?>">
						<?php echo esc_html( $hey_azora_cta_label ); ?>
					</a>
				<?php endif; ?>

				<button
					type="button"
					class="hey-azora-icon-btn hey-azora-menu-toggle"
					aria-expanded="false"
					aria-controls="hey-azora-site-nav"
					aria-label="<?php esc_attr_e( 'Toggle navigation menu', 'hey-azora' ); ?>"
				>
					<span class="hey-azora-icon-open"><?php echo wp_kses( hey_azora_icon_svg( 'menu', 20 ), $hey_azora_svg ); ?></span>
					<span class="hey-azora-icon-close"><?php echo wp_kses( hey_azora_icon_svg( 'close', 20 ), $hey_azora_svg ); ?></span>
				</button>
			</div>
		</div>

		<div id="hey-azora-search-popover" class="hey-azora-search-popover" hidden>
			<div class="hey-azora-container hey-azora-search-popover-inner">
				<?php get_search_form(); ?>
			</div>
		</div>
	</header>

	<?php if ( has_header_image() ) : ?>
		<div class="hey-azora-custom-header">
			<div class="hey-azora-container">
				<div class="hey-azora-custom-header-frame">
					<?php the_header_image_tag( array( 'class' => 'hey-azora-custom-header-img' ) ); ?>
				</div>
			</div>
		</div>
	<?php endif; ?>
