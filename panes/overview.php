<?php
    require_once "./config/database.php";

    // FETCHING RECORDS FROM MYSQL
    $sql = "SELECT * FROM contacts";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $contacts = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<section class="overview-container">
    <div class="overview-header-section">
        <span class="overview-heading-text">
            <h2>Overview</h2>
        </span>
        <p class="overview-welcome-text">
            Welcome back! Get ready to manage your contacts with Kobi
        </p>
    </div>

    <div class="overview-card-section">
        <div class="cards">
            <!-- FIRST CARD -->
            <div class="first-card">
                <div class="first-card-heading-text-container">
                    <span class="first-card-heading-text">
                        Total Contacts
                    </span>
                </div>
                <div class="first-card-value-container">
                    <span class="first-card-value">
                        0
                    </span>
                </div>
            </div>

            <!-- SECOND CARD -->
             <div class="second-card">
                <div class="second-card-heading-text-container">
                    <span class="second-card-heading-text">
                        Total Companies
                    </span>
                </div>
                <div class="second-card-value-container">
                    <span class="second-card-value">
                        0
                    </span>
                </div>
            </div>

            <!-- THIRD CARD -->
             <div class="third-card">
                <div class="third-card-heading-text-container">
                    <span class="third-card-heading-text">
                        New This Month
                    </span>
                </div>
                <div class="third-card-value-container">
                    <span class="third-card-value">
                        0
                    </span>
                </div>
            </div>

                <!-- FOURTH CARD -->
                <div class="fourth-card">
                    <div class="fourth-card-heading-text-container">
                        <span class="fourth-card-heading-text">
                            Recently Updated
                        </span>
                    </div>
                    <div class="fourth-card-value-container">
                        <span class="fourth-card-value">
                            0
                        </span>
                    </div>
                </div>
        </div>
    </div>

    <div class="overview-recently-tables">

        <div class="recently-added-header-text">
            <h3>Recently Added</h3>
        </div>
        
        <div class="recently-added-table">
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Surname</th>
                        <th>Email</th>
                        <th>Home Address</th>
                        <th>Cell</th>
                        <th>Department</th>
                        <th>Company</th>
                    </tr>
                </thead>

                <tbody>
                    <?php  foreach($contacts as $contact): ?>
                        <tr>
                            <td><?= htmlspecialchars($contact['name']) ?></td>
                            <td><?= htmlspecialchars($contact['surname']) ?></td>
                            <td><?= htmlspecialchars($contact['email']) ?></td>
                            <td><?= htmlspecialchars($contact['home_address']) ?></td>
                            <td><?= htmlspecialchars($contact['cell']) ?></td>
                            <td><?= htmlspecialchars($contact['department']) ?></td>
                            <td><?= htmlspecialchars($contact['company']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>