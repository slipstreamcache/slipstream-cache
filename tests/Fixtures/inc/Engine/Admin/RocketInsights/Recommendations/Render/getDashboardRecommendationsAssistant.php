<?php

return [
	'need_help_is_not_printed' => [
		'config'   => [],
		'expected' => [
			'contains'     => [ 'wpr-dash-section-header__actions' ],
			'not_contains' => [ 'data-wap-prompt', 'wpr-infoAction--help', 'Need Help?' ],
		],
	],
];
