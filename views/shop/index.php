<?php require_once 'views/layout/header.php'; ?>

<section style="padding: 3rem 5%; background: var(--primary-color); color: white; text-align: center;">
    <h1 style="color: white; font-size: 3rem;">Notre Boutique</h1>
    <p>Le paradis des amateurs de cacao</p>
</section>

<section style="padding: 3rem 5%; display: grid; grid-template-columns: 250px 1fr; gap: 3rem;">
    <!-- Sidebar Filters -->
    <aside>
        <div style="background: white; padding: 2rem; border-radius: 15px; box-shadow: var(--shadow);">
            <h3 style="margin-bottom: 1.5rem; font-size: 1.2rem;">Catégories</h3>
            <ul style="display: flex; flex-direction: column; gap: 0.8rem;">
                <li><a href="index.php?page=shop"
                        style="<?php echo !isset($_GET['category']) ? 'color: var(--secondary-color); font-weight: 700;' : ''; ?>">Toutes
                        les catégories</a></li>
                <?php foreach ($categories as $category): ?>
                    <li>
                        <a href="index.php?page=shop&category=<?php echo $category['slug']; ?>"
                            style="<?php echo (isset($_GET['category']) && $_GET['category'] == $category['slug']) ? 'color: var(--secondary-color); font-weight: 700;' : ''; ?>">
                            <?php echo $category['name']; ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>

            <h3 style="margin-top: 2.5rem; margin-bottom: 1.5rem; font-size: 1.2rem;">Trier par</h3>
            <form action="index.php" method="GET">
                <input type="hidden" name="page" value="shop">
                <?php if (isset($_GET['category'])): ?>
                    <input type="hidden" name="category" value="<?php echo htmlspecialchars($_GET['category']); ?>">
                <?php endif; ?>
                <select name="sort" onchange="this.form.submit()"
                    style="width: 100%; padding: 0.8rem; border-radius: 8px; border: 1px solid #ddd;">
                    <option value="newest" <?php echo (isset($_GET['sort']) && $_GET['sort'] == 'newest') ? 'selected' : ''; ?>>Nouveautés</option>
                    <option value="price_asc" <?php echo (isset($_GET['sort']) && $_GET['sort'] == 'price_asc') ? 'selected' : ''; ?>>Prix croissant</option>
                    <option value="price_desc" <?php echo (isset($_GET['sort']) && $_GET['sort'] == 'price_desc') ? 'selected' : ''; ?>>Prix décroissant</option>
                    <option value="name_asc" <?php echo (isset($_GET['sort']) && $_GET['sort'] == 'name_asc') ? 'selected' : ''; ?>>Nom A-Z</option>
                </select>
            </form>
        </div>
    </aside>

    <!-- Product Listing -->
    <div class="products-grid" style="padding: 0;">
        <?php if (!empty($products)): ?>
            <?php foreach ($products as $product): ?>
                <div class="product-card">
                    <a href="index.php?page=shop&action=product&id=<?php echo $product['id']; ?>">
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
                        <img src="<?php echo $src; ?>" alt="<?php echo $product['name']; ?>" class="product-image">
                    </a>
                    <div class="product-info">
                        <span class="product-category">
                            <?php echo $product['category_name']; ?>
                        </span>
                        <h3 class="product-name">
                            <?php echo $product['name']; ?>
                        </h3>
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 1rem;">
                            <span class="product-price">
                                <?php echo number_format($product['price'], 2); ?>
                                <?php echo CURRENCY; ?>
                            </span>
                            <form action="index.php?page=cart&action=add" method="POST">
                                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" class="btn btn-primary" style="padding: 0.5rem 1rem;"><i
                                        class="fa-solid fa-plus"></i></button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div style="grid-column: 1 / -1; text-align: center; padding: 4rem;">
                <i class="fa-solid fa-cookie-bite" style="font-size: 4rem; color: #ddd; margin-bottom: 2rem;"></i>
                <h2>Aucun produit trouvé</h2>
                <p>Réessayez avec d'autres filtres ou revenez plus tard.</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once 'views/layout/footer.php'; ?>