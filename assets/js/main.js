/**
 * Minimal Agency — Main Front-End Script
 * Vanilla ES6, no jQuery / no build step required. Handles:
 *   1. Accessible mobile menu toggle
 *   2. Closing the mobile menu on outside click / Escape key
 *   3. Smooth-scroll for on-page anchor links (hero, CTA buttons)
 *
 * @package Minimal_Agency
 */

document.addEventListener('DOMContentLoaded', () => {

    /* ---------------------------------------------------------
     * 1. Mobile menu toggle
     * --------------------------------------------------------- */
    const menuToggle = document.querySelector('.menu-toggle');
    const primaryNav = document.querySelector('.primary-navigation');

    if (menuToggle && primaryNav) {
        menuToggle.addEventListener('click', () => {
            const isOpen = primaryNav.classList.toggle('is-open');
            menuToggle.setAttribute('aria-expanded', String(isOpen));
        });

        // Close menu when clicking outside of it.
        document.addEventListener('click', (event) => {
            const clickedInsideNav = primaryNav.contains(event.target) || menuToggle.contains(event.target);
            if (!clickedInsideNav && primaryNav.classList.contains('is-open')) {
                primaryNav.classList.remove('is-open');
                menuToggle.setAttribute('aria-expanded', 'false');
            }
        });

        // Close on Escape for keyboard users.
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && primaryNav.classList.contains('is-open')) {
                primaryNav.classList.remove('is-open');
                menuToggle.setAttribute('aria-expanded', 'false');
                menuToggle.focus();
            }
        });
    }

    /* ---------------------------------------------------------
     * 2. Smooth scroll for same-page anchor links
     * --------------------------------------------------------- */
    document.querySelectorAll('a[href^="#"]').forEach((link) => {
        link.addEventListener('click', (event) => {
            const targetId = link.getAttribute('href');
            if (targetId.length <= 1) return; // ignore bare "#" links

            const target = document.querySelector(targetId);
            if (target) {
                event.preventDefault();
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });

                // Close mobile menu after navigating, if open.
                if (primaryNav && primaryNav.classList.contains('is-open')) {
                    primaryNav.classList.remove('is-open');
                    menuToggle.setAttribute('aria-expanded', 'false');
                }
            }
        });
    });

    /* ---------------------------------------------------------
     * 3. Active nav link highlight based on current scroll section
     * --------------------------------------------------------- */
    const sections = document.querySelectorAll('main section[id]');
    const navLinks = document.querySelectorAll('.primary-navigation a[href*="#"]');

    if (sections.length && navLinks.length && 'IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    const id = entry.target.getAttribute('id');
                    navLinks.forEach((link) => {
                        link.parentElement.classList.toggle(
                            'current-menu-item',
                            link.getAttribute('href').endsWith('#' + id)
                        );
                    });
                }
            });
        }, { rootMargin: '-40% 0px -55% 0px' });

        sections.forEach((section) => observer.observe(section));
    }
});
