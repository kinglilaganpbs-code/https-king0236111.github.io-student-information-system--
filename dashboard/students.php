<?php
$page_title = 'Student Management';
require_once '../includes/header.php';

$action = $_GET['action'] ?? 'list';
$id = $_GET['id'] ?? null;
$view = $_GET['view'] ?? null;

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add_student'])) {
        $student_id = $_POST['student_id'];
        $first_name = $_POST['first_name'];
        $last_name = $_POST['last_name'];
        $email = $_POST['email'] ?? '';
        $phone = $_POST['phone'] ?? '';
        $address = $_POST['address'] ?? '';
        $date_of_birth = $_POST['date_of_birth'] ?? null;
        $gender = $_POST['gender'] ?? 'Male';
        $status = $_POST['status'] ?? 'Active';
        $enrollment_date = $_POST['enrollment_date'] ?? null;
        
        $stmt = $conn->prepare("INSERT INTO students (student_id, first_name, last_name, email, phone, address, date_of_birth, gender, status, enrollment_date) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssssssss", $student_id, $first_name, $last_name, $email, $phone, $address, $date_of_birth, $gender, $status, $enrollment_date);
        if ($stmt->execute()) {
            $_SESSION['success_message'] = 'Student added successfully!';
            header("Location: students.php");
            exit();
        } else {
            $_SESSION['error_message'] = 'Error adding student: ' . $conn->error;
        }
        $stmt->close();
    }
    
    if (isset($_POST['update_student'])) {
        $id = $_POST['id'];
        $student_id = $_POST['student_id'];
        $first_name = $_POST['first_name'];
        $last_name = $_POST['last_name'];
        $email = $_POST['email'] ?? '';
        $phone = $_POST['phone'] ?? '';
        $address = $_POST['address'] ?? '';
        $date_of_birth = $_POST['date_of_birth'] ?? null;
        $gender = $_POST['gender'] ?? 'Male';
        $status = $_POST['status'] ?? 'Active';
        $enrollment_date = $_POST['enrollment_date'] ?? null;
        
        $stmt = $conn->prepare("UPDATE students SET student_id = ?, first_name = ?, last_name = ?, email = ?, phone = ?, address = ?, date_of_birth = ?, gender = ?, status = ?, enrollment_date = ? WHERE id = ?");
        $stmt->bind_param("ssssssssssi", $student_id, $first_name, $last_name, $email, $phone, $address, $date_of_birth, $gender, $status, $enrollment_date, $id);
        if ($stmt->execute()) {
            $_SESSION['success_message'] = 'Student updated successfully!';
            header("Location: students.php");
            exit();
        } else {
            $_SESSION['error_message'] = 'Error updating student: ' . $conn->error;
        }
        $stmt->close();
    }
    
    if (isset($_POST['update_status'])) {
        $id = $_POST['id'];
        $status = $_POST['status'];
        
        $stmt = $conn->prepare("UPDATE students SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $status, $id);
        if ($stmt->execute()) {
            $_SESSION['success_message'] = 'Student status updated successfully!';
            header("Location: students.php?view=" . $id);
            exit();
        } else {
            $_SESSION['error_message'] = 'Error updating status: ' . $conn->error;
        }
        $stmt->close();
    }
}

// Handle delete
if (isset($_GET['delete']) && $id) {
    $stmt = $conn->prepare("DELETE FROM students WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $_SESSION['success_message'] = 'Student deleted successfully!';
        header("Location: students.php");
        exit();
    } else {
        $_SESSION['error_message'] = 'Error deleting student: ' . $conn->error;
    }
    $stmt->close();
}

// Get student for view/edit
$student = null;
if (($id && ($action == 'view' || $action == 'edit')) || $view) {
    $student_id = $view ?? $id;
    $stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
    $stmt->bind_param("i", $student_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $student = $result->fetch_assoc();
    $stmt->close();
}

// Get academic history if viewing student
$academic_history = null;
if ($student && ($view || ($action == 'view'))) {
    $stmt = $conn->prepare("SELECT sa.*, c.name as course_name, c.code as course_code, c.credits, d.name as department_name 
                           FROM student_academics sa 
                           LEFT JOIN courses c ON sa.course_id = c.id 
                           LEFT JOIN departments d ON c.department_id = d.id 
                           WHERE sa.student_id = ? 
                           ORDER BY sa.year DESC, sa.semester DESC");
    $stmt->bind_param("i", $student['id']);
    $stmt->execute();
    $academic_history = $stmt->get_result();
    $stmt->close();
}
?>

<?php if ($action == 'add' || ($action == 'edit' && $student)): ?>
    <!-- Add/Edit Form -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-people"></i> <?php echo $action == 'add' ? 'Add New Student' : 'Update Student Details'; ?></h2>
        <a href="students.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Back to List</a>
    </div>
    
    <div class="card">
        <div class="card-body">
            <form method="POST" action="">
                <?php if ($action == 'edit'): ?>
                    <input type="hidden" name="id" value="<?php echo $student['id']; ?>">
                <?php endif; ?>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="student_id" class="form-label">Student ID <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="student_id" name="student_id" 
                               value="<?php echo htmlspecialchars($student['student_id'] ?? ''); ?>" required>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                        <select class="form-select" id="status" name="status" required>
                            <option value="Active" <?php echo (isset($student['status']) && $student['status'] == 'Active') ? 'selected' : ''; ?>>Active</option>
                            <option value="Inactive" <?php echo (isset($student['status']) && $student['status'] == 'Inactive') ? 'selected' : ''; ?>>Inactive</option>
                            <option value="Graduated" <?php echo (isset($student['status']) && $student['status'] == 'Graduated') ? 'selected' : ''; ?>>Graduated</option>
                            <option value="Dropped" <?php echo (isset($student['status']) && $student['status'] == 'Dropped') ? 'selected' : ''; ?>>Dropped</option>
                        </select>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="first_name" class="form-label">First Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="first_name" name="first_name" 
                               value="<?php echo htmlspecialchars($student['first_name'] ?? ''); ?>" required>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="last_name" class="form-label">Last Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="last_name" name="last_name" 
                               value="<?php echo htmlspecialchars($student['last_name'] ?? ''); ?>" required>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" 
                               value="<?php echo htmlspecialchars($student['email'] ?? ''); ?>">
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="phone" class="form-label">Phone</label>
                        <input type="text" class="form-control" id="phone" name="phone" 
                               value="<?php echo htmlspecialchars($student['phone'] ?? ''); ?>">
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="date_of_birth" class="form-label">Date of Birth</label>
                        <input type="date" class="form-control" id="date_of_birth" name="date_of_birth" 
                               value="<?php echo $student['date_of_birth'] ?? ''; ?>">
                    </div>
                    
                    <div class="col-md-4 mb-3">
                        <label for="gender" class="form-label">Gender</label>
                        <select class="form-select" id="gender" name="gender">
                            <option value="Male" <?php echo (isset($student['gender']) && $student['gender'] == 'Male') ? 'selected' : ''; ?>>Male</option>
                            <option value="Female" <?php echo (isset($student['gender']) && $student['gender'] == 'Female') ? 'selected' : ''; ?>>Female</option>
                            <option value="Other" <?php echo (isset($student['gender']) && $student['gender'] == 'Other') ? 'selected' : ''; ?>>Other</option>
                        </select>
                    </div>
                    
                    <div class="col-md-4 mb-3">
                        <label for="enrollment_date" class="form-label">Enrollment Date</label>
                        <input type="date" class="form-control" id="enrollment_date" name="enrollment_date" 
                               value="<?php echo $student['enrollment_date'] ?? ''; ?>">
                    </div>
                </div>
                
                <div class="mb-3">
                    <label for="address" class="form-label">Address</label>
                    <textarea class="form-control" id="address" name="address" rows="3"><?php echo htmlspecialchars($student['address'] ?? ''); ?></textarea>
                </div>
                
                <button type="submit" name="<?php echo $action == 'add' ? 'add_student' : 'update_student'; ?>" 
                        class="btn btn-primary">
                    <i class="bi bi-save"></i> <?php echo $action == 'add' ? 'Add Student' : 'Update Student'; ?>
                </button>
            </form>
        </div>
    </div>

<?php elseif (($action == 'view' && $student) || ($view && $student)): ?>
    <!-- View Student -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-people"></i> View Student Details</h2>
        <div>
            <a href="students.php?action=edit&id=<?php echo $student['id']; ?>" class="btn btn-warning">
                <i class="bi bi-pencil"></i> Edit
            </a>
            <a href="students.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Back to List</a>
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Student Information</h5>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <tr>
                            <th width="200">Student ID</th>
                            <td><?php echo htmlspecialchars($student['student_id']); ?></td>
                        </tr>
                        <tr>
                            <th>Name</th>
                            <td><?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name']); ?></td>
                        </tr>
                        <tr>
                            <th>Email</th>
                            <td><?php echo htmlspecialchars($student['email'] ?? 'N/A'); ?></td>
                        </tr>
                        <tr>
                            <th>Phone</th>
                            <td><?php echo htmlspecialchars($student['phone'] ?? 'N/A'); ?></td>
                        </tr>
                        <tr>
                            <th>Date of Birth</th>
                            <td><?php echo $student['date_of_birth'] ? date('M d, Y', strtotime($student['date_of_birth'])) : 'N/A'; ?></td>
                        </tr>
                        <tr>
                            <th>Gender</th>
                            <td><?php echo htmlspecialchars($student['gender']); ?></td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td>
                                <span class="badge bg-<?php 
                                    echo $student['status'] == 'Active' ? 'success' : 
                                        ($student['status'] == 'Graduated' ? 'info' : 'secondary'); 
                                ?>">
                                    <?php echo htmlspecialchars($student['status']); ?>
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th>Enrollment Date</th>
                            <td><?php echo $student['enrollment_date'] ? date('M d, Y', strtotime($student['enrollment_date'])) : 'N/A'; ?></td>
                        </tr>
                        <tr>
                            <th>Address</th>
                            <td><?php echo htmlspecialchars($student['address'] ?? 'N/A'); ?></td>
                        </tr>
                    </table>
                    
                    <!-- Update Status Form -->
                    <form method="POST" action="" class="mt-3">
                        <input type="hidden" name="id" value="<?php echo $student['id']; ?>">
                        <div class="row">
                            <div class="col-md-8">
                                <select class="form-select" name="status" required>
                                    <option value="Active" <?php echo $student['status'] == 'Active' ? 'selected' : ''; ?>>Active</option>
                                    <option value="Inactive" <?php echo $student['status'] == 'Inactive' ? 'selected' : ''; ?>>Inactive</option>
                                    <option value="Graduated" <?php echo $student['status'] == 'Graduated' ? 'selected' : ''; ?>>Graduated</option>
                                    <option value="Dropped" <?php echo $student['status'] == 'Dropped' ? 'selected' : ''; ?>>Dropped</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <button type="submit" name="update_status" class="btn btn-primary w-100">
                                    <i class="bi bi-arrow-repeat"></i> Update Status
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Academic History</h5>
                    <a href="student_academics.php?action=add&student_id=<?php echo $student['id']; ?>" class="btn btn-sm btn-primary">
                        <i class="bi bi-plus-circle"></i> Add Academic Record
                    </a>
                </div>
                <div class="card-body">
                    <?php if ($academic_history && $academic_history->num_rows > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Course</th>
                                        <th>Semester</th>
                                        <th>Year</th>
                                        <th>Grade</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($academic = $academic_history->fetch_assoc()): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($academic['course_name']); ?></td>
                                            <td><?php echo htmlspecialchars($academic['semester']); ?></td>
                                            <td><?php echo $academic['year']; ?></td>
                                            <td><?php echo htmlspecialchars($academic['grade'] ?? 'N/A'); ?></td>
                                            <td>
                                                <span class="badge bg-<?php 
                                                    echo $academic['status'] == 'Passed' ? 'success' : 
                                                        ($academic['status'] == 'Failed' ? 'danger' : 'warning'); 
                                                ?>">
                                                    <?php echo htmlspecialchars($academic['status']); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <a href="student_academics.php?action=edit&id=<?php echo $academic['id']; ?>" 
                                                   class="btn btn-sm btn-warning" title="Edit">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <a href="student_academics.php?delete=1&id=<?php echo $academic['id']; ?>&student_id=<?php echo $student['id']; ?>" 
                                                   class="btn btn-sm btn-danger" 
                                                   onclick="return confirm('Are you sure?')" title="Delete">
                                                    <i class="bi bi-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p class="text-muted text-center">No academic records found.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

<?php else: ?>
    <!-- List All Students -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-people"></i> Student Management</h2>
        <a href="students.php?action=add" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Add New Student
        </a>
    </div>
    
    <div class="card">
        <div class="card-body">
            <?php
            $students = $conn->query("SELECT * FROM students ORDER BY created_at DESC");
            if ($students->num_rows > 0):
            ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Student ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Status</th>
                                <th>Enrollment Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($s = $students->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($s['student_id']); ?></td>
                                    <td><?php echo htmlspecialchars($s['first_name'] . ' ' . $s['last_name']); ?></td>
                                    <td><?php echo htmlspecialchars($s['email'] ?? 'N/A'); ?></td>
                                    <td><?php echo htmlspecialchars($s['phone'] ?? 'N/A'); ?></td>
                                    <td>
                                        <span class="badge bg-<?php 
                                            echo $s['status'] == 'Active' ? 'success' : 
                                                ($s['status'] == 'Graduated' ? 'info' : 'secondary'); 
                                        ?>">
                                            <?php echo htmlspecialchars($s['status']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo $s['enrollment_date'] ? date('M d, Y', strtotime($s['enrollment_date'])) : 'N/A'; ?></td>
                                    <td>
                                        <a href="students.php?view=<?php echo $s['id']; ?>" 
                                           class="btn btn-sm btn-info" title="View">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="students.php?action=edit&id=<?php echo $s['id']; ?>" 
                                           class="btn btn-sm btn-warning" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <a href="students.php?delete=1&id=<?php echo $s['id']; ?>" 
                                           class="btn btn-sm btn-danger" 
                                           onclick="return confirm('Are you sure you want to delete this student?')" 
                                           title="Delete">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p class="text-muted text-center">No students found. <a href="students.php?action=add">Add your first student</a></p>
            <?php endif; ?>
        </div>
    </div>
<?php endif; ?>

<?php require_once '../includes/footer.php'; ?>

