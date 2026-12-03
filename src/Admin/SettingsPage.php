<?php

declare(strict_types=1);

namespace UltimateScrollCursor\Admin;

use UltimateScrollCursor\Enums\CursorStyle;
use UltimateScrollCursor\Enums\PreloaderStyle;
use UltimateScrollCursor\Enums\ScrollEasing;
use UltimateScrollCursor\Enums\ScrollPosition;
use UltimateScrollCursor\Enums\ScrollShape;
use UltimateScrollCursor\Settings\Options;

defined( 'ABSPATH' ) || exit;

/**
 * Tabbed admin settings dashboard.
 */
final class SettingsPage {

	private const PAGE_SLUG = 'ultimate-scroll-cursor';

	public function __construct(
		private readonly Options $options,
		private readonly string $pluginFile,
		private readonly string $pluginUrl,
		private readonly string $version,
	) {}

	public function register(): void {
		add_action( 'admin_menu', $this->addMenu( ... ) );
		add_action( 'admin_init', $this->registerSettings( ... ) );
		add_action( 'admin_enqueue_scripts', $this->enqueueAssets( ... ) );
		add_filter(
			'plugin_action_links_' . plugin_basename( $this->pluginFile ),
			$this->addActionLinks( ... )
		);
	}

	/**
	 * @param array<int, string> $links
	 * @return array<int, string>
	 */
	public function addActionLinks( array $links ): array {
		$url          = admin_url( 'admin.php?page=' . self::PAGE_SLUG );
		$settingsLink = '<a href="' . esc_url( $url ) . '">' . esc_html__( 'Settings', 'ultimate-scroll-cursor' ) . '</a>';
		array_unshift( $links, $settingsLink );

		return $links;
	}

	public function addMenu(): void {
		add_menu_page(
			esc_html__( 'Ultimate Scroll & Cursor', 'ultimate-scroll-cursor' ),
			esc_html__( 'Scroll & Cursor', 'ultimate-scroll-cursor' ),
			'manage_options',
			self::PAGE_SLUG,
			$this->renderPage( ... ),
			'dashicons-arrow-up-alt',
			81
		);
	}

	public function registerSettings(): void {
		register_setting(
			Options::SETTINGS_GROUP,
			Options::OPTION_KEY,
			array(
				'type'              => 'array',
				'sanitize_callback' => $this->options->sanitize( ... ),
				'default'           => Options::defaults(),
			)
		);
	}

	public function enqueueAssets( string $hook ): void {
		if ( ! str_contains( $hook, self::PAGE_SLUG ) ) {
			return;
		}

		wp_enqueue_media();
		wp_enqueue_style( 'wp-color-picker' );
		wp_enqueue_script( 'wp-color-picker' );
		wp_enqueue_style( 'usc-admin', $this->pluginUrl . 'admin/admin.css', array( 'wp-color-picker' ), $this->version );
		wp_enqueue_script( 'usc-admin', $this->pluginUrl . 'admin/admin.js', array( 'jquery', 'wp-color-picker' ), $this->version, true );
	}

	private function fieldName( string $key ): string {
		return Options::OPTION_KEY . '[' . $key . ']';
	}

	private function fieldId( string $key ): string {
		return 'usc-' . str_replace( '_', '-', $key );
	}

	public function renderPage(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$o    = $this->options->all();
		$tabs = array(
			'stt'    => array( 'label' => __( 'Scroll to Top', 'ultimate-scroll-cursor' ), 'icon' => 'arrow-up-alt' ),
			'smooth' => array( 'label' => __( 'Smooth Scroll', 'ultimate-scroll-cursor' ), 'icon' => 'editor-justify' ),
			'cursor' => array( 'label' => __( 'Cursor', 'ultimate-scroll-cursor' ), 'icon' => 'marker' ),
			'pre'    => array( 'label' => __( 'Preloader', 'ultimate-scroll-cursor' ), 'icon' => 'update' ),
		);
		?>
		<div class="usc-app">
			<header class="usc-header">
				<div class="usc-header__brand">
					<div class="usc-logo" aria-hidden="true">
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 19V5"/><path d="m5 12 7-7 7 7"/></svg>
					</div>
					<div>
						<h1><?php esc_html_e( 'Ultimate Scroll & Cursor', 'ultimate-scroll-cursor' ); ?></h1>
						<p><?php esc_html_e( 'Scroll-to-top, smooth scroll, custom cursor & preloader — all in one place.', 'ultimate-scroll-cursor' ); ?></p>
					</div>
				</div>
				<div class="usc-header__meta">
					<span class="usc-pill">v<?php echo esc_html( $this->version ); ?></span>
				</div>
			</header>

			<form method="post" action="options.php" class="usc-form">
				<?php settings_fields( Options::SETTINGS_GROUP ); ?>

				<div class="usc-shell">
					<nav class="usc-tabs" role="tablist" aria-label="<?php esc_attr_e( 'Settings sections', 'ultimate-scroll-cursor' ); ?>">
						<?php $i = 0; foreach ( $tabs as $key => $tab ) : ?>
							<button type="button" class="usc-tab<?php echo 0 === $i ? ' is-active' : ''; ?>" data-tab="<?php echo esc_attr( $key ); ?>" role="tab" aria-selected="<?php echo 0 === $i ? 'true' : 'false'; ?>">
								<span class="dashicons dashicons-<?php echo esc_attr( $tab['icon'] ); ?>"></span>
								<span><?php echo esc_html( $tab['label'] ); ?></span>
							</button>
						<?php $i++; endforeach; ?>
					</nav>

					<div class="usc-panels">

						<!-- SCROLL TO TOP -->
						<section class="usc-panel is-active" data-panel="stt">
							<div class="usc-panel__head">
								<h2><?php esc_html_e( 'Scroll to Top Button', 'ultimate-scroll-cursor' ); ?></h2>
								<p><?php esc_html_e( 'A floating button that returns visitors to the top with a smooth animation.', 'ultimate-scroll-cursor' ); ?></p>
							</div>

							<div class="usc-card usc-card--toggle">
								<label class="usc-switch" for="<?php echo esc_attr( $this->fieldId( 'stt_enabled' ) ); ?>">
									<input id="<?php echo esc_attr( $this->fieldId( 'stt_enabled' ) ); ?>" type="checkbox" name="<?php echo esc_attr( $this->fieldName( 'stt_enabled' ) ); ?>" value="1" <?php checked( $o['stt_enabled'], 1 ); ?>>
									<span class="usc-switch__track"></span>
								</label>
								<div>
									<strong><?php esc_html_e( 'Enable scroll-to-top button', 'ultimate-scroll-cursor' ); ?></strong>
									<p><?php esc_html_e( 'Shows a floating button after the user scrolls a defined distance.', 'ultimate-scroll-cursor' ); ?></p>
								</div>
							</div>

							<div class="usc-grid">
								<div class="usc-field">
									<label for="<?php echo esc_attr( $this->fieldId( 'stt_threshold' ) ); ?>"><?php esc_html_e( 'Show after (px)', 'ultimate-scroll-cursor' ); ?></label>
									<input id="<?php echo esc_attr( $this->fieldId( 'stt_threshold' ) ); ?>" type="number" min="0" name="<?php echo esc_attr( $this->fieldName( 'stt_threshold' ) ); ?>" value="<?php echo esc_attr( (string) $o['stt_threshold'] ); ?>">
								</div>
								<div class="usc-field">
									<label for="<?php echo esc_attr( $this->fieldId( 'stt_duration' ) ); ?>"><?php esc_html_e( 'Scroll duration (ms)', 'ultimate-scroll-cursor' ); ?></label>
									<input id="<?php echo esc_attr( $this->fieldId( 'stt_duration' ) ); ?>" type="number" min="100" max="5000" name="<?php echo esc_attr( $this->fieldName( 'stt_duration' ) ); ?>" value="<?php echo esc_attr( (string) $o['stt_duration'] ); ?>">
								</div>
								<div class="usc-field">
									<label for="<?php echo esc_attr( $this->fieldId( 'stt_position' ) ); ?>"><?php esc_html_e( 'Position', 'ultimate-scroll-cursor' ); ?></label>
									<select id="<?php echo esc_attr( $this->fieldId( 'stt_position' ) ); ?>" name="<?php echo esc_attr( $this->fieldName( 'stt_position' ) ); ?>">
										<?php foreach ( ScrollPosition::cases() as $position ) : ?>
											<option value="<?php echo esc_attr( $position->value ); ?>" <?php selected( $o['stt_position'], $position->value ); ?>><?php echo esc_html( $position->label() ); ?></option>
										<?php endforeach; ?>
									</select>
								</div>
								<div class="usc-field">
									<label for="<?php echo esc_attr( $this->fieldId( 'stt_shape' ) ); ?>"><?php esc_html_e( 'Shape', 'ultimate-scroll-cursor' ); ?></label>
									<select id="<?php echo esc_attr( $this->fieldId( 'stt_shape' ) ); ?>" name="<?php echo esc_attr( $this->fieldName( 'stt_shape' ) ); ?>">
										<?php foreach ( ScrollShape::cases() as $shape ) : ?>
											<option value="<?php echo esc_attr( $shape->value ); ?>" <?php selected( $o['stt_shape'], $shape->value ); ?>><?php echo esc_html( $shape->label() ); ?></option>
										<?php endforeach; ?>
									</select>
								</div>
								<div class="usc-field">
									<label for="<?php echo esc_attr( $this->fieldId( 'stt_size' ) ); ?>"><?php esc_html_e( 'Size (px)', 'ultimate-scroll-cursor' ); ?></label>
									<input id="<?php echo esc_attr( $this->fieldId( 'stt_size' ) ); ?>" type="number" min="20" max="200" name="<?php echo esc_attr( $this->fieldName( 'stt_size' ) ); ?>" value="<?php echo esc_attr( (string) $o['stt_size'] ); ?>">
								</div>
								<div class="usc-field">
									<label for="<?php echo esc_attr( $this->fieldId( 'stt_bg_color' ) ); ?>"><?php esc_html_e( 'Background color', 'ultimate-scroll-cursor' ); ?></label>
									<input id="<?php echo esc_attr( $this->fieldId( 'stt_bg_color' ) ); ?>" type="text" class="usc-color" name="<?php echo esc_attr( $this->fieldName( 'stt_bg_color' ) ); ?>" value="<?php echo esc_attr( (string) $o['stt_bg_color'] ); ?>">
								</div>
								<div class="usc-field">
									<label for="<?php echo esc_attr( $this->fieldId( 'stt_icon_color' ) ); ?>"><?php esc_html_e( 'Icon color', 'ultimate-scroll-cursor' ); ?></label>
									<input id="<?php echo esc_attr( $this->fieldId( 'stt_icon_color' ) ); ?>" type="text" class="usc-color" name="<?php echo esc_attr( $this->fieldName( 'stt_icon_color' ) ); ?>" value="<?php echo esc_attr( (string) $o['stt_icon_color'] ); ?>">
								</div>
							</div>

							<div class="usc-field usc-field--full">
								<label for="<?php echo esc_attr( $this->fieldId( 'stt_svg' ) ); ?>"><?php esc_html_e( 'Custom SVG icon', 'ultimate-scroll-cursor' ); ?></label>
								<textarea id="<?php echo esc_attr( $this->fieldId( 'stt_svg' ) ); ?>" rows="5" class="code" name="<?php echo esc_attr( $this->fieldName( 'stt_svg' ) ); ?>"><?php echo esc_textarea( (string) $o['stt_svg'] ); ?></textarea>
								<p class="usc-help"><?php esc_html_e( 'Paste any SVG markup. Use currentColor for fill/stroke to inherit the icon color. Scripts and event handlers are stripped automatically.', 'ultimate-scroll-cursor' ); ?></p>
							</div>
						</section>

						<!-- SMOOTH SCROLL -->
						<section class="usc-panel" data-panel="smooth">
							<div class="usc-panel__head">
								<h2><?php esc_html_e( 'Smooth Scrolling', 'ultimate-scroll-cursor' ); ?></h2>
								<p><?php esc_html_e( 'Powered by Lenis. Disabled automatically when the visitor prefers reduced motion.', 'ultimate-scroll-cursor' ); ?></p>
							</div>

							<div class="usc-card usc-card--toggle">
								<label class="usc-switch" for="<?php echo esc_attr( $this->fieldId( 'smooth_enabled' ) ); ?>">
									<input id="<?php echo esc_attr( $this->fieldId( 'smooth_enabled' ) ); ?>" type="checkbox" name="<?php echo esc_attr( $this->fieldName( 'smooth_enabled' ) ); ?>" value="1" <?php checked( $o['smooth_enabled'], 1 ); ?>>
									<span class="usc-switch__track"></span>
								</label>
								<div>
									<strong><?php esc_html_e( 'Enable smooth scrolling site-wide', 'ultimate-scroll-cursor' ); ?></strong>
									<p><?php esc_html_e( 'Adds inertia to wheel scrolling for a more cinematic feel.', 'ultimate-scroll-cursor' ); ?></p>
								</div>
							</div>

							<div class="usc-grid">
								<div class="usc-field">
									<label for="<?php echo esc_attr( $this->fieldId( 'smooth_duration' ) ); ?>"><?php esc_html_e( 'Duration (seconds)', 'ultimate-scroll-cursor' ); ?></label>
									<input id="<?php echo esc_attr( $this->fieldId( 'smooth_duration' ) ); ?>" type="number" step="0.1" min="0.2" max="5" name="<?php echo esc_attr( $this->fieldName( 'smooth_duration' ) ); ?>" value="<?php echo esc_attr( (string) $o['smooth_duration'] ); ?>">
								</div>
								<div class="usc-field">
									<label for="<?php echo esc_attr( $this->fieldId( 'smooth_easing' ) ); ?>"><?php esc_html_e( 'Easing', 'ultimate-scroll-cursor' ); ?></label>
									<select id="<?php echo esc_attr( $this->fieldId( 'smooth_easing' ) ); ?>" name="<?php echo esc_attr( $this->fieldName( 'smooth_easing' ) ); ?>">
										<?php foreach ( ScrollEasing::cases() as $easing ) : ?>
											<option value="<?php echo esc_attr( $easing->value ); ?>" <?php selected( $o['smooth_easing'], $easing->value ); ?>><?php echo esc_html( $easing->label() ); ?></option>
										<?php endforeach; ?>
									</select>
								</div>
							</div>
						</section>

						<!-- CURSOR -->
						<section class="usc-panel" data-panel="cursor">
							<div class="usc-panel__head">
								<h2><?php esc_html_e( 'Ultimate Cursor', 'ultimate-scroll-cursor' ); ?></h2>
								<p><?php esc_html_e( 'A custom cursor that adapts to interactive elements. Touch devices are skipped automatically.', 'ultimate-scroll-cursor' ); ?></p>
							</div>

							<div class="usc-card usc-card--toggle">
								<label class="usc-switch" for="<?php echo esc_attr( $this->fieldId( 'cursor_enabled' ) ); ?>">
									<input id="<?php echo esc_attr( $this->fieldId( 'cursor_enabled' ) ); ?>" type="checkbox" name="<?php echo esc_attr( $this->fieldName( 'cursor_enabled' ) ); ?>" value="1" <?php checked( $o['cursor_enabled'], 1 ); ?>>
									<span class="usc-switch__track"></span>
								</label>
								<div>
									<strong><?php esc_html_e( 'Enable custom cursor', 'ultimate-scroll-cursor' ); ?></strong>
									<p><?php esc_html_e( 'Desktop visitors will see your custom cursor.', 'ultimate-scroll-cursor' ); ?></p>
								</div>
							</div>

							<div class="usc-radio-cards" role="radiogroup" aria-label="<?php esc_attr_e( 'Cursor style', 'ultimate-scroll-cursor' ); ?>">
								<?php foreach ( CursorStyle::cases() as $cursorStyle ) : ?>
									<label class="usc-radio-card<?php echo $o['cursor_style'] === $cursorStyle->value ? ' is-active' : ''; ?>">
										<input type="radio" name="<?php echo esc_attr( $this->fieldName( 'cursor_style' ) ); ?>" value="<?php echo esc_attr( $cursorStyle->value ); ?>" <?php checked( $o['cursor_style'], $cursorStyle->value ); ?>>
										<span class="usc-radio-card__preview usc-cursor-preview-<?php echo esc_attr( $cursorStyle->value ); ?>"></span>
										<span class="usc-radio-card__label"><?php echo esc_html( $cursorStyle->label() ); ?></span>
									</label>
								<?php endforeach; ?>
							</div>

							<div class="usc-grid">
								<div class="usc-field">
									<label for="<?php echo esc_attr( $this->fieldId( 'cursor_color' ) ); ?>"><?php esc_html_e( 'Color', 'ultimate-scroll-cursor' ); ?></label>
									<input id="<?php echo esc_attr( $this->fieldId( 'cursor_color' ) ); ?>" type="text" class="usc-color" name="<?php echo esc_attr( $this->fieldName( 'cursor_color' ) ); ?>" value="<?php echo esc_attr( (string) $o['cursor_color'] ); ?>">
								</div>
								<div class="usc-field">
									<label for="<?php echo esc_attr( $this->fieldId( 'cursor_size' ) ); ?>"><?php esc_html_e( 'Dot size (px)', 'ultimate-scroll-cursor' ); ?></label>
									<input id="<?php echo esc_attr( $this->fieldId( 'cursor_size' ) ); ?>" type="number" min="4" max="60" name="<?php echo esc_attr( $this->fieldName( 'cursor_size' ) ); ?>" value="<?php echo esc_attr( (string) $o['cursor_size'] ); ?>">
								</div>
								<div class="usc-field usc-field--full">
									<label class="usc-inline-check" for="<?php echo esc_attr( $this->fieldId( 'cursor_mix' ) ); ?>">
										<input id="<?php echo esc_attr( $this->fieldId( 'cursor_mix' ) ); ?>" type="checkbox" name="<?php echo esc_attr( $this->fieldName( 'cursor_mix' ) ); ?>" value="1" <?php checked( $o['cursor_mix'], 1 ); ?>>
										<?php esc_html_e( 'Use difference blend mode (recommended for dark/light pages)', 'ultimate-scroll-cursor' ); ?>
									</label>
								</div>
							</div>
						</section>

						<!-- PRELOADER -->
						<section class="usc-panel" data-panel="pre">
							<div class="usc-panel__head">
								<h2><?php esc_html_e( 'Page Preloader', 'ultimate-scroll-cursor' ); ?></h2>
								<p><?php esc_html_e( 'Show a stylish loading overlay while the page is loading.', 'ultimate-scroll-cursor' ); ?></p>
							</div>

							<div class="usc-card usc-card--toggle">
								<label class="usc-switch" for="<?php echo esc_attr( $this->fieldId( 'pre_enabled' ) ); ?>">
									<input id="<?php echo esc_attr( $this->fieldId( 'pre_enabled' ) ); ?>" type="checkbox" name="<?php echo esc_attr( $this->fieldName( 'pre_enabled' ) ); ?>" value="1" <?php checked( $o['pre_enabled'], 1 ); ?>>
									<span class="usc-switch__track"></span>
								</label>
								<div>
									<strong><?php esc_html_e( 'Enable preloader', 'ultimate-scroll-cursor' ); ?></strong>
									<p><?php esc_html_e( 'Hides until window.load fires, then fades out.', 'ultimate-scroll-cursor' ); ?></p>
								</div>
							</div>

							<div class="usc-radio-cards" role="radiogroup" aria-label="<?php esc_attr_e( 'Preloader style', 'ultimate-scroll-cursor' ); ?>">
								<?php foreach ( PreloaderStyle::cases() as $preStyle ) : ?>
									<label class="usc-radio-card<?php echo $o['pre_style'] === $preStyle->value ? ' is-active' : ''; ?>">
										<input type="radio" name="<?php echo esc_attr( $this->fieldName( 'pre_style' ) ); ?>" value="<?php echo esc_attr( $preStyle->value ); ?>" <?php checked( $o['pre_style'], $preStyle->value ); ?>>
										<span class="usc-radio-card__preview usc-pre-preview" data-pre="<?php echo esc_attr( $preStyle->value ); ?>">
											<?php echo $preStyle->adminPreviewMarkup(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
										</span>
										<span class="usc-radio-card__label"><?php echo esc_html( $preStyle->label() ); ?></span>
									</label>
								<?php endforeach; ?>
							</div>

							<div class="usc-grid">
								<div class="usc-field">
									<label for="<?php echo esc_attr( $this->fieldId( 'pre_bg_color' ) ); ?>"><?php esc_html_e( 'Background color', 'ultimate-scroll-cursor' ); ?></label>
									<input id="<?php echo esc_attr( $this->fieldId( 'pre_bg_color' ) ); ?>" type="text" class="usc-color" name="<?php echo esc_attr( $this->fieldName( 'pre_bg_color' ) ); ?>" value="<?php echo esc_attr( (string) $o['pre_bg_color'] ); ?>">
								</div>
								<div class="usc-field">
									<label for="<?php echo esc_attr( $this->fieldId( 'pre_color' ) ); ?>"><?php esc_html_e( 'Accent / spinner color', 'ultimate-scroll-cursor' ); ?></label>
									<input id="<?php echo esc_attr( $this->fieldId( 'pre_color' ) ); ?>" type="text" class="usc-color" name="<?php echo esc_attr( $this->fieldName( 'pre_color' ) ); ?>" value="<?php echo esc_attr( (string) $o['pre_color'] ); ?>">
								</div>
								<div class="usc-field">
									<label for="<?php echo esc_attr( $this->fieldId( 'pre_min_time' ) ); ?>"><?php esc_html_e( 'Minimum display (ms)', 'ultimate-scroll-cursor' ); ?></label>
									<input id="<?php echo esc_attr( $this->fieldId( 'pre_min_time' ) ); ?>" type="number" min="0" max="10000" name="<?php echo esc_attr( $this->fieldName( 'pre_min_time' ) ); ?>" value="<?php echo esc_attr( (string) $o['pre_min_time'] ); ?>">
								</div>
								<div class="usc-field">
									<label for="<?php echo esc_attr( $this->fieldId( 'pre_fade' ) ); ?>"><?php esc_html_e( 'Fade-out duration (ms)', 'ultimate-scroll-cursor' ); ?></label>
									<input id="<?php echo esc_attr( $this->fieldId( 'pre_fade' ) ); ?>" type="number" min="0" max="3000" name="<?php echo esc_attr( $this->fieldName( 'pre_fade' ) ); ?>" value="<?php echo esc_attr( (string) $o['pre_fade'] ); ?>">
								</div>
								<div class="usc-field">
									<label for="<?php echo esc_attr( $this->fieldId( 'pre_text' ) ); ?>"><?php esc_html_e( 'Optional label text', 'ultimate-scroll-cursor' ); ?></label>
									<input id="<?php echo esc_attr( $this->fieldId( 'pre_text' ) ); ?>" type="text" maxlength="<?php echo esc_attr( (string) Options::MAX_PRE_TEXT ); ?>" name="<?php echo esc_attr( $this->fieldName( 'pre_text' ) ); ?>" value="<?php echo esc_attr( (string) $o['pre_text'] ); ?>">
								</div>
								<div class="usc-field">
									<label for="<?php echo esc_attr( $this->fieldId( 'pre_logo_url' ) ); ?>"><?php esc_html_e( 'Logo URL (for "Custom Logo" style)', 'ultimate-scroll-cursor' ); ?></label>
									<div class="usc-media">
										<input id="<?php echo esc_attr( $this->fieldId( 'pre_logo_url' ) ); ?>" type="url" class="usc-logo-input" name="<?php echo esc_attr( $this->fieldName( 'pre_logo_url' ) ); ?>" value="<?php echo esc_attr( (string) $o['pre_logo_url'] ); ?>" placeholder="https://...">
										<button type="button" class="button usc-media-btn"><?php esc_html_e( 'Choose', 'ultimate-scroll-cursor' ); ?></button>
									</div>
								</div>
							</div>
						</section>

					</div>
				</div>

				<div class="usc-actions">
					<?php submit_button( __( 'Save Changes', 'ultimate-scroll-cursor' ), 'primary usc-save', 'submit', false ); ?>
					<span class="usc-actions__hint"><?php esc_html_e( 'Settings apply instantly on the front-end after saving.', 'ultimate-scroll-cursor' ); ?></span>
				</div>
			</form>
		</div>
		<?php
	}
}
