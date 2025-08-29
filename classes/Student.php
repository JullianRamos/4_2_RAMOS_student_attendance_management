<?php
require_once 'Database.php';

class Student extends Database {
    public function __construct() {
        parent::__construct('students');
    }

    // Additional methods specific to Student
    public function getStudentWithAttendance($studentId) {
        $sql = "SELECT s.*, a.* FROM students s 
                LEFT JOIN attendance a ON s.id = a.student_id 
                WHERE s.id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $studentId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
