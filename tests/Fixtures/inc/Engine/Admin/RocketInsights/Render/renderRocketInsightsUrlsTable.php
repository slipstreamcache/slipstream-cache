<?php

return [
	'need_help_is_not_printed' => [
		'config'   => [],
		'expected' => [
			'contains'     => [ 'Performance Summary' ],
			'not_contains' => [ 'data-wap-prompt', 'wpr-infoAction--help', 'Need Help?' ],
		],
	],
];
