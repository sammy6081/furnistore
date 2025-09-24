<?php
namespace App\Core;

use App\Core\Database;

class Model {
    protected $pdo;
    protected $table;

    public function __construct() {
        $config = require dirname(__DIR__) . '/config/config.php';
        $this->pdo = Database::getInstance($config['db']);
    }

    public function find($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM {$this->table} WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
}
?>