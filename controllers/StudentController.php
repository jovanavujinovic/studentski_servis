<?php
require_once "models/Student.php";
class StudentController {

    public function index() {
        global $pdo;
        $student = new Student($pdo);
        $students = $student->getAll();

        include "views/student_list.php";
    }

public function store() {
    global $pdo;

    $student = new Student($pdo);

    $student->create(
        $_POST['ime'],
        $_POST['prezime'],
        $_POST['broj_indeksa'],
        $_POST['smer'],
        $_POST['godina']
    );

    header("Location: index.php");
}

}