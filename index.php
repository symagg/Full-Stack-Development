<?php
require_once "functions.php";
$featuredCourses = [
    [
        "title" => "Web Development",
        "description" => "Learn to build websites with HTML and CSS.",
        "image" => "images/webdev.jpg",
        "alt" => "Web design on a laptop screen",
        "category" => [
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ]
    ],
    [
        "title" => "Programming Basics",
        "description" => "Understand variables, loops and functions",
        "image" => "images/programming.jpg",
        "alt" => "Programming code on a monitor",
        "category" => [
            "Level" => "Beginner",
            "Length" => "5 weeks"
        ]
    ],
    [
        "title" => "Database Systems",
        "description" => "Learn how to store and organise data",
        "image" => "images/database.jpg",
        "alt" => "Database servers in a data room",
        "category" => [
            "Level" => "Intermediate",
            "Length" => "8 weeks"
        ]
    ],
    [
        "title" => "Full Stack Development",
        "description" => "Learn frontend, backend and databases",
        "image" => "images/coding.jpg",
        "alt" => "Code on a laptop screen",
        "category" => [
            "Level" => "Intermediate",
            "Length" => "12 weeks"
        ]
    ]
];

//calling function//
$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks = getTotalWeeks($featuredCourses);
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
        </nav>
    </header>

    <div class="container">
        <main>
            <section id="courses">
                <h2>Courses</h2>
                <?php foreach ($featuredCourses as $course): ?>
                    <article>
                        <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
                        <h3><?= $course["title"] ?></h3>
                        <p><?= $course["description"] ?></p>
                        <span><?= $course["category"]["Level"] ?> · <?= $course["category"]["Length"] ?></span>
                    </article>
                <?php endforeach; ?>
            </section>

            <section id="beginner">
                <h2>Beginner Courses</h2>
                <?php foreach ($beginnerCourses as $course): ?>
                    <article>
                        <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
                        <h3><?= $course["title"] ?></h3>
                        <p><?= $course["description"] ?></p>
                        <span><?= $course["category"]["Level"] ?> · <?= $course["category"]["Length"] ?></span>
                    </article>
                <?php endforeach; ?>
            </section>

            <section id="glance">
                <h2>Course at a glance</h2>
                <ul>
                    <?php foreach ($courseSummaries as $summary): ?>
                        <li><?= $summary ?></li>
                    <?php endforeach; ?>
                </ul>
                <p><strong>Total study time: <?= formatDuration($totalWeeks) ?></strong></p>
            </section>

            <section id="resources">
                <h2>Study Resources</h2>
                <p>Useful links to help you study:</p>
                <ul>
                    <li><a href="https://developer.mozilla.org" target="_blank">MDN Web Docs</a></li>
                    <li><a href="https://www.w3schools.com" target="_blank">W3Schools</a></li>
                    <li><a href="https://www.freecodecamp.org" target="_blank">freeCodeCamp</a></li>
                </ul>
                <h3>Study Tips</h3>
                <ol>
                    <li>Practise coding every day</li>
                    <li>Revision</li>
                    <li>Maintain Consistency</li>
                </ol>
            </section>

            <section id="media">
                <h2>Media</h2>

                <figure>
                    <img src="images/study.jpg" alt="Students studying together" width="300">
                    <figcaption>Studying as a group helps you learn </figcaption>
                </figure>

                <figure>
                    <img src="images/coding.jpg" alt="Code on a laptop screen" width="300">
                    <figcaption>Practise coding regularly</figcaption>
                </figure>

                <h3>Video Lesson</h3>
                <video controls width="300">
                    <source src="media/lesson.mp4" type="video/mp4">
                    Your browser does not support video
                </video>

                <h3>Audio</h3>
                <audio controls>
                    <source src="media/audio.mp3" type="audio/mpeg">
                    Your browser does not support audio
                </audio>
            </section>
        </main>

        <aside id="announcements">
            <h2>Announcements</h2>
            <ul>
                <li>
                    <strong>New Course: Full Stack Development</strong>
                    <span> Learn front-end, back-end and databases in one course.</span>
                </li>
                <li>
                    <strong>Upcoming Workshops(1 tp 12) </strong>
                    <span> Keep uploading your workshop to the server and GitHub.</span>
                </li>
                <li>
                    <strong>Exam in Week 7</strong>
                    <span>Start revising early and check the notice board for the timetable.</span>
                </li>
                <li>
                    <strong>Assessment Submission in Week 10</strong>
                    <span>Submit your final assessment before the deadline to avoid penalties.</span>
                </li>
            </ul>
        </aside>
    </div>

    <footer>
        <p>&copy; 2026 StudyHub</p>
    </footer>

</body>
</html>