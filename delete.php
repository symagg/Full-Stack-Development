<?php
require __DIR__ . '/connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT course_id, image FROM courses WHERE course_id = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();

if (!$record) {
    exit('Record not found.');
}

try {
    $stmt = $pdo->prepare('DELETE FROM courses WHERE course_id = :id');
    $stmt->execute(['id' => $id]);

    if (!empty($record['image'])) {
        $path = __DIR__ . '/uploads/' . basename($record['image']);
        if (is_file($path)) {
            unlink($path);
        }
    }

    header('Location: index.php');
    exit;
} catch (PDOException $e) {
    error_log($e->getMessage());
    exit('The record could not be deleted. Please try again.');
}