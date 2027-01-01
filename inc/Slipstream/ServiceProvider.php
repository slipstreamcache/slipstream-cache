<?php
declare(strict_types=1);

namespace WP_Rocket\Slipstream;

use WP_Rocket\Dependencies\League\Container\ServiceProvider\AbstractServiceProvider;

/**
 * Registers inert stand-ins for the vendor services that Slipstream Cache removed or switched off.
 *
 * New file, added for Slipstream Cache on 2027-01-01.
 */
class ServiceProvider extends AbstractServiceProvider {
	/**
	 * Services provided by this provider.
	 *
	 * @var array
	 */
	protected $provides = [
		// Licence and account (removed).
		'user',
		'user_client',
		// RocketCDN (disabled): the CDN module still asks for its subscription state and page list.
		'rocketcdn_subscription_controller',
		'rocketcdn_query',
		// Rocket Insights (disabled): the settings page still asks whether it is allowed.
		'ri_context',
		// Remove Unused CSS (disabled): the Divi compatibility still asks for its controller.
		'rucss_used_css_controller',
	];

	/**
	 * Checks if the service provider provides a specific service.
	 *
	 * @param string $id The id of the service.
	 *
	 * @return bool
	 */
	public function provides( string $id ): bool {
		return in_array( $id, $this->provides, true );
	}

	/**
	 * Registers the stand-ins with the container.
	 *
	 * @return void
	 */
	public function register(): void {
		foreach ( $this->provides as $id ) {
			$this->getContainer()->addShared( $id, NullService::class );
		}
	}
}
