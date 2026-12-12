<?php
require_once "config/db.php";

$name = "Admin";
$email = "admin@gmail.com";
$password = password_hash("Admin@123", PASSWORD_DEFAULT);

$stmt = $conn->prepare(
    "INSERT INTO admins (name,email,password)
     VALUES (?,?,?)"
);

$stmt->bind_param("sss", $name, $email, $password);
$stmt->execute();

echo "Admin created successfully";
?>