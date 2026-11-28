<?php

declare(strict_types=1);

namespace UltimateScrollCursor\Settings;

use UltimateScrollCursor\Enums\CursorStyle;
use UltimateScrollCursor\Enums\PreloaderStyle;
use UltimateScrollCursor\Enums\ScrollEasing;
use UltimateScrollCursor\Enums\ScrollPosition;
use UltimateScrollCursor\Enums\ScrollShape;
use UltimateScrollCursor\Security\SvgSanitizer;

defined( 'ABSPATH' ) || exit;

/**
 * Option defaults, retrieval, and sanitization for plugin settings.
 */
final class Options {

	public const OPTION_KEY     = 'usc_settings';
	public const SETTINGS_GROUP = 'usc_settings_group';
	public const MAX_PRE_TEXT   = 40;

	/** @var array<string, mixed>|null */
	private ?array $cached = null;

	/**
	 * @return array<string, mixed>
	 */
	public static function defaults(): array {
		return array(
			// Scroll to top.
			'stt_enabled'    => 1,
			'stt_threshold'  => 300,
			'stt_bg_color'   => '#111111',
			'stt_icon_color' => '#ffffff',
			'stt_size'       => 48,
			'stt_position'   => ScrollPosition::BottomRight->value,
			'stt_shape'      => ScrollShape::Circle->value,
			'stt_duration'   => 800,
			'stt_svg'        => self::defaultSvg(),

			// Smooth scroll (Lenis).
			'smooth_enabled'  => 1,
			'smooth_duration' => 1.2,
			'smooth_easing'   => ScrollEasing::Expo->value,

			// Cursor.
			'cursor_enabled' => 0,
			'cursor_style'   => CursorStyle::DotRing->value,
			'cursor_color'   => '#111111',
			'cursor_size'    => 10,
			'cursor_mix'     => 0,

			// Preloader.
			'pre_enabled'    => 0,
			'pre_style'      => PreloaderStyle::Spinner->value,
			'pre_bg_color'   => '#0f0f10',
			'pre_color'      => '#ffffff',
			'pre_min_time'   => 600,
			'pre_fade'       => 500,
			'pre_text'       => 'Loading',
			'pre_logo_url'   => '',
		);
	}

	public static function defaultSvg(): string {
		return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 19V5"/><path d="m5 12 7-7 7 7"/></svg>';
	}

	/**
	 * @return array<string, mixed>
	 */
	public function all(): array {
		if ( null === $this->cached ) {
			$saved        = get_option( self::OPTION_KEY, array() );
			$this->cached = wp_parse_args( is_array( $saved ) ? $saved : array(), self::defaults() );
		}

		return $this->cached;
	}

	public function anyFrontendFeatureEnabled(): bool {
		$opts = $this->all();

		return ! empty( $opts['stt_enabled'] )
			|| ! empty( $opts['smooth_enabled'] )
			|| ! empty( $opts['cursor_enabled'] )
			|| ! empty( $opts['pre_enabled'] );
	}

	/**
	 * Sanitize incoming option values from the WordPress Settings API.
	 *
	 * @param mixed $input Raw submitted form input.
	 * @return array<string, mixed>
	 */
	public function sanitize( mixed $input ): array {
		$raw      = is_array( $input ) ? $input : array();
		$defaults = self::defaults();
		$out      = array();

		// Scroll to top.
		$out['stt_enabled']    = ! empty( $raw['stt_enabled'] ) ? 1 : 0;
		$out['stt_threshold']  = isset( $raw['stt_threshold'] ) ? max( 0, absint( $raw['stt_threshold'] ) ) : $defaults['stt_threshold'];
		$out['stt_bg_color']   = self::sanitizeHexColor( (string) ( $raw['stt_bg_color'] ?? '' ), (string) $defaults['stt_bg_color'] );
		$out['stt_icon_color'] = self::sanitizeHexColor( (string) ( $raw['stt_icon_color'] ?? '' ), (string) $defaults['stt_icon_color'] );
		$out['stt_size']       = isset( $raw['stt_size'] ) ? min( 200, max( 20, absint( $raw['stt_size'] ) ) ) : $defaults['stt_size'];
		$out['stt_position']   = ( ScrollPosition::tryFrom( (string) ( $raw['stt_position'] ?? '' ) ) ?? ScrollPosition::BottomRight )->value;
		$out['stt_shape']      = ( ScrollShape::tryFrom( (string) ( $raw['stt_shape'] ?? '' ) ) ?? ScrollShape::Circle )->value;
		$out['stt_duration']   = isset( $raw['stt_duration'] ) ? min( 5000, max( 100, absint( $raw['stt_duration'] ) ) ) : $defaults['stt_duration'];
		$out['stt_svg']        = SvgSanitizer::sanitize( (string) ( $raw['stt_svg'] ?? '' ), (string) $defaults['stt_svg'] );

		// Smooth scroll.
		$out['smooth_enabled']  = ! empty( $raw['smooth_enabled'] ) ? 1 : 0;
		$out['smooth_duration'] = isset( $raw['smooth_duration'] ) ? min( 5.0, max( 0.2, (float) $raw['smooth_duration'] ) ) : $defaults['smooth_duration'];
		$out['smooth_easing']   = ( ScrollEasing::tryFrom( (string) ( $raw['smooth_easing'] ?? '' ) ) ?? ScrollEasing::Expo )->value;

		// Cursor.
		$out['cursor_enabled'] = ! empty( $raw['cursor_enabled'] ) ? 1 : 0;
		$out['cursor_style']   = ( CursorStyle::tryFrom( (string) ( $raw['cursor_style'] ?? '' ) ) ?? CursorStyle::DotRing )->value;
		$out['cursor_color']   = self::sanitizeHexColor( (string) ( $raw['cursor_color'] ?? '' ), (string) $defaults['cursor_color'] );
		$out['cursor_size']    = isset( $raw['cursor_size'] ) ? min( 60, max( 4, absint( $raw['cursor_size'] ) ) ) : $defaults['cursor_size'];
		$out['cursor_mix']     = ! empty( $raw['cursor_mix'] ) ? 1 : 0;

		// Preloader.
		$preText             = sanitize_text_field( (string) ( $raw['pre_text'] ?? '' ) );
		$out['pre_enabled']  = ! empty( $raw['pre_enabled'] ) ? 1 : 0;
		$out['pre_style']    = ( PreloaderStyle::tryFrom( (string) ( $raw['pre_style'] ?? '' ) ) ?? PreloaderStyle::Spinner )->value;
		$out['pre_bg_color'] = self::sanitizeHexColor( (string) ( $raw['pre_bg_color'] ?? '' ), (string) $defaults['pre_bg_color'] );
		$out['pre_color']    = self::sanitizeHexColor( (string) ( $raw['pre_color'] ?? '' ), (string) $defaults['pre_color'] );
		$out['pre_min_time'] = isset( $raw['pre_min_time'] ) ? min( 10000, max( 0, absint( $raw['pre_min_time'] ) ) ) : $defaults['pre_min_time'];
		$out['pre_fade']     = isset( $raw['pre_fade'] ) ? min( 3000, max( 0, absint( $raw['pre_fade'] ) ) ) : $defaults['pre_fade'];
		$out['pre_text']     = function_exists( 'mb_substr' ) ? mb_substr( $preText, 0, self::MAX_PRE_TEXT ) : substr( $preText, 0, self::MAX_PRE_TEXT );
		$out['pre_logo_url'] = esc_url_raw( (string) ( $raw['pre_logo_url'] ?? '' ) );

		$this->cached = null;

		return $out;
	}

	public static function sanitizeHexColor( string $value, string $fallback ): string {
		$value = sanitize_text_field( $value );
		if ( 1 === preg_match( '/^#([a-fA-F0-9]{3}|[a-fA-F0-9]{6})$/', $value ) ) {
			return $value;
		}

		return $fallback;
	}
}
