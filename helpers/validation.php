<?php 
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