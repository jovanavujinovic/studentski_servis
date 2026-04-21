<?php
class Student {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function getAll() {
        $stmt = $this->db->query("SELECT * FROM student");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($ime, $prezime, $broj_indeksa, $smer, $godina) {
        $stmt = $this->db->prepare("INSERT INTO student (ime, prezime, broj_indeksa, smer, godina) VALUES (?, ?, ?, ?, ?)");
        return $stmt->execute([$ime, $prezime, $broj_indeksa, $smer, $godina]);
    }
}