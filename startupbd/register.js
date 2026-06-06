document.addEventListener('DOMContentLoaded', function () {



    var title = document.title.toLowerCase(); // Get the document title and convert it to lowercase for case insensitive matching

    // Select the form fields by their IDs
    var nomEntreprise = document.getElementById('nomEntreprise');
    var adresseEntreprise = document.getElementById('adresseEntreprise');
    var numeroRegistreCommerce = document.getElementById('numeroRegistreCommerce');
    var photoIdentite = document.getElementById('photoIdentite');

    // Function to safely set display style if element exists
    function hideElement(element) {
        if (element) {
            element.style.display = 'none';
        }
    }

    function showElement(element) {
        if (element) {
            element.style.display = '';
        }
    }

    if (title.includes('capital risque')) {
        // Hide the fields if the title includes 'capital risque'
        hideElement(nomEntreprise);
        hideElement(adresseEntreprise);
        hideElement(numeroRegistreCommerce);
        hideElement(photoIdentite);
    } else {
        // Ensure fields are visible otherwise
        showElement(nomEntreprise);
        showElement(adresseEntreprise);
        showElement(numeroRegistreCommerce);
        showElement(photoIdentite);
    }
});

document.getElementById('formulaireInscription').addEventListener('submit', function (event) {


    var title = document.title.toLowerCase();

    var nom = document.getElementById('nom');
    var prenom = document.getElementById('prenom');
    var cin = document.getElementById('cin');
    var email = document.getElementById('email');
    var nomEntreprise = document.getElementById('nomEntreprise');
    var adresseEntreprise = document.getElementById('adresseEntreprise');
    var numeroRegistreCommerce = document.getElementById('numeroRegistreCommerce');
    var photoIdentite = document.getElementById('photoIdentite');
    var nomUtilisateur = document.getElementById('nomUtilisateur');
    var motDePasse = document.getElementById('motDePasse');


    function validerNom(nom) {
        return nom.length >= 2 && nom.length <= 20 && !nom.match(/[^A-Za-z\u00C0-\u017F ]/);
    }

    function validerNomEntreprise(nom) {
        return nom.length >= 1 && nom.length <= 30 && !nom.match(/[^A-Za-z0-9\u00C0-\u017F +*_.-]/);
    }

    function validerAdresseEntreprise(adresse) {
        return adresse.length >= 1 && adresse.length <= 50 && !adresse.match(/[^A-Za-z0-9\u00C0-\u017F _\-]/);
    }

    function validerEmail(email) {
        return email.includes('@') && email.includes('.') && email.length <= 40;
    }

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

    function enleverMessageErreur(input) {
        var erreurExistante = input.parentNode.querySelector('.message-erreur');
        if (erreurExistante) {
            input.parentNode.removeChild(erreurExistante);
        }
    }

    if (title.includes('capital risque')) {
        // For "capital risque", don't include 'nomEntreprise' and 'adresseEntreprise'
        [nom, prenom, cin, email, nomUtilisateur, motDePasse].forEach(function (input) {
            input.addEventListener('input', function () {
                enleverMessageErreur(input);
            });
        });
    } else {
        // Include 'nomEntreprise' and 'adresseEntreprise' when the title does not include "capital risque"
        [nom, prenom, cin, email, nomEntreprise, adresseEntreprise, numeroRegistreCommerce, photoIdentite, nomUtilisateur, motDePasse].forEach(function (input) {
            input.addEventListener('input', function () {
                enleverMessageErreur(input);
            });
        });
    }



    // Error handling for each field
    if (!nom.value) ajouterMessageErreur(nom, 'Le nom de famille est requis.');
    else if (!validerNom(nom.value)) ajouterMessageErreur(nom, "Le nom de famille doit contenir entre 2 et 20 caractères alphabétiques");

    if (!prenom.value) ajouterMessageErreur(prenom, 'Le prénom est requis.');
    else if (!validerNom(prenom.value)) ajouterMessageErreur(prenom, "Le prénom doit contenir entre 2 et 20 caractères alphabétiques");

    if (!cin.value) ajouterMessageErreur(cin, 'Le numéro de carte d’identité nationale est requis.');
    else if (cin.value.length !== 8 || isNaN(parseInt(cin.value))) ajouterMessageErreur(cin, 'Le numéro de carte d’identité doit contenir 8 chiffres.');

    if (!email.value) ajouterMessageErreur(email, "L'email est requis ('exemple@gmail.com').");
    else if (!validerEmail(email.value)) ajouterMessageErreur(email, "Veuillez saisir une adresse email valide, ne dépassant pas 40 caractères.");

    if (!nomUtilisateur.value) ajouterMessageErreur(nomUtilisateur, "Le nom d'utilisateur est requis.");
    else if (!validerNom(nomUtilisateur.value)) ajouterMessageErreur(nomUtilisateur, "Le nom d'utilisateur doit contenir entre 2 et 20 caractères alphabétiques");

    if (!motDePasse.value) ajouterMessageErreur(motDePasse, 'Un mot de passe est requis.');
    else if (motDePasse.value.length < 8 || !motDePasse.value.endsWith('$') && !motDePasse.value.endsWith('#')) ajouterMessageErreur(motDePasse, 'Le mot de passe doit comporter au moins 8 caractères et se terminer par "$" ou "#".');

    if (!nomEntreprise.value) ajouterMessageErreur(nomEntreprise, "Le nom de l'entreprise est requis.");
    else if (!validerNomEntreprise(nomEntreprise.value)) ajouterMessageErreur(nomEntreprise, "Le nom de l'entreprise doit contenir entre 1 et 30 caractères");

    if (!adresseEntreprise.value) ajouterMessageErreur(adresseEntreprise, "L'adresse de l'entreprise est requise.");
    else if (!validerAdresseEntreprise(adresseEntreprise.value)) ajouterMessageErreur(adresseEntreprise, "L'adresse de l'entreprise doit contenir entre 1 et 50 caractères");

    if (!numeroRegistreCommerce.value) ajouterMessageErreur(numeroRegistreCommerce, 'Le numéro de registre du commerce est requis.');
    else if (numeroRegistreCommerce.value.length !== 11 || !/[A-Z]\d{10}/.test(numeroRegistreCommerce.value)) ajouterMessageErreur(numeroRegistreCommerce, 'Le numéro de registre du commerce doit être composé d’une lettre majuscule suivie de 10 chiffres.');

    if (!photoIdentite.value) ajouterMessageErreur(photoIdentite, 'Une photo d’identité est requise.');
    else {
        var extensionFichier = photoIdentite.value.split('.').pop().toLowerCase();
        if (!['jpeg', 'jpg', 'png'].includes(extensionFichier)) ajouterMessageErreur(photoIdentite, 'La photo d’identité doit être un fichier JPEG ou PNG.');
    }


});
