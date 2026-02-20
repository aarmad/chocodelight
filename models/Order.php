<?php
require_once 'Database.php';

class Order
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function create($user_id, $total, $address, $items)
    {
        try {
            $this->db->beginTransaction();

            $orderNumber = 'ORD-' . strtoupper(substr(uniqid(), -8));

            // 1. Créer la commande
            $sql = "INSERT INTO orders (user_id, order_number, total_amount, shipping_address, status) 
                    VALUES (?, ?, ?, ?, 'paid')";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$user_id, $orderNumber, $total, $address]);
            $orderId = $this->db->lastInsertId();

            // 2. Créer les items et décrémenter le stock
            foreach ($items as $item) {
                // Insérer item
                $sqlItem = "INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)";
                $stmtItem = $this->db->prepare($sqlItem);
                $stmtItem->execute([$orderId, $item['id'], $item['quantity'], $item['price']]);

                // Décrémenter stock
                $sqlStock = "UPDATE products SET stock = stock - ? WHERE id = ?";
                $stmtStock = $this->db->prepare($sqlStock);
                $stmtStock->execute([$item['quantity'], $item['id']]);
            }

            $this->db->commit();
            return $orderNumber;

        } catch (Exception $e) {
            $this->db->rollBack();
            return false;
        }
    }

    public function getAll()
    {
        $stmt = $this->db->query("SELECT o.*, u.first_name, u.last_name FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC");
        return $stmt->fetchAll();
    }
}
?>