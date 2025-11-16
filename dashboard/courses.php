<?php
$page_title = 'Course Management';
require_once '../includes/header.php';

$action = $_GET['action'] ?? 'list';
$id = $_GET['id'] ?? null;

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add_course'])) {
        $department_id = $_POST['department_id'];
        $name = $_POST['name'];
        $code = $_POST['code'];
        $description = $_POST['description'] ?? '';
        $credits = $_POST['credits'] ?? 0;
        
        $stmt = $conn->prepare("INSERT INTO courses (department_id, name, code, description, credits) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("isssi", $department_id, $name, $code, $description, $credits);
        if ($stmt->execute()) {
            $_SESSION['success_message'] = 'Course added successfully!';
            header("Location: courses.php");
            exit();
        } else {
            $_SESSION['error_message'] = 'Error adding course: ' . $conn->error;
        }
        $stmt->close();
    }
    
    if (isset($_POST['update_course'])) {
        $id = $_POST['id'];
        $department_id = $_POST['department_id'];
        $name = $_POST['name'];
        $code = $_POST['code'];
        $description = $_POST['description'] ?? '';
        $credits = $_POST['credits'] ?? 0;
        
        $stmt = $conn->prepare("UPDATE courses SET department_id = ?, name = ?, code = ?, description = ?, credits = ? WHERE id = ?");
        $stmt->bind_param("isssii", $department_id, $name, $code, $description, $credits, $id);
        if ($stmt->execute()) {
            $_SESSION['success_message'] = 'Course updated successfully!';
            header("Location: courses.php");
            exit();
        } else {
            $_SESSION['error_message'] = 'Error updating course: ' . $conn->error;
        }
        $stmt->close();
    }
}

// Handle delete
if (isset($_GET['delete']) && $id) {
    $stmt = $conn->prepare("DELETE FROM courses WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $_SESSION['success_message'] = 'Course deleted successfully!';
        header("Location: courses.php");
        exit();
    } else {
        $_SESSION['error_message'] = 'Error deleting course: ' . $conn->error;
    }
    $stmt->close();
}

// Get course for view/edit
$course = null;
if ($id && ($action == 'view' || $action == 'edit')) {
    $stmt = $conn->prepare("SELECT c.*, d.name as department_name FROM courses c 
                           LEFT JOIN departments d ON c.department_id = d.id 
                           WHERE c.id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $course = $result->fetch_assoc();
    $stmt->close();
}

?>

<?php if ($action == 'add' || ($action == 'edit' && $course)): ?>
    <!-- Add/Edit Form -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-book"></i> <?php echo $action == 'add' ? 'Add New Course' : 'Update Course'; ?></h2>
        <a href="courses.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Back to List</a>
    </div>
    
    <div class="card">
        <div class="card-body">
            <form method="POST" action="">
                <?php if ($action == 'edit'): ?>
                    <input type="hidden" name="id" value="<?php echo $course['id']; ?>">
                <?php endif; ?>
                
                <div class="mb-3">
                    <label for="department_id" class="form-label">Department <span class="text-danger">*</span></label>
                    <select class="form-select" id="department_id" name="department_id" required>
                        <option value="">Select Department</option>
                        <?php 
                        $dept_query = $conn->query("SELECT * FROM departments ORDER BY name ASC");
                        while ($dept = $dept_query->fetch_assoc()): 
                        ?>
                            <option value="<?php echo $dept['id']; ?>" 
                                    <?php echo (isset($course['department_id']) && $course['department_id'] == $dept['id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($dept['name']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                
                <div class="mb-3">
                    <label for="name" class="form-label">Course Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="name" name="name" 
                           value="<?php echo htmlspecialchars($course['name'] ?? ''); ?>" required>
                </div>
                
                <div class="mb-3">
                    <label for="code" class="form-label">Course Code <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="code" name="code" 
                           value="<?php echo htmlspecialchars($course['code'] ?? ''); ?>" required>
                </div>
                
                <div class="mb-3">
                    <label for="credits" class="form-label">Credits</label>
                    <input type="number" class="form-control" id="credits" name="credits" 
                           value="<?php echo $course['credits'] ?? 0; ?>" min="0">
                </div>
                
                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control" id="description" name="description" rows="4"><?php echo htmlspecialchars($course['description'] ?? ''); ?></textarea>
                </div>
                
                <button type="submit" name="<?php echo $action == 'add' ? 'add_course' : 'update_course'; ?>" 
                        class="btn btn-primary">
                    <i class="bi bi-save"></i> <?php echo $action == 'add' ? 'Add Course' : 'Update Course'; ?>
                </button>
            </form>
        </div>
    </div>

<?php elseif ($action == 'view' && $course): ?>
    <!-- View Course -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-book"></i> View Course Details</h2>
        <div>
            <a href="courses.php?action=edit&id=<?php echo $course['id']; ?>" class="btn btn-warning">
                <i class="bi bi-pencil"></i> Edit
            </a>
            <a href="courses.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Back to List</a>
        </div>
    </div>
    
    <div class="card">
        <div class="card-body">
            <table class="table table-bordered">
                <tr>
                    <th width="200">Course Name</th>
                    <td><?php echo htmlspecialchars($course['name']); ?></td>
                </tr>
                <tr>
                    <th>Course Code</th>
                    <td><?php echo htmlspecialchars($course['code']); ?></td>
                </tr>
                <tr>
                    <th>Department</th>
                    <td><?php echo htmlspecialchars($course['department_name']); ?></td>
                </tr>
                <tr>
                    <th>Credits</th>
                    <td><?php echo $course['credits']; ?></td>
                </tr>
                <tr>
                    <th>Description</th>
                    <td><?php echo htmlspecialchars($course['description'] ?? 'N/A'); ?></td>
                </tr>
                <tr>
                    <th>Created At</th>
                    <td><?php echo date('M d, Y H:i', strtotime($course['created_at'])); ?></td>
                </tr>
            </table>
        </div>
    </div>

<?php else: ?>
    <!-- List All Courses -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-book"></i> Course Management</h2>
        <a href="courses.php?action=add" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Add New Course
        </a>
    </div>
    
    <div class="card">
        <div class="card-body">
            <?php
            $courses = $conn->query("SELECT c.*, d.name as department_name FROM courses c 
                                    LEFT JOIN departments d ON c.department_id = d.id 
                                    ORDER BY c.name ASC");
            if ($courses->num_rows > 0):
            ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Course Name</th>
                                <th>Code</th>
                                <th>Department</th>
                                <th>Credits</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($c = $courses->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $c['id']; ?></td>
                                    <td><?php echo htmlspecialchars($c['name']); ?></td>
                                    <td><?php echo htmlspecialchars($c['code']); ?></td>
                                    <td><?php echo htmlspecialchars($c['department_name']); ?></td>
                                    <td><?php echo $c['credits']; ?></td>
                                    <td>
                                        <a href="courses.php?action=view&id=<?php echo $c['id']; ?>" 
                                           class="btn btn-sm btn-info" title="View">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="courses.php?action=edit&id=<?php echo $c['id']; ?>" 
                                           class="btn btn-sm btn-warning" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <a href="courses.php?delete=1&id=<?php echo $c['id']; ?>" 
                                           class="btn btn-sm btn-danger" 
                                           onclick="return confirm('Are you sure you want to delete this course?')" 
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
                <p class="text-muted text-center">No courses found. <a href="courses.php?action=add">Add your first course</a></p>
            <?php endif; ?>
        </div>
    </div>
<?php endif; ?>

<?php require_once '../includes/footer.php'; ?>

