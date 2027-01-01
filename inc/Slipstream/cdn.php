<?php
/**
 * Slipstream Cache: content delivery settings without RocketCDN.
 *
 * The Content Delivery page of the original plugin offers two drivers: RocketCDN
 * (a service of the vendor) and "your own CDN". Slipstream Cache keeps only the
 * second one, which is a plain rewrite of the asset addresses done on the site.
 *
 * In the original plugin the on/off switch of both drivers is saved through a
 * REST route that belongs to the RocketCDN module. That module is not loaded
 * here, so this file provides the same route, limited to the own CDN.
 *
 * New file, added for Slipstream Cache on 2027-01-01.
 *
 * @package Slipstream_Cache
 */

defined( 'ABSPATH' ) || exit;

/**
 * Removes the RocketCDN sections from the Content Delivery page.
 *
 * @param mixed $sections Sections of the Content Delivery page.
 *
 * @return mixed
 */
function slipstream_cache_cdn_sections( $sections ) {
	if ( ! is_array( $sections ) ) {
		return $sections;
	}

	unset(
		$sections['rocketcdn_paid_section'],
		$sections['rocketcdn_free_section'],
		$sections['purge_cdn_cache_section']
	);

	if ( isset( $sections['exclude_cdn_section'] ) ) {
		// translators: %s is the name of the CDN.
		$sections['exclude_cdn_section']['title'] = sprintf( __( 'Manage %s Exclusions', 'rocket' ), 'CDN' );
	}

	if ( isset( $sections['cdn_section'] ) ) {
		// The warning shown without a CNAME recommends RocketCDN.
		$sections['cdn_section']['show_no_cname_warning'] = false;
	}

	return $sections;
}
add_filter( 'rocket_cdn_driver_sections', 'slipstream_cache_cdn_sections', PHP_INT_MAX );

/**
 * Removes the RocketCDN / other CDN tabs: there is only one driver.
 *
 * @return void
 */
function slipstream_cache_remove_cdn_tabs() {
	remove_all_actions( 'rocket_cdn_driver_tabs' );
}
add_action( 'admin_init', 'slipstream_cache_remove_cdn_tabs', PHP_INT_MAX );

/**
 * Never reports a RocketCDN state, even if one is stored from a previous installation of the original plugin.
 *
 * @param mixed $state State computed by the plugin, or null to use the stored value.
 *
 * @return mixed
 */
function slipstream_cache_filter_cdn_state( $state ) {
	if ( null === $state ) {
		$settings = get_option( WP_ROCKET_SLUG, [] );
		$stored   = is_array( $settings ) && isset( $settings['cdn_state'] ) ? $settings['cdn_state'] : '';

		return ( is_string( $stored ) && 0 === strpos( $stored, 'rocketcdn' ) ) ? 'nothing' : null;
	}

	return ( is_string( $state ) && 0 === strpos( $state, 'rocketcdn' ) ) ? 'nothing' : $state;
}
add_filter( 'pre_get_rocket_option_cdn_state', 'slipstream_cache_filter_cdn_state', PHP_INT_MAX );

/**
 * Registers the route used by the on/off switch of the own CDN.
 *
 * Same address as in the original plugin, so its admin script works unchanged.
 *
 * @return void
 */
function slipstream_cache_register_cdn_mode_route() {
	register_rest_route(
		'wp-rocket/v1',
		'rocketcdn/mode',
		[
			'methods'             => 'POST',
			'callback'            => 'slipstream_cache_save_cdn_mode',
			'permission_callback' => 'slipstream_cache_can_manage_cdn',
			'args'                => [
				'mode' => [
					'required'          => true,
					'sanitize_callback' => 'sanitize_text_field',
					'validate_callback' => 'slipstream_cache_is_allowed_cdn_mode',
				],
			],
		]
	);
}
add_action( 'rest_api_init', 'slipstream_cache_register_cdn_mode_route' );

/**
 * Tells if the current user can change the content delivery settings.
 *
 * @return bool
 */
function slipstream_cache_can_manage_cdn() {
	return current_user_can( 'rocket_manage_options' );
}

/**
 * Tells if a mode can be saved: the own CDN, or nothing.
 *
 * @param mixed $mode Requested mode.
 *
 * @return bool
 */
function slipstream_cache_is_allowed_cdn_mode( $mode ) {
	return in_array( $mode, [ 'byocdn', 'nothing' ], true );
}

/**
 * Switches the own CDN on or off.
 *
 * @param WP_REST_Request $request REST request.
 *
 * @return WP_REST_Response
 */
function slipstream_cache_save_cdn_mode( WP_REST_Request $request ) {
	$mode      = (string) $request->get_param( 'mode' );
	$is_active = 'byocdn' === $mode;
	$settings  = get_option( WP_ROCKET_SLUG, [] );
	$settings  = is_array( $settings ) ? $settings : [];

	$settings['cdn']       = (int) $is_active;
	$settings['cdn_type']  = 'byocdn';
	$settings['cdn_state'] = $is_active ? 'byocdn' : 'nothing';

	update_option( WP_ROCKET_SLUG, $settings );

	/** This action is documented in inc/Engine/CDN/RocketCDN/Rest.php */
	do_action( 'rocket_cdn_mode_changed', $settings['cdn_state'] );

	$indicator = '';
	$container = apply_filters( 'rocket_container', null );

	if ( is_object( $container ) && method_exists( $container, 'get' ) ) {
		$indicator = (string) $container->get( 'cdn_render_controller' )->get_byocdn_status_indicator_html( $is_active );
	}

	return new WP_REST_Response(
		[
			'applied_cdn_state'                => $is_active ? 'byocdn' : 'nothing',
			'rocketcdn_state'                  => 'nothing',
			'disable_rocket_cdn_elements'      => false,
			'byocdn_status_indicator_html'     => $indicator,
			'is_subscription_creation_loading' => false,
		],
		200
	);
}
