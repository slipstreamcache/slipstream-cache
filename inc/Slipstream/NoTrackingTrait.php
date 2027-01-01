<?php
declare(strict_types=1);

namespace WP_Rocket\Slipstream;

/**
 * Replacement for the tracking trait of WP Rocket.
 *
 * Slipstream Cache does not collect usage statistics. Classes kept from WP Rocket still
 * call track_event(); with this trait the call does nothing at all.
 *
 * New file, added for Slipstream Cache on 2027-01-01.
 */
trait NoTrackingTrait {
	/**
	 * Does nothing: Slipstream Cache tracks no event.
	 *
	 * @param string $event_name Event name.
	 * @param array  $event_data Event data.
	 *
	 * @return void
	 */
	protected function track_event( $event_name, array $event_data = [] ) {}
}
