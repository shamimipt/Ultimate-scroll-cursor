<?php

declare(strict_types=1);

namespace UltimateScrollCursor\Security;

defined( 'ABSPATH' ) || exit;

/**
 * Sanitizes inline SVG markup using a strict tag/attribute allowlist.
 */
final class SvgSanitizer {

	/**
	 * Sanitize untrusted SVG markup, returning the fallback if unsafe or empty.
	 */
	public static function sanitize( string $svg, string $fallback ): string {
		$svg = trim( $svg );
		if ( '' === $svg ) {
			return $fallback;
		}

		if ( preg_match( '/<\s*script|on\w+\s*=|javascript:|<!ENTITY|<!DOCTYPE/i', $svg ) ) {
			return $fallback;
		}

		$clean = wp_kses( $svg, self::allowedTags() );
		if ( false === stripos( $clean, '<svg' ) ) {
			return $fallback;
		}

		return $clean;
	}

	/**
	 * Strict allowlist of safe SVG elements and attributes.
	 *
	 * @return array<string, array<string, bool>>
	 */
	public static function allowedTags(): array {
		return array(
			'svg'      => array(
				'xmlns'               => true,
				'viewbox'             => true,
				'width'               => true,
				'height'              => true,
				'fill'                => true,
				'stroke'              => true,
				'stroke-width'        => true,
				'stroke-linecap'      => true,
				'stroke-linejoin'     => true,
				'class'               => true,
				'aria-hidden'         => true,
				'focusable'           => true,
				'preserveaspectratio' => true,
			),
			'g'        => array(
				'fill'      => true,
				'stroke'    => true,
				'transform' => true,
				'class'     => true,
			),
			'path'     => array(
				'd'               => true,
				'fill'            => true,
				'stroke'          => true,
				'stroke-width'    => true,
				'stroke-linecap'  => true,
				'stroke-linejoin' => true,
				'fill-rule'       => true,
				'clip-rule'       => true,
				'transform'       => true,
			),
			'circle'   => array(
				'cx'           => true,
				'cy'           => true,
				'r'            => true,
				'fill'         => true,
				'stroke'       => true,
				'stroke-width' => true,
			),
			'rect'     => array(
				'x'            => true,
				'y'            => true,
				'width'        => true,
				'height'       => true,
				'rx'           => true,
				'ry'           => true,
				'fill'         => true,
				'stroke'       => true,
				'stroke-width' => true,
			),
			'line'     => array(
				'x1'             => true,
				'y1'             => true,
				'x2'             => true,
				'y2'             => true,
				'stroke'         => true,
				'stroke-width'   => true,
				'stroke-linecap' => true,
			),
			'polyline' => array(
				'points'          => true,
				'fill'            => true,
				'stroke'          => true,
				'stroke-width'    => true,
				'stroke-linecap'  => true,
				'stroke-linejoin' => true,
			),
			'polygon'  => array(
				'points'       => true,
				'fill'         => true,
				'stroke'       => true,
				'stroke-width' => true,
			),
			'ellipse'  => array(
				'cx'           => true,
				'cy'           => true,
				'rx'           => true,
				'ry'           => true,
				'fill'         => true,
				'stroke'       => true,
				'stroke-width' => true,
			),
			'title'    => array(),
			'desc'     => array(),
		);
	}
}
