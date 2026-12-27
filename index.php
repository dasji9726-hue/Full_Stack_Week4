<?php
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

$search = trim($_GET['q'] ?? '');
$filter = trim($_GET['filter'] ?? '');
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 6;

$where = [];
$params = [];

if ($search !== '') {
    $where[] = '(CourseName LIKE :searchName OR Description LIKE :searchDescription)';
    $params['searchName'] = '%' . $search . '%';
    $params['searchDescription'] = '%' . $search . '%';
}
if ($filter !== '') {
    $where[] = 'Category = :category';
    $params['category'] = $filter;
}
$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';

$categories = $pdo->query("SELECT DISTINCT Category FROM Courses WHERE Category <> '' ORDER BY Category")
                  ->fetchAll(PDO::FETCH_COLUMN);

$count = $pdo->prepare('SELECT COUNT(*) FROM Courses' . $whereSql);
$count->execute($params);
$totalRecords = (int)$count->fetchColumn();
$totalPages = max(1, (int)ceil($totalRecords / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$sql = 'SELECT CourseID, CourseName, Description, Category, ImageURL
        FROM Courses' . $whereSql .
       ' ORDER BY CourseID DESC LIMIT :limit OFFSET :offset';
$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$courses = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>EduSpace | Courses</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="site-header">
    <div class="container nav">
        <a class="brand" href="index.php">EduSpace</a>
        <nav><a href="index.php">Courses</a><a href="add.php">Add Course</a></nav>
    </div>
</header>
<main class="container">
    <section class="hero">
        <p class="eyebrow">STUDENT LEARNING RESOURCE PLATFORM</p>
        <h1>Explore learning courses</h1>
        <p>Find useful courses and learning resources for your studies.</p>
    </section>

    <form class="search-form" method="get" action="index.php">
        <input type="search" name="q" placeholder="Search courses..." value="<?= e($search) ?>">
        <select name="filter">
            <option value="">All categories</option>
            <?php foreach ($categories as $category): ?>
                <option value="<?= e($category) ?>" <?= $filter === $category ? 'selected' : '' ?>>
                    <?= e($category) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit">Search</button>
        <a class="reset" href="index.php">Reset</a>
    </form>

    <section class="course-grid">
        <?php if (!$courses): ?>
            <p class="empty">No records found.</p>
        <?php endif; ?>

        <?php foreach ($courses as $course): ?>
            <article class="card">
                <?php if (!empty($course['ImageURL'])): ?>
                    <img class="course-image" src="<?= e(courseImageSrc($course['ImageURL'])) ?>" alt="<?= e($course['CourseName']) ?>">
                <?php else: ?>
                    <div class="image-placeholder">EduSpace</div>
                <?php endif; ?>
                <div class="card-content">
                    <span class="category"><?= e($course['Category']) ?></span>
                    <h2><?= e($course['CourseName']) ?></h2>
                    <p><?= e($course['Description']) ?></p>
                    <div class="card-actions">
                        <a href="edit.php?id=<?= (int)$course['CourseID'] ?>">Edit</a>
                        <a class="delete-link" href="delete.php?id=<?= (int)$course['CourseID'] ?>">Delete</a>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
    </section>

    <?php if ($totalPages > 1): ?>
        <nav class="pagination" aria-label="Pagination">
            <?php for ($i = 1; $i <= $totalPages; $i++):
                $linkParams = ['page' => $i];
                if ($search !== '') $linkParams['q'] = $search;
                if ($filter !== '') $linkParams['filter'] = $filter;
                $url = 'index.php?' . http_build_query($linkParams);
            ?>
                <a class="<?= $i === $page ? 'active' : '' ?>" href="<?= e($url) ?>"><?= $i ?></a>
            <?php endfor; ?>
        </nav>
    <?php endif; ?>
</main>
<footer><p>EduSpace | Student Learning Resource Platform</p></footer>
</body>
</html>
