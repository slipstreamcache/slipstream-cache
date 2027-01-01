<?php
/*
 * Modified for Slipstream Cache on 2027-01-01: the address of the vendor service was removed; the lists are never downloaded.
 * Based on the file of WP Rocket 3.24.5 (GPLv2 or later). See MODIFICATIONS.md.
 */
declare(strict_types=1);

namespace WP_Rocket\Engine\Optimization\DynamicLists;

use WP_Error;
use WP_Rocket\Admin\Options_Data;

abstract class AbstractAPIClient {
	/**
	 * API URL.
	 */
	const API_URL = ''; // Slipstream Cache: the address of the vendor service was removed on 2027-01-01.

	/**
	 * Response Code.
	 *
	 * @var int
	 */
	private $response_code = 200;

	/**
	 * Error message.
	 *
	 * @var string
	 */
	private $error_message = '';

	/**
	 * Response Body.
	 *
	 * @var string
	 */
	private $response_body = '';

	/**
	 * Plugin options instance.
	 *
	 * @var Options_Data
	 */
	private $options;

	/**
	 * Instantiate the class.
	 *
	 * @param Options_Data $options Options instance.
	 */
	public function __construct( Options_Data $options ) {
		$this->options = $options;
	}

	/**
	 * Specify API endpoint path.
	 *
	 * @return string
	 */
	abstract protected function get_api_path();

	/**
	 * Get exclusions list.
	 *
	 * @param string $hash Hash of lists content to compare.
	 *
	 * @return array
	 */
	public function get_exclusions_list( $hash ) {
		$args = [
			'body'    => [
				'hash' => $hash,
			],
			'timeout' => 5,
		];

		if ( ! $this->handle_request( $args ) ) {
			return [
				'code'    => $this->response_code,
				'message' => $this->error_message,
			];
		}

		return [
			'code' => $this->response_code,
			'body' => $this->response_body,
		];
	}

	/**
	 * Handle the request.
	 *
	 * @param array $args Passed arguments.
	 *
	 * @return bool
	 */
	private function handle_request( array $args ) {
		// Slipstream Cache: the lists ship with the plugin and are never downloaded from the vendor service.
		$this->response_code = 503;
		$this->error_message = 'The lists are not downloaded: they ship with the plugin.';

		return false;
	}

	/**
	 * Handle SaaS request error.
	 *
	 * @param array|WP_Error $response WP Remote request.
	 *
	 * @return bool
	 */
	private function check_response( $response ): bool {
		$this->response_code = is_array( $response )
			? wp_remote_retrieve_response_code( $response )
			: $response->get_error_code();

		if ( 200 !== $this->response_code && 206 !== $this->response_code ) {
			$this->error_message = is_array( $response )
				? wp_remote_retrieve_response_message( $response )
				: $response->get_error_message();

			return false;
		}

		$this->response_body = wp_remote_retrieve_body( $response );

		return true;
	}
}
