<?php require_once 'views/layout/header.php'; ?>

<!-- Hero Section -->
<section class="hero"
    style="background-image: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('https://images.unsplash.com/photo-1548907040-4baa42d10919?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');">
    <div class="hero-content">
        <h1>L'Art du Chocolat d'Exception</h1>
        <p style="font-size: 1.2rem; margin-bottom: 2rem; max-width: 600px; margin-left: auto; margin-right: auto;">
            Découvrez nos créations artisanales élaborées avec les meilleures fèves de cacao au monde.</p>
        <a href="index.php?page=shop" class="btn btn-primary">Découvrir la Collection</a>
    </div>
</section>

<!-- Categories Section -->
<section style="padding: 4rem 5%;">
    <h2 style="text-align: center; margin-bottom: 3rem;">Nos Univers Chocolatés</h2>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem;">
        <?php foreach ($categories as $category): ?>
            <a href="index.php?page=shop&category=<?php echo $category['slug']; ?>"
                style="display: block; position: relative; height: 300px; border-radius: 15px; overflow: hidden; group">
                <img src="https://images.unsplash.com/photo-1606312619070-d48b4c652a52?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
                    alt="<?php echo $category['name']; ?>"
                    style="width: 100%; height: 100%; object-fit: cover; transition: 0.5s;">
                <div
                    style="position: absolute; inset: 0; background: rgba(0,0,0,0.4); display: flex; align-items: center; justify-content: center; color: white;">
                    <h3 style="color: white; font-size: 1.8rem;">
                        <?php echo $category['name']; ?>
                    </h3>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
</section>

<!-- Featured Products -->
<section style="padding: 4rem 5%; background: #fdf2e9;">
    <h2 style="text-align: center; margin-bottom: 3rem;">Nos Best-Sellers</h2>
    <div class="products-grid">
        <?php if (!empty($featuredProducts)): ?>
            <?php foreach ($featuredProducts as $product): ?>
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
            <p style="text-align: center; grid-column: 1 / -1;">Bientôt de retour avec de délicieuses nouveautés !</p>
        <?php endif; ?>
    </div>
    <div style="text-align: center; margin-top: 3rem;">
        <a href="index.php?page=shop" class="btn btn-outline">Voir tout le catalogue</a>
    </div>
</section>

<!-- Why Us Section -->
<section
    style="padding: 6rem 5%; display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 4rem; align-items: center;">
    <div>
        <h2 style="margin-bottom: 2rem; font-size: 2.5rem;">Pourquoi choisir ChocoDelight ?</h2>
        <div style="margin-bottom: 2rem;">
            <h4 style="margin-bottom: 0.5rem;"><i class="fa-solid fa-leaf" style="color: #4b2e2a;"></i> Cacao Éthique
            </h4>
            <p>Nous travaillons directement avec des coopératives assurant une juste rémunération aux producteurs.</p>
        </div>
        <div style="margin-bottom: 2rem;">
            <h4 style="margin-bottom: 0.5rem;"><i class="fa-solid fa-medal" style="color: #4b2e2a;"></i> Savoir-faire
                Artisanal</h4>
            <p>Chaque chocolat est fabriqué à la main dans notre atelier parisien selon des méthodes traditionnelles.
            </p>
        </div>
        <div style="margin-bottom: 2rem;">
            <h4 style="margin-bottom: 0.5rem;"><i class="fa-solid fa-truck-fast" style="color: #4b2e2a;"></i> Fraîcheur
                Garantie</h4>
            <p>Vos commandes sont préparées le jour de l'expédition pour préserver tous les arômes du cacao.</p>
        </div>
    </div>
    <div
        style="border-radius: 30px; overflow: hidden; height: 500px; box-shadow: 20px 20px 0px var(--secondary-color);">
        <img src="uploads/artisanal.jpg" alt="Chocolat artisanal" style="width: 100%; height: 100%; object-fit: cover;">
    </div>
</section>

<?php require_once 'views/layout/footer.php'; ?>