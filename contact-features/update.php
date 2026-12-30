<?php 
    require_once __DIR__ . "/../config/database.php";

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $id = trim($_POST['id'] ?? '');
        $name = trim($_POST['name'] ?? '');
        $surname = trim($_POST['surname'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $home_address = trim($_POST['home_address'] ?? '');
        $cell = trim($_POST['cell'] ?? '');
        $department = trim($_POST['department'] ?? '');
        $company = trim($_POST['company'] ?? '');

        $sql = "UPDATE contacts SET name = :name, surname = :surname, email = :email, home_address = :home_address, cell = :cell, department = :department, company = :company
        WHERE id = :id";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':name' => $name,
            ':surname' => $surname,
            ':email' => $email,
            ':home_address' => $home_address,
            ':cell' => $cell,
            ':department' => $department,
            ':company' => $company,
            ':id' => $id
        ]);
    }
?>