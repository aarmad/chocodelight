<?php
class AdminController
{
    public function index()
    {
        $action = isset($_GET['action']) ? $_GET['action'] : 'dashboard';

        if ($action === 'login') {
            $this->login();
            return;
        }

        // Vérification session admin
        if (!isset($_SESSION['admin_id'])) {
            header('Location: index.php?page=admin&action=login');
            exit;
        }

        switch ($action) {
            case 'products':
                $this->products();
                break;
            case 'product_add':
                $this->productAdd();
                break;
            case 'product_edit':
                $this->productEdit();
                break;
            case 'product_delete':
                $this->productDelete();
                break;
            case 'orders':
                $this->orders();
                break;
            case 'logout':
                $this->logout();
                break;
            default:
                $this->dashboard();
                break;
        }
    }

    private function login()
    {
        $error = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = $_POST['username'];
            $password = $_POST['password'];

            $adminModel = new Admin();
            $admin = $adminModel->login($username, $password);

            if ($admin) {
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_user'] = $admin['username'];
                header('Location: index.php?page=admin');
                exit;
            } else {
                $error = "Identifiants admin incorrects.";
            }
        }
        require_once 'views/admin/login.php';
    }

    private function dashboard()
    {
        $adminModel = new Admin();
        $stats = $adminModel->getDashboardStats();
        require_once 'views/admin/dashboard.php';
    }

    private function products()
    {
        $productModel = new Product();
        $products = $productModel->getAll();
        require_once 'views/admin/products.php';
    }

    private function productAdd()
    {
        $productModel = new Product();
        $categories = $productModel->getCategories();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $image = $this->uploadImage();

            $data = [
                'name' => $_POST['name'],
                'slug' => $this->slugify($_POST['name']),
                'description' => $_POST['description'],
                'price' => $_POST['price'],
                'stock' => $_POST['stock'],
                'weight' => $_POST['weight'],
                'category_id' => $_POST['category_id'],
                'image' => $image
            ];

            if ($productModel->create($data)) {
                header('Location: index.php?page=admin&action=products');
                exit;
            }
        }
        require_once 'views/admin/product_form.php';
    }

    private function productEdit()
    {
        $id = (int) $_GET['id'];
        $productModel = new Product();
        $product = $productModel->getById($id);
        $categories = $productModel->getCategories();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'name' => $_POST['name'],
                'slug' => $this->slugify($_POST['name']),
                'description' => $_POST['description'],
                'price' => $_POST['price'],
                'stock' => $_POST['stock'],
                'weight' => $_POST['weight'],
                'category_id' => $_POST['category_id']
            ];

            $newImage = $this->uploadImage();
            if ($newImage) {
                $data['image'] = $newImage;
            }

            if ($productModel->update($id, $data)) {
                header('Location: index.php?page=admin&action=products');
                exit;
            }
        }
        require_once 'views/admin/product_form.php';
    }

    private function productDelete()
    {
        $id = (int) $_GET['id'];
        $productModel = new Product();
        $productModel->delete($id);
        header('Location: index.php?page=admin&action=products');
        exit;
    }

    private function orders()
    {
        $orderModel = new Order();
        $orders = $orderModel->getAll();
        require_once 'views/admin/orders.php';
    }

    private function logout()
    {
        unset($_SESSION['admin_id']);
        unset($_SESSION['admin_user']);
        header('Location: index.php');
        exit;
    }

    private function uploadImage()
    {
        if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
            $allowed = ['jpg', 'jpeg', 'png', 'webp'];
            $filename = $_FILES['image']['name'];
            $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

            if (in_array($ext, $allowed)) {
                $newName = uniqid() . '.' . $ext;
                if (!is_dir('uploads'))
                    mkdir('uploads');
                move_uploaded_file($_FILES['image']['tmp_name'], 'uploads/' . $newName);
                return $newName;
            }
        }
        return null;
    }

    private function slugify($text)
    {
        $text = preg_replace('~[^\pL\d]+~u', '-', $text);
        $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
        $text = preg_replace('~[^-\w]+~', '', $text);
        $text = trim($text, '-');
        $text = preg_replace('~-+~', '-', $text);
        $text = strtolower($text);
        return $text ?: 'n-a';
    }
}
?>