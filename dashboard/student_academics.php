<?php
$page_title = 'Student Academic Management';
require_once '../includes/header.php';

$action = $_GET['action'] ?? 'list';
$id = $_GET['id'] ?? null;
$student_id = $_GET['student_id'] ?? null;

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add_academic'])) {
        $student_id = $_POST['student_id'];
        $course_id = $_POST['course_id'];
        $semester = $_POST['semester'];
        $year = $_POST['year'];
        $grade = $_POST['grade'] ?? '';
        $credits_earned = $_POST['credits_earned'] ?? 0;
        $status = $_POST['status'] ?? 'Passed';
        
        $stmt = $conn->prepare("INSERT INTO student_academics (student_id, course_id, semester, year, grade, credits_earned, status) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("iississ", $student_id, $course_id, $semester, $year, $grade, $credits_earned, $status);
        if ($stmt->execute()) {
            $_SESSION['success_message'] = 'Academic record added successfully!';
            header("Location: students.php?view=" . $student_id);
            exit();
        } else {
            $_SESSION['error_message'] = 'Error adding academic record: ' . $conn->error;
        }
        $stmt->close();
    }
    
    if (isset($_POST['update_academic'])) {
        $id = $_POST['id'];
        $student_id = $_POST['student_id'];
        $course_id = $_POST['course_id'];
        $semester = $_POST['semester'];
        $year = $_POST['year'];
        $grade = $_POST['grade'] ?? '';
        $credits_earned = $_POST['credits_earned'] ?? 0;
        $status = $_POST['status'] ?? 'Passed';
        
        $stmt = $conn->prepare("UPDATE student_academics SET course_id = ?, semester = ?, year = ?, grade = ?, credits_earned = ?, status = ? WHERE id = ?");
        $stmt->bind_param("ississi", $course_id, $semester, $year, $grade, $credits_earned, $status, $id);
        if ($stmt->execute()) {
            $_SESSION['success_message'] = 'Academic record updated successfully!';
            header("Location: students.php?view=" . $student_id);
            exit();
        } else {
            $_SESSION['error_message'] = 'Error updating academic record: ' . $conn->error;
        }
        $stmt->close();
    }
}

// Handle delete
if (isset($_GET['delete']) && $id) {
    $student_id = $_GET['student_id'] ?? null;
    $stmt = $conn->prepare("DELETE FROM student_academics WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $_SESSION['success_message'] = 'Academic record deleted successfully!';
        header("Location: students.php?view=" . $student_id);
        exit();
    } else {
        $_SESSION['error_message'] = 'Error deleting academic record: ' . $conn->error;
    }
    $stmt->close();
}

// Get academic record for edit
$academic = null;
if ($id && $action == 'edit') {
    $stmt = $conn->prepare("SELECT * FROM student_academics WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $academic = $result->fetch_assoc();
    if ($academic) {
        $student_id = $academic['student_id'];
    }
    $stmt->close();
}

// Get student info
$student = null;
if ($student_id) {
    $stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
    $stmt->bind_param("i", $student_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $student = $result->fetch_assoc();
    $stmt->close();
}

// Get all courses for dropdown
$courses = $conn->query("SELECT c.*, d.name as department_name FROM courses c 
                        LEFT JOIN departments d ON c.department_id = d.id 
                        ORDER BY c.name ASC");
?>

<?php if ($action == 'add' || ($action == 'edit' && $academic)): ?>
    <!-- Add/Edit Form -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-book"></i> <?php echo $action == 'add' ? 'Add New Academic Record' : 'Edit Academic Record'; ?></h2>
        <a href="students.php?view=<?php echo $student_id; ?>" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Back to Student
        </a>
    </div>
    
    <?php if ($student): ?>
        <div class="alert alert-info">
            <strong>Student:</strong> <?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name']); ?> 
            (<?php echo htmlspecialchars($student['student_id']); ?>)
        </div>
    <?php endif; ?>
    
    <div class="card">
        <div class="card-body">
            <form method="POST" action="">
                <input type="hidden" name="student_id" value="<?php echo $student_id; ?>">
                <?php if ($action == 'edit'): ?>
                    <input type="hidden" name="id" value="<?php echo $academic['id']; ?>">
                <?php endif; ?>
                
                <div class="mb-3">
                    <label for="course_id" class="form-label">Course <span class="text-danger">*</span></label>
                    <select class="form-select" id="course_id" name="course_id" required>
                        <option value="">Select Course</option>
                        <?php while ($course = $courses->fetch_assoc()): ?>
                            <option value="<?php echo $course['id']; ?>" 
                                    <?php echo (isset($academic['course_id']) && $academic['course_id'] == $course['id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($course['name'] . ' (' . $course['code'] . ') - ' . $course['department_name']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="semester" class="form-label">Semester <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="semester" name="semester" 
                               value="<?php echo htmlspecialchars($academic['semester'] ?? ''); ?>" 
                               placeholder="e.g., Fall, Spring, Summer" required>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="year" class="form-label">Year <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" id="year" name="year" 
                               value="<?php echo $academic['year'] ?? date('Y'); ?>" 
                               min="2000" max="2100" required>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="grade" class="form-label">Grade</label>
                        <input type="text" class="form-control" id="grade" name="grade" 
                               value="<?php echo htmlspecialchars($academic['grade'] ?? ''); ?>" 
                               placeholder="e.g., A, B, C, 85, etc.">
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="credits_earned" class="form-label">Credits Earned</label>
                        <input type="number" class="form-control" id="credits_earned" name="credits_earned" 
                               value="<?php echo $academic['credits_earned'] ?? 0; ?>" min="0">
                    </div>
                </div>
                
                <div class="mb-3">
                    <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                    <select class="form-select" id="status" name="status" required>
                        <option value="Passed" <?php echo (isset($academic['status']) && $academic['status'] == 'Passed') ? 'selected' : ''; ?>>Passed</option>
                        <option value="Failed" <?php echo (isset($academic['status']) && $academic['status'] == 'Failed') ? 'selected' : ''; ?>>Failed</option>
                        <option value="Incomplete" <?php echo (isset($academic['status']) && $academic['status'] == 'Incomplete') ? 'selected' : ''; ?>>Incomplete</option>
                        <option value="Withdrawn" <?php echo (isset($academic['status']) && $academic['status'] == 'Withdrawn') ? 'selected' : ''; ?>>Withdrawn</option>
                    </select>
                </div>
                
                <button type="submit" name="<?php echo $action == 'add' ? 'add_academic' : 'update_academic'; ?>" 
                        class="btn btn-primary">
                    <i class="bi bi-save"></i> <?php echo $action == 'add' ? 'Add Academic Record' : 'Update Academic Record'; ?>
                </button>
            </form>
        </div>
    </div>
<?php else: ?>
    <div class="alert alert-warning">
        Invalid action or missing student ID.
    </div>
    <a href="students.php" class="btn btn-secondary">Back to Students</a>
<?php endif; ?>

<?php require_once '../includes/footer.php'; ?>

