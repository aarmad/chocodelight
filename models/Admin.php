<?php
require_once 'Database.php';

class Admin
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function login($username, $password)
    {
        $stmt = $this->db->prepare("SELECT * FROM admins WHERE username = ?");
        $stmt->execute([$username]);
        $admin = $stmt->fetch();

        if ($admin && password_verify($password, $admin['password'])) {
            return $admin;
        }
        return false;
    }

    public function getDashboardStats()
    {
        $stats = [];

        $stmt = $this->db->query("SELECT COUNT(*) as total FROM products");
        $stats['products_count'] = $stmt->fetch()['total'];

        $stmt = $this->db->query("SELECT COUNT(*) as total FROM orders");
        $stats['orders_count'] = $stmt->fetch()['total'];

        $stmt = $this->db->query("SELECT SUM(total_amount) as total FROM orders WHERE status = 'paid'");
        $stats['revenue'] = $stmt->fetch()['total'] ?: 0;

        $stmt = $this->db->query("SELECT COUNT(*) as total FROM users");
        $stats['users_count'] = $stmt->fetch()['total'];

        return $stats;
    }
}
?>