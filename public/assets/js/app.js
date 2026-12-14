/*
 * JavaScript de Gargantua, chargé sur toutes les pages par app/views/layout.php.
 * Chaque partie vérifie d'abord que les éléments dont elle a besoin existent sur la page.
 */

// ===== Formulaires : éviter le double envoi =====

// Le bouton est désactivé dès que le formulaire part.
document.addEventListener('submit', function (event) {
    const bouton = event.target.querySelector('button[type="submit"]');
    if (bouton) {
        bouton.disabled = true;
    }
});

// Si on revient sur la page avec « retour », les boutons sont réactivés.
window.addEventListener('pageshow', function () {
    document.querySelectorAll('button[type="submit"]').forEach(function (bouton) {
        bouton.disabled = false;
    });
});

// ===== Téléphone : le bouton « Menu » ouvre ou ferme la liste des liens =====

const boutonMenu = document.querySelector('.bouton-menu');
if (boutonMenu) {
    boutonMenu.addEventListener('click', function () {
        const ouvert = document.querySelector('.menu-lateral').classList.toggle('ouvert');
        boutonMenu.setAttribute('aria-expanded', ouvert ? 'true' : 'false');
    });
}

// ===== Profil : « Changer mon mot de passe » seulement si le mot de passe actuel est correct =====

const champActuel = document.getElementById('password_actuel');
const blocMotDePasse = document.getElementById('bloc-mot-de-passe');

if (champActuel && blocMotDePasse) {
    const messageVerification = document.getElementById('verification-mot-de-passe');
    // Adresse de vérification écrite par PHP dans l'attribut data-verification du champ.
    const adresseVerification = champActuel.dataset.verification;
    // Le bloc reste visible s'il contient une erreur, pour que la personne la voie.
    const blocAvecErreur = blocMotDePasse.querySelector('.erreur-champ') !== null;
    let minuteur = null;

    function afficherBlocMotDePasse(correct) {
        blocMotDePasse.hidden = !correct && !blocAvecErreur;
    }

    async function verifierMotDePasse() {
        const valeur = champActuel.value;
        if (valeur === '') {
            return;
        }

        let resultat = { correct: false, bloque: false };
        try {
            const reponse = await fetch(adresseVerification, {
                method: 'POST',
                body: new URLSearchParams({ password_actuel: valeur }),
            });
            resultat = await reponse.json();
        } catch (erreur) {
            // Problème réseau : on laisse le bloc caché, le serveur vérifiera à l'envoi.
        }

        // La personne a continué à taper pendant la vérification : on attend la suivante.
        if (champActuel.value !== valeur) {
            return;
        }

        afficherBlocMotDePasse(resultat.correct);
        if (resultat.correct) {
            messageVerification.textContent = '✓ Mot de passe correct.';
        } else if (resultat.bloque) {
            messageVerification.textContent = "Trop d'essais : vérification arrêtée. Reconnectez-vous pour réessayer.";
        } else {
            messageVerification.textContent = '';
        }
    }

    // On attend une demi-seconde sans frappe avant de vérifier, pour ne pas envoyer une requête par lettre.
    champActuel.addEventListener('input', function () {
        clearTimeout(minuteur);
        afficherBlocMotDePasse(false);
        messageVerification.textContent = '';
        minuteur = setTimeout(verifierMotDePasse, 500);
    });

    afficherBlocMotDePasse(false);
}
