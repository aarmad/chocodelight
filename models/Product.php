<?php
require_once 'Database.php';

class Product
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function getAll($limit = null, $category_slug = null, $order_by = 'created_at DESC')
    {
        $sql = "SELECT p.*, c.name as category_name 
                FROM products p 
                LEFT JOIN categories c ON p.category_id = c.id";

        $params = [];
        if ($category_slug) {
            $sql .= " WHERE c.slug = :slug";
            $params[':slug'] = $category_slug;
        }

        $sql .= " ORDER BY " . $order_by;

        if ($limit) {
            $sql .= " LIMIT " . (int) $limit;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getById($id)
    {
        $stmt = $this->db->prepare("SELECT p.*, c.name as category_name, c.slug as category_slug FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function getBySlug($slug)
    {
        $stmt = $this->db->prepare("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.slug = ?");
        $stmt->execute([$slug]);
        return $stmt->fetch();
    }

    public function getCategories()
    {
        $stmt = $this->db->query("SELECT * FROM categories");
        return $stmt->fetchAll();
    }

    public function create($data)
    {
        $sql = "INSERT INTO products (name, slug, description, price, stock, weight, category_id, image) 
                VALUES (:name, :slug, :description, :price, :stock, :weight, :category_id, :image)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($data);
    }

    public function update($id, $data)
    {
        $sql = "UPDATE products SET 
                name = :name, 
                slug = :slug, 
                description = :description, 
                price = :price, 
                stock = :stock, 
                weight = :weight, 
                category_id = :category_id";

        if (isset($data['image'])) {
            $sql .= ", image = :image";
        }

        $sql .= " WHERE id = :id";
        $data['id'] = $id;

        $stmt = $this->db->prepare($sql);
        return $stmt->execute($data);
    }

    public function delete($id)
    {
        $stmt = $this->db->prepare("DELETE FROM products WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
?>