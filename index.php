<?php

$routes = require __DIR__ . '/config/routes.php';

// Get requested page
$page = $_GET['page'] ?? 'register';

// Check if the requested page exists in the routes
if (array_key_exists($page, $routes)) {

    $pageFile = __DIR__ . '/' . $routes[$page];
}else {
    http_response_code(404);
    $pageFile = __DIR__ . '/pages/404.php';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- Connecting stylesheet to html file -->
    <link rel="stylesheet" href="styles/main.css">

    <!-- FontAwesome CDN -->
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css">

     <!-- SCRIPTS CONNECTION TO PHP -->
     <script src="./scripts/script.js" defer></script>

    <title>KOBI - Contact Manager</title>
</head>
<body>
    
    <?php require $pageFile; ?>
</body>
</html>