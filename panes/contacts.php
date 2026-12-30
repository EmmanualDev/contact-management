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
                <input type="search" id="searchInput" placeholder="Search contacts by name, email or company...">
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

                <tbody id="contactsTableBody">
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
                                        <button
                                            onclick="openUpdateModal(this)"
                                            data-id="<?= $contact['id'] ?>"
                                            data-name="<?= htmlspecialchars($contact['name'], ENT_QUOTES) ?>"
                                            data-surname="<?= htmlspecialchars($contact['surname'], ENT_QUOTES) ?>"
                                            data-email="<?= htmlspecialchars($contact['email'], ENT_QUOTES) ?>"
                                            data-home_address="<?= htmlspecialchars($contact['home_address'], ENT_QUOTES) ?>"
                                            data-cell="<?= htmlspecialchars($contact['cell'], ENT_QUOTES) ?>"
                                            data-department="<?= htmlspecialchars($contact['department']), ENT_QUOTES ?>"
                                            data-company="<?= htmlspecialchars($contact['company'], ENT_QUOTES) ?>"
                                        >
                                            <i class="fa-solid fa-pen"></i>
                                        </button>
                                    </div>

                                    <div class="delete-button">
                                        <button onclick="window.location.href='?page=dashboard&pane=contacts&delete_id=<?= $contact['id'] ?>'">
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
<?php require __DIR__ . '/../modals/delete.modal.php' ?>

<?php if ($contact): ?>

<script>
    document.getElementById('deleteModal').showModal();
</script>

<?php endif; ?>