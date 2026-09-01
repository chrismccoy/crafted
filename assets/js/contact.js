/**
 * Contact form AJAX submission using the REST route
 */
(function () {
	'use strict';

	var form = document.getElementById('crafted-contact-form');
	if (!form || typeof window.craftedContact === 'undefined' || typeof window.fetch === 'undefined') {
		return;
	}

	var status = document.getElementById('crafted-contact-status');
	var submit = form.querySelector('button[type="submit"]');

	function setStatus(message, isError) {
		if (!status) {
			return;
		}
		status.textContent = message;
		status.classList.toggle('text-red-600', !!isError);
		status.classList.toggle('text-emerald-600', !isError);
	}

	var nonce = craftedContact.nonce;

	function post(payload) {
		return fetch(craftedContact.endpoint, {
			method: 'POST',
			headers: {
				'Content-Type': 'application/json',
				'X-WP-Nonce': nonce
			},
			body: JSON.stringify(payload)
		}).then(function (response) {
			return response.json().then(function (body) {
				return { ok: response.ok, status: response.status, body: body };
			});
		});
	}

	function isStaleNonce(result) {
		var code = result.body && result.body.code;
		return result.status === 403 &&
			(code === 'crafted_bad_nonce' || code === 'rest_cookie_invalid_nonce');
	}

	function refreshNonce() {
		if (!craftedContact.nonceUrl) {
			return Promise.resolve(false);
		}
		return fetch(craftedContact.nonceUrl, { cache: 'no-store' })
			.then(function (response) {
				return response.ok ? response.json() : null;
			})
			.then(function (body) {
				if (body && body.nonce) {
					nonce = body.nonce;
					return true;
				}
				return false;
			})
			.catch(function () {
				return false;
			});
	}

	form.addEventListener('submit', function (event) {
		event.preventDefault();

		var data = {
			name: (form.querySelector('[name="name"]') || {}).value || '',
			email: (form.querySelector('[name="email"]') || {}).value || '',
			subject: (form.querySelector('[name="subject"]') || {}).value || '',
			message: (form.querySelector('[name="message"]') || {}).value || '',
			website: (form.querySelector('[name="website"]') || {}).value || '',
			topic: (form.querySelector('[name="topic"]:checked') || {}).value || ''
		};

		if (submit) {
			submit.disabled = true;
		}
		setStatus('Sending…', false);

		post(data)
			.then(function (result) {
				if (!isStaleNonce(result)) {
					return result;
				}
				return refreshNonce().then(function (refreshed) {
					return refreshed ? post(data) : result;
				});
			})
			.then(function (result) {
				if (result.ok) {
					form.reset();
					setStatus(result.body.message || 'Thanks — your message has been sent.', false);
				} else {
					setStatus((result.body && result.body.message) || 'Something went wrong. Please try again.', true);
				}
			})
			.catch(function () {
				setStatus('Network error. Please try again.', true);
			})
			.then(function () {
				if (submit) {
					submit.disabled = false;
				}
			});
	});
})();
