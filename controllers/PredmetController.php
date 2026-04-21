<?php
require_once "models/Predmet.php";

class PredmetController {

    public function index() {
        global $pdo;
        $predmet = new Predmet($pdo);
        $predmeti = $predmet->getAll();

        include "views/predmet_list.php";
    }

    public function store() {
        global $pdo;

        $predmet = new Predmet($pdo);

        $predmet->create(
            $_POST['naziv'],
            $_POST['profesor'],
            $_POST['espb']
        );

        header("Location: index.php?page=predmeti");
    }
}