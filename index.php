<?php
require_once 'config/config.php';

// Router simple
$page = isset($_GET['page']) ? $_GET['page'] : 'home';
$action = isset($_GET['action']) ? $_GET['action'] : 'index';

// Routage basique
switch ($page) {
    case 'home':
        $controller = new HomeController();
        $controller->index();
        break;

    case 'shop':
        $controller = new ShopController();
        if ($action === 'product') {
            $controller->product();
        } else {
            $controller->index();
        }
        break;

    case 'cart':
        $controller = new CartController();
        if ($action === 'add') {
            $controller->add();
        } elseif ($action === 'remove') {
            $controller->remove();
        } elseif ($action === 'update') {
            $controller->update();
        } else {
            $controller->index();
        }
        break;

    case 'auth':
        $controller = new AuthController();
        if ($action === 'login') {
            $controller->login();
        } elseif ($action === 'register') {
            $controller->register();
        } elseif ($action === 'logout') {
            $controller->logout();
        }
        break;

    case 'account':
        $controller = new AccountController();
        $controller->index();
        break;

    case 'checkout':
        $controller = new OrderController();
        if ($action === 'confirm') {
            $controller->confirm();
        } elseif ($action === 'success') {
            $controller->success();
        } else {
            $controller->index();
        }
        break;

    case 'admin':
        // Sécurité admin basique
        $controller = new AdminController();
        // Le contrôleur admin gérera ses propres actions
        $controller->index();
        break;

    default:
        $controller = new HomeController();
        $controller->index();
        break;
}
?>