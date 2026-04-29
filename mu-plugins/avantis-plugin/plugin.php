<?php
/**
 * Plugin Name:       Avantis Plugin
 * Description:       Custom Avantis theme with a custom hero block and landing page.
 * Version:           0.1.0
 * Requires at least: 4.9
 * Requires PHP:      8.2
 * Author:            James Styles
 * Author URI:        https://10up.com
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       avantis-plugin
 * Domain Path:       /languages
 * Update URI:        https://github.com/avantis/avantis
 *
 * @package           AvantisPlugin
 */

// Useful global constants.
define( 'AVANTIS_PLUGIN_VERSION', '0.1.0' );
define( 'AVANTIS_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'AVANTIS_PLUGIN_PATH', plugin_dir_path( __FILE__ ) );
define( 'AVANTIS_PLUGIN_INC', AVANTIS_PLUGIN_PATH . 'src/' );
define( 'AVANTIS_PLUGIN_DIST_URL', AVANTIS_PLUGIN_URL . 'dist/' );
define( 'AVANTIS_PLUGIN_DIST_PATH', AVANTIS_PLUGIN_PATH . 'dist/' );

$is_local_env = in_array( wp_get_environment_type(), [ 'local', 'development' ], true );
$is_local_url = strpos( home_url(), '.test' ) || strpos( home_url(), '.local' );
$is_local     = $is_local_env || $is_local_url;

if ( $is_local && file_exists( __DIR__ . '/dist/fast-refresh.php' ) ) {
	require_once __DIR__ . '/dist/fast-refresh.php';

	if ( function_exists( 'TenUpToolkit\set_dist_url_path' ) ) {
		TenUpToolkit\set_dist_url_path( basename( __DIR__ ), AVANTIS_PLUGIN_DIST_URL, AVANTIS_PLUGIN_DIST_PATH );
	}
}

// Bail if Composer autoloader is not found.
if ( ! file_exists( AVANTIS_PLUGIN_PATH . 'vendor/autoload.php' ) ) {
	throw new \Exception(
		'Vendor autoload file not found. Please run `composer install`.'
	);
}

require_once AVANTIS_PLUGIN_PATH . 'vendor/autoload.php';

$plugin_core = new \AvantisPlugin\PluginCore();

// Activation/Deactivation.
register_activation_hook( __FILE__, [ $plugin_core, 'activate' ] );
register_deactivation_hook( __FILE__, [ $plugin_core, 'deactivate' ] );

// Bootstrap.
$plugin_core->setup();
