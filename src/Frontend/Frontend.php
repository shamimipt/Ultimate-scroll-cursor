<?php

declare(strict_types=1);

namespace UltimateScrollCursor\Frontend;

use UltimateScrollCursor\Enums\PreloaderStyle;
use UltimateScrollCursor\Enums\ScrollPosition;
use UltimateScrollCursor\Enums\ScrollShape;
use UltimateScrollCursor\Security\SvgSanitizer;
use UltimateScrollCursor\Settings\Options;

defined( 'ABSPATH' ) || exit;

/**
 * Handles front-end asset loading, inline CSS variables, and HTML output.
 */
final class Frontend {

	private const LENIS_VERSION = '1.1.13';

	private bool $preloaderRendered = false;

	public function __construct(
		private readonly Options $options,
		private readonly string $pluginUrl,
		private readonly string $version,
	) {}

	public function register(): void {
		add_action( 'wp_enqueue_scripts', $this->enqueue( ... ) );
		add_action( 'wp_head', $this->renderHeadPreloaderStyle( ... ), 1 );
		add_action( 'wp_body_open', $this->renderPreloader( ... ), 0 );
		add_action( 'wp_footer', $this->renderFooterFallbackPreloader( ... ), 0 );
		add_action( 'wp_footer', $this->render( ... ) );
	}

	public function enqueue(): void {
		if ( is_admin() || ! $this->options->anyFrontendFeatureEnabled() ) {
			return;
		}

		$opts          = $this->options->all();
		$smoothEnabled = ! empty( $opts['smooth_enabled'] );

		wp_enqueue_style(
			'usc-frontend',
			$this->pluginUrl . 'assets/css/frontend.css',
			array(),
			$this->version
		);

		if ( $smoothEnabled ) {
			wp_enqueue_script(
				'usc-lenis',
				$this->pluginUrl . 'assets/js/lenis.min.js',
				array(),
				self::LENIS_VERSION,
				array(
					'in_footer' => true,
					'strategy'  => 'defer',
				)
			);
		}

		wp_enqueue_script(
			'usc-frontend',
			$this->pluginUrl . 'assets/js/frontend.js',
			$smoothEnabled ? array( 'usc-lenis' ) : array(),
			$this->version,
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);

		wp_localize_script(
			'usc-frontend',
			'USC_Settings',
			array(
				'stt'    => array(
					'enabled'   => ! empty( $opts['stt_enabled'] ),
					'threshold' => (int) $opts['stt_threshold'],
					'duration'  => (int) $opts['stt_duration'],
				),
				'smooth' => array(
					'enabled'  => $smoothEnabled,
					'duration' => (float) $opts['smooth_duration'],
					'easing'   => sanitize_key( (string) $opts['smooth_easing'] ),
				),
				'cursor' => array(
					'enabled' => ! empty( $opts['cursor_enabled'] ),
					'style'   => sanitize_key( (string) $opts['cursor_style'] ),
					'mix'     => ! empty( $opts['cursor_mix'] ),
				),
				'pre'    => array(
					'enabled' => ! empty( $opts['pre_enabled'] ),
					'style'   => sanitize_key( (string) $opts['pre_style'] ),
					'minTime' => (int) $opts['pre_min_time'],
					'fade'    => (int) $opts['pre_fade'],
				),
			)
		);

		wp_add_inline_style( 'usc-frontend', $this->buildInlineCss( $opts ) );
	}

	/**
	 * Print early preloader styles in <head> to prevent flash of unstyled content.
	 */
	public function renderHeadPreloaderStyle(): void {
		$opts = $this->options->all();
		if ( empty( $opts['pre_enabled'] ) ) {
			return;
		}

		$style = PreloaderStyle::tryFrom( (string) $opts['pre_style'] ) ?? PreloaderStyle::Spinner;
		$bg    = PreloaderStyle::Curtain === $style
			? 'transparent'
			: Options::sanitizeHexColor( (string) $opts['pre_bg_color'], '#0f0f10' );

		echo '<style id="usc-pre-early">'
			. 'html.usc-loading{overflow:hidden!important}'
			. 'html.usc-loading body>*:not(#usc-preloader){visibility:hidden!important}'
			. '#usc-preloader{position:fixed;inset:0;z-index:2147483600;background:' . esc_attr( $bg ) . ';display:flex;align-items:center;justify-content:center}'
			. '</style>';
		echo '<script id="usc-pre-html-class">document.documentElement.classList.add(\'usc-loading\');</script>';
		echo '<noscript><style>html.usc-loading{overflow:auto!important}html.usc-loading body>*:not(#usc-preloader){visibility:visible!important}#usc-preloader{display:none!important}</style></noscript>';
	}

	public function renderPreloader(): void {
		if ( $this->preloaderRendered ) {
			return;
		}

		$opts = $this->options->all();
		if ( empty( $opts['pre_enabled'] ) ) {
			return;
		}

		$this->preloaderRendered = true;

		$style = PreloaderStyle::tryFrom( (string) $opts['pre_style'] ) ?? PreloaderStyle::Spinner;
		$inner = $style->frontendMarkup( (string) $opts['pre_logo_url'] );
		$text  = '' !== (string) $opts['pre_text']
			? '<span class="usc-pre__text">' . esc_html( (string) $opts['pre_text'] ) . '</span>'
			: '';

		printf(
			'<div id="usc-preloader" class="usc-pre usc-pre--%1$s" role="status" aria-live="polite" aria-label="%2$s"><div class="usc-pre__inner">%3$s%4$s</div></div>',
			esc_attr( $style->value ),
			esc_attr__( 'Loading', 'ultimate-scroll-cursor' ),
			$inner, // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- composed of escaped markup from PreloaderStyle.
			$text   // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped with esc_html().
		);
	}

	/**
	 * Fallback for classic themes that do not call wp_body_open().
	 */
	public function renderFooterFallbackPreloader(): void {
		if ( ! $this->preloaderRendered && 0 === did_action( 'wp_body_open' ) ) {
			$this->renderPreloader();
		}
	}

	public function render(): void {
		$opts = $this->options->all();

		if ( ! empty( $opts['stt_enabled'] ) ) {
			printf(
				'<button type="button" class="usc-stt" aria-label="%1$s">%2$s</button>',
				esc_attr__( 'Scroll to top', 'ultimate-scroll-cursor' ),
				wp_kses( (string) $opts['stt_svg'], SvgSanitizer::allowedTags() )
			);
		}

		if ( ! empty( $opts['cursor_enabled'] ) ) {
			echo '<div class="usc-cursor" aria-hidden="true"></div><div class="usc-cursor-ring" aria-hidden="true"></div>';
		}
	}

	/**
	 * @param array<string, mixed> $opts
	 */
	private function buildInlineCss( array $opts ): string {
		$shape    = ScrollShape::tryFrom( (string) $opts['stt_shape'] ) ?? ScrollShape::Circle;
		$position = ScrollPosition::tryFrom( (string) $opts['stt_position'] ) ?? ScrollPosition::BottomRight;

		$css  = ':root{';
		$css .= '--usc-stt-bg:' . esc_attr( (string) $opts['stt_bg_color'] ) . ';';
		$css .= '--usc-stt-color:' . esc_attr( (string) $opts['stt_icon_color'] ) . ';';
		$css .= '--usc-stt-size:' . (int) $opts['stt_size'] . 'px;';
		$css .= '--usc-stt-radius:' . $shape->borderRadius() . ';';
		$css .= '--usc-cursor-color:' . esc_attr( (string) $opts['cursor_color'] ) . ';';
		$css .= '--usc-cursor-size:' . (int) $opts['cursor_size'] . 'px;';
		$css .= '--usc-pre-bg:' . esc_attr( (string) $opts['pre_bg_color'] ) . ';';
		$css .= '--usc-pre-color:' . esc_attr( (string) $opts['pre_color'] ) . ';';
		$css .= '--usc-pre-fade:' . (int) $opts['pre_fade'] . 'ms;';
		$css .= '}';
		$css .= '.usc-stt{' . $position->inlineCss() . 'bottom:24px;}';

		if ( ScrollPosition::BottomCenter === $position ) {
			$css .= '.usc-stt.is-visible{transform:translateX(-50%) translateY(0)!important;}';
		}

		if ( ! empty( $opts['cursor_mix'] ) ) {
			$css .= '.usc-cursor,.usc-cursor-ring{mix-blend-mode:difference;}';
		}

		return $css;
	}
}
