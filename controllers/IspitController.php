<?php
require_once "models/Ispit.php";
require_once "models/Student.php";
require_once "models/Predmet.php";

class IspitController {

  public function index() {
    global $pdo;

    $ispitModel = new Ispit($pdo);
    $studentModel = new Student($pdo);
    $predmetModel = new Predmet($pdo);

    $ispiti = $ispitModel->getAll();
    $students = $studentModel->getAll();
    $predmeti = $predmetModel->getAll();

   $avg = $ispitModel->getAverage();
$avgByStudent = $ispitModel->getAverageByStudent();

    include "views/ispit_list.php";
}

    public function store() {
        global $pdo;

        $ispit = new Ispit($pdo);

        $ispit->create(
            $_POST['datum'],
            $_POST['predmet_id'],
            $_POST['student_id'],
            $_POST['ocena']
        );

        header("Location: index.php?page=ispiti");
    }
}