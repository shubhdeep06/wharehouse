
/* =========================
   LUCIDE ICONS
========================= */

lucide.createIcons();


/* =========================
   MOBILE SIDEBAR
========================= */

const mobileMenu = document.getElementById("mobileMenu");
const sidebar = document.getElementById("sidebar");
const overlay = document.getElementById("overlay");


if (mobileMenu) {

    mobileMenu.addEventListener("click", function () {

        sidebar.classList.toggle("open");
        overlay.classList.toggle("show");

    });

}


if (overlay) {

    overlay.addEventListener("click", function () {

        sidebar.classList.remove("open");
        overlay.classList.remove("show");

    });

}


/* =========================
   PRODUCT SEARCH
========================= */

const searchInput = document.getElementById("searchInput");
const table = document.getElementById("productTable");


if (searchInput && table) {

    searchInput.addEventListener("keyup", function () {

        const searchValue =
            searchInput.value.toLowerCase();

        const rows =
            table.querySelectorAll("tbody tr");


        rows.forEach(function (row) {

            const text =
                row.textContent.toLowerCase();

            if (text.includes(searchValue)) {

                row.style.display = "";

            } else {

                row.style.display = "none";

            }

        });

    });

}
