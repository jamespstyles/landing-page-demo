<?php
/**
 * WP Constants used by PHPStan
 *
 * These should be updated to match constants that are set in any custom plugins or themes that will be anylised.
 *
 * @package TenUpPhpStan
 */

// Change these when you update the constants in the plugin.
define( 'AVANTIS_PLUGIN_VERSION', '0.1.0' );
define( 'AVANTIS_PLUGIN_URL', '' );
define( 'AVANTIS_PLUGIN_PATH', '' );
define( 'AVANTIS_PLUGIN_INC', AVANTIS_PLUGIN_PATH . 'includes/' );

// Change these when you update the constants in the theme.

define( 'AVANTIS_THEME_VERSION', '1.0.0' );
define( 'AVANTIS_THEME_TEMPLATE_URL', '' );
define( 'AVANTIS_THEME_PATH', '/' );
define( 'AVANTIS_THEME_DIST_PATH', AVANTIS_THEME_PATH . 'dist/' );
define( 'AVANTIS_THEME_DIST_URL', AVANTIS_THEME_TEMPLATE_URL . '/dist/' );
define( 'AVANTIS_THEME_INC', AVANTIS_THEME_PATH . 'includes/' );
define( 'AVANTIS_THEME_BLOCK_DIST_DIR', AVANTIS_THEME_DIST_PATH . '/blocks/' );
