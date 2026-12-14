<?php
/**
 * Scripts configuration.
 *
 * @package HiveTheme\Configs
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

return [
	'core_frontend' => [
		'handle' => 'hivetheme-core-frontend',
		'src'    => hivetheme()->get_url() . '/assets/js/frontend.min.js',
		'deps'   => [ 'jquery', 'hoverIntent', 'imagesloaded' ],
	],
];
