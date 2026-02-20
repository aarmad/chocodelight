<?php
class AuthController
{
    public function login()
    {
        if (isset($_SESSION['user_id'])) {
            header('Location: index.php?page=account');
            exit;
        }

        $error = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'];
            $password = $_POST['password'];

            $userModel = new User();
            $user = $userModel->login($email, $password);

            if ($user) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['first_name'];
                header('Location: index.php?page=account');
                exit;
            } else {
                $error = "Identifiants incorrects.";
            }
        }

        $title = "Connexion";
        require_once 'views/auth/login.php';
    }

    public function register()
    {
        if (isset($_SESSION['user_id'])) {
            header('Location: index.php?page=account');
            exit;
        }

        $error = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $first_name = $_POST['first_name'];
            $last_name = $_POST['last_name'];
            $email = $_POST['email'];
            $password = $_POST['password'];

            $userModel = new User();
            try {
                if ($userModel->register($first_name, $last_name, $email, $password)) {
                    $user = $userModel->login($email, $password);
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_name'] = $user['first_name'];
                    header('Location: index.php?page=account');
                    exit;
                }
            } catch (Exception $e) {
                $error = "Cette adresse email est déjà utilisée.";
            }
        }

        $title = "Inscription";
        require_once 'views/auth/register.php';
    }

    public function logout()
    {
        unset($_SESSION['user_id']);
        unset($_SESSION['user_name']);
        session_destroy();
        header('Location: index.php');
        exit;
    }
}
?>