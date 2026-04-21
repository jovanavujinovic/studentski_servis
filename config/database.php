<?php
$pdo = new PDO("mysql:host=localhost;dbname=studentski_servis", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
?>