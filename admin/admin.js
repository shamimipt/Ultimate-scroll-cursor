/* global jQuery, wp */
(function ($) {
	'use strict';

	$(function () {
		// Color pickers.
		if ($.fn.wpColorPicker) {
			$('.usc-color').wpColorPicker();
		}

		// Tabs.
		var $tabs = $('.usc-tab');
		var $panels = $('.usc-panel');

		function findTab(key) {
			return $tabs.filter(function () { return $(this).data('tab') === key; });
		}

		function findPanel(key) {
			return $panels.filter(function () { return $(this).data('panel') === key; });
		}

		function activate(key) {
			var $targetTab = findTab(key);
			if (!$targetTab.length) { return; }
			$tabs.removeClass('is-active').attr('aria-selected', 'false');
			$targetTab.addClass('is-active').attr('aria-selected', 'true');
			$panels.removeClass('is-active');
			findPanel(key).addClass('is-active');
			if (window.history && window.history.replaceState) {
				window.history.replaceState(null, '', '#' + key);
			}
		}

		$tabs.on('click', function () { activate($(this).data('tab')); });

		// Open tab from hash safely without selector interpolation.
		var hash = (window.location.hash || '').replace('#', '');
		if (hash && findTab(hash).length) {
			activate(hash);
		}

		// Radio card active state.
		$(document).on('change', '.usc-radio-card input[type=radio]', function () {
			var name = $(this).attr('name');
			$(this).closest('.usc-radio-cards').find('.usc-radio-card').removeClass('is-active');
			if (name) {
				$(this).closest('.usc-radio-card').addClass('is-active');
			}
		});

		// WP Media for logo.
		$('.usc-media-btn').on('click', function (e) {
			e.preventDefault();
			if (typeof wp === 'undefined' || !wp.media) { return; }
			var $row = $(this).closest('.usc-media');
			var frame = wp.media({ title: 'Select Logo', multiple: false, library: { type: 'image' } });
			frame.on('select', function () {
				var att = frame.state().get('selection').first().toJSON();
				$row.find('.usc-logo-input').val(att.url);
			});
			frame.open();
		});
	});
})(jQuery);
