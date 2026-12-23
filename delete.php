<?php
require 'auth_check.php';
require 'connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);

if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

// Find the course
$stmt = $pdo->prepare(
    'SELECT CourseID, CourseName, Image
     FROM Course
     WHERE CourseID = :id'
);

$stmt->execute(['id' => $id]);
$record = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$record) {
    exit('Course not found.');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    try {

        // Delete course from database
        $del = $pdo->prepare(
            'DELETE FROM Course WHERE CourseID = :id'
        );

        $del->execute(['id' => $id]);

        // Delete uploaded image after DELETE
        if (
            !empty($record['Image']) &&
            strpos($record['Image'], 'uploads/') === 0
        ) {
            $path = __DIR__ . '/' . $record['Image'];

            if (is_file($path)) {
                unlink($path);
            }
        }

        header('Location: index.php');
        exit;

    } catch (PDOException $e) {

        error_log($e->getMessage());
        $error = 'This course could not be deleted.';
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Delete Course</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <h2>Delete Course</h2>

    <?php if ($error): ?>
        <p class="error">
            <?= htmlspecialchars($error) ?>
        </p>
    <?php endif; ?>

    <p>
        Are you sure you want to delete
        <strong><?= htmlspecialchars($record['CourseName']) ?></strong>?
    </p>

    <form method="post">

        <button type="submit">Yes, delete</button>

        <a href="index.php">Cancel</a>

    </form>

</body>
</html>
