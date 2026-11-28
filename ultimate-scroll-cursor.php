<?php
/**
 * Plugin Name:       Ultimate Scroll & Cursor
 * Plugin URI:        https://example.com/ultimate-scroll-cursor
 * Description:       Adds a customizable scroll-to-top button (with SVG icon), smooth scrolling powered by Lenis, an ultimate custom cursor, and a page preloader — all configurable from a single admin settings page.
 * Version:           1.0.0
 * Requires at least: 5.8
 * Requires PHP:      8.1
 * Author:            Your Name
 * Author URI:        https://example.com
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       ultimate-scroll-cursor
 * Domain Path:       /languages
 *
 * @package UltimateScrollCursor
 */

declare(strict_types=1);

use UltimateScrollCursor\Core\Activator;
use UltimateScrollCursor\Core\Autoloader;
use UltimateScrollCursor\Core\Plugin;
use UltimateScrollCursor\Settings\Options;

defined( 'ABSPATH' ) || exit;

define( 'USC_VERSION', '1.0.0' );
define( 'USC_PLUGIN_FILE', __FILE__ );
define( 'USC_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'USC_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'USC_OPTION_KEY', Options::OPTION_KEY );
define( 'USC_MIN_PHP', '8.1' );

if ( version_compare( PHP_VERSION, USC_MIN_PHP, '<' ) ) {
	add_action(
		'admin_notices',
		static function (): void {
			printf(
				'<div class="notice notice-error"><p>%s</p></div>',
				sprintf(
					/* translators: %s: Required PHP version */
					esc_html__( 'Ultimate Scroll & Cursor requires PHP %s or higher.', 'ultimate-scroll-cursor' ),
					esc_html( USC_MIN_PHP )
				)
			);
		}
	);
	return;
}

$uscComposerAutoload = USC_PLUGIN_DIR . 'vendor/autoload.php';
if ( is_file( $uscComposerAutoload ) ) {
	require_once $uscComposerAutoload;
} else {
	require_once USC_PLUGIN_DIR . 'src/Core/Autoloader.php';
	Autoloader::register( USC_PLUGIN_DIR . 'src' );
}

/**
 * Returns the shared plugin instance.
 */
function usc(): Plugin {
	static $plugin = null;

	if ( null === $plugin ) {
		$plugin = new Plugin(
			USC_PLUGIN_FILE,
			USC_PLUGIN_DIR,
			USC_PLUGIN_URL,
			USC_VERSION
		);
	}

	return $plugin;
}

add_action(
	'plugins_loaded',
	static function (): void {
		usc()->boot();
	}
);

register_activation_hook( __FILE__, Activator::activate( ... ) );
