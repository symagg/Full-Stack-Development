<?php
require __DIR__ . '/connect.php';

$levels = ['Beginner', 'Intermediate', 'Advanced'];
$search = trim($_GET['q'] ?? '');
$filter = trim($_GET['filter'] ?? '');
if (!in_array($filter, $levels, true)) {
    $filter = '';
}

$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 10;

$where = [];
$params = [];

if ($search !== '') {
    $where[] = 'title LIKE :search';
    $params['search'] = '%' . $search . '%';
}
if ($filter !== '') {
    $where[] = 'level = :filter';
    $params['filter'] = $filter;
}

$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';

$countStmt = $pdo->prepare('SELECT COUNT(*) FROM courses' . $whereSql);
$countStmt->execute($params);
$totalRecords = (int) $countStmt->fetchColumn();
$totalPages = max(1, (int) ceil($totalRecords / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$sql = 'SELECT course_id, title, description, level, duration_weeks, image
        FROM courses' . $whereSql . '
        ORDER BY course_id DESC
        LIMIT :limit OFFSET :offset';
$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll();

function buildPageUrl(int $targetPage, string $search, string $filter): string
{
    $query = ['page' => $targetPage];
    if ($search !== '') {
        $query['q'] = $search;
    }
    if ($filter !== '') {
        $query['filter'] = $filter;
    }
    return 'index.php?' . http_build_query($query);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Learning Resources</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>
        <h1>StudyHub</h1>
        <p>Learn anytime</p>
        <nav>
            <a href="#courses">Courses</a>
            <a href="#resources">Resources</a>
            <a href="#media">Media</a>
            <a href="#announcements">Announcements</a>
            <a href="add.php">Add Course</a>
        </nav>
    </header>

    <div class="container">
        <main>
            <section id="courses">
                <h2>Courses</h2>

                <form method="get" action="index.php">
                    <label for="q">Search</label>
                    <input type="search" id="q" name="q"
                           placeholder="Search courses"
                           value="<?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8') ?>">

                    <label for="filter">Level</label>
                    <select id="filter" name="filter">
                        <option value="">All levels</option>
                        <?php foreach ($levels as $l): ?>
                            <option value="<?= htmlspecialchars($l, ENT_QUOTES, 'UTF-8') ?>"
                                <?= $filter === $l ? 'selected' : '' ?>>
                                <?= htmlspecialchars($l, ENT_QUOTES, 'UTF-8') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <button type="submit">Search</button>
                    <a href="index.php">Reset</a>
                </form>

                <?php if (!$rows): ?>
                    <p>No records found.</p>
                <?php endif; ?>

                <?php foreach ($rows as $row): ?>
                    <article>
                        <?php if (!empty($row['image'])): ?>
                            <img src="uploads/<?= rawurlencode(basename($row['image'])) ?>"
                                 alt="<?= htmlspecialchars($row['title'], ENT_QUOTES, 'UTF-8') ?>">
                        <?php endif; ?>
                        <h3><?= htmlspecialchars($row['title'], ENT_QUOTES, 'UTF-8') ?></h3>
                        <p><?= htmlspecialchars($row['description'] ?? '', ENT_QUOTES, 'UTF-8') ?></p>
                        <span><?= htmlspecialchars($row['level'], ENT_QUOTES, 'UTF-8') ?> · <?= (int) $row['duration_weeks'] ?> weeks</span>
                        <div class="card-actions">
                            <a href="edit.php?id=<?= (int) $row['course_id'] ?>">Edit</a>
                            <a href="delete.php?id=<?= (int) $row['course_id'] ?>"
                               onclick="return confirm('Delete this course?');">Delete</a>
                        </div>
                    </article>
                <?php endforeach; ?>

                <?php if ($totalPages > 1): ?>
                    <nav aria-label="Pagination">
                        <?php if ($page > 1): ?>
                            <a href="<?= htmlspecialchars(buildPageUrl($page - 1, $search, $filter), ENT_QUOTES, 'UTF-8') ?>">Previous</a>
                        <?php endif; ?>

                        <span>Page <?= (int) $page ?> of <?= (int) $totalPages ?></span>

                        <?php if ($page < $totalPages): ?>
                            <a href="<?= htmlspecialchars(buildPageUrl($page + 1, $search, $filter), ENT_QUOTES, 'UTF-8') ?>">Next</a>
                        <?php endif; ?>
                    </nav>
                <?php endif; ?>
            </section>
        </main>
    </div>

</body>
</html>