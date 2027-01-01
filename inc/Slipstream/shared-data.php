<?php
/**
 * Slipstream Cache: keeps the shared data when the original WP Rocket plugin is deleted.
 *
 * Slipstream Cache is based on WP Rocket and uses the same options, cache folders,
 * configuration files, scheduled events and database tables. When WordPress deletes
 * WP Rocket, it runs the uninstall routine of WP Rocket. That routine erases all of
 * this data, and it declares classes that Slipstream Cache declares too, which stops
 * PHP with a fatal error when Slipstream Cache is loaded.
 *
 * The files of WP Rocket are not changed. Instead:
 * - in the request that deletes WP Rocket, Slipstream Cache loads nothing, so that no
 *   class is declared twice, and it keeps the shared data in place while the uninstall
 *   routine of WP Rocket runs;
 * - in any other request where that routine is about to run, Slipstream Cache stops
 *   the deletion with a clear message, before anything is erased.
 *
 * Data that only WP Rocket uses (its transients, its RocketCDN and advertising
 * options, the access of its support chat) is removed as WP Rocket intends.
 *
 * New file, added for Slipstream Cache on 2027-01-01.
 *
 * @package Slipstream_Cache
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'slipstream_cache_guard_shared_data' ) ) {
	/**
	 * Prepares this request for a deletion of the original plugin.
	 *
	 * @param string $own_file Absolute path to the Slipstream Cache main file.
	 *
	 * @return bool True when Slipstream Cache must load nothing else in this request.
	 */
	function slipstream_cache_guard_shared_data( $own_file ) {
		if ( slipstream_cache_original_deletion_requested( $own_file ) ) {
			add_action( 'pre_uninstall_plugin', 'slipstream_cache_keep_shared_data', 0 );
			add_action( 'delete_plugin', 'slipstream_cache_release_shared_data', 0, 0 );
			add_action( 'deleted_plugin', 'slipstream_cache_release_shared_data', 0, 0 );
			add_action( 'shutdown', 'slipstream_cache_release_shared_data', 0, 0 );

			return true;
		}

		add_action( 'pre_uninstall_plugin', 'slipstream_cache_refuse_original_uninstall', 0 );

		return false;
	}
}

if ( ! function_exists( 'slipstream_cache_original_deletion_requested' ) ) {
	/**
	 * Tells if this request asks WordPress to delete the original WP Rocket plugin.
	 *
	 * Covers the Plugins screen (single and bulk deletion), the REST API and the
	 * "wp plugin uninstall" command. Nothing is changed here: WordPress checks the
	 * permission and the nonce itself, before it deletes anything.
	 *
	 * @param string $own_file Absolute path to the Slipstream Cache main file.
	 *
	 * @return bool
	 */
	function slipstream_cache_original_deletion_requested( $own_file ) {
		$own       = plugin_basename( $own_file );
		$requested = [];

		if ( defined( 'WP_CLI' ) && WP_CLI ) {
			$requested = slipstream_cache_cli_uninstall_targets( $own_file );
		} else {
			// phpcs:disable WordPress.Security.NonceVerification, WordPress.Security.ValidatedSanitizedInput -- read-only: decides what to load. The values are sanitized below.
			$action  = isset( $_REQUEST['action'] ) && is_string( $_REQUEST['action'] ) ? $_REQUEST['action'] : '';
			$action2 = isset( $_REQUEST['action2'] ) && is_string( $_REQUEST['action2'] ) ? $_REQUEST['action2'] : '';
			$method  = isset( $_SERVER['REQUEST_METHOD'] ) ? $_SERVER['REQUEST_METHOD'] : '';

			if ( isset( $_GET['_method'] ) ) {
				$method = $_GET['_method'];
			} elseif ( isset( $_SERVER['HTTP_X_HTTP_METHOD_OVERRIDE'] ) ) {
				$method = $_SERVER['HTTP_X_HTTP_METHOD_OVERRIDE'];
			}

			if ( is_admin() && 'delete-plugin' === $action && isset( $_POST['plugin'] ) ) {
				// The Delete link of the Plugins screen.
				$requested[] = $_POST['plugin'];
			} elseif ( is_admin() && in_array( 'delete-selected', [ $action, $action2 ], true ) && isset( $_REQUEST['verify-delete'], $_REQUEST['checked'] ) ) {
				// The bulk action of the Plugins screen, once confirmed.
				$requested = (array) $_REQUEST['checked'];
			} elseif ( is_string( $method ) && 'DELETE' === strtoupper( $method ) ) {
				// The REST API: DELETE /wp/v2/plugins/<folder>/<file without .php>.
				$route = isset( $_GET['rest_route'] ) ? $_GET['rest_route'] : ( isset( $_SERVER['REQUEST_URI'] ) ? strtok( (string) $_SERVER['REQUEST_URI'], '?' ) : '' );

				if ( is_string( $route ) && preg_match( '#/wp/v2/plugins/(.+?)/?$#', rawurldecode( $route ), $match ) ) {
					$requested[] = $match[1] . '.php';
				}
			}
			// phpcs:enable WordPress.Security.NonceVerification, WordPress.Security.ValidatedSanitizedInput
		}

		foreach ( $requested as $plugin ) {
			if ( ! is_string( $plugin ) ) {
				continue;
			}

			$plugin = plugin_basename( sanitize_text_field( wp_unslash( $plugin ) ) );

			if ( 'wp-rocket.php' === basename( $plugin ) && $plugin !== $own && 0 === validate_file( $plugin ) && is_file( WP_PLUGIN_DIR . '/' . $plugin ) ) {
				return true;
			}
		}

		return false;
	}
}

if ( ! function_exists( 'slipstream_cache_cli_uninstall_targets' ) ) {
	/**
	 * Lists the copies of the original plugin that the running "wp plugin uninstall" command is about to uninstall.
	 *
	 * @param string $own_file Absolute path to the Slipstream Cache main file.
	 *
	 * @return string[] Plugin files relative to the plugins folder.
	 */
	function slipstream_cache_cli_uninstall_targets( $own_file ) {
		if ( ! class_exists( 'WP_CLI' ) || ! is_callable( [ 'WP_CLI', 'get_runner' ] ) ) {
			return [];
		}

		$runner = WP_CLI::get_runner();
		$args   = (array) $runner->arguments;
		$assoc  = (array) $runner->assoc_args;

		if ( [ 'plugin', 'uninstall' ] !== array_slice( $args, 0, 2 ) ) {
			return [];
		}

		// WP-CLI names a plugin by its folder, by its file, or by its file without the extension.
		$names = static function ( $file ) {
			return array_diff( [ $file, dirname( $file ), basename( $file, '.php' ) ], [ '.' ] );
		};

		$all    = ! empty( $assoc['all'] );
		$listed = $all ? explode( ',', isset( $assoc['exclude'] ) ? (string) $assoc['exclude'] : '' ) : array_map( 'strval', array_slice( $args, 2 ) );
		$chosen = static function ( $file ) use ( $all, $listed, $names ) {
			return $all ? ! array_intersect( $names( $file ), $listed ) : (bool) array_intersect( $names( $file ), $listed );
		};

		// Slipstream Cache is deactivated and uninstalled in the same run: it has to load, to be deactivated properly.
		if ( ! empty( $assoc['deactivate'] ) && $chosen( plugin_basename( $own_file ) ) ) {
			return [];
		}

		return array_values( array_filter( slipstream_cache_original_plugin_files( $own_file ), $chosen ) );
	}
}

if ( ! function_exists( 'slipstream_cache_keep_shared_data' ) ) {
	/**
	 * Keeps the shared data in place while the uninstall routine of the original plugin runs.
	 *
	 * Runs just before that routine, in a request where Slipstream Cache loaded nothing else.
	 *
	 * @param string $plugin Plugin file that WordPress is about to uninstall.
	 *
	 * @return void
	 */
	function slipstream_cache_keep_shared_data( $plugin ) {
		global $wpdb;

		// One uninstall routine at a time.
		slipstream_cache_release_shared_data();

		$file = plugin_basename( $plugin );

		if ( plugin_basename( dirname( __DIR__, 2 ) . '/slipstream-cache.php' ) === $file ) {
			// Slipstream Cache itself is being deleted: the data is not kept for it any more.
			remove_action( 'pre_uninstall_plugin', 'slipstream_cache_keep_shared_data', 0 );

			return;
		}

		if ( 'wp-rocket.php' !== basename( $file ) ) {
			return;
		}

		// The folders that hold the cache and the configuration files, as the site sets them.
		$folders = [
			defined( 'WP_ROCKET_CACHE_ROOT_PATH' ) ? WP_ROCKET_CACHE_ROOT_PATH : WP_CONTENT_DIR . '/cache/',
			defined( 'WP_ROCKET_CONFIG_PATH' ) ? WP_ROCKET_CONFIG_PATH : WP_CONTENT_DIR . '/wp-rocket-config/',
		];

		$GLOBALS['slipstream_cache_shared_data'] = [
			'folders' => array_map( 'trailingslashit', array_map( 'wp_normalize_path', $folders ) ),
			// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- reads the rows as they are stored.
			'options' => (array) $wpdb->get_results(
				$wpdb->prepare(
					"SELECT option_name, option_value, autoload FROM {$wpdb->options} WHERE option_name LIKE %s OR option_name LIKE %s OR option_name LIKE %s",
					$wpdb->esc_like( 'wp_rocket_' ) . '%',
					$wpdb->esc_like( 'rocket_' ) . '%',
					$wpdb->esc_like( 'wpr_' ) . '%'
				),
				ARRAY_A
			),
		];

		/*
		 * The uninstall routine empties the folders named by these two constants, and older
		 * versions of it delete the files directly. Unless the site sets the constants itself,
		 * the routine is pointed at a folder that does not exist.
		 */
		if ( ! defined( 'WP_ROCKET_CACHE_ROOT_PATH' ) ) {
			define( 'WP_ROCKET_CACHE_ROOT_PATH', WP_CONTENT_DIR . '/cache/slipstream-cache-kept/' );
		}

		if ( ! defined( 'WP_ROCKET_CONFIG_PATH' ) ) {
			define( 'WP_ROCKET_CONFIG_PATH', WP_CONTENT_DIR . '/cache/slipstream-cache-kept/config/' );
		}

		add_filter( 'query', 'slipstream_cache_keep_shared_rows', PHP_INT_MAX );
		add_filter( 'wp_delete_file', 'slipstream_cache_keep_shared_file', PHP_INT_MAX );
		add_filter( 'delete_post_metadata', 'slipstream_cache_keep_shared_meta', PHP_INT_MAX, 3 );
		add_filter( 'delete_user_metadata', 'slipstream_cache_keep_shared_meta', PHP_INT_MAX, 3 );
		add_filter( 'pre_clear_scheduled_hook', 'slipstream_cache_keep_shared_event', PHP_INT_MAX, 2 );
	}
}

if ( ! function_exists( 'slipstream_cache_release_shared_data' ) ) {
	/**
	 * Ends the protection of the shared data, once the uninstall routine of the original plugin is over.
	 *
	 * @return void
	 */
	function slipstream_cache_release_shared_data() {
		global $wpdb;

		if ( empty( $GLOBALS['slipstream_cache_shared_data'] ) ) {
			return;
		}

		$kept = $GLOBALS['slipstream_cache_shared_data'];

		unset( $GLOBALS['slipstream_cache_shared_data'] );

		remove_filter( 'query', 'slipstream_cache_keep_shared_rows', PHP_INT_MAX );
		remove_filter( 'wp_delete_file', 'slipstream_cache_keep_shared_file', PHP_INT_MAX );
		remove_filter( 'delete_post_metadata', 'slipstream_cache_keep_shared_meta', PHP_INT_MAX );
		remove_filter( 'delete_user_metadata', 'slipstream_cache_keep_shared_meta', PHP_INT_MAX );
		remove_filter( 'pre_clear_scheduled_hook', 'slipstream_cache_keep_shared_event', PHP_INT_MAX );

		/*
		 * Safety net for the settings: an option that was deleted in a way the filters did
		 * not see is put back, and WordPress is made to read the options again.
		 */
		foreach ( $kept['options'] as $row ) {
			// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- reads the table itself, not the options cache.
			$found = $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$wpdb->options} WHERE option_name = %s", $row['option_name'] ) );

			if ( ! $found ) {
				$wpdb->insert( $wpdb->options, $row ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery -- puts the row back as it was stored.
			}

			wp_cache_delete( $row['option_name'], 'options' );
		}

		wp_cache_delete( 'alloptions', 'options' );
		wp_cache_delete( 'notoptions', 'options' );
	}
}

if ( ! function_exists( 'slipstream_cache_is_shared_option' ) ) {
	/**
	 * Tells if an option belongs to the data that both plugins use.
	 *
	 * Transients are not kept: they are temporary by nature.
	 *
	 * @param string $name Option name.
	 *
	 * @return bool
	 */
	function slipstream_cache_is_shared_option( $name ) {
		return 1 === preg_match( '/^(?:wp_rocket_|rocket_|wpr_)/', $name );
	}
}

if ( ! function_exists( 'slipstream_cache_keep_shared_rows' ) ) {
	/**
	 * Cancels the database queries that drop a shared table or delete a shared option.
	 *
	 * @param string $query Database query.
	 *
	 * @return string The query, or an empty string to cancel it.
	 */
	function slipstream_cache_keep_shared_rows( $query ) {
		global $wpdb;

		if ( ! is_string( $query ) ) {
			return $query;
		}

		if ( preg_match( '/^\s*DROP\s+TABLE\s+(?:IF\s+EXISTS\s+)?[`"\']?(\w+)/i', $query, $match ) ) {
			return false !== strpos( $match[1], 'wpr_' ) ? '' : $query;
		}

		// delete_option() looks the option up first, then deletes it. Without the look-up it changes nothing, not even its cache.
		$pattern = '/^\s*(?:SELECT\s+autoload|DELETE)\s+FROM\s+`?' . preg_quote( $wpdb->options, '/' ) . '`?\s+WHERE\s+`?option_name`?\s*=\s*\'((?:[^\'\\\\]|\\\\.)*)\'\s*$/i';

		if ( preg_match( $pattern, $query, $match ) && slipstream_cache_is_shared_option( stripslashes( $match[1] ) ) ) {
			return '';
		}

		return $query;
	}
}

if ( ! function_exists( 'slipstream_cache_keep_shared_file' ) ) {
	/**
	 * Keeps the files of the cache and configuration folders.
	 *
	 * @param string|object $file Path to the file that is about to be deleted.
	 *
	 * @return string|object The path, or an empty string to keep the file.
	 */
	function slipstream_cache_keep_shared_file( $file ) {
		// The uninstall routine passes file objects, not only strings.
		$path = is_object( $file ) && method_exists( $file, '__toString' ) ? (string) $file : $file;

		if ( ! is_string( $path ) || empty( $GLOBALS['slipstream_cache_shared_data']['folders'] ) ) {
			return $file;
		}

		$path = wp_normalize_path( $path );

		foreach ( $GLOBALS['slipstream_cache_shared_data']['folders'] as $folder ) {
			if ( 0 === strpos( $path, $folder ) ) {
				return '';
			}
		}

		return $file;
	}
}

if ( ! function_exists( 'slipstream_cache_keep_shared_meta' ) ) {
	/**
	 * Keeps the per-post exclusions and the per-user list of dismissed notices.
	 *
	 * @param null|bool $check     Null to let WordPress delete the metadata.
	 * @param int       $object_id Post or user ID.
	 * @param string    $meta_key  Metadata key.
	 *
	 * @return null|bool
	 */
	function slipstream_cache_keep_shared_meta( $check, $object_id, $meta_key ) {
		if ( is_string( $meta_key ) && ( 'rocket_boxes' === $meta_key || 0 === strpos( $meta_key, '_rocket_exclude_' ) ) ) {
			return false;
		}

		return $check;
	}
}

if ( ! function_exists( 'slipstream_cache_keep_shared_event' ) ) {
	/**
	 * Keeps the scheduled events of the plugin.
	 *
	 * @param null|int|false $pre  Null to let WordPress clear the events.
	 * @param string         $hook Action hook of the events.
	 *
	 * @return null|int|false
	 */
	function slipstream_cache_keep_shared_event( $pre, $hook ) {
		if ( is_string( $hook ) && 0 === strpos( $hook, 'rocket_' ) ) {
			return 0;
		}

		return $pre;
	}
}

if ( ! function_exists( 'slipstream_cache_refuse_original_uninstall' ) ) {
	/**
	 * Stops the deletion of the original plugin in a request where Slipstream Cache is fully loaded.
	 *
	 * The uninstall routine of the original plugin would end in a PHP fatal error there.
	 *
	 * @param string $plugin Plugin file that WordPress is about to uninstall.
	 *
	 * @return void
	 */
	function slipstream_cache_refuse_original_uninstall( $plugin ) {
		static $own_deleted = false;

		$file = plugin_basename( $plugin );

		if ( plugin_basename( dirname( __DIR__, 2 ) . '/slipstream-cache.php' ) === $file ) {
			$own_deleted = true;

			return;
		}

		if ( 'wp-rocket.php' !== basename( $file ) ) {
			return;
		}

		if ( $own_deleted ) {
			$message = __( 'WP Rocket was not deleted. It cannot be deleted in the same operation as Slipstream Cache, because both plugins share the same internal code. Slipstream Cache is deleted now: delete WP Rocket again to finish.', 'rocket' );
		} else {
			$message = __( 'WP Rocket was not deleted, and nothing was changed. Its uninstall routine erases the settings, the cache and the database tables that Slipstream Cache uses, and it cannot run in this request. To delete WP Rocket and keep that data, use the Delete link on the Plugins screen of WordPress, or the WP-CLI command "wp plugin uninstall wp-rocket".', 'rocket' );
		}

		if ( defined( 'WP_CLI' ) && WP_CLI && class_exists( 'WP_CLI' ) ) {
			WP_CLI::error( $message );
		}

		if ( wp_doing_ajax() ) {
			wp_send_json_error(
				[
					'delete'       => 'plugin',
					'slug'         => isset( $_POST['slug'] ) ? sanitize_key( wp_unslash( $_POST['slug'] ) ) : dirname( $file ), // phpcs:ignore WordPress.Security.NonceVerification.Missing -- WordPress checked the nonce before it got here.
					'plugin'       => $file,
					'errorCode'    => 'slipstream_cache_shared_data',
					'errorMessage' => $message,
				]
			);
		}

		wp_die(
			esc_html( $message ),
			'Slipstream Cache',
			[
				'response'  => 409,
				'back_link' => true,
			]
		);
	}
}
