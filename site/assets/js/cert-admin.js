// cert-admin.js — a small, self-contained lightbox for the certification
// content editor. Click a plot thumbnail (an element carrying data-full) to
// "explode" it to a full-size view in an overlay. Vanilla JS, no jQuery,
// CSP-safe (no inline handlers), scoped to the .cadmin area.
(function () {
	'use strict';

	function build() {
		var overlay = document.createElement('div');
		overlay.className = 'cadmin-lightbox';
		overlay.setAttribute('aria-hidden', 'true');
		overlay.innerHTML =
			'<button class="cadmin-lightbox__close" aria-label="Close">×</button>' +
			'<figure class="cadmin-lightbox__fig">' +
			'<img class="cadmin-lightbox__img" alt="">' +
			'<figcaption class="cadmin-lightbox__cap"></figcaption>' +
			'</figure>';
		document.body.appendChild(overlay);
		return overlay;
	}

	function init() {
		var thumbs = document.querySelectorAll('.cadmin [data-full]');
		if (!thumbs.length) {
			return;
		}

		var overlay = build();
		var img = overlay.querySelector('.cadmin-lightbox__img');
		var cap = overlay.querySelector('.cadmin-lightbox__cap');

		function open(full, caption) {
			img.src = full;
			cap.textContent = caption || '';
			overlay.classList.add('is-open');
			overlay.setAttribute('aria-hidden', 'false');
		}
		function close() {
			overlay.classList.remove('is-open');
			overlay.setAttribute('aria-hidden', 'true');
			img.src = '';
		}

		thumbs.forEach(function (t) {
			t.style.cursor = 'zoom-in';
			t.addEventListener('click', function () {
				open(t.getAttribute('data-full'), t.getAttribute('data-caption'));
			});
		});

		overlay.addEventListener('click', function (e) {
			// click anywhere outside the image (or the close button) dismisses
			if (e.target === overlay || e.target.classList.contains('cadmin-lightbox__close')) {
				close();
			}
		});
		document.addEventListener('keydown', function (e) {
			if (e.key === 'Escape' && overlay.classList.contains('is-open')) {
				close();
			}
		});
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', init);
	} else {
		init();
	}
})();
