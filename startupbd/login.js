document.getElementById('loginform').addEventListener('submit', function (event) {
    var nomUtilisateur = document.getElementById('nomUtilisateur');
    var motDePasse = document.getElementById('motDePasse');

    // valider le nom
    function validerNomUtilisateur(nom) {
        return nom.length >= 2 && nom.length <= 20 && nom.split('').every(char => (char >= 'A' && char <= 'Z') || (char >= 'a' && char <= 'z') || (char >= '\u00C0' && char <= '\u017F') || char === ' ');
    }

    // valider le mot de passe
    function validerMotDePasse(password) {
        return password.length >= 8 && (password.endsWith('$') || password.endsWith('#'));
    }

    // error message
    function ajouterMessageErreur(input, message) {
        var erreurExistante = input.parentNode.querySelector('.message-erreur');
        if (erreurExistante) {
            input.parentNode.removeChild(erreurExistante);
        }

        var elementMessageErreur = document.createElement('div');
        elementMessageErreur.style.color = 'red';
        elementMessageErreur.className = 'message-erreur';
        elementMessageErreur.textContent = message;
        input.parentNode.insertBefore(elementMessageErreur, input.nextSibling);
        event.preventDefault();
    }

    // Remove error message
    function enleverMessageErreur(input) {
        var erreurExistante = input.parentNode.querySelector('.message-erreur');
        if (erreurExistante) {
            input.parentNode.removeChild(erreurExistante);
        }
    }

    [nomUtilisateur, motDePasse].forEach(function (input) {
        input.addEventListener('input', function () {
            enleverMessageErreur(input);
        });
    });

    if (!nomUtilisateur.value) {
        ajouterMessageErreur(nomUtilisateur, "Le nom d'utilisateur est requis.");
    } else if (!validerNomUtilisateur(nomUtilisateur.value)) {
        ajouterMessageErreur(nomUtilisateur, "Le nom d'utilisateur doit contenir entre 2 et 20 caractères alphabétiques");
    }

    if (!motDePasse.value) {
        ajouterMessageErreur(motDePasse, 'Un mot de passe est requis.');
    } else if (!validerMotDePasse(motDePasse.value)) {
        ajouterMessageErreur(motDePasse, 'Le mot de passe doit comporter au moins 8 caractères et se terminer par "$" ou "#".');
    }
});
