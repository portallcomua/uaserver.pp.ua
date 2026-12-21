<?php
/**
 * Plugin Name: UAServer Header Polish
 * Description: Safe Astra header styling for sticky navigation, mobile menu and readable dropdowns.
 * Version: 1.1.0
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
		/* Keep the Astra header above page content while scrolling. */
		body #masthead,
		body .site-header {
			position: sticky;
			top: 0;
			z-index: 9999;
			background: #fff;
			box-shadow: 0 2px 14px rgba(20, 35, 55, .08);
		}
		body.admin-bar #masthead,
		body.admin-bar .site-header {
			top: 32px;
		}

		/* Desktop navigation: clear spacing, readable links and visible focus. */
		.site-header .main-header-menu > .menu-item > .menu-link,
		.site-header .ast-nav-menu > .menu-item > .menu-link {
			font-weight: 600;
			padding-left: 14px;
			padding-right: 14px;
			transition: color .15s ease, background-color .15s ease;
		}
		.site-header .main-header-menu > .menu-item:hover > .menu-link,
		.site-header .main-header-menu > .menu-item:focus-within > .menu-link {
			color: #075fc7;
		}
		.site-header a:focus-visible,
		.ast-mobile-popup-drawer a:focus-visible {
			outline: 2px solid #075fc7;
			outline-offset: 3px;
		}

		/* High-contrast desktop dropdowns. */
		.site-header .main-header-menu .sub-menu,
		.site-header .main-header-menu .children,
		.site-header .ast-nav-menu .sub-menu {
			background: #fff;
			border: 1px solid rgba(20, 35, 55, .10);
			border-radius: 8px;
			box-shadow: 0 12px 28px rgba(20, 35, 55, .14);
			padding: 6px;
		}
		.site-header .main-header-menu .sub-menu a,
		.site-header .main-header-menu .children a,
		.site-header .ast-nav-menu .sub-menu a {
			color: #172b4d;
			background: #fff;
			line-height: 1.45;
			padding: 10px 14px;
			border-radius: 5px;
		}
		.site-header .main-header-menu .sub-menu a:hover,
		.site-header .main-header-menu .sub-menu a:focus,
		.site-header .main-header-menu .children a:hover,
		.site-header .ast-nav-menu .sub-menu a:hover {
			color: #075fc7;
			background: #f2f6fb;
		}

		/* Preserve Astra native mobile toggle and drawer; improve contrast and touch targets. */
		.ast-mobile-header-wrap,
		.ast-mobile-popup-drawer .ast-mobile-popup-inner,
		.ast-mobile-popup-content,
		.ast-mobile-popup-content .main-header-menu,
		.ast-mobile-popup-content .main-header-menu .sub-menu {
			background: #fff;
		}
		.ast-mobile-header-wrap .menu-toggle,
		.ast-mobile-header-wrap .ast-mobile-menu-trigger-minimal,
		.ast-mobile-header-wrap .ast-button-wrap .menu-toggle {
			min-width: 44px;
			min-height: 44px;
			border-radius: 6px;
		}
		.ast-mobile-popup-content a,
		.ast-mobile-popup-drawer .menu-item > .ast-menu-toggle {
			color: #172b4d;
		}
		.ast-mobile-popup-content .menu-item > .menu-link {
			padding: 13px 18px;
			line-height: 1.4;
		}
		.ast-mobile-popup-content a:hover,
		.ast-mobile-popup-content a:focus {
			color: #075fc7;
			background: #f2f6fb;
		}
		.ast-mobile-popup-drawer .ast-mobile-popup-header {
			background: #fff;
			border-bottom: 1px solid rgba(20, 35, 55, .10);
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
			body.admin-bar #masthead,
			body.admin-bar .site-header {
				top: 46px;
			}
			.site-header .main-header-menu > .menu-item > .menu-link {
				padding-left: 12px;
				padding-right: 12px;
			}
		}
		@media (prefers-reduced-motion: reduce) {
			.site-header * {
				scroll-behavior: auto !important;
				transition-duration: .01ms !important;
			}
		}
	';
	wp_register_style( 'uaserver-header-polish', false, array(), '1.1.0' );
	wp_enqueue_style( 'uaserver-header-polish' );
	wp_add_inline_style( 'uaserver-header-polish', $css );
}
add_action( 'wp_enqueue_scripts', 'uaserver_header_polish_styles', 30 );
