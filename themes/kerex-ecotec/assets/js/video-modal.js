(function () {
	'use strict';

	const modal = document.querySelector('.video-modal');
	const openers = document.querySelectorAll('[data-video-modal-open]');

	if (!modal || !openers.length) {
		return;
	}

	const iframe = modal.querySelector('iframe');
	const closeButton = modal.querySelector('.video-modal__close');
	const closers = modal.querySelectorAll('[data-video-modal-close]');
	let previousFocus = null;

	const closeModal = function () {
		modal.hidden = true;
		modal.setAttribute('aria-hidden', 'true');
		document.body.classList.remove('modal-open');
		iframe.removeAttribute('src');

		if (previousFocus) {
			previousFocus.focus();
		}
	};

	openers.forEach(function (opener) {
		opener.addEventListener('click', function () {
			previousFocus = opener;
			iframe.src = opener.dataset.videoSrc;
			modal.hidden = false;
			modal.setAttribute('aria-hidden', 'false');
			document.body.classList.add('modal-open');
			closeButton.focus();
		});
	});

	closers.forEach(function (closer) {
		closer.addEventListener('click', closeModal);
	});

	document.addEventListener('keydown', function (event) {
		if (event.key === 'Escape' && !modal.hidden) {
			closeModal();
		}
	});
}());
