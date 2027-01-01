<?php
/*
 * Modified for Slipstream Cache on 2027-01-01: the expected markup has no "Need Help?" button.
 * Based on the file of WP Rocket 3.24.5 (GPLv2 or later). See MODIFICATIONS.md.
 */

$no_help = [ 'wpr-infoAction--help', 'Need Help?', 'data-wap-prompt', 'exclude-cdn-help-js', 'data-rocketcdn-url', 'data-other-cdn-url' ];
$title   = '>Section title</h3>';
$driver  = '<span class="rocketcdn-driver-js">RocketCDN</span>';

return [
	'fields_container_prints_no_help_button' => [
		'config'   => [ 'type' => 'fields_container' ],
		'expected' => [ 'contains' => [ $title ], 'not_contains' => $no_help ],
	],
	'fields_container_on_cdn_page_prints_no_help_button' => [
		'config'   => [ 'type' => 'fields_container', 'page' => 'page_cdn' ],
		'expected' => [ 'contains' => [ $title ], 'not_contains' => $no_help ],
	],
	'fields_container_on_rocket_insights_page_prints_no_help_button' => [
		'config'   => [ 'type' => 'fields_container', 'page' => 'rocket_insights' ],
		'expected' => [ 'contains' => [ $title ], 'not_contains' => $no_help ],
	],
	'addons_container_prints_no_help_button' => [
		'config'   => [ 'type' => 'addons_container' ],
		'expected' => [ 'contains' => [ $title ], 'not_contains' => $no_help ],
	],
	'nocontainer_with_title_prints_no_help_button' => [
		'config'   => [ 'type' => 'nocontainer_with_title' ],
		'expected' => [ 'contains' => [ $title ], 'not_contains' => $no_help ],
	],
	'nocontainer_with_title_on_cdn_page_prints_no_help_data' => [
		'config'   => [
			'type' => 'nocontainer_with_title',
			'page' => 'page_cdn',
			'help' => [
				'id'            => 'abc',
				'url'           => 'https://docs.example.org/help',
				'rocketcdn_url' => 'https://docs.example.org/rocketcdn',
				'other_cdn_url' => 'https://docs.example.org/other-cdn',
			],
		],
		'expected' => [
			'contains'     => [ $title ],
			'not_contains' => array_merge( $no_help, [ 'data-rocketcdn-id', 'data-other-cdn-id', 'data-beacon-id', 'https://docs.example.org/' ] ),
		],
	],
	'purge_cdn_cache_section_prints_no_help_button' => [
		'config'   => [ 'type' => 'purge_cdn_cache_section' ],
		'expected' => [ 'contains' => [ $title, 'wpr-cdn-purge__learn-more', 'Learn more about Purge' ], 'not_contains' => $no_help ],
	],
	'nocontainer_with_title_keeps_the_title_markup' => [
		'config'   => [ 'type' => 'nocontainer_with_title', 'page' => 'page_cdn', 'title' => "Manage {$driver} Exclusions" ],
		'expected' => [
			'contains'     => [ "<h3 class=\"wpr-title2\">Manage {$driver} Exclusions</h3>" ],
			'not_contains' => $no_help,
		],
	],
	'purge_cdn_cache_section_keeps_the_title_markup' => [
		'config'   => [ 'type' => 'purge_cdn_cache_section', 'title' => "Purge {$driver} Cache" ],
		'expected' => [
			'contains'     => [ "<h3 class=\"wpr-title2\">Purge {$driver} Cache</h3>" ],
			'not_contains' => $no_help,
		],
	],
	'your_own_cdn_prints_no_help_button' => [
		'config'   => [ 'type' => 'your_own_cdn' ],
		'expected' => [ 'contains' => [ $title ], 'not_contains' => $no_help ],
	],
	'rocketcdn_free_prints_no_help_button' => [
		'config'   => [ 'type' => 'rocketcdn_free' ],
		'expected' => [ 'contains' => [ $title ], 'not_contains' => $no_help ],
	],
	'rocketcdn_paid_prints_no_help_button' => [
		'config'   => [ 'type' => 'rocketcdn_paid' ],
		'expected' => [ 'contains' => [ $title ], 'not_contains' => $no_help ],
	],
	'fields_container_converts_more_info_in_description' => [
		'config'   => [ 'type' => 'fields_container', 'description' => 'Intro. <a href="https://docs.example.org/a" data-wpr-more-info data-beacon-article="abc" target="_blank" rel="noopener noreferrer">More info</a>' ],
		'expected' => [
			'contains'     => [ 'Intro. <a href="https://docs.example.org/a" target="_blank" rel="noopener noreferrer" data-wap-prompt="I need help with &#039;Page title&#039; &gt; &#039;Section title&#039;" data-wpr_track_button="Documentation Link" data-wpr_track_context="General">More info</a>' ],
			'not_contains' => [ 'data-wpr-more-info', 'data-beacon-article' ],
		],
	],
	'fields_container_converts_more_info_in_helper_array' => [
		'config'   => [ 'type' => 'fields_container', 'helper' => [ 'Plain.', 'Helper. <a href="https://docs.example.org/a" data-wpr-more-info data-beacon-article="abc" target="_blank" rel="noopener noreferrer">More info</a>' ] ],
		'expected' => [
			'contains'     => [ 'Helper. <a href="https://docs.example.org/a" target="_blank" rel="noopener noreferrer" data-wap-prompt="I need help with &#039;Page title&#039; &gt; &#039;Section title&#039;" data-wpr_track_button="Documentation Link" data-wpr_track_context="General">More info</a>' ],
			'not_contains' => [ 'data-wpr-more-info', 'data-beacon-article' ],
		],
	],
	'fields_container_converts_a_link_around_a_strong_plugin_name' => [
		'config'   => [
			'type'        => 'fields_container',
			'title'       => 'Never Cache URL(s)',
			'description' => 'Cart pages set in <strong><a href="https://docs.example.org/a" data-wpr-more-info data-beacon-article="abc" target="_blank">WooCommerce</a></strong> are never cached.',
		],
		'expected' => [
			'contains'     => [ '<strong><a href="https://docs.example.org/a" target="_blank" data-wap-prompt="I need help with &#039;Page title&#039; &gt; &#039;Never Cache URL(s)&#039;" data-wpr_track_button="Documentation Link" data-wpr_track_context="General">WooCommerce</a></strong>' ],
			'not_contains' => [ 'data-wpr-more-info', 'data-beacon-article' ],
		],
	],
	'fields_container_with_a_null_title_names_only_the_page' => [
		'config'   => [ 'type' => 'fields_container', 'title' => null, 'description' => 'Intro. <a href="https://docs.example.org/a" data-wpr-more-info data-beacon-article="abc" target="_blank" rel="noopener noreferrer">More info</a>' ],
		'expected' => [
			'contains'     => [ 'Intro. <a href="https://docs.example.org/a" target="_blank" rel="noopener noreferrer" data-wap-prompt="I need help with &#039;Page title&#039;" data-wpr_track_button="Documentation Link" data-wpr_track_context="General">More info</a>' ],
			'not_contains' => [ 'data-wpr-more-info', 'data-beacon-article' ],
		],
	],
];
