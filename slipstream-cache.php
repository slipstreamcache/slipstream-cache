<?php
/**
 * Plugin Name: Slipstream Cache
 * Plugin URI: https://github.com/slipstreamcache/slipstream-cache
 * Description: Page caching and performance optimization for WordPress. Based on WP Rocket. Independent project, not affiliated with WP Media.
 * Version: 3.24.5.1
 * Requires at least: 5.8
 * Requires PHP: 7.4
 * Author: Slipstream Cache
 * Author URI: https://github.com/slipstreamcache
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Update URI: https://github.com/slipstreamcache/slipstream-cache
 *
 * Text Domain: rocket
 * Domain Path: /languages
 *
 * Copyright 2013-2026 WP Rocket
 *
 * Slipstream Cache is a modified version of WP Rocket (https://github.com/wp-media/wp-rocket),
 * distributed under the GNU General Public License, version 2 or later.
 * This file was renamed from wp-rocket.php and modified for Slipstream Cache on 2027-01-01:
 * plugin header, check for the original plugin, protection of the shared data when the
 * original plugin is deleted, removal of the licence data include.
 */

defined( 'ABSPATH' ) || exit;

/*
 * Slipstream Cache keeps the internal names of WP Rocket (constants, functions, classes, options),
 * so it must not load when the original plugin is loaded or active on the site.
 */
require_once __DIR__ . '/inc/Slipstream/guard.php';
require_once __DIR__ . '/inc/Slipstream/shared-data.php';

if ( slipstream_cache_original_plugin_active( __FILE__ ) ) {
	add_action( 'admin_init', 'slipstream_cache_stand_down' );
	add_action( 'admin_notices', 'slipstream_cache_conflict_notice' );
	add_action( 'network_admin_notices', 'slipstream_cache_conflict_notice' );

	return;
}

/*
 * The uninstall routine of WP Rocket erases the settings, the cache and the database tables that both plugins share.
 * In the request that deletes WP Rocket, Slipstream Cache only keeps that data in place and loads nothing else.
 */
if ( slipstream_cache_guard_shared_data( __FILE__ ) ) {
	return;
}

add_action( 'admin_notices', 'slipstream_cache_original_blocked_notice' );
add_action( 'network_admin_notices', 'slipstream_cache_original_blocked_notice' );

// Rocket defines.
define( 'WP_ROCKET_VERSION',               '3.24.5.1' );
define( 'WP_ROCKET_WP_VERSION',            '5.8' );
define( 'WP_ROCKET_WP_VERSION_TESTED',     '7.2' );
define( 'WP_ROCKET_PHP_VERSION',           '7.4' );
define( 'WP_ROCKET_PRIVATE_KEY',           false );
define( 'WP_ROCKET_SLUG',                  'wp_rocket_settings' );
define( 'SLIPSTREAM_CACHE_URL',            'https://github.com/slipstreamcache/slipstream-cache' );
define( 'WP_ROCKET_WEB_MAIN',              SLIPSTREAM_CACHE_URL . '/' ); // Internal name kept; it now holds the Slipstream Cache project address.
define( 'WP_ROCKET_FILE',                  __FILE__ );
define( 'WP_ROCKET_PATH',                  realpath( plugin_dir_path( WP_ROCKET_FILE ) ) . '/' );
define( 'WP_ROCKET_INC_PATH',              realpath( WP_ROCKET_PATH . 'inc/' ) . '/' );

require_once WP_ROCKET_INC_PATH . 'constants.php';

define( 'WP_ROCKET_DEPRECATED_PATH',       realpath( WP_ROCKET_INC_PATH . 'deprecated/' ) . '/' );
define( 'WP_ROCKET_FRONT_PATH',            realpath( WP_ROCKET_INC_PATH . 'front/' ) . '/' );
define( 'WP_ROCKET_ADMIN_PATH',            realpath( WP_ROCKET_INC_PATH . 'admin' ) . '/' );
define( 'WP_ROCKET_ADMIN_UI_PATH',         realpath( WP_ROCKET_ADMIN_PATH . 'ui' ) . '/' );
define( 'WP_ROCKET_ADMIN_UI_MODULES_PATH', realpath( WP_ROCKET_ADMIN_UI_PATH . 'modules' ) . '/' );
define( 'WP_ROCKET_COMMON_PATH',           realpath( WP_ROCKET_INC_PATH . 'common' ) . '/' );
define( 'WP_ROCKET_FUNCTIONS_PATH',        realpath( WP_ROCKET_INC_PATH . 'functions' ) . '/' );
define( 'WP_ROCKET_VENDORS_PATH',          realpath( WP_ROCKET_INC_PATH . 'vendors' ) . '/' );
define( 'WP_ROCKET_3RD_PARTY_PATH',        realpath( WP_ROCKET_INC_PATH . '3rd-party' ) . '/' );
if ( ! defined( 'WP_ROCKET_CONFIG_PATH' ) ) {
	define( 'WP_ROCKET_CONFIG_PATH',       WP_CONTENT_DIR . '/wp-rocket-config/' );
}
define( 'WP_ROCKET_URL',                   plugin_dir_url( WP_ROCKET_FILE ) );
define( 'WP_ROCKET_INC_URL',               WP_ROCKET_URL . 'inc/' );
define( 'WP_ROCKET_ADMIN_URL',             WP_ROCKET_INC_URL . 'admin/' );
define( 'WP_ROCKET_ASSETS_URL',            WP_ROCKET_URL . 'assets/' );
define( 'WP_ROCKET_ASSETS_PATH',            WP_ROCKET_PATH . 'assets/' );
define( 'WP_ROCKET_ASSETS_JS_URL',         WP_ROCKET_ASSETS_URL . 'js/' );
define( 'WP_ROCKET_ASSETS_JS_PATH',         WP_ROCKET_ASSETS_PATH . 'js/' );
define( 'WP_ROCKET_ASSETS_CSS_URL',        WP_ROCKET_ASSETS_URL . 'css/' );
define( 'WP_ROCKET_ASSETS_IMG_URL',        WP_ROCKET_ASSETS_URL . 'img/' );

if ( ! defined( 'WP_ROCKET_CACHE_ROOT_PATH' ) ) {
	define( 'WP_ROCKET_CACHE_ROOT_PATH', WP_CONTENT_DIR . '/cache/' );
}
define( 'WP_ROCKET_CACHE_PATH',         WP_ROCKET_CACHE_ROOT_PATH . 'wp-rocket/' );
define( 'WP_ROCKET_MINIFY_CACHE_PATH',  WP_ROCKET_CACHE_ROOT_PATH . 'min/' );
define( 'WP_ROCKET_CACHE_BUSTING_PATH', WP_ROCKET_CACHE_ROOT_PATH . 'busting/' );
define( 'WP_ROCKET_CRITICAL_CSS_PATH',  WP_ROCKET_CACHE_ROOT_PATH . 'critical-css/' );

define( 'WP_ROCKET_USED_CSS_PATH',  WP_ROCKET_CACHE_ROOT_PATH . 'used-css/' );

if ( ! defined( 'WP_ROCKET_CACHE_ROOT_URL' ) ) {
	define( 'WP_ROCKET_CACHE_ROOT_URL', WP_CONTENT_URL . '/cache/' );
}
define( 'WP_ROCKET_CACHE_URL',         WP_ROCKET_CACHE_ROOT_URL . 'wp-rocket/' );
define( 'WP_ROCKET_MINIFY_CACHE_URL',  WP_ROCKET_CACHE_ROOT_URL . 'min/' );
define( 'WP_ROCKET_CACHE_BUSTING_URL', WP_ROCKET_CACHE_ROOT_URL . 'busting/' );

define( 'WP_ROCKET_USED_CSS_URL', WP_ROCKET_CACHE_ROOT_URL . 'used-css/' );

if ( ! defined( 'CHMOD_WP_ROCKET_CACHE_DIRS' ) ) {
	define( 'CHMOD_WP_ROCKET_CACHE_DIRS', 0755 ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals
}
if ( ! defined( 'WP_ROCKET_LASTVERSION' ) ) {
	define( 'WP_ROCKET_LASTVERSION', '3.23.5.1' );
}

// Slipstream Cache: names of the removed classes, features switched off and guard against calls to the vendor servers.
require_once WP_ROCKET_INC_PATH . 'Slipstream/aliases.php';
require WP_ROCKET_INC_PATH . 'Slipstream/policy.php';
require WP_ROCKET_INC_PATH . 'Slipstream/branding.php';
require WP_ROCKET_INC_PATH . 'Slipstream/cdn.php';

require WP_ROCKET_INC_PATH . 'compat.php';
require WP_ROCKET_INC_PATH . 'classes/class-wp-rocket-requirements-check.php';

/**
 * Loads the plugin translations
 *
 * @since 3.0
 * @author Remy Perona
 *
 * @return void
 */
function rocket_load_textdomain() {
	load_plugin_textdomain( 'rocket', false, dirname( plugin_basename( __FILE__ ) ) . '/languages/' );
}
add_action( 'init', 'rocket_load_textdomain' );

$wp_rocket_requirement_checks = new WP_Rocket_Requirements_Check(
	[
		'plugin_name'         => 'Slipstream Cache',
		'plugin_file'         => WP_ROCKET_FILE,
		'plugin_version'      => WP_ROCKET_VERSION,
		'plugin_last_version' => WP_ROCKET_LASTVERSION,
		'wp_version'          => WP_ROCKET_WP_VERSION,
		'php_version'         => WP_ROCKET_PHP_VERSION,
	]
);

if ( $wp_rocket_requirement_checks->check() ) {
	require WP_ROCKET_INC_PATH . 'main.php';
}

unset( $wp_rocket_requirement_checks );
