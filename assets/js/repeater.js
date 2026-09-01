/**
 * Repeatable metabox rows + media-library file picker.
 */
(function () {
	'use strict';

	function nextIndex(container) {
		var rows = container.querySelectorAll('.crafted-repeater-row');
		var max = -1;
		rows.forEach(function (row) {
			row.querySelectorAll('[name]').forEach(function (field) {
				var match = field.getAttribute('name').match(/\[(\d+)\]/);
				if (match) {
					max = Math.max(max, parseInt(match[1], 10));
				}
			});
		});
		return max + 1;
	}

	function initRepeaters() {
		document.querySelectorAll('.crafted-repeater').forEach(function (repeater) {
			var items = repeater.querySelector('.crafted-repeater-items');
			var tpl = repeater.querySelector('.crafted-repeater-tpl');
			var addBtn = repeater.querySelector('.crafted-repeater-add');

			if (addBtn && tpl && items) {
				addBtn.addEventListener('click', function () {
					var index = nextIndex(repeater);
					var html = tpl.textContent.replace(/__i__/g, index);
					var wrap = document.createElement('div');
					wrap.innerHTML = html.trim();
					items.appendChild(wrap.firstChild);
				});
			}

			repeater.addEventListener('click', function (event) {
				if (event.target.classList.contains('crafted-repeater-remove')) {
					var row = event.target.closest('.crafted-repeater-row');
					if (row) {
						row.parentNode.removeChild(row);
					}
				}
			});
		});
	}

	function initSortable() {
		if (typeof window.jQuery === 'undefined' || !window.jQuery.fn || !window.jQuery.fn.sortable) {
			return;
		}
		window.jQuery('.crafted-sortable').sortable({
			handle: '.crafted-repeater-handle',
			items: '> .crafted-repeater-row',
			placeholder: 'crafted-placeholder',
			forcePlaceholderSize: true,
			tolerance: 'pointer',
			start: function (event, ui) {
				ui.item.addClass('crafted-dragging');
				ui.placeholder.height(ui.item.outerHeight());
			},
			stop: function (event, ui) {
				ui.item.removeClass('crafted-dragging');
			}
		});
	}

	function initMediaPicker() {
		var pick = document.getElementById('crafted-filename-pick');
		var clear = document.getElementById('crafted-filename-clear');
		var input = document.getElementById('crafted_filename');
		var label = document.getElementById('crafted-filename-label');

		if (!pick || !input || typeof wp === 'undefined' || !wp.media) {
			return;
		}

		var frame;
		pick.addEventListener('click', function (event) {
			event.preventDefault();
			if (frame) {
				frame.open();
				return;
			}
			frame = wp.media({
				title: (window.craftedAdmin && craftedAdmin.chooseFile) || 'Choose file',
				button: { text: (window.craftedAdmin && craftedAdmin.useFile) || 'Use this file' },
				multiple: false
			});
			frame.on('select', function () {
				var attachment = frame.state().get('selection').first().toJSON();
				input.value = attachment.id;
				if (label) {
					label.textContent = attachment.filename || attachment.title;
				}
			});
			frame.open();
		});

		if (clear) {
			clear.addEventListener('click', function () {
				input.value = '';
				if (label) {
					label.textContent = (window.craftedAdmin && craftedAdmin.noFile) || 'No file selected.';
				}
			});
		}
	}

	document.addEventListener('DOMContentLoaded', function () {
		initRepeaters();
		initSortable();
		initMediaPicker();
	});
})();
