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
            alert('Erreur réseau lors de la modification.');
        }

    });
});
const addMenuRegimeButtons = document.querySelectorAll('.button-add-menu-regime');

addMenuRegimeButtons.forEach(button => {
    button.addEventListener('click', async () => {
        const input = button.nextElementSibling;
        const entry = input.value.trim();
        if (!entry) return;

// Trouver le <ul> qui suit l'input
        const liste = document.querySelector('.liste-allergenes-menu');
        if (!liste) return;
        if (!liste) return;

        const regimeAddUrl = button.dataset.regimeAddUrl;
        if (!regimeAddUrl) {
            console.error('URL regime/add manquante sur le bouton');
            return;
        }


// 1. Affichage immédiat dans la liste
        const nouvelElement = document.createElement('li');
        nouvelElement.innerHTML = `
            <div>
                <span class="regime">${entry}</span>
                <button type="button" class="button-update-menu-regime">Modifier</button>
                <button type="button" class="button-delete-regime">Supprimer</button>
            </div>`;
        liste.appendChild(nouvelElement);


        const span = nouvelElement.querySelector('span');
        const updateButton = nouvelElement.querySelector('.button-update-menu-regime');
        const deleteButton = nouvelElement.querySelector('.button-delete-regime');
        const ancienInput = input.value;
        input.value = '';

        deleteButton.addEventListener('click', () => {
            nouvelElement.remove();
        });

        updateButton.addEventListener('click', () => {
            const nouveauTexte = prompt(
                'Modifier le régime :',
                span.textContent
            );

            if (nouveauTexte) {
                span.textContent = nouveauTexte;
            }
        });

        const form = document.getElementById('form-add-regime');
        const formData = new FormData(form);
        formData.set('libelle', entry);


        try {
            const response = await fetch(regimeAddUrl || form.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });
            const data = await response.json().catch(() => ({}));
            if (!response.ok) {
                console.error('Erreur HTTP addRegime:', response.status, data);
                nouvelElement.remove();
                input.value = ancienInput;
                alert(data.error || `Erreur ${response.status} lors de l'ajout en base.`);
                return;
            }
// 2. Synchronisation avec les données retournées par la base
            if (data.nom) {
                span.textContent = data.nom;
            }
            if (data.regime_id) {
                updateButton.dataset.regimeId = data.regime_id;
                deleteButton.dataset.regimeId = data.regime_id;
            }
        } catch (error) {
            console.error('Erreur fetch addRegime:', error);
            nouvelElement.remove();
            input.value = ancienInput;
            alert("Erreur réseau lors de l'ajout.");
        }
    });
});


document.addEventListener('click', async (event) => {
    const deleteBtn = event.target.closest('.button-delete-regime');
    if (!deleteBtn) return;

    const regimeId = deleteBtn.dataset.regimeId;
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
    if (!regimeId || !url) {
        if (li) li.remove();
        return;
    }

    const formData = new FormData();
    formData.set('regime_id', regimeId);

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

document.querySelectorAll('.button-link-existing-regime').forEach(button => {
    button.addEventListener('click', async () => {
        const select = button.previousElementSibling;
        const regimeId = select ? select.value : '';
        if (!regimeId) return;

        const form = document.getElementById('form-add-regime');
        const attachUrl = form.action.replace('/regime/add', '/regime/attach');
        const formData = new FormData();
        formData.set('regime_id', regimeId);

        try {
            const response = await fetch(attachUrl, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            const data = await response.json().catch(() => ({}));
            console.log('Réponse attachRegime:', response.status, data);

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
                const firstDeleteBtn = document.querySelector('.button-delete-regime');
                const detachUrl = firstDeleteBtn?.dataset.detachUrl || '';
                const deleteUrl = firstDeleteBtn?.dataset.deleteUrl || '';

                const li = document.createElement('li');
                li.innerHTML = `
                    <div>
                        <span class="regime">${data.libelle}</span>
                        <button type="button" class="button-update-menu-regime" data-regime-id="${data.regime_id}">Modifier</button>
                        <button
                            type="button"
                            class="button-delete-regime"
                            data-regime-id="${data.regime_id}"
                            data-detach-url="${detachUrl}"
                            data-delete-url="${deleteUrl}"
                        >Supprimer</button>
                    </div>`;
                sibling.appendChild(li);
            }

            select.value = '';
        } catch (error) {
            console.error('Erreur fetch attachRegime:', error);
            alert("Erreur réseau lors de l'ajout.");
        }
    });
});

document.addEventListener('click', async (event) => {
    const updateBtn = event.target.closest('.button-update-menu-regime');
    if (!updateBtn) return;

    const regimeId = updateBtn.dataset.regimeId;
    if (!regimeId) {
        console.error('data-met-id manquant sur ce bouton :', updateBtn);
        alert('ID du met introuvable.');
        return;
    }

    const container = updateBtn.closest('li') || updateBtn.closest('div');
    const span = container?.querySelector('.regime') || container?.querySelector('span');
    if (!span) return;

    const nouveauTexte = prompt('Modifier le nom :', span.textContent.trim());
    if (!nouveauTexte || nouveauTexte.trim() === '') return;

    const nomPropre = nouveauTexte.trim();
    const ancienNom = span.textContent;
    span.textContent = nomPropre;

    const form = document.getElementById('form-update-regime');
    const formData = new FormData(form);
    formData.set('regime_id', regimeId);
    formData.set('libelle', nomPropre);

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


const addMetAllergeneButtons = document.querySelectorAll('.button-add-menu-allergene');

addMetAllergeneButtons.forEach(button => {
    button.addEventListener('click', async () => {
        const input = button.previousElementSibling;
        const entry = input.value.trim();
        if (!entry) return;

// Trouver le <ul> qui suit l'input
        const liste = document.querySelector('.liste-allergenes-menu');
        if (!liste) return;

        const allergeneAddUrl = button.dataset.addUrl;
        if (!allergeneAddUrl) {
            console.error('URL regime/add manquante sur le bouton');
            return;
        }
        const allergeneDetachUrl = button.dataset.detachUrl;
        const allergeneDeleteUrl = button.dataset.deleteUrl;

// 1. Affichage immédiat dans la liste
        const nouvelElement = document.createElement('li');
        nouvelElement.innerHTML = `
    <div>
        <span class="allergene"></span>

        <button type="button"
                class="button-update-menu-allergene"
                data-allergene-id="">
            Modifier
        </button>

        <button type="button"
                class="button-delete-allergene"
                data-allergene-id=""
                data-detach-url="${allergeneDetachUrl}"
                data-delete-url="${allergeneDeleteUrl}">
            Supprimer
        </button>
    </div>
`;
        liste.appendChild(nouvelElement);


        const span = nouvelElement.querySelector('span');
        span.textContent = entry;
        const updateButton = nouvelElement.querySelector('.button-update-menu-allergene');
        const deleteButton = nouvelElement.querySelector('.button-delete-allergene');
        const ancienInput = input.value;
        input.value = '';

        deleteButton.addEventListener('click', () => {
            nouvelElement.remove();
        });

        updateButton.addEventListener('click', () => {
            const nouveauTexte = prompt(
                'Modifier l\'allergène :',
                span.textContent
            );

            if (nouveauTexte) {
                span.textContent = nouveauTexte;
            }
        });


        const metId = document.querySelector('.select-met-allergene').value;

        if (!metId) {
            alert('Veuillez sélectionner un met.');
            return;
        }

        const form = document.getElementById('form-add-allergene');
        const formData = new FormData(form);
        formData.set('libelle', entry);
        formData.set('met_id', metId);
        try {
            const response = await fetch(allergeneAddUrl || form.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });
            const data = await response.json().catch(() => ({}));
            if (!response.ok) {
                console.error('Erreur HTTP addAllergene:', response.status, data);
                nouvelElement.remove();
                input.value = ancienInput;
                alert(data.error || `Erreur ${response.status} lors de l'ajout en base.`);
                return;
            }
// 2. Synchronisation avec les données retournées par la base
            if (data.nom) {
                span.textContent = data.nom;
            }
            if (data.allergene_id) {
                updateButton.dataset.allergeneId = data.allergene_id;
                deleteButton.dataset.allergeneId = data.allergene_id;
            }
        } catch (error) {
            console.error('Erreur fetch addAllergene:', error);
            nouvelElement.remove();
            input.value = ancienInput;
            alert("Erreur réseau lors de l'ajout.");
        }
    });
});

document.querySelectorAll('.button-link-existing-allergene').forEach(button => {
    button.addEventListener('click', async () => {
        const select = button.previousElementSibling;
        const allergeneId = select ? select.value : '';
        if (!allergeneId) return;
        const metId = document.querySelector('.select-met-allergene').value;

        if (!metId) {
            alert('Veuillez sélectionner un met.');
            return;
        }

        const form = document.getElementById('form-add-allergene');
        const attachUrl = form.action.replace('/allergene/add', '/allergene/attach');
        const formData = new FormData();
        formData.set('allergene_id', allergeneId);
        formData.set('met_id', allergeneId);

        try {
            const response = await fetch(attachUrl, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            const data = await response.json().catch(() => ({}));
            console.log('Réponse attachRegime:', response.status, data);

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
                const firstDeleteBtn = document.querySelector('.button-delete-allergene');
                const detachUrl = firstDeleteBtn?.dataset.detachUrl || '';
                const deleteUrl = firstDeleteBtn?.dataset.deleteUrl || '';

                const li = document.createElement('li');
                li.innerHTML = `
                    <div>
                        <span class="regime">${data.libelle}</span>
                        <button type="button" class="button-update-menu-regime" data-regime-id="${data.regime_id}">Modifier</button>
                        <button
                            type="button"
                            class="button-delete-regime"
                            data-allergene-id="${data.regime_id}"
                            data-detach-url="${detachUrl}"
                            data-delete-url="${deleteUrl}"
                        >Supprimer</button>
                    </div>`;
                sibling.appendChild(li);
            }

            select.value = '';
        } catch (error) {
            console.error('Erreur fetch attachAllergene:', error);
            alert("Erreur réseau lors de l'ajout.");
        }
    });
});

document.addEventListener('click', async (event) => {
    const updateBtn = event.target.closest('.button-update-menu-allergene');
    if (!updateBtn) return;

    const allergeneId = updateBtn.dataset.allergeneId;
    if (!allergeneId) {
        console.error('data-allergene-id manquant sur ce bouton :', updateBtn);
        alert('ID du met introuvable.');
        return;
    }

    const container = updateBtn.closest('li') || updateBtn.closest('div');
    const span = container?.querySelector('.allergene') || container?.querySelector('span');
    if (!span) return;

    const nouveauTexte = prompt('Modifier le nom :', span.textContent.trim());
    if (!nouveauTexte || nouveauTexte.trim() === '') return;

    const nomPropre = nouveauTexte.trim();
    const ancienNom = span.textContent;
    span.textContent = nomPropre;

    const form = document.getElementById('form-update-allergene');
    const formData = new FormData(form);
    formData.set('allergene_id', allergeneId);
    formData.set('libelle', nomPropre);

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


document.addEventListener('click', async (event) => {
    const deleteBtn = event.target.closest('.button-delete-allergene');
    if (!deleteBtn) return;

    const allergeneId = deleteBtn.dataset.allergeneId;
    const metId = document.querySelector('#select-met-allergene').value;
    const li = deleteBtn.closest('li');

    const choix = prompt(
        'Que veux-tu faire ?\n' +
        '1 - Retirer uniquement de ce met\n' +
        '2 - Supprimer définitivement de la base de données',
        '1'
    );

    if (choix !== '1' && choix !== '2') {
        return; // Annulé ou choix non valide
    }

    const mode = choix === '2' ? 'delete' : 'detach';
    if (mode === 'detach' && !metId) {
        alert('Sélectionne un met avant de retirer un allergène.');
        return;
    }
    const url = mode === 'delete'
        ? deleteBtn.dataset.deleteUrl
        : deleteBtn.dataset.detachUrl;

    // Si l'élément n'a pas encore d'ID/URL (cas d'un ajout non enregistré), on le retire juste du DOM
    if (!allergeneId || !url) {
        if (li) li.remove();
        return;
    }

    const formData = new FormData();
    formData.set('allergene_id', allergeneId);

    if (mode === 'detach') {
        formData.set('met_id', metId);
    }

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
        if (mode === 'delete') {
            if (li) li.remove();
        } else {
            window.location.reload();
        }
    } catch (error) {
        console.error('Erreur réseau suppression/retrait:', error);
        alert("Erreur réseau lors de l'opération.");
    }
});


const updateQuantiteRestanteButton = document.querySelectorAll('.button-update-menu-stock');

updateQuantiteRestanteButton.forEach(button => {
    button.addEventListener('click', async () => {

        const p = button.previousElementSibling;
        if (!p) return;
        const texteActuel = p.textContent.replace(/^Stock\s*:\s*/i, '').trim();
        const nouveauTexte = prompt('Modifier le stock', texteActuel);
        if (!nouveauTexte || nouveauTexte.trim() === '') {
            return;
        }
        const stockPropre = nouveauTexte.trim();
        const ancienTexte = p.textContent;

        const form = document.getElementById('form-update-stock');
        const formData = new FormData(form);
        formData.set('menu_stock', stockPropre);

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
                console.error('Erreur HTTP updateStock:', response.status, data);
                p.textContent = ancienTexte;
                alert(data.error || `Erreur ${response.status} lors de la modification en base.`);
                return;
            }
            p.textContent = `Stock : ${data.stock ?? stockPropre}`;
        } catch (error) {
            console.error('Erreur fetch updateMet:', error);
            p.textContent = ancienTexte;
            alert('Erreur réseau lors de la modification.');
        }

    });
});
