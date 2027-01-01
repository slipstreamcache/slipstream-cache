<?php
/*
 * Modified for Slipstream Cache on 2027-01-01: the constructor no longer declares the type of a switched-off service, so that it accepts the inert stand-in.
 * Based on the file of WP Rocket 3.24.5 (GPLv2 or later). See MODIFICATIONS.md.
 */
declare(strict_types=1);

namespace WP_Rocket\Engine\CDN\Drivers;

use WP_Rocket\Engine\CDN\RocketCDN\Database\Queries\RocketCDN;

class RocketCDNFree implements DriverInterface {

	/**
	 * Query instance.
	 *
	 * @var RocketCDN
	 */
	private $query;

	/**
	 * Constructor.
	 *
	 * @param RocketCDN $query Query instance.
	 */
	public function __construct( $query ) {
		$this->query = $query;
	}

	/**
	 * Should rewrite url or not.
	 *
	 * @param string $url Page Url to check.
	 * @return bool
	 */
	public function should_rewrite_url( string $url ): bool {
		return $this->query->is_url_found( $url );
	}
}
