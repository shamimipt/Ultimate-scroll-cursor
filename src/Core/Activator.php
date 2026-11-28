<?php

declare(strict_types=1);

namespace UltimateScrollCursor\Core;

use UltimateScrollCursor\Settings\Options;

defined( 'ABSPATH' ) || exit;

/**
 * Plugin activation handler.
 */
final class Activator {

	public static function activate(): void {
		if ( false === get_option( Options::OPTION_KEY ) ) {
			add_option( Options::OPTION_KEY, Options::defaults() );
		}
	}
}
