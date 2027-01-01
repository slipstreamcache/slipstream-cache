<?php
/*
 * Modified for Slipstream Cache on 2027-01-01: the expected markup has no "Need Help?" button.
 * Based on the file of WP Rocket 3.24.5 (GPLv2 or later). See MODIFICATIONS.md.
 */

return [
	'need_help_is_not_printed' => [
		'config'   => [],
		'expected' => [
			'contains'     => [ 'wpr-dash-section-header__actions' ],
			'not_contains' => [ 'data-wap-prompt', 'wpr-infoAction--help', 'Need Help?' ],
		],
	],
];
