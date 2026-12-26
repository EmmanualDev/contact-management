<?php 
session_start();
require_once './config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    
    //findng user data from database
    $sql = "SELECT * FROM authentication WHERE email = :email";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':email' => $email,
        ':password' => $password
    ]);

    $user = $stmt->fetch();
    
    //CHECK IF USER EXISTS AND PWD MATHCES
    if ($user && password_verify($password, $user['password'])) {
        //Prevents session fixiation
        session_regenerate_id(true);

        //creation of session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['email'] = $user['email'];

        //redirect user to dashboard
        header('Location: index.php?page=dashboard');
        exit();
    }
    else {
        echo "Invalid email or password.";
    }
}


?>