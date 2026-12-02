<?php
/**
 * Accessible + Declarative WebMCP Search Form Template.
 *
 * @package Azora
 */

defined( 'ABSPATH' ) || exit;

$hey_azora_search_id = wp_unique_id( 'hey-azora-search-' );
$hey_azora_svg       = hey_azora_allowed_svg_tags();
?>
<form
	role="search"
	method="get"
	class="hey-azora-search-form"
	action="<?php echo esc_url( home_url( '/' ) ); ?>"
	toolname="search_site"
	tooldescription="<?php esc_attr_e( 'Search articles, guides, and Azora Mouth Spray product info across this site.', 'hey-azora' ); ?>"
>
	<label class="screen-reader-text" for="<?php echo esc_attr( $hey_azora_search_id ); ?>">
		<?php esc_html_e( 'Search for:', 'hey-azora' ); ?>
	</label>
	<input
		type="search"
		id="<?php echo esc_attr( $hey_azora_search_id ); ?>"
		class="hey-azora-search-input"
		placeholder="<?php esc_attr_e( 'Cari artikel, varian Peach Pop, tips fresh breath…', 'hey-azora' ); ?>"
		value="<?php echo esc_attr( get_search_query() ); ?>"
		name="s"
		required
	/>
	<button type="submit" class="hey-azora-btn hey-azora-btn-primary hey-azora-search-submit">
		<?php echo wp_kses( hey_azora_icon_svg( 'search', 16 ), $hey_azora_svg ); ?>
		<span><?php esc_html_e( 'Search', 'hey-azora' ); ?></span>
	</button>
</form>
