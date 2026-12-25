<?php 
function IsEmailValid($email) {
    $res = filter_var($email, FILTER_VALIDATE_EMAIL);

    if (!$res) {
        echo "Invalid Email!, Please enter a valid email address.";
    }
}

function DoesEmailExist($email, $pdo) {
    $sql = "SELECT * FROM contacts WHERE email = :email";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':email' => $email]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($result) {
        echo "Email already exists in the database.";
        return true;
    }
    return false;
}

function IsPasswordValid($password) {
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
    return true;
}
?>