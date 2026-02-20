<?php require_once 'views/layout/header.php'; ?>

<section style="padding: 5rem 5%;">
    <h1 style="margin-bottom: 3rem; text-align: center;">Votre Panier Gourmet</h1>

    <?php if (empty($products)): ?>
        <div style="text-align: center; padding: 5rem 0;">
            <i class="fa-solid fa-cart-arrow-down" style="font-size: 5rem; color: #ddd; margin-bottom: 2rem;"></i>
            <h2>Votre panier est vide</h2>
            <p style="margin-bottom: 2rem; color: var(--text-light);">Il est temps de succomber à la tentation...</p>
            <a href="index.php?page=shop" class="btn btn-primary">Découvrir nos chocolats</a>
        </div>
    <?php else: ?>
        <div style="display: grid; grid-template-columns: 1fr 350px; gap: 4rem; max-width: 1200px; margin: 0 auto;">
            <!-- Cart Items -->
            <div>
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="border-bottom: 2px solid #eee; text-align: left;">
                            <th style="padding: 1rem 0;">Produit</th>
                            <th style="padding: 1rem 0;">Prix</th>
                            <th style="padding: 1rem 0;">Quantité</th>
                            <th style="padding: 1rem 0;">Sous-total</th>
                            <th style="padding: 1rem 0;"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($products as $product): ?>
                            <tr style="border-bottom: 1px solid #eee;">
                                <td style="padding: 2rem 0; display: flex; align-items: center; gap: 1.5rem;">
                                    <img src="<?php echo $product['image'] ? 'uploads/' . $product['image'] : 'https://images.unsplash.com/photo-1548907040-4baa42d10919?ixlib=rb-4.0.3&auto=format&fit=crop&w=100&q=80'; ?>"
                                        style="width: 80px; height: 80px; object-fit: cover; border-radius: 8px;">
                                    <div>
                                        <h4 style="margin-bottom: 0.3rem;"><a
                                                href="index.php?page=shop&action=product&id=<?php echo $product['id']; ?>">
                                                <?php echo $product['name']; ?>
                                            </a></h4>
                                        <span style="font-size: 0.8rem; color: var(--text-light);">Catégorie:
                                            <?php echo $product['category_name']; ?>
                                        </span>
                                    </div>
                                </td>
                                <td style="padding: 2rem 0;">
                                    <?php echo number_format($product['price'], 2); ?>
                                    <?php echo CURRENCY; ?>
                                </td>
                                <td style="padding: 2rem 0;">
                                    <form action="index.php?page=cart&action=update" method="POST"
                                        style="display: flex; align-items: center; border: 1px solid #ddd; border-radius: 5px; width: fit-content; padding: 2px;">
                                        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                        <input type="number" name="quantity" value="<?php echo $product['quantity']; ?>" min="1"
                                            onchange="this.form.submit()"
                                            style="width: 45px; border: none; text-align: center; font-weight: 600;">
                                    </form>
                                </td>
                                <td style="padding: 2rem 0; font-weight: 700;">
                                    <?php echo number_format($product['subtotal'], 2); ?>
                                    <?php echo CURRENCY; ?>
                                </td>
                                <td style="padding: 2rem 0; text-align: right;">
                                    <a href="index.php?page=cart&action=remove&id=<?php echo $product['id']; ?>"
                                        style="color: #e74c3c;"><i class="fa-solid fa-trash-can"></i></a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <div style="margin-top: 2rem;">
                    <a href="index.php?page=shop" style="color: var(--primary-color); font-weight: 600;"><i
                            class="fa-solid fa-arrow-left"></i> Continuer mes achats</a>
                </div>
            </div>

            <!-- Summary Table -->
            <div>
                <div
                    style="background: white; padding: 2.5rem; border-radius: 20px; box-shadow: var(--shadow); position: sticky; top: 120px;">
                    <h3 style="margin-bottom: 2rem; border-bottom: 1px solid #eee; padding-bottom: 1rem;">Récapitulatif</h3>

                    <div
                        style="display: flex; justify-content: space-between; margin-bottom: 1rem; color: var(--text-light);">
                        <span>Sous-total HT</span>
                        <span>
                            <?php echo number_format($total_ht, 2); ?>
                            <?php echo CURRENCY; ?>
                        </span>
                    </div>
                    <div
                        style="display: flex; justify-content: space-between; margin-bottom: 1rem; color: var(--text-light);">
                        <span>TVA (
                            <?php echo TAX_RATE * 100; ?>%)
                        </span>
                        <span>
                            <?php echo number_format($tva, 2); ?>
                            <?php echo CURRENCY; ?>
                        </span>
                    </div>
                    <div
                        style="display: flex; justify-content: space-between; margin-bottom: 2rem; border-top: 1px solid #eee; padding-top: 1.5rem; font-size: 1.4rem; font-weight: 700;">
                        <span>Total TTC</span>
                        <span style="color: var(--primary-color);">
                            <?php echo number_format($total_ttc, 2); ?>
                            <?php echo CURRENCY; ?>
                        </span>
                    </div>

                    <a href="index.php?page=checkout" class="btn btn-primary"
                        style="width: 100%; text-align: center; padding: 1rem;">Valider la commande</a>

                    <div
                        style="margin-top: 2rem; display: flex; justify-content: center; gap: 1rem; color: #888; font-size: 1.5rem;">
                        <i class="fa-brands fa-cc-visa"></i>
                        <i class="fa-brands fa-cc-mastercard"></i>
                        <i class="fa-brands fa-cc-paypal"></i>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</section>

<?php require_once 'views/layout/footer.php'; ?>