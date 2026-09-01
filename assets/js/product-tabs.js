/**
 * Product single tabs (Overview / Features / Changelog). Toggles panels,
 * updates aria-selected, and supports left/right arrow keys on the tablist.
 */
(function () {
	'use strict';

	var buttons = Array.prototype.slice.call(document.querySelectorAll('.tab-btn'));
	if (!buttons.length) {
		return;
	}

	function activate(button) {
		buttons.forEach(function (btn) {
			var selected = btn === button;
			btn.setAttribute('aria-selected', selected ? 'true' : 'false');
			btn.classList.toggle('border-zinc-900', selected);
			btn.classList.toggle('border-transparent', !selected);
			btn.classList.toggle('text-zinc-500', !selected);
			var panel = document.getElementById('tab-' + btn.getAttribute('data-tab'));
			if (panel) {
				panel.classList.toggle('hidden', !selected);
			}
		});
	}

	buttons.forEach(function (button, index) {
		button.addEventListener('click', function () {
			activate(button);
		});
		button.addEventListener('keydown', function (event) {
			var next;
			if (event.key === 'ArrowRight') {
				next = buttons[(index + 1) % buttons.length];
			} else if (event.key === 'ArrowLeft') {
				next = buttons[(index - 1 + buttons.length) % buttons.length];
			}
			if (next) {
				event.preventDefault();
				next.focus();
				activate(next);
			}
		});
	});
})();
