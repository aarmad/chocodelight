<?php
class CartController
{
    public function index()
    {
        $cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
        $products = [];
        $total = 0;

        if (!empty($cart)) {
            $productModel = new Product();
            foreach ($cart as $id => $quantity) {
                $product = $productModel->getById($id);
                if ($product) {
                    $product['quantity'] = $quantity;
                    $product['subtotal'] = $product['price'] * $quantity;
                    $products[] = $product;
                    $total += $product['subtotal'];
                }
            }
        }

        $tva = $total * TAX_RATE;
        $total_ttc = $total; // On considère que les prix produits sont TTC pour simplifier, ou on ajoute la TVA si prix HT
        // Pour suivre la consigne "Calcul automatique : sous-total, TVA, total TTC"
        // Disons que prix = HT, total_ttc = total_ht + tva
        $total_ht = $total / (1 + TAX_RATE);
        $tva = $total - $total_ht;

        $title = "Mon Panier";
        require_once 'views/cart/index.php';
    }

    public function add()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = (int) $_POST['product_id'];
            $quantity = (int) $_POST['quantity'];

            if (!isset($_SESSION['cart'])) {
                $_SESSION['cart'] = [];
            }

            if (isset($_SESSION['cart'][$id])) {
                $_SESSION['cart'][$id] += $quantity;
            } else {
                $_SESSION['cart'][$id] = $quantity;
            }
        }
        header('Location: index.php?page=cart');
        exit;
    }

    public function remove()
    {
        $id = (int) $_GET['id'];
        if (isset($_SESSION['cart'][$id])) {
            unset($_SESSION['cart'][$id]);
        }
        header('Location: index.php?page=cart');
        exit;
    }

    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = (int) $_POST['product_id'];
            $quantity = (int) $_POST['quantity'];

            if ($quantity > 0) {
                $_SESSION['cart'][$id] = $quantity;
            } else {
                unset($_SESSION['cart'][$id]);
            }
        }
        header('Location: index.php?page=cart');
        exit;
    }
}
?>