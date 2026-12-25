<?php
require_once "./config/database.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = trim($_POST['id'] ?? '');
    $name = trim($_POST['name'] ?? '');
    $surname = trim($_POST['surname'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $cell = trim($_POST['cell'] ?? '');
    $deparment = trim($_POST['department'] ?? '');
    $company = trim($_POST['company'] ?? '');

    // EMAIL VALIDATION
    IsEmailValid($email);

    // CHECK IF EMAIL EXISTS
    if (DoesEmailExist($email, $pdo)) {
        exit; // Stop execution if email exists
    }   

    // Update data in contacts table
    $sql = "UPDATE contacts SET name = :name, surname = :surname, email = :email, cell = :cell, department = :department, company = :company WHERE id = :id";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':id' => $id,
        ':name' => $name,
        ':surname' => $surname,
        ':email' => $email,
        ':cell' => $cell,
        ':department' => $deparment,
        ':company' => $company
    ]);

    echo "SUCCESSFULLY UPDATED DATA";
}
?>