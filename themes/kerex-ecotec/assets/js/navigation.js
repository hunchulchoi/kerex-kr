(function () {
	'use strict';

	const navigation = document.getElementById('site-navigation');

	if (!navigation) {
		return;
	}

	const toggle = navigation.querySelector('.menu-toggle');
	const menu = document.getElementById('primary-menu');
	const desktopMenu = window.matchMedia('(min-width: 64rem)');
	const dropdowns = [...navigation.querySelectorAll('.official-primary-menu details')];

	if (!toggle || !menu) {
		return;
	}

	document.documentElement.classList.add('navigation-ready');

	const closeDropdowns = function (exception) {
		dropdowns.forEach(function (dropdown) {
			if (dropdown !== exception) {
				dropdown.open = false;
			}
		});
	};

	dropdowns.forEach(function (dropdown) {
		dropdown.addEventListener('mouseenter', function () {
			if (desktopMenu.matches) {
				closeDropdowns(dropdown);
				dropdown.open = true;
			}
		});

		dropdown.addEventListener('mouseleave', function () {
			if (desktopMenu.matches) {
				dropdown.open = false;
			}
		});

		dropdown.addEventListener('focusin', function () {
			if (desktopMenu.matches) {
				closeDropdowns(dropdown);
				dropdown.open = true;
			}
		});

		dropdown.addEventListener('focusout', function (event) {
			if (desktopMenu.matches && !dropdown.contains(event.relatedTarget)) {
				dropdown.open = false;
			}
		});
	});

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
		if (event.key === 'Escape' && desktopMenu.matches) {
			const openDropdown = navigation.querySelector('.official-primary-menu details[open]');
			if (openDropdown) {
				openDropdown.open = false;
				openDropdown.querySelector('summary').focus();
			}
		}

		if (event.key === 'Escape' && toggle.getAttribute('aria-expanded') === 'true') {
			setMenuOpen(false, true);
		}
	});
}());
