<?php
require_once 'functions.php';
require_once 'functions.php';

$featuredCourses = [
    [
        "title" => "Web Development",
        "description" => "Learn the basics of HTML and CSS.",
        "image" => "https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=700",
        "alt" => "Laptop used for web development",
        "category" => ["Level" => "Beginner", "Length" => "6 weeks"]
    ],
    [
        "title" => "Business Studies",
        "description" => "Explore management and teamwork.",
        "image" => "https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?w=700",
        "alt" => "Notebook and laptop on a study desk",
        "category" => ["Level" => "Intermediate", "Length" => "8 weeks"]
    ],
    [
        "title" => "Creative Thinking",
        "description" => "Develop ideas and solve problems.",
        "image" => "https://images.unsplash.com/photo-1455390582262-044cbest?w=700",
        "alt" => "Notebook and pen for creative work",
        "category" => ["Level" => "Beginner", "Length" => "5 weeks"]
    ]
];

$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks = getTotalWeeks($featuredCourses);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Student Learning Resources</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #24312b;
            background: #f5f7f2;
        }
        header {
            padding: 25px;
            text-align: center;
            background: #263b30;
            color: white;
        }
        header h1 { margin: 0; }
        header p { margin: 4px 0 0; }
        nav {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 25px;
            padding: 14px;
            background: #b9df83;
        }
        nav a {
            color: #203322;
            text-decoration: none;
            font-weight: bold;
        }
        nav a:hover { color: #fff; }
        main {
            width: min(1100px, 92%);
            margin: auto;
        }
        .welcome {
            margin: 25px 0;
            padding: 35px;
            text-align: center;
            background: #e8f1dc;
            border-radius: 10px;
        }
        .page-layout {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 25px;
        }
        section, aside {
            margin-bottom: 25px;
            padding: 22px;
            background: white;
            border-radius: 9px;
        }
        h2 { color: #426b3d; }
        .course-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
        }
        .course {
            overflow: hidden;
            border: 1px solid #e2e8dd;
            border-radius: 8px;
        }
        .course img {
            width: 100%;
            height: 130px;
            object-fit: cover;
        }
        .course h3, .course p { margin: 10px; }
        .course .category {
            display: block;
            margin: 10px;
            color: #477b3c;
            font-size: 13px;
            font-weight: bold;
        }
        li { margin: 8px 0; }
        a { color: #477b3c; }
        a:hover { color: #8bbd4d; }
        video {
            display: block;
            width: 100%;
            max-height: 300px;
            margin-bottom: 15px;
            border-radius: 7px;
            background: #000;
        }
        audio { width: 100%; }
        figure { margin: 0; }
        figure img {
            width: 100%;
            max-height: 260px;
            object-fit: cover;
            border-radius: 8px;
        }
        figcaption {
            margin-top: 6px;
            color: #68756c;
            font-size: 14px;
        }
        footer {
            padding: 18px;
            text-align: center;
            color: white;
            background: #263b30;
        }
        @media (max-width: 750px) {
            .page-layout { grid-template-columns: 1fr; }
            .course-grid { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 480px) {
            nav { gap: 12px; }
            .course-grid { grid-template-columns: 1fr; }
            .welcome { padding: 22px; }
        }
    </style>
</head>
<body>
    <header>
        <h1>LearnHub</h1>
        <p>Your student learning space</p>
    </header>

    <nav aria-label="Main navigation">
        <a href="#home">Home</a>
        <a href="#courses">Courses</a>
        <a href="#resources">Resources</a>
        <a href="#media">Media</a>
        <a href="#about">About</a>
    </nav>

    <main id="home">
        <section class="welcome">
            <h2>Learn something new every day</h2>
            <p>Explore useful lessons, study materials and learning resources in one place.</p>
        </section>

        <div class="page-layout">
            <div class="content">
                <section id="courses">
                    <h2>Popular Courses</h2>
                    <div class="course-grid">
                        <?php foreach ($featuredCourses as $course): ?>
                            <article class="course">
                                <img src="<?= htmlspecialchars($course["image"]) ?>" alt="<?= htmlspecialchars($course["alt"]) ?>">
                                <h3><?= htmlspecialchars($course["title"]) ?></h3>
                                <p><?= htmlspecialchars($course["description"]) ?></p>
                                <span class="category">
                                    <?= htmlspecialchars($course["category"]["Level"]) ?> ·
                                    <?= htmlspecialchars($course["category"]["Length"]) ?>
                                </span>
                            </article>
                        <?php endforeach; ?>
                    </div>
                </section>

                <section id="beginner">
                    <h2>Beginner Courses</h2>
                    <div class="course-grid">
                        <?php foreach ($beginnerCourses as $course): ?>
                            <article class="course">
                                <img src="<?= htmlspecialchars($course["image"]) ?>" alt="<?= htmlspecialchars($course["alt"]) ?>">
                                <h3><?= htmlspecialchars($course["title"]) ?></h3>
                                <p><?= htmlspecialchars($course["description"]) ?></p>
                                <span class="category">
                                    <?= htmlspecialchars($course["category"]["Level"]) ?> ·
                                    <?= htmlspecialchars($course["category"]["Length"]) ?>
                                </span>
                            </article>
                        <?php endforeach; ?>
                    </div>
                </section>

                <section>
                    <h2>Course at a Glance</h2>
                    <ul>
                        <?php foreach ($courseSummaries as $summary): ?>
                            <li><?= htmlspecialchars($summary) ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <p><strong>Total study time: <?= $totalWeeks ?> weeks</strong></p>
                </section>

                <section id="resources">
                    <h2>Study Resources</h2>
                    <ul>
                        <li><a href="https://developer.mozilla.org/en-US/docs/Learn" target="_blank" rel="noopener">HTML and CSS learning guide</a></li>
                        <li><a href="https://www.khanacademy.org/" target="_blank" rel="noopener">Free lessons from Khan Academy</a></li>
                        <li><a href="https://www.w3schools.com/" target="_blank" rel="noopener">Web development tutorials</a></li>
                    </ul>
                </section>

                <section id="media">
                    <h2>Learning Media</h2>
                    <h3>Sample Video</h3>
                    <video controls preload="metadata">
                        <source src="What%20Meme.mp4" type="video/mp4">
                        Your browser does not support video. Please open What Meme.mp4 directly to check the file.
                    </video>

                    <h3>Sample Audio</h3>
                    <audio controls>
                        <source src="Driver%20ma%20mailo%20Motor%20Chalaudai%20%23nepalonlinemusic%20%23visitnepal2026%20%23youtubeshorts%20%23shortvideo.mp3" type="audio/mpeg">
                        Your browser does not support audio.
                    </audio>
                </section>
            </div>

            <aside>
                <h2>Study Tip</h2>
                <p>Study a little every day and take short breaks to stay focused.</p>
                <h2>Announcements</h2>
                <ul>
                    <li>Explore a new topic this week.</li>
                    <li>Practice what you learn.</li>
                </ul>
            </aside>
        </div>

        <section id="about" class="about">
            <h2>About LearnHub</h2>
            <figure>
                <img src="https://images.unsplash.com/photo-1521737711867-e3b97375f902?w=900" alt="Students working together in a study group">
                <figcaption>Students learning and sharing ideas together.</figcaption>
            </figure>
            <p>LearnHub helps students find academic resources and improve their knowledge and skills.</p>
        </section>
    </main>

    <footer>
        <p>&copy; 2026 LearnHub | Student Learning Resource Platform</p>
    </footer>
</body>
</html>
