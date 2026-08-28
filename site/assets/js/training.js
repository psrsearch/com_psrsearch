// Certification (training) — reveal the JNAME field only when the member grades
// the candidate a pulsar. Ported from the Flask app's psc.js. Vanilla JS, no
// jQuery dependency, CSP-safe (no inline handlers).
(function () {
	'use strict';

	function init() {
		var jname = document.querySelector('.cert-jname');
		if (!jname) {
			return;
		}

		var radios = document.querySelectorAll('input[name="type"]');

		function sync() {
			var checked = document.querySelector('input[name="type"]:checked');
			jname.style.display = (checked && checked.value === 'pulsar') ? '' : 'none';
		}

		radios.forEach(function (r) {
			r.addEventListener('change', sync);
		});

		sync();
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', init);
	} else {
		init();
	}
})();
