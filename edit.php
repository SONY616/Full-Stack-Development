<?php
require 'auth_check.php';
require 'connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);

if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

// Get course record
$stmt = $pdo->prepare(
    'SELECT CourseID, CourseName, Description, Image,
            AltText, LevelID, DurationWeeks
     FROM Course
     WHERE CourseID = :id'
);

$stmt->execute(['id' => $id]);
$record = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$record) {
    exit('Course not found.');
}

// Get course levels
$levelStmt = $pdo->query(
    "SELECT LevelID, LevelName FROM CourseLevel ORDER BY LevelID"
);
$levels = $levelStmt->fetchAll(PDO::FETCH_ASSOC);

// Existing course values
$title = $record['CourseName'];
$description = $record['Description'];
$currentImage = $record['Image'];
$image = $currentImage;
$alt = $record['AltText'];
$levelID = (string)$record['LevelID'];
$duration = (string)$record['DurationWeeks'];

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Get form values
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $alt = trim($_POST['alt'] ?? '');
    $levelID = $_POST['levelID'] ?? '';
    $duration = trim($_POST['duration'] ?? '');

    // Validate course title
    if ($title === '' || mb_strlen($title) > 100) {
        $errors[] = 'Course title is required and must be within 100 characters.';
    }

    // Validate description
    if ($description === '') {
        $errors[] = 'Description is required.';
    }

    // Validate image alt text
    if ($alt === '' || mb_strlen($alt) > 255) {
        $errors[] = 'Please enter valid image alt text.';
    }

    // Validate course level
    $validLevelIDs = array_map(
        fn($level) => (string)$level['LevelID'],
        $levels
    );

    if (!in_array((string)$levelID, $validLevelIDs, true)) {
        $errors[] = 'Please select a valid course level.';
    }

    // Validate duration
    if (
        filter_var($duration, FILTER_VALIDATE_INT) === false ||
        (int)$duration < 1
    ) {
        $errors[] = 'Duration must be a positive whole number.';
    }

    // STEP 2: Validate uploaded file

    $maxSize = 2 * 1024 * 1024;

    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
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

    // STEP 3: Move new image if selected

    if (!$errors && $mime !== null) {

        $imageFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];

        $uploadDir = __DIR__ . '/uploads/';

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $imagePath = $uploadDir . $imageFile;

        if (!move_uploaded_file($file['tmp_name'], $imagePath)) {
            $errors[] = 'The image could not be saved.';
            $imageFile = null;
            $imagePath = null;
        }
    }

    // STEP 4: Update course and save filename

    if (!$errors) {
        try {

            // Keep current image if no new file was uploaded
            $imageValue = $imageFile !== null
                ? 'uploads/' . $imageFile
                : $currentImage;

            $stmt = $pdo->prepare(
                'UPDATE Course
                 SET CourseName = :title,
                     Description = :description,
                     Image = :image,
                     AltText = :alt,
                     LevelID = :levelID,
                     DurationWeeks = :duration
                 WHERE CourseID = :id'
            );

            $stmt->execute([
                ':title' => $title,
                ':description' => $description,
                ':image' => $imageValue,
                ':alt' => $alt,
                ':levelID' => $levelID,
                ':duration' => $duration,
                ':id' => $id
            ]);

            // Remove old image after new image is saved
            if (
                $imageFile !== null &&
                !empty($currentImage) &&
                strpos($currentImage, 'uploads/') === 0
            ) {
                $oldPath = __DIR__ . '/' . $currentImage;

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
            $errors[] = 'The course could not be saved. Please try again.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Course</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Edit Course</h2>

<?php if ($errors): ?>
    <ul class="errors">
        <?php foreach ($errors as $error): ?>
            <li><?= htmlspecialchars($error) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form method="post" enctype="multipart/form-data">

    <label for="title">Course Title</label>
    <input type="text" id="title" name="title"
           value="<?= htmlspecialchars($title) ?>">

    <label for="description">Description</label>
    <textarea id="description" name="description"><?= htmlspecialchars($description) ?></textarea>

    <p>Current Image:</p>

    <?php if ($currentImage): ?>
        <img src="<?= htmlspecialchars($currentImage) ?>"
             alt="<?= htmlspecialchars($alt) ?>"
             width="150">
    <?php endif; ?>

    <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
    <input type="file" id="file" name="file"
           accept="image/jpeg,image/png,image/webp">

    <label for="alt">Image Alt Text</label>
    <input type="text" id="alt" name="alt"
           value="<?= htmlspecialchars($alt) ?>">

    <label for="levelID">Course Level</label>
    <select id="levelID" name="levelID">

        <?php foreach ($levels as $level): ?>
            <option value="<?= (int)$level['LevelID'] ?>"
                <?= $levelID === (string)$level['LevelID'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($level['LevelName']) ?>
            </option>
        <?php endforeach; ?>

    </select>

    <label for="duration">Duration (Weeks)</label>
    <input type="number" id="duration" name="duration"
           value="<?= htmlspecialchars($duration) ?>">

    <button type="submit">Save Changes</button>

    <a href="index.php">Cancel</a>

</form>

</body>
</html>
