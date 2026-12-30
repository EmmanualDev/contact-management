<?php 
    require_once __DIR__ . '/../config/database.php';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $id = trim($_POST['id'] ?? '');

        //DELETE DATA IN DATABASE
        $sql = "DELETE FROM contacts WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':id' => $id]);

        if ($stmt->rowCount() > 0) {
            echo "Contact deleted successfuly";
        } else {
            echo "Contact deos not exist!";
        }
    }
?>