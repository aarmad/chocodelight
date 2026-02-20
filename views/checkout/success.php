<?php require_once 'views/layout/header.php'; ?>

<section style="padding: 10rem 5%; text-align: center;">
    <div
        style="background: white; max-width: 600px; margin: 0 auto; padding: 4rem; border-radius: 30px; box-shadow: var(--shadow);">
        <i class="fa-solid fa-circle-check" style="font-size: 5rem; color: #2ecc71; margin-bottom: 2rem;"></i>
        <h1 style="margin-bottom: 1rem;">Merci pour votre gourmandise !</h1>
        <p style="font-size: 1.2rem; color: var(--text-light); margin-bottom: 2rem;">Votre commande <strong>#
                <?php echo $orderNumber; ?>
            </strong> a été validée avec succès.</p>
        <p style="margin-bottom: 3rem;">Vous recevrez bientôt un email de confirmation avec les détails de votre
            livraison.</p>

        <div style="display: flex; gap: 1rem; justify-content: center;">
            <a href="index.php?page=account" class="btn btn-outline">Voir ma commande</a>
            <a href="index.php?page=shop" class="btn btn-primary">Retour à la boutique</a>
        </div>
    </div>
</section>

<?php require_once 'views/layout/footer.php'; ?>