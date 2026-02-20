<?php
class AccountController
{
    public function index()
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?page=auth&action=login');
            exit;
        }

        $userModel = new User();
        $user = $userModel->getById($_SESSION['user_id']);
        $orders = $userModel->getOrders($_SESSION['user_id']);

        $title = "Mon Compte";
        require_once 'views/account/index.php';
    }
}
?>