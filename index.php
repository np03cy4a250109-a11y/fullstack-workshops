<?php
require_once 'functions.php';
require_once 'functions.php';

$featuredCourses = [
    [
        "title" => "Full Stack Web Development",
        "description" => "Learn semantic HTML5, responsive CSS3, and modern JavaScript fundamentals.",
        "image" => "https://placeholder.com",
        "alt" => "Laptop screen showing HTML and CSS code",
        "category" => [
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ]
    ],
    [
        "title" => "Database Management",
        "description" => "Master SQL queries, normalization, and relational database architecture.",
        "image" => "https://placeholder.com",
        "alt" => "Diagram of relational database tables",
        "category" => [
            "Level" => "Beginner",
            "Length" => "5 weeks"
        ]
    ],
    [
        "title" => "Software Engineering Principles",
        "description" => "Explore Agile workflows, Git version control, and collaborative deployment.",
        "image" => "https://placeholder.com",
        "alt" => "Team collaborating on software architecture",
        "category" => [
            "Level" => "Intermediate",
            "Length" => "8 weeks"
        ]
    ]
];

$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks = getTotalWeeks($featuredCourses);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduHub | Student Learning Resource Platform</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header class="site-header">
        <div class="brand">
            <h1>EduHub</h1>
            <p>Your Academic Resource Companion</p>
        </div>
        <nav class="main-nav">
            <ul>
                <li><a href="#courses">All Courses</a></li>
                <li><a href="#beginner">Beginner Track</a></li>
                <li><a href="#summary">Course Summary</a></li>
                <li><a href="#multimedia">Lectures</a></li>
                <li><a href="#announcements">Updates</a></li>
            </ul>
        </nav>
    </header>

    <div class="page-layout">
        
        <main class="main-content">
            <!-- Section 1: All Featured Courses (Task 2) -->
            <section id="courses" class="content-section">
                <h2>Featured Modules</h2>
                <div class="card-grid">
                    <?php foreach ($featuredCourses as $course): ?>
                        <article class="card">
                            <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
                            <h3><?= $course["title"] ?></h3>
                            <p><?= $course["description"] ?></p>
                            <p class="course-meta">
                                <strong>Level:</strong> <?= $course["category"]["Level"] ?> | 
                                <strong>Duration:</strong> <?= formatDuration((int) $course["category"]["Length"]) ?>
                            </p>
                            <a href="#resources" class="btn">View Syllabus</a>
                        </article>
                    <?php endforeach; ?>
                </div>
            </section>

            <!-- Section 2: Beginner Courses Only (Task 3.1: array_filter) -->
            <section id="beginner" class="content-section">
                <h2>Beginner Courses</h2>
                <div class="card-grid">
                    <?php foreach ($beginnerCourses as $course): ?>
                        <article class="card">
                            <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
                            <h3><?= $course["title"] ?></h3>
                            <p><?= $course["description"] ?></p>
                            <p class="course-meta">
                                <strong>Level:</strong> <?= $course["category"]["Level"] ?> | 
                                <strong>Duration:</strong> <?= formatDuration((int) $course["category"]["Length"]) ?>
                            </p>
                            <a href="#resources" class="btn">Start Learning</a>
                        </article>
                    <?php endforeach; ?>
                </div>
            </section>

            <!-- Section 3: Course at a Glance & Total Study Time (Tasks 3.2 & 3.3: array_map & array_reduce) -->
            <section id="summary" class="content-section">
                <h2>Course at a Glance</h2>
                <ul class="summary-list">
                    <?php foreach ($courseSummaries as $summary): ?>
                        <li><?= $summary ?></li>
                    <?php endforeach; ?>
                </ul>
                <p class="total-time">Total study time: <?= formatDuration($totalWeeks) ?></p>
            </section>

            <!-- Section 4: Multimedia Learning Center -->
            <section id="multimedia" class="content-section">
                <h2>Multimedia Learning Center</h2>
                <figure class="media-figure">
                    <img src="https://placeholder.com" alt="Diagram showing desktop, tablet, and mobile viewports">
                    <figcaption>Figure 1: Mobile-first responsive web design breakpoints across devices.</figcaption>
                </figure>

                <div class="media-box">
                    <h3>Video Tutorial: CSS Grid & Flexbox</h3>
                    <video controls width="100%">
                        <source src="assets/tutorial.mp4" type="video/mp4">
                        Your browser does not support the HTML5 video tag.
                    </video>
                </div>

                <div class="media-box">
                    <h3>Podcast: Exam Preparation Tips</h3>
                    <audio controls>
                        <source src="assets/podcast.mp3" type="audio/mpeg">
                        Your browser does not support the HTML5 audio tag.
                    </audio>
                </div>
            </section>
        </main>

        <aside id="announcements" class="sidebar">
            <section class="sidebar-widget">
                <h3>Academic Announcements</h3>
                <ul>
                    <li><strong>Week 2 Workshop:</strong> Dynamic PHP arrays & functions live!</li>
                    <li><strong>Server Maintenance:</strong> Student server offline Sunday 2 AM.</li>
                    <li><strong>Library Hours:</strong> Extended until 9 PM during exam week.</li>
                </ul>
            </section>

            <section id="resources" class="sidebar-widget">
                <h3>Quick Download Links</h3>
                <ul class="resource-links">
                    <li><a href="#">HTML5 Semantic Cheat Sheet (PDF)</a></li>
                    <li><a href="#">CSS Flexbox & Grid Guide (PDF)</a></li>
                    <li><a href="#">PHP Array Functions Reference</a></li>
                </ul>
            </section>
        </aside>

    </div>

    <footer class="site-footer">
        <p>&copy; 2026 EduHub Student Learning Platform. Built for Week 2 Workshop.</p>
    </footer>

</body>
</html>
