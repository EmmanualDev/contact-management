<?php
require_once "./config/database.php";

$email = trim($_POST['email'] ?? '');
$password = trim($_POST['password'] ?? '');
$hashPassword = password_hash($password, PASSWORD_DEFAULT);
$deparment = trim($_POST['department'] ?? '');
$company = trim($_POST['company'] ?? '');


try {

    // EMAIL VALIDATION
    IsEmailValid($email); 

    // CHECK IF EMAIL EXISTS
    if (DoesEmailExist($email, $pdo)) {     
        exit; // Stop execution if email exists
    }

    // Insert data into authentication table
    $sql = "INSERT INTO authentication(email, password, department, company) VALUES(:email, :password, :department, :company)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':email' => $email,
        ':password' => $hashPassword,
        ':department' => $deparment,
        ':company' => $company
    ]);

    echo "SUCCESSFULLY INSERTED DATA";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>