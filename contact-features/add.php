<?php 
    require_once "./config/database.php";

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $name = trim($_POST['name'] ?? '');
        $surname = trim($_POST['surname'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $home_address = trim($_POST['home_address'] ?? '');
        $cell = trim($_POST['cell'] ?? '');
        $department = trim($_POST['department'] ?? '');
        $company = trim($_POST['company'] ?? '');

        // ADDING SQL STATEMENT
        $sql = "INSERT INTO contacts (name, surname, email, home_address, cell, department, company) 
        VALUES (:name, :surname, :email, :home_address, :cell, :department, :company)";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ':name' => $name,
            ':surname' => $surname,
            ':email' => $email,
            ':home_address' => $home_address,
            ':cell' => $cell,
            ':department' => $department,
            ':company' => $company
        ]);

        return true;
    }
    else{
        return false;
    }
?>