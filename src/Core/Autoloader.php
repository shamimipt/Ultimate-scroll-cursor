<?php

declare(strict_types=1);

namespace UltimateScrollCursor\Core;

defined( 'ABSPATH' ) || exit;

/**
 * Lightweight PSR-4 autoloader fallback when Composer's vendor/autoload.php is unavailable.
 */
final class Autoloader {

	private const PREFIX = 'UltimateScrollCursor\\';

	public static function register( string $baseDir ): void {
		$normalizedBase = rtrim( $baseDir, '/\\' ) . DIRECTORY_SEPARATOR;

		spl_autoload_register(
			static function ( string $class ) use ( $normalizedBase ): void {
				if ( ! str_starts_with( $class, self::PREFIX ) ) {
					return;
				}

				$relativeClass = substr( $class, strlen( self::PREFIX ) );
				$file          = $normalizedBase . str_replace( '\\', DIRECTORY_SEPARATOR, $relativeClass ) . '.php';

				if ( is_file( $file ) ) {
					require_once $file;
				}
			}
		);
	}
}
