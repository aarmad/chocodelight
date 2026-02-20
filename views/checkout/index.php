<?php require_once 'views/layout/header.php'; ?>

<section style="padding: 5rem 5%;">
    <h1 style="text-align: center; margin-bottom: 3rem;">Finalisation de la commande</h1>

    <div style="max-width: 900px; margin: 0 auto; display: grid; grid-template-columns: 1fr 300px; gap: 4rem;">
        <!-- Checkout Form -->
        <form action="index.php?page=checkout&action=confirm" method="POST">
            <h3 style="margin-bottom: 1.5rem; border-bottom: 1px solid #eee; padding-bottom: 1rem;">Adresse de livraison
            </h3>

            <div class="form-group">
                <label for="address">Adresse</label>
                <input type="text" name="address" id="address" required placeholder="123 Rue du Chocolat">
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label for="city">Ville</label>
                    <input type="text" name="city" id="city" required>
                </div>
                <div class="form-group">
                    <label for="zip">Code Postal</label>
                    <input type="text" name="zip" id="zip" required>
                </div>
            </div>

            <h3 style="margin-top: 3rem; margin-bottom: 1.5rem; border-bottom: 1px solid #eee; padding-bottom: 1rem;">
                Paiement Sécurisé</h3>
            <p style="margin-bottom: 1.5rem; font-size: 0.9rem; color: var(--text-light);">
                <i class="fa-solid fa-lock"></i> Vous allez être redirigé vers l'interface sécurisée de
                <strong>Stripe</strong> pour finaliser votre paiement.
            </p>

            <div
                style="background: #f9f9f9; padding: 1.5rem; border-radius: 10px; margin-bottom: 2rem; display: flex; align-items: center; gap: 1rem;">
                <i class="fa-brands fa-cc-stripe" style="font-size: 2rem; color: #635bff;"></i>
                <span style="font-size: 0.85rem; color: #666;">Paiement SSL 100% sécurisé</span>
            </div>

            <button type="submit" class="btn btn-primary"
                style="width: 100%; padding: 1.2rem; display: flex; justify-content: space-between; align-items: center;">
                <span>Procéder au paiement</span>
                <span style="font-weight: 700;">
                    <?php echo number_format($total, 2); ?> <?php echo CURRENCY; ?>
                </span>
            </button>
        </form>

        <!-- Order Summary -->
        <aside>
            <div style="background: #fdf2e9; padding: 2rem; border-radius: 15px;">
                <h4 style="margin-bottom: 1.5rem;">Votre commande</h4>
                <div style="display: flex; flex-direction: column; gap: 1rem;">
                    <?php foreach ($items as $item): ?>
                        <div style="display: flex; justify-content: space-between; font-size: 0.9rem;">
                            <span>
                                <?php echo $item['quantity']; ?>x
                                <?php echo $item['name']; ?>
                            </span>
                            <span style="font-weight: 700;">
                                <?php echo number_format($item['price'] * $item['quantity'], 2); ?> €
                            </span>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div
                    style="margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid #ddd; display: flex; justify-content: space-between; font-weight: 700;">
                    <span>Total</span>
                    <span>
                        <?php echo number_format($total, 2); ?>
                        <?php echo CURRENCY; ?>
                    </span>
                </div>
            </div>
        </aside>
    </div>
</section>

<?php require_once 'views/layout/footer.php'; ?>