<?php 
    session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="../styles/main.css">
    <title>KOBI - Dashboard</title>
</head>
<body>
    <!-- HEADER SECTION -->
     <section class="header-container">
        <div class="header">
            <span class="header-text">
                Kobi                
            </span>

            <span class="user-email">
                <?= htmlspecialchars($_SESSION['email']) ?>
            </span>
        </div>
     </section>
</body>
</html>