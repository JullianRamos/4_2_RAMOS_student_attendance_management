<?php
require_once 'Database.php';

class Attendance extends Database {
    public function __construct() {
        parent::__construct('attendance');
    }

    // Additional methods specific to Attendance
    public function getAttendanceByDate($date) {
        $sql = "SELECT a.*, s.name as student_name 
                FROM attendance a 
                JOIN students s ON a.student_id = s.id 
                WHERE a.date = :date";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['date' => $date]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
