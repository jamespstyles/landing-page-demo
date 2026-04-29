import '../css/frontend.css';

const getFirstFocusableElement = () => document.querySelector(
	'a[href], button:not([disabled]), input:not([disabled]):not([type="hidden"]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])'
);

const backToTopLinks = document.querySelectorAll('.js-back-to-top');

backToTopLinks.forEach((link) => {
	link.addEventListener('click', (event) => {
		event.preventDefault();

		window.scrollTo({
			top: 0,
			behavior: 'smooth',
		});

		const firstFocusableElement = getFirstFocusableElement();

		if (firstFocusableElement) {
			firstFocusableElement.focus({ preventScroll: true });
		}
	});
});
