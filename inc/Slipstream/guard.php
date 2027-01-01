<?php
/**
 * Slipstream Cache: detection of the original WP Rocket plugin.
 *
 * Slipstream Cache is based on WP Rocket and keeps its internal constants,
 * functions, classes and option names. The two plugins therefore cannot run
 * on the same site at the same time. This file holds the checks used by the
 * main plugin file and by uninstall.php to stay out of the way when the
 * original plugin is loaded or active: Slipstream Cache then loads nothing,
 * deactivates itself the next time an administrator opens the dashboard, and
 * explains why. It also tells if the original plugin is installed at all,
 * active or not: the data that both plugins share is then left in place when
 * Slipstream Cache is deleted.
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
		// Already loaded in this request, for example as a must-use plugin. Slipstream Cache defines the same constant when it loads itself.
		if ( defined( 'WP_ROCKET_VERSION' ) && ! defined( 'SLIPSTREAM_CACHE_URL' ) ) {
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

if ( ! function_exists( 'slipstream_cache_original_plugin_files' ) ) {
	/**
	 * Lists the copies of the original WP Rocket plugin found in the plugins folder, active or not.
	 *
	 * The folder is read directly: the list of plugins that WordPress keeps can be out of date
	 * in the request that deletes a plugin.
	 *
	 * @param string $own_file Absolute path to the Slipstream Cache main file.
	 *
	 * @return string[] Plugin files relative to the plugins folder, for example "wp-rocket/wp-rocket.php".
	 */
	function slipstream_cache_original_plugin_files( $own_file ) {
		$found = [];
		$own   = dirname( plugin_basename( $own_file ) );

		if ( is_file( WP_PLUGIN_DIR . '/wp-rocket.php' ) ) {
			$found[] = 'wp-rocket.php';
		}

		$folders = is_dir( WP_PLUGIN_DIR ) ? scandir( WP_PLUGIN_DIR ) : [];

		foreach ( is_array( $folders ) ? $folders : [] as $folder ) {
			if ( '' === $folder || '.' === $folder[0] || $folder === $own ) {
				continue;
			}

			if ( is_file( WP_PLUGIN_DIR . '/' . $folder . '/wp-rocket.php' ) ) {
				$found[] = $folder . '/wp-rocket.php';
			}
		}

		return $found;
	}
}

if ( ! function_exists( 'slipstream_cache_original_plugin_installed' ) ) {
	/**
	 * Tells if the original WP Rocket plugin is installed on this site, active or not.
	 *
	 * @param string $own_file Absolute path to the Slipstream Cache main file.
	 *
	 * @return bool
	 */
	function slipstream_cache_original_plugin_installed( $own_file ) {
		return slipstream_cache_original_plugin_active( $own_file ) || [] !== slipstream_cache_original_plugin_files( $own_file );
	}
}

if ( ! function_exists( 'slipstream_cache_stand_down' ) ) {
	/**
	 * Deactivates Slipstream Cache when the original plugin is active.
	 *
	 * An active plugin that loads nothing would never run its activation routine.
	 * Once deactivated, it is activated normally after the original plugin is gone.
	 *
	 * @return void
	 */
	function slipstream_cache_stand_down() {
		global $pagenow;

		if ( ! current_user_can( 'activate_plugins' ) ) {
			return;
		}

		// Only on a screen that displays the notice: not on the command line, background requests, form posts or actions that redirect.
		// phpcs:disable WordPress.Security.NonceVerification.Recommended, WordPress.Security.ValidatedSanitizedInput -- read-only checks.
		if (
			( defined( 'WP_CLI' ) && WP_CLI )
			|| wp_doing_ajax()
			|| ! isset( $_SERVER['REQUEST_METHOD'] )
			|| 'GET' !== $_SERVER['REQUEST_METHOD']
			|| ! empty( $_GET['action'] )
			|| in_array( $pagenow, [ 'admin-ajax.php', 'admin-post.php', 'async-upload.php' ], true )
		) {
			return;
		}
		// phpcs:enable WordPress.Security.NonceVerification.Recommended, WordPress.Security.ValidatedSanitizedInput

		if ( ! function_exists( 'deactivate_plugins' ) ) {
			require_once ABSPATH . 'wp-admin/includes/plugin.php';
		}

		$own     = plugin_basename( dirname( __DIR__, 2 ) . '/slipstream-cache.php' );
		$network = is_multisite() && is_plugin_active_for_network( $own );

		if ( $network && ! current_user_can( 'manage_network_plugins' ) ) {
			return;
		}

		// Silent: the clean-up of a normal deactivation would remove files and rules that the original plugin uses.
		deactivate_plugins( $own, true, $network );

		// WordPress would otherwise announce "Plugin activated" next to our notice.
		unset( $_GET['activate'] ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended

		$GLOBALS['slipstream_cache_stood_down'] = true;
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

		if ( ! empty( $GLOBALS['slipstream_cache_stood_down'] ) ) {
			echo esc_html__( 'this plugin was deactivated, because WP Rocket is active on this site. Both plugins share the same internal code and cannot work together. To use Slipstream Cache, deactivate WP Rocket first, then activate Slipstream Cache.', 'rocket' );
		} else {
			echo esc_html__( 'this plugin is not running, because WP Rocket is active on this site. Both plugins share the same internal code and cannot work together. Deactivate WP Rocket to use Slipstream Cache, or deactivate Slipstream Cache to keep using WP Rocket.', 'rocket' );
		}

		echo '</p></div>';
	}
}

if ( ! function_exists( 'slipstream_cache_original_blocked_notice' ) ) {
	/**
	 * Explains why WordPress refused to activate the original plugin while Slipstream Cache is active.
	 *
	 * WordPress only reports "a fatal error" in that case: the two plugins declare the same functions.
	 *
	 * @return void
	 */
	function slipstream_cache_original_blocked_notice() {
		global $pagenow;

		// phpcs:disable WordPress.Security.NonceVerification.Recommended -- read-only: decides which notice to display.
		if ( 'plugins.php' !== $pagenow || empty( $_GET['error'] ) || empty( $_GET['plugin'] ) || ! is_string( $_GET['plugin'] ) ) {
			return;
		}

		if ( 'wp-rocket.php' !== basename( sanitize_text_field( wp_unslash( $_GET['plugin'] ) ) ) || ! current_user_can( 'activate_plugins' ) ) {
			return;
		}
		// phpcs:enable WordPress.Security.NonceVerification.Recommended

		echo '<div class="notice notice-warning"><p><strong>Slipstream Cache</strong>: ';
		echo esc_html__( 'WP Rocket cannot be activated while Slipstream Cache is active, because both plugins share the same internal code. To use WP Rocket, deactivate Slipstream Cache first.', 'rocket' );
		echo '</p></div>';
	}
}
