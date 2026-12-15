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
    const minInput = document.getElementById('minPriceInput');
    const maxInput = document.getElementById('maxPriceInput');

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
    slider.noUiSlider.on('set', (values) => {
        const minVal = String(Math.round(Number(values[0])));
        const maxVal = String(Math.round(Number(values[1])));

        if (minInput && maxInput) {
            minInput.value = minVal;
            maxInput.value = maxVal;

            minInput.dispatchEvent(new Event('change', { bubbles: true }));
            maxInput.dispatchEvent(new Event('change', { bubbles: true }));
        }
    });
});


document.querySelectorAll('.product-number').forEach(input => {
    input.value = 0;
    input.min = 0;
});

const menuQuantity = document.getElementById('menu-quantity');
const prixMenu= parseFloat(menuQuantity.dataset.price);
const totalPrice = document.getElementById('total-price');

if (menuQuantity && totalPrice) {
    menuQuantity.addEventListener('input', () => {
        totalPrice.textContent = menuQuantity.value * prixMenu + ' €';
    });
}


const deleteMenuElementButtons = document.querySelectorAll('.button-delete-menu-element');


deleteMenuElementButtons.forEach(button => {
    button.addEventListener('click', () => {
        button.closest('li').remove();
    });
});

const addMenuElementButtons = document.querySelectorAll('.button-add-menu-element');


addMenuElementButtons.forEach(button => {
    button.addEventListener('click', () => {
        const entry = button.nextElementSibling.value;
        const liste = button.nextElementSibling.nextElementSibling;
        const nouvelElement = document.createElement("li");

        nouvelElement.innerHTML = `
            <span>${entry}</span>
            <button type="button" class="button-update-menu-element">Modifier</button>
            <button type="button" class="button-delete-menu-element">Supprimer</button>`;
        liste.appendChild(nouvelElement);
        const deleteButton = nouvelElement.querySelector('.button-delete-menu-element');

        deleteButton.addEventListener('click', () => {
            nouvelElement.remove();
        });
        const updateButton = nouvelElement.querySelector('.button-update-menu-element');

        updateButton.addEventListener('click', () => {
            const span = nouvelElement.querySelector('span');

            const nouveauTexte = prompt(
                'Modifier le nom :',
                span.textContent
            );

            if (nouveauTexte) {
                span.textContent = nouveauTexte;
            }
        });
    });
});

const updateButtons = document.querySelectorAll('.button-update-menu-element');

updateButtons.forEach(button => {
    button.addEventListener('click', () => {

        const li = button.closest('li');
        const span = li.querySelector('span');

        const nouveauTexte = prompt(
            'Modifier le nom :',
            span.textContent
        );

        if (nouveauTexte) {
            span.textContent = nouveauTexte;
        }
    });
});

function checkCommande() {

    const nbMenus = parseInt(
        document.getElementById('menu-quantity').value
    ) || 0;

    let totalEntrees = 0;
    let totalPlats = 0;
    let totalDesserts = 0;

    document.querySelectorAll('.entree-quantity').forEach(input => {
        totalEntrees += parseInt(input.value) || 0;
    });

    document.querySelectorAll('.plat-quantity').forEach(input => {
        totalPlats += parseInt(input.value) || 0;
    });

    document.querySelectorAll('.dessert-quantity').forEach(input => {
        totalDesserts += parseInt(input.value) || 0;
    });

    return (
        totalEntrees === nbMenus &&
        totalPlats === nbMenus &&
        totalDesserts === nbMenus
    );
}

const form = document.getElementById('commande-form');

form.addEventListener('submit', (event) => {

    if (!checkCommande()) {

        event.preventDefault();

        alert(
            'Le nombre d’entrées, plats et desserts doit correspondre au nombre de menus.'
        );
    }

});

