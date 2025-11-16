<?php
$page_title = 'Department Management';
require_once '../includes/header.php';

$action = $_GET['action'] ?? 'list';
$id = $_GET['id'] ?? null;

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add_department'])) {
        $name = $_POST['name'];
        $code = $_POST['code'];
        $description = $_POST['description'] ?? '';
        
        $stmt = $conn->prepare("INSERT INTO departments (name, code, description) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $code, $description);
        if ($stmt->execute()) {
            $_SESSION['success_message'] = 'Department added successfully!';
            header("Location: departments.php");
            exit();
        } else {
            $_SESSION['error_message'] = 'Error adding department: ' . $conn->error;
        }
        $stmt->close();
    }
    
    if (isset($_POST['update_department'])) {
        $id = $_POST['id'];
        $name = $_POST['name'];
        $code = $_POST['code'];
        $description = $_POST['description'] ?? '';
        
        $stmt = $conn->prepare("UPDATE departments SET name = ?, code = ?, description = ? WHERE id = ?");
        $stmt->bind_param("sssi", $name, $code, $description, $id);
        if ($stmt->execute()) {
            $_SESSION['success_message'] = 'Department updated successfully!';
            header("Location: departments.php");
            exit();
        } else {
            $_SESSION['error_message'] = 'Error updating department: ' . $conn->error;
        }
        $stmt->close();
    }
}

// Handle delete
if (isset($_GET['delete']) && $id) {
    $stmt = $conn->prepare("DELETE FROM departments WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $_SESSION['success_message'] = 'Department deleted successfully!';
        header("Location: departments.php");
        exit();
    } else {
        $_SESSION['error_message'] = 'Error deleting department: ' . $conn->error;
    }
    $stmt->close();
}

// Get department for view/edit
$department = null;
if ($id && ($action == 'view' || $action == 'edit')) {
    $stmt = $conn->prepare("SELECT * FROM departments WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $department = $result->fetch_assoc();
    $stmt->close();
}
?>

<?php if ($action == 'add' || ($action == 'edit' && $department)): ?>
    <!-- Add/Edit Form -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-building"></i> <?php echo $action == 'add' ? 'Add New Department' : 'Update Department'; ?></h2>
        <a href="departments.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Back to List</a>
    </div>
    
    <div class="card">
        <div class="card-body">
            <form method="POST" action="">
                <?php if ($action == 'edit'): ?>
                    <input type="hidden" name="id" value="<?php echo $department['id']; ?>">
                <?php endif; ?>
                
                <div class="mb-3">
                    <label for="name" class="form-label">Department Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="name" name="name" 
                           value="<?php echo htmlspecialchars($department['name'] ?? ''); ?>" required>
                </div>
                
                <div class="mb-3">
                    <label for="code" class="form-label">Department Code <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="code" name="code" 
                           value="<?php echo htmlspecialchars($department['code'] ?? ''); ?>" required>
                </div>
                
                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control" id="description" name="description" rows="4"><?php echo htmlspecialchars($department['description'] ?? ''); ?></textarea>
                </div>
                
                <button type="submit" name="<?php echo $action == 'add' ? 'add_department' : 'update_department'; ?>" 
                        class="btn btn-primary">
                    <i class="bi bi-save"></i> <?php echo $action == 'add' ? 'Add Department' : 'Update Department'; ?>
                </button>
            </form>
        </div>
    </div>

<?php elseif ($action == 'view' && $department): ?>
    <!-- View Department -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-building"></i> View Department</h2>
        <div>
            <a href="departments.php?action=edit&id=<?php echo $department['id']; ?>" class="btn btn-warning">
                <i class="bi bi-pencil"></i> Edit
            </a>
            <a href="departments.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Back to List</a>
        </div>
    </div>
    
    <div class="card">
        <div class="card-body">
            <table class="table table-bordered">
                <tr>
                    <th width="200">Department Name</th>
                    <td><?php echo htmlspecialchars($department['name']); ?></td>
                </tr>
                <tr>
                    <th>Department Code</th>
                    <td><?php echo htmlspecialchars($department['code']); ?></td>
                </tr>
                <tr>
                    <th>Description</th>
                    <td><?php echo htmlspecialchars($department['description'] ?? 'N/A'); ?></td>
                </tr>
                <tr>
                    <th>Created At</th>
                    <td><?php echo date('M d, Y H:i', strtotime($department['created_at'])); ?></td>
                </tr>
            </table>
        </div>
    </div>

<?php else: ?>
    <!-- List All Departments -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-building"></i> Department Management</h2>
        <a href="departments.php?action=add" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Add New Department
        </a>
    </div>
    
    <div class="card">
        <div class="card-body">
            <?php
            $departments = $conn->query("SELECT * FROM departments ORDER BY name ASC");
            if ($departments->num_rows > 0):
            ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Code</th>
                                <th>Description</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($dept = $departments->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $dept['id']; ?></td>
                                    <td><?php echo htmlspecialchars($dept['name']); ?></td>
                                    <td><?php echo htmlspecialchars($dept['code']); ?></td>
                                    <td><?php echo htmlspecialchars(substr($dept['description'] ?? 'N/A', 0, 50)); ?>...</td>
                                    <td>
                                        <a href="departments.php?action=view&id=<?php echo $dept['id']; ?>" 
                                           class="btn btn-sm btn-info" title="View">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="departments.php?action=edit&id=<?php echo $dept['id']; ?>" 
                                           class="btn btn-sm btn-warning" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <a href="departments.php?delete=1&id=<?php echo $dept['id']; ?>" 
                                           class="btn btn-sm btn-danger" 
                                           onclick="return confirm('Are you sure you want to delete this department?')" 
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
                <p class="text-muted text-center">No departments found. <a href="departments.php?action=add">Add your first department</a></p>
            <?php endif; ?>
        </div>
    </div>
<?php endif; ?>

<?php require_once '../includes/footer.php'; ?>

