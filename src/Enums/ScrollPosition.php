<?php

declare(strict_types=1);

namespace UltimateScrollCursor\Enums;

defined( 'ABSPATH' ) || exit;

/**
 * Supported screen positions for the scroll-to-top button.
 */
enum ScrollPosition: string {

	case BottomRight  = 'bottom-right';
	case BottomLeft   = 'bottom-left';
	case BottomCenter = 'bottom-center';

	public function label(): string {
		return match ( $this ) {
			self::BottomRight  => __( 'Bottom Right', 'ultimate-scroll-cursor' ),
			self::BottomLeft   => __( 'Bottom Left', 'ultimate-scroll-cursor' ),
			self::BottomCenter => __( 'Bottom Center', 'ultimate-scroll-cursor' ),
		};
	}

	public function inlineCss(): string {
		return match ( $this ) {
			self::BottomRight  => 'right:24px;left:auto;',
			self::BottomLeft   => 'left:24px;right:auto;',
			self::BottomCenter => 'left:50%;right:auto;transform:translateX(-50%) translateY(20px);',
		};
	}
}
