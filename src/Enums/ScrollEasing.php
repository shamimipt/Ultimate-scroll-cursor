<?php

declare(strict_types=1);

namespace UltimateScrollCursor\Enums;

defined( 'ABSPATH' ) || exit;

/**
 * Supported easing curves for Lenis smooth scrolling.
 */
enum ScrollEasing: string {

	case Expo   = 'expo';
	case Sine   = 'sine';
	case Quad   = 'quad';
	case Cubic  = 'cubic';
	case Linear = 'linear';

	public function label(): string {
		return match ( $this ) {
			self::Expo   => __( 'Expo', 'ultimate-scroll-cursor' ),
			self::Sine   => __( 'Sine', 'ultimate-scroll-cursor' ),
			self::Quad   => __( 'Quad', 'ultimate-scroll-cursor' ),
			self::Cubic  => __( 'Cubic', 'ultimate-scroll-cursor' ),
			self::Linear => __( 'Linear', 'ultimate-scroll-cursor' ),
		};
	}
}
