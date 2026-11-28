<?php

declare(strict_types=1);

namespace UltimateScrollCursor\Enums;

defined( 'ABSPATH' ) || exit;

/**
 * Supported custom cursor styles.
 */
enum CursorStyle: string {

	case Dot       = 'dot';
	case Ring      = 'ring';
	case DotRing   = 'dot-ring';
	case Magnetic  = 'magnetic';
	case Spotlight = 'spotlight';

	public function label(): string {
		return match ( $this ) {
			self::Dot       => __( 'Dot', 'ultimate-scroll-cursor' ),
			self::Ring      => __( 'Ring', 'ultimate-scroll-cursor' ),
			self::DotRing   => __( 'Dot + Ring', 'ultimate-scroll-cursor' ),
			self::Magnetic  => __( 'Magnetic', 'ultimate-scroll-cursor' ),
			self::Spotlight => __( 'Spotlight', 'ultimate-scroll-cursor' ),
		};
	}
}
