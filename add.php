<?php
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

$errors = [];
$name = '';
$description = '';
$category = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $category = trim($_POST['category'] ?? '');

    if ($name === '' || courseTextLength($name) > 100) $errors[] = 'Course name is required (maximum 100 characters).';
    if ($category === '' || courseTextLength($category) > 50) $errors[] = 'Category is required (maximum 50 characters).';

    $image = $errors ? null : uploadCourseImage($_FILES['file'] ?? [], $errors);

    if (!$errors) {
        try {
            $stmt = $pdo->prepare('INSERT INTO Courses (CourseName, Description, Category, ImageURL)
                                   VALUES (:name, :description, :category, :image)');
            $stmt->execute([
                'name' => $name,
                'description' => $description,
                'category' => $category,
                'image' => $image
            ]);
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            removeCourseImage($image);
            error_log($e->getMessage());
            $errors[] = 'Course could not be saved. Please check your database table.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Add Course | EduSpace</title><link rel="stylesheet" href="style.css"></head>
<body>
<header class="site-header"><div class="container nav"><a class="brand" href="index.php">EduSpace</a><nav><a href="index.php">Courses</a><a href="add.php">Add Course</a></nav></div></header>
<main class="container form-wrap">
<h1>Add a course</h1>
<?php if ($errors): ?><ul class="errors"><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul><?php endif; ?>
<form class="editor-form" method="post" enctype="multipart/form-data">
<label for="name">Course name</label><input id="name" name="name" maxlength="100" required value="<?= e($name) ?>">
<label for="description">Description</label><textarea id="description" name="description" maxlength="255" rows="4"><?= e($description) ?></textarea>
<label for="category">Category</label><input id="category" name="category" maxlength="50" required value="<?= e($category) ?>">
<label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label><input id="file" type="file" name="file" accept="image/jpeg,image/png,image/webp">
<button type="submit">Add Course</button><a class="cancel" href="index.php">Cancel</a>
</form></main><footer><p>EduSpace | Student Learning Resource Platform</p></footer></body></html>
