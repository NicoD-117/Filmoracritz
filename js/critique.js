console.log("critique.js chargé");

// Empêche une double initialisation du JavaScript
if (!window.critiqueInitialise) {

    window.critiqueInitialise = true;

    function initialiserCritiques() {

        let note = 0;

        const stars = document.querySelectorAll(".star");

        const connecte =
            typeof estConnecte !== "undefined" && estConnecte === true;


        // =========================
        // GESTION DES ÉTOILES
        // =========================

        stars.forEach(star => {

            star.addEventListener("click", function () {

                const nouvelleNote = parseInt(this.dataset.note, 10);

                if (note === nouvelleNote) {

                    note = 0;

                } else {

                    note = nouvelleNote;

                }

                stars.forEach(s => {

                    const valeur = parseInt(s.dataset.note, 10);

                    if (valeur <= note) {

                        s.classList.add("active");

                    } else {

                        s.classList.remove("active");

                    }

                });

            });

        });


        // =========================
        // PUBLICATION D'UNE CRITIQUE
        // =========================

        const boutonPublier = document.getElementById("publier");

        if (boutonPublier) {

            boutonPublier.addEventListener("click", function () {

                // Vérification de la connexion
                if (!connecte) {

                    alert("Vous devez être connecté pour publier une critique.");

                    return;
                }

                const avisField = document.getElementById("avis");

                if (!avisField) {
                    return;
                }

                const avisTexte = avisField.value.trim();

                // Vérification du formulaire
                if (avisTexte === "" || note === 0) {

                    alert("Veuillez saisir un avis et attribuer une note.");

                    return;
                }

                // Pseudo de l'utilisateur connecté
                const pseudo =
                    typeof pseudoUtilisateur === "string"
                    && pseudoUtilisateur.trim() !== ""
                        ? pseudoUtilisateur
                        : "Utilisateur";

                // Date de publication
                const date = new Date().toLocaleDateString("fr-FR");

                // Création des étoiles
                let etoiles = "";

                for (let i = 1; i <= 5; i++) {

                    etoiles += i <= note ? "★" : "☆";

                }


                // =========================
                // CRÉATION DU BLOC CRITIQUE
                // =========================

                const bloc = document.createElement("article");

                bloc.classList.add("avis-film");

                bloc.dataset.vote = "";

                bloc.innerHTML = `

                    <!-- PSEUDO -->
                    <div class="d-flex justify-content-between">

                        <strong class="auteur-avis"></strong>

                    </div>

                    <!-- DATE -->
                    <div class="d-flex justify-content-between">

                        <small class="text-muted date-avis"></small>

                    </div>

                    <!-- NOTE -->
                    <div class="note-film"></div>

                    <!-- TITRE -->
                    <h5 class="card-title titre-avis"></h5>

                    <!-- CONTENU -->
                    <p class="mt-3 texte-avis"></p>

                    <!-- LIKE / DISLIKE -->
                    <div class="actions-avis">

                        <button
                            type="button"
                            class="btn btn-outline-success btn-sm utile">

                            👍 Utile (<span>0</span>)

                        </button>

                        <button
                            type="button"
                            class="btn btn-outline-danger btn-sm pasUtile">

                            👎 Pas utile (<span>0</span>)

                        </button>

                    </div>
                `;


                // =========================
                // REMPLISSAGE DES INFORMATIONS
                // =========================

                bloc.querySelector(".auteur-avis").textContent = pseudo;

                bloc.querySelector(".date-avis").textContent = date;

                bloc.querySelector(".note-film").textContent = etoiles;

                bloc.querySelector(".titre-avis").textContent =
                    "Avis sur le film";

                bloc.querySelector(".texte-avis").textContent = avisTexte;


                // =========================
                // AFFICHAGE DE LA CRITIQUE
                // =========================

                const listeAvis = document.getElementById("listeAvis");

                if (!listeAvis) {
                    return;
                }

                // Supprimer le message "Aucune critique"
                document.getElementById("aucunAvis")?.remove();

                // Ajouter la nouvelle critique
                listeAvis.prepend(bloc);


                // =========================
                // RÉINITIALISATION DU FORMULAIRE
                // =========================

                avisField.value = "";

                note = 0;

                stars.forEach(star => {

                    star.classList.remove("active");

                });

            });

        }


        // =========================
        // GESTION LIKE / DISLIKE
        // =========================

        document.addEventListener("click", function (e) {

            // Vérifier qu'un bouton de vote a été cliqué
            const bouton = e.target.closest(".utile, .pasUtile");

            if (!bouton) {
                return;
            }

            // Empêcher les visiteurs de voter
            if (!connecte) {

                alert("Vous devez être connecté pour voter sur les critiques.");

                return;
            }

            // Récupérer la critique concernée
            const avis = bouton.closest(".avis-film");

            if (!avis) {
                return;
            }

            // Récupérer les boutons
            const btnLike = avis.querySelector(".utile");

            const btnDislike = avis.querySelector(".pasUtile");

            if (!btnLike || !btnDislike) {
                return;
            }

            // Récupérer les compteurs
            const compteurLike = btnLike.querySelector("span");

            const compteurDislike = btnDislike.querySelector("span");

            if (!compteurLike || !compteurDislike) {
                return;
            }

            // Vote actuellement sélectionné
            const ancienVote = avis.dataset.vote || "";

            // Vote demandé
            const nouveauVote = bouton.classList.contains("utile")
                ? "like"
                : "dislike";


            // =========================
            // RETIRER SON VOTE
            // =========================

            if (ancienVote === nouveauVote) {

                if (nouveauVote === "like") {

                    compteurLike.textContent = Math.max(
                        0,
                        Number(compteurLike.textContent) - 1
                    );

                } else {

                    compteurDislike.textContent = Math.max(
                        0,
                        Number(compteurDislike.textContent) - 1
                    );

                }

                avis.dataset.vote = "";

                bouton.classList.remove("active-vote");

                return;
            }


            // =========================
            // RETIRER L'ANCIEN VOTE
            // =========================

            if (ancienVote === "like") {

                compteurLike.textContent = Math.max(
                    0,
                    Number(compteurLike.textContent) - 1
                );

                btnLike.classList.remove("active-vote");

            }

            if (ancienVote === "dislike") {

                compteurDislike.textContent = Math.max(
                    0,
                    Number(compteurDislike.textContent) - 1
                );

                btnDislike.classList.remove("active-vote");

            }


            // =========================
            // AJOUTER LE NOUVEAU VOTE
            // =========================

            if (nouveauVote === "like") {

                compteurLike.textContent =
                    Number(compteurLike.textContent) + 1;

                btnLike.classList.add("active-vote");

                btnDislike.classList.remove("active-vote");

            } else {

                compteurDislike.textContent =
                    Number(compteurDislike.textContent) + 1;

                btnDislike.classList.add("active-vote");

                btnLike.classList.remove("active-vote");

            }


            // Enregistrer le vote dans la page
            avis.dataset.vote = nouveauVote;

        });

    }


    // =========================
    // INITIALISATION
    // =========================

    if (document.readyState === "loading") {

        document.addEventListener(
            "DOMContentLoaded",
            initialiserCritiques
        );

    } else {

        initialiserCritiques();

    }

}