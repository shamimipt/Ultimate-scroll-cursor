=== Ultimate Scroll & Cursor ===
Contributors: yourname
Tags: scroll to top, smooth scroll, lenis, cursor, custom cursor, preloader
Requires at least: 5.8
Tested up to: 6.6
Requires PHP: 8.1
Stable tag: 1.2.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Customizable scroll-to-top button (SVG), smooth scrolling powered by Lenis, an ultimate custom cursor, and a page preloader — all from one admin page.

== Description ==

Ultimate Scroll & Cursor bundles four commonly requested front-end enhancements into a single, lightweight plugin:

* **Scroll-to-Top** — Floating button with a customizable SVG icon, colors, size, position, and visibility threshold. Smooth animated scroll.
* **Smooth Scrolling** — Powered by the popular [Lenis](https://github.com/darkroomengineering/lenis) library (bundled locally, no CDN). Tunable duration and easing; auto-disabled when the visitor prefers reduced motion.
* **Ultimate Cursor** — Replaces the system cursor with a custom dot + ring follower. Multiple styles (Dot, Ring, Dot + Ring, Magnetic, Spotlight). Auto-disabled on touch devices.
* **Page Preloader** — Customizable loading overlay with 8 built-in styles (Spinner, Dots, Bars, Pulse, Progress, Ripple, Curtain Reveal, Custom Logo), colors, label text, and timing controls.

All features can be toggled independently from a single settings page under **Scroll & Cursor** in the WordPress admin sidebar.

== Installation ==

1. Upload the `ultimate-scroll-cursor` folder to `/wp-content/plugins/`.
2. Activate the plugin through the **Plugins** menu in WordPress.
3. Go to **Scroll & Cursor** in the admin menu to configure.

== Frequently Asked Questions ==

= Does this work with any theme? =
Yes. The plugin uses standard `wp_enqueue_scripts`, `wp_body_open` (with a footer fallback for classic themes), and `wp_footer`.

= Will smooth scroll break anchor links? =
No. Lenis is initialized with anchor-link handling. We also respect `prefers-reduced-motion`.

= Is the cursor shown on mobile? =
No. It is automatically disabled for touch / coarse pointer devices.

== Changelog ==

= 1.2.0 =
* Modernized codebase to PHP 8.1+ with `UltimateScrollCursor\` namespaces, backed enums, strict typing, and PSR-4 autoloading (Composer + built-in fallback).
* Skipped loading front-end CSS/JS when all features are disabled.
* Fixed zero-value settings (`stt_threshold`, `pre_fade`), cursor hover scaling, magnetic pull behavior, curtain preloader transparency, and classic theme preloader fallback.

= 1.1.0 =
* Added Page Preloader module with 8 visual styles and WordPress Media Library logo picker.

= 1.0.0 =
* Initial release.

== Upgrade Notice ==

= 1.2.0 =
Requires PHP 8.1+. Introduces PSR-4 namespaced architecture and front-end bug fixes.

== Credits ==

* Lenis — MIT License — https://github.com/darkroomengineering/lenis
