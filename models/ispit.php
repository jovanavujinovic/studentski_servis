<?php
class Ispit {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function getAll() {
        $sql = "SELECT ispit.*, student.ime, student.prezime, predmet.naziv 
                FROM ispit
                JOIN student ON ispit.student_id = student.id
                JOIN predmet ON ispit.predmet_id = predmet.id";

        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($datum, $predmet_id, $student_id, $ocena) {
        $stmt = $this->db->prepare("INSERT INTO ispit (datum, predmet_id, student_id, ocena) VALUES (?, ?, ?, ?)");
        return $stmt->execute([$datum, $predmet_id, $student_id, $ocena]);
    }
    public function getAverage() {
    $stmt = $this->db->query("SELECT AVG(ocena) as prosek FROM ispit WHERE ocena >= 6");
    return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    public function getAverageByStudent() {
    $sql = "SELECT student.id, student.ime, student.prezime, AVG(ispit.ocena) as prosek
            FROM ispit
            JOIN student ON ispit.student_id = student.id
            WHERE ispit.ocena >= 6
            GROUP BY student.id";

    return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
}
}