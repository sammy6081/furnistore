<?php
namespace App\Core;

use PDO, PDOException;

class Database {
    private static $instance = null;
    private $pdo;

    private function __construct($config) {
        try {
            $dsn = "mysql:host={$config['host']};port={$config['port']};
                    dbname={$config['database']};charset={$config['charset']}";
            $this->pdo = new PDO($dsn, $config['username'], $config['password'], [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
            ]);
        } catch (PDOException $e) {
            die("DB Connection failed: " . $e->getMessage());
        }
    }

    public static function getInstance($config) {
        if (self::$instance === null) {
            self::$instance = new Database($config);
        }
        return self::$instance->pdo;
    }
}
?>