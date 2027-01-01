<?php
declare(strict_types=1);

namespace WP_Rocket\Slipstream;

/**
 * Stand-in for the WP Rocket services that Slipstream Cache removed or switched off.
 *
 * Several classes kept from WP Rocket still expect a licence, a RocketCDN subscription
 * or another vendor service as a collaborator. Instead of rewriting those classes, which
 * would make every merge with the original project harder, they receive this object.
 * It never stores anything and never contacts a server: every "is/has/can" question is
 * answered with false, and every getter returns an empty value.
 *
 * New file, added for Slipstream Cache on 2027-01-01.
 */
class NullService {
	/**
	 * Answers any instance method call with an empty value.
	 *
	 * @param string $name      Method name.
	 * @param array  $arguments Method arguments.
	 *
	 * @return mixed
	 */
	public function __call( $name, $arguments ) {
		return self::empty_value( (string) $name );
	}

	/**
	 * Answers any static method call with an empty value.
	 *
	 * @param string $name      Method name.
	 * @param array  $arguments Method arguments.
	 *
	 * @return mixed
	 */
	public static function __callStatic( $name, $arguments ) {
		return self::empty_value( (string) $name );
	}

	/**
	 * Picks the empty value matching what the method name announces.
	 *
	 * @param string $name Method name.
	 *
	 * @return mixed
	 */
	private static function empty_value( string $name ) {
		if ( preg_match( '/(count|total|limit|number|timestamp)/', $name ) ) {
			return 0;
		}

		if ( preg_match( '/^(query|get_all|get_subscribed_events)$/', $name ) || preg_match( '/^get_.*(s|list|data)$/', $name ) ) {
			return [];
		}

		if ( 0 === strpos( $name, 'get_' ) ) {
			return '';
		}

		return false;
	}
}
