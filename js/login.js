document.getElementById("quickUser")
.addEventListener("click", function () {

    document.getElementById("email").value =
        "user@filmoracritz.fr";

    document.getElementById("password").value =
        "user123";

    document.querySelector("form").submit();
});

document.getElementById("quickAdmin")
.addEventListener("click", function () {

    document.getElementById("email").value =
        "admin@filmoracritz.fr";

    document.getElementById("password").value =
        "admin123";

    document.querySelector("form").submit();
});