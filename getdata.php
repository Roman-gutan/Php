<?php

require_once 'classroom-data.php';

function getStudent(string $class): array
{
    $gender = random_int(0, 1);

    if ($gender === 0) {
        $firstnameList = DATA['firstnames']['women'];
    } else {
        $firstnameList = DATA['firstnames']['men'];
    }

    return [
        'lastname' => DATA['lastnames'][array_rand(DATA['lastnames'])],
        'firstname' => $firstnameList[array_rand($firstnameList)],
        'gender' => $gender,
        'class' => $class,
    ];
}

function generateStudents(): array
{
    $students = [];

    foreach (DATA['classes'] as $class) {
        $count = random_int(10, 15);

        for ($i = 0; $i < $count; $i++) {
            $students[] = getStudent($class);
        }
    }

    return $students;
}

function getStudents(): array
{
    if (!isset($_SESSION['students'])) {
        $_SESSION['students'] = generateStudents();
    }

    return $_SESSION['students'];
}