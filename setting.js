

/* =========================
   BACK TO DASHBOARD
========================= */

function goDashboard() {

    window.location.href = "dash_admin.php";

}


/* =========================
   CHANGE PASSWORD
========================= */

function openPassword() {

    window.location.href = "change_password.php";

}


/* =========================
   ABOUT
========================= */

function openAbout() {

    window.location.href = "about.html";

}


/* =========================
   LOGOUT
========================= */

function logout() {

    let confirmLogout =
        confirm("Are you sure you want to logout?");


    if (confirmLogout) {

        window.location.href = "logout.php";

    }

}


/* =========================
   DARK MODE
========================= */

function darkMode() {

    const checkbox =
        document.getElementById("darkMode");


    if (checkbox.checked) {

        document.body.classList.add("dark-mode");

        localStorage.setItem(
            "theme",
            "dark"
        );

    } else {

        document.body.classList.remove("dark-mode");

        localStorage.setItem(
            "theme",
            "light"
        );

    }

}


/* =========================
   LOAD SAVED THEME
========================= */

window.onload = function () {

    const savedTheme =
        localStorage.getItem("theme");


    const checkbox =
        document.getElementById("darkMode");


    if (savedTheme === "dark") {

        document.body.classList.add("dark-mode");

        checkbox.checked = true;

    } else {

        document.body.classList.remove("dark-mode");

        checkbox.checked = false;

    }

};

