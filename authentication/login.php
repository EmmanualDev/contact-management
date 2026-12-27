<?php 
session_start();
require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

        // EMAIL VALIDATION
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Invalid Email!, Please enter a valid email address.";
        exit; // Stop execution if email is invalid     
    } 

    // CHECK IF EMAIL EXISTS
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $sql = "SELECT * FROM authentication WHERE email = :email";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':email' => $email]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($result) {
            echo "Email already exists in the database.";
            exit; // Stop execution if email already exists
        }
    }

    //PASSWORD VALIDATION
       if (strlen($password) < 8) {
        echo "Password must be at least 8 characters long.";
        return false;
        }
        if (!preg_match('/[A-Z]/', $password)) {
            echo "Password must contain at least one uppercase letter.";
            return false;
        }
        if (!preg_match('/[a-z]/', $password)) {
            echo "Password must contain at least one lowercase letter.";
            return false;
        }
        if (!preg_match('/[0-9]/', $password)) {
            echo "Password must contain at least one number.";
            return false;
        }
        if (!preg_match('/[\W]/', $password)) {
            echo "Password must contain at least one special character.";
            return false;
        }
    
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