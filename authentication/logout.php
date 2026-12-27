<?php
session_start();

// REMOVING ALL SESSION VARIABLES
$_SESSION = [];

// DESTROYING THE SESSION
session_destroy();

// REDIRECTING USER TO LOGIN PAGE
header("Location: ../index.php?page=login");
exit();


?>