<?php

require_once 'classroom-data.php';

session_start();

if (!isset($_SESSION['school'])) {

    $students = [];
    $grades = [];

    foreach (DATA['classes'] as $class) {

        $count = rand(10, 15);
        for ($i = 0; $i < $count; $i++) {

            $isBoy = rand(0, 1);

            $lastname = DATA['lastnames'][array_rand(DATA['lastnames'])];

            if ($isBoy) {
                $firstname = DATA['firstnames']['men'][array_rand(DATA['firstnames']['men'])];
                $gender = 'Fiú';
            } else {
                $firstname = DATA['firstnames']['women'][array_rand(DATA['firstnames']['women'])];
                $gender = 'Lány';
            }

            $students[] = [
                'lastname' => $lastname,
                'firstname' => $firstname,
                'class' => $class,
                'gender' => $gender
            ];

            foreach($students as $student){

                $jegy = rand(1,5);

                $a = rand(0,7);

                $sub1 = DATA['subjects'][$a];
                $sub2 = DATA['subjects'][$a];
                $sub3 = DATA['subjects'][$a];
                $sub4 = DATA['subjects'][$a];
                $sub5 = DATA['subjects'][$a];

                $grades[] = [
                    'sub1' => $subject1,
                    'grade1' => $grade,
                    'sub2' => $subject2,
                    'grade2' => $grade,
                    'sub3' => $subject3,
                    'grade3' => $grade,
                    'sub4' => $subject4,
                    'grade4' => $grade,
                    'sub5' => $subject5,
                    'grade5' => $grade
                ];

            }
        }
    }

    $_SESSION['school'] = $students;
}

$students = $_SESSION['school'];

$action = $_GET['action'] ?? '';

if ($action == 'class') {

    $class = $_GET['class'] ?? '';

    $filtered = array_filter(
        $students,
        fn($s) => $s['class'] === $class
    );

    echo json_encode(array_values($filtered));
}

if ($action == 'all') {
    echo json_encode($students);
}