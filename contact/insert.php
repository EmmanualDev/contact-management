<?php 

require_once "./config/database.php";
require_once "./helpers/validation.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name'] ?? '');
    $surname = trim($_POST['surname'] ?? '');
    $email = trim($_POST['emails'] ?? '');
    $cell = trim($_POSTs['cell'] ?? '');
    $deparment = trim($_POST['department'] ?? '');
    $company = trim($_POST['company'] ?? '');

    // EMAIL VALIDATION
    IsEmailValid($email);

    // CHECK IF EMAIL EXISTS
    if (DoesEmailExist($email, $pdo)) {
        exit; // Stop execution if email exists
    }

    // Insert data into contacts table
    $sql = "INSERT INTO contacts(name, surname, email, cell, department, company) VALUES(:name, :surname, :email, :cell, :department, :company)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':name' => $name,
        ':surname' => $surname,
        ':email' => $email,
        ':cell' => $cell,
        ':department' => $deparment,
        ':company' => $company
    ]);

    echo "SUCCESSFULLY INSERTED DATA";
}
?>