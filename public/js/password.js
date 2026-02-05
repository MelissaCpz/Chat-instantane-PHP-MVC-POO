// confirmation du mot de passe
// Vérifions si le mot de passe et la confirmation sont comformes

const mdp1 = document.querySelector(".password1");
const mdp2 = document.querySelector(".password2");
const message_error = document.querySelector(".message_error");
const form = document.querySelector(".form_connexion_inscription");

form.addEventListener("submit", (event) => {
    if (password1.value !== password2.value) {
        event.preventDefault();
        message_error.textContent = "Les mots de passe ne sont pas identiques !";
    } else {
        message_error.textContent = "";
    }
});

