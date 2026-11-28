# Ultimate Scroll & Cursor

A lightweight WordPress plugin (`v1.0.0`) bundling four customizable front-end enhancements into a single tabbed admin dashboard under **Scroll & Cursor**.

## Features

* **Scroll-to-Top Button** — Floating button with customizable SVG icon (`currentColor` supported, sanitized via `wp_kses`), size (`20–200px`), shape (`Circle`, `Rounded`, `Square`), position (`Bottom Right`, `Bottom Left`, `Bottom Center`), scroll threshold, duration, and colors.
* **Smooth Scrolling** — Powered by [Lenis](https://github.com/darkroomengineering/lenis) (`1.1.13`, bundled locally with no CDN). Configurable duration (`0.2–5.0s`) and easing (`Expo`, `Sine`, `Quad`, `Cubic`, `Linear`). Automatically disabled when `prefers-reduced-motion: reduce` is active.
* **Ultimate Custom Cursor** — Desktop-only custom cursor (`Dot`, `Ring`, `Dot + Ring`, `Magnetic`, `Spotlight`) with configurable color, dot size (`4–60px`), and optional `mix-blend-mode: difference`. Automatically skipped on touch/coarse-pointer devices.
* **Page Preloader** — Early-rendered loading overlay with 8 built-in styles (`Spinner`, `Dots`, `Bars`, `Pulse`, `Progress`, `Ripple`, `Curtain`, `Custom Logo`), customizable colors, minimum display time, fade duration, optional label text, and WordPress Media Library logo picker. Includes `<noscript>` safety and a `wp_footer` fallback for classic themes without `wp_body_open()`.

Front-end CSS and JavaScript are skipped automatically when all four modules are disabled.

## Requirements

* **WordPress:** 5.8 or higher
* **PHP:** 8.1 or higher
* **License:** GPL-2.0-or-later

## Installation

1. Clone or copy the `ultimate-scroll-cursor` directory into `wp-content/plugins/`:
   ```bash
   git clone https://github.com/shamimipt/Ultimate-scroll-cursor.git wp-content/plugins/ultimate-scroll-cursor
   ```
2. *(Optional)* Generate an optimized Composer classmap:
   ```bash
   cd wp-content/plugins/ultimate-scroll-cursor
   composer dump-autoload -o
   ```
   > **Note:** Composer's `vendor/` directory is optional at runtime — if `vendor/autoload.php` is absent, the plugin automatically uses its built-in PSR-4 autoloader (`UltimateScrollCursor\Core\Autoloader`).
3. Activate **Ultimate Scroll & Cursor** in WordPress **Plugins**.
4. Configure features under **Scroll & Cursor** in the WordPress admin sidebar.

## Architecture

The plugin uses `UltimateScrollCursor\` PSR-4 namespaces, strict typing (`declare(strict_types=1)`), backed enums, and constructor dependency injection:

```text
ultimate-scroll-cursor/
├── ultimate-scroll-cursor.php   # Plugin bootstrap & PHP version guard
├── uninstall.php                # Removes usc_settings option on uninstall
├── composer.json                # PSR-4 autoload config (UltimateScrollCursor\ -> src/)
├── readme.txt                   # WordPress.org plugin readme
├── admin/
│   ├── admin.css                # Admin dashboard styles
│   └── admin.js                 # Tabs, color pickers & media picker
├── assets/
│   ├── css/frontend.css         # Scroll-to-top, cursor & preloader styles
│   └── js/
│       ├── frontend.js          # Lenis, scroll-to-top, cursor & preloader logic
│       └── lenis.min.js         # Bundled Lenis 1.1.13
└── src/
    ├── Admin/SettingsPage.php   # Admin menu, Settings API registration & UI
    ├── Core/
    │   ├── Activator.php        # Seeds default options on activation
    │   ├── Autoloader.php       # Built-in PSR-4 autoloader fallback
    │   └── Plugin.php           # Composition root
    ├── Enums/
    │   ├── CursorStyle.php
    │   ├── PreloaderStyle.php
    │   ├── ScrollEasing.php
    │   ├── ScrollPosition.php
    │   └── ScrollShape.php
    ├── Frontend/Frontend.php    # Conditional asset enqueueing & front-end output
    ├── Security/SvgSanitizer.php# Strict SVG tag/attribute allowlist & XSS filter
    └── Settings/Options.php     # Option defaults, retrieval & sanitization
```

## Credits

* **Lenis** — MIT License — https://github.com/darkroomengineering/lenis
