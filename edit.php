<?php
require __DIR__ . '/connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT course_id, title, description, level, duration_weeks, image
     FROM courses WHERE course_id = :id'
);
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found.');
}

$levels = ['Beginner', 'Intermediate', 'Advanced'];
$title = $record['title'];
$description = $record['description'] ?? '';
$level = $record['level'];
$weeks = (string) $record['duration_weeks'];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $level = trim($_POST['level'] ?? '');
    $weeks = trim($_POST['weeks'] ?? '');

    if ($title === '' || mb_strlen($title) > 100) {
        $errors[] = 'Title is required and must be 100 characters or fewer.';
    }
    if (!in_array($level, $levels, true)) {
        $errors[] = 'Please choose a valid level.';
    }
    $weeksInt = filter_var($weeks, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1, 'max_range' => 52],
    ]);
    if ($weeksInt === false) {
        $errors[] = 'Duration must be a whole number of weeks between 1 and 52.';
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
                'UPDATE courses
                 SET title = :title,
                     description = :description,
                     level = :level,
                     duration_weeks = :weeks,
                     image = COALESCE(:image, image)
                 WHERE course_id = :id'
            );
            $stmt->execute([
                'title' => $title,
                'description' => $description !== '' ? $description : null,
                'level' => $level,
                'weeks' => $weeksInt,
                'image' => $imageFile,
                'id' => $id,
            ]);

            if ($imageFile !== null && !empty($record['image'])) {
                $oldPath = __DIR__ . '/uploads/' . basename($record['image']);
                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            }

            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            if ($imagePath !== null && is_file($imagePath)) {
                unlink($imagePath);
            }
            error_log($e->getMessage());
            $errors[] = 'The record could not be updated. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Course - StudyHub</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>
        <h1>StudyHub</h1>
        <p>Learn anytime</p>
        <nav>
            <a href="index.php">Courses</a>
            <a href="add.php">Add Course</a>
        </nav>
    </header>

    <div class="container">
        <main>
            <section>
                <h2>Edit Course</h2>

                <?php if ($errors): ?>
                    <ul class="errors">
                        <?php foreach ($errors as $error): ?>
                            <li><?= htmlspecialchars($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>

                <form method="post" enctype="multipart/form-data">
                    <label for="title">Title</label>
                    <input type="text" id="title" name="title"
                           value="<?= htmlspecialchars($title) ?>">

                    <label for="description">Description</label>
                    <textarea id="description" name="description"><?= htmlspecialchars($description) ?></textarea>

                    <label for="level">Level</label>
                    <select id="level" name="level">
                        <option value="">Choose a level</option>
                        <?php foreach ($levels as $l): ?>
                            <option value="<?= htmlspecialchars($l) ?>"
                                <?= $level === $l ? 'selected' : '' ?>>
                                <?= htmlspecialchars($l) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <label for="weeks">Duration (weeks)</label>
                    <input type="text" id="weeks" name="weeks"
                           value="<?= htmlspecialchars($weeks) ?>">

                    <?php if (!empty($record['image'])): ?>
                        <p>Current image:</p>
                        <img src="uploads/<?= rawurlencode(basename($record['image'])) ?>"
                             alt="<?= htmlspecialchars($record['title']) ?>"
                             style="max-width: 200px; display: block; margin-bottom: 0.75rem;">
                    <?php endif; ?>

                    <label for="file">Replace image (JPG, PNG or WEBP, max 2 MB)</label>
                    <input type="file" id="file" name="file" accept="image/jpeg,image/png,image/webp">

                    <button type="submit">Save changes</button>
                    <a href="index.php">Cancel</a>
                </form>
            </section>
        </main>
    </div>

    <footer>
        <p>&copy; 2026 StudyHub</p>
    </footer>

</body>
</html>