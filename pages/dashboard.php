<?php 
    session_start();

    // REVERT USER TO LOGIN IF DON'T HAVE A SESSION
    if (!isset($_SESSION['user_id'])) {
        header("Location: /contact-management/index.php?page=login");
        exit();
    }

    $pane = $_GET['pane'] ?? 'overview';

    $allowedPanes = [
        'overview',
        'contacts'
    ];

    if (!in_array($pane, $allowedPanes, true)) {
        $pane = 'overview';
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="../styles/main.css">

     <!-- SCRIPTS CONNECTION TO PHP -->
     <script src="../scripts/script.js" defer></script>
    <title>KOBI - Dashboard</title>
</head>
<body>
    <!-- HEADER SECTION -->
     <section class="header-container">
        <div class="header">

            <button 
                type="button"
                class="burger-menu"
                id="burgerMenu"
                aria-label="Open navigation menu"
                aria-expanded="false"
            >
                ☰
            </button>
            <span class="header-text">
                Kobi                
            </span>

            <span class="user-email">
                <?= htmlspecialchars($_SESSION['email']) ?>
            </span>
        </div>
     </section>

     <!-- SIDEBAR AND CONTENT PANE SECTION -->
      <section class="main-container">
        <!-- SIDEBAR CONTAINER -->
        <div class="sidebar-container" id="sidebar">
            <div class="sidebar-body">
                <div class="sidebar-menu">
                    <ul>
                        <li>
                            <a href="/contact-management/index.php?page=dashboard&pane=overview">Overview</a>
                        </li>
                        <li>
                           <a href="/contact-management/index.php?page=dashboard&pane=contacts">Manage Contacts</a> 
                        </li>
                    </ul>
                </div>

                <div class="sidebar-footer">
                    <form action="authentication/logout.php" method="POST">
                        <button type="submit">Logout</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- CONTENT CONTAINER -->
         <div class="content-container">
            <div class="content-body">
                <?php 
                    require "panes/$pane.php";
                ?>
            </div>
         </div>
      </section>

      <!-- FOOTER SECTION -->
        <section class="footer-container">
            <div class="footer">
                <footer>
                    &copy; 2026 Kobi
                </footer>
            </div>
        </section>

    
        <!-- DARK BACKGROUND WHEN MENU IS OPEN -->
    <button class="mobile-overlay" id="mobileOverlay" aria-label="Close navigation menu"></button>

</body>
</html>