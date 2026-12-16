console.log("critique.js chargé");

document.addEventListener("DOMContentLoaded", function () {

    let note = 0;

    const stars = document.querySelectorAll(".star");

    // =========================
    // Gestion des étoiles
    // =========================

    stars.forEach(star => {

        star.addEventListener("click", function () {

            const nouvelleNote = parseInt(this.dataset.note);

            if (note === nouvelleNote) {

                note = 0;

                stars.forEach(s => {
                    s.classList.remove("active");
                });

                return;
            }

            note = nouvelleNote;

            stars.forEach(s => {
                s.classList.remove("active");
            });

            stars.forEach(s => {

                if (parseInt(s.dataset.note) <= note) {
                    s.classList.add("active");
                }

            });

        });

    });

    // =========================
    // Publication d'un avis
    // =========================

    const boutonPublier = document.getElementById("publier");

    if (boutonPublier) {

        boutonPublier.addEventListener("click", function () {

            const avisField =
                document.getElementById("avis");

            const avisTexte =
                avisField.value.trim();

            if (avisTexte === "" || note === 0) {

                alert(
                    "Veuillez saisir un avis et attribuer une note."
                );

                return;
            }

            const date =
                new Date().toLocaleDateString();

            let etoiles = "";

            for (let i = 0; i < note; i++) {
                etoiles += "★";
            }

            const bloc =
                document.createElement("div");

            bloc.classList.add("avis-film");

            bloc.dataset.vote = "";

            bloc.innerHTML = `
                <div class="d-flex justify-content-between">

                    <strong class="auteur-avis"></strong>

                    <small>${date}</small>

                </div>

                <div class="note-film">
                    ${etoiles}
                </div>

                <p class="mt-3 texte-avis"></p>

                <div class="actions-avis">

                    <button
                        class="btn btn-outline-success btn-sm utile">

                        👍 Utile
                        (<span>0</span>)

                    </button>

                    <button
                        class="btn btn-outline-danger btn-sm pasUtile">

                        👎 Pas utile
                        (<span>0</span>)

                    </button>

                </div>
            `;

            bloc.querySelector(".auteur-avis").textContent = pseudoUtilisateur;
            bloc.querySelector(".texte-avis").textContent = avisTexte;

            document.getElementById("aucunAvis")?.remove();
            document
                .getElementById("listeAvis")
                .prepend(bloc);

            avisField.value = "";

            note = 0;

            stars.forEach(star => {
                star.classList.remove("active");
            });

        });

    }

    // =========================
    // Like / Dislike
    // =========================

    document.addEventListener("click", function (e) {

        const btnUtile =
            e.target.closest(".utile");

        const btnPasUtile =
            e.target.closest(".pasUtile");

        if (!btnUtile && !btnPasUtile) {
            return;
        }

        if (!estConnecte) {

            alert(
                "Vous devez être connecté pour voter sur les avis."
            );

            return;
        }

        const avis =
            (btnUtile || btnPasUtile)
                .closest(".avis-film");

        if (!avis) {
            return;
        }

        let vote = avis.dataset.vote || "";

        // =====================
        // LIKE
        // =====================

        if (btnUtile) {

            const compteurLike =
                btnUtile.querySelector("span");

            const btnDislike =
                avis.querySelector(".pasUtile");

            const compteurDislike =
                btnDislike.querySelector("span");

            if (vote === "like") {

                compteurLike.textContent =
                    Math.max(
                        0,
                        Number(compteurLike.textContent) - 1
                    );

                avis.dataset.vote = "";

                btnUtile.classList.remove(
                    "active-vote"
                );

                return;
            }

            if (vote === "dislike") {

                compteurDislike.textContent =
                    Math.max(
                        0,
                        Number(compteurDislike.textContent) - 1
                    );

                btnDislike.classList.remove(
                    "active-vote"
                );
            }

            compteurLike.textContent =
                Number(compteurLike.textContent) + 1;

            avis.dataset.vote = "like";

            btnUtile.classList.add(
                "active-vote"
            );
        }

        // =====================
        // DISLIKE
        // =====================

        if (btnPasUtile) {

            const compteurDislike =
                btnPasUtile.querySelector("span");

            const btnLike =
                avis.querySelector(".utile");

            const compteurLike =
                btnLike.querySelector("span");

            if (vote === "dislike") {

                compteurDislike.textContent =
                    Math.max(
                        0,
                        Number(compteurDislike.textContent) - 1
                    );

                avis.dataset.vote = "";

                btnPasUtile.classList.remove(
                    "active-vote"
                );

                return;
            }

            if (vote === "like") {

                compteurLike.textContent =
                    Math.max(
                        0,
                        Number(compteurLike.textContent) - 1
                    );

                btnLike.classList.remove(
                    "active-vote"
                );
            }

            compteurDislike.textContent =
                Number(compteurDislike.textContent) + 1;

            avis.dataset.vote = "dislike";

            btnPasUtile.classList.add(
                "active-vote"
            );
        }

    });

});