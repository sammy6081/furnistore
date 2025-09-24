<?php
class Address
{
    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    // Save a new address
    public function create($data)
    {
        $sql = "INSERT INTO addresses 
                (user_id, full_name, phone, email, address_line1, address_line2, city, state, postal_code, country, is_default) 
                VALUES 
                (:user_id, :full_name, :phone, :email, :address_line1, :address_line2, :city, :state, :postal_code, :country, :is_default)";

        $stmt = $this->conn->prepare($sql);

        $stmt->execute([
            ':user_id'      => $data['user_id'] ?? null,
            ':full_name'    => $data['full_name'],
            ':phone'        => $data['phone'],
            ':email'        => $data['email'] ?? null,
            ':address_line1'=> $data['address_line1'],
            ':address_line2'=> $data['address_line2'] ?? null,
            ':city'         => $data['city'],
            ':state'        => $data['state'],
            ':postal_code'  => $data['postal_code'],
            ':country'      => $data['country'],
            ':is_default'   => $data['is_default'] ?? 0
        ]);

        return $this->conn->lastInsertId();
    }

    // Fetch all addresses for a user
    public function getByUser($userId)
    {
        $stmt = $this->conn->prepare("SELECT * FROM addresses WHERE user_id = :user_id ORDER BY is_default DESC, id DESC");
        $stmt->execute([':user_id' => $userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get a single address by ID
    public function find($id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM addresses WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>