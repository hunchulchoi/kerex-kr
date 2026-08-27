(function () {
	'use strict';

	const buttons = document.querySelectorAll('.product-filter[data-filter]');
	const cards = document.querySelectorAll('.equipment-card[data-family]');
	const status = document.getElementById('filter-status');
	const allowedFamilies = new Set(Array.from(buttons, function (button) {
		return button.dataset.filter;
	}));

	if (!buttons.length || !cards.length || !status) {
		return;
	}

	const applyFilter = function (family) {
		let visibleCount = 0;

		cards.forEach(function (card) {
			const isVisible = family === 'all' || card.dataset.family === family;

			card.hidden = !isVisible;

			if (isVisible) {
				visibleCount += 1;
			}
		});

		buttons.forEach(function (button) {
			button.setAttribute('aria-pressed', String(button.dataset.filter === family));
		});

		status.textContent = '장비 ' + visibleCount + '대가 표시되었습니다.';
	};

	buttons.forEach(function (button) {
		button.addEventListener('click', function () {
			applyFilter(button.dataset.filter);
		});
	});

	const requestedFamily = new URLSearchParams(window.location.search).get('family');

	if (requestedFamily && allowedFamilies.has(requestedFamily)) {
		applyFilter(requestedFamily);
	}
}());
