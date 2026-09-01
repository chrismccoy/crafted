/**
 * Mobile navigation toggle
 */
(function () {
	'use strict';

	var toggle = document.getElementById('menu-toggle');
	if (!toggle) {
		return;
	}
	var menu = document.getElementById('mobile-menu');
	var iconOpen = document.getElementById('menu-icon-open');
	var iconClose = document.getElementById('menu-icon-close');

	function setOpen(open) {
		menu.classList.toggle('hidden', !open);
		toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
		toggle.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
		if (iconOpen) {
			iconOpen.classList.toggle('hidden', open);
		}
		if (iconClose) {
			iconClose.classList.toggle('hidden', !open);
		}
	}

	toggle.addEventListener('click', function () {
		var open = menu.classList.contains('hidden');
		setOpen(open);
	});

	document.addEventListener('keydown', function (event) {
		if (event.key === 'Escape' && !menu.classList.contains('hidden')) {
			setOpen(false);
			toggle.focus();
		}
	});
})();
