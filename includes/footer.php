
</div><!-- /.container -->

<script>
    // Disparition automatique des messages de succès après 3 secondes
    setTimeout(function () {
        document.querySelectorAll(".alert-success").forEach(function (a) {
            a.style.transition = "opacity 0.5s";
            a.style.opacity = "0";
            setTimeout(function () { a.style.display = "none"; }, 500);
        });

        // Nettoyer l'URL (enlever ?success=...)
        if (window.location.search.includes("success=")) {
            window.history.replaceState({}, document.title, window.location.pathname);
        }
    }, 3000);
</script>

<script src="../assets/js/script.js"></script>

</body>
</html>
