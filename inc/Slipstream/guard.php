<?php
/**
 * Slipstream Cache: detection of the original WP Rocket plugin.
 *
 * Slipstream Cache is based on WP Rocket and keeps its internal constants,
 * functions, classes and option names. The two plugins therefore cannot run
 * on the same site at the same time. This file holds the check used by the
 * main plugin file and by uninstall.php to stay out of the way when the
 * original plugin is loaded or active.
 *
 * New file, added for Slipstream Cache on 2027-01-01.
 *
 * @package Slipstream_Cache
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'slipstream_cache_original_plugin_active' ) ) {
	/**
	 * Tells if the original WP Rocket plugin is loaded or active on this site.
	 *
	 * @param string $own_file Absolute path to the Slipstream Cache main file.
	 *
	 * @return bool
	 */
	function slipstream_cache_original_plugin_active( $own_file ) {
		// Already loaded in this request, for example as a must-use plugin.
		if ( defined( 'WP_ROCKET_VERSION' ) ) {
			return true;
		}

		$own     = plugin_basename( $own_file );
		$plugins = (array) get_option( 'active_plugins', [] );

		if ( is_multisite() ) {
			$plugins = array_merge( $plugins, array_keys( (array) get_site_option( 'active_sitewide_plugins', [] ) ) );
		}

		foreach ( $plugins as $plugin ) {
			if ( ! is_string( $plugin ) || $plugin === $own ) {
				continue;
			}

			if ( 'wp-rocket.php' !== basename( $plugin ) ) {
				continue;
			}

			if ( file_exists( WP_PLUGIN_DIR . '/' . $plugin ) ) {
				return true;
			}
		}

		return false;
	}
}

if ( ! function_exists( 'slipstream_cache_conflict_notice' ) ) {
	/**
	 * Displays the notice explaining why Slipstream Cache is not running.
	 *
	 * @return void
	 */
	function slipstream_cache_conflict_notice() {
		if ( ! current_user_can( 'activate_plugins' ) ) {
			return;
		}

		echo '<div class="notice notice-error"><p><strong>Slipstream Cache</strong>: ';
		echo esc_html__( 'this plugin is not running, because WP Rocket is active on this site. Both plugins share the same internal code and cannot work together. Deactivate WP Rocket to use Slipstream Cache, or deactivate Slipstream Cache to keep using WP Rocket.', 'rocket' );
		echo '</p></div>';
	}
}
