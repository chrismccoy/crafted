/**
 * Downloads page category filter.
 */
(function () {
	'use strict';

	var chips = document.querySelectorAll('.dl-chip');
	var groups = document.querySelectorAll('[data-download-group]');
	if (!chips.length || !groups.length) {
		return;
	}

	function apply(filter) {
		chips.forEach(function (chip) {
			chip.classList.toggle('chip-active', chip.getAttribute('data-filter') === filter);
		});
		groups.forEach(function (group) {
			var show = filter === 'all' || group.getAttribute('data-download-group') === filter;
			group.classList.toggle('hidden', !show);
		});
	}

	chips.forEach(function (chip) {
		chip.addEventListener('click', function () {
			apply(this.getAttribute('data-filter'));
		});
	});
})();
