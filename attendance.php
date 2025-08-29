<?php
require_once 'classes/Attendance.php';
require_once 'classes/Student.php';
require_once 'includes/header_crud.php';

$attendance = new Attendance();
$student = new Student();
$message = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $date = $_POST['date'] ?? date('Y-m-d');
    $status = $_POST['status'] ?? [];
    $remarks = $_POST['remarks'] ?? [];
    
    // Delete existing attendance for the selected date
    $attendance->getPdo()->prepare("DELETE FROM attendance WHERE date = ?")->execute([$date]);
    
    // Insert new attendance records
    $stmt = $attendance->getPdo()->prepare("INSERT INTO attendance (student_id, date, status, remarks) VALUES (?, ?, ?, ?)");
    
    $success = true;
    if (!empty($status)) {
        foreach ($status as $studentId => $statusValue) {
            $success = $success && $stmt->execute([
                $studentId,
                $date,
                $statusValue,
                $remarks[$studentId] ?? ''
            ]);
        }
    }
    
    if ($success) {
        $message = '<div class="alert alert-success">Attendance saved successfully!</div>';
    } else {
        $message = '<div class="alert alert-danger">Error saving attendance.</div>';
    }
}

// Get selected date or use today's date
$selectedDate = $_GET['date'] ?? date('Y-m-d');

// Get all students
$students = $student->readAll();

// Get attendance for selected date
$attendanceRecords = $attendance->getAttendanceByDate($selectedDate);
$attendanceData = [];
foreach ($attendanceRecords as $record) {
    $attendanceData[$record['student_id']] = $record;
}
?>

<h2>Attendance Management</h2>
<?php echo $message; ?>

<!-- Date Selector -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-6">
                <label for="date" class="form-label">Select Date</label>
                <div class="input-group">
                    <input type="date" class="form-control" id="date" name="date" 
                           value="<?php echo htmlspecialchars($selectedDate); ?>" 
                           max="<?php echo date('Y-m-d'); ?>">
                    <button class="btn btn-primary" type="submit">Load</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Attendance Form -->
<form method="POST" action="">
    <input type="hidden" name="date" value="<?php echo htmlspecialchars($selectedDate); ?>">
    
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Attendance for <?php echo date('F j, Y', strtotime($selectedDate)); ?></h4>
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i> Save Attendance
            </button>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Student ID</th>
                            <th>Name</th>
                            <th>Status</th>
                            <th>Remarks</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($students as $student): 
                            $studentAttendance = $attendanceData[$student['id']] ?? [
                                'status' => 'absent',
                                'remarks' => ''
                            ];
                        ?>
                            <tr>
                                <td><?php echo $student['id']; ?></td>
                                <td><?php echo htmlspecialchars($student['name']); ?></td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <input type="radio" class="btn-check" 
                                               name="status[<?php echo $student['id']; ?>]" 
                                               id="present_<?php echo $student['id']; ?>" 
                                               value="present" autocomplete="off"
                                               <?php echo ($studentAttendance['status'] ?? '') === 'present' ? 'checked' : ''; ?>>
                                        <label class="btn btn-outline-success" for="present_<?php echo $student['id']; ?>">
                                            <i class="bi bi-check-circle"></i> Present
                                        </label>

                                        <input type="radio" class="btn-check" 
                                               name="status[<?php echo $student['id']; ?>]" 
                                               id="absent_<?php echo $student['id']; ?>" 
                                               value="absent" autocomplete="off"
                                               <?php echo ($studentAttendance['status'] ?? 'absent') === 'absent' ? 'checked' : ''; ?>>
                                        <label class="btn btn-outline-danger" for="absent_<?php echo $student['id']; ?>">
                                            <i class="bi bi-x-circle"></i> Absent
                                        </label>

                                        <input type="radio" class="btn-check" 
                                               name="status[<?php echo $student['id']; ?>]" 
                                               id="late_<?php echo $student['id']; ?>" 
                                               value="late" autocomplete="off"
                                               <?php echo ($studentAttendance['status'] ?? '') === 'late' ? 'checked' : ''; ?>>
                                        <label class="btn btn-outline-warning" for="late_<?php echo $student['id']; ?>">
                                            <i class="bi bi-clock-history"></i> Late
                                        </label>
                                    </div>
                                </td>
                                <td>
                                    <input type="text" class="form-control" 
                                           name="remarks[<?php echo $student['id']; ?>]" 
                                           value="<?php echo htmlspecialchars($studentAttendance['remarks'] ?? ''); ?>">
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer text-end">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i> Save Attendance
            </button>
        </div>
    </div>
</form>

<?php require_once 'includes/footer_crud.php'; ?>
