/*
    Fichier : assets/js/script.js
    Rôle    : recherche en direct dans les tableaux.
*/

const searchInput = document.getElementById("searchInput");
const tableRows   = document.querySelectorAll("#reservationTable tr");

if (searchInput && tableRows.length > 0) {
    searchInput.addEventListener("keyup", function () {
        const searchValue = searchInput.value.toLowerCase().trim();

        tableRows.forEach(function (row) {
            const rowText = row.textContent.toLowerCase();
            row.style.display = rowText.includes(searchValue) ? "" : "none";
        });
    });
}
