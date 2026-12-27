<?php
// Read-only CLI check. Never changes the database.
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
try {
    require is_file(__DIR__ . '/config.php') ? __DIR__ . '/config.php' : __DIR__ . '/config.example.php';
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_TIMEOUT => 5,
    ]);
    echo "Database connection: OK\n";
    $columns = $pdo->query('SHOW COLUMNS FROM Courses')->fetchAll();
    $byName = [];
    foreach ($columns as $column) {
        $byName[$column['Field']] = $column;
        echo $column['Field'] . ' ' . $column['Type'] . "\n";
    }
    $missing = array_diff(['CourseID', 'CourseName', 'Description', 'Category', 'ImageURL'], array_keys($byName));
    if ($missing) {
        echo 'Missing required columns: ' . implode(', ', $missing) . "\n";
        exit(1);
    }
    if ($byName['CourseID']['Key'] !== 'PRI' || strpos($byName['CourseID']['Extra'], 'auto_increment') === false) {
        echo "CourseID should be an auto-increment primary key.\n";
        exit(1);
    }
    echo "Required columns and primary key: OK\n";
    echo 'Course rows: ' . $pdo->query('SELECT COUNT(*) FROM Courses')->fetchColumn() . "\n";
    echo "Also verify the displayed column types and uploads folder permissions on the server.\n";
} catch (Throwable $e) {
    fwrite(STDERR, 'Database check failed: ' . $e->getMessage() . "\n");
    exit(1);
}