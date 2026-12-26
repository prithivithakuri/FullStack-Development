<?php
require __DIR__ . '/connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT course_id, course_code, course_name, Instructor_Id, credits, MainImage
     FROM courses
     WHERE course_id = :id'
);
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found.');
}

$instructors = $pdo->query('SELECT instructor_id, full_name FROM instructors ORDER BY full_name ASC')->fetchAll();
$validInstructorIds = array_flip(array_map(static fn($row) => (int) $row['instructor_id'], $instructors));

$errors = [];
$courseCode = $record['course_code'];
$courseName = $record['course_name'];
$instructorId = (int) $record['Instructor_Id'];
$credits = (int) $record['credits'];
$currentImage = $record['MainImage'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $courseCode = trim($_POST['course_code'] ?? '');
    $courseName = trim($_POST['course_name'] ?? '');
    $instructorId = filter_var($_POST['instructor_id'] ?? '', FILTER_VALIDATE_INT);
    $credits = filter_var($_POST['credits'] ?? '', FILTER_VALIDATE_INT);

    if ($courseCode === '' || mb_strlen($courseCode) > 20) {
        $errors[] = 'Course code is required and must be 20 characters or fewer.';
    }
    if ($courseName === '' || mb_strlen($courseName) > 150) {
        $errors[] = 'Course name is required and must be 150 characters or fewer.';
    }
    if ($instructorId === false || $instructorId < 1 || !isset($validInstructorIds[$instructorId])) {
        $errors[] = 'Please select a valid instructor.';
    }
    if ($credits === false || $credits < 1 || $credits > 30) {
        $errors[] = 'Credits must be a whole number between 1 and 30.';
    }

    $maxSize = 2 * 1024 * 1024;
    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    $newImageFile = null;
    $newImagePath = null;
    $file = $_FILES['file'] ?? null;

    if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'The upload failed. Please try again.';
        } elseif ($file['size'] > $maxSize) {
            $errors[] = 'File is too large (maximum 2 MB).';
        } else {
            $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
            if (!isset($allowed[$mime])) {
                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
            } elseif (!$errors) {
                $uploadDir = __DIR__ . '/uploads';
                if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true) && !is_dir($uploadDir)) {
                    $errors[] = 'Upload directory is not available.';
                } else {
                    $newImageFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
                    $newImagePath = $uploadDir . '/' . $newImageFile;
                    if (!move_uploaded_file($file['tmp_name'], $newImagePath)) {
                        $errors[] = 'The image could not be saved.';
                        $newImageFile = null;
                        $newImagePath = null;
                    }
                }
            }
        }
    }

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'UPDATE courses
                 SET course_code = :code,
                     course_name = :name,
                     Instructor_Id = :instructor_id,
                     credits = :credits,
                     MainImage = COALESCE(:image, MainImage)
                 WHERE course_id = :id'
            );
            $stmt->execute([
                'code' => $courseCode,
                'name' => $courseName,
                'instructor_id' => $instructorId,
                'credits' => $credits,
                'image' => $newImageFile,
                'id' => $id,
            ]);

            if ($newImageFile !== null && !empty($currentImage)) {
                $oldPath = __DIR__ . '/uploads/' . basename($currentImage);
                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            }

            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            if ($newImagePath !== null && is_file($newImagePath)) {
                unlink($newImagePath);
            }
            error_log($e->getMessage());
            $errors[] = 'The record could not be updated. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Course | LearnHub</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: Arial, sans-serif; color: #24312b; background: #f5f7f2; }
        header { padding: 25px; text-align: center; background: #263b30; color: #fff; }
        header h1 { margin: 0; }
        nav { display: flex; justify-content: center; flex-wrap: wrap; gap: 25px; padding: 14px; background: #b9df83; }
        nav a { color: #203322; text-decoration: none; font-weight: bold; }
        nav a:hover { color: #fff; }
        main { width: min(620px, 92%); margin: 25px auto; }
        .box { background: #fff; border: 1px solid #e2e8dd; border-radius: 9px; padding: 22px; }
        h2 { color: #426b3d; margin-top: 0; }
        label { display: block; margin-top: 12px; font-weight: bold; color: #24312b; }
        input, select { width: 100%; padding: 9px 10px; margin-top: 5px; border: 1px solid #cbd6c4; border-radius: 6px; background: #fff; }
        button { margin-top: 18px; padding: 10px 18px; background: #426b3d; color: #fff; border: 0; border-radius: 6px; font-weight: bold; cursor: pointer; }
        button:hover { background: #263b30; }
        .back { margin-left: 12px; color: #477b3c; text-decoration: none; font-weight: bold; }
        .errors { background: #e8f1dc; border-left: 4px solid #426b3d; padding: 10px 16px; border-radius: 6px; }
        .preview { margin-top: 12px; max-width: 240px; border-radius: 8px; display: block; }
        footer { padding: 18px; text-align: center; color: #fff; background: #263b30; margin-top: 30px; }
    </style>
</head>
<body>
    <header><h1>LearnHub</h1></header>
    <nav aria-label="Main navigation">
        <a href="index.php">Home</a>
        <a href="index.php#courses">Courses</a>
        <a href="add.php">Add Course</a>
    </nav>
    <main>
        <div class="box">
            <h2>Edit Course</h2>
            <?php if ($errors): ?>
                <ul class="errors">
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
            <form method="post" enctype="multipart/form-data">
                <label for="course_code">Course Code</label>
                <input type="text" id="course_code" name="course_code" maxlength="20" required value="<?= htmlspecialchars($courseCode) ?>">

                <label for="course_name">Course Name</label>
                <input type="text" id="course_name" name="course_name" maxlength="150" required value="<?= htmlspecialchars($courseName) ?>">

                <label for="instructor_id">Instructor</label>
                <select id="instructor_id" name="instructor_id" required>
                    <option value="">Select instructor</option>
                    <?php foreach ($instructors as $inst): ?>
                        <option value="<?= (int) $inst['instructor_id'] ?>" <?= ((int) $instructorId === (int) $inst['instructor_id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($inst['full_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <label for="credits">Credits</label>
                <input type="number" id="credits" name="credits" min="1" max="30" required value="<?= htmlspecialchars((string) $credits) ?>">

                <?php if (!empty($currentImage)): ?>
                    <img class="preview" src="uploads/<?= rawurlencode($currentImage) ?>" alt="Current course image">
                <?php endif; ?>

                <label for="file">Replace Image (JPG, PNG or WEBP, maximum 2 MB)</label>
                <input type="file" id="file" name="file" accept="image/jpeg,image/png,image/webp">

                <button type="submit">Save</button>
                <a class="back" href="index.php">Cancel</a>
            </form>
        </div>
    </main>
    <footer><p>&copy; 2026 LearnHub | Student Learning Resource Platform</p></footer>
</body>
</html>