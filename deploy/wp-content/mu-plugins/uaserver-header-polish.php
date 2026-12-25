<?php
/**
 * Plugin Name: UAServer Header Polish
 * Description: Desktop sticky Astra header, floating mobile menu trigger and project post metadata cleanup.
 * Version: 1.3.0
 * Author: UAServer
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Remove the Widgets shortcut even when another plugin adds it late.
 *
 * @param WP_Admin_Bar|null $admin_bar Admin bar instance.
 */
function uaserver_header_polish_remove_widgets_admin_bar( $admin_bar = null ) {
	if ( ! is_object( $admin_bar ) ) {
		global $wp_admin_bar;
		$admin_bar = $wp_admin_bar;
	}
	if ( ! is_object( $admin_bar ) || ! method_exists( $admin_bar, 'get_nodes' ) ) {
		return;
	}

	$remove_ids = array(
		'widgets',
		'customize-widgets',
		'customize',
		'new-content',
		'site-editor',
	);

	foreach ( $remove_ids as $node_id ) {
		$admin_bar->remove_node( $node_id );
	}

	foreach ( (array) $admin_bar->get_nodes() as $node ) {
		$href  = isset( $node->href ) ? html_entity_decode( (string) $node->href ) : '';
		$title = isset( $node->title ) ? wp_strip_all_tags( (string) $node->title ) : '';
		if (
			( $href && ( false !== strpos( $href, 'widgets.php' ) || false !== strpos( $href, 'customize.php' ) ) )
			|| ( $title && false !== stripos( $title, 'додати віджет' ) )
		) {
			$admin_bar->remove_node( $node->id );
		}
	}
}
add_action( 'admin_bar_menu', 'uaserver_header_polish_remove_widgets_admin_bar', PHP_INT_MAX, 1 );
add_action( 'wp_before_admin_bar_render', 'uaserver_header_polish_remove_widgets_admin_bar', PHP_INT_MAX );

/**
 * Sticky header styles. The fixed header copies the page background so the
 * complete menu bar remains a single opaque white panel while scrolling.
 */
function uaserver_header_polish_styles() {
	$css = <<<'UASERVER_CSS'
/* Pin the complete Astra masthead, not only its inner navigation row. */
html body #masthead,
html body .site-header {
	position: fixed !important;
	top: 0 !important;
	left: 0 !important;
	right: 0 !important;
	width: 100% !important;
	max-width: none !important;
	z-index: 99999 !important;
	background: #fff !important;
	background-color: #fff !important;
	background-image: none !important;
	box-shadow: 0 4px 18px rgba(20, 35, 55, .12) !important;
}

/* Inner Astra rows must not paint separate strips over the masthead. */
html body #masthead .ast-main-header-wrap,
html body #masthead .ast-primary-header-bar,
html body #masthead .ast-primary-header,
html body #masthead .ast-builder-grid-row,
html body .site-header .ast-main-header-wrap,
html body .site-header .ast-primary-header-bar,
html body .site-header .ast-primary-header,
html body .site-header .ast-builder-grid-row {
	background: #fff !important;
	background-color: #fff !important;
	background-image: none !important;
	box-shadow: none !important;
}

/* The admin bar is above the pinned masthead. */
body.admin-bar #masthead,
body.admin-bar .site-header { top: 32px !important; }

@media (max-width: 782px) {
	body.admin-bar #masthead,
	body.admin-bar .site-header { top: 46px !important; }
}

/* One consistent dark navigation palette on every page. */
#masthead .main-header-menu > .menu-item > .menu-link,
#masthead .main-header-menu > .menu-item:hover > .menu-link,
#masthead .main-header-menu > .menu-item:focus > .menu-link,
#masthead .main-header-menu > .menu-item:focus-within > .menu-link,
#masthead .main-header-menu > .menu-item.current-menu-item > .menu-link,
#masthead .main-header-menu > .menu-item.current-menu-ancestor > .menu-link,
#masthead .ast-nav-menu > .menu-item > .menu-link,
#masthead .ast-nav-menu > .menu-item:hover > .menu-link,
#masthead .ast-nav-menu > .menu-item:focus-within > .menu-link {
	color: #172b4d !important;
	background: transparent !important;
	background-color: transparent !important;
	font-weight: 600;
}
#masthead .main-header-menu > .menu-item > .menu-link,
#masthead .ast-nav-menu > .menu-item > .menu-link {
	padding-left: 14px;
	padding-right: 14px;
	transition: color .15s ease, background-color .15s ease;
}
#masthead .main-header-menu > .menu-item:hover > .menu-link,
#masthead .main-header-menu > .menu-item:focus-within > .menu-link,
#masthead .ast-nav-menu > .menu-item:hover > .menu-link {
	color: #075fc7 !important;
}

/* Dropdowns remain a separate white surface with readable dark text. */
#masthead .main-header-menu .sub-menu,
#masthead .main-header-menu .children,
#masthead .ast-nav-menu .sub-menu {
	background: #fff !important;
	border: 1px solid rgba(20, 35, 55, .10);
	border-radius: 8px;
	box-shadow: 0 12px 28px rgba(20, 35, 55, .14);
	padding: 6px;
}
#masthead .main-header-menu .sub-menu a,
#masthead .main-header-menu .children a,
#masthead .ast-nav-menu .sub-menu a {
	color: #172b4d !important;
	background: #fff !important;
	line-height: 1.45;
	padding: 10px 14px;
	border-radius: 5px;
}
#masthead .main-header-menu .sub-menu a:hover,
#masthead .main-header-menu .sub-menu a:focus,
#masthead .main-header-menu .children a:hover,
#masthead .ast-nav-menu .sub-menu a:hover {
	color: #075fc7 !important;
	background: #f2f6fb !important;
}

/* Mobile: remove the full-width header strip and expose only a floating menu control. */
@media (max-width: 921px) {
	html body #masthead,
	html body .site-header {
		position: absolute !important;
		top: 0 !important;
		left: 0 !important;
		right: 0 !important;
		width: 100% !important;
		height: 0 !important;
		min-height: 0 !important;
		margin: 0 !important;
		padding: 0 !important;
		background: transparent !important;
		background-color: transparent !important;
		box-shadow: none !important;
		border: 0 !important;
		overflow: visible !important;
		pointer-events: none !important;
	}
	#masthead .ast-main-header-wrap,
	#masthead .ast-primary-header-bar,
	#masthead .ast-primary-header,
	#masthead .ast-builder-grid-row,
	.site-header .ast-main-header-wrap,
	.site-header .ast-primary-header-bar,
	.site-header .ast-primary-header,
	.site-header .ast-builder-grid-row {
		height: 0 !important;
		min-height: 0 !important;
		margin: 0 !important;
		padding: 0 !important;
		background: transparent !important;
		box-shadow: none !important;
		overflow: visible !important;
	}
	#masthead .site-branding,
	#masthead .ast-builder-menu,
	#masthead .ast-header-html,
	#masthead .ast-header-social-wrap,
	#masthead .ast-header-account,
	#masthead .ast-header-search,
	#masthead .ast-header-woo-cart {
		display: none !important;
	}
	#masthead .ast-mobile-menu-trigger-minimal,
	#masthead .menu-toggle.main-header-menu-toggle {
		position: fixed !important;
		top: auto !important;
		left: auto !important;
		right: max(18px, env(safe-area-inset-right)) !important;
		bottom: max(18px, env(safe-area-inset-bottom)) !important;
		z-index: 100001 !important;
		display: flex !important;
		align-items: center !important;
		justify-content: center !important;
		width: 58px !important;
		min-width: 58px !important;
		height: 58px !important;
		min-height: 58px !important;
		padding: 0 !important;
		border: 0 !important;
		border-radius: 50% !important;
		background: #17365f !important;
		color: #fff !important;
		box-shadow: 0 5px 22px rgba(10, 28, 52, .32) !important;
		pointer-events: auto !important;
	}
	#masthead .ast-mobile-menu-trigger-minimal svg,
	#masthead .menu-toggle.main-header-menu-toggle svg,
	#masthead .ast-mobile-menu-trigger-minimal .mobile-menu-toggle-icon,
	#masthead .menu-toggle.main-header-menu-toggle .mobile-menu-toggle-icon {
		fill: #fff !important;
		color: #fff !important;
	}
	#masthead .ast-mobile-menu-trigger-minimal .mobile-menu-wrap,
	#masthead .menu-toggle.main-header-menu-toggle .mobile-menu-wrap {
		display: none !important;
	}
	.ast-mobile-popup-drawer,
	.ast-mobile-popup-drawer .ast-mobile-popup-inner {
		z-index: 100002 !important;
	}
}

/* Hide Astra breadcrumbs and author byline only on UAPM-generated project posts. */
.uaserver-project-post .ast-breadcrumbs-wrapper,
.uaserver-project-post .ast-breadcrumbs,
.uaserver-project-post .ast-breadcrumbs-content,
.uaserver-project-post .breadcrumb,
.uaserver-project-post .entry-meta .byline,
.uaserver-project-post .entry-meta .posted-by,
.uaserver-project-post .entry-meta .author,
.uaserver-project-post .ast-author-avatar,
.uaserver-project-post .ast-post-meta-container .byline {
	display: none !important;
}

/* Mobile drawer stays independent from the desktop masthead background. */
.ast-mobile-header-wrap,
.ast-mobile-popup-drawer .ast-mobile-popup-inner,
.ast-mobile-popup-content,
.ast-mobile-popup-content .main-header-menu,
.ast-mobile-popup-content .main-header-menu .sub-menu,
.ast-mobile-popup-drawer .ast-mobile-popup-header {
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
	border-bottom: 1px solid rgba(20, 35, 55, .10);
}

/* Remove widget/customizer shortcuts from the front-end toolbar. */
#wpadminbar #wp-admin-bar-widgets,
#wpadminbar #wp-admin-bar-customize-widgets,
#wpadminbar #wp-admin-bar-customize,
#wpadminbar li[id*="widget"],
#wpadminbar a[href*="widgets.php"],
#wpadminbar a[href*="customize.php"],
a[href*="widgets.php"].ab-item,
.customize-partial-edit-shortcut,
.widget-add-button,
.widget-add-control,
.ast-widget-add-button,
.widget-area .customize-partial-edit-shortcut {
	display: none !important;
}

.site-header a:focus-visible,
.ast-mobile-popup-drawer a:focus-visible {
	outline: 2px solid #075fc7;
	outline-offset: 3px;
}

@media (prefers-reduced-motion: reduce) {
	#masthead * {
		transition-duration: .01ms !important;
	}
}
UASERVER_CSS;

	wp_register_style( 'uaserver-header-polish', false, array(), '1.2.6' );
	wp_enqueue_style( 'uaserver-header-polish' );
	wp_add_inline_style( 'uaserver-header-polish', $css );
}
add_action( 'wp_enqueue_scripts', 'uaserver_header_polish_styles', 30 );

/**
 * Measure the whole masthead once it has rendered and reserve its space.
 * The header itself stays fixed as one complete panel while the page scrolls.
 */
function uaserver_header_polish_pin_header() {
	if ( is_admin() ) {
		return;
	}
	?>
	<script>
	(function () {
		function syncUAServerHeader() {
			var header = document.getElementById('masthead') || document.querySelector('.site-header');
			if (!header) return;

			var adminBar = document.getElementById('wpadminbar');
			var offset = adminBar ? adminBar.getBoundingClientRect().height : 0;
			var height = header.getBoundingClientRect().height;
			var mobile = window.matchMedia && window.matchMedia('(max-width: 921px)').matches;

			if (mobile) {
				header.style.setProperty('position', 'absolute', 'important');
				header.style.setProperty('top', '0', 'important');
				header.style.setProperty('left', '0', 'important');
				header.style.setProperty('right', '0', 'important');
				header.style.setProperty('width', '100%', 'important');
				header.style.setProperty('height', '0', 'important');
				header.style.setProperty('min-height', '0', 'important');
				header.style.setProperty('padding', '0', 'important');
				header.style.setProperty('margin', '0', 'important');
				header.style.setProperty('background', 'transparent', 'important');
				header.style.setProperty('box-shadow', 'none', 'important');
				header.querySelectorAll('.ast-main-header-wrap, .ast-primary-header-bar, .ast-primary-header, .ast-builder-grid-row').forEach(function (row) {
					row.style.setProperty('height', '0', 'important');
					row.style.setProperty('min-height', '0', 'important');
					row.style.setProperty('padding', '0', 'important');
					row.style.setProperty('margin', '0', 'important');
					row.style.setProperty('background', 'transparent', 'important');
				});
				document.body.style.paddingTop = '0';
			} else {
				header.style.setProperty('position', 'fixed', 'important');
				header.style.setProperty('top', offset + 'px', 'important');
				header.style.setProperty('left', '0', 'important');
				header.style.setProperty('right', '0', 'important');
				header.style.setProperty('width', '100%', 'important');
				header.style.setProperty('max-width', 'none', 'important');
				header.style.setProperty('z-index', '99999', 'important');
				header.style.setProperty('background-color', '#fff', 'important');
				header.style.setProperty('background-image', 'none', 'important');
				header.querySelectorAll('.ast-main-header-wrap, .ast-primary-header-bar, .ast-primary-header, .ast-builder-grid-row').forEach(function (row) {
					row.style.setProperty('background-color', '#fff', 'important');
					row.style.setProperty('background-image', 'none', 'important');
				});
				document.body.style.paddingTop = height + 'px';
			}

			/* Last-resort cleanup for toolbar items injected after PHP menu hooks. */
			var toolbar = document.getElementById('wpadminbar');
			if (toolbar) {
				toolbar.querySelectorAll('a[href*="widgets.php"], a[href*="customize.php"]').forEach(function (link) {
					var item = link.closest('li');
					if (item) item.remove();
				});
				toolbar.querySelectorAll('li[id*="widget"]').forEach(function (item) {
					item.remove();
				});
			}
		}

		if (document.readyState === 'loading') {
			document.addEventListener('DOMContentLoaded', syncUAServerHeader);
		} else {
			syncUAServerHeader();
		}
		window.addEventListener('load', syncUAServerHeader);
		window.addEventListener('resize', syncUAServerHeader);
	})();
	</script>
	<?php
}
add_action( 'wp_footer', 'uaserver_header_polish_pin_header', 99 );


/**
 * Mark generated project posts so breadcrumb and author cleanup stays scoped.
 */
function uaserver_header_polish_project_body_class( $classes ) {
	if ( is_singular( 'post' ) ) {
		$post_id = get_queried_object_id();
		if ( $post_id && get_post_meta( $post_id, '_uapm_project_id', true ) ) {
			$classes[] = 'uaserver-project-post';
		}
	}
	return $classes;
}
add_filter( 'body_class', 'uaserver_header_polish_project_body_class', 20 );
