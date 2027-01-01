<?php
/*
 * Modified for Slipstream Cache on 2027-01-01: the expected footprint follows the new footprint text.
 * Based on the file of WP Rocket 3.24.5 (GPLv2 or later). See MODIFICATIONS.md.
 */

return [
	'testWPEngineAddFootprint' => [
		'white_label_footprint' => false,
		'html'                  => '<html><head><title>Sample Page</title>' .
						                '</head><body></body></html>',
		'expected'              => '<html><head><title>Sample Page</title>' .
										'</head><body></body></html>' .
										"\n" . '<!-- Performance optimized by WP Rocket' . ' -->', // Slipstream Cache: no slogan and no link; the name is the one stubbed by the unit tests.
	],
	'testWPEngineAddFootprintWithWhitelabel' => [
		'white_label_footprint' => true,
		'html'                  => '<html><head><title>Sample Page</title>' .
										'</head><body></body></html>',
		'expected'              => '<html><head><title>Sample Page</title>' .
										'</head><body></body></html>' .
										"\n" . '<!-- Optimized for great performance' . ' -->',
	],
	'testWPEngineAddFootprintNoHtmlShouldBailOut' => [
		'white_label_footprint' => false,
		'html'                  => '<html><head><title>Sample Page</title>' .
										'</head><body></body>',
		'expected'              => '<html><head><title>Sample Page</title>' .
										'</head><body></body>',
	],
];
