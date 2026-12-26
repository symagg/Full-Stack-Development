<?php
require_once __DIR__ . '/connect.php';

$errors = [];
$title = '';
$description = '';
$level = 'Beginner';
$durationWeeks = 4;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $level = trim($_POST['level'] ?? 'Beginner');
    $durationWeeks = (int) ($_POST['duration_weeks'] ?? 0);

    if ($title === '') {
        $errors[] = 'Title is required.';
    } elseif (mb_strlen($title) > 100) {
        $errors[] = 'Title must be 100 characters or fewer.';
    }

    if (!in_array($level, ['Beginner', 'Intermediate', 'Advanced'], true)) {
        $errors[] = 'Invalid level selected.';
    }

    if ($durationWeeks < 1 || $durationWeeks > 52) {
        $errors[] = 'Duration must be between 1 and 52 weeks.';
    }

    $maxSize = 2 * 1024 * 1024; // 2 MB
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];
    $imageFile = null;
    $imagePath = null;
    $mime = null;

    $file = $_FILES['file'] ?? null;
    if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'The upload failed. Please try again.';
        } elseif ($file['size'] > $maxSize) {
            $errors[] = 'File is too large (maximum 2 MB).';
        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);
            if (!isset($allowed[$mime])) {
                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
                $mime = null;
            }
        }
    }

    if (!$errors && $mime !== null) {
        $uploadDir = __DIR__ . '/uploads';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0775, true);
        }
        $imageFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        $imagePath = $uploadDir . '/' . $imageFile;
        if (!move_uploaded_file($file['tmp_name'], $imagePath)) {
            $errors[] = 'The image could not be saved.';
            $imageFile = null;
            $imagePath = null;
        }
    }

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO courses (title, description, level, duration_weeks, image)
                 VALUES (:title, :description, :level, :duration_weeks, :image)'
            );
            $stmt->execute([
                ':title' => $title,
                ':description' => $description !== '' ? $description : null,
                ':level' => $level,
                ':duration_weeks' => $durationWeeks,
                ':image' => $imageFile,
            ]);

            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            if ($imagePath !== null && is_file($imagePath)) {
                unlink($imagePath);
            }
            error_log($e->getMessage());
            $errors[] = 'The record could not be saved. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Course - StudyHub</title>
</head>
<body>
    <h1>Add Course</h1>
    <p><a href="index.php">Back to Courses</a></p>

    <?php if ($errors): ?>
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data">
        <label>Title: <input type="text" name="title" value="<?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?>" required></label><br><br>
        <label>Description:<br><textarea name="description" rows="4" cols="40"><?= htmlspecialchars($description, ENT_QUOTES, 'UTF-8') ?></textarea></label><br><br>
        <label>Level:
            <select name="level">
                <?php foreach (['Beginner', 'Intermediate', 'Advanced'] as $opt): ?>
                    <option value="<?= $opt ?>" <?= $level === $opt ? 'selected' : '' ?>><?= $opt ?></option>
                <?php endforeach; ?>
            </select>
        </label><br><br>
        <label>Duration (weeks): <input type="number" name="duration_weeks" min="1" max="52" value="<?= (int) $durationWeeks ?>" required></label><br><br>
        <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB):
            <input type="file" id="file" name="file" accept="image/jpeg,image/png,image/webp">
        </label><br><br>
        <button type="submit">Save Course</button>
    </form>
</body>
</html>