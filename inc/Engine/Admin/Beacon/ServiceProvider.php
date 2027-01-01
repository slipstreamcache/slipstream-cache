<?php
/*
 * Modified for Slipstream Cache on 2027-01-01: the support data service is no longer passed to the help class.
 * Based on the file of WP Rocket 3.24.5 (GPLv2 or later). See MODIFICATIONS.md.
 */
declare(strict_types=1);

namespace WP_Rocket\Engine\Admin\Beacon;

use WP_Rocket\Dependencies\League\Container\Argument\Literal\StringArgument;
use WP_Rocket\Dependencies\League\Container\ServiceProvider\AbstractServiceProvider;

/**
 * Service Provider for Beacon
 */
class ServiceProvider extends AbstractServiceProvider {
	/**
	 * Array of services provided by this service provider
	 *
	 * @var array
	 */
	protected $provides = [
		'beacon',
	];

	/**
	 * Check if the service provider provides a specific service.
	 *
	 * @param string $id The id of the service.
	 *
	 * @return bool
	 */
	public function provides( string $id ): bool {
		return in_array( $id, $this->provides, true );
	}

	/**
	 * Registers items with the container
	 *
	 * @return void
	 */
	public function register(): void {
		$this->getContainer()->addShared( 'beacon', Beacon::class )
			->addArguments(
				[
					'options',
					new StringArgument( $this->getContainer()->get( 'template_path' ) . '/settings' ),
				]
			);
	}
}
