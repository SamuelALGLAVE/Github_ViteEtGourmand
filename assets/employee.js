const updateButtons = document.querySelectorAll('.button-update-employee');

updateButtons.forEach(button => {
    button.addEventListener('click', () => {
        const line = button.closest('tr');
        const buttonActivate =line.querySelector('.button-activate-employee')
        const status = line.querySelector('.employee-status');

        status.textContent = "Inactif";
        button.style.display = 'none';
        buttonActivate.hidden = false;
    });
});

const activateButtons = document.querySelectorAll('.button-activate-employee');

activateButtons.forEach(button => {
    button.addEventListener('click', () => {
        const line = button.closest('tr');
        const buttonUpdate =line.querySelector('.button-update-employee')
        const status = line.querySelector('.employee-status');

        status.textContent = "Actif";
        buttonUpdate.style.display = "inline-block";
        button.hidden = true;
    });
});
