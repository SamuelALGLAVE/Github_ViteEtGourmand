import './stimulus_bootstrap.js';
/*
 * Welcome to your app's main JavaScript file!
 *
 * This file will be included onto the page via the importmap() Twig function,
 * which should already be in your base.html.twig.
 */
import 'bootstrap';
import 'bootstrap/dist/css/bootstrap.min.css';
import './styles/app.scss';
import 'nouislider/dist/nouislider.min.css';

import noUiSlider from 'nouislider';
console.log('This log comes from assets/app.js - welcome to AssetMapper! 🎉');

document.addEventListener('DOMContentLoaded', () => {
    const slider = document.getElementById('slider');

    if (slider) {
        noUiSlider.create(slider, {
            start: [25, 75],
            connect: true,
            tooltips: true,
            step: 1,
            range: {
                min: 0,
                max: 100
            }
        });
    }
});





document.querySelectorAll('.product-number').forEach(input => {
    input.value = 0;
    input.min = 0;
});

const menuQuantity = document.getElementById('menu-quantity');
const totalPrice = document.getElementById('total-price');

menuQuantity.addEventListener('input', () => {
    totalPrice.textContent = menuQuantity.value * 20 + ' €';
});

