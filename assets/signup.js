const form = document.getElementById('form-signup');

form.addEventListener('submit', async (event) => {
    event.preventDefault();

    const formData = new FormData(form);

    try {
        const response = await fetch(form.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        });

        const data = await response.json();

        if (!response.ok) {
            console.error('Erreur inscription :', data);
            alert(data.error || 'Erreur lors de la création du compte.');
            return;
        }

        alert('Compte créé avec succès !');

    } catch (error) {
        console.error('Erreur inscription :', error);
        alert('Impossible de créer le compte.');
    }
});
