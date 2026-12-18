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


document.addEventListener('click', async (event) => {
    const deleteBtn = event.target.closest('.button-delete-menu-element');
    if (!deleteBtn) return;

    const metId = deleteBtn.dataset.metId;
    const li = deleteBtn.closest('li');

    const choix = prompt(
        'Que veux-tu faire ?\n' +
        '1 - Retirer uniquement de ce menu\n' +
        '2 - Supprimer définitivement de la base de données',
        '1'
    );

    if (choix !== '1' && choix !== '2') {
        return; // Annulé ou choix non valide
    }

    const mode = choix === '2' ? 'delete' : 'detach';
    const url = mode === 'delete'
        ? deleteBtn.dataset.deleteUrl
        : deleteBtn.dataset.detachUrl;

    // Si l'élément n'a pas encore d'ID/URL (cas d'un ajout non enregistré), on le retire juste du DOM
    if (!metId || !url) {
        if (li) li.remove();
        return;
    }

    const formData = new FormData();
    formData.set('met_id', metId);

    try {
        const response = await fetch(url, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        });

        if (!response.ok) {
            const errText = await response.text();
            console.error('Erreur HTTP suppression/retrait:', response.status, errText);
            alert(`Erreur ${response.status} lors de l'opération.`);
            return;
        }

        // Suppression visuelle sur la page uniquement si la requête a réussi
        if (li) {
            li.remove();
        }
    } catch (error) {
        console.error('Erreur réseau suppression/retrait:', error);
        alert("Erreur réseau lors de l'opération.");
    }
});

const addMenuElementButtons = document.querySelectorAll('.button-add-menu-element');

addMenuElementButtons.forEach(button => {
    button.addEventListener('click', async () => {
        const input = button.nextElementSibling;
        const entry = input.value.trim();
        if (!entry) return;

        const liste = input.nextElementSibling;
        const nouvelElement = document.createElement("li");

        nouvelElement.innerHTML = `
            <span>${entry}</span>
            <button type="button" class="button-update-menu-element">Modifier</button>
            <button type="button" class="button-delete-menu-element">Supprimer</button>`;
        liste.appendChild(nouvelElement);

        const span = nouvelElement.querySelector('span');
        const deleteButton = nouvelElement.querySelector('.button-delete-menu-element');
        const updateButton = nouvelElement.querySelector('.button-update-menu-element');

        deleteButton.addEventListener('click', () => {
            nouvelElement.remove();
        });

        updateButton.addEventListener('click', () => {
            const nouveauTexte = prompt(
                'Modifier le nom :',
                span.textContent
            );

            if (nouveauTexte) {
                span.textContent = nouveauTexte;
            }
        });

        const form = document.getElementById('form-add-met');
        const formData = new FormData(form);
        formData.set('nom', entry);
        if (button.dataset.metType) {
            formData.set('type', button.dataset.metType);
        }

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
                console.error('Erreur HTTP addMet:', response.status, errText);
                alert(`Erreur ${response.status} lors de l'ajout en base.`);
                return;
            }

            const data = await response.json();
            if (data.met_id) {
                updateButton.dataset.metId = data.met_id;
                deleteButton.dataset.metId = data.met_id;
            }
            input.value = '';
        } catch (error) {
            console.error('Erreur fetch addMet:', error);
            alert("Erreur réseau lors de l'ajout.");
        }
    });
});

document.addEventListener('click', async (event) => {
    const updateBtn = event.target.closest('.button-update-menu-element');
    if (!updateBtn) return;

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

        const data = await response.json().catch(() => ({}));

        if (!response.ok) {
            console.error('Erreur HTTP updateMet:', response.status, data);
            span.textContent = ancienNom;
            alert(data.error || `Erreur ${response.status} lors de la modification en base.`);
        }
    } catch (error) {
        console.error('Erreur fetch updateMet:', error);
        span.textContent = ancienNom;
        alert('Erreur réseau lors de la modification.');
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


document.querySelectorAll('.button-link-existing-met').forEach(button => {
    button.addEventListener('click', async () => {
        const select = button.previousElementSibling;
        const metId = select ? select.value : '';
        if (!metId) return;

        const form = document.getElementById('form-add-met');
        const attachUrl = form.action.replace('/met/add', '/met/attach');
        const formData = new FormData();
        formData.set('met_id', metId);

        try {
            const response = await fetch(attachUrl, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            const data = await response.json().catch(() => ({}));
            console.log('Réponse attachMet:', response.status, data);

            if (!response.ok) {
                alert(data.error || `Erreur ${response.status} lors de l'ajout.`);
                return;
            }

            // Trouver le bon <ul> même s'il y a un <input> entre le bouton et la liste
            let sibling = button.nextElementSibling;
            while (sibling && sibling.tagName !== 'UL') {
                sibling = sibling.nextElementSibling;
            }

            if (sibling && sibling.tagName === 'UL') {
                const firstDeleteBtn = document.querySelector('.button-delete-menu-element');
                const detachUrl = firstDeleteBtn?.dataset.detachUrl || '';
                const deleteUrl = firstDeleteBtn?.dataset.deleteUrl || '';

                const li = document.createElement('li');
                li.innerHTML = `
                    <div>
                        <span class="met-nom">${data.nom}</span>
                        <button type="button" class="button-update-menu-element" data-met-id="${data.met_id}">Modifier</button>
                        <button
                            type="button"
                            class="button-delete-menu-element"
                            data-met-id="${data.met_id}"
                            data-detach-url="${detachUrl}"
                            data-delete-url="${deleteUrl}"
                        >Supprimer</button>
                    </div>`;
                sibling.appendChild(li);
            }

            select.value = '';
        } catch (error) {
            console.error('Erreur fetch attachMet:', error);
            alert("Erreur réseau lors de l'ajout.");
        }
    });
});

const updateDescriptionButton = document.querySelectorAll('.button-update-menu-description');

updateDescriptionButton.forEach(button => {
    button.addEventListener('click', async () => {

        const p = button.previousElementSibling;
        if (!p) return;
        const texteActuel = p.textContent.replace(/^Description\s*:\s*/i, '').trim();
        const nouveauTexte = prompt('Modifier la description', texteActuel);
        if (!nouveauTexte || nouveauTexte.trim() === '') {
            return;
        }
        const descriptionPropre = nouveauTexte.trim();
        const ancienTexte = p.textContent;

        const form = document.getElementById('form-update-description');
        const formData = new FormData(form);
        formData.set('menu_description', descriptionPropre);


        try {
            const response = await fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });
            const data = await response.json().catch(() => ({}));
            if (!response.ok) {
                console.error('Erreur HTTP updateDescription:', response.status, data);
                p.textContent = ancienTexte;
                alert(data.error || `Erreur ${response.status} lors de la modification en base.`);
                return;
            }
            p.textContent = `Description : ${data.description ?? descriptionPropre}`;
        } catch (error) {
            console.error('Erreur fetch updateMet:', error);
            p.textContent = ancienTexte;
            alert('Erreur réseau lors de la modification.');        }

    });
});


