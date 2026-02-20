<?php
class ShopController
{
    public function index()
    {
        $productModel = new Product();
        $category_slug = isset($_GET['category']) ? $_GET['category'] : null;
        $sort = isset($_GET['sort']) ? $_GET['sort'] : 'created_at DESC';

        // Sécuriser le tri
        $allowed_sorts = [
            'price_asc' => 'price ASC',
            'price_desc' => 'price DESC',
            'newest' => 'created_at DESC',
            'name_asc' => 'name ASC'
        ];
        $order_by = isset($allowed_sorts[$sort]) ? $allowed_sorts[$sort] : 'created_at DESC';

        $products = $productModel->getAll(null, $category_slug, $order_by);
        $categories = $productModel->getCategories();

        $title = "Boutique";
        require_once 'views/shop/index.php';
    }

    public function product()
    {
        $id = isset($_GET['id']) ? (int) $_GET['id'] : null;
        if (!$id) {
            header('Location: index.php?page=shop');
            exit;
        }

        $productModel = new Product();
        $product = $productModel->getById($id);

        if (!$product) {
            header('Location: index.php?page=shop');
            exit;
        }

        // Produits suggérés (même catégorie, exclure le produit actuel)
        $relatedProducts = $productModel->getAll(4, $product['category_slug']);
        $relatedProducts = array_filter($relatedProducts, function ($p) use ($id) {
            return $p['id'] != $id;
        });

        $title = $product['name'];
        require_once 'views/shop/product.php';
    }
}
?>