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


function checkCommande() {
    console.log('checkCommande appelée');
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
    console.log(
        nbMenus,
        totalEntrees,
        totalPlats,
        totalDesserts
    );
    return (
        totalEntrees === nbMenus &&
        totalPlats === nbMenus &&
        totalDesserts === nbMenus
    );
}

const form = document.getElementById('commande-form');

form.addEventListener('submit', (event) => {
    console.log('submit');
    if (!checkCommande()) {

        event.preventDefault();

        alert(
            'Le nombre d’entrées, plats et desserts doit correspondre au nombre de menus.'
        );
    }

});
