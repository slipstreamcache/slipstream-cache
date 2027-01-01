<?php
/**
 * Names of the WP Rocket classes that Slipstream Cache removed.
 *
 * The licence, account and usage-tracking classes of WP Rocket are not part of Slipstream
 * Cache. Many classes kept from WP Rocket still name them in an import or in a type
 * declaration. To leave those files identical to the original, which keeps merges with
 * the original project simple, the removed names are declared here as aliases of inert
 * stand-ins: an object that answers every call with an empty value, and a trait whose
 * tracking method does nothing.
 *
 * This file is loaded by the plugin main file and by the Composer autoloader (the unit
 * tests need it too), so it must not depend on WordPress being loaded.
 *
 * New file, added for Slipstream Cache on 2027-01-01.
 *
 * @package WP_Rocket\Slipstream
 */

require_once __DIR__ . '/NullService.php';
require_once __DIR__ . '/NoTrackingTrait.php';

foreach (
	[
		'WP_Rocket\Engine\License\API\User',
		'WP_Rocket\Engine\License\API\UserClient',
		'WP_Rocket\Engine\License\API\RemoteSettings',
		'WP_Rocket\Engine\License\API\RemoteSettingsClient',
		'WP_Rocket\Engine\License\Renewal',
		'WP_Rocket\Engine\Tracking\Tracking',
		'WP_Rocket\Engine\Tracking\ChannelDetector',
	] as $slipstream_cache_removed_class
) {
	if ( ! class_exists( $slipstream_cache_removed_class, false ) ) {
		class_alias( 'WP_Rocket\Slipstream\NullService', $slipstream_cache_removed_class );
	}
}

unset( $slipstream_cache_removed_class );

if ( ! trait_exists( 'WP_Rocket\Engine\Tracking\TrackingTrait', false ) ) {
	class_alias( 'WP_Rocket\Slipstream\NoTrackingTrait', 'WP_Rocket\Engine\Tracking\TrackingTrait' );
}
