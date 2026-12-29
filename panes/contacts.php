<?php

    require_once "./config/database.php";

    // FETCHING RECORDS FROM MYSQL
    $sql = "SELECT * FROM contacts";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $contacts = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<section class="contacts-container">
    <div class="contacts-header-section">
        <span class="contacts-heading-text">
            <h2>Manage contacts</h2>
        </span>

        <p class="contacts-subheading-text">
            View, add, update and manage all your contacts in one place.
        </p>
    </div>

    <div class="contacts-table-container">
        <div class="search-bar-section">
            <form action="" method="">
                <input type="search" placeholder="Search contacts by name, email or company...">
            </form>
            <div class="add-contacts-button-container">
                <button onclick="document.getElementById('addModal').showModal()">Add Contacts</button>
            </div>
        </div>

        <div class="table-section">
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
                        <th>Actions</th>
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
                            <td>
                                <div class="action-buttons">
                                    <div class="update-button">
                                        <button onclick="document.getElementById('updateModal').showModal()">
                                            <i class="fa-solid fa-pen"></i>
                                        </button>
                                    </div>

                                    <div class="delete-button">
                                        <button onclick="document.getElementById('deleteModal').showModal()">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </button>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<?php require __DIR__ . '/../modals/add.modal.php' ?>
<?php require __DIR__ . '/../modals/update.modal.php' ?>