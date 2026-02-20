<?php
$page_title = "Gestion des Produits";
require_once 'views/admin/dashboard.php';
?>

<div style="background: white; border-radius: 15px; box-shadow: var(--shadow); padding: 2rem; margin-top: 2rem;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h3>Liste des produits</h3>
        <a href="index.php?page=admin&action=product_add" class="btn btn-primary"><i class="fa-solid fa-plus"></i>
            Ajouter un produit</a>
    </div>

    <table class="admin-table">
        <thead>
            <tr>
                <th>Image</th>
                <th>Nom</th>
                <th>Catégorie</th>
                <th>Prix</th>
                <th>Stock</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($products as $product): ?>
                <tr>
                    <td><img src="<?php echo $product['image'] ? 'uploads/' . $product['image'] : 'https://images.unsplash.com/photo-1548907040-4baa42d10919?ixlib=rb-4.0.3&auto=format&fit=crop&w=50&q=80'; ?>"
                            style="width: 40px; height: 40px; border-radius: 5px; object-fit: cover;"></td>
                    <td><strong>
                            <?php echo htmlspecialchars($product['name']); ?>
                        </strong></td>
                    <td>
                        <?php echo $product['category_name']; ?>
                    </td>
                    <td>
                        <?php echo number_format($product['price'], 2); ?> €
                    </td>
                    <td>
                        <span
                            style="display: inline-block; padding: 0.2rem 0.6rem; border-radius: 4px; font-size: 0.85rem; font-weight: 700; background: <?php echo $product['stock'] < 10 ? '#fee2e2; color: #dc2626;' : '#f0fdf4; color: #15803d;'; ?>">
                            <?php echo $product['stock']; ?>
                        </span>
                    </td>
                    <td>
                        <div style="display: flex; gap: 0.8rem;">
                            <a href="index.php?page=admin&action=product_edit&id=<?php echo $product['id']; ?>"
                                title="Modifier" style="color: #3498db;"><i class="fa-solid fa-pen-to-square"></i></a>
                            <a href="index.php?page=admin&action=product_delete&id=<?php echo $product['id']; ?>"
                                title="Supprimer" style="color: #e74c3c;"
                                onclick="return confirm('Supprimer ce produit ?')"><i class="fa-solid fa-trash"></i></a>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

</body>

</html>