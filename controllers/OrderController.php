<?php
class OrderController
{
    public function index()
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?page=auth&action=login');
            exit;
        }

        if (empty($_SESSION['cart'])) {
            header('Location: index.php?page=shop');
            exit;
        }

        // Récupérer les données du panier pour affichage
        $productModel = new Product();
        $items = [];
        $total = 0;
        foreach ($_SESSION['cart'] as $id => $quantity) {
            $product = $productModel->getById($id);
            if ($product) {
                $product['quantity'] = $quantity;
                $items[] = $product;
                $total += $product['price'] * $quantity;
            }
        }

        $title = "Validation de commande";
        require_once 'views/checkout/index.php';
    }

    public function confirm()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['user_id'])) {
            $address = $_POST['address'] . ', ' . $_POST['city'] . ' ' . $_POST['zip'];

            $productModel = new Product();
            $line_items = [];

            foreach ($_SESSION['cart'] as $id => $quantity) {
                $product = $productModel->getById($id);
                if ($product) {
                    $line_items[] = [
                        'price_data' => [
                            'currency' => 'eur',
                            'product_data' => [
                                'name' => $product['name'],
                            ],
                            'unit_amount' => $product['price'] * 100,
                        ],
                        'quantity' => $quantity,
                    ];
                }
            }

            try {
                $_SESSION['checkout_address'] = $address;
                \Stripe\Stripe::setApiKey(trim(STRIPE_SECRET_KEY));

                $session = \Stripe\Checkout\Session::create([
                    'payment_method_types' => ['card'],
                    'line_items' => $line_items,
                    'mode' => 'payment',
                    'success_url' => BASE_URL . '/index.php?page=checkout&action=success&session_id={CHECKOUT_SESSION_ID}',
                    'cancel_url' => BASE_URL . '/index.php?page=checkout',
                ]);

                header("Location: " . $session->url);
                exit;
            } catch (Exception $e) {
                die("Erreur Stripe : " . $e->getMessage());
            }
        } else {
            header('Location: index.php?page=checkout');
            exit;
        }
    }

    public function success()
    {
        if (!isset($_SESSION['user_id']) || empty($_SESSION['cart']) || !isset($_GET['session_id'])) {
            header('Location: index.php');
            exit;
        }

        $address = isset($_SESSION['checkout_address']) ? $_SESSION['checkout_address'] : 'Adresse non précisée';

        $productModel = new Product();
        $items = [];
        $total = 0;
        foreach ($_SESSION['cart'] as $id => $quantity) {
            $product = $productModel->getById($id);
            if ($product) {
                $product['quantity'] = $quantity;
                $items[] = $product;
                $total += $product['price'] * $quantity;
            }
        }

        $orderModel = new Order();
        $orderNumber = $orderModel->create($_SESSION['user_id'], $total, $address, $items);

        if ($orderNumber) {
            unset($_SESSION['cart']);
            unset($_SESSION['checkout_address']);
            $title = "Commande confirmée";
            require_once 'views/checkout/success.php';
        } else {
            die("Erreur lors de la création de la commande.");
        }
    }
}
?>