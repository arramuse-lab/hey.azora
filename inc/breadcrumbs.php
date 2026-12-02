<?php
/**
 * Presentational Breadcrumb Trail Builder.
 *
 * @package Azora
 */

defined( 'ABSPATH' ) || exit;

/**
 * Build an ordered array of breadcrumb items for the current view.
 *
 * Returns an empty array on the front page and 404 views.
 *
 * @return array<int, array<string, string>>
 */
function hey_azora_get_breadcrumb_items() {
	if ( is_front_page() || is_404() ) {
		return array();
	}

	$items = array(
		array(
			'label' => __( 'Home', 'hey-azora' ),
			'url'   => home_url( '/' ),
		),
	);

	if ( is_home() ) {
		$blog_page_id = (int) get_option( 'page_for_posts' );
		$items[]      = array(
			'label' => $blog_page_id ? hey_azora_get_post_title( $blog_page_id ) : __( 'Journal', 'hey-azora' ),
			'url'   => '',
		);
		return $items;
	}

	if ( is_singular( 'post' ) ) {
		$categories = get_the_category();
		if ( ! empty( $categories ) ) {
			$primary_cat = $categories[0];
			$ancestors   = array_reverse( get_ancestors( $primary_cat->term_id, 'category' ) );
			foreach ( $ancestors as $ancestor_id ) {
				$ancestor = get_category( $ancestor_id );
				if ( $ancestor && ! is_wp_error( $ancestor ) ) {
					$items[] = array(
						'label' => $ancestor->name,
						'url'   => get_category_link( $ancestor->term_id ),
					);
				}
			}
			$items[] = array(
				'label' => $primary_cat->name,
				'url'   => get_category_link( $primary_cat->term_id ),
			);
		}
		$items[] = array(
			'label' => hey_azora_get_post_title(),
			'url'   => '',
		);
		return $items;
	}

	if ( is_page() ) {
		$post_id   = get_queried_object_id();
		$ancestors = array_reverse( get_post_ancestors( $post_id ) );
		foreach ( $ancestors as $ancestor_id ) {
			$items[] = array(
				'label' => hey_azora_get_post_title( $ancestor_id ),
				'url'   => get_permalink( $ancestor_id ),
			);
		}
		$items[] = array(
			'label' => hey_azora_get_post_title( $post_id ),
			'url'   => '',
		);
		return $items;
	}

	if ( is_singular() ) {
		$post_type = get_post_type();
		$type_obj  = $post_type ? get_post_type_object( $post_type ) : null;
		if ( $type_obj && ! empty( $type_obj->has_archive ) ) {
			$items[] = array(
				'label' => $type_obj->labels->name,
				'url'   => get_post_type_archive_link( $post_type ),
			);
		}
		$items[] = array(
			'label' => hey_azora_get_post_title(),
			'url'   => '',
		);
		return $items;
	}

	if ( is_category() || is_tag() || is_tax() ) {
		$term = get_queried_object();
		if ( $term instanceof WP_Term ) {
			if ( is_taxonomy_hierarchical( $term->taxonomy ) ) {
				$ancestors = array_reverse( get_ancestors( $term->term_id, $term->taxonomy ) );
				foreach ( $ancestors as $ancestor_id ) {
					$ancestor = get_term( $ancestor_id, $term->taxonomy );
					if ( $ancestor && ! is_wp_error( $ancestor ) ) {
						$link = get_term_link( $ancestor );
						if ( ! is_wp_error( $link ) ) {
							$items[] = array(
								'label' => $ancestor->name,
								'url'   => $link,
							);
						}
					}
				}
			}
			$items[] = array(
				'label' => $term->name,
				'url'   => '',
			);
		}
		return $items;
	}

	if ( is_post_type_archive() ) {
		$items[] = array(
			'label' => post_type_archive_title( '', false ),
			'url'   => '',
		);
		return $items;
	}

	if ( is_author() ) {
		$author  = get_queried_object();
		$items[] = array(
			'label' => $author instanceof WP_User ? $author->display_name : __( 'Author', 'hey-azora' ),
			'url'   => '',
		);
		return $items;
	}

	if ( is_search() ) {
		$items[] = array(
			/* translators: %s: search query string. */
			'label' => sprintf( __( 'Search: %s', 'hey-azora' ), get_search_query() ),
			'url'   => '',
		);
		return $items;
	}

	if ( is_archive() ) {
		$items[] = array(
			'label' => wp_strip_all_tags( get_the_archive_title() ),
			'url'   => '',
		);
	}

	return $items;
}
