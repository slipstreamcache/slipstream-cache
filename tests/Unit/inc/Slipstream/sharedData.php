<?php
/*
 * New file, added for Slipstream Cache on 2027-01-01.
 */

namespace WP_Rocket\Tests\Unit\inc\Slipstream;

use Brain\Monkey\Functions;
use SplFileInfo;
use WP_Rocket\Tests\Unit\TestCase;

/**
 * Tests the filters that keep the data shared with the original plugin while its uninstall routine runs.
 *
 * @group Slipstream
 */
class Test_SharedData extends TestCase {
	private $wpdb;

	public static function setUpBeforeClass(): void {
		parent::setUpBeforeClass();

		require_once WP_ROCKET_PLUGIN_ROOT . 'inc/Slipstream/shared-data.php';
	}

	protected function setUp(): void {
		parent::setUp();

		$this->wpdb      = isset( $GLOBALS['wpdb'] ) ? $GLOBALS['wpdb'] : null;
		$GLOBALS['wpdb'] = (object) [ 'options' => 'wp_options' ];

		Functions\when( 'wp_normalize_path' )->alias(
			function ( $path ) {
				return str_replace( '\\', '/', $path );
			}
		);
	}

	protected function tearDown(): void {
		$GLOBALS['wpdb'] = $this->wpdb;

		unset( $GLOBALS['slipstream_cache_shared_data'] );

		parent::tearDown();
	}

	/**
	 * @dataProvider queries
	 */
	public function testShouldCancelOnlyTheQueriesThatRemoveSharedRows( $query, $cancelled ) {
		$this->assertSame( $cancelled ? '' : $query, slipstream_cache_keep_shared_rows( $query ) );
	}

	public function queries() {
		return [
			'look-up made by delete_option()'        => [ "SELECT autoload FROM wp_options WHERE option_name = 'wp_rocket_settings'", true ],
			'deletion of the settings'               => [ "DELETE FROM `wp_options` WHERE `option_name` = 'wp_rocket_settings'", true ],
			'deletion of a table version'            => [ "DELETE FROM `wp_options` WHERE `option_name` = 'wpr_rocket_cache_version'", true ],
			'deletion of another shared option'      => [ "DELETE FROM `wp_options` WHERE `option_name` = 'rocket_analytics_notice_displayed'", true ],
			'a shared table'                         => [ 'DROP TABLE wp_wpr_rocket_cache', true ],
			'a shared table of another site'         => [ 'DROP TABLE IF EXISTS `wp_2_wpr_rucss_used_css`', true ],
			'a transient'                            => [ "DELETE FROM `wp_options` WHERE `option_name` = '_transient_rocket_check_key_errors'", false ],
			'transients by prefix'                   => [ "DELETE FROM wp_options WHERE option_name LIKE '\\_transient\\_rocket\\_cname\\_valid\\_%' OR option_name LIKE '\\_transient\\_timeout\\_rocket\\_cname\\_valid\\_%'", false ],
			'an option only the original plugin has' => [ "DELETE FROM `wp_options` WHERE `option_name` = 'rocketcdn_user_token'", false ],
			'an option of WordPress'                 => [ "DELETE FROM `wp_options` WHERE `option_name` = 'blogname'", false ],
			'a table of another plugin'              => [ 'DROP TABLE wp_other_plugin', false ],
			'reading the settings'                   => [ "SELECT option_value FROM wp_options WHERE option_name = 'wp_rocket_settings' LIMIT 1", false ],
			'saving the settings'                    => [ "UPDATE `wp_options` SET `option_value` = 'a:0:{}' WHERE `option_name` = 'wp_rocket_settings'", false ],
			'the options of another site'            => [ "DELETE FROM `wp_2_options` WHERE `option_name` = 'wp_rocket_settings'", false ],
		];
	}

	public function testShouldLeaveAValueThatIsNotAQueryAlone() {
		$this->assertNull( slipstream_cache_keep_shared_rows( null ) );
	}

	/**
	 * @dataProvider optionNames
	 */
	public function testShouldTellSharedOptions( $name, $shared ) {
		$this->assertSame( $shared, slipstream_cache_is_shared_option( $name ) );
	}

	public function optionNames() {
		return [
			[ 'wp_rocket_settings', true ],
			[ 'wp_rocket_last_base_url', true ],
			[ 'rocket_analytics_notice_displayed', true ],
			[ 'wpr_above_the_fold_version', true ],
			[ 'rocketcdn_user_token', false ],
			[ 'plugin_family_dismiss_promote_imagify', false ],
			[ '_transient_wp_rocket_customer_data', false ],
			[ 'my_wp_rocket_settings', false ],
		];
	}

	public function testShouldKeepTheFilesOfTheSharedFolders() {
		$GLOBALS['slipstream_cache_shared_data'] = [
			'folders' => [ '/site/wp-content/cache/', '/site/wp-content/wp-rocket-config/' ],
		];

		$other  = '/site/wp-content/uploads/picture.jpg';
		$object = new SplFileInfo( '/site/wp-content/uploads/picture.jpg' );

		$this->assertSame( '', slipstream_cache_keep_shared_file( '/site/wp-content/cache/wp-rocket/example.org/index.html' ) );
		$this->assertSame( '', slipstream_cache_keep_shared_file( '/site/wp-content/wp-rocket-config/example.org.php' ) );
		$this->assertSame( '', slipstream_cache_keep_shared_file( new SplFileInfo( '/site/wp-content/cache/min/1/file.css' ) ) );
		$this->assertSame( $other, slipstream_cache_keep_shared_file( $other ) );
		$this->assertSame( $object, slipstream_cache_keep_shared_file( $object ) );
	}

	public function testShouldNotKeepFilesOutsideTheUninstallOfTheOriginalPlugin() {
		$file = '/site/wp-content/cache/wp-rocket/example.org/index.html';

		$this->assertSame( $file, slipstream_cache_keep_shared_file( $file ) );
	}

	public function testShouldKeepSharedMetadataOnly() {
		$this->assertFalse( slipstream_cache_keep_shared_meta( null, 0, 'rocket_boxes' ) );
		$this->assertFalse( slipstream_cache_keep_shared_meta( null, null, '_rocket_exclude_lazyload' ) );
		$this->assertNull( slipstream_cache_keep_shared_meta( null, 0, 'wap_client_user_ref_wprocket' ) );
		$this->assertNull( slipstream_cache_keep_shared_meta( null, 5, '_edit_lock' ) );
	}

	public function testShouldKeepSharedEventsOnly() {
		$this->assertSame( 0, slipstream_cache_keep_shared_event( null, 'rocket_purge_time_event' ) );
		$this->assertNull( slipstream_cache_keep_shared_event( null, 'rocketcdn_check_subscription_status_event' ) );
		$this->assertNull( slipstream_cache_keep_shared_event( null, 'wp_version_check' ) );
	}
}
