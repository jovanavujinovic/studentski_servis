<?php
require_once "config/database.php";
require_once "controllers/StudentController.php";
require_once "controllers/PredmetController.php";
require_once "controllers/IspitController.php";

$page = $_GET['page'] ?? 'students';
$action = $_GET['action'] ?? null;

if ($page == 'predmeti') {
    $controller = new PredmetController();

    if ($action == 'store') {
        $controller->store();
    } else {
        $controller->index();
    }
}
elseif ($page == 'ispiti') {
    $controller = new IspitController();

    if ($action == 'store') {
        $controller->store();
    } else {
        $controller->index();
    }
}
 else {
    $controller = new StudentController();

    if ($action == 'store') {
        $controller->store();
    } else {
        $controller->index();
    }
} 