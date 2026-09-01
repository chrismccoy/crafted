/**
 * TOC + scrollspy, and copy-link buttons.
 */
(function () {
	'use strict';

	function slugify(text) {
		return text.toLowerCase().trim().replace(/[^\w]+/g, '-').replace(/^-+|-+$/g, '');
	}

	function buildToc() {
		var content = document.getElementById('content');
		var panel = document.getElementById('crafted-toc');
		var list = document.getElementById('crafted-toc-list');
		if (!content || !panel || !list) {
			return;
		}
		var headings = Array.prototype.slice.call(content.querySelectorAll('h2'));
		if (headings.length < 2) {
			return;
		}

		var links = [];
		headings.forEach(function (heading) {
			if (!heading.id) {
				heading.id = slugify(heading.textContent) || ('section-' + links.length);
			}
			var link = document.createElement('a');
			link.href = '#' + heading.id;
			link.className = 'toc-link flex items-center gap-2 py-1 text-zinc-500 hover:text-zinc-900 transition';
			link.innerHTML = '<span class="toc-tick w-1.5 h-1.5 rounded-full bg-zinc-300 shrink-0"></span><span></span>';
			link.lastChild.textContent = heading.textContent;
			link.dataset.target = heading.id;
			list.appendChild(link);
			links.push(link);
		});

		panel.hidden = false;

		var byId = {};
		links.forEach(function (link) {
			byId[link.dataset.target] = link;
		});

		function setActive(id) {
			links.forEach(function (link) {
				link.classList.toggle('is-active', link.dataset.target === id);
			});
		}

		if (!('IntersectionObserver' in window)) {
			return;
		}
		var visible = {};
		var observer = new IntersectionObserver(function (entries) {
			entries.forEach(function (entry) {
				visible[entry.target.id] = entry.isIntersecting;
			});
			for (var i = 0; i < headings.length; i++) {
				if (visible[headings[i].id]) {
					setActive(headings[i].id);
					return;
				}
			}
		}, { rootMargin: '-88px 0px -70% 0px' });

		headings.forEach(function (heading) {
			observer.observe(heading);
		});
		setActive(headings[0].id);
	}

	function initCopy() {
		document.querySelectorAll('[data-copy]').forEach(function (button) {
			button.addEventListener('click', function () {
				var value = button.getAttribute('data-copy');
				var label = button.querySelector('.copy-label');
				var done = button.getAttribute('data-copied-label') || 'Copied';
				var original = label ? label.textContent : '';

				function feedback() {
					if (label) {
						label.textContent = done;
						setTimeout(function () {
							label.textContent = original;
						}, 1500);
					}
				}

				if (navigator.clipboard && navigator.clipboard.writeText) {
					navigator.clipboard.writeText(value).then(feedback).catch(function () {});
				}
			});
		});
	}

	document.addEventListener('DOMContentLoaded', function () {
		buildToc();
		initCopy();
	});
})();
