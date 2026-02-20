<?php
require_once 'config/config.php';
require_once 'models/Database.php';

$db = Database::getInstance();
$stmt = $db->query("SELECT id, name, slug, image FROM products");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($products as $p) {
    echo "ID: " . $p['id'] . " | Slug: [" . $p['slug'] . "] | Name: " . $p['name'] . " | Image: " . $p['image'] . "\n";
}
