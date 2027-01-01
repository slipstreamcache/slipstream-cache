<?php
/**
 * Slipstream Cache: what is switched off, and the guard against calls to the vendor servers.
 *
 * WP Rocket offers several features that run on the servers of its vendor: Remove Unused CSS,
 * remote critical CSS generation, Rocket Insights and RocketCDN. Slipstream Cache has no such
 * servers and does not use the vendor's. Their code stays in the source tree, so that updates
 * of the original project keep merging cleanly, but it is not registered and the features are
 * forced off and hidden here, mostly through the filters WP Rocket itself provides for hosts
 * that do not offer them.
 *
 * New file, added for Slipstream Cache on 2027-01-01.
 *
 * @package Slipstream_Cache
 */

defined( 'ABSPATH' ) || exit;

/**
 * Options that are always off, whatever is stored in the database.
 *
 * @return array Forced value by option name.
 */
function slipstream_cache_forced_options() {
	return [
		// Remove Unused CSS and remote critical CSS: both run on the vendor servers.
		'remove_unused_css'      => 0,
		'async_css'              => 0,
		'optimize_css_delivery'  => 0,
		// Rocket Insights: runs on the vendor servers.
		'performance_monitoring' => 0,
		// Usage statistics.
		'analytics_enabled'      => 0,
		// RocketCDN: only a CDN of the site owner can be configured.
		'cdn_type'               => 'byocdn',
	];
}

/**
 * Forces the value of the options listed in slipstream_cache_forced_options() when they are read.
 *
 * @param mixed $value Value short-circuiting the option, null by default.
 *
 * @return mixed
 */
function slipstream_cache_force_option( $value ) {
	$forced = slipstream_cache_forced_options();
	$option = substr( (string) current_filter(), strlen( 'pre_get_rocket_option_' ) );

	return array_key_exists( $option, $forced ) ? $forced[ $option ] : $value;
}

foreach ( array_keys( slipstream_cache_forced_options() ) as $slipstream_cache_option ) {
	// Late priority: nothing may turn these back on.
	add_filter( 'pre_get_rocket_option_' . $slipstream_cache_option, 'slipstream_cache_force_option', PHP_INT_MAX );
}
unset( $slipstream_cache_option );

/**
 * Forces the same values when the settings are saved or imported, so they are never stored as enabled.
 *
 * @param mixed $value New value of the settings option.
 *
 * @return mixed
 */
function slipstream_cache_force_saved_options( $value ) {
	if ( ! is_array( $value ) ) {
		return $value;
	}

	foreach ( slipstream_cache_forced_options() as $option => $forced ) {
		if ( array_key_exists( $option, $value ) ) {
			$value[ $option ] = $forced;
		}
	}

	return $value;
}
add_filter( 'pre_update_option_wp_rocket_settings', 'slipstream_cache_force_saved_options', PHP_INT_MAX );

/**
 * Removes from the settings page the fields of the features that need the vendor servers.
 *
 * @param mixed $field Field arguments.
 *
 * @return mixed An empty array drops the field.
 */
function slipstream_cache_hide_fields( $field ) {
	$hidden = [
		'optimize_css_delivery',
		'optimize_css_delivery_method',
	];

	if ( is_array( $field ) && isset( $field['id'] ) && in_array( $field['id'], $hidden, true ) ) {
		return [];
	}

	return $field;
}
add_filter( 'rocket_before_add_field_to_settings', 'slipstream_cache_hide_fields', PHP_INT_MAX );

// RocketCDN: no call to action, no status, no recommendation, no notice.
add_filter( 'rocket_display_rocketcdn_cta', '__return_false', PHP_INT_MAX );
add_filter( 'rocket_display_rocketcdn_status', '__return_false', PHP_INT_MAX );
add_filter( 'rocket_display_rocketcdn_recommendation', '__return_false', PHP_INT_MAX );
add_filter( 'rocket_hide_rocketcdn_notices', '__return_true', PHP_INT_MAX );

// Remote critical CSS generation.
add_filter( 'do_rocket_critical_css_generation', '__return_false', PHP_INT_MAX );

// Rocket Insights and the support assistant.
add_filter( 'rocket_insights_settings_enabled', '__return_false', PHP_INT_MAX );
add_filter( 'rocket_ai_assistant_available', '__return_false', PHP_INT_MAX );

// No "generator" meta tag and no feature markers in the pages served to visitors.
add_filter( 'rocket_disable_meta_generator', '__return_true', PHP_INT_MAX );

/**
 * Hosts of the WP Rocket vendor and of the services it relies on.
 *
 * A host matches when it is one of these names or one of their subdomains.
 *
 * @return string[]
 */
function slipstream_cache_vendor_hosts() {
	return [
		'wp-rocket.me',
		'rocketcdn.me',
		'wp-media.me',
		'imagify.io',
		'backwpup.com',
		'mixpanel.com',
		'helpscout.net',
		'group.one',
		'group-cdn.one',
	];
}

/**
 * Tells if a host belongs to the vendor.
 *
 * @param string $host Host name.
 *
 * @return bool
 */
function slipstream_cache_is_vendor_host( $host ) {
	$host = strtolower( trim( (string) $host, '.' ) );

	if ( '' === $host ) {
		return false;
	}

	foreach ( slipstream_cache_vendor_hosts() as $vendor ) {
		if ( $host === $vendor || substr( $host, -strlen( '.' . $vendor ) ) === '.' . $vendor ) {
			return true;
		}
	}

	return false;
}

/**
 * Tells if the code currently running was called from the Slipstream Cache directory.
 *
 * @return bool
 */
function slipstream_cache_is_own_call() {
	$root = wp_normalize_path( WP_ROCKET_PATH );

	// phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_debug_backtrace -- Used to find the caller, not for debugging.
	foreach ( debug_backtrace( DEBUG_BACKTRACE_IGNORE_ARGS ) as $frame ) {
		if ( empty( $frame['file'] ) || __FILE__ === $frame['file'] ) {
			continue;
		}

		if ( 0 === strpos( wp_normalize_path( $frame['file'] ), $root ) ) {
			return true;
		}
	}

	return false;
}

/**
 * Last line of defence: refuses any HTTP request sent by Slipstream Cache to a vendor host.
 *
 * The addresses of the vendor services are removed from the code. This guard exists for the
 * day an update of the original project brings a new one in. Requests sent by other plugins
 * are left alone.
 *
 * @param false|array|WP_Error $response    A preemptive return value of an HTTP request.
 * @param array                $parsed_args HTTP request arguments.
 * @param string               $url         The request URL.
 *
 * @return false|array|WP_Error
 */
function slipstream_cache_block_vendor_requests( $response, $parsed_args, $url ) {
	if ( false !== $response ) {
		return $response;
	}

	if ( ! slipstream_cache_is_vendor_host( wp_parse_url( (string) $url, PHP_URL_HOST ) ) ) {
		return $response;
	}

	if ( ! slipstream_cache_is_own_call() ) {
		return $response;
	}

	/**
	 * Fires when Slipstream Cache refuses one of its own requests to a vendor host.
	 *
	 * @param string $url The request URL.
	 */
	do_action( 'slipstream_cache_blocked_request', $url );

	return new WP_Error( 'slipstream_cache_blocked_request', 'Slipstream Cache does not contact the servers of the WP Rocket vendor.' );
}
add_filter( 'pre_http_request', 'slipstream_cache_block_vendor_requests', 1, 3 );
