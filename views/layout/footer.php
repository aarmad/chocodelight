</main>
<footer>
    <div class="footer-grid">
        <div class="footer-col">
            <h3 class="brand" style="color: white; margin-bottom: 1.5rem;">
                <?php echo SITE_NAME; ?>
            </h3>
            <p>L'excellence du chocolat artisanal livré directement chez vous. Découvrez nos créations uniques à base de
                fèves de cacao sélectionnées.</p>
        </div>
        <div class="footer-col">
            <h4>Navigation</h4>
            <ul style="margin-top: 1rem;">
                <li><a href="index.php">Accueil</a></li>
                <li><a href="index.php?page=shop">Boutique</a></li>
                <li><a href="index.php?page=auth&action=login">Mon Compte</a></li>
                <li><a href="index.php?page=admin">Administration</a></li>
            </ul>
        </div>
        <div class="footer-col">
            <h4>Contact</h4>
            <ul style="margin-top: 1rem;">
                <li><i class="fa-solid fa-location-dot"></i> 123 Rue du Cacao, Paris</li>
                <li><i class="fa-solid fa-phone"></i> +33 1 23 45 67 89</li>
                <li><i class="fa-solid fa-envelope"></i> contact@chocodelight.fr</li>
            </ul>
        </div>
        <div class="footer-col">
            <h4>Suivez-nous</h4>
            <div class="social-icons" style="margin-top: 1rem; display: flex; gap: 1rem; font-size: 1.5rem;">
                <a href="#"><i class="fa-brands fa-instagram"></i></a>
                <a href="#"><i class="fa-brands fa-facebook"></i></a>
                <a href="#"><i class="fa-brands fa-pinterest"></i></a>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        <p>&copy;
            <?php echo date('Y'); ?>
            <?php echo SITE_NAME; ?>. Tous droits réservés. Créé avec passion pour le chocolat.
        </p>
    </div>
</footer>
<script src="assets/js/main.js"></script>
</body>

</html>