<?php
class Predmet {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function getAll() {
        $stmt = $this->db->query("SELECT * FROM predmet");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($naziv, $profesor, $espb) {
        $stmt = $this->db->prepare("INSERT INTO predmet (naziv, profesor, espb) VALUES (?, ?, ?)");
        return $stmt->execute([$naziv, $profesor, $espb]);
    }
}