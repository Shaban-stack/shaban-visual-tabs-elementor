<?php
/**
 * Plugin Name: Shaban Visual Tabs for Elementor
 * Plugin URI: https://wordpress.org/plugins/shaban-visual-tabs-elementor/
 * Description: Visual tab layouts for Elementor with image, icon, text headers, responsive grid/carousel controls, and popup tab connector support.
 * Version: 1.0.3
 * Requires at least: 5.8
 * Requires PHP: 7.4
 * Requires Plugins: elementor
 * Elementor tested up to: 4.4.0
 * Author: Shaban
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: shaban-visual-tabs-elementor
 * Domain Path: /languages
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! defined( 'SHABTABS_PLUGIN_FILE' ) )  define( 'SHABTABS_PLUGIN_FILE',  __FILE__ );
if ( ! defined( 'SHABTABS_PLUGIN_PATH' ) )  define( 'SHABTABS_PLUGIN_PATH',  plugin_dir_path( __FILE__ ) );
if ( ! defined( 'SHABTABS_PLUGIN_URL' ) )   define( 'SHABTABS_PLUGIN_URL',   plugin_dir_url( __FILE__ ) );
if ( ! defined( 'SHABTABS_VERSION' ) )      define( 'SHABTABS_VERSION',      '1.0.3' );

final class SHABTABS_Plugin {

	public function __construct() {
		add_action( 'plugins_loaded', [ $this, 'init' ] );
		add_filter( 'plugin_row_meta', [ $this, 'row_meta' ], 10, 2 );
	}

	/**
	 * Add a "Rate this plugin" link to this plugin's row on the Plugins screen.
	 *
	 * @param string[] $links Links shown under the plugin description.
	 * @param string   $file  Plugin file path relative to the plugins folder.
	 * @return string[]
	 */
	public function row_meta( $links, $file ) {
		if ( plugin_basename( SHABTABS_PLUGIN_FILE ) === $file ) {
			$links[] = '<a href="' . esc_url( 'https://wordpress.org/support/plugin/shaban-visual-tabs-elementor/reviews/#new-post' ) . '" target="_blank" rel="noopener">' . esc_html__( 'Rate this plugin', 'shaban-visual-tabs-elementor' ) . ' <span style="color:#ffb900" aria-hidden="true">★★★★★</span></a>';
		}
		return $links;
	}

	public function init() {
		if ( ! did_action( 'elementor/loaded' ) ) {
			add_action( 'admin_notices', [ $this, 'missing_elementor_notice' ] );
			return;
		}

		add_action( 'elementor/elements/categories_registered', [ $this, 'register_category' ] );
		add_action( 'elementor/widgets/register',               [ $this, 'register_widgets' ] );
		add_action( 'elementor/frontend/after_enqueue_styles',  [ $this, 'enqueue_styles' ] );
		add_action( 'elementor/frontend/after_enqueue_scripts', [ $this, 'enqueue_scripts' ] );
		add_action( 'admin_menu',                               [ $this, 'register_admin_dashboard' ] );
		add_action( 'admin_enqueue_scripts', [ $this, 'enqueue_admin_assets' ] );
	}

	public function missing_elementor_notice() {
		if ( ! current_user_can( 'activate_plugins' ) ) return;
		echo '<div class="notice notice-warning is-dismissible"><p>';
		echo esc_html__( 'Shaban Visual Tabs for Elementor requires Elementor to be installed and activated.', 'shaban-visual-tabs-elementor' );
		echo '</p></div>';
	}

	public function register_admin_dashboard() {
		add_menu_page(
			esc_html__( 'Shaban Visual Tabs for Elementor', 'shaban-visual-tabs-elementor' ),
			esc_html__( 'Advance Tabs', 'shaban-visual-tabs-elementor' ),
			'manage_options',
			'shaban-visual-tabs-elementor',
			[ $this, 'render_admin_dashboard' ],
			'dashicons-index-card',
			58
		);
	}


	public function enqueue_admin_assets( $hook ) {
		if ( 'toplevel_page_shaban-visual-tabs-elementor' !== $hook ) {
			return;
		}

		wp_enqueue_style(
			'shaban-visual-tabs-elementor-admin',
			SHABTABS_PLUGIN_URL . 'assets/css/admin.css',
			[],
			SHABTABS_VERSION
		);
	}

	public function render_admin_dashboard() {
		if ( ! current_user_can( 'manage_options' ) ) return;
		?>
		<div class="wrap aet-wrap">
<!-- ══ HERO ══ -->
		<div class="aet-hero">
			<div class="aet-hero-icon">⚡</div>
			<div class="aet-hero-body">
				<div class="aet-hero-badge">Plugin Active</div>
				<h1>Shaban Visual Tabs for Elementor</h1>
				<p>Advanced Elementor tabs widget with image, icon, text headers, hover states, responsive grid &amp; carousel layouts, and a seamless popup-tab connector built for Elementor's native popup system.</p>
			</div>
			<div class="aet-hero-version">v<?php echo esc_html( SHABTABS_VERSION ); ?></div>
		</div>

		<div class="aet-grid">

			<!-- ══ WIDGETS ══ -->
			<div class="aet-card aet-card-accent">
				<h2><span class="aet-icon aet-icon-purple">🧩</span> Widgets Included</h2>
				<p class="aet-subtitle">Search for these in the Elementor panel under <strong>Shaban Visual Tabs for Elementor</strong></p>

				<div class="aet-widget-row">
					<div>
						<span class="aet-widget-badge aet-widget-badge-primary">Primary</span>
					</div>
					<div>
						<div class="aet-widget-name">Image Hover Tabs</div>
						<div class="aet-widget-desc">Full tab widget with image / icon / text / image+text / icon+text tab headers, hover overlays, responsive grid &amp; carousel, and popup-tab connector support.</div>
					</div>
				</div>
				<div class="aet-widget-row">
					<div>
						<span class="aet-widget-badge aet-widget-badge-secondary">Legacy</span>
					</div>
					<div>
						<div class="aet-widget-name">Advance Tab Popup Button</div>
						<div class="aet-widget-desc">Old popup trigger widget. Still functional but the native Elementor trigger method (see Popup Setup below) is recommended instead.</div>
					</div>
				</div>
			</div>

			<!-- ══ QUICK START ══ -->
			<div class="aet-card aet-card-green">
				<h2><span class="aet-icon aet-icon-green">🚀</span> Quick Start</h2>
				<p class="aet-subtitle">Get tabs on your page in under 2 minutes</p>
				<ol class="aet-steps">
					<li>Open a page in Elementor editor.</li>
					<li>Search for <strong>Image Hover Tabs</strong> in the widget panel.</li>
					<li>Drag it onto the canvas.</li>
					<li>Click <strong>Tabs → Add Item</strong> to add each tab.</li>
					<li>Set each tab's <strong>Header Type</strong>: Image, Icon, Text, Image+Text, or Icon+Text.</li>
					<li>Add content using <strong>Editor / Video URL / Elementor Template shortcode</strong>.</li>
					<li>Adjust layout under <strong>Layout → Header Columns</strong> and <strong>Header Display</strong>.</li>
					<li>Save and preview.</li>
				</ol>
			</div>

			<!-- ══ POPUP SETUP ══ -->
			<div class="aet-card aet-card-sky aet-grid-full">
				<h2><span class="aet-icon aet-icon-sky">🔗</span> Popup Tab Connector — How It Works</h2>
				<p class="aet-subtitle">Open a specific tab inside an Elementor Popup when a button is clicked on the page</p>

				<div class="aet-callout aet-callout-green">
					<strong>✅ Recommended approach:</strong> Use Elementor's own native Button / Icon / Image widget to open the popup. This plugin only <em>connects</em> that trigger to the correct tab — it does not open popups itself.
				</div>

				<h3>Step-by-Step Setup</h3>
				<ol class="aet-steps">
					<li>Create an <strong>Elementor Popup</strong> (Templates → Popups).</li>
					<li>Place the <strong>Image Hover Tabs</strong> widget <em>inside</em> that popup.</li>
					<li>In the Image Hover Tabs widget, expand the tab you want to target and set its <strong>Tab Trigger Slug</strong>.<br>Example: <span class="aet-code">project-one</span></li>
					<li>On the <em>page</em> (outside the popup), add a normal Elementor <strong>Button / Icon / Image / Container</strong>.</li>
					<li>Set that element's link to <strong>open the popup</strong> using Elementor's Dynamic Tags → Popup action.</li>
					<li>In that same element, go to <strong>Advanced → CSS Classes</strong>.</li>
					<li>Add the class: <span class="aet-code">aet-open-tab-project-one</span> (no dot, no spaces).</li>
					<li>Save &amp; test. Clicking the button now opens the popup <em>and</em> activates the matching tab automatically.</li>
				</ol>

				<h3>Slug Matching Rule</h3>
				<table class="aet-table">
					<thead><tr><th>Where</th><th>Value</th><th>Notes</th></tr></thead>
					<tbody>
						<tr>
							<td>Image Hover Tabs widget → Tab item → <strong>Tab Trigger Slug</strong></td>
							<td><span class="aet-code">project-one</span></td>
							<td>Set inside the widget for each tab</td>
						</tr>
						<tr>
							<td>Elementor trigger element → Advanced → <strong>CSS Classes</strong></td>
							<td><span class="aet-code">aet-open-tab-project-one</span></td>
							<td>The slug after <code>aet-open-tab-</code> must match exactly</td>
						</tr>
					</tbody>
				</table>

				<h3>All Supported CSS Class Formats</h3>
				<div class="aet-slug-formats">
					<div class="aet-slug-row">
						<span class="aet-tag aet-tag-best">✅ Best</span>
						<span class="aet-code">aet-open-tab-your-slug</span>
					</div>
					<div class="aet-slug-row">
						<span class="aet-tag aet-tag-ok">OK</span>
						<span class="aet-code">aet-tab-your-slug</span>
					</div>
					<div class="aet-slug-row">
						<span class="aet-tag aet-tag-ok">OK</span>
						<span class="aet-code">aetpopup-your-slug</span>
					</div>
				</div>

				<div class="aet-callout aet-callout-amber" style="margin-top: 18px;">
					<strong>⚠️ Common mistake:</strong> Do not add a dot before the class name in the CSS Classes field. Correct: <span class="aet-code">aet-open-tab-project-one</span> — Wrong: <span class="aet-code">.aet-open-tab-project-one</span>
				</div>
			</div>

			<!-- ══ LAYOUT CONTROLS ══ -->
			<div class="aet-card aet-card-accent">
				<h2><span class="aet-icon aet-icon-purple">📐</span> Layout Controls</h2>
				<p class="aet-subtitle">All layout controls support desktop, tablet &amp; mobile breakpoints</p>

				<div class="aet-control-grid">
					<div class="aet-control-item">
						<strong>Tabs Position</strong>
						<span>Top, Right, Bottom, or Left. Changes the flex direction of the widget.</span>
					</div>
					<div class="aet-control-item">
						<strong>Header Columns</strong>
						<span>Number of tab headers per row. Works in both Grid and Carousel modes. 1–60. Set per breakpoint.</span>
					</div>
					<div class="aet-control-item">
						<strong>Header Display</strong>
						<span><em>Grid Tabs</em>: fixed columns grid. <em>Carousel Tabs</em>: horizontally scrollable, shows N tabs at once (based on Header Columns).</span>
					</div>
					<div class="aet-control-item">
						<strong>Carousel Item Width</strong>
						<span>Legacy override. Leave blank to let Header Columns control the visible item count automatically.</span>
					</div>
					<div class="aet-control-item">
						<strong>Hide Carousel Scrollbar</strong>
						<span>Toggle the horizontal scrollbar visibility on carousel mode.</span>
					</div>
					<div class="aet-control-item">
						<strong>Gap</strong>
						<span>Space between tab header items in the nav grid. Responsive.</span>
					</div>
				</div>

				<div class="aet-callout aet-callout-blue" style="margin-top: 16px;">
					<strong>💡 Tip:</strong> To show 3 tabs on desktop and 2 on mobile, set Header Columns to <span class="aet-code">3</span> for Desktop and <span class="aet-code">2</span> for Mobile using the device-switcher icon next to the control.
				</div>
			</div>

			<!-- ══ TAB HEADER CONTROLS ══ -->
			<div class="aet-card aet-card-sky">
				<h2><span class="aet-icon aet-icon-sky">🖼</span> Tab Header Controls</h2>
				<p class="aet-subtitle">Per-tab options in the repeater</p>

				<div class="aet-control-grid">
					<div class="aet-control-item">
						<strong>Header Type</strong>
						<span>Image · Icon · Text · Image+Text · Icon+Text</span>
					</div>
					<div class="aet-control-item">
						<strong>Header Image / Icon</strong>
						<span>Media library image or Elementor icon picker.</span>
					</div>
					<div class="aet-control-item">
						<strong>Show Hover Icon</strong>
						<span>Toggle a hover icon overlay per tab (e.g. play button).</span>
					</div>
					<div class="aet-control-item">
						<strong>Show Title On Hover</strong>
						<span>Displays a title text that appears over the header on hover.</span>
					</div>
					<div class="aet-control-item">
						<strong>Tab Trigger Slug</strong>
						<span>Unique slug used for popup-tab linking. Lowercase, hyphens only.</span>
					</div>
					<div class="aet-control-item">
						<strong>Content Type</strong>
						<span>Editor content · Elementor template shortcode · Video embed URL</span>
					</div>
				</div>

				<h3>Style Options (Style tab)</h3>
				<div class="aet-control-grid">
					<div class="aet-control-item">
						<strong>Header Height Mode</strong>
						<span>Auto (natural ratio) or Custom fixed height.</span>
					</div>
					<div class="aet-control-item">
						<strong>Image Fit</strong>
						<span>Cover · Contain · Auto · Fill</span>
					</div>
					<div class="aet-control-item">
						<strong>Show Hover Elements On Active</strong>
						<span>Keep hover overlay / icon / title visible on the active tab.</span>
					</div>
					<div class="aet-control-item">
						<strong>Content Panel Border &amp; Shadow</strong>
						<span>Border and box-shadow controls for the tab content area.</span>
					</div>
				</div>
			</div>

			<!-- ══ EXAMPLES ══ -->
			<div class="aet-card aet-card-green">
				<h2><span class="aet-icon aet-icon-green">📋</span> Slug Examples</h2>
				<p class="aet-subtitle">Copy-paste these as a reference</p>
				<table class="aet-table">
					<thead><tr><th>Tab Trigger Slug</th><th>CSS Class on Page Trigger</th></tr></thead>
					<tbody>
						<tr><td><span class="aet-code">project-one</span></td><td><span class="aet-code">aet-open-tab-project-one</span></td></tr>
						<tr><td><span class="aet-code">project-two</span></td><td><span class="aet-code">aet-open-tab-project-two</span></td></tr>
						<tr><td><span class="aet-code">project-three</span></td><td><span class="aet-code">aet-open-tab-project-three</span></td></tr>
						<tr><td><span class="aet-code">video-reel</span></td><td><span class="aet-code">aet-open-tab-video-reel</span></td></tr>
						<tr><td><span class="aet-code">case-study-1</span></td><td><span class="aet-code">aet-open-tab-case-study-1</span></td></tr>
					</tbody>
				</table>
			</div>

			<!-- ══ TROUBLESHOOTING ══ -->
			<div class="aet-card aet-card-rose aet-grid-full">
				<h2><span class="aet-icon aet-icon-rose">🛠</span> Troubleshooting</h2>
				<p class="aet-subtitle">Most issues are solved by one of these</p>
				<table class="aet-table">
					<thead><tr><th>Issue</th><th>Cause</th><th>Fix</th></tr></thead>
					<tbody>
						<tr>
							<td>Popup opens but <strong>wrong tab</strong> is active</td>
							<td>Slug mismatch</td>
							<td>Check that <em>Tab Trigger Slug</em> inside the widget exactly matches the slug after <code>aet-open-tab-</code> in the CSS class. Both must be lowercase, hyphenated.</td>
						</tr>
						<tr>
							<td>Popup opens but <strong>reverts to tab 1</strong></td>
							<td>Plugin not updated, or caching</td>
							<td>Make sure you are on the latest plugin version (see Changelog below). Clear all caches (Elementor → Tools → Regenerate CSS &amp; Data, then server/CDN cache).</td>
						</tr>
						<tr>
							<td><strong>Columns setting has no effect</strong></td>
							<td>Header Display set to Carousel on that breakpoint</td>
							<td>Check the device-switcher on <em>Header Display</em>. If it shows Carousel on mobile, the column count controls how many tabs are visible at once in the carousel — switch the view in Elementor editor to mobile to see it.</td>
						</tr>
						<tr>
							<td><strong>Popup does not open at all</strong></td>
							<td>Elementor popup action not set</td>
							<td>This plugin does not open popups. The Elementor trigger element (button, icon, image) must have its link set to open the popup via Elementor Dynamic Tags → Popup. The CSS class is added separately in Advanced → CSS Classes.</td>
						</tr>
						<tr>
							<td>CSS class <strong>not triggering</strong> the right tab</td>
							<td>Dot added before class, or wrong format</td>
							<td>In Advanced → CSS Classes, enter: <span class="aet-code">aet-open-tab-your-slug</span> — no leading dot, no quotes.</td>
						</tr>
						<tr>
							<td><strong>Changes not showing</strong> on the frontend</td>
							<td>CSS / page cache</td>
							<td>Elementor → Tools → Regenerate CSS &amp; Data. Then clear: server cache, Hostinger/cPanel cache, CDN cache, and your browser cache.</td>
						</tr>
						<tr>
							<td>Widget <strong>not found</strong> in Elementor panel</td>
							<td>Plugin inactive or Elementor version mismatch</td>
							<td>Make sure the plugin is active in WordPress → Plugins. Elementor 3.x+ required.</td>
						</tr>
					</tbody>
				</table>
			</div>

			<!-- ══ CHANGELOG ══ -->
			<div class="aet-card aet-card-amber aet-grid-full">
				<h2><span class="aet-icon aet-icon-amber">📜</span> Changelog</h2>
				<p class="aet-subtitle">Recent version history</p>
				<table class="aet-table">
					<thead><tr><th>Version</th><th>Key Changes</th></tr></thead>
					<tbody>
						<tr><td><strong>1.0.1</strong></td><td>Fixed the Popup Button widget's HTML Tag control being ignored (button/div/a now render correctly). Popup-triggering buttons are automatically kept as a link when they open an Elementor popup, since that's required for the popup to open reliably.</td></tr>
						<tr><td>1.0.0</td><td>Initial public release. Image/icon/text tab headers, responsive grid &amp; carousel layouts, hover states, and the popup-tab connector (native Elementor popup trigger + CSS class linking, with MutationObserver fallback for edge cases). Single unified popup/show handler to prevent tab reversion. JS inline styles take priority over the Elementor stylesheet for column layout.</td></tr>
					</tbody>
				</table>
			</div>

		</div><!-- /.aet-grid -->
		</div><!-- /.aet-wrap -->
		<?php
	}

	public function register_category( $elements_manager ) {
		$elements_manager->add_category(
			'shaban-visual-tabs-elementor-widgets',
			[
				'title' => esc_html__( 'Shaban Visual Tabs for Elementor', 'shaban-visual-tabs-elementor' ),
				'icon'  => 'fa fa-plug',
			]
		);
	}

	public function register_widgets( $widgets_manager ) {
		require_once SHABTABS_PLUGIN_PATH . 'widgets/class-shabtabs-image-tabs-widget.php';
		require_once SHABTABS_PLUGIN_PATH . 'widgets/class-shabtabs-popup-tab-button-widget.php';

		$widgets_manager->register( new \Shaban_Visual_Tabs_Elementor\Widgets\SHABTABS_Image_Tabs_Widget() );
		$widgets_manager->register( new \Shaban_Visual_Tabs_Elementor\Widgets\SHABTABS_Popup_Tab_Button_Widget() );
	}

	public function enqueue_styles() {
		wp_enqueue_style(
			'eit-image-hover-tabs',
			SHABTABS_PLUGIN_URL . 'assets/css/shaban-visual-tabs-elementor.css',
			[],
			SHABTABS_VERSION
		);
	}

	public function enqueue_scripts() {
		wp_enqueue_script(
			'eit-image-hover-tabs',
			SHABTABS_PLUGIN_URL . 'assets/js/shaban-visual-tabs-elementor.js',
			[ 'jquery', 'elementor-frontend' ],
			SHABTABS_VERSION,
			true
		);
	}
}

new SHABTABS_Plugin();
