<?php
namespace App\Models;

use PDO;

class Product {
    private $db;

    public function __construct() {
        $this->db = require __DIR__ . "/../../config/database.php";
    }

    public function create($data, $image) {
        $stmt = $this->db->prepare("
            INSERT INTO products (name, description, price, category_id, image) 
            VALUES (:name, :description, :price, :category_id, :image)
        ");
        return $stmt->execute([
            ':name' => htmlspecialchars($data['name']),
            ':description' => htmlspecialchars($data['description']),
            ':price' => $data['price'],
            ':category_id' => $data['category_id'],
            ':image' => $image
        ]);
    }

    public function update($id, $data, $image = null) {
        $query = "UPDATE products SET name = :name, description = :description, price = :price, category_id = :category_id";
        if ($image) {
            $query .= ", image = :image";
        }
        $query .= " WHERE id = :id";

        $stmt = $this->db->prepare($query);
        $params = [
            ':id' => $id,
            ':name' => htmlspecialchars($data['name']),
            ':description' => htmlspecialchars($data['description']),
            ':price' => $data['price'],
            ':category_id' => $data['category_id'],
        ];
        if ($image) {
            $params[':image'] = $image;
        }
        return $stmt->execute($params);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM products WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    public function all() {
        $stmt = $this->db->query("SELECT * FROM products ORDER BY id DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find($id) {
        $stmt = $this->db->prepare("SELECT * FROM products WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }


    public function getById($id)
        {
            $stmt = $this->pdo->prepare("SELECT * FROM products WHERE id = :id LIMIT 1");
            $stmt->execute(['id' => $id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }

}
