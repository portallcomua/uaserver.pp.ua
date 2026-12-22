<?php
/**
 * Plugin Name: UAServer Projects Dropdown Organizer
 * Description: Sorts only direct children of the “Проекти” navigation item alphabetically and hides exact duplicate links in the rendered menu. Does not delete menu records.
 * Version: 1.0.0
 * Author: UAServer
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Sort the children of the Projects dropdown without changing other menu items.
 *
 * Duplicate URLs are suppressed only in the rendered menu; the original menu
 * records remain untouched and can be restored by disabling this MU plugin.
 *
 * @param array    $items Menu items.
 * @param stdClass $args  Menu arguments.
 * @return array
 */
function uaserver_projects_dropdown_organize( $items, $args ) {
	if ( is_admin() || ! is_array( $items ) || count( $items ) < 2 ) {
		return $items;
	}

	$parents = array();
	foreach ( $items as $item ) {
		$title = isset( $item->title ) ? trim( wp_strip_all_tags( (string) $item->title ) ) : '';
		$normalized = function_exists( 'mb_strtolower' ) ? mb_strtolower( $title, 'UTF-8' ) : strtolower( $title );
		if ( in_array( $normalized, array( 'проекти', 'проекты', 'projects' ), true ) ) {
			$parents[] = (int) $item->ID;
		}
	}

	if ( empty( $parents ) ) {
		return $items;
	}

	foreach ( $parents as $parent_id ) {
		$children = array();
		$seen_urls = array();

		foreach ( $items as $index => $item ) {
			if ( (int) $item->menu_item_parent !== $parent_id ) {
				continue;
			}

			$url = isset( $item->url ) ? trim( html_entity_decode( (string) $item->url, ENT_QUOTES, 'UTF-8' ) ) : '';
			$key = untrailingslashit( $url );

			// Keep the first occurrence of an exact destination; do not delete DB records.
			if ( '' !== $key && isset( $seen_urls[ $key ] ) ) {
				unset( $items[ $index ] );
				continue;
			}

			if ( '' !== $key ) {
				$seen_urls[ $key ] = true;
			}
			$children[] = $item;
		}

		if ( count( $children ) < 2 ) {
			continue;
		}

		$collator = class_exists( 'Collator' ) ? new Collator( 'uk_UA' ) : null;
		usort(
			$children,
			static function ( $a, $b ) use ( $collator ) {
				$a_title = trim( wp_strip_all_tags( (string) $a->title ) );
				$b_title = trim( wp_strip_all_tags( (string) $b->title ) );
				if ( $collator ) {
					return $collator->compare( $a_title, $b_title );
				}
				$a_title = remove_accents( $a_title );
				$b_title = remove_accents( $b_title );
				return strnatcasecmp( $a_title, $b_title );
			}
		);

		$child_ids = array_fill_keys( array_map( 'intval', wp_list_pluck( $children, 'ID' ) ), true );
		$first_slot = null;
		foreach ( $items as $index => $item ) {
			if ( isset( $child_ids[ (int) $item->ID ] ) ) {
				$first_slot = $index;
				break;
			}
		}

		if ( null !== $first_slot ) {
			$rebuilt = array();
			$inserted = false;
			foreach ( $items as $index => $item ) {
				if ( isset( $child_ids[ (int) $item->ID ] ) ) {
					if ( ! $inserted ) {
						foreach ( $children as $child ) {
							$rebuilt[] = $child;
						}
						$inserted = true;
					}
					continue;
				}
				$rebuilt[] = $item;
			}
			$items = $rebuilt;
		}
	}

	return array_values( $items );
}
add_filter( 'wp_nav_menu_objects', 'uaserver_projects_dropdown_organize', 100, 2 );
