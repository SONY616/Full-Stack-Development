<?php

require_once 'functions.php';
require_once 'functions.php';

$courses = [
    [
        "title" => "Programming",
        "description" => "Learn programming languages such as Java, Python, C++, etc.",
        "image" => "https://img.magnific.com/free-vector/laptop-with-program-code-isometric-icon-software-development-programming-applications-dark-neon_39422-971.jpg?semt=ais_hybrid&w=740&q=80",
        "alt" => "Programming code on a computer screen",
        "category" => [
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ]
    ],
    [
        "title" => "Web Development",
        "description" => "Learn website development using HTML, CSS, JavaScript, etc.",
        "image" => "https://img.magnific.com/free-photo/web-design-technology-browsing-programming-concept_53876-163260.jpg?semt=ais_hybrid&w=740&q=80",
        "alt" => "Web development on a computer screen",
        "category" => [
            "Level" => "Beginner",
            "Length" => "5 weeks"
        ]
    ],
    [
        "title" => "Python Programming",
        "description" => "Learn advanced Python programming concepts.",
        "image" => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQABNRMVyl5pTxGcJOEzW4ig1cyBF2uLFkdQMw9UwL4jx9xx4mqPAkOWlBq&s=10",
        "alt" => "Python programming code",
        "category" => [
            "Level" => "Advanced",
            "Length" => "8 weeks"
        ]
    ]
];
$beginnerCourses = getCoursesByLevel($courses, "Beginner");
$courseSummaries = getCourseSummaries($courses);
$totalWeeks = getTotalWeeks($courses);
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
        <p>Your Gateway for knowledge and sucess</p>
    </header>
    <nav>
        <a href="#home">Home</a>
        <a href="#courses">Courses</a>
        <a href="#resources">Resourses</a>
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
            <?php foreach ($courses as $course): ?>
                <article>
                    <img src="<?= htmlspecialchars($course["image"]) ?>"
                        alt="<?= htmlspecialchars($course["alt"]) ?>"
                        width="200">
                    <h3><?= htmlspecialchars($course["title"]) ?></h3>
                    <p><?= htmlspecialchars($course["description"]) ?></p>
                    <p>Level: <?= htmlspecialchars($course["category"]["Level"]) ?></p>
                    <p>Duration: <?= formatDuration((int)$course["category"]["Length"]) ?></p>
                </article>
            <?php endforeach; ?>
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
            <h2>Fast Informtion</h2>
            <ul>
                <li>Free online courses</li>
                <li>Practices Question</li>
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
