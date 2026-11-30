<?php

require 'getdata.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

header('Content-Type: application/json; charset=utf-8');

$class = $_GET['class'] ?? '';
$students = getStudents();

if ($class === 'all') {
    echo json_encode($students, JSON_UNESCAPED_UNICODE);
    exit;
}

if (!in_array($class, DATA['classes'], true)) {
    http_response_code(400);

    echo json_encode(
        ['error' => 'Érvénytelen osztály.'],
        JSON_UNESCAPED_UNICODE
    );
    exit;
}

$classStudents = array_values(array_filter(
    $students,
    static fn (array $student): bool => $student['class'] === $class
));

echo json_encode($classStudents, JSON_UNESCAPED_UNICODE);