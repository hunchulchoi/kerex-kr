(function () {
	'use strict';

	const navigation = document.getElementById('site-navigation');

	if (!navigation) {
		return;
	}

	const toggle = navigation.querySelector('.menu-toggle');
	const menu = document.getElementById('primary-menu');

	if (!toggle || !menu) {
		return;
	}

	document.documentElement.classList.add('navigation-ready');

	const setMenuOpen = function (isOpen, restoreFocus) {
		toggle.setAttribute('aria-expanded', String(isOpen));
		navigation.classList.toggle('is-open', isOpen);

		if (!isOpen && restoreFocus) {
			toggle.focus();
		}
	};

	toggle.addEventListener('click', function () {
		setMenuOpen(toggle.getAttribute('aria-expanded') !== 'true', false);
	});

	menu.addEventListener('click', function (event) {
		if (event.target.closest('a')) {
			setMenuOpen(false, false);
		}
	});

	document.addEventListener('keydown', function (event) {
		if (event.key === 'Escape' && toggle.getAttribute('aria-expanded') === 'true') {
			setMenuOpen(false, true);
		}
	});
}());
