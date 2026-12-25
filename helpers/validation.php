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
?>