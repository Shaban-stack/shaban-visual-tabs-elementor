<?php
/**
 * Compatibility smoke test.
 *
 * Run by .github/workflows/compat-check.yml with `wp eval-file`, against a throwaway WordPress site
 * that has the newest Elementor and this plugin active. It is not part of the released plugin
 * (the tests folder is listed in .distignore).
 *
 * It stops with a non-zero exit code on the first problem.
 *
 * @package Shaban_Visual_Tabs
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$slug = 'shaban-visual-tabs-elementor';
$say  = function ( $message ) {
	echo "ok: {$message}\n";
};
$fail = function ( $message ) {
	fwrite( STDERR, "FAIL: {$message}\n" );
	exit( 1 );
};

// A logged-in administrator for the admin page requests below, and a way to fetch a page.
$admin   = get_user_by( 'login', 'admin' );
$expires = time() + HOUR_IN_SECONDS;
$token   = WP_Session_Tokens::get_instance( $admin->ID )->create( $expires );
$cookies = array(
	AUTH_COOKIE      => wp_generate_auth_cookie( $admin->ID, $expires, 'auth', $token ),
	LOGGED_IN_COOKIE => wp_generate_auth_cookie( $admin->ID, $expires, 'logged_in', $token ),
);
$fetch   = function ( $url, $as_admin = false ) use ( $cookies ) {
	$args = array(
		'timeout'     => 120,
		'redirection' => 0,
	);
	if ( $as_admin ) {
		$args['cookies'] = $cookies;
	}
	$response = wp_remote_get( $url, $args );
	if ( is_wp_error( $response ) ) {
		return array( 0, $response->get_error_message() );
	}
	return array( (int) wp_remote_retrieve_response_code( $response ), (string) wp_remote_retrieve_body( $response ) );
};
$crashed = function ( $body ) {
	return false !== stripos( $body, 'There has been a critical error' ) || false !== stripos( $body, 'Fatal error' ) || false !== stripos( $body, 'Parse error' );
};

if ( ! in_array( $slug . '/' . $slug . '.php', (array) get_option( 'active_plugins', array() ), true ) ) {
	$fail( 'the plugin is not active' );
}

// Elementor is loaded.
if ( ! did_action( 'elementor/loaded' ) || ! defined( 'ELEMENTOR_VERSION' ) ) {
	$fail( 'Elementor did not load' );
}
delete_transient( 'elementor_activation_redirect' );
update_option( 'elementor_onboarded', true );
$say( 'plugin active with Elementor ' . ELEMENTOR_VERSION . ' on WordPress ' . get_bloginfo( 'version' ) . ' and PHP ' . PHP_VERSION );

// The widget(s) register and build their controls.
$manager = \Elementor\Plugin::instance()->widgets_manager;
foreach ( array( 'shabtabs_visual_tabs', 'shabtabs_popup_tab_button' ) as $widget_name ) {
	$widget = $manager->get_widget_types( $widget_name );
	if ( ! $widget ) {
		$fail( "widget {$widget_name} is not registered" );
	}
	$stack = $widget->get_stack();
	if ( empty( $stack['controls'] ) ) {
		$fail( "widget {$widget_name} built no controls" );
	}
	$say( "widget {$widget_name} registered with " . count( $stack['controls'] ) . ' controls' );
}

// Put the main widget on a page and render it on the front end.
$tabs = array();
foreach ( array( 'Web Design', 'SEO', 'Social Media' ) as $i => $title ) {
	$tabs[] = array(
		'_id'          => 'tab' . $i . 'abc12',
		'tab_title'    => $title,
		'tab_slug'     => sanitize_title( $title ),
		'header_type'  => 'icon_text',
		'tab_icon'     => array(
			'value'   => 'fas fa-star',
			'library' => 'fa-solid',
		),
		'content_type' => 'editor',
		'tab_content'  => '<p>Content for ' . $title . '</p>',
	);
}
$page_data = array(
	array(
		'id'       => 'cont123',
		'elType'   => 'container',
		'settings' => array(),
		'elements' => array(
			array(
				'id'         => 'widg123',
				'elType'     => 'widget',
				'widgetType' => 'shabtabs_visual_tabs',
				'settings'   => array( 'tabs' => $tabs ),
				'elements'   => array(),
			),
		),
		'isInner'  => false,
	),
);
$page_id = wp_insert_post(
	array(
		'post_title'  => 'Compatibility test',
		'post_type'   => 'page',
		'post_status' => 'publish',
	)
);
update_post_meta( $page_id, '_elementor_edit_mode', 'builder' );
update_post_meta( $page_id, '_elementor_template_type', 'wp-page' );
update_post_meta( $page_id, '_elementor_version', ELEMENTOR_VERSION );
update_post_meta( $page_id, '_wp_page_template', 'elementor_canvas' );
update_post_meta( $page_id, '_elementor_data', wp_slash( wp_json_encode( $page_data ) ) );

list( $status, $html ) = $fetch( get_permalink( $page_id ) );
if ( 200 !== $status || $crashed( $html ) ) {
	$fail( "front end answered {$status} for the test page" );
}
foreach ( array( 'elementor-widget-shabtabs_visual_tabs', 'eit-tab-title', 'Web Design', 'Social Media' ) as $marker ) {
	if ( false === strpos( $html, $marker ) ) {
		$fail( "front end is missing '{$marker}'" );
	}
}
$say( 'the widget renders on the front end' );

// The Elementor editor opens for that page and knows about the widget.
list( $status, $editor ) = $fetch( admin_url( 'post.php?post=' . $page_id . '&action=elementor' ), true );
if ( 200 !== $status || $crashed( $editor ) ) {
	$fail( "the Elementor editor answered {$status}" );
}
if ( false === strpos( $editor, 'shabtabs_visual_tabs' ) ) {
	$fail( 'the Elementor editor does not list the widget' );
}
$say( 'the Elementor editor opens and lists the widget' );

// The plugin's own admin page opens.
list( $status, $page ) = $fetch( admin_url( 'admin.php?page=shaban-visual-tabs-elementor' ), true );
if ( 200 !== $status || $crashed( $page ) || false === strpos( $page, 'Shaban Visual Tabs for Elementor' ) ) {
	$fail( "the plugin's admin page answered {$status} or looks wrong" );
}
$say( "the plugin's admin page opens" );

// No PHP warnings, notices or deprecations may come from this plugin.
$log_file = getenv( 'COMPAT_DEBUG_LOG' );
$mine     = array();
$others   = 0;
if ( $log_file && is_readable( $log_file ) ) {
	foreach ( file( $log_file ) as $line ) {
		if ( ! preg_match( '/PHP (Warning|Notice|Deprecated|Fatal error|Parse error)|was called incorrectly|is deprecated/i', $line ) ) {
			continue;
		}
		if ( false !== strpos( $line, $slug ) ) {
			$mine[] = trim( $line );
		} else {
			++$others;
		}
	}
}
if ( $mine ) {
	echo "PHP messages that mention this plugin:\n" . implode( "\n", array_slice( $mine, 0, 20 ) ) . "\n";
	$fail( count( $mine ) . ' PHP message(s) mention this plugin' );
}
$say( 'no PHP warnings, notices or deprecations from this plugin' . ( $others ? " ({$others} from WordPress or other plugins, not counted)" : '' ) );

echo "All compatibility checks passed.\n";
