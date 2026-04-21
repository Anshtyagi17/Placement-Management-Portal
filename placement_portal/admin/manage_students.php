<?php
session_start();
require_once '../config.php';
is_logged_in('admin');

$success = '';
$error = '';

// Handle delete
if(isset($_GET['delete'])) {
    $id = clean_input($_GET['delete']);
    $sql = "DELETE FROM students WHERE student_id = $id";
    if(mysqli_query($conn, $sql)) {
        $success = "Student deleted successfully!";
    } else {
        $error = "Error deleting student: " . mysqli_error($conn);
    }
}

// Handle add/edit
if($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = clean_input($_POST['name']);
    $roll_no = clean_input($_POST['roll_no']);
    $department = clean_input($_POST['department']);
    $email = clean_input($_POST['email']);
    $phone = clean_input($_POST['phone']);
    $cgpa = clean_input($_POST['cgpa']);
    $skills = clean_input($_POST['skills']);
    
    if(isset($_POST['student_id']) && !empty($_POST['student_id'])) {
        // Update existing student
        $id = clean_input($_POST['student_id']);
        $sql = "UPDATE students SET name='$name', roll_no='$roll_no', department='$department', 
                email='$email', phone='$phone', cgpa='$cgpa', skills='$skills' 
                WHERE student_id = $id";
        $msg = "Student updated successfully!";
    } else {
        // Add new student
        $password = password_hash('password123', PASSWORD_DEFAULT);
        $sql = "INSERT INTO students (name, roll_no, department, email, phone, cgpa, skills, password) 
                VALUES ('$name', '$roll_no', '$department', '$email', '$phone', '$cgpa', '$skills', '$password')";
        $msg = "Student added successfully! Default password: password123";
    }
    
    if(mysqli_query($conn, $sql)) {
        $success = $msg;
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}

// Get edit data
$edit_student = null;
if(isset($_GET['edit'])) {
    $id = clean_input($_GET['edit']);
    $result = mysqli_query($conn, "SELECT * FROM students WHERE student_id = $id");
    $edit_student = mysqli_fetch_assoc($result);
}

// Get all students
$students = mysqli_query($conn, "SELECT * FROM students ORDER BY name ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Students - Placement Portal</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="container">
            <a href="dashboard.php" class="navbar-brand">
                Placement Portal - Admin
            </a>
            <ul class="navbar-menu">
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="manage_students.php">Students</a></li>
                <li><a href="manage_companies.php">Companies</a></li>
                <li><a href="notifications.php">Notifications</a></li>
                <li><a href="reports.php">Reports</a></li>
                <li><a href="../logout.php">Logout</a></li>
            </ul>
        </div>
    </nav>

    <div class="main-content" style="margin-left: 0;">
        <div class="container">
            <h1>Manage Students</h1>

            <?php if($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>

            <?php if($error): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>

            <!-- Add/Edit Form -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <?php echo $edit_student ? 'Edit Student' : 'Add New Student'; ?>
                    </h3>
                </div>
                <form method="POST" action="">
                    <?php if($edit_student): ?>
                        <input type="hidden" name="student_id" value="<?php echo $edit_student['student_id']; ?>">
                    <?php endif; ?>
                    
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                        <div class="form-group">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="name" class="form-control" 
                                   value="<?php echo $edit_student ? $edit_student['name'] : ''; ?>" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Roll Number</label>
                            <input type="text" name="roll_no" class="form-control" 
                                   value="<?php echo $edit_student ? $edit_student['roll_no'] : ''; ?>" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Department</label>
                            <select name="department" class="form-control" required>
                                <option value="">Select Department</option>
                                <?php
                                $departments = ['Computer Science', 'Information Technology', 'Electronics', 'Mechanical', 'Civil', 'Electrical'];
                                foreach($departments as $dept):
                                ?>
                                    <option value="<?php echo $dept; ?>" 
                                        <?php echo ($edit_student && $edit_student['department'] == $dept) ? 'selected' : ''; ?>>
                                        <?php echo $dept; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" 
                                   value="<?php echo $edit_student ? $edit_student['email'] : ''; ?>" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Phone</label>
                            <input type="text" name="phone" class="form-control" maxlength="10"
                                   value="<?php echo $edit_student ? $edit_student['phone'] : ''; ?>" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">CGPA</label>
                            <input type="number" name="cgpa" class="form-control" step="0.01" min="0" max="10"
                                   value="<?php echo $edit_student ? $edit_student['cgpa'] : ''; ?>" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Skills (comma separated)</label>
                        <textarea name="skills" class="form-control" required><?php echo $edit_student ? $edit_student['skills'] : ''; ?></textarea>
                    </div>

                    <div style="display: flex; gap: 1rem;">
                        <button type="submit" class="btn btn-primary">
                            <?php echo $edit_student ? 'Update Student' : 'Add Student'; ?>
                        </button>
                        <?php if($edit_student): ?>
                            <a href="manage_students.php" class="btn btn-secondary">Cancel</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>

            <!-- Students List -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">All Students</h3>
                </div>

                <!-- Search Box -->
                <div class="form-group">
                    <input type="text" id="searchInput" class="form-control" 
                           placeholder="Search students..." 
                           onkeyup="searchTable('searchInput', 'studentsTable')">
                </div>

                <div class="table-container">
                    <table id="studentsTable">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Roll No</th>
                                <th>Department</th>
                                <th>Email</th>
                                <th>CGPA</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($student = mysqli_fetch_assoc($students)): ?>
                                <tr>
                                    <td><?php echo $student['student_id']; ?></td>
                                    <td><strong><?php echo $student['name']; ?></strong></td>
                                    <td><?php echo $student['roll_no']; ?></td>
                                    <td><?php echo $student['department']; ?></td>
                                    <td><?php echo $student['email']; ?></td>
                                    <td><span class="badge badge-success"><?php echo $student['cgpa']; ?></span></td>
                                    <td>
                                        <a href="?edit=<?php echo $student['student_id']; ?>" 
                                           class="btn btn-sm btn-primary">Edit</a>
                                        <a href="?delete=<?php echo $student['student_id']; ?>" 
                                           class="btn btn-sm btn-danger"
                                           onclick="return confirmDelete('<?php echo $student['name']; ?>')">Delete</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="../assets/js/script.js"></script>
</body>
</html>
