<?php
/*
 * Modified for Slipstream Cache on 2027-01-01: the updater, plugin information and renewal notice services are removed.
 * Based on the file of WP Rocket 3.24.5 (GPLv2 or later). See MODIFICATIONS.md.
 */
declare(strict_types=1);

namespace WP_Rocket\Engine\Plugin;

use WP_Rocket\Dependencies\League\Container\Argument\Literal\StringArgument;
use WP_Rocket\Dependencies\League\Container\ServiceProvider\AbstractServiceProvider;
use WP_Rocket\Engine\Plugin\Admin\NoticeSubscriber;

/**
 * Service provider for the plugin notices and options backup.
 */
class ServiceProvider extends AbstractServiceProvider {
	/**
	 * Array of services provided by this service provider
	 *
	 * @var array
	 */
	protected $provides = [
		'plugin_notice_subscriber',
		'options_backup',
		'options_backup_subscriber',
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
		$this->getContainer()->addShared( 'plugin_notice_subscriber', NoticeSubscriber::class );
		$this->getContainer()->addShared( 'options_backup', OptionsBackup::class )
			->addArguments(
				[
					new StringArgument( WP_ROCKET_CONFIG_PATH ),
					'options',
				]
			);
		$this->getContainer()->addShared( 'options_backup_subscriber', OptionsBackupSubscriber::class )
			->addArgument( 'options_backup' );
	}
}
