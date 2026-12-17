document.addEventListener("DOMContentLoaded", function () {

    const email = document.getElementById("floatingInput");
    const password = document.getElementById("floatingPassword");

    const loginUser = document.getElementById("loginUser");
    const loginAdmin = document.getElementById("loginAdmin");

    // Connexion utilisateur ID 4
    loginUser.addEventListener("click", function () {

        email.value = "user@test.fr";
        password.value = "usertest";

    });

    // Connexion administrateur ID 5
    loginAdmin.addEventListener("click", function () {

        email.value = "admin@test.fr";
        password.value = "admintest";

    });

});