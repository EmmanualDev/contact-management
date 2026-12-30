<?php

    require_once __DIR__ ."/../config/database.php";

    $search = trim($_GET['search'] ?? '');

    $sql = "SELECT * FROM contacts
            WHERE name LIKE :search
            OR surname LIKE :search
            OR email LIKE :search
            OR company LIKE :search";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':search' => "%$search%"
    ]);

    $contacts = $stmt->fetchAll(PDO::FETCH_ASSOC);

    header('Content-Type: application/json');

    echo json_encode($contacts);

?>