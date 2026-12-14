<?php
require 'db.php';
// Only accept POST, so a plain link cannot delete anything
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT,
    ['options' => ['min_range' => 1]]);
if (!$id) {
    header('Location: index.php?error=invalid');
    exit;
}

try {
    $stmt = $pdo->prepare('DELETE FROM products WHERE id = :id');
    $stmt->execute([':id' => $id]);
    
    // rowCount() is 0 when no record has that id
    $result = $stmt->rowCount() === 1 ? 'deleted=1' : 'error=notfound';
} catch (PDOException $e) {
    $result = 'error=db';
}

header('Location: index.php?' . $result);
exit;