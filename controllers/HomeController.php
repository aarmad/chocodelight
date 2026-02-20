<?php
class HomeController
{
    public function index()
    {
        $productModel = new Product();
        $featuredProducts = $productModel->getAll(4);
        $categories = $productModel->getCategories();

        $title = "Accueil";
        require_once 'views/home/index.php';
    }
}
?>