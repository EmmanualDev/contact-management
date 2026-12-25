<?php 
function IsEmailValid($email) {
    $res = filter_var($email, FILTER_VALIDATE_EMAIL);

    if (!$res) {
        echo "Invalid Email!, Please enter a valid email address.";
    }
}
?>