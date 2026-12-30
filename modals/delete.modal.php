<?php
    require_once __DIR__ . '/../config/database.php';

    $id = $_GET['delete_id'] ?? null;

    $contact = false;

    if ($id !== null && filter_var($id, FILTER_VALIDATE_INT)) {

        $sql = "SELECT id, name, surname FROM contacts WHERE id = :id";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ':id' => $id
        ]);

        $contact = $stmt->fetch(PDO::FETCH_ASSOC);
    }
?>

<dialog id="deleteModal">

    <?php if ($contact): ?>

        <div class="modal">

            <div class="modal-heading-container">
                <h2>Delete Contact</h2>
            </div>

            <div class="delete-modal-form">

                <div class="delete-modal-msg-text">
                    Delete

                    <span class="first-name">
                        <?= htmlspecialchars($contact['name']) ?>
                    </span>

                    <span class="last-name">
                        <?= htmlspecialchars($contact['surname']) ?>'s
                    </span>

                    contact?
                </div>

                <form action="contact-features/delete.php" method="POST">

                    <input
                        type="hidden"
                        name="id"
                        value="<?= (int)$contact['id'] ?>"
                    >

                    <div class="buttons-container">

                        <button class="actions-button" type="submit">
                            Delete Contact
                        </button>

                        <button
                            class="close-button"
                            type="button"
                            onclick="window.location.href='index.php?page=dashboard&pane=contacts'">
                            Cancel
                        </button>

                    </div>

                </form>

            </div>
        </div>

    <?php endif; ?>

</dialog>