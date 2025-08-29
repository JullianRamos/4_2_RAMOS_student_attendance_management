<?php
require_once 'classes/Student.php';
require_once 'includes/header_crud.php';

$student = new Student();
$message = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'name' => $_POST['name'],
        'email' => $_POST['email'],
        'phone' => $_POST['phone']
    ];

    if (isset($_POST['student_id']) && !empty($_POST['student_id'])) {
        // Update existing student
        if ($student->update($_POST['student_id'], $data)) {
            $message = '<div class="alert alert-success">Student updated successfully!</div>';
        }
    } else {
        // Create new student
        if ($student->create($data)) {
            $message = '<div class="alert alert-success">Student added successfully!</div>';
        }
    }
}

// Handle delete
if (isset($_GET['delete'])) {
    if ($student->delete($_GET['delete'])) {
        $message = '<div class="alert alert-success">Student deleted successfully!</div>';
    }
}

// Get all students
$students = $student->readAll();
?>

<h2>Students Management</h2>
<?php echo $message; ?>

<!-- Add/Edit Student Form -->
<div class="card mb-4">
    <div class="card-header">
        <h4 class="mb-0"><?php echo isset($_GET['edit']) ? 'Edit' : 'Add New'; ?> Student</h4>
    </div>
    <div class="card-body">
        <?php
        $editStudent = null;
        if (isset($_GET['edit'])) {
            $editStudent = $student->read($_GET['edit']);
        }
        ?>
        <form method="POST" action="">
            <?php if ($editStudent): ?>
                <input type="hidden" name="student_id" value="<?php echo $editStudent['id']; ?>">
            <?php endif; ?>
            
            <div class="mb-3">
                <label for="name" class="form-label">Name</label>
                <input type="text" class="form-control" id="name" name="name" required 
                       value="<?php echo $editStudent ? htmlspecialchars($editStudent['name']) : ''; ?>">
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" required
                       value="<?php echo $editStudent ? htmlspecialchars($editStudent['email']) : ''; ?>">
            </div>
            <div class="mb-3">
                <label for="phone" class="form-label">Phone</label>
                <input type="text" class="form-control" id="phone" name="phone"
                       value="<?php echo $editStudent ? htmlspecialchars($editStudent['phone']) : ''; ?>">
            </div>
            <button type="submit" class="btn btn-primary">
                <?php echo $editStudent ? 'Update' : 'Add'; ?> Student
            </button>
            <?php if ($editStudent): ?>
                <a href="students.php" class="btn btn-secondary">Cancel</a>
            <?php endif; ?>
        </form>
    </div>
</div>

<!-- Students List -->
<div class="card">
    <div class="card-header">
        <h4 class="mb-0">Students List</h4>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($students as $s): ?>
                        <tr>
                            <td><?php echo $s['id']; ?></td>
                            <td><?php echo htmlspecialchars($s['name']); ?></td>
                            <td><?php echo htmlspecialchars($s['email']); ?></td>
                            <td><?php echo htmlspecialchars($s['phone']); ?></td>
                            <td>
                                <a href="students.php?edit=<?php echo $s['id']; ?>" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>
                                <a href="students.php?delete=<?php echo $s['id']; ?>" 
                                   class="btn btn-sm btn-danger" 
                                   onclick="return confirm('Are you sure you want to delete this student?')">
                                    <i class="bi bi-trash"></i> Delete
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once 'includes/footer_crud.php'; ?>
