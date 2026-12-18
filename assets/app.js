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

        slider.noUiSlider.on('set', (values) => {
            const minVal = String(Math.round(Number(values[0])));
            const maxVal = String(Math.round(Number(values[1])));

            if (minInput && maxInput) {
                minInput.value = minVal;
                maxInput.value = maxVal;

                minInput.dispatchEvent(new Event('change', {bubbles: true}));
                maxInput.dispatchEvent(new Event('change', {bubbles: true}));
            }
        });
    }
});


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

document.addEventListener('click', async (event) => {
    const updateBtn = event.target.closest('.button-update-menu-element');
    if (updateBtn) {
        const metId = updateBtn.dataset.metId;
        if (!metId) {
            console.error('data-met-id manquant sur ce bouton :', updateBtn);
            alert('ID du met introuvable.');
            return;
        }

        const container = updateBtn.closest('li') || updateBtn.closest('div');
        const span = container?.querySelector('.met-nom') || container?.querySelector('span');
        if (!span) return;

        const nouveauTexte = prompt('Modifier le nom :', span.textContent.trim());
        if (!nouveauTexte || nouveauTexte.trim() === '') return;

        const nomPropre = nouveauTexte.trim();
        const ancienNom = span.textContent;
        span.textContent = nomPropre;

        const form = document.getElementById('form-update-met');
        const formData = new FormData(form);
        formData.set('met_id', metId);
        formData.set('nom', nomPropre);

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            if (!response.ok) {
                const errText = await response.text();
                console.error('Erreur HTTP updateMet:', response.status, errText);
                span.textContent = ancienNom;
                alert(`Erreur ${response.status} lors de la modification en base.`);
            }
        } catch (error) {
            console.error('Erreur fetch updateMet:', error);
            span.textContent = ancienNom;
            alert('Erreur réseau lors de la modification.');
        }
    }
});

const updateButtonsTitle = document.querySelectorAll('.button-update-menu-title');

updateButtonsTitle.forEach(button => {
    button.addEventListener('click', () => {

        const h2 = button.previousElementSibling;
        const nouveauTexte = prompt(
            'Modifier le nom :',
            h2.textContent.trim()
        );

        if (nouveauTexte && nouveauTexte.trim() !== '') {

            document.getElementById('new-menu-title').value = nouveauTexte;

            document.getElementById('form-update-menu').requestSubmit();
        }
    });
});


