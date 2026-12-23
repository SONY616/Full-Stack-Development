<?php

require_once 'functions.php';
require_once 'connect.php';

// Search and filter values
$search = trim($_GET['q'] ?? '');
$filter = trim($_GET['filter'] ?? '');

// Pagination settings
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 2;

// Build search and filter conditions
$where = [];
$params = [];

if ($search !== '') {
    $where[] = '(Course.CourseName LIKE :searchTitle
                 OR Course.Description LIKE :searchDescription)';

    $params['searchTitle'] = '%' . $search . '%';
    $params['searchDescription'] = '%' . $search . '%';
}

if ($filter !== '') {
    $where[] = 'Course.LevelID = :filter';
    $params['filter'] = $filter;
}

$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';

// Count total courses
$countStmt = $pdo->prepare(
    'SELECT COUNT(*)
     FROM Course
     INNER JOIN CourseLevel
     ON Course.LevelID = CourseLevel.LevelID'
     . $whereSql
);

$countStmt->execute($params);
$totalRecords = (int)$countStmt->fetchColumn();

// Calculate total pages
$totalPages = max(1, (int)ceil($totalRecords / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

// Fetch courses
$stmt = $pdo->prepare(
    'SELECT Course.CourseID, Course.CourseName, Course.Description,
            Course.Image, Course.AltText, Course.DurationWeeks,
            Course.LevelID, CourseLevel.LevelName
     FROM Course
     INNER JOIN CourseLevel
     ON Course.LevelID = CourseLevel.LevelID'
     . $whereSql .
    ' ORDER BY Course.CourseID DESC
      LIMIT :limit OFFSET :offset'
);

foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}

$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

$stmt->execute();
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Convert database rows into array
$courses = [];

foreach ($rows as $row) {
    $courses[] = [
        "id" => $row["CourseID"],
        "title" => $row["CourseName"],
        "description" => $row["Description"],
        "image" => $row["Image"],
        "alt" => $row["AltText"],
        "category" => [
            "Level" => $row["LevelName"],
            "Length" => $row["DurationWeeks"] . " weeks"
        ]
    ];
}

// Existing functions
$beginnerCourses = getCoursesByLevel($courses, "Beginner");
$courseSummaries = getCourseSummaries($courses);
$totalWeeks = getTotalWeeks($courses);

// Get course levels for filter
$levelStmt = $pdo->query(
    'SELECT LevelID, LevelName FROM CourseLevel ORDER BY LevelID'
);

$levels = $levelStmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title>Learning Platform</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <header>
        <h1>Learner Hub</h1>
        <p>Your Gateway for knowledge and success</p>
         <a href="logout.php">Logout</a>
    </header>

    <nav>
        <a href="#home">Home</a>
        <a href="#courses">Courses</a>
        <a href="#resources">Resources</a>
        <a href="#contact">Contact</a>
    </nav>

    <main>

        <section id="home">
            <h2>Welcome to learner hub</h2>
            <p>
                Welcome to the learner hub, a social learning platforms
                which is designed to enhanced the learning skills to
                help the students and also provide different knowledge.
            </p>

            <figure>
                <img src="https://edlinguist.com/wp-content/uploads/2021/01/learn--scaled.jpg"
                    alt="Learning together" width="200" height="200">
                <figcaption>Learn and grow</figcaption>
            </figure>
        </section>

        <section id="courses">
            <h2>Important courses</h2>

            <!-- Add New Course Link -->
            <a href="add.php">Add New Course</a>

            <br><br>

            <!-- Search and Filter Form -->
            <form method="get" action="index.php">

                <input type="search" name="q"
                    placeholder="Search"
                    value="<?= htmlspecialchars($search) ?>">

                <select name="filter">
                    <option value="">All</option>

                    <?php foreach ($levels as $level): ?>
                        <option
                            value="<?= (int)$level['LevelID'] ?>"
                            <?= ($filter == $level['LevelID']) ? 'selected' : '' ?>>

                            <?= htmlspecialchars($level['LevelName']) ?>

                        </option>
                    <?php endforeach; ?>

                </select>

                <button type="submit">Search</button>

                <a href="index.php">Reset</a>

            </form>

            <p>
                Showing <?= count($courses) ?> of <?= $totalRecords ?> courses.
            </p>

            <?php if (!$courses): ?>
                <p>No courses found.</p>
            <?php endif; ?>

            <?php foreach ($courses as $course): ?>
                <article>

                    <img src="<?= htmlspecialchars($course["image"]) ?>"
                        alt="<?= htmlspecialchars($course["alt"]) ?>"
                        width="200">

                    <h3><?= htmlspecialchars($course["title"]) ?></h3>

                    <p><?= htmlspecialchars($course["description"]) ?></p>

                    <p>
                        Level:
                        <?= htmlspecialchars($course["category"]["Level"]) ?>
                    </p>

                    <p>
                        Duration:
                        <?= formatDuration((int)$course["category"]["Length"]) ?>
                    </p>

                    <a href="edit.php?id=<?= (int)$course['id'] ?>">Edit</a>

                    <a href="delete.php?id=<?= (int)$course['id'] ?>">Delete</a>

                </article>
            <?php endforeach; ?>

            <!-- Numbered Pagination -->
            <?php if ($totalPages > 1): ?>

                <div class="pagination">

                    <?php
                    for ($i = 1; $i <= $totalPages; $i++) {

                        $linkParams = ['page' => $i];

                        if ($search !== '') {
                            $linkParams['q'] = $search;
                        }

                        if ($filter !== '') {
                            $linkParams['filter'] = $filter;
                        }

                        $url = 'index.php?' . http_build_query($linkParams);

                        echo '<a href="' . htmlspecialchars($url) . '" class="' .
                             ($page == $i ? 'active' : '') . '">' . $i . '</a> ';
                    }
                    ?>

                </div>

            <?php endif; ?>

        </section>

        <section id="beginner">
            <h2>Beginner Courses</h2>

            <?php foreach ($beginnerCourses as $course): ?>
                <article>

                    <img src="<?= htmlspecialchars($course["image"]) ?>"
                        alt="<?= htmlspecialchars($course["alt"]) ?>"
                        width="200">

                    <h3><?= htmlspecialchars($course["title"]) ?></h3>

                    <p><?= htmlspecialchars($course["description"]) ?></p>

                </article>
            <?php endforeach; ?>
        </section>

        <section>
            <h2>Course at a glance</h2>

            <ul>
                <?php foreach ($courseSummaries as $summary): ?>
                    <li><?= htmlspecialchars($summary) ?></li>
                <?php endforeach; ?>
            </ul>
        </section>

        <section>
            <h2>Total Study Time</h2>
            <p>Total study time: <?= $totalWeeks ?> weeks</p>
        </section>

        <section id="resources">
            <h2>Learning resources</h2>
            <p>Materials and guides as per your choices.</p>
        </section>

        <aside>
            <h2>Fast Information</h2>
            <ul>
                <li>Free online courses</li>
                <li>Practice Questions</li>
                <li>Free Material</li>
            </ul>

            <h3>Updates</h3>
            <p>New tutorials of web developments are available</p>
        </aside>

        <section id="media">
            <h2>Learning Media</h2>
            <p class="subtitle">Learn through videos and audio.</p>

            <div class="media-box">

                <div>
                    <h3>Watch Video</h3>
                    <video controls>
                        <source src="https://www.w3schools.com/html/movie.mp4"
                            type="video/mp4">
                    </video>
                </div>

                <div>
                    <h3>Listen to Audio</h3>
                    <audio controls>
                        <source src="https://www.w3schools.com/html/horse.ogg"
                            type="audio/ogg">
                    </audio>
                </div>

            </div>
        </section>

    </main>

</body>
</html>