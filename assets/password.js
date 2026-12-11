
const email = document.getElementById("username");
const emailError = document.getElementById("email-error");
console.log(email);

if (email && emailError) {
    email.addEventListener("input", () => {
        if (
            email.value !== "" &&
            !email.checkValidity()
        ) {
            emailError.textContent =
                "Veuillez saisir une adresse e-mail valide.";
        } else {
            emailError.textContent = "";
        }
    });
}


const password = document.getElementById("password");
const confirmPassword = document.getElementById("confirm-password");
const error = document.getElementById("password-error");

if (password && confirmPassword && error) {

    function checkMatch() {
        if (confirmPassword.value !== password.value) {
            error.textContent = "Les mots de passe ne correspondent pas.";
            confirmPassword.setCustomValidity("Les mots de passe ne correspondent pas.");
        } else {
            error.textContent = "";
            confirmPassword.setCustomValidity("");
        }
    }

    password.addEventListener("input", checkMatch);
    confirmPassword.addEventListener("input", checkMatch);
}
