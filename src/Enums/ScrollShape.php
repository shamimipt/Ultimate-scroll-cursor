<?php

declare(strict_types=1);

namespace UltimateScrollCursor\Enums;

defined( 'ABSPATH' ) || exit;

/**
 * Supported shapes for the scroll-to-top button.
 */
enum ScrollShape: string {

	case Circle  = 'circle';
	case Rounded = 'rounded';
	case Square  = 'square';

	public function label(): string {
		return match ( $this ) {
			self::Circle  => __( 'Circle', 'ultimate-scroll-cursor' ),
			self::Rounded => __( 'Rounded', 'ultimate-scroll-cursor' ),
			self::Square  => __( 'Square', 'ultimate-scroll-cursor' ),
		};
	}

	public function borderRadius(): string {
		return match ( $this ) {
			self::Circle  => '50%',
			self::Rounded => '12px',
			self::Square  => '0',
		};
	}
}
