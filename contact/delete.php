<?php
require_once "./config/database.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = trim($_POST['id'] ?? '');

    // Delete data from contacts table
    $sql = "DELETE FROM contacts WHERE id = :id";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':id' => $id
    ]);

    echo "SUCCESSFULLY DELETED DATA";
}
?>