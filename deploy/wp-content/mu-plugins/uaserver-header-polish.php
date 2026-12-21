<?php
/**
 * Plugin Name: UAServer Header Polish
 * Description: Safe Astra header styling for sticky navigation, readable menus and mobile navigation.
 * Version: 1.2.4
 * Author: UAServer
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Remove the Widgets shortcut from the front-end admin bar.
 */
function uaserver_header_polish_remove_widgets_admin_bar( $wp_admin_bar ) {
	if ( ! is_object( $wp_admin_bar ) ) {
		return;
	}
	$wp_admin_bar->remove_node( 'widgets' );
	$wp_admin_bar->remove_node( 'customize' );
	$wp_admin_bar->remove_node( 'customize-widgets' );
	$wp_admin_bar->remove_node( 'new-content' );
	$wp_admin_bar->remove_node( 'edit' );
	$wp_admin_bar->remove_node( 'site-editor' );

	// Also remove toolbar entries by destination, regardless of their translated title or node ID.
	if ( method_exists( $wp_admin_bar, 'get_nodes' ) ) {
		foreach ( (array) $wp_admin_bar->get_nodes() as $node ) {
			$href = isset( $node->href ) ? html_entity_decode( (string) $node->href ) : '';
			if ( $href && ( false !== strpos( $href, 'widgets.php' ) || false !== strpos( $href, 'customize.php' ) ) ) {
				$wp_admin_bar->remove_node( $node->id );
			}
		}
	}
}
add_action( 'admin_bar_menu', 'uaserver_header_polish_remove_widgets_admin_bar', 999 );
add_action( 'wp_before_admin_bar_render', 'uaserver_header_polish_remove_widgets_admin_bar', 999 );

/**
 * Add scoped CSS without editing Astra or the active theme.
 */
function uaserver_header_polish_styles() {
	$css = <<<'UASERVER_CSS'
/* Keep the header transparent so it blends into the page background. */
body #masthead,
body .site-header {
	position: fixed !important;
	top: 0;
	left: 0;
	right: 0;
	width: 100%;
	z-index: 99999;
	background: transparent !important;
	background-color: transparent !important;
	box-shadow: none !important;
}
body #masthead .ast-primary-header-bar,
body #masthead .ast-main-header-wrap,
body #masthead .ast-primary-header,
body .site-header .ast-primary-header-bar,
body .site-header .ast-main-header-wrap,
body .site-header .ast-primary-header,
body .site-header .ast-builder-grid-row {
	background: transparent !important;
	background-color: transparent !important;
	box-shadow: none !important;
}
body.admin-bar #masthead,
body.admin-bar .site-header { top: 32px; }

/* Home page: white primary links; inner pages: black primary links. */
body.home .site-header .main-header-menu > .menu-item > .menu-link,
body.front-page .site-header .main-header-menu > .menu-item > .menu-link,
body.home .site-header .ast-nav-menu > .menu-item > .menu-link,
body.front-page .site-header .ast-nav-menu > .menu-item > .menu-link {
	color: #fff !important;
	font-weight: 600;
}
body:not(.home):not(.front-page) .site-header .main-header-menu > .menu-item > .menu-link,
body:not(.home):not(.front-page) .site-header .ast-nav-menu > .menu-item > .menu-link {
	color: #111 !important;
	font-weight: 600;
}
.site-header .main-header-menu > .menu-item > .menu-link,
.site-header .ast-nav-menu > .menu-item > .menu-link {
	padding-left: 14px;
	padding-right: 14px;
	transition: color .15s ease, background-color .15s ease;
}
body.home .site-header .main-header-menu > .menu-item:hover > .menu-link,
body.front-page .site-header .main-header-menu > .menu-item:hover > .menu-link {
	color: #fff !important;
}
body:not(.home):not(.front-page) .site-header .main-header-menu > .menu-item:hover > .menu-link,
body:not(.home):not(.front-page) .site-header .main-header-menu > .menu-item:focus-within > .menu-link,
body:not(.home):not(.front-page) .site-header .ast-nav-menu > .menu-item:hover > .menu-link,
body:not(.home):not(.front-page) .site-header .ast-nav-menu > .menu-item:focus-within > .menu-link {
	color: #111 !important;
	background: transparent !important;
	background-color: transparent !important;
}
.site-header a:focus-visible,
.ast-mobile-popup-drawer a:focus-visible {
	outline: 2px solid #075fc7;
	outline-offset: 3px;
}

/* Force inner-page primary navigation to remain black on transparent background,
   including Astra hover, focus, current-item and active states. */
body:not(.home):not(.front-page) #masthead .main-header-menu > .menu-item > .menu-link,
body:not(.home):not(.front-page) #masthead .main-header-menu > .menu-item:hover > .menu-link,
body:not(.home):not(.front-page) #masthead .main-header-menu > .menu-item:focus > .menu-link,
body:not(.home):not(.front-page) #masthead .main-header-menu > .menu-item:focus-within > .menu-link,
body:not(.home):not(.front-page) #masthead .main-header-menu > .menu-item.current-menu-item > .menu-link,
body:not(.home):not(.front-page) #masthead .main-header-menu > .menu-item.current-menu-ancestor > .menu-link,
body:not(.home):not(.front-page) #masthead .ast-nav-menu > .menu-item > .menu-link,
body:not(.home):not(.front-page) #masthead .ast-nav-menu > .menu-item:hover > .menu-link,
body:not(.home):not(.front-page) #masthead .ast-nav-menu > .menu-item:focus-within > .menu-link {
	color: #111 !important;
	background: transparent !important;
	background-color: transparent !important;
}

/* Dropdowns: white surface and dark readable text. */
.site-header .main-header-menu .sub-menu,
.site-header .main-header-menu .children,
.site-header .ast-nav-menu .sub-menu {
	background: #fff !important;
	border: 1px solid rgba(20, 35, 55, .10);
	border-radius: 8px;
	box-shadow: 0 12px 28px rgba(20, 35, 55, .14);
	padding: 6px;
}
.site-header .main-header-menu .sub-menu a,
.site-header .main-header-menu .children a,
.site-header .ast-nav-menu .sub-menu a {
	color: #172b4d !important;
	background: #fff !important;
	line-height: 1.45;
	padding: 10px 14px;
	border-radius: 5px;
}
.site-header .main-header-menu .sub-menu a:hover,
.site-header .main-header-menu .sub-menu a:focus,
.site-header .main-header-menu .children a:hover,
.site-header .ast-nav-menu .sub-menu a:hover {
	color: #075fc7 !important;
	background: #f2f6fb !important;
}

/* Mobile drawer remains readable and keeps Astra's native menu toggle. */
.ast-mobile-header-wrap,
.ast-mobile-popup-drawer .ast-mobile-popup-inner,
.ast-mobile-popup-content,
.ast-mobile-popup-content .main-header-menu,
.ast-mobile-popup-content .main-header-menu .sub-menu {
	background: #fff !important;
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
	color: #172b4d !important;
}
.ast-mobile-popup-content .menu-item > .menu-link {
	padding: 13px 18px;
	line-height: 1.4;
}
.ast-mobile-popup-content a:hover,
.ast-mobile-popup-content a:focus {
	color: #075fc7 !important;
	background: #f2f6fb !important;
}
.ast-mobile-popup-drawer .ast-mobile-popup-header {
	background: #fff !important;
	border-bottom: 1px solid rgba(20, 35, 55, .10);
}

/* Hide widget-add/edit controls and header language selectors on the front end. */
.customize-partial-edit-shortcut,
.widget .edit-link,
.widget-add-button,
.widget-add-control,
.ast-widget-add-button,
.widget-area .customize-partial-edit-shortcut,
#wp-admin-bar-widgets,
#wp-admin-bar-customize,
#wpadminbar a[href*="widgets.php"],
#wpadminbar a[href*="customize.php"],
a[href*="widgets.php"].ab-item,
.site-header .wpml-ls,
.site-header .trp-language-switcher,
.site-header .gt_switcher_wrapper,
.site-header .gtranslate_wrapper {
	display: none !important;
}

@media (max-width: 782px) {
	body.admin-bar #masthead,
	body.admin-bar .site-header { top: 46px; }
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
UASERVER_CSS;

	wp_register_style( 'uaserver-header-polish', false, array(), '1.2.4' );
	wp_enqueue_style( 'uaserver-header-polish' );
	wp_add_inline_style( 'uaserver-header-polish', $css );
}
add_action( 'wp_enqueue_scripts', 'uaserver_header_polish_styles', 30 );

/**
 * Keep the header pinned without relying on Astra's nested overflow wrappers.
 * Compensate for its measured height so page content is never hidden underneath.
 */
function uaserver_header_polish_pin_header() {
	if ( is_admin() ) {
		return;
	}
	?>
	<script>
	(function () {
		function pinUAServerHeader() {
			var header = document.getElementById('masthead') || document.querySelector('.site-header');
			if (!header) return;
			var adminBar = document.getElementById('wpadminbar');
			var adminOffset = adminBar ? adminBar.offsetHeight : 0;
			header.style.setProperty('position', 'fixed', 'important');
			header.style.setProperty('top', adminOffset + 'px', 'important');
			header.style.setProperty('left', '0', 'important');
			header.style.setProperty('right', '0', 'important');
			header.style.setProperty('width', '100%', 'important');
			header.style.setProperty('z-index', '99999', 'important');
			document.body.style.paddingTop = header.offsetHeight + 'px';
		}
		if (document.readyState === 'loading') {
			document.addEventListener('DOMContentLoaded', pinUAServerHeader);
		} else {
			pinUAServerHeader();
		}
		window.addEventListener('load', pinUAServerHeader);
		window.addEventListener('resize', pinUAServerHeader);
	})();
	</script>
	<?php
}
add_action( 'wp_footer', 'uaserver_header_polish_pin_header', 99 );


