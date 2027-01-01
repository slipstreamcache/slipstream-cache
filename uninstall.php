<?php
/*
 * Modified for Slipstream Cache on 2027-01-01: the shared data is kept when the original plugin is installed, active or not; the support chat clean-up is removed; no error is left at the end of a request that loaded the plugin before uninstalling it.
 * Based on the file of WP Rocket 3.24.5 (GPLv2 or later). See MODIFICATIONS.md.
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

/*
 * When Slipstream Cache was loaded in this request and is uninstalled in it (the WP-CLI option --deactivate),
 * its copy of Action Scheduler must not run at the end of the request: the plugin files are gone by then.
 */
if (
	class_exists( 'ActionScheduler_QueueRunner', false )
	&& 0 === strpos( wp_normalize_path( (string) ( new ReflectionClass( 'ActionScheduler_QueueRunner' ) )->getFileName() ), wp_normalize_path( __DIR__ ) . '/' )
) {
	remove_action( 'shutdown', [ ActionScheduler_QueueRunner::instance(), 'maybe_dispatch_async_request' ] );
}

/*
 * Slipstream Cache shares its options, cache folders, configuration files and database tables with WP Rocket.
 * When the original plugin is installed on the site, even if it is not active, all of that data is left in place:
 * WP Rocket still needs it, and removes it when it is deleted itself.
 */
require_once __DIR__ . '/inc/Slipstream/guard.php';

if ( slipstream_cache_original_plugin_installed( __DIR__ . '/slipstream-cache.php' ) ) {
	return;
}

if ( ! defined( 'WP_ROCKET_CACHE_ROOT_PATH' ) ) {
	define( 'WP_ROCKET_CACHE_ROOT_PATH', WP_CONTENT_DIR . '/cache/' );
}

if ( ! defined( 'WP_ROCKET_CONFIG_PATH' ) ) {
	define( 'WP_ROCKET_CONFIG_PATH', WP_CONTENT_DIR . '/wp-rocket-config/' );
}

require_once __DIR__ . '/inc/Engine/WPRocketUninstall.php';

// Loads the WAP chat library.
if ( file_exists( __DIR__ . '/vendor/autoload.php' ) ) {
	require_once __DIR__ . '/vendor/autoload.php';
}

// RUCSS Database Engine.
require_once __DIR__ . '/inc/Dependencies/BerlinDB/Database/Base.php';
require_once __DIR__ . '/inc/Dependencies/BerlinDB/Database/Column.php';
require_once __DIR__ . '/inc/Dependencies/BerlinDB/Database/Schema.php';
require_once __DIR__ . '/inc/Dependencies/BerlinDB/Database/Query.php';
require_once __DIR__ . '/inc/Dependencies/BerlinDB/Database/Row.php';
require_once __DIR__ . '/inc/Dependencies/BerlinDB/Database/Table.php';
require_once __DIR__ . '/inc/Dependencies/BerlinDB/Database/Queries/Meta.php';
require_once __DIR__ . '/inc/Dependencies/BerlinDB/Database/Queries/Date.php';
require_once __DIR__ . '/inc/Dependencies/BerlinDB/Database/Queries/Compare.php';
require_once __DIR__ . '/inc/Engine/Common/Database/TableInterface.php';
require_once __DIR__ . '/inc/Engine/Common/Database/Tables/AbstractTable.php';
require_once __DIR__ . '/inc/Engine/Optimization/RUCSS/Database/Tables/UsedCSS.php';
require_once __DIR__ . '/inc/Engine/Preload/Database/Tables/Cache.php';
require_once __DIR__ . '/inc/Engine/Media/AboveTheFold/Database/Tables/AboveTheFold.php';
require_once __DIR__ . '/inc/Engine/Optimization/LazyRenderContent/Database/Table/LazyRenderContent.php';
require_once __DIR__ . '/inc/Engine/Media/PreloadFonts/Database/Table/PreloadFonts.php';
require_once __DIR__ . '/inc/Engine/Media/PreconnectExternalDomains/Database/Table/PreconnectExternalDomains.php';
require_once __DIR__ . '/inc/Engine/Admin/RocketInsights/Database/Tables/RocketInsights.php';
require_once __DIR__ . '/inc/Engine/CDN/RocketCDN/Database/Tables/RocketCDN.php';

$rocket_rucss_usedcss_table   = new WP_Rocket\Engine\Optimization\RUCSS\Database\Tables\UsedCSS();
$rocket_cache_table           = new WP_Rocket\Engine\Preload\Database\Tables\Cache();
$rocket_atf_table             = new WP_Rocket\Engine\Media\AboveTheFold\Database\Tables\AboveTheFold();
$rocket_lrc_table             = new WP_Rocket\Engine\Optimization\LazyRenderContent\Database\Table\LazyRenderContent();
$rocket_preload_fonts_table   = new WP_Rocket\Engine\Media\PreloadFonts\Database\Table\PreloadFonts();
$rocket_preload_domains_table = new WP_Rocket\Engine\Media\PreconnectExternalDomains\Database\Table\PreconnectExternalDomains();
$rocket_rocket_insights_table = new WP_Rocket\Engine\Admin\RocketInsights\Database\Tables\RocketInsights();
$rocket_rocket_cdn_table      = new WP_Rocket\Engine\CDN\RocketCDN\Database\Tables\RocketCDN();

$rocket_uninstall = new WPRocketUninstall(
	WP_ROCKET_CACHE_ROOT_PATH,
	WP_ROCKET_CONFIG_PATH,
	[
		$rocket_rucss_usedcss_table,
		$rocket_cache_table,
		$rocket_atf_table,
		$rocket_lrc_table,
		$rocket_preload_fonts_table,
		$rocket_preload_domains_table,
		$rocket_rocket_insights_table,
		$rocket_rocket_cdn_table,
	]
);

$rocket_uninstall->uninstall();
