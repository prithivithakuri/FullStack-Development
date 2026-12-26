<?php
require_once 'functions.php';

$dataFile = __DIR__ . '/courses.json';

$defaultCourses = [
    [
        'title' => 'Web Development',
        'description' => 'Learn the basics of HTML and CSS.',
        'image' => 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=700',
        'alt' => 'Laptop used for web development',
        'category' => ['Level' => 'Beginner', 'Length' => '6 weeks'],
    ],
    [
        'title' => 'Business Studies',
        'description' => 'Explore management and teamwork.',
        'image' => 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?w=700',
        'alt' => 'Notebook and laptop on a study desk',
        'category' => ['Level' => 'Intermediate', 'Length' => '8 weeks'],
    ],
    [
        'title' => 'Creative Thinking',
        'description' => 'Develop ideas and solve problems.',
        'image' => 'https://images.unsplash.com/photo-1455390582262-044c67005a8e?w=700',
        'alt' => 'Notebook and pen for creative work',
        'category' => ['Level' => 'Beginner', 'Length' => '5 weeks'],
    ],
];

if (!file_exists($dataFile)) {
    file_put_contents($dataFile, json_encode($defaultCourses, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
}

$courses = json_decode((string) file_get_contents($dataFile), true);
if (!is_array($courses) \vert{}\vert{}$courses === []) {
    $courses =$defaultCourses;
}

$index = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if ($index === false \vert{}\vert{}$index === null || !isset($courses[$index])) {
    header('Location: index.php');
    exit;
}

function h(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function isLocalUpload(string $image): bool
{
    return str_starts_with($image, 'uploads/');
}

$course =$courses[$index];$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $oldImage = (string) ($course['image'] ?? '');

    unset($courses[$index]);
    $courses = array_values($courses);

    $saved = file_put_contents($dataFile,
        json_encode($courses, JSON_PRETTY_