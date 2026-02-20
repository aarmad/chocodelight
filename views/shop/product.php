<?php require_once 'views/layout/header.php'; ?>

<section style="padding: 5rem 5%;">
    <div
        style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 5rem; max-width: 1200px; margin: 0 auto;">
        <!-- Product Image -->
        <div style="border-radius: 20px; overflow: hidden; box-shadow: var(--shadow);">
            <?php
            $img = trim($product['image']);
            if ($img && strpos($img, 'http') === 0) {
                $src = $img;
            } elseif ($img) {
                $src = 'uploads/' . $img;
            } else {
                $src = 'https://images.unsplash.com/photo-1548907040-4baa42d10919?auto=format&fit=crop&w=800&q=80';
            }
            ?>
            <img src="<?php echo $src; ?>" alt="<?php echo $product['name']; ?>"
                style="width: 100%; height: auto; display: block;">
        </div>

        <!-- Product Details -->
        <div>
            <nav style="margin-bottom: 2rem; font-size: 0.9rem; color: var(--text-light);">
                <a href="index.php?page=shop">Boutique</a> /
                <a href="index.php?page=shop&category=<?php echo $product['category_id']; ?>">
                    <?php echo $product['category_name']; ?>
                </a> /
                <?php echo $product['name']; ?>
            </nav>

            <h1 style="font-size: 3rem; margin-bottom: 1rem;">
                <?php echo $product['name']; ?>
            </h1>
            <p style="font-size: 1.8rem; font-weight: 700; color: var(--primary-color); margin-bottom: 2rem;">
                <?php echo number_format($product['price'], 2); ?>
                <?php echo CURRENCY; ?>
            </p>

            <div
                style="margin-bottom: 2rem; border-top: 1px solid #eee; border-bottom: 1px solid #eee; padding: 2rem 0;">
                <h4 style="margin-bottom: 1rem;">Description</h4>
                <p>
                    <?php echo nl2br(htmlspecialchars($product['description'])); ?>
                </p>
            </div>

            <div style="margin-bottom: 2rem; display: flex; gap: 2rem; font-size: 0.9rem; color: var(--text-light);">
                <span><i class="fa-solid fa-weight-hanging"></i> Poids :
                    <?php echo $product['weight']; ?>g
                </span>
                <span><i class="fa-solid fa-box"></i> Stock :
                    <?php echo $product['stock']; ?> unités
                </span>
            </div>

            <form action="index.php?page=cart&action=add" method="POST" style="display: flex; gap: 1rem;">
                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                <div
                    style="display: flex; align-items: center; border: 1px solid #ddd; border-radius: 50px; padding: 0.2rem;">
                    <button type="button" onclick="decrement()"
                        style="background: none; border: none; padding: 0.5rem 1rem; cursor: pointer;"><i
                            class="fa-solid fa-minus"></i></button>
                    <input type="number" name="quantity" id="quantity" value="1" min="1"
                        max="<?php echo $product['stock']; ?>"
                        style="width: 50px; text-align: center; border: none; font-weight: 700;">
                    <button type="button" onclick="increment()"
                        style="background: none; border: none; padding: 0.5rem 1rem; cursor: pointer;"><i
                            class="fa-solid fa-plus"></i></button>
                </div>
                <button type="submit" class="btn btn-primary" style="flex: 1;">Ajouter au panier</button>
            </form>

            <div style="margin-top: 3rem; display: grid; grid-template-columns: repeat(2, 1fr); gap: 1rem;">
                <div
                    style="background: #fdf2e9; padding: 1.5rem; border-radius: 12px; display: flex; align-items: center; gap: 1rem;">
                    <i class="fa-solid fa-truck" style="font-size: 1.5rem; color: var(--primary-color);"></i>
                    <div>
                        <p style="font-weight: 700; font-size: 0.9rem;">Livraison Offerte</p>
                        <p style="font-size: 0.8rem;">Dès 50 € d'achat</p>
                    </div>
                </div>
                <div
                    style="background: #fdf2e9; padding: 1.5rem; border-radius: 12px; display: flex; align-items: center; gap: 1rem;">
                    <i class="fa-solid fa-shield-halved" style="font-size: 1.5rem; color: var(--primary-color);"></i>
                    <div>
                        <p style="font-weight: 700; font-size: 0.9rem;">Paiement Sécurisé</p>
                        <p style="font-size: 0.8rem;">SSL & 3D Secure</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Related Products -->
<?php if (!empty($relatedProducts)): ?>
    <section style="padding: 0 5% 5rem 5%;">
        <h2 style="text-align: center; margin-bottom: 3rem;">Vous aimerez aussi</h2>
        <div class="products-grid">
            <?php foreach ($relatedProducts as $relProduct): ?>
                <div class="product-card">
                    <a href="index.php?page=shop&action=product&id=<?php echo $relProduct['id']; ?>">
                        <?php
                        $relImg = trim($relProduct['image']);
                        if ($relImg && strpos($relImg, 'http') === 0) {
                            $relSrc = $relImg;
                        } elseif ($relImg) {
                            $relSrc = 'uploads/' . $relImg;
                        } else {
                            $relSrc = 'https://images.unsplash.com/photo-1548907040-4baa42d10919?auto=format&fit=crop&w=800&q=80';
                        }
                        ?>
                        <img src="<?php echo $relSrc; ?>" alt="<?php echo $relProduct['name']; ?>" class="product-image">
                    </a>
                    <div class="product-info">
                        <span class="product-category"><?php echo $relProduct['category_name']; ?></span>
                        <h3 class="product-name"><?php echo $relProduct['name']; ?></h3>
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 1rem;">
                            <span class="product-price">
                                <?php echo number_format($relProduct['price'], 2); ?>         <?php echo CURRENCY; ?>
                            </span>
                            <a href="index.php?page=shop&action=product&id=<?php echo $relProduct['id']; ?>"
                                class="btn btn-outline" style="padding: 0.5rem 1rem;">Voir</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
<?php endif; ?>

<script>
    function increment() {
        const input = document.getElementById('quantity');
        const max = parseInt(input.getAttribute('max'));
        if (parseInt(input.value) < max) input.value = parseInt(input.value) + 1;
    }
    function decrement() {
        const input = document.getElementById('quantity');
        if (parseInt(input.value) > 1) input.value = parseInt(input.value) - 1;
    }
</script>

<?php require_once 'views/layout/footer.php'; ?>