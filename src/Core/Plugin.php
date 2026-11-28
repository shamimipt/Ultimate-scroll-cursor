<?php

declare(strict_types=1);

namespace UltimateScrollCursor\Core;

use UltimateScrollCursor\Admin\SettingsPage;
use UltimateScrollCursor\Frontend\Frontend;
use UltimateScrollCursor\Settings\Options;

defined( 'ABSPATH' ) || exit;

/**
 * Main plugin composition root.
 */
final class Plugin {

	private bool $booted = false;

	public function __construct(
		public readonly string $pluginFile,
		public readonly string $pluginDir,
		public readonly string $pluginUrl,
		public readonly string $version,
	) {}

	public function boot(): void {
		if ( $this->booted ) {
			return;
		}
		$this->booted = true;

		load_plugin_textdomain(
			'ultimate-scroll-cursor',
			false,
			dirname( plugin_basename( $this->pluginFile ) ) . '/languages'
		);

		$options = new Options();

		( new Frontend( $options, $this->pluginUrl, $this->version ) )->register();

		if ( is_admin() ) {
			( new SettingsPage( $options, $this->pluginFile, $this->pluginUrl, $this->version ) )->register();
		}
	}
}
