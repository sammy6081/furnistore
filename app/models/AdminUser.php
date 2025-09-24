<?php
namespace App\Models;

use App\Core\Model;

class AdminUser extends Model {
    protected $table = 'admin_users';

    public function findByEmail($email) {
        $stmt = $this->pdo->prepare("SELECT * FROM {$this->table} WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch();
    }
}
?>