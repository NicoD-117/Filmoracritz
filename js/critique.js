console.log("critique.js chargé");

// Empêche une double initialisation du JavaScript
if (!window.critiqueInitialise) {

    window.critiqueInitialise = true;

    function initialiserCritiques() {

        let note = 0;

        const stars = document.querySelectorAll(".star");
        const connecte = typeof estConnecte !== "undefined" && estConnecte === true;

        // =========================
        // GESTION DES ÉTOILES
        // =========================

        stars.forEach(star => {
            star.addEventListener("click", function () {
                const nouvelleNote = parseInt(this.dataset.note, 10);

                note = (note === nouvelleNote) ? 0 : nouvelleNote;

                stars.forEach(s => {
                    s.classList.toggle("active", parseInt(s.dataset.note, 10) <= note);
                });
            });
        });

        // =========================
        // PUBLICATION D'UNE CRITIQUE
        // =========================

        const boutonPublier = document.getElementById("publier");
        const messageForm = document.getElementById("messageForm");

        function afficherMessage(texte, type = "danger") {
            if (!messageForm) return;
            messageForm.className = "alert alert-" + type;
            messageForm.textContent = texte;
        }

        if (boutonPublier) {

            boutonPublier.addEventListener("click", async function () {

                if (!connecte) {
                    afficherMessage("Vous devez être connecté pour publier une critique.");
                    return;
                }

                const titre = document.getElementById("titre")?.value.trim() ?? "";
                const contenu = document.getElementById("avis")?.value.trim() ?? "";

                if (note === 0) {
                    afficherMessage("Veuillez attribuer une note.");
                    return;
                }
                if (titre === "") {
                    afficherMessage("Veuillez saisir un titre.");
                    return;
                }
                if (contenu === "") {
                    afficherMessage("Veuillez saisir votre avis.");
                    return;
                }

                boutonPublier.disabled = true;

                try {
                    // On envoie à la page actuelle : l'identifiant du film est dans l'URL (?id=...)
                    const reponse = await fetch(window.location.href, {
                        method: "POST",
                        headers: { "Content-Type": "application/json" },
                        body: JSON.stringify({
                            csrf_token: csrfToken,
                            note: note,
                            titre: titre,
                            contenu: contenu
                        })
                    });

                    const texte = await reponse.text();

                    let resultat;
                    try {
                        resultat = JSON.parse(texte);
                    } catch (e) {
                        // Le serveur n'a pas renvoyé du JSON : on affiche la réponse brute dans la console
                        console.error("Statut HTTP :", reponse.status);
                        console.error("Réponse brute du serveur :", texte);
                        afficherMessage("Réponse inattendue du serveur (voir la console, F12).");
                        boutonPublier.disabled = false;
                        return;
                    }

                    if (resultat.success) {
                        // Recharge la page : critique, nombre d'avis et moyenne viennent de la base
                        window.location.reload();
                        return;
                    }

                    afficherMessage(resultat.message || "Impossible de publier la critique.");

                } catch (erreur) {
                    console.error("Erreur fetch :", erreur);
                    afficherMessage("Erreur de communication avec le serveur.");
                }

                boutonPublier.disabled = false;
            });
        }

        // =========================
        // GESTION LIKE / DISLIKE (affichage uniquement, non enregistré en base)
        // =========================

        document.addEventListener("click", function (e) {

            const bouton = e.target.closest(".utile, .pasUtile");
            if (!bouton) return;

            if (!connecte) {
                alert("Vous devez être connecté pour voter sur les critiques.");
                return;
            }

            const avis = bouton.closest(".avis-film");
            if (!avis) return;

            const btnLike = avis.querySelector(".utile");
            const btnDislike = avis.querySelector(".pasUtile");
            if (!btnLike || !btnDislike) return;

            const compteurLike = btnLike.querySelector("span");
            const compteurDislike = btnDislike.querySelector("span");
            if (!compteurLike || !compteurDislike) return;

            const ancienVote = avis.dataset.vote || "";
            const nouveauVote = bouton.classList.contains("utile") ? "like" : "dislike";

            const moins = (compteur) => {
                compteur.textContent = Math.max(0, Number(compteur.textContent) - 1);
            };

            // Retirer son vote
            if (ancienVote === nouveauVote) {
                moins(nouveauVote === "like" ? compteurLike : compteurDislike);
                avis.dataset.vote = "";
                bouton.classList.remove("active-vote");
                return;
            }

            // Retirer l'ancien vote
            if (ancienVote === "like") {
                moins(compteurLike);
                btnLike.classList.remove("active-vote");
            }
            if (ancienVote === "dislike") {
                moins(compteurDislike);
                btnDislike.classList.remove("active-vote");
            }

            // Ajouter le nouveau vote
            if (nouveauVote === "like") {
                compteurLike.textContent = Number(compteurLike.textContent) + 1;
                btnLike.classList.add("active-vote");
                btnDislike.classList.remove("active-vote");
            } else {
                compteurDislike.textContent = Number(compteurDislike.textContent) + 1;
                btnDislike.classList.add("active-vote");
                btnLike.classList.remove("active-vote");
            }

            avis.dataset.vote = nouveauVote;
        });
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", initialiserCritiques);
    } else {
        initialiserCritiques();
    }
}