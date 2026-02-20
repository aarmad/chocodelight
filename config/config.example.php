<?php
// Configuration de la base de données
define('DB_HOST', 'localhost');
define('DB_NAME', 'chocolate_db');
define('DB_USER', 'root');
define('DB_PASS', '');

// Paramètres du site
define('SITE_NAME', 'ChocoDelight');
define('BASE_URL', 'http://localhost/chocolate'); // À adapter selon l'URL locale
define('CURRENCY', '€');

// TVA
define('TAX_RATE', 0.20); // 20%

// Démarrer la session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Autoload simple (pour charger les classes automatiquement)
spl_autoload_register(function ($class_name) {
    if (file_exists(__DIR__ . '/../controllers/' . $class_name . '.php')) {
        require_once __DIR__ . '/../controllers/' . $class_name . '.php';
    } elseif (file_exists(__DIR__ . '/../models/' . $class_name . '.php')) {
        require_once __DIR__ . '/../models/' . $class_name . '.php';
    }
});

// Composer Autoload (Stripe, etc.)
if (file_exists(__DIR__ . '/../vendor/autoload.php')) {
    require_once __DIR__ . '/../vendor/autoload.php';
}

// Stripe Configuration — Remplacer par vos clés disponibles sur https://dashboard.stripe.com/apikeys
define('STRIPE_PUBLIC_KEY', 'YOUR_STRIPE_PUBLIC_KEY');
define('STRIPE_SECRET_KEY', 'YOUR_STRIPE_SECRET_KEY');
?>