<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../styles/register.css">

    <title>KOBI - Register</title>
</head>
<body>

    <!-- Header Section -->
    <section class="header-container">
        <div class="header">
            <span class="header-text">Kobi</span>
        </div>
    </section>

    <!-- Register Form Section -->
     <section class="form-container">
        <div class="column-container">
            <!-- FIRST COLUMN -->
            <div class="first-column">
             <span class="form-header-text">
                Register Form
             </span>
            </div>
            <!-- SECOND COLUMN -->
            <div class="second-column">
                <form action="authentication/register.php" method="POST">
                    <div class="form-group">
                        <input type="email" name="email" placeholder="Email Address" required>
                        <input type="password" name="password" placeholder="Password" required>
                        <input type="text" name="company" placeholder="Company Name" required>

                        <span class="form-sub-text">
                            Already have an account? <a href="index.php?page=login">Login</a>
                        </span>

                        <button type="submit">Register</button>
                    </div>
                </form>
            </div>
        </div>
     </section>

     <section class="footer-container">
        <div class="footer">
            <footer>
                &copy; 2026 Kobi
            </footer>
        </div>
     </section>

</body>
</html>