<?php
require "config/config.php";

$username = "webwise";
$password = password_hash("webwise", PASSWORD_DEFAULT);

$stmt = $pdo->prepare("INSERT INTO admins (username, password) VALUES (:username, :password)");
$stmt->execute(['username' => $username, 'password' => $password]);

echo "Admin created!";
exit;
?>