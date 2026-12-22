<?php
/**
 * Plugin Name: UAServer Projects Dropdown Organizer
 * Description: Keeps the Projects dropdown in the exact order saved in WordPress Appearance > Menus.
 * Version: 1.1.0
 * Author: UAServer
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Intentionally no wp_nav_menu_objects sorting or duplicate filtering here.
// WordPress menu order is managed by the administrator and must be displayed
// exactly as saved in Appearance > Menus.
