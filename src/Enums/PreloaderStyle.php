<?php

declare(strict_types=1);

namespace UltimateScrollCursor\Enums;

defined( 'ABSPATH' ) || exit;

/**
 * Supported page preloader styles.
 */
enum PreloaderStyle: string {

	case Spinner  = 'spinner';
	case Dots     = 'dots';
	case Bars     = 'bars';
	case Pulse    = 'pulse';
	case Progress = 'progress';
	case Ripple   = 'ripple';
	case Curtain  = 'curtain';
	case Logo     = 'logo';

	public function label(): string {
		return match ( $this ) {
			self::Spinner  => __( 'Classic Spinner', 'ultimate-scroll-cursor' ),
			self::Dots     => __( 'Bouncing Dots', 'ultimate-scroll-cursor' ),
			self::Bars     => __( 'Audio Bars', 'ultimate-scroll-cursor' ),
			self::Pulse    => __( 'Pulse Ring', 'ultimate-scroll-cursor' ),
			self::Progress => __( 'Progress Bar', 'ultimate-scroll-cursor' ),
			self::Ripple   => __( 'Ripple', 'ultimate-scroll-cursor' ),
			self::Curtain  => __( 'Curtain Reveal', 'ultimate-scroll-cursor' ),
			self::Logo     => __( 'Custom Logo', 'ultimate-scroll-cursor' ),
		};
	}

	public function frontendMarkup( string $logoUrl = '' ): string {
		return match ( $this ) {
			self::Dots     => '<div class="usc-pre__dots"><i></i><i></i><i></i></div>',
			self::Bars     => '<div class="usc-pre__bars"><i></i><i></i><i></i><i></i><i></i></div>',
			self::Pulse    => '<div class="usc-pre__pulse"><i></i><i></i></div>',
			self::Progress => '<div class="usc-pre__progress"><i></i></div>',
			self::Ripple   => '<div class="usc-pre__ripple"><i></i><i></i></div>',
			self::Curtain  => '<div class="usc-pre__curtain"><i></i><i></i><i></i><i></i></div>',
			self::Logo     => $logoUrl !== ''
				? '<img src="' . esc_url( $logoUrl ) . '" alt="" class="usc-pre__logo">'
				: '<div class="usc-pre__spinner"></div>',
			self::Spinner  => '<div class="usc-pre__spinner"></div>',
		};
	}

	public function adminPreviewMarkup(): string {
		return match ( $this ) {
			self::Spinner  => '<span class="pv-spinner"></span>',
			self::Dots     => '<span class="pv-dots"><i></i><i></i><i></i></span>',
			self::Bars     => '<span class="pv-bars"><i></i><i></i><i></i><i></i></span>',
			self::Pulse    => '<span class="pv-pulse"></span>',
			self::Progress => '<span class="pv-progress"><i></i></span>',
			self::Ripple   => '<span class="pv-ripple"><i></i><i></i></span>',
			self::Curtain  => '<span class="pv-curtain"><i></i><i></i></span>',
			self::Logo     => '<span class="pv-logo">LOGO</span>',
		};
	}
}
