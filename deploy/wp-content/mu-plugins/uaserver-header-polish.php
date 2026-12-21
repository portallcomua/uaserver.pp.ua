<?php
/**
 * Plugin Name: UAServer Header Polish
 * Description: Safe Astra header styling for sticky navigation, mobile menu and readable dropdowns.
 * Version: 1.0.0
 * Author: UAServer
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Add scoped CSS without editing Astra or the active theme.
 */
function uaserver_header_polish_styles() {
	$css = '
		/* Keep the complete Astra header visible while scrolling. */
		body .site-header {
			position: sticky;
			top: 0;
			z-index: 999;
			background: #fff;
			box-shadow: 0 2px 14px rgba(20, 35, 55, .08);
		}
		body.admin-bar .site-header {
			top: 32px;
		}

		/* Clear, high-contrast desktop dropdowns. */
		.site-header .main-header-menu .sub-menu,
		.site-header .main-header-menu .children,
		.site-header .ast-nav-menu .sub-menu {
			background: #fff;
			border: 1px solid rgba(20, 35, 55, .10);
			box-shadow: 0 12px 28px rgba(20, 35, 55, .14);
		}
		.site-header .main-header-menu .sub-menu a,
		.site-header .main-header-menu .children a,
		.site-header .ast-nav-menu .sub-menu a {
			color: #172b4d;
			background: #fff;
			line-height: 1.45;
		}
		.site-header .main-header-menu .sub-menu a:hover,
		.site-header .main-header-menu .sub-menu a:focus,
		.site-header .main-header-menu .children a:hover,
		.site-header .ast-nav-menu .sub-menu a:hover {
			color: #075fc7;
			background: #f2f6fb;
		}

		/* Preserve Astra native mobile toggle and popup behavior; improve contrast. */
		.ast-mobile-header-wrap,
		.ast-mobile-popup-drawer .ast-mobile-popup-inner,
		.ast-mobile-popup-content,
		.ast-mobile-popup-content .main-header-menu,
		.ast-mobile-popup-content .main-header-menu .sub-menu {
			background: #fff;
		}
		.ast-mobile-popup-content a,
		.ast-mobile-popup-drawer .menu-item > .ast-menu-toggle {
			color: #172b4d;
		}
		.ast-mobile-popup-content a:hover,
		.ast-mobile-popup-content a:focus {
			color: #075fc7;
			background: #f2f6fb;
		}

		/* Remove editor-only front-end widget shortcuts and header language selectors. */
		.site-header .customize-partial-edit-shortcut,
		.site-header .widget .customize-partial-edit-shortcut,
		.site-header .wpml-ls,
		.site-header .trp-language-switcher,
		.site-header .gt_switcher_wrapper,
		.site-header .gtranslate_wrapper {
			display: none !important;
		}

		@media (max-width: 782px) {
			body.admin-bar .site-header {
				top: 46px;
			}
		}
		@media (prefers-reduced-motion: no-preference) {
			.site-header .main-header-menu .sub-menu a {
				transition: color .15s ease, background-color .15s ease;
			}
		}
	';
	wp_register_style( 'uaserver-header-polish', false, array(), '1.0.0' );
	wp_enqueue_style( 'uaserver-header-polish' );
	wp_add_inline_style( 'uaserver-header-polish', $css );
}
add_action( 'wp_enqueue_scripts', 'uaserver_header_polish_styles', 30 );
