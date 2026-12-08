<?php
/**
 * Styles configuration.
 *
 * @package HiveTheme\Configs
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

return [
	'minireset'         => [
		'handle' => 'minireset',
		'src'    => hivetheme()->get_url() . '/assets/css/minireset.min.css',
		'scope'  => [ 'frontend', 'editor' ],
		'rtl'    => true,
	],

	'flexboxgrid'       => [
		'handle' => 'flexboxgrid',
		'src'    => hivetheme()->get_url() . '/assets/css/flexboxgrid.min.css',
		'rtl'    => true,
	],

	'fontawesome'       => [
		'handle' => 'fontawesome',
		'src'    => hivetheme()->get_url() . '/assets/css/fontawesome/fontawesome.min.css',
		'scope'  => [ 'frontend', 'editor' ],
	],

	'fontawesome_solid' => [
		'handle' => 'fontawesome-solid',
		'src'    => hivetheme()->get_url() . '/assets/css/fontawesome/solid.min.css',
		'scope'  => [ 'frontend', 'editor' ],
	],

	'core_frontend'     => [
		'handle' => 'hivetheme-core-frontend',
		'src'    => hivetheme()->get_url() . '/assets/css/frontend.min.css',
		'scope'  => [ 'frontend', 'editor' ],
		'rtl'    => true,
	],
];
