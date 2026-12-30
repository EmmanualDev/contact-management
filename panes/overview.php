<?php
    require_once "./config/database.php";

    // FETCHING RECORDS FROM MYSQL
    $sql = "SELECT * FROM contacts";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $contacts = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<?php 
    // OBTAINING TOTAL RECORDS IN DATABASE
    $total_records_sql = "SELECT COUNT(*) AS total_contacts FROM contacts";
    $record_total_stmt = $pdo->prepare($total_records_sql);
    $record_total_stmt->execute();

    $totalContacts = $record_total_stmt->fetch(PDO::FETCH_ASSOC);
?>

<?php 
    // OBTAINING TOTAL COMPANIES IN DATABASE
    $total_companies_sql = "SELECT COUNT(DISTINCT company) AS total_companies FROM contacts";
    $total_companies_stmt = $pdo->prepare($total_companies_sql);
    $total_companies_stmt->execute();

    $totalCompanies = $total_companies_stmt->fetch(PDO::FETCH_ASSOC);
?>

<?php 
    // OBTAINING CURRENT MONTH CONTACT TOTAL (CREATION)
    $new_contact_sql = "SELECT COUNT(*) AS new_contacts FROM contacts
    WHERE MONTH(created_at) = MONTH(CURRENT_DATE())
    AND YEAR(created_at) = YEAR(CURRENT_DATE())";

    $new_contact_stmt = $pdo->prepare($new_contact_sql);
    $new_contact_stmt->execute();

    $new_contact_totals = $new_contact_stmt->fetch(PDO::FETCH_ASSOC);
?>

<?php 
    // OBTAINING RECENTLY UPDATED CONTACT TOTAL
    $updated_contact_sql = "SELECT COUNT(*) AS updated_contacts FROM contacts
    WHERE MONTH(updated_at) = MONTH(CURRENT_DATE())
    AND YEAR(updated_at) = YEAR(CURRENT_DATE())";

    $updated_contact_stmt = $pdo->prepare($updated_contact_sql);
    $updated_contact_stmt->execute();

    $updated_contact_totals = $updated_contact_stmt->fetch(PDO::FETCH_ASSOC);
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
                        <?php echo $totalContacts['total_contacts']; ?>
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
                        <?php echo $totalCompanies['total_companies']?>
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
                        <?php echo $new_contact_totals['new_contacts'] ?>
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
                            <?php echo $updated_contact_totals['updated_contacts'] ?>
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