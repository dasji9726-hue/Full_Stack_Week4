<?php
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) { header('Location: index.php'); exit; }

$stmt = $pdo->prepare('SELECT CourseID, CourseName, ImageURL FROM Courses WHERE CourseID = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) exit('Course not found.');

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $del = $pdo->prepare('DELETE FROM Courses WHERE CourseID = :id');
        $del->execute(['id' => $id]);
        removeCourseImage($record['ImageURL'] ?? null);
        header('Location: index.php');
        exit;
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $error = 'This course could not be deleted.';
    }
}
?>
<!DOCTYPE html>
<html lang="en"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Delete Course | EduSpace</title><link rel="stylesheet" href="style.css"></head>
<body>
<header class="site-header"><div class="container nav"><a class="brand" href="index.php">EduSpace</a><nav><a href="index.php">Courses</a><a href="add.php">Add Course</a></nav></div></header>
<main class="container form-wrap">
<h1>Delete course</h1>
<?php if ($error): ?><p class="errors"><?= e($error) ?></p><?php endif; ?>
<p>Are you sure you want to delete <strong><?= e($record['CourseName']) ?></strong>?</p>
<form method="post" class="editor-form">
<button class="danger-button" type="submit">Yes, delete</button>
<a class="cancel" href="index.php">Cancel</a>
</form></main><footer><p>EduSpace | Student Learning Resource Platform</p></footer></body></html>
