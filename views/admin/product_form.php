<?php
$page_title = isset($product) ? "Modifier le produit" : "Ajouter un produit";
require_once 'views/admin/dashboard.php';
?>

<div
    style="background: white; border-radius: 15px; box-shadow: var(--shadow); padding: 3rem; margin-top: 2rem; max-width: 800px;">
    <form action="" method="POST" enctype="multipart/form-data">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
            <div class="form-group">
                <label for="name">Nom du produit</label>
                <input type="text" name="name" id="name"
                    value="<?php echo isset($product) ? htmlspecialchars($product['name']) : ''; ?>" required>
            </div>

            <div class="form-group">
                <label for="category_id">Catégorie</label>
                <select name="category_id" id="category_id" required
                    style="width: 100%; padding: 0.8rem; border-radius: 8px; border: 1px solid #ddd;">
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo $cat['id']; ?>" <?php echo (isset($product) && $product['category_id'] == $cat['id']) ? 'selected' : ''; ?>>
                            <?php echo $cat['name']; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label for="description">Description</label>
            <textarea name="description" id="description" rows="5" required
                style="width: 100%; padding: 0.8rem; border-radius: 8px; border: 1px solid #ddd;"><?php echo isset($product) ? htmlspecialchars($product['description']) : ''; ?></textarea>
        </div>

        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem;">
            <div class="form-group">
                <label for="price">Prix (€)</label>
                <input type="number" name="price" id="price" step="0.01"
                    value="<?php echo isset($product) ? $product['price'] : ''; ?>" required>
            </div>
            <div class="form-group">
                <label for="stock">Stock</label>
                <input type="number" name="stock" id="stock"
                    value="<?php echo isset($product) ? $product['stock'] : ''; ?>" required>
            </div>
            <div class="form-group">
                <label for="weight">Poids (g)</label>
                <input type="number" name="weight" id="weight"
                    value="<?php echo isset($product) ? $product['weight'] : ''; ?>" required>
            </div>
        </div>

        <div class="form-group">
            <label for="image">Image du produit</label>
            <?php if (isset($product) && $product['image']): ?>
                <div style="margin-bottom: 1rem;">
                    <img src="uploads/<?php echo $product['image']; ?>" style="width: 100px; border-radius: 8px;">
                    <p style="font-size: 0.8rem; color: #888;">Image actuelle</p>
                </div>
            <?php endif; ?>
            <input type="file" name="image" id="image">
        </div>

        <div style="margin-top: 2rem; display: flex; gap: 1rem;">
            <button type="submit" class="btn btn-primary">Enregistrer le produit</button>
            <a href="index.php?page=admin&action=products" class="btn btn-outline"
                style="background: white;">Annuler</a>
        </div>
    </form>
</div>

</body>

</html>