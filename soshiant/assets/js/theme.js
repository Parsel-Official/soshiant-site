/**
 * Soshiant Theme — theme.js
 * منوی موبایل، هدر چسبان و جزئیات تعاملی
 */
(function () {
	'use strict';

	document.addEventListener('DOMContentLoaded', function () {
		var burger = document.getElementById('so-burger');
		var mobileMenu = document.getElementById('so-mobile-menu');
		var navbar = document.getElementById('so-navbar');

		/* منوی موبایل */
		if (burger && mobileMenu) {
			burger.addEventListener('click', function () {
				var open = mobileMenu.classList.toggle('is-open');
				burger.classList.toggle('is-open', open);
				burger.setAttribute('aria-expanded', open ? 'true' : 'false');
				mobileMenu.hidden = false;
			});

			mobileMenu.querySelectorAll('a').forEach(function (link) {
				link.addEventListener('click', function () {
					mobileMenu.classList.remove('is-open');
					burger.classList.remove('is-open');
					burger.setAttribute('aria-expanded', 'false');
				});
			});

			document.addEventListener('keydown', function (e) {
				if (e.key === 'Escape' && mobileMenu.classList.contains('is-open')) {
					mobileMenu.classList.remove('is-open');
					burger.classList.remove('is-open');
					burger.setAttribute('aria-expanded', 'false');
					burger.focus();
				}
			});
		}

		/* سایه هدر پس از اسکرول */
		var onScroll = function () {
			if (!navbar) return;
			if (window.scrollY > 10) {
				navbar.classList.add('is-scrolled');
			} else {
				navbar.classList.remove('is-scrolled');
			}
		};
		window.addEventListener('scroll', onScroll, { passive: true });
		onScroll();

		/* بستن زیرمنو با کلیک بیرون (موبایل) */
		document.addEventListener('click', function (e) {
			if (
				mobileMenu &&
				mobileMenu.classList.contains('is-open') &&
				!mobileMenu.contains(e.target) &&
				!burger.contains(e.target)
			) {
				mobileMenu.classList.remove('is-open');
				burger.classList.remove('is-open');
				burger.setAttribute('aria-expanded', 'false');
			}
		});
	});
})();
