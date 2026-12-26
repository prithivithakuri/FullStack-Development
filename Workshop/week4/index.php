<?php
require __DIR__ . '/connect.php';
require_once __DIR__ . '/functions.php';

$search = trim($_GET['q'] ?? '');$filter = trim($_GET['filter'] ?? '');$page = max(1, (int) ($_GET['page'] ?? 1));$perPage = 9;

$where = [];$params = [];

if ($search !== '') {$where[] = 'c.course_name LIKE :search';
    $params['search'] = '\%' .$search . '%';
}

$filterInt = filter_var($filter, FILTER_VALIDATE_INT);
if ($filter !== '' &&$filterInt !== false && $filterInt > 0) {$where[] = 'c.Instructor_Id = :filter';
    $params['filter'] =$filterInt;
} else {
    $filter = '';
}

$whereSql =$where ? ' WHERE ' . implode(' AND ', $where) : '';$fromSql = ' FROM courses c LEFT JOIN instructors i ON c.Instructor_Id = i.instructor_id';

$count = $pdo->prepare('SELECT COUNT(*)' .$fromSql . $whereSql);$count->execute($params);$totalRecords = (int) $count->fetchColumn();$totalPages = max(1, (int) ceil($totalRecords / $perPage));
$page = min($page, $totalPages);$offset = ($page - 1) *$perPage;

$sql = 'SELECT c.course_id, c.course_code, c.course_name, c.Instructor_Id, i.full_name AS instructor_name, c.credits, c.MainImage'
     . $fromSql .$whereSql
     . ' ORDER BY c.course_id DESC LIMIT :limit OFFSET :offset';
$stmt = $pdo->prepare($sql);
foreach ($params as$key => $value) {$stmt->bindValue(':' . $key,$value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);$stmt->execute();
$rows =$stmt->fetchAll();

$instructors =$pdo->query('SELECT instructor_id, full_name FROM instructors ORDER BY full_name ASC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LearnHub | Student Learning Resources</title>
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
        h2 { color: #426b3d; margin-top: 0; }
        .filter-form {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 14px;
            align-items: center;
        }
        .filter-form input,
        .filter-form select {
            padding: 8px 10px;
            border: 1px solid #cbd6c4;
            border-radius: 6px;
            background: #fff;
            color: #24312b;
        }
        .filter-form button {
            padding: 8px 14px;
            border: 0;
            border-radius: 6px;
            background: #426b3d;
            color: #fff;
            font-weight: bold;
            cursor: pointer;
        }
        .filter-form button:hover { background: #263b30; }
        .result-meta {
            margin: 0 0 14px;
            color: #68756c;
            font-size: 14px;
        }
        .course-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
        }
        .course {
            overflow: hidden;
            border: 1px solid #e2e8dd;
            border-radius: 8px;
            display: flex;
            flex-direction: column;
        }
        .course img {
            width: 100%;
            height: 130px;
            object-fit: cover;
        }
        .course h3, .course p { margin: 10px; }
        .course .category {
            display: block;
            margin: 0 10px 10px;
            color: #477b3c;
            font-size: 13px;
            font-weight: bold;
        }
        .course-actions {
            margin: auto 10px 12px;
            display: flex;
            gap: 12px;
            font-size: 14px;
            font-weight: bold;
        }
        .pagination {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 18px;
        }
        .pagination a,
        .pagination strong {
            padding: 5px 10px;
            border: 1px solid #cbd6c4;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
        }
        .pagination strong {
            background: #426b3d;
            border-color: #426b3d;
            color: #fff;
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
        <a href="index.php">Home</a>
        <a href="#courses">Courses</a>
        <a href="add.php">Add Course</a>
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
                    <h2>Courses</h2>
                    <form class="filter-form" method="get" action="index.php">
                        <input type="search" name="q" placeholder="Search course name" value="<?= htmlspecialchars($search) ?>">
                        <select name="filter">
                            <option value="">All instructors</option>
                            <?php foreach ($instructors as$inst): ?>
                                <option value="<?= (int) $inst['instructor_id'] ?>" <?= ($filter === (string)$inst['instructor_id']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($inst['full_name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit">Search</button>
                        <a href="index.php">Reset</a>
                    </form>

                    <p class="result-meta">
                        Showing <?= count($rows) ?> of <?= $totalRecords ?> course<?= $totalRecords === 1 ? '' : 's' ?> (page <?= $page ?> of <?= $totalPages ?>).
                    </p>

                    <?php if (!$rows): ?>
                        <p>No records found.</p>
                    <?php else: ?>
                        <div class="course-grid">
                            <?php foreach ($rows as$row): ?>
                                <article class="course">
                                    <?php if (!empty($row['MainImage'])): ?>
                                        <img src="uploads/<?= rawurlencode($row['MainImage']) ?>" alt="<?= htmlspecialchars($row['course_name']) ?>">
                                    <?php endif; ?>
                                    <h3><?= htmlspecialchars($row['course_name']) ?></h3>
                                    <p>
                                        Instructor: <?= htmlspecialchars($row['instructor_name'] ?: ('ID #' . (int) $row['Instructor_Id'])) ?>
                                    </p>
                                    <span class="category">
                                        <?= htmlspecialchars($row['course_code']) ?> · <?= (int)$row['credits'] ?> credits
                                    </span>
                                    <div class="course-actions">
                                        <a href="edit.php?id=<?= (int) $row['course_id'] ?>">Edit</a>
                                        <a href="delete.php?id=<?= (int) $row['course_id'] ?>">Delete</a>
                                    </div>
                                </article>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <nav class="pagination" aria-label="Pagination">
                        <?php
                        for ($i = 1; $i <= $totalPages; $i++) {
                            $linkParams = ['page' =>$i];
                            if ($search !== '') {
                                $linkParams['q'] =$search;
                            }
                            if ($filter !== '') {
                                $linkParams['filter'] =$filter;
                            }
                            $url = 'index.php?' . http_build_query($linkParams);
                            if ($i ===$page) {
                                echo '<strong>' . $i . '</strong>';
                            } else {
                                echo '<a href="' . htmlspecialchars($url) . '">' . $i . '</a>';
                            }
                        }
                        ?>
                    </nav>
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