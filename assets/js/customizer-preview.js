/**
 * Customizer Live Preview
 * Only loaded inside the Customizer preview iframe (see
 * customize_preview_init in inc/customizer.php). Updates the DOM
 * instantly when a 'postMessage' transport setting changes, instead
 * of forcing a full page reload for every keystroke.
 *
 * @package Minimal_Agency
 */

(function ({ customize }) {
    'use strict';

    customize('hero_title', (value) => {
        value.bind((newVal) => {
            const el = document.querySelector('.hero h1');
            if (el) el.textContent = newVal;
        });
    });

    customize('hero_subtitle', (value) => {
        value.bind((newVal) => {
            const el = document.querySelector('.hero p');
            if (el) el.textContent = newVal;
        });
    });

    customize('primary_color', (value) => {
        value.bind((newVal) => {
            document.documentElement.style.setProperty('--color-primary', newVal);
        });
    });

    customize('secondary_color', (value) => {
        value.bind((newVal) => {
            document.documentElement.style.setProperty('--color-secondary', newVal);
        });
    });

})(wp);
