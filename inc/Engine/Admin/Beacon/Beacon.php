<?php
/*
 * Modified for Slipstream Cache on 2027-01-01: the HelpScout help widget and its data are removed; the class only answers help lookups with empty values.
 * Based on the file of WP Rocket 3.24.5 (GPLv2 or later). See MODIFICATIONS.md.
 */

namespace WP_Rocket\Engine\Admin\Beacon;

use WP_Rocket\Abstract_Render;
use WP_Rocket\Admin\Options_Data;
use WP_Rocket\Event_Management\Subscriber_Interface;

/**
 * Help links provider.
 *
 * In WP Rocket this class loaded the HelpScout support widget and held the list of the
 * vendor documentation articles. Slipstream Cache has neither: the class is kept, with the
 * same name and the same public methods, only because many settings classes ask for it.
 * It loads no script and returns empty links, which are then removed from the page by
 * slipstream_cache_clean_markup().
 *
 * Modified for Slipstream Cache on 2027-01-01: HelpScout widget and vendor documentation
 * links removed.
 *
 * @since  3.2
 */
class Beacon extends Abstract_Render implements Subscriber_Interface {
	/**
	 * Options_Data instance
	 *
	 * @since  3.2
	 *
	 * @var Options_Data $options
	 */
	private $options;

	/**
	 * Constructor
	 *
	 * @since 3.2
	 *
	 * @param Options_Data $options       Options instance.
	 * @param string       $template_path Absolute path to the views/settings.
	 */
	public function __construct( Options_Data $options, $template_path ) {
		parent::__construct( $template_path );

		$this->options = $options;
	}

	/**
	 * Return an array of events that this subscriber wants to listen to.
	 *
	 * @since  3.2
	 *
	 * @return array
	 */
	public static function get_subscribed_events() {
		return [];
	}

	/**
	 * Returns an empty help link for the given section.
	 *
	 * @since  3.0
	 *
	 * @param string $doc_id Section identifier.
	 *
	 * @return array
	 */
	public function get_suggest( $doc_id ) {
		if ( 'faq' === $doc_id ) {
			return [];
		}

		return [
			'id'    => '',
			'url'   => '',
			'title' => '',
		];
	}
}
