<?php
/**
 * Custom Block Styles and Prefixed Block Patterns for the WordPress Block Editor.
 *
 * Ensures seamless parity between Gutenberg user content and the Azora Peach Glass design system.
 *
 * @package Azora
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register custom block styles matching assets/css/theme.css and assets/css/editor-style.css.
 */
function hey_azora_register_block_styles() {
	if ( ! function_exists( 'register_block_style' ) ) {
		return;
	}

	register_block_style(
		'core/group',
		array(
			'name'  => 'hey-azora-peach-glass',
			'label' => __( 'Peach Glass Card', 'hey-azora' ),
		)
	);

	register_block_style(
		'core/quote',
		array(
			'name'  => 'hey-azora-vibe-quote',
			'label' => __( 'Azora Editorial Quote', 'hey-azora' ),
		)
	);

	register_block_style(
		'core/button',
		array(
			'name'  => 'hey-azora-pill',
			'label' => __( 'Azora Soft Pill', 'hey-azora' ),
		)
	);
}
add_action( 'init', 'hey_azora_register_block_styles' );

/**
 * Register Azora block pattern category and prefixed product showcase patterns.
 */
function hey_azora_register_block_patterns() {
	if ( ! function_exists( 'register_block_pattern_category' ) || ! function_exists( 'register_block_pattern' ) ) {
		return;
	}

	register_block_pattern_category(
		'hey-azora',
		array(
			'label' => __( 'Azora Product Showcase', 'hey-azora' ),
		)
	);

	$highlight_content = sprintf(
		'<!-- wp:group {"className":"is-style-hey-azora-peach-glass","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-hey-azora-peach-glass">
<!-- wp:paragraph --><p><strong>%1$s</strong></p><!-- /wp:paragraph -->
<!-- wp:heading --><h2>%2$s</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>%3$s</p><!-- /wp:paragraph -->
<!-- wp:paragraph --><p><strong>%4$s</strong> · <strong>%5$s</strong></p><!-- /wp:paragraph -->
</div>
<!-- /wp:group -->',
		esc_html__( 'AZORA MOUTH SPRAY • 10 mL PEACH POP', 'hey-azora' ),
		esc_html__( 'Fresh Breath, Anytime, Anywhere.', 'hey-azora' ),
		esc_html__( 'Pocket size 10 mL dengan formula Xylitol, Peppermint, Propolis & Piper Betle Leaf Extract. Praktis untuk meeting, habis makan, ngopi, date, kuliah, traveling, dan hangout.', 'hey-azora' ),
		esc_html__( 'BPOM: NA18261400145', 'hey-azora' ),
		esc_html__( 'HALAL: MUI-LPPOM00150008750926', 'hey-azora' )
	);

	register_block_pattern(
		'hey-azora/product-highlight',
		array(
			'title'       => __( 'Azora Product Highlight Card', 'hey-azora' ),
			'description' => __( 'A frosted Peach Glass callout summarizing Azora Mouth Spray Peach Pop 10 mL with BPOM and HALAL badges.', 'hey-azora' ),
			'categories'  => array( 'hey-azora' ),
			'content'     => $highlight_content,
		)
	);

	$howto_content = sprintf(
		'<!-- wp:group {"className":"is-style-hey-azora-peach-glass","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-hey-azora-peach-glass">
<!-- wp:heading --><h2>%1$s</h2><!-- /wp:heading -->
<!-- wp:list {"ordered":true} -->
<ol><li><strong>%2$s</strong> — %3$s</li><li><strong>%4$s</strong> — %5$s</li><li><strong>%6$s</strong> — %7$s</li><li><strong>%8$s</strong> — %9$s</li></ol>
<!-- /wp:list -->
</div>
<!-- /wp:group -->',
		esc_html__( 'How to Use Azora Mouth Spray', 'hey-azora' ),
		esc_html__( 'Step 1', 'hey-azora' ),
		esc_html__( 'Shake well before use (shake shake shake sebelum dipakai).', 'hey-azora' ),
		esc_html__( 'Step 2', 'hey-azora' ),
		esc_html__( 'Buka tutup & spray 1-2x secukupnya langsung ke dalam mulut.', 'hey-azora' ),
		esc_html__( 'Step 3', 'hey-azora' ),
		esc_html__( 'Fresh breath unlocked — done! Instant fresh moment.', 'hey-azora' ),
		esc_html__( 'Step 4', 'hey-azora' ),
		esc_html__( 'Pakai kapan saja saat butuh instant fresh vibes sebelum meeting, habis makan, date time, atau on-the-go.', 'hey-azora' )
	);

	register_block_pattern(
		'hey-azora/how-to-use-steps',
		array(
			'title'       => __( 'Azora 4-Step How to Use', 'hey-azora' ),
			'description' => __( 'Ordered 4-step usage guide inside a Peach Glass container.', 'hey-azora' ),
			'categories'  => array( 'hey-azora' ),
			'content'     => $howto_content,
		)
	);

	$quote_content = sprintf(
		'<!-- wp:quote {"className":"is-style-hey-azora-vibe-quote"} -->
<blockquote class="wp-block-quote is-style-hey-azora-vibe-quote"><p>%1$s</p><cite>%2$s</cite></blockquote>
<!-- /wp:quote -->',
		esc_html__( "Because smelling fresh is cute, but feeling fresh? That's The Vibe.", 'hey-azora' ),
		esc_html__( 'Azora — Fresh Breath On The Go', 'hey-azora' )
	);

	register_block_pattern(
		'hey-azora/vibe-quote',
		array(
			'title'       => __( 'Azora Vibe Editorial Quote', 'hey-azora' ),
			'description' => __( 'Signature Azora quote block styled in editorial serif.', 'hey-azora' ),
			'categories'  => array( 'hey-azora' ),
			'content'     => $quote_content,
		)
	);
}
add_action( 'init', 'hey_azora_register_block_patterns' );
